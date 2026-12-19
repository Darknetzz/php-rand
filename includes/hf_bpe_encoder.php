<?php

require_once __DIR__ . '/bpe_encoder.php';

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
final class HfBpeEncoder extends BpeEncoder {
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
    public function __construct(string $encoding, string $dataDir) {
        parent::__construct($encoding);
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

    protected function split(string $text): array {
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

    protected function symbolCount(string $piece): int {
        return $this->chars === [] ? strlen($piece) : mb_strlen($piece, 'UTF-8');
    }

    protected function symbols(string $piece): array {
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

    protected function symbolStrings(string $piece): array {
        if ($this->chars === []) {
            return str_split($piece);
        }
        $strings = [];
        foreach (mb_str_split($piece, 1, 'UTF-8') as $char) {
            if ($char === '▁') {
                $strings[] = ' ';
            } elseif (isset($this->chars[$char])) {
                $strings[] = $char;
            } else {
                array_push($strings, ...str_split($char));
            }
        }
        return $strings;
    }

    protected function pair(int $left, int $right): ?int {
        return $this->merges[$left % $this->shardCount][self::pairKey($left, $right)] ?? null;
    }

    /**
     * Array key of a pair of token ids, unique per pair. PHP hashes an integer key by its low bits,
     * so the left id is mixed into them; with the plain right id there, all pairs that end in the
     * same token would collide and lookups would be far slower.
     */
    public static function pairKey(int $left, int $right): int {
        return $left << self::ID_BITS | ($right ^ ($left * 40503 & self::ID_MASK));
    }
}
