<?php

require_once __DIR__ . '/bpe_encoder.php';

use Yethee\Tiktoken\EncoderProvider;
use Yethee\Tiktoken\Vocab\Loader\DefaultVocabLoader;
use Yethee\Tiktoken\Vocab\Vocab;

/**
 * tiktoken encodings (o200k_base, cl100k_base, ...) with BpeEncoder's merge loop.
 * Split patterns and vocab loading come from yethee/tiktoken; token ids are the merge ranks.
 */
final class TiktokenBpeEncoder extends BpeEncoder {
    private Vocab $vocab;
    private string $pattern;

    public function __construct(string $encoding, string $vocabDir) {
        parent::__construct($encoding);
        $spec = EncoderProvider::ENCODINGS[$encoding] ?? throw new \InvalidArgumentException("Unknown encoding: $encoding");
        $this->vocab = (new DefaultVocabLoader($vocabDir))->load($spec['vocab'], $spec['hash']);
        $this->pattern = '/' . $spec['pat'] . '/u';
    }

    protected function split(string $text): array {
        if (preg_match_all($this->pattern, $text, $matches) === false) {
            throw new \RuntimeException('Split failed: ' . preg_last_error_msg());
        }
        return $matches[0];
    }

    /** A piece that is a token itself needs no merging. */
    protected function encodePiece(string $piece): array {
        $id = $this->vocab->tryGetRank($piece);
        return $id !== null ? [$id] : parent::encodePiece($piece);
    }

    protected function symbolCount(string $piece): int {
        return strlen($piece);
    }

    protected function symbols(string $piece): array {
        return array_map($this->vocab->getRank(...), str_split($piece));
    }

    protected function pair(int $left, int $right): ?int {
        $id = $this->vocab->tryGetRank($this->vocab->getToken($left) . $this->vocab->getToken($right));
        return $id === null ? null : $id << self::ID_BITS | $id;
    }
}
