#!/usr/bin/env php
<?php
/**
 * Build the Token Calculator's tokenizer data (includes/data/tokenizers/) from the official
 * tokenizer.json files on Hugging Face. Development only: the app never downloads anything.
 *
 *   php scripts/update-tokenizers.php               download at the pinned revisions
 *   php scripts/update-tokenizers.php --source DIR  read DIR/<encoding>/tokenizer.json instead
 *
 * To move to a new release, change revision and sha256 below. Everything is checked before
 * anything is written, so a failed run leaves the existing data alone.
 *
 * The output is plain PHP returning arrays, so OPcache keeps it in shared memory:
 *   meta.php      normalizer, split patterns, boundary merges, shard count
 *   symbols.php   byte (or character) => token id
 *   merges-N.php  HfBpeEncoder::pairKey(left id, right id) => (rank << 18 | merged id), for left id % shards === N
 */
declare(strict_types=1);

ini_set('memory_limit', '-1');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../includes/hf_bpe_encoder.php';

const ID_BITS = HfBpeEncoder::ID_BITS;

const OUT_DIR = __DIR__ . '/../includes/data/tokenizers';
/** Entries per file: one big array needs ~90 MB to compile, which can exceed memory_limit. */
const SHARD_ENTRIES = 140_000;
/** Onigmo's \s (Unicode White_Space). PCRE's \s also matches U+180E, so it is spelled out. */
const SPACE = '\x{9}-\x{D}\x{20}\x{85}\x{A0}\x{1680}\x{2000}-\x{200A}\x{2028}\x{2029}\x{202F}\x{205F}\x{3000}';

/**
 * boundary_merges: the merges [left, right] that join text across a ▁ or line-break boundary.
 * HfBpeEncoder cuts text there for speed, so a change here must be looked at before it ships.
 */
const MODELS = [
    'deepseek_v4' => [
        'repo' => 'deepseek-ai/DeepSeek-V4.1-Flash-1214',
        'revision' => '1589ebaad349c28fa53ee02584ff0b48c1728522',
        'sha256' => 'c90dfa01249db1be4245780a052ede752e1361c612ac6d08e2bdada7d599476b',
        'license' => 'MIT',
        'boundary_merges' => [],
    ],
    'gemma4' => [
        'repo' => 'google/gemma-4-26B-A4B-it',
        'revision' => '4d7ae4984b7db7de8f8457170b3f1a419ee76d52',
        'sha256' => 'cc8d3a0ce36466ccc1278bf987df5f71db1719b9ca6b4118264f45cb627bfe0f',
        'license' => 'Apache-2.0',
        'boundary_merges' => [['>', '▁</']],
    ],
    'qwen3' => [
        'repo' => 'Qwen/Qwen3.8-27B',
        'revision' => '37561816e66b5b9153b1b64c10968c18c1e6f4a0',
        'sha256' => '0997f410c57a1f4e53b09e4be8f4a172d90edd9564368fb0847030937229b9f3',
        'license' => 'Apache-2.0',
        'boundary_merges' => [],
    ],
];

function fail(string $message): never {
    fwrite(STDERR, "ERROR: $message\nNothing was written.\n");
    exit(1);
}

/** GPT-2's byte => printable character table, used by ByteLevel tokenizers. */
function byte_level_chars(): array {
    $map = [];
    $extra = 256;
    for ($b = 0; $b < 256; $b++) {
        $printable = ($b >= 33 && $b <= 126) || ($b >= 161 && $b <= 172) || $b >= 174;
        $map[$b] = mb_chr($printable ? $b : $extra++, 'UTF-8');
    }
    return $map;
}

/** Translate an Onigmo split pattern to PCRE. */
function pcre_pattern(string $regex): string {
    $regex = str_replace('[^\s', '[^' . SPACE, $regex);
    $regex = str_replace(['\S', '\s'], ['[^' . SPACE . ']', '[' . SPACE . ']'], $regex);
    // DeepSeek's pattern has raw CR and LF bytes, which git would rewrite in the generated file.
    $regex = str_replace(["\r", "\n"], ['\r', '\n'], $regex);
    $pattern = '~(' . str_replace('~', '\~', $regex) . ')~u';
    if (@preg_match($pattern, '') === false) {
        fail("Split pattern does not compile: $pattern");
    }
    return $pattern;
}

/** Does a token join text across the start of a ▁ run, or either end of a line-break run? */
function crosses_boundary(string $token): bool {
    return (bool) preg_match('/[^▁]▁|[^\n]\n|\n[^\n]/u', $token);
}

/** Read and check one tokenizer.json. @return array{meta: array, symbols: array, merges: array} */
function build(string $name, array $spec, string $json): array {
    $hash = hash('sha256', $json);
    if ($hash !== $spec['sha256']) {
        fail("$name: sha256 is $hash, expected {$spec['sha256']}");
    }
    $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
    $model = $data['model'];
    if ($model['type'] !== 'BPE' || !empty($model['ignore_merges']) || !empty($model['dropout'])
        || !empty($model['continuing_subword_prefix']) || !empty($model['end_of_word_suffix'])) {
        fail("$name: unsupported BPE options");
    }
    $vocab = $model['vocab'];
    if (max($vocab) >= 1 << ID_BITS) {
        fail("$name: token ids need more than " . ID_BITS . ' bits');
    }

    $patterns = [];
    $symbols = [];
    $byteLevel = false;
    if (($data['normalizer']['type'] ?? '') === 'Replace') {
        // Gemma: spaces become ▁ first, so its split on " " never matches.
        if ($data['normalizer'] != ['type' => 'Replace', 'pattern' => ['String' => ' '], 'content' => '▁']
            || ($data['pre_tokenizer']['pattern'] ?? null) !== ['String' => ' ']
            || empty($model['byte_fallback'])) {
            fail("$name: unexpected normalizer, pre-tokenizer or byte fallback");
        }
        $normalizer = 'metaspace';
        foreach ($vocab as $token => $id) {
            $token = (string) $token;
            if (mb_strlen($token, 'UTF-8') === 1) {
                $symbols[$token] = $id;
            }
        }
        $bytes = [];
        for ($b = 0; $b < 256; $b++) {
            $bytes[$b] = $vocab[sprintf('<0x%02X>', $b)] ?? fail("$name: no fallback token for byte $b");
        }
    } else {
        $norm = $data['normalizer'];
        $normalizer = match (true) {
            $norm === null || $norm === ['type' => 'Sequence', 'normalizers' => []] => 'none',
            $norm === ['type' => 'NFC'] => 'nfc',
            default => fail("$name: unsupported normalizer"),
        };
        foreach ($data['pre_tokenizer']['pretokenizers'] as $step) {
            if ($step['type'] === 'Split' && isset($step['pattern']['Regex'])
                && $step['behavior'] === 'Isolated' && !$step['invert'] && !$byteLevel) {
                $patterns[] = pcre_pattern($step['pattern']['Regex']);
            } elseif ($step['type'] === 'ByteLevel' && !$step['add_prefix_space'] && !$step['use_regex']) {
                $byteLevel = true;
            } else {
                fail("$name: unsupported pre-tokenizer step {$step['type']}");
            }
        }
        if (!$byteLevel) {
            fail("$name: expected a ByteLevel pre-tokenizer");
        }
        $bytes = [];
        foreach (byte_level_chars() as $b => $char) {
            $bytes[$b] = $vocab[$char] ?? fail("$name: no token for byte $b");
        }
    }

    $merges = [];
    $crossing = [];
    foreach ($model['merges'] as $rank => $merge) {
        [$left, $right] = is_array($merge) ? $merge : explode(' ', $merge, 2);
        $id = $vocab[$left . $right] ?? fail("$name: merge $rank makes an unknown token");
        $key = HfBpeEncoder::pairKey(
            $vocab[$left] ?? fail("$name: merge $rank uses an unknown token"),
            $vocab[$right] ?? fail("$name: merge $rank uses an unknown token"),
        );
        $merges[$key] ??= $rank << ID_BITS | $id;
        if (!$byteLevel && crosses_boundary($left . $right)) {
            $crossing[] = [$left, $right];
        }
    }
    if ($crossing !== $spec['boundary_merges']) {
        $show = fn(array $list) => json_encode($list, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        fail("$name: merges that cross a ▁ or line-break boundary changed.\n  expected " . $show($spec['boundary_merges'])
            . "\n  found    " . $show($crossing) . "\nCheck HfBpeEncoder::cutPattern() still holds, then update boundary_merges.");
    }

    return [
        'meta' => [
            'normalizer' => $normalizer,
            'patterns' => $patterns,
            'boundary_merges' => $crossing,
            'shards' => (int) ceil(count($merges) / SHARD_ENTRIES),
        ],
        'symbols' => ['bytes' => $bytes, 'chars' => $symbols],
        'merges' => $merges,
    ];
}

function php_file(string $name, array $spec, string $body): string {
    return "<?php\n// Generated by scripts/update-tokenizers.php from {$spec['repo']} ({$spec['license']}). Do not edit.\nreturn $body;\n";
}

$options = getopt('', ['source:']);
$built = [];
foreach (MODELS as $name => $spec) {
    $from = isset($options['source'])
        ? "{$options['source']}/$name/tokenizer.json"
        : "https://huggingface.co/{$spec['repo']}/resolve/{$spec['revision']}/tokenizer.json";
    echo "Reading $from\n";
    $json = @file_get_contents($from);
    if ($json === false) {
        fail("could not read $from");
    }
    $built[$name] = build($name, $spec, $json);
}

$readme = "# Tokenizer data\n\nGenerated by `scripts/update-tokenizers.php` from each model's official `tokenizer.json`. Do not edit.\n\n"
    . "| Encoding | Repository | Revision | License | tokenizer.json SHA-256 |\n|---|---|---|---|---|\n";
foreach ($built as $name => $tokenizer) {
    $spec = MODELS[$name];
    $dir = OUT_DIR . "/$name";
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    array_map('unlink', glob("$dir/*.php"));
    file_put_contents("$dir/meta.php", php_file($name, $spec, var_export($tokenizer['meta'], true)));
    file_put_contents("$dir/symbols.php", php_file($name, $spec, var_export($tokenizer['symbols'], true)));
    $shards = array_fill(0, $tokenizer['meta']['shards'], []);
    foreach ($tokenizer['merges'] as $key => $value) {
        $shards[($key >> ID_BITS) % count($shards)][] = "$key=>$value";
    }
    foreach ($shards as $i => $entries) {
        $lines = array_map(fn($chunk) => implode(',', $chunk), array_chunk($entries, 50));
        file_put_contents("$dir/merges-$i.php", php_file($name, $spec, "[\n" . implode(",\n", $lines) . "\n]"));
        printf("%s/merges-%d.php: %s merges\n", $name, $i, number_format(count($entries)));
    }
    $readme .= "| `$name` | [{$spec['repo']}](https://huggingface.co/{$spec['repo']}) | `{$spec['revision']}` | {$spec['license']} | `{$spec['sha256']}` |\n";
}
file_put_contents(OUT_DIR . '/README.md', $readme);
echo "Done.\n";
