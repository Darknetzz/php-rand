<?php

/**
 * BPE encoder for Hugging Face tokenizer.json models (Token Calculator).
 *
 * yethee/tiktoken merges by token id. These tokenizers merge by an explicit list of pairs, so
 * the same vocabulary can split text differently; this follows the pair list.
 * Data: includes/data/tokenizers/<encoding>/, built by scripts/update-tokenizers.php.
 *
 * Like the tiktoken path, encode() covers the text only: no BOS or chat-template tokens, and
 * special tokens written in the text (such as <|im_end|>) are ordinary text.
 */
final class HfBpeEncoder implements \Yethee\Tiktoken\Encoder {
    public const ID_BITS = 18;
    private const ID_MASK = (1 << self::ID_BITS) - 1;
    /** Cache pieces up to this many bytes, and at most this many of them. */
    private const CACHE_PIECE_BYTES = 64;
    private const CACHE_PIECES = 20_000;
    /** Pieces up to this many symbols are merged by plain scanning, which beats a heap there. */
    private const SCAN_SYMBOLS = 24;
    /** Longest unbroken piece to merge; more would need too much memory and time for a request. */
    private const MAX_PIECE_SYMBOLS = 200_000;

    private string $normalizer;
    /** @var list<string> split patterns, applied in turn */
    private array $patterns;
    private ?string $cutPattern = null;
    private int $shardCount;
    /** @var list<array<int,int>> pairKey(left, right) => (rank << 18 | merged id) */
    private array $merges = [];
    /** @var array<int,int> */
    private array $bytes;
    /** @var array<string,int> empty for byte-level models */
    private array $chars;
    /** @var array<string,list<int>> */
    private array $cache = [];

    public function __construct(private string $encoding, string $dataDir) {
        $dir = $dataDir . '/' . $encoding;
        // Biggest files first: on a cold OPcache, compiling them needs the most memory.
        $meta = self::load("$dir/meta.php");
        $this->shardCount = $meta['shards'];
        for ($i = 0; $i < $this->shardCount; $i++) {
            $this->merges[] = self::load("$dir/merges-$i.php");
        }
        ['bytes' => $this->bytes, 'chars' => $this->chars] = self::load("$dir/symbols.php");
        $this->normalizer = $meta['normalizer'];
        $this->patterns = $meta['patterns'];
        if ($this->normalizer === 'metaspace') {
            $this->cutPattern = self::cutPattern($meta['boundary_merges']);
        }
    }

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

    /** @return list<int> */
    private function encodePiece(string $piece): array {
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
        throw new \LogicException('HfBpeEncoder only encodes.');
    }

    private static function load(string $file): array {
        if (!is_file($file)) {
            throw new \RuntimeException("Tokenizer data missing: $file");
        }
        return require $file;
    }

    /**
     * Gemma has no word splitting: merges may run across the whole text. Almost none cross into
     * a ▁ run or either end of a line-break run, so cutting there changes nothing and keeps the
     * pieces short. The tokens that do cross (built from boundary_merges) are left uncut.
     *
     * @param list<array{string,string}> $boundaryMerges
     */
    private static function cutPattern(array $boundaryMerges): string {
        $keep = '';
        foreach ($boundaryMerges as [$left, $right]) {
            $chars = mb_str_split($left . $right, 1, 'UTF-8');
            for ($i = 1; $i < count($chars); $i++) {
                $keep .= '(?!(?<=' . preg_quote(implode('', array_slice($chars, 0, $i)), '~') . ')'
                    . preg_quote(implode('', array_slice($chars, $i)), '~') . ')';
            }
        }
        return '~(?:(?<=[^▁])(?=▁)|(?<=[^\n])(?=\n)|(?<=\n)(?=[^\n]))' . $keep . '~u';
    }

    /** Normalize and split into the pieces that are merged separately. @return list<string> */
    private function split(string $text): array {
        if ($text === '') {
            return [];
        }
        if ($this->normalizer === 'metaspace') {
            return self::pregSplit($this->cutPattern, str_replace(' ', '▁', $text));
        }
        if ($this->normalizer === 'nfc') {
            $text = \Normalizer::normalize($text, \Normalizer::FORM_C);
            if ($text === false) {
                throw new \RuntimeException('NFC normalization failed');
            }
        }
        $pieces = [$text];
        foreach ($this->patterns as $pattern) {
            $next = [];
            foreach ($pieces as $piece) {
                foreach (self::pregSplit($pattern, $piece) as $part) {
                    $next[] = $part;
                }
            }
            $pieces = $next;
        }
        return $pieces;
    }

    /** Split and keep the matched text as pieces of its own. @return list<string> */
    private static function pregSplit(string $pattern, string $text): array {
        $parts = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        if ($parts === false) {
            throw new \RuntimeException('Split failed: ' . preg_last_error_msg());
        }
        return $parts;
    }

    /** Token ids of the single bytes or characters a piece starts as. @return list<int> */
    private function symbols(string $piece): array {
        $ids = [];
        if ($this->chars === []) {
            for ($i = 0, $n = strlen($piece); $i < $n; $i++) {
                $ids[] = $this->bytes[ord($piece[$i])];
            }
            return $ids;
        }
        foreach (mb_str_split($piece, 1, 'UTF-8') as $char) {
            if (isset($this->chars[$char])) {
                $ids[] = $this->chars[$char];
                continue;
            }
            // Byte fallback: one token per UTF-8 byte.
            for ($i = 0, $n = strlen($char); $i < $n; $i++) {
                $ids[] = $this->bytes[ord($char[$i])];
            }
        }
        return $ids;
    }

    /**
     * Merge the lowest-ranked pair, leftmost first, until none is left. Pairs wait in a heap and
     * the symbols form a linked list, so long unbroken text stays O(n log n).
     *
     * @return list<int>
     */
    private function merge(string $piece): array {
        $length = $this->chars === [] ? strlen($piece) : mb_strlen($piece, 'UTF-8');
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
        return array_values(array_filter($ids, static fn(int $id): bool => $id >= 0));
    }

    /** The same merge order as merge(), for short pieces. @param list<int> $ids @return list<int> */
    private function mergeByScan(array $ids): array {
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
        }
        return $ids;
    }

    /** Rank and merged id of a pair, or null when it never merges. */
    private function pair(int $left, int $right): ?int {
        return $this->merges[$left % $this->shardCount][self::pairKey($left, $right)] ?? null;
    }

    /**
     * Array key of a pair of token ids, unique per pair. PHP hashes an integer key by its low bits,
     * so the left id is mixed into them; with the plain right id there, all pairs that end in the
     * same token would collide and lookups would be hundreds of times slower.
     */
    public static function pairKey(int $left, int $right): int {
        return $left << self::ID_BITS | ($right ^ ($left * 40503 & self::ID_MASK));
    }
}
