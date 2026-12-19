<?php

/**
 * Byte-pair encoding for the Token Calculator: split the text into pieces, then merge each piece.
 *
 * yethee/tiktoken's own merge loop rescans the whole piece after every merge, so a long stretch
 * without breaks (base64, "ababab...", Chinese) takes minutes. Here the pairs wait in a heap.
 * Subclasses say how text is split and which pairs merge.
 *
 * encode() covers the text only: no BOS or chat-template tokens, and special tokens written in
 * the text (such as <|im_end|>) are ordinary text.
 */
abstract class BpeEncoder implements \Yethee\Tiktoken\Encoder {
    public const ID_BITS = 18;
    protected const ID_MASK = (1 << self::ID_BITS) - 1;
    /** Cache pieces up to this many bytes, and at most this many of them. */
    private const CACHE_PIECE_BYTES = 64;
    private const CACHE_PIECES = 20_000;
    /** Pieces up to this many symbols are merged by plain scanning, which beats a heap there. */
    private const SCAN_SYMBOLS = 24;
    /** Longest unbroken piece to merge; more would need too much memory and time for a request. */
    private const MAX_PIECE_SYMBOLS = 200_000;

    /** @var array<string,array<int,int>> */
    private array $cache = [];

    public function __construct(private string $encoding) {
    }

    /** The pieces that are merged separately. @return list<string> */
    abstract protected function split(string $text): array;

    /** Token ids of the single bytes or characters a piece starts as. @return list<int> */
    abstract protected function symbols(string $piece): array;

    /** How many bytes or characters symbols() starts from. */
    abstract protected function symbolCount(string $piece): int;

    /** (rank << ID_BITS | merged id) of a pair of token ids, or null when it never merges. */
    abstract protected function pair(int $left, int $right): ?int;

    public function getEncoding(): string {
        return $this->encoding;
    }

    public function encode(string $text): array {
        $tokens = [];
        foreach ($this->split($text) as $piece) {
            foreach ($this->encodePiece($piece) as $id) {
                $tokens[] = $id;
            }
        }
        return $tokens;
    }

    /** count(encode($text)) without holding all ids in memory. */
    public function countTokens(string $text): int {
        $count = 0;
        foreach ($this->split($text) as $piece) {
            $count += count($this->encodePiece($piece));
        }
        return $count;
    }

    /**
     * The text of each token, in order. Joined they give the text back, unless the encoding
     * normalizes it first. A token can be part of a UTF-8 character.
     *
     * @return list<string>
     */
    public function tokenStrings(string $text): array {
        $strings = [];
        foreach ($this->split($text) as $piece) {
            $starts = array_keys($this->encodePiece($piece));
            $symbols = $this->symbolStrings($piece);
            foreach ($starts as $i => $start) {
                $length = ($starts[$i + 1] ?? count($symbols)) - $start;
                $strings[] = implode('', array_slice($symbols, $start, $length));
            }
        }
        return $strings;
    }

    /** The text of each of symbols(). @return list<string> */
    protected function symbolStrings(string $piece): array {
        return str_split($piece);
    }

    /** Token ids keyed by the index of the symbol they start at. @return array<int,int> */
    protected function encodePiece(string $piece): array {
        $ids = $this->cache[$piece] ?? null;
        if ($ids === null) {
            $ids = $this->merge($piece);
            if (strlen($piece) <= self::CACHE_PIECE_BYTES && count($this->cache) < self::CACHE_PIECES) {
                $this->cache[$piece] = $ids;
            }
        }
        return $ids;
    }

    public function encodeInChunks(string $text, int $maxTokensPerChunk): array {
        return array_chunk($this->encode($text), $maxTokensPerChunk);
    }

    public function decode(array $tokens): string {
        throw new \LogicException('BpeEncoder only encodes.');
    }

    /**
     * Merge the lowest-ranked pair, leftmost first, until none is left. Pairs wait in a heap and
     * the symbols form a linked list, so long unbroken text stays O(n log n).
     *
     * @return array<int,int> keyed like encodePiece()
     */
    private function merge(string $piece): array {
        $length = $this->symbolCount($piece);
        if ($length > self::MAX_PIECE_SYMBOLS) {
            throw new \LengthException("Unbroken text of $length symbols is too long to tokenize");
        }
        $ids = $this->symbols($piece);
        $count = count($ids);
        if ($count <= self::SCAN_SYMBOLS) {
            return $this->mergeByScan($ids);
        }
        $prev = range(-1, $count - 2);
        $next = range(1, $count);
        $heap = new \SplMinHeap();
        for ($i = 0; $i < $count - 1; $i++) {
            $merge = $this->pair($ids[$i], $ids[$i + 1]);
            if ($merge !== null) {
                $heap->insert(($merge >> self::ID_BITS) << 32 | $i);
            }
        }
        while (!$heap->isEmpty()) {
            $entry = $heap->extract();
            $at = $entry & 0xFFFFFFFF;
            $right = $next[$at];
            // Skip entries made stale by an earlier merge.
            if ($ids[$at] < 0 || $right >= $count) {
                continue;
            }
            $merge = $this->pair($ids[$at], $ids[$right]);
            if ($merge === null || $merge >> self::ID_BITS !== $entry >> 32) {
                continue;
            }
            $ids[$at] = $merge & self::ID_MASK;
            $ids[$right] = -1;
            $after = $next[$at] = $next[$right];
            if ($after < $count) {
                $prev[$after] = $at;
                $merge = $this->pair($ids[$at], $ids[$after]);
                if ($merge !== null) {
                    $heap->insert(($merge >> self::ID_BITS) << 32 | $at);
                }
            }
            $before = $prev[$at];
            if ($before >= 0) {
                $merge = $this->pair($ids[$before], $ids[$at]);
                if ($merge !== null) {
                    $heap->insert(($merge >> self::ID_BITS) << 32 | $before);
                }
            }
        }
        return array_filter($ids, static fn(int $id): bool => $id >= 0);
    }

    /** The same merge order as merge(), for short pieces. @param list<int> $ids @return array<int,int> */
    private function mergeByScan(array $ids): array {
        $starts = array_keys($ids);
        while (($last = count($ids) - 1) > 0) {
            $best = PHP_INT_MAX;
            $at = 0;
            for ($i = 0; $i < $last; $i++) {
                $merge = $this->pair($ids[$i], $ids[$i + 1]);
                if ($merge !== null && $merge < $best) {
                    $best = $merge;
                    $at = $i;
                }
            }
            if ($best === PHP_INT_MAX) {
                break;
            }
            $ids[$at] = $best & self::ID_MASK;
            array_splice($ids, $at + 1, 1);
            array_splice($starts, $at + 1, 1);
        }
        return array_combine($starts, $ids);
    }
}
