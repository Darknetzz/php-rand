<?php

/**
 * Generate a Lucide icon HTML element
 * 
 * Creates a styled icon element using the Lucide icon font (lucide-static) with optional
 * color, size, and margin customization.
 *
 * @param string $icon The Lucide icon name (without 'icon-' prefix), see https://lucide.dev/icons. Default: "circle-question-mark"
 * @param float $rem Font size in rem units. Default: 1
 * @param string|null $color CSS color value to apply to the icon. Default: null
 * @param int $margin Bootstrap margin class value (1-5). Default: 1
 * @return string HTML string containing the styled icon element
 * 
 * @example
 * echo icon('circle-check', 1.5, '#51cf66', 2); // Green check icon, 1.5rem, margin-2
 */
function icon($icon = "circle-question-mark", $rem = 1, $color = null, $margin = 1) {
  $style = "";
  if ($color !== null) {
    $style .= "color: {$color};";
  }
  if ($rem !== 1) {
    $style .= "font-size: {$rem}rem;";
  }
  return "<i class='icon-{$icon} m-{$margin}' style='{$style}' aria-hidden='true'></i>";
}

/**
 * Brand logo from images/brands/, coloured by .brand-icon--{$brand} in style.css.
 *
 * @param string|null $brand Icon name, e.g. "claude"; null or "" = no icon
 */
function brand_icon(?string $brand): string {
  if ($brand === null || $brand === '') {
    return '';
  }
  return '<span class="brand-icon brand-icon--' . htmlspecialchars($brand, ENT_QUOTES, 'UTF-8') . '" aria-hidden="true"></span>';
}

/**
 * Pill link to the GitHub repository (dashboard header, About modal).
 */
function github_button(): string {
  return '<a href="' . REPO_URL . '" target="_blank" rel="noopener noreferrer" class="pill-btn">'
    . '<svg viewBox="0 0 16 16" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8z"/></svg>'
    . 'GitHub</a>';
}

/**
 * Bootstrap button color class honoring the global BTN_OUTLINE setting.
 *
 * @param string $color Bootstrap color name, e.g. "primary", "light", "danger"
 * @return string "btn-{$color}" or "btn-outline-{$color}"
 *
 * @example
 * echo "<button class='btn btn-sm " . btnClass('light') . "'>Copy</button>";
 */
function btnClass(string $color): string {
  return (BTN_OUTLINE ? 'btn-outline-' : 'btn-') . $color;
}

/**
 * Generate a Bootstrap Alert component
 * 
 * Creates a dismissible Bootstrap alert box with contextual styling and icons.
 * Automatically selects appropriate icon based on alert type (danger, warning, success, info).
 *
 * @param string $message The message text to display in the alert
 * @param string $type The alert type: 'success', 'danger', 'warning', or 'info'. Default: 'success'
 * @return string HTML string containing a complete alert component
 * 
 * @example
 * echo alert('Operation completed!', 'success');
 * echo alert('An error occurred!', 'danger');
 */
function alert($message, $type = 'success') {
  $icon = "";
  if ($type == "danger") {
    $icon = icon("triangle-alert");
  }
  if ($type == "warning") {
    $icon = icon("circle-alert");
  }
  if ($type == "success") {
    $icon = icon("circle-check");
  }
  if ($type == "info") {
    $icon = icon("info");
  }
  return "
  <div class='alert alert-{$type} alert-dismissible fade show' style='margin:15px;' role='alert'>
    {$icon} {$message}
    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
  </div>
  ";
}

/**
 * Generate a loading spinner component
 * 
 * Creates a styled spinner animation with accompanying text for loading states.
 * Supports different spinner types (border, grow) and Bootstrap color classes.
 *
 * @param string $text The text to display below the spinner
 * @param string $type The spinner type: 'border' or 'grow'. Default: 'border'
 * @param string $color Bootstrap color class: 'primary', 'success', 'danger', etc. Default: 'primary'
 * @return string HTML string containing the spinner component
 * 
 * @example
 * echo spinner('Loading...', 'border', 'primary');
 * echo spinner('Processing', 'grow', 'success');
 */
function spinner(string $text, string $type = "border", string $color = "primary") {
  return '
      <div class="spinner-container">
          <div class="spinner-'.$type.' text-'.$type.'" role="status">
              <span class="visually-hidden">'.$text.'</span>
          </div>
          <span class="spinner-text">'.$text.'</span>
      </div>
  ';
}

/**
 * Sanitize a string for URL-friendly slugs
 * 
 * Converts spaces to hyphens, removes special characters, and collapses multiple
 * consecutive hyphens into single hyphens. Useful for creating URL slugs and 
 * valid HTML identifiers.
 *
 * @param string $string The string to sanitize
 * @return string The sanitized string with only alphanumeric characters and hyphens
 * 
 * @example
 * sanitizeString('Hello World!');      // Returns: 'hello-world'
 * sanitizeString('Test--String');      // Returns: 'test-string'
 */
function sanitizeString($string) {
  $string = str_replace(' ', '-', $string);                 // Replaces all spaces with hyphens.
  $string = preg_replace('/[^A-Za-z0-9\-]/', '', $string);  // Removes special chars.
  $string = preg_replace('/-+/', '-', $string);             // Replaces multiple hyphens with single one.
  return $string;
}

/**
 * Display a cleaned and trimmed random string
 * 
 * Outputs an HTML h4 heading containing a random string with its length.
 * Primarily used for displaying generated random strings to users.
 *
 * @param string $randomString The random string to clean and display
 * @param int|null $digitsint The length/digit count to display in the output
 * @return void Echoes the formatted output directly
 * 
 * @example
 * cleanString('abc123xyz', 9); // Outputs: "Your 9 character string: abc123xyz"
 */
function cleanString($randomString, $digitsint = null) {
  $randomString = $randomString;
  $randomString = trim($randomString);
  echo "<h4><b>Your $digitsint character string: </b>";
  print_r($randomString);
  echo "</h4>";
}

/**
 * Clean and return a trimmed string
 * 
 * Trims whitespace from a string and returns it. Useful as a simple string
 * cleaning function for preprocessing user input or generated strings.
 *
 * @param string $randomString The string to clean and return
 * @return string The cleaned and trimmed string
 * 
 * @example
 * $clean = returnClean('  hello world  '); // Returns: 'hello world'
 */
function returnClean($randomString) {
  $randomString = $randomString;
  $randomString = trim($randomString);
  return print_r($randomString, true);
}

/**
 * Format output content with styling and optional response type handling
 * 
 * Converts various content types into formatted HTML output with Bootstrap
 * styling. Handles arrays (JSON encoding), optional HTML escaping, and line
 * break conversion for text responses.
 *
 * @param string|array $response The response content to format. Arrays are JSON-encoded
 * @param int $size The heading size (1-6) for HTML response format. Default: 4
 * @param string $type Bootstrap color type for styling: 'success', 'danger', 'warning', 'info'. Default: 'success'
 * @param string $responsetype Response format type: 'html' or 'text'. Default: 'html'
 *                              'text' adds HTML escaping and nl2br conversion
 * @return string Formatted HTML output, or trimmed text response
 * 
 * @example
 * echo formatOutput("Success!", 4, "success");
 * echo formatOutput(['key' => 'value'], 5, "info", "html");
 * echo formatOutput("<b>Error</b>", 4, "danger", "text");
 */
function formatOutput($response, $size = 4, $type = "success", $responsetype = "html") {

  if (is_array($response)) {
    $response = json_encode($response, JSON_PRETTY_PRINT);
  }

  if (empty($response)) {
    $response = "No output";
  }

  if ($responsetype == "text") {
    $response = htmlspecialchars($response, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $response = nl2br($response);
  }

  if ($responsetype == "html") {
    $response = "
    <h$size class='output bg-$type-subtle text-$type-emphasis rounded-3' style='padding:20px;'>
    {$response}
    </h$size>
    ";
  }

  // if ($responsetype == "text") {
  //   header('Content-Type: text/plain; charset=utf-8');
  //   header('Content-Disposition: attachment; filename="output.txt"');
  //   header('Expires: 0');
  //   header('Cache-Control: must-revalidate');
  //   header('Pragma: public');
  // }

  return trim($response);
}


/* ===================================================================== */
/*                           FUNCTION: str_rot                           */
/* ===================================================================== */
/**
 * Perform ROT (rotate cipher) transformation on a string
 * 
 * Rotates each letter in a string by n positions in the alphabet. Handles both
 * uppercase and lowercase letters independently. ROT13 is a special case that
 * uses PHP's built-in str_rot13() for efficiency.
 *
 * @param string $s The string to rotate
 * @param int $n The number of positions to rotate (0-25). Default: 13 (ROT13)
 *              Negative values wrap around. Values > 25 are modulo 26
 * @return string The rotated string with non-letter characters unchanged
 * 
 * @example
 * str_rot('hello', 13);  // Returns: 'uryyb' (ROT13)
 * str_rot('hello', 1);   // Returns: 'ifmmp' (ROT1)
 * str_rot('ABC', 3);     // Returns: 'DEF'
 */
function str_rot($s, $n = 13) {
  static $letters = 'AaBbCcDdEeFfGgHhIiJjKkLlMmNnOoPpQqRrSsTtUuVvWwXxYyZz';
  $n = (int)$n % 26;
  if (!$n) return $s;
  if ($n < 0) $n += 26;
  if ($n == 13) return str_rot13($s);
  $rep = substr($letters, $n * 2) . substr($letters, 0, $n * 2);
  return strtr($s, $letters, $rep);
}

/**
 * Split a UTF-8 string into characters (not bytes).
 *
 * @return array<int, string>
 */
function utf8_chars(string $s): array {
  return $s === '' ? [] : mb_str_split($s, 1, 'UTF-8');
}

/**
 * Reverse a UTF-8 string character by character.
 */
function utf8_reverse(string $s): string {
  return implode('', array_reverse(utf8_chars($s)));
}

/**
 * Shuffle the characters of a UTF-8 string (rng_shuffle(): Fisher–Yates with random_int()).
 */
function utf8_shuffle(string $s): string {
  return implode('', rng_shuffle(utf8_chars($s)));
}

/**
 * Swap upper and lower case for every letter, including non-ASCII (å ↔ Å).
 */
function utf8_invert_case(string $s): string {
  $out = '';
  foreach (utf8_chars($s) as $c) {
    $upper = mb_strtoupper($c, 'UTF-8');
    $out .= ($c === $upper) ? mb_strtolower($c, 'UTF-8') : $upper;
  }
  return $out;
}

/**
 * Transliterate a UTF-8 string to ASCII (æ → ae, ø → o, é → e) where possible.
 * Characters with no ASCII equivalent are left for the caller to strip.
 */
function utf8_to_ascii(string $s): string {
  if (class_exists('Transliterator')) {
    $t = Transliterator::create('Any-Latin; Latin-ASCII');
    if ($t !== null) {
      $out = $t->transliterate($s);
      if ($out !== false) {
        return $out;
      }
    }
  }
  $out = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
  return $out === false ? $s : $out;
}

/**
 * Levenshtein distance counted in UTF-8 characters (PHP's levenshtein() counts bytes,
 * so "a" → "å" would cost 2). Same cost parameters as levenshtein().
 */
function utf8_levenshtein(string $s1, string $s2, int $ins = 1, int $rep = 1, int $del = 1): int {
  $a = utf8_chars($s1);
  $b = utf8_chars($s2);
  $m = count($a);
  $n = count($b);
  $prev = [];
  for ($j = 0; $j <= $n; $j++) {
    $prev[$j] = $j * $ins;
  }
  for ($i = 1; $i <= $m; $i++) {
    $cur = [$i * $del];
    for ($j = 1; $j <= $n; $j++) {
      $cur[$j] = min(
        $prev[$j] + $del,
        $cur[$j - 1] + $ins,
        $prev[$j - 1] + ($a[$i - 1] === $b[$j - 1] ? 0 : $rep)
      );
    }
    $prev = $cur;
  }
  return $prev[$n];
}


/**
 * Generate a random string from specified character sets
 * 
 * Creates a random string of specified length using selected character sets:
 * alphanumeric (a), lowercase (l), uppercase (u), numbers (n), symbols (s),
 * extended Unicode (e), and custom characters (c). Can combine multiple sets.
 *
 * @param string $charsets Flags for character sets to include:
 *                         'a' = alphanumeric 0-9a-zA-Z
 *                         'l' = lowercase a-z
 *                         'u' = uppercase A-Z
 *                         'n' = numbers 0-9
 *                         's' = symbols: !#¤%&/() = ?;: -_.,'\"*^<>{}[]@~+´`
 *                         'e' = extended: ƒ†‡™•
 *                         'x' = hexadecimal lowercase 0-9a-f
 *                         'X' = hexadecimal uppercase 0-9A-F
 *                         'c' = custom characters (requires $cchars parameter)
 * @param int|null $length The length of the string to generate. Required
 * @param string|null $cchars Custom characters to include when 'c' is in $charsets
 * @param array $opts Optional: 'avoidAmbiguous' => bool, 'min' / 'max' => [type => int|null]
 *                    (types: n/l/u/s, see stringgen_char_type())
 * @return string Random string of specified length, or "[empty]" if no valid character sets
 *
 * @example
 * genStr('a', 12);             // 12 chars: alphanumeric
 * genStr('lun', 12);           // 12 chars: lowercase, uppercase, numbers
 * genStr('luns', 20);          // 20 chars: lowercase, uppercase, numbers, symbols
 * genStr('lunc', 15, '!@#');   // 15 chars: lowercase, uppercase, numbers, custom
 * genStr('luns', 16, null, ['min' => ['n' => 2], 'max' => ['s' => 1], 'avoidAmbiguous' => true]);
 */
function genStr(string $charsets, ?int $length = null, $cchars = null, array $opts = []) {
    return stringgen_generate($charsets, (int) $length, $cchars, $opts, false);
}

/** Characters dropped by "Avoid ambiguous characters" (look-alikes such as 0/O, 1/l/I). */
const STRINGGEN_AMBIGUOUS_CHARS = '0Oo1lI|';

/** Character types that can be given a min/max count, in display order. */
const STRINGGEN_CHAR_TYPES = [
    'n' => 'Numbers',
    'l' => 'Lowercase',
    'u' => 'Uppercase',
    's' => 'Special',
];

/**
 * Classify a character for max-count limits.
 *
 * @return string 'n' (digit), 'l' (lowercase), 'u' (uppercase) or 's' (anything else)
 */
function stringgen_char_type(string $ch): string {
    if (preg_match('/^\p{Nd}$/u', $ch)) return 'n';
    if (preg_match('/^\p{Ll}$/u', $ch)) return 'l';
    if (preg_match('/^\p{Lu}$/u', $ch)) return 'u';
    return 's';
}

/**
 * Validate generation options against a character pool.
 *
 * @param array<int, string> $pool Character pool
 * @param int $length Requested length
 * @param array<string, int|null> $max Max count per type (null/missing = unlimited)
 * @param array<string, int|null> $min Min count per type (null/missing/0 = no minimum)
 * @return string|null Error message, or null when a string of $length can be built
 */
function stringgen_validate_limits(array $pool, int $length, array $max, array $min = []): ?string {
    if (empty($pool)) {
        return "No characters left to choose from with the selected options.";
    }
    $types = array_unique(array_map('stringgen_char_type', $pool));
    $minTotal = 0;
    foreach ($min as $type => $count) {
        if (!$count) {
            continue;
        }
        $label = STRINGGEN_CHAR_TYPES[$type] ?? $type;
        if (!in_array($type, $types, true)) {
            return "Min {$label} is {$count}, but the selected sets have no {$label} characters.";
        }
        if (isset($max[$type]) && $count > $max[$type]) {
            return "Min {$label} ({$count}) is higher than Max {$label} ({$max[$type]}).";
        }
        $minTotal += $count;
    }
    if ($minTotal > $length) {
        return "The min limits need at least {$minTotal} characters, but the length is {$length}. Lower a limit or lengthen the string.";
    }
    $capacity = 0;
    foreach ($types as $type) {
        $limit = $max[$type] ?? null;
        if ($limit === null) {
            return null; // at least one unlimited type in the pool
        }
        $capacity += $limit;
    }
    if ($capacity < $length) {
        return "The max limits allow at most {$capacity} characters with the selected sets, but the length is {$length}. Raise a limit or shorten the string.";
    }
    return null;
}

/**
 * Generate a random string with optional per-type min and max counts.
 *
 * Each type's minimum is drawn first from that type's characters, then the
 * rest is drawn one at a time from the pool, dropping a type once it reaches
 * its max. When limits apply, the result is shuffled afterwards so the forced
 * and capped types are not clustered at the start.
 *
 * @param array $opts 'avoidAmbiguous' => bool, 'min' / 'max' => [type => int|null]
 * @param bool $crypto Use random_int() (CSPRNG) instead of mt_rand()
 * @return string Generated string, or "[empty]" if the pool is empty or limits can't be met
 */
function stringgen_generate(string $charsets, int $length, $cchars, array $opts, bool $crypto): string {
    $pool = stringgen_charset_chars($charsets, $cchars, !empty($opts['avoidAmbiguous']));
    $max = array_filter($opts['max'] ?? [], static fn($v) => $v !== null);
    $min = array_filter($opts['min'] ?? [], static fn($v) => !empty($v));
    if (stringgen_validate_limits($pool, $length, $max, $min) !== null) {
        return "[empty]";
    }
    $rand = $crypto ? 'random_int' : 'mt_rand';

    if (empty($max) && empty($min)) {
        $last = count($pool) - 1;
        $str = '';
        for ($i = 0; $i < $length; $i++) {
            $str .= $pool[$rand(0, $last)];
        }
        return $str;
    }

    $byType = [];
    foreach ($pool as $ch) {
        $byType[stringgen_char_type($ch)][] = $ch;
    }
    $used = array_fill_keys(array_keys($byType), 0);
    $out = [];
    foreach ($min as $type => $count) {
        $chars = $byType[$type];
        for ($i = 0; $i < $count; $i++) {
            $out[] = $chars[$rand(0, count($chars) - 1)];
        }
        $used[$type] += $count;
    }
    $buildAvailable = static function () use ($byType, &$used, $max): array {
        $avail = [];
        foreach ($byType as $type => $chars) {
            if (!isset($max[$type]) || $used[$type] < $max[$type]) {
                array_push($avail, ...$chars);
            }
        }
        return $avail;
    };
    $available = $buildAvailable();
    for ($i = count($out); $i < $length; $i++) {
        $ch = $available[$rand(0, count($available) - 1)];
        $out[] = $ch;
        $type = stringgen_char_type($ch);
        $used[$type]++;
        if (isset($max[$type]) && $used[$type] >= $max[$type]) {
            $available = $buildAvailable();
        }
    }
    // Fisher–Yates with the same RNG, so forced/capped types land in random positions
    for ($i = count($out) - 1; $i > 0; $i--) {
        $j = $rand(0, $i);
        [$out[$i], $out[$j]] = [$out[$j], $out[$i]];
    }
    return implode('', $out);
}

/**
 * Build the unique character pool for string generation.
 *
 * @param string $charsets Character set flags (a/l/u/n/s/e/x/X/c)
 * @param string|null $cchars Custom characters when 'c' is in $charsets
 * @param bool $avoidAmbiguous Drop look-alike characters (STRINGGEN_AMBIGUOUS_CHARS)
 * @return array<int, string> Unique character pool (multibyte-safe)
 */
function stringgen_charset_chars(string $charsets, $cchars = null, bool $avoidAmbiguous = false): array {
    $flags = utf8_chars($charsets);
    $pool = [];
    if (in_array('a', $flags, true)) {
        $pool = array_merge($pool, range('a', 'z'), range('A', 'Z'), array_map('strval', range(0, 9)));
    }
    if (in_array('l', $flags, true)) {
        $pool = array_merge($pool, range('a', 'z'));
    }
    if (in_array('u', $flags, true)) {
        $pool = array_merge($pool, range('A', 'Z'));
    }
    if (in_array('n', $flags, true)) {
        $pool = array_merge($pool, array_map('strval', range(0, 9)));
    }
    if (in_array('s', $flags, true)) {
        $pool = array_merge($pool, utf8_chars("!#¤%&\/() = ?;: -_.,'\"*^<>{}[]@~+´`"));
    }
    if (in_array('e', $flags, true)) {
        $pool = array_merge($pool, utf8_chars("ƒ†‡™•"));
    }
    if (in_array('x', $flags, true)) {
        $pool = array_merge($pool, utf8_chars('0123456789abcdef'));
    }
    if (in_array('X', $flags, true)) {
        $pool = array_merge($pool, utf8_chars('0123456789ABCDEF'));
    }
    if (in_array('c', $flags, true) && !empty($cchars)) {
        $pool = array_merge($pool, utf8_chars((string) $cchars));
    }
    $pool = array_unique(array_map('strval', $pool), SORT_STRING);
    if ($avoidAmbiguous) {
        $pool = array_diff($pool, utf8_chars(STRINGGEN_AMBIGUOUS_CHARS));
    }
    return array_values($pool);
}

/**
 * Generate a random string using cryptographically secure random_int()
 * 
 * Uses random_int() for cryptographically secure randomness, suitable for
 * security-critical applications like tokens, passwords, and keys.
 *
 * @param string $charsets Character set flags (a=alphanumeric, l=lowercase, u=uppercase, n=numbers, s=symbols, e=extended, x/X=hex lower/upper, c=custom)
 * @param int $length Length of the generated string
 * @param string|null $cchars Custom characters if 'c' is in charsets
 * @param array $opts Same as genStr(): 'avoidAmbiguous', 'min', 'max'
 * @return string Randomly generated string
 */
function genStrCrypto(string $charsets, ?int $length = null, $cchars = null, array $opts = []) {
    // random_int() is CSPRNG-backed and unbiased (no modulo bias for pool sizes that don't divide 256)
    return stringgen_generate($charsets, (int) $length, $cchars, $opts, true);
}


/* ───────────────────────────────────────────────────────────────────── */
/**
 * Shared random number source.
 *
 * Secure by default: rng_int()/rng_bytes() use random_int()/random_bytes() (CSPRNG).
 * After rng_seed($seed) they switch to the seeded Mersenne Twister (mt_rand) so output
 * is reproducible. Seeded output is NOT cryptographically secure; rng_seed(null)
 * switches back to secure mode.
 */
function rng_seed(?int $seed): void {
  $GLOBALS['__rng_seeded'] = $seed !== null;
  if ($seed !== null) {
    mt_srand($seed);
  }
}

/** True when rng_* helpers use the seeded (non-secure) generator. */
function rng_is_seeded(): bool {
  return !empty($GLOBALS['__rng_seeded']);
}

/** Random integer in [$min, $max]: random_int() when secure, mt_rand() when seeded. */
function rng_int(int $min, int $max): int {
  return rng_is_seeded() ? mt_rand($min, $max) : random_int($min, $max);
}

/** Random element of a non-empty array (keys are ignored). */
function rng_pick(array $list) {
  $values = array_values($list);
  return $values[rng_int(0, count($values) - 1)];
}

/**
 * Shuffle a list (Fisher–Yates with rng_int(): random_int(), or mt_rand() when seeded).
 * Unlike shuffle(), this is cryptographically secure by default. Keys are reset.
 */
function rng_shuffle(array $list): array {
  $list = array_values($list);
  for ($i = count($list) - 1; $i > 0; $i--) {
    $j = rng_int(0, $i);
    [$list[$i], $list[$j]] = [$list[$j], $list[$i]];
  }
  return $list;
}

/** $length random bytes: random_bytes() when secure, mt_rand() bytes when seeded. */
function rng_bytes(int $length): string {
  if (!rng_is_seeded()) {
    return random_bytes($length);
  }
  $out = '';
  for ($i = 0; $i < $length; $i++) {
    $out .= chr(mt_rand(0, 255));
  }
  return $out;
}

/**
 * Uniform random GMP integer in [$min, $max] (rejection sampling over rng_bytes(), no modulo bias).
 * Replaces gmp_random_range(), which is neither a CSPRNG nor seeded by mt_srand().
 */
function rng_gmp_range(\GMP $min, \GMP $max): \GMP {
  $span = gmp_sub($max, $min);
  if (gmp_sign($span) < 0) {
    throw new \ValueError('rng_gmp_range(): $min must be <= $max');
  }
  if (gmp_sign($span) === 0) {
    return $min;
  }
  $bits = strlen(gmp_strval($span, 2));
  $bytes = intdiv($bits + 7, 8);
  $topMask = (1 << ($bits - 8 * ($bytes - 1))) - 1;
  do {
    $raw = rng_bytes($bytes);
    $raw[0] = chr(ord($raw[0]) & $topMask);
    $n = gmp_import($raw);
  } while (gmp_cmp($n, $span) > 0);
  return gmp_add($min, $n);
}

/**
 * Notice telling the user which random source produced the output.
 *
 * @param string|null $insecureSource Null for random_int() (secure); otherwise a short
 *                                    description of the non-secure source used.
 */
function rng_source_notice(?string $insecureSource = null): string {
  if ($insecureSource === null) {
    return "<div class='alert alert-success rng-notice'>" . icon('shield-check')
      . " <strong>Cryptographically Secure Random</strong> - Generated using random_int()</div>";
  }
  return "<div class='alert alert-warning rng-notice'>" . icon('shield-alert')
    . " <strong>Not cryptographically secure</strong> - Generated using "
    . htmlspecialchars($insecureSource, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</div>";
}

/**
 * Badge with the entropy in bits and a rough strength label
 * (< 40 weak, < 60 fair, < 80 strong, otherwise very strong).
 */
function entropy_badge_html(float $bits): string {
  [$label, $color] = match (true) {
    $bits < 40 => ['Weak', 'danger'],
    $bits < 60 => ['Fair', 'warning'],
    $bits < 80 => ['Strong', 'info'],
    default => ['Very strong', 'success'],
  };
  return "<span class='badge text-bg-{$color} entropy-badge' title='Entropy: how many guesses an attacker who knows the method needs (2^bits)'>"
    . icon('shield') . ' ' . num_html($bits, 1) . " bits &middot; {$label}</span>";
}

/**
 * The EFF large wordlist (7,776 words, CC BY 3.0, https://www.eff.org/dice) from
 * includes/data/eff_large_wordlist.txt ("11111<TAB>abacus" lines). Loaded once per request.
 *
 * @return list<string>
 */
function passphrase_wordlist(): array {
  static $words = null;
  if ($words === null) {
    $words = [];
    $lines = @file(__DIR__ . '/data/eff_large_wordlist.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
      if (preg_match('/^\d{5}\t(\S+)/', $line, $m)) {
        $words[] = $m[1];
      }
    }
  }
  return $words;
}

/**
 * Lorem ipsum vocabulary (includes/data/lorem_words.txt), shared with the
 * random-fill buttons in js/rand.js through window.RAND_LOREM_WORDS (index.php).
 *
 * @return list<string>
 */
function lorem_words(): array {
  static $words = null;
  if ($words === null) {
    $words = @file(__DIR__ . '/data/lorem_words.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: ['lorem', 'ipsum'];
  }
  return $words;
}

/**
 * Fields the Placeholder Data tool can generate, label by key.
 *
 * @return array<string,string>
 */
function fake_data_fields(): array {
  return [
      'name' => 'Name',
      'email' => 'Email',
      'username' => 'Username',
      'phone' => 'Phone',
      'address' => 'Address',
      'ipv4' => 'IPv4',
      'ipv6' => 'IPv6',
      'mac' => 'MAC address',
      'url' => 'URL',
      'date' => 'Date',
  ];
}

/**
 * Generate an HTML submit button element
 * 
 * Creates a styled Bootstrap submit button with icon and text. Commonly used
 * for tool action buttons in forms.
 *
 * @param string $value The value attribute sent with form submission. Default: ""
 * @param string $name The name attribute of the button. Default: "action"
 * @param string $text The button text/label to display. Default: "Generate"
 * @param string $icon Lucide icon name (without 'icon-' prefix), or 'dice' for special styling. Default: "dice"
 * @param string $size Bootstrap button size class: 'sm', 'lg'. Default: "lg"
 * @return string HTML submit button element
 * 
 * @example
 * echo submitBtn('hash', 'action', 'Generate Hash', 'key-round');
 * echo submitBtn('spin', 'action', 'Spin', 'dice', 'lg');
 */
function submitBtn(string $value = "", string $name = "action", string $text = "Generate", string $icon = "dice", string $size = "lg") {
  $icon = ($icon == "dice") ? "<span class='dice'></span> " : icon($icon);
  // The button already has an icon: drop a leading emoji from the label so it doesn't show two.
  $text = preg_replace('/^[\x{1F000}-\x{1FFFF}\x{2600}-\x{27BF}]\x{FE0F}?\s*/u', '', $text);
  return '
    <button name="'.$name.'" value="'.$value.'" type="submit" class="genBtn btn btn-success btn-'.$size.' my-3">
      '.$icon.' '.$text.'
    </button>';
}

/**
 * Shared "Use custom seed" switch and seed input, read back with req_seed().
 * Fields are named "{$prefix}useseed" and "{$prefix}seed"; rand.js shows the input
 * while the switch is on ([data-seed-toggle]).
 *
 * @param string $prefix Field name prefix, e.g. "numgen" or "dice_"
 * @param string $what   What the seed makes reproducible, e.g. "numbers" or "rolls"
 */
function seed_field_html(string $prefix, string $what = 'results'): string {
  $p = htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8');
  $w = htmlspecialchars($what, ENT_QUOTES, 'UTF-8');
  $W = htmlspecialchars(ucfirst($what), ENT_QUOTES, 'UTF-8');
  return <<<HTML
<div class="mb-3" data-seed-field>
    <div class="form-check form-switch">
        <input type="checkbox" class="form-check-input" id="{$p}useseed" name="{$p}useseed" value="1" data-seed-toggle>
        <label class="form-check-label" for="{$p}useseed">Use custom seed (for reproducible {$w})</label>
        <small class="text-muted d-block">{$W} are cryptographically secure (random_int()) by default. A seed switches to mt_rand(), which is reproducible but not secure.</small>
    </div>
    <div class="mt-2" data-seed-input style="display:none;">
        <label class="form-label" for="{$p}seed">Seed value</label>
        <input type="text" name="{$p}seed" id="{$p}seed" class="form-control" value="" placeholder="Digits only, 1–17 digits" inputmode="numeric" autocomplete="off" style="font-family: monospace;">
    </div>
</div>
HTML;
}

/**
 * Container for a tool's "Recent results" list, kept in localStorage by rand.js
 * (renderResultHistory()). Results are added from data-history-* attributes on the
 * tool's response (see dice_tray_html()).
 *
 * @param string $tool Storage key, usually the form's action (e.g. "dice_roll")
 */
function result_history_html(string $tool): string {
  $t = htmlspecialchars($tool, ENT_QUOTES, 'UTF-8');
  return "<div class='rand-history mt-4' data-history='{$t}' hidden></div>";
}

/**
 * Shared private-key passphrase UI: off by default, with an explicit enable toggle.
 *
 * @param array{
 *   id_prefix: string,
 *   help?: string,
 *   wrapper_class?: string,
 *   input_placeholder?: string
 * } $opts
 */
function crypto_passphrase_field_html(array $opts): string {
  $idPrefix = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($opts['id_prefix'] ?? 'crypto')) ?: 'crypto';
  $toggleId = $idPrefix . 'PassphraseEnabled';
  $inputId = $idPrefix . 'Passphrase';
  $wrapperClass = trim((string) ($opts['wrapper_class'] ?? 'mb-4'));
  $help = (string) ($opts['help'] ?? 'When disabled, the private key is exported unencrypted. Passphrase protection is available in server/auto modes; client-only mode disables this option.');
  $placeholder = (string) ($opts['input_placeholder'] ?? 'Enter a passphrase to encrypt the private key');
  $safeToggleId = htmlspecialchars($toggleId, ENT_QUOTES, 'UTF-8');
  $safeInputId = htmlspecialchars($inputId, ENT_QUOTES, 'UTF-8');
  $safeWrapperClass = htmlspecialchars($wrapperClass, ENT_QUOTES, 'UTF-8');
  $safeHelp = htmlspecialchars($help, ENT_QUOTES, 'UTF-8');
  $safePlaceholder = htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8');

  return <<<HTML
<div class="{$safeWrapperClass}" data-crypto-passphrase-field>
    <div class="form-check form-switch mb-2">
        <input
            class="form-check-input"
            type="checkbox"
            role="switch"
            name="passphrase_enabled"
            value="1"
            id="{$safeToggleId}"
            autocomplete="off"
        >
        <label class="form-check-label" for="{$safeToggleId}">
            <strong>Protect private key with a passphrase</strong>
        </label>
    </div>
    <div class="d-none" data-crypto-passphrase-input>
        <label for="{$safeInputId}" class="form-label"><strong>Passphrase</strong></label>
        <input
            type="text"
            name="passphrase"
            id="{$safeInputId}"
            class="form-control form-control-lg"
            placeholder="{$safePlaceholder}"
            data-original-placeholder="{$safePlaceholder}"
            disabled
            autocomplete="off"
        >
        <div class="form-text">{$safeHelp}</div>
    </div>
</div>
HTML;
}

/* ────────────────────────────────────────────────────────────────────────── */
/*                   FUNCTION:      pageIcon                                  */
/* ────────────────────────────────────────────────────────────────────────── */
// function pageIcon($page) {
//   if ($page == "dashboard") {
//     $icon = "house";
//   }
//   if ($page == "logogen") {
//     $icon = "image";
//   }
//   if ($page == "encoding") {
//     $icon = "file-earmark-binary-fill";
//   }
//   if ($page == "hash") {
//     $icon = "key-fill";
//   }
//   if ($page == "number_tools") {
//     $icon = "123";
//   }
//   if ($page == "openssl") {
//     $icon = "key-fill";
//   }
//   if ($page == "rot") {
//     $icon = "arrow-clockwise";
//   }
//   if ($page == "spin_the_wheel") {
//     $icon = "circle-fill";
//   }
//   if ($page == "string_tools") {
//     $icon = "alphabet";
//   }
//   if ($page == "serialization") {
//     $icon = "list-ol";
//   }
//   if ($page == "datetime") {
//     $icon = "clock";
//   }
//   if ($page == "networking") {
//     $icon = "globe";
//   }
//   if (empty($icon)) {
//     $icon = "question-octagon";
//   }
//   return icon($icon);
// }

/* ───────────────────────────────────────────────────────────────────── */
/*                FUNCTION:     listModules                              */
/* ───────────────────────────────────────────────────────────────────── */
// function listModules() {
//   foreach (glob("modules/*.php") as $module) {

//     $name       = str_replace('!', '', basename($module, '.php'));
//     $formalname = ucwords(str_replace('_', ' ', $name));
//     $modules[]  = [
//       "icon"       => pageIcon($name),
//       "formalName" => $formalname,
//       "name"       => $name
//     ];
//   }

//   return $modules;
// }


/* ───────────────────────────────────────────────────────────────────── */
/**
 * Convert a digit range to a numeric range [from, to].
 * 1 digit = 1–9, 2 digits = 10–99, etc.
 *
 * @param int $minDigits Minimum number of digits
 * @param int $maxDigits Maximum number of digits
 * @return array{0: int, 1: int}|null [from, to] or null if invalid
 */
function max_configurable_numgen_digits(): int {
  return 50;
}

function max_supported_numgen_digits(): int {
  $maxIntString = (string) PHP_INT_MAX;
  $digitCount = strlen($maxIntString);
  if ($maxIntString === str_repeat('9', $digitCount)) {
    return $digitCount;
  }
  return $digitCount - 1;
}

function max_native_numgen_value_digits(): int {
  return strlen((string) PHP_INT_MAX);
}

function resolve_numgen_digit_bounds(array $req): ?array {
  $mode = isset($req['numgen_digit_mode']) && $req['numgen_digit_mode'] === 'fixed' ? 'fixed' : 'range';
  $maxDigitsAllowed = max_configurable_numgen_digits();

  if ($mode === 'fixed' && isset($req['numgendigits'])) {
    $digits = (int) $req['numgendigits'];
    if ($digits >= 1 && $digits <= $maxDigitsAllowed) {
      return [$digits, $digits];
    }
    return null;
  }

  $minDigits = isset($req['numgenmindig']) ? (int) $req['numgenmindig'] : 0;
  $maxDigits = isset($req['numgenmaxdig']) ? (int) $req['numgenmaxdig'] : 0;
  if ($minDigits < 1 || $maxDigits < 1 || $minDigits > $maxDigits || $maxDigits > $maxDigitsAllowed) {
    return null;
  }

  return [$minDigits, $maxDigits];
}

function pow10_int_or_null(int $exp): ?int {
  if ($exp < 0) {
    return null;
  }
  $value = 1;
  for ($i = 0; $i < $exp; $i++) {
    if ($value > intdiv(PHP_INT_MAX, 10)) {
      return null;
    }
    $value *= 10;
  }
  return $value;
}

function digit_range_to_numeric(int $minDigits, int $maxDigits): ?array {
  $minDigits = (int) $minDigits;
  $maxDigits = (int) $maxDigits;
  $maxSupportedDigits = max_supported_numgen_digits();
  if ($minDigits < 1 || $maxDigits < 1 || $minDigits > $maxDigits || $maxDigits > $maxSupportedDigits) {
    return null;
  }

  $from = pow10_int_or_null($minDigits - 1);
  $toPow = pow10_int_or_null($maxDigits);
  if ($from === null || $toPow === null) {
    return null;
  }
  $to = $toPow - 1;

  return [$from, $to];
}

/**
 * Resolve number generator digit range from request (fixed length or min–max range).
 *
 * @param array $req Request with numgen_digit_mode ('fixed'|'range'), and numgendigits or numgenmindig/numgenmaxdig
 * @return array{0: int, 1: int}|null [from, to] or null if invalid
 */
function resolve_numgen_digit_range(array $req): ?array {
  $bounds = resolve_numgen_digit_bounds($req);
  if ($bounds === null) {
    return null;
  }
  [$minDigits, $maxDigits] = $bounds;
  return digit_range_to_numeric($minDigits, $maxDigits);
}

function numgen_type_supports_large_values(string $type): bool {
  return in_array($type, ['any', 'odd', 'even', 'palindromic', 'prime', 'composite'], true);
}

function normalize_unsigned_integer_string($value): ?string {
  if (!is_string($value) && !is_int($value)) {
    return null;
  }
  $normalized = trim((string) $value);
  if ($normalized === '' || !ctype_digit($normalized)) {
    return null;
  }
  $normalized = ltrim($normalized, '0');
  return $normalized === '' ? '0' : $normalized;
}

function compare_unsigned_integer_strings(string $left, string $right): int {
  $leftNormalized = normalize_unsigned_integer_string($left);
  $rightNormalized = normalize_unsigned_integer_string($right);
  if ($leftNormalized === null || $rightNormalized === null) {
    throw new InvalidArgumentException('Unsigned integer string expected.');
  }
  if (function_exists('gmp_cmp')) {
    return gmp_cmp(gmp_init($leftNormalized, 10), gmp_init($rightNormalized, 10));
  }
  $lengthCompare = strlen($leftNormalized) <=> strlen($rightNormalized);
  if ($lengthCompare !== 0) {
    return $lengthCompare;
  }
  return strcmp($leftNormalized, $rightNormalized) <=> 0;
}

function numgen_large_gmp_available(): bool {
  return function_exists('gmp_init') && function_exists('gmp_cmp') && function_exists('gmp_pow') && function_exists('gmp_prob_prime') && function_exists('gmp_import');
}

function numgen_large_type_count_for_digits(int $numDigits, string $type) {
  if ($numDigits < 1) {
    return gmp_init(0, 10);
  }
  if ($type === 'any') {
    return gmp_mul(gmp_init(9, 10), gmp_pow(10, $numDigits - 1));
  }
  if ($type === 'odd') {
    if ($numDigits === 1) {
      return gmp_init(5, 10);
    }
    return gmp_mul(gmp_init(45, 10), gmp_pow(10, $numDigits - 2));
  }
  if ($type === 'even') {
    if ($numDigits === 1) {
      return gmp_init(4, 10);
    }
    return gmp_mul(gmp_init(45, 10), gmp_pow(10, $numDigits - 2));
  }
  if ($type === 'palindromic') {
    return gmp_mul(gmp_init(9, 10), gmp_pow(10, (int) ceil($numDigits / 2) - 1));
  }
  return gmp_init(0, 10);
}

function random_large_numgen_digit_length(int $minDigits, int $maxDigits, string $type): int {
  $weights = [];
  $total = gmp_init(0, 10);
  for ($digits = $minDigits; $digits <= $maxDigits; $digits++) {
    $weight = numgen_large_type_count_for_digits($digits, $type);
    $weights[$digits] = $weight;
    $total = gmp_add($total, $weight);
  }

  $pick = rng_gmp_range(gmp_init(0, 10), gmp_sub($total, gmp_init(1, 10)));
  $running = gmp_init(0, 10);
  foreach ($weights as $digits => $weight) {
    $running = gmp_add($running, $weight);
    if (gmp_cmp($pick, $running) < 0) {
      return (int) $digits;
    }
  }

  return $maxDigits;
}

function random_numeric_string_with_digits(int $numDigits): string {
  if ($numDigits <= 0) {
    return '0';
  }
  $result = (string) rng_int(1, 9);
  for ($i = 1; $i < $numDigits; $i++) {
    $result .= (string) rng_int(0, 9);
  }
  return $result;
}

function random_numeric_string_with_parity(int $numDigits, string $type): string {
  $choices = $type === 'even' ? [0, 2, 4, 6, 8] : [1, 3, 5, 7, 9];
  if ($numDigits <= 0) {
    return '0';
  }
  if ($numDigits === 1) {
    $singleDigitChoices = $type === 'even' ? [2, 4, 6, 8] : [1, 3, 5, 7, 9];
    return (string) $singleDigitChoices[rng_int(0, count($singleDigitChoices) - 1)];
  }

  $result = (string) rng_int(1, 9);
  for ($i = 1; $i < $numDigits - 1; $i++) {
    $result .= (string) rng_int(0, 9);
  }
  $result .= (string) $choices[rng_int(0, count($choices) - 1)];
  return $result;
}

function random_palindromic_string_with_digits(int $numDigits): string {
  if ($numDigits <= 0) {
    return '0';
  }
  $half = (int) ceil($numDigits / 2);
  $left = (string) rng_int(1, 9);
  for ($i = 1; $i < $half; $i++) {
    $left .= (string) rng_int(0, 9);
  }
  $right = strrev($numDigits % 2 === 1 ? substr($left, 0, -1) : $left);
  return $left . $right;
}

/**
 * Primality test for a non-negative integer string (decimal digits). Requires GMP.
 */
function is_prime_gmp_string(string $digits): bool {
  $n = normalize_unsigned_integer_string($digits);
  if ($n === null || $n === '0' || $n === '1') {
    return false;
  }
  if (!function_exists('gmp_prob_prime')) {
    return false;
  }
  $last = substr($n, -1);
  if ($last !== '1' && $last !== '3' && $last !== '5' && $last !== '7' && $last !== '9' && $n !== '2' && $n !== '5') {
    return false;
  }
  return gmp_prob_prime(gmp_init($n, 10), 10) > 0;
}

/**
 * True if the decimal string is an integer > 1 and composite (requires GMP).
 */
function is_composite_gmp_string(string $digits): bool {
  $n = normalize_unsigned_integer_string($digits);
  if ($n === null || $n === '0' || $n === '1') {
    return false;
  }
  if (!function_exists('gmp_prob_prime')) {
    return false;
  }
  return gmp_prob_prime(gmp_init($n, 10), 10) === 0;
}

/**
 * Random prime with digit count in [minDigits, maxDigits] (uniform length choice matches "any" weights).
 */
function random_large_prime_string(int $minDigits, int $maxDigits) {
  $maxAttempts = 50000;
  if ($minDigits < 1 || $maxDigits < 1 || $minDigits > $maxDigits || $maxDigits > max_configurable_numgen_digits()) {
    return alert('Invalid large-number digit range.', 'danger');
  }
  for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
    $numDigits = $minDigits === $maxDigits ? $minDigits : random_large_numgen_digit_length($minDigits, $maxDigits, 'any');
    if ($numDigits === 1) {
      $oneDigitPrimes = ['2', '3', '5', '7'];
      return $oneDigitPrimes[rng_int(0, 3)];
    }
    $candidate = random_numeric_string_with_parity($numDigits, 'odd');
    if (is_prime_gmp_string($candidate)) {
      return $candidate;
    }
  }
  return alert("No prime found after {$maxAttempts} tries. Try a different digit range.", 'warning');
}

/**
 * Random composite with digit count in [minDigits, maxDigits] (uniform length choice matches "any" weights).
 */
function random_large_composite_string(int $minDigits, int $maxDigits) {
  $maxAttempts = 50000;
  if ($minDigits < 1 || $maxDigits < 1 || $minDigits > $maxDigits || $maxDigits > max_configurable_numgen_digits()) {
    return alert('Invalid large-number digit range.', 'danger');
  }
  for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
    $numDigits = $minDigits === $maxDigits ? $minDigits : random_large_numgen_digit_length($minDigits, $maxDigits, 'any');
    $candidate = random_numeric_string_with_digits($numDigits);
    if (is_composite_gmp_string($candidate)) {
      return $candidate;
    }
  }
  return alert("No composite found after {$maxAttempts} tries. Try a different digit range.", 'warning');
}

function random_large_numgen_value_by_digits(int $minDigits, int $maxDigits, string $type = 'any') {
  if ($type === 'prime') {
    return random_large_prime_string($minDigits, $maxDigits);
  }
  if ($type === 'composite') {
    return random_large_composite_string($minDigits, $maxDigits);
  }
  $numDigits = $minDigits === $maxDigits ? $minDigits : random_large_numgen_digit_length($minDigits, $maxDigits, $type);
  if ($type === 'odd' || $type === 'even') {
    return random_numeric_string_with_parity($numDigits, $type);
  }
  if ($type === 'palindromic') {
    return random_palindromic_string_with_digits($numDigits);
  }
  return random_numeric_string_with_digits($numDigits);
}

/**
 * Check if an integer is prime.
 *
 * Uses GMP probabilistic testing when the extension is available (fast for large n).
 * Falls back to trial division up to sqrt(n) otherwise.
 *
 * @param int $n Integer to check (must be >= 2 for true result)
 * @return bool True if prime, false otherwise
 */
function is_prime(int $n): bool {
  if ($n < 2) {
    return false;
  }
  if ($n === 2) {
    return true;
  }
  if ($n % 2 === 0) {
    return false;
  }
  if (function_exists('gmp_prob_prime')) {
    $r = gmp_prob_prime(gmp_init($n), 10);
    return $r > 0;
  }
  $limit = (int) floor(sqrt($n));
  for ($d = 3; $d <= $limit; $d += 2) {
    if ($n % $d === 0) {
      return false;
    }
  }
  return true;
}

/**
 * Return Fibonacci numbers within a range (in order). Uses iteration; list is small.
 *
 * @param int $from Lower bound (inclusive)
 * @param int $to Upper bound (inclusive)
 * @return int[]
 */
function fibonacci_in_range(int $from, int $to): array {
  $out = [];
  $a = 0;
  $b = 1;
  while ($b <= $to) {
    if ($b >= $from) {
      $out[] = $b;
    }
    $next = $a + $b;
    $a = $b;
    $b = $next;
  }
  return $out;
}

/**
 * Check if a positive integer is a perfect square.
 */
function is_perfect_square(int $n): bool {
  if ($n < 0) {
    return false;
  }
  $k = (int) floor(sqrt($n));
  return $k * $k === $n;
}

/**
 * Check if the decimal representation of n is palindromic.
 */
function is_palindromic(int $n): bool {
  if ($n < 0) {
    return false;
  }
  $s = (string) $n;
  return $s === strrev($s);
}

/**
 * Generate a random palindromic number with exactly $numDigits digits (no leading zero).
 * Even length: half digits + mirror. Odd: (numDigits+1)/2 digits then mirror (middle shared).
 */
function random_palindromic_with_digits(int $numDigits): int {
  if ($numDigits < 1) {
    return 0;
  }
  $half = (int) ceil($numDigits / 2);
  $s = (string) rng_int(1, 9);
  for ($i = 1; $i < $half; $i++) {
    $s .= (string) rng_int(0, 9);
  }
  $left = $s;
  $right = strrev($numDigits % 2 === 1 ? substr($s, 0, -1) : $s);
  return (int) ($left . $right);
}

/**
 * Generate a random number within a range
 * 
 * Generates a random integer between two values. Optionally restricts to
 * prime, odd, even, square, composite, palindromic, or Fibonacci numbers.
 *
 * @param int $from Starting value of the range (lower bound)
 * @param int $to Ending value of the range (upper bound)
 * @param string|null $seed Optional seed passed to rng_seed() (reproducible, not cryptographically secure).
 * @param string $type One of 'any', 'prime', 'odd', 'even', 'square', 'composite', 'palindromic', 'fibonacci'. Default: 'any'
 * @return int|string Random integer within range, or alert string on error
 * 
 * @example
 * numGen(1, 100);                 // Any number 1-100
 * numGen(1, 100, null, 'prime');  // Random prime in 1-100
 * numGen(1, 1000, '12345');       // With seed
 */
function numGen(int $from, int $to, ?string $seed = null, string $type = 'any') {
  $from = (int)$from;
  $to   = (int)$to;

  $maxDigits = max_native_numgen_value_digits();
  if (strlen((string)$from) > $maxDigits || strlen((string)$to) > $maxDigits) {
    die("Please use numbers with at most {$maxDigits} digits.");
  }
  if (is_numeric($from) === FALSE || is_numeric($to) === FALSE) {
      die("All values must be numeric!");
  }
  if (!empty($seed)) {
      if (!ctype_digit(strval($seed)) || strlen($seed) > 17) {
          echo alert("<b>Warning: Seed was not used because it's not a valid seed.</b><br>", "warning");
      } else {
          rng_seed((int) $seed);
      }
  }

  if ($from > $to) {
    return alert("The first number must be smaller than the second number.", "danger");
  }

  $candidates = [];
  if ($type === 'any') {
    $num = rng_int($from, $to);
    return $num;
  }
  if ($type === 'prime') {
    $rangeSize = $to - $from + 1;
    $maxPrimeAttempts = 50000;
    if ($rangeSize > 100000) {
      // Large range: sample random numbers and test for primality (avoids building huge list).
      // When the range starts at 3+, only sample odd candidates (saves ~half the checks; evens are never prime except 2).
      $from = max(2, $from);
      if ($from > $to) {
        return alert("No prime numbers in the range $from–$to.", "warning");
      }
      for ($attempt = 0; $attempt < $maxPrimeAttempts; $attempt++) {
        if ($from >= 3) {
          $oddLow = $from % 2 === 1 ? $from : $from + 1;
          $oddHigh = $to % 2 === 1 ? $to : $to - 1;
          if ($oddLow > $oddHigh) {
            continue;
          }
          $n = $oddLow + 2 * rng_int(0, (int) (($oddHigh - $oddLow) / 2));
        } else {
          $n = rng_int($from, $to);
        }
        if (is_prime($n)) {
          return $n;
        }
      }
      return alert("No prime found after $maxPrimeAttempts tries. Try a smaller range or different type.", "warning");
    }
    for ($n = max(2, $from); $n <= $to; $n++) {
      if (is_prime($n)) {
        $candidates[] = $n;
      }
    }
  } elseif ($type === 'odd') {
    // % 2 is -1 for negative odd numbers, so test "not even" rather than "=== 1".
    $start = $from % 2 !== 0 ? $from : $from + 1;
    $end   = $to % 2 !== 0 ? $to : $to - 1;
    if ($start > $end) {
      return alert("No odd numbers in the range $from–$to.", "warning");
    }
    $count = (int) (($end - $start) / 2 + 1);
    return $start + 2 * rng_int(0, $count - 1);
  } elseif ($type === 'even') {
    $start = $from % 2 === 0 ? $from : $from + 1;
    $end   = $to % 2 === 0 ? $to : $to - 1;
    if ($start > $end) {
      return alert("No even numbers in the range $from–$to.", "warning");
    }
    $count = (int) (($end - $start) / 2 + 1);
    return $start + 2 * rng_int(0, $count - 1);
  } elseif ($type === 'square') {
    $kMin = max(1, (int) ceil(sqrt($from)));
    $kMax = (int) floor(sqrt($to));
    if ($kMin > $kMax) {
      return alert("No perfect square in the range $from–$to.", "warning");
    }
    $k = rng_int($kMin, $kMax);
    return $k * $k;
  } elseif ($type === 'composite') {
    $rangeSize = $to - $from + 1;
    $maxAttempts = 50000;
    if ($rangeSize > 100000) {
      $from = max(2, $from);
      if ($from > $to) {
        return alert("No composite numbers in the range $from–$to.", "warning");
      }
      for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
        $n = rng_int($from, $to);
        if ($n > 1 && !is_prime($n)) {
          return $n;
        }
      }
      return alert("No composite found after $maxAttempts tries. Try a larger range.", "warning");
    }
    for ($n = max(2, $from); $n <= $to; $n++) {
      if (!is_prime($n)) {
        $candidates[] = $n;
      }
    }
  } elseif ($type === 'palindromic') {
    $rangeSize = $to - $from + 1;
    if ($rangeSize <= 100000) {
      for ($n = $from; $n <= $to; $n++) {
        if (is_palindromic($n)) {
          $candidates[] = $n;
        }
      }
    } else {
      $maxAttempts = 50000;
      $lenFrom = strlen((string) $from);
      $lenTo = strlen((string) $to);
      for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
        $numDig = $lenFrom === $lenTo ? $lenFrom : rng_int($lenFrom, $lenTo);
        $n = random_palindromic_with_digits($numDig);
        if ($n >= $from && $n <= $to) {
          return $n;
        }
      }
      return alert("No palindromic number found after $maxAttempts tries. Try a different range.", "warning");
    }
  } elseif ($type === 'fibonacci') {
    $candidates = fibonacci_in_range($from, $to);
  }

  if (count($candidates) === 0) {
    return alert("No " . htmlspecialchars($type) . " numbers in the range $from–$to.", "warning");
  }
  return rng_pick($candidates);
}

/**
 * Simple mathematical expression calculator
 * 
 * Evaluates basic arithmetic expressions with +, -, *, and / operators.
 * Sanitizes input to prevent injection attacks, handles errors gracefully.
 *
 * @param string $input Mathematical expression to evaluate (e.g., "2+3*4")
 * @return string|array Formatted result or alert message on error
 * 
 * @example
 * calc('2+3');        // Returns formatted output: 5
 * calc('100/2');      // Returns formatted output: 50
 * calc('(2+3)*4');    // Non-evaluable, returns error alert
 */
function calc($input) {
  $input = trim($input);
  if (empty($input)) {
    return alert("You must enter a calculation.", "danger");
  }

  // Validate input: only allow numbers, spaces, decimal points, and basic operators
  if (!preg_match('/^[\d+\-*\/\s.]+$/', $input)) {
    return alert("Invalid characters in calculation. Only numbers and operators (+, -, *, /) are allowed.", "danger");
  }

  // Remove spaces
  $input = preg_replace('/\s+/', '', $input);
  
  // Limit input length to prevent DoS
  if (strlen($input) > 1000) {
    return alert("Calculation too long. Maximum 1000 characters allowed.", "danger");
  }

  // Safe evaluation using a simple recursive descent parser
  try {
    $result = safeMathEval($input);
    if ($result === null) {
      return alert("Invalid calculation syntax.", "danger");
    }
    return formatOutput($result, 4, "success");
  } catch (Throwable $e) {
    return alert("Error in calculation: " . htmlspecialchars($e->getMessage()), "danger");
  }
}

/**
 * Safely evaluates a mathematical expression without using eval().
 * Supports +, -, *, / operations with proper operator precedence.
 *
 * @param string $expr Mathematical expression to evaluate
 * @return float|null Result of the calculation or null on error
 */
function safeMathEval($expr) {
  // Remove whitespace
  $expr = preg_replace('/\s+/', '', $expr);
  
  if (empty($expr)) {
    return null;
  }

  // Tokenize: split into numbers and operators
  $tokens = [];
  $number = '';
  
  for ($i = 0; $i < strlen($expr); $i++) {
    $char = $expr[$i];
    
    if (ctype_digit($char) || $char === '.') {
      $number .= $char;
    } elseif (in_array($char, ['+', '-', '*', '/'])) {
      if ($number !== '') {
        if (!is_numeric($number)) {
          return null; // Invalid number
        }
        $tokens[] = (float)$number;
        $number = '';
      }
      $tokens[] = $char;
    } else {
      return null; // Invalid character
    }
  }
  
  // Add last number
  if ($number !== '') {
    if (!is_numeric($number)) {
      return null;
    }
    $tokens[] = (float)$number;
  }
  
  if (empty($tokens)) {
    return null;
  }

  // Handle unary minus/plus at the start
  if ($tokens[0] === '-' || $tokens[0] === '+') {
    if (count($tokens) < 2 || !is_numeric($tokens[1])) {
      return null;
    }
    if ($tokens[0] === '-') {
      $tokens[1] = -$tokens[1];
    }
    array_shift($tokens);
  }

  // Process multiplication and division first (higher precedence)
  $processed = [];
  $i = 0;
  while ($i < count($tokens)) {
    if (is_numeric($tokens[$i])) {
      $processed[] = $tokens[$i];
      $i++;
    } elseif (in_array($tokens[$i], ['*', '/'])) {
      // Get left operand from processed stack
      if (empty($processed) || !is_numeric(end($processed))) {
        return null;
      }
      $left = array_pop($processed);
      
      // Get right operand
      if ($i + 1 >= count($tokens) || !is_numeric($tokens[$i + 1])) {
        return null;
      }
      $right = $tokens[$i + 1];
      
      // Perform operation
      if ($tokens[$i] === '*') {
        $processed[] = $left * $right;
      } else {
        if ($right == 0) {
          return null; // Division by zero
        }
        $processed[] = $left / $right;
      }
      $i += 2; // Skip operator and right operand
    } else {
      // Addition or subtraction - keep for later
      $processed[] = $tokens[$i];
      $i++;
    }
  }

  // Process addition and subtraction (left to right)
  if (empty($processed) || !is_numeric($processed[0])) {
    return null;
  }
  
  $result = $processed[0];
  for ($i = 1; $i < count($processed); $i += 2) {
    if (!isset($processed[$i]) || !isset($processed[$i + 1])) {
      return null;
    }
    $op = $processed[$i];
    $val = $processed[$i + 1];
    
    if ($op === '+') {
      $result += $val;
    } elseif ($op === '-') {
      $result -= $val;
    } else {
      return null; // Unexpected operator
    }
  }

  return $result;
}

/**
 * Validate if a string is a valid IPv4 or IPv6 address
 * 
 * Uses PHP's FILTER_VALIDATE_IP to check for valid IP addresses.
 * Supports both IPv4 (192.168.1.1) and IPv6 (2001:db8::1) formats.
 *
 * @param string $s String to validate as IP address
 * @return bool True if valid IP address, false otherwise
 * 
 * @example
 * is_ip('192.168.1.1');       // Returns: true
 * is_ip('2001:db8::1');       // Returns: true
 * is_ip('invalid.text');      // Returns: false
 */
function is_ip(string $s): bool {
  return filter_var($s, FILTER_VALIDATE_IP) !== false; // v4 or v6
}

/**
 * Validate if a string is a valid hostname or domain name
 * 
 * Validates hostnames according to RFC specifications. Handles internationalized
 * domain names (IDN) if the intl PHP extension is available. Allows FQDN with
 * trailing dot.
 *
 * @param string $s Hostname or domain name to validate (e.g., 'example.com' or 'host.example.com.')
 * @return bool True if valid hostname, false otherwise
 * 
 * @example
 * is_hostname('example.com');        // Returns: true
 * is_hostname('subdomain.example.com'); // Returns: true
 * is_hostname('invalid_host');       // Returns: false (contains underscore)
 * is_hostname('münchen.de');         // Returns: true (IDN support)
 */
function is_hostname(string $s): bool {
  // allow a trailing dot (FQDN style) for validation purposes
  $s = rtrim($s, '.');

  // Convert IDN to ASCII (requires intl); returns false on failure
  $ascii = function_exists('idn_to_ascii')
      ? idn_to_ascii($s, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46)
      : $s;

  if ($ascii === false) return false;

  // RFC-ish hostname check (labels 1–63, total ≤253, letters/digits/hyphen, no underscores)
  return filter_var($ascii, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false;
}

/**
 * Convert an IPv4 or IPv6 address to hexadecimal format
 * 
 * Converts an IP address to its hexadecimal representation. Can optionally
 * split the hex output into byte pairs with a custom delimiter.
 *
 * @param string $ip IPv4 (192.168.1.1) or IPv6 (2001:db8::1) address
 * @param bool $split If true, split hex into byte pairs. Default: false
 * @param string $delimiter Separator for split hex pairs (e.g., ':', '-'). Default: ":"
 * @return string Hexadecimal representation of the IP address
 * 
 * @example
 * ip2hex('192.168.1.1');                   // Returns: 'c0a80101'
 * ip2hex('192.168.1.1', true);             // Returns: 'c0:a8:01:01'
 * ip2hex('192.168.1.1', true, '-');        // Returns: 'c0-a8-01-01'
 */
function ip2hex ($ip, $split = false, $delimiter = ":") {
  $hex = bin2hex(inet_pton($ip));
  if ($split) {
    $hex = str_split($hex, 2);
    $hex = implode($delimiter, $hex);
  }
  return $hex;
}

/**
 * Convert hexadecimal format back to an IPv4 or IPv6 address
 * 
 * Reverses the ip2hex conversion by taking a hex string and converting it
 * back to IP address notation. Removes any non-hex characters for flexibility.
 *
 * @param string $hex Hexadecimal representation of an IP (e.g., 'c0a80101' or 'c0:a8:01:01')
 * @return string IPv4 or IPv6 address in standard notation
 * 
 * @example
 * hex2ip('c0a80101');        // Returns: '192.168.1.1'
 * hex2ip('c0:a8:01:01');     // Returns: '192.168.1.1'
 */
function hex2ip ($hex) {
  $hex = preg_replace('/[^a-f0-9]/i', '', $hex);  // Remove non-hex characters
  $ip  = inet_ntop(hex2bin($hex));
  return $ip;
}

/**
 * Convert CIDR notation to a range of IP addresses
 * 
 * Expands CIDR notation (e.g., '192.168.1.0/24') to the starting and ending
 * IP addresses it represents. Handles both IPv4 and IPv6 notation.
 *
 * @param string $cidr IP address in CIDR notation (e.g., '10.0.0.0/8' or '2001:db8::/32')
 * @return array|false Array with keys: 'start', 'end', 'cidr', 'total' IP count, or false on invalid input
 * 
 * @example
 * cidr2range('192.168.1.0/24');  // Returns: [
 *                                //   'start' => '192.168.1.0',
 *                                //   'end' => '192.168.1.255',
 *                                //   'cidr' => '192.168.1.0/24',
 *                                //   'total' => 256
 *                                // ]
 */
function cidr2range($cidr) {
  if (!is_string($cidr) || substr_count($cidr, '/') !== 1) {
    return false;
  }
  [$ip, $prefixRaw] = explode('/', trim($cidr), 2);
  if (!ctype_digit($prefixRaw)) {
    return false;
  }
  $prefix = (int) $prefixRaw;
  $range = [];

  if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
    if ($prefix > 32) {
      return false;
    }
    $host = $prefix === 0 ? 0xFFFFFFFF : ((1 << (32 - $prefix)) - 1);
    $network = ip2long($ip) & (~$host & 0xFFFFFFFF);
    $range["start"] = long2ip($network);
    $range["end"] = long2ip($network | $host);
    $range["total"] = $host + 1;
  } elseif (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
    if ($prefix > 128) {
      return false;
    }
    $mask = '';
    for ($i = 0; $i < 16; $i++) {
      $bits = max(0, min(8, $prefix - $i * 8));
      $mask .= chr((0xFF << (8 - $bits)) & 0xFF);
    }
    $bin = inet_pton($ip);
    $range["start"] = inet_ntop($bin & $mask);
    $range["end"] = inet_ntop($bin | ~$mask);
    // 2^(128 - prefix) does not fit in an int: string via GMP when available.
    $range["total"] = function_exists('gmp_pow')
      ? gmp_strval(gmp_pow(2, 128 - $prefix))
      : (128 - $prefix < 63 ? (string) (1 << (128 - $prefix)) : '2^' . (128 - $prefix));
  } else {
    return false;
  }

  $range["cidr"] = $range["start"] . "/" . $prefix;

  return $range;
}


/**
 * Convert an IP address range to CIDR notation
 * 
 * Takes a start and end IP address and calculates the smallest set of CIDR
 * blocks that cover that entire range. Useful for network planning and
 * allocation.
 *
 * @param string $start Starting IPv4 address of the range (e.g., '192.168.1.0')
 * @param string $end Ending IPv4 address of the range (e.g., '192.168.1.255')
 * @return array|false Array of CIDR notations covering the range, or false on invalid input
 * 
 * @example
 * range2cidr('192.168.1.0', '192.168.1.255');  // Returns: ['192.168.1.0/24']
 * range2cidr('10.0.0.0', '10.255.255.255');    // Returns: ['10.0.0.0/8']
 */
function range2cidr($start, $end) {
  if (
    filter_var($start, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false ||
    filter_var($end, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
    return false;
  }
  $start_long = ip2long($start);
  $end_long   = ip2long($end);
  $cidrs = [];

  while ($end_long >= $start_long) {
    $maxSize = 32;
    while ($maxSize > 0) {
      $mask = 1 << (32 - $maxSize);
      if (($start_long & ($mask - 1)) != 0) {
        break;
      }
      $maxSize--;
    }

    $maxDiff = 32 - (int)floor(log($end_long - $start_long + 1) / log(2));
    if ($maxSize < $maxDiff) {
      $maxSize = $maxDiff;
    }

    $cidr        = long2ip($start_long) . '/' . $maxSize;
    $cidrs[]     = $cidr;
    $start_long += 1 << (32 - $maxSize);

    // Free memory by unsetting variables
    unset($mask, $maxDiff, $cidr);
  }

  $ip["cidrs"]     = $cidrs;
  $ip["start"]     = $start;
  $ip["end"]       = $end;
  $ip["total"]     = count($cidrs);
  $ip["total_ips"] = (ip2long($end) - ip2long($start) + 1);
  return $ip;
}

/**
 * Calculate subnet information from an IP address and subnet mask
 * 
 * Given an IPv4 address and subnet mask, calculates network information including
 * network address, broadcast address, usable IP range, CIDR notation, and total
 * usable addresses.
 *
 * @param string $ip IPv4 address within the subnet (e.g., '192.168.1.100')
 * @param string $subnet Subnet mask in IPv4 notation (e.g., '255.255.255.0')
 * @return array|false Array with keys: 'network', 'broadcast', 'start', 'end', 'total', 'total_ips', 'subnet', 'cidr', 'usable_ips'
 *                     or false if invalid IP or subnet
 * 
 * @example
 * subnetmask('192.168.1.100', '255.255.255.0');  // Returns: [
 *                                                  //   'network' => '192.168.1.0',
 *                                                  //   'broadcast' => '192.168.1.255',
 *                                                  //   'start' => '192.168.1.1',
 *                                                  //   'end' => '192.168.1.254',
 *                                                  //   'total' => 254,
 *                                                  //   'subnet' => '255.255.255.0',
 *                                                  //   'cidr' => '/24',
 *                                                  //   'usable_ips' => 254
 *                                                  // ]
 */
function subnetmask($ip, $subnet) {
  if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false || filter_var($subnet, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
    return false;
  }
  $mask = ip2long($subnet);
  $maskBits = str_pad(decbin($mask), 32, '0', STR_PAD_LEFT);
  if (!preg_match('/^1*0*$/', $maskBits)) {
    return false; // not a contiguous netmask
  }
  $prefix    = substr_count($maskBits, '1');
  $host      = ~$mask & 0xFFFFFFFF;
  $network   = ip2long($ip) & $mask;
  $broadcast = $network | $host;
  $total     = $host + 1;

  if ($prefix >= 31) {
    // /32 is a single host and /31 a point-to-point link (RFC 3021): every address is usable.
    $start = $network;
    $end   = $broadcast;
  } else {
    $start = $network + 1;
    $end   = $broadcast - 1;
  }

  return [
    "start_long" => $start,
    "end_long"   => $end,
    "network"    => long2ip($network),
    "broadcast"  => long2ip($broadcast),
    "start"      => long2ip($start),
    "end"        => long2ip($end),
    "total"      => $total,
    "total_ips"  => $end - $start + 1,
    "subnet"     => long2ip($mask),
    "cidr"       => long2ip($network) . "/" . $prefix,
    "usable_ips" => $end - $start + 1,
  ];
}

# ─────────────────────────────────────────────────────────────────────────── //
#                             FUNCTION: convert_any                           //
# ─────────────────────────────────────────────────────────────────────────── //
/**
 * Universal converter: bases 1..64, text, hex, base64.
 *
 * FROM/TO selectors:
 *  - integer 1..64          numeric base using digits 0-9 A-Z a-z + /
 *  - 'text'                 UTF-8 bytes as text
 *  - 'hex'                  binary-to-text (hex)
 *  - 'base64'               binary-to-text (RFC 4648 Base64)
 *
 * Quality-of-life:
 *  - Bases ≤36 accept either case in input (auto-normalized).
 *  - Numeric base-64 quietly strips trailing '=' padding.
 *  - Base-1 (unary) supported, with a safety cap to avoid million-char outputs.
 */

function convert_any($input, $from = "text", $to = "base64") {
    // Master alphabet for bases up to 64
    $ALPH64 = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz+/';
    // Uppercase alphabet for case-insensitive parse in bases <=36
    $ALPH36U = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    // Normalize selectors like '10', 'bin', 'oct', 'dec'
    $from = normalize_selector($from);
    $to   = normalize_selector($to);

    // Sanitize trivial spacing
    if (is_string($input)) {
        $input = trim($input);
    }

    // Decide if we're dealing with bytes, or digit-arrays in some base
    $have_bytes = false;
    $bytes = array();
    $digits = array();
    $digits_base = null;

    // Parse input by selector
    if ($from === 'text') {
        $bytes = str_to_bytes($input);
        $have_bytes = true;

    } elseif ($from === 'hex') {
        if (strlen($input) % 2 !== 0) $input = '0' . $input; // be lenient
        $bin = @hex2bin($input);
        if ($bin === false) throw new InvalidArgumentException("Invalid hex input.");
        $bytes = array_values(unpack('C*', $bin));
        $have_bytes = true;

    } elseif ($from === 'base64') {
        $bin = base64_decode($input, true);
        if ($bin === false) throw new InvalidArgumentException("Invalid base64 input.");
        $bytes = array_values(unpack('C*', $bin));
        $have_bytes = true;

    } elseif (is_base_selector($from)) {
        // Numeric base path
        if ($from === 64) {
            // If someone pasted padded base64 into numeric base 64, strip '=' padding silently.
            $input = rtrim($input, '=');
        }
        if ($from === 1) {
            // Unary: value is length of '1' run
            validate_unary($input);
            $n = strlen($input);
            // Represent n as base-2 digits so we can use generic converter
            list($digits, $digits_base) = integer_to_digits($n, 2);
        } else {
            // Bases ≤36 are case-insensitive: normalize to uppercase and use ALPH36U
            $digits = digits_from_string($input, $from <= 36 ? strtoupper($input) : $input,
                                         $from, $ALPH64, $ALPH36U);
            $digits_base = $from;
        }

    } else {
        throw new InvalidArgumentException("Unsupported 'from' selector: `$from`");
    }

    // If we have bytes but need a numeric output base, treat bytes as base-256 digits
    if ($have_bytes && is_base_selector($to)) {
        $digits = $bytes;
        $digits_base = 256;
        $have_bytes = false;
    }

    // If we have numeric digits but need bytes encodings, convert to base-256 first
    if (!$have_bytes && ($to === 'text' || $to === 'hex' || $to === 'base64')) {
        if ($digits_base === null) throw new RuntimeException("Internal error: digits base not set.");
        $digits = convert_digits($digits, $digits_base, 256);
        $bytes = $digits;
        $have_bytes = true;
    }

    // Produce output
    if ($to === 'text') {
        return bytes_to_str($bytes);

    } elseif ($to === 'hex') {
        return bin2hex(bytes_to_str($bytes));

    } elseif ($to === 'base64') {
        return base64_encode(bytes_to_str($bytes));

    } elseif (is_base_selector($to)) {
        if ($have_bytes) {
            $digits = $bytes;
            $digits_base = 256;
        }

        if ($to === 1) {
            // Convert to unary, with guardrails
            $value_bits = convert_digits($digits, $digits_base, 2);
            $n = bits_to_php_int($value_bits);
            if ($n > 1000000) {
                throw new OverflowException("Unary output would exceed 1,000,000 characters. Refusing.");
            }
            return str_repeat('1', $n);
        }

        // Generic numeric base conversion
        $out_digits = convert_digits($digits, $digits_base, $to);
        return digits_to_string($out_digits, $to, $ALPH64, $ALPH36U);

    } else {
        throw new InvalidArgumentException("Unsupported 'to' selector: `$to`");
    }
}

/* ------------------ Helpers ------------------ */

# ─────────────────────────────────────────────────────────────────────────── //
#                         FUNCTION: normalize_selector                        //
# ─────────────────────────────────────────────────────────────────────────── //
function normalize_selector($x) {
    if (is_int($x)) return $x;
    $s = strtolower(trim((string)$x));
    if ($s === 'dec') return 10;
    if ($s === 'bin') return 2;
    if ($s === 'oct') return 8;
    if (ctype_digit($s)) return (int)$s;
    return $s; // 'text' | 'hex' | 'base64'
}

# ─────────────────────────────────────────────────────────────────────────── //
#                          FUNCTION: is_base_selector                         //
# ─────────────────────────────────────────────────────────────────────────── //
function is_base_selector($b) {
    return is_int($b) && $b >= 1 && $b <= 64;
}

/**
 * Whether a from/to selector is accepted by convert_any().
 * Accepts named encodings (text, hex, base64) and numeric bases 1..64
 * (including aliases like bin/oct/dec and digit strings).
 */
function is_convert_any_selector($selector): bool {
    $normalized = normalize_selector($selector);
    if (is_base_selector($normalized)) {
        return true;
    }
    return in_array($normalized, ['text', 'hex', 'base64'], true);
}

/**
 * Human-readable label for a convert_any() selector.
 */
function convert_any_selector_label($selector): string {
    $normalized = normalize_selector($selector);
    if ($normalized === 'text') {
        return 'Text';
    }
    if ($normalized === 'hex') {
        return 'Hex (encoding)';
    }
    if ($normalized === 'base64') {
        return 'Base64 (encoding)';
    }
    if (!is_base_selector($normalized)) {
        return (string) $selector;
    }
    $named = [
        2 => 'Base 2 (binary)',
        8 => 'Base 8 (octal)',
        10 => 'Base 10 (decimal)',
        16 => 'Base 16 (hexadecimal)',
    ];
    return $named[$normalized] ?? ('Base ' . $normalized);
}

/**
 * Guess a convert_any() from-selector for free-form input.
 * Prefers common bases/encodings; caller can still force an explicit from.
 *
 * @return string|int 'text'|'hex'|'base64'|1..64
 */
function detect_convert_any_selector(string $input) {
    $input = trim($input);
    if ($input === '') {
        throw new InvalidArgumentException('Input is empty.');
    }

    // Spaces / newlines → plain text (encodings and numeric bases are single tokens)
    if (preg_match('/\s/', $input)) {
        return 'text';
    }

    if (convert_any_input_looks_like_base64($input)) {
        return 'base64';
    }

    // Strip padding from failed base64/base32-looking tokens and keep detecting
    if (strpos($input, '=') !== false) {
        $input = rtrim($input, '=');
        if ($input === '') {
            return 'text';
        }
        if (convert_any_input_looks_like_base64($input)) {
            return 'base64';
        }
    }

    // Fast paths for unambiguous digit alphabets
    if (preg_match('/^[01]+$/', $input)) {
        return 2;
    }
    if (preg_match('/^[0-9]+$/', $input)) {
        return 10;
    }
    if (preg_match('/^[0-9A-Fa-f]+$/', $input)) {
        return 16;
    }

    // Remaining single-token alphabets: letters beyond F, or +/
    if (!preg_match('#^[0-9A-Za-z+/]+$#', $input)) {
        return 'text';
    }

    $maxDigit = convert_any_input_max_digit_value($input);
    $minBase = max(2, $maxDigit + 1);

    // Letter-only: mixed/lowercase reads as text; ALL CAPS → high numeric base
    if (preg_match('/^[A-Za-z]+$/', $input)) {
        if (preg_match('/^[A-Z]+$/', $input)) {
            if ($minBase <= 32) {
                return 32;
            }
            return min(36, $minBase);
        }
        return 'text';
    }

    if (strpbrk($input, '+/') !== false) {
        return 64;
    }

    if ($minBase <= 32) {
        return 32;
    }
    if ($minBase <= 36) {
        return 36;
    }
    return min(64, $minBase);
}

/**
 * Highest digit value in $input using bases≤36 case-insensitivity (a-z ≡ A-Z ≡ 10..35),
 * and +/ as 62/63 for higher bases.
 */
function convert_any_input_max_digit_value(string $input): int {
    $max = -1;
    $len = strlen($input);
    for ($i = 0; $i < $len; $i++) {
        $ch = $input[$i];
        if ($ch >= '0' && $ch <= '9') {
            $pos = ord($ch) - ord('0');
        } elseif ($ch >= 'A' && $ch <= 'Z') {
            $pos = 10 + (ord($ch) - ord('A'));
        } elseif ($ch >= 'a' && $ch <= 'z') {
            $pos = 10 + (ord($ch) - ord('a'));
        } elseif ($ch === '+') {
            $pos = 62;
        } elseif ($ch === '/') {
            $pos = 63;
        } else {
            continue;
        }
        if ($pos > $max) {
            $max = $pos;
        }
    }
    return $max;
}

/**
 * Whether $input is confidently RFC 4648 Base64 (encoding), not a numeric base.
 */
function convert_any_input_looks_like_base64(string $input): bool {
    if ($input === '' || preg_match('/\s/', $input)) {
        return false;
    }

    // Length mod 4 == 1 is never valid base64
    if ((strlen($input) % 4) === 1) {
        return false;
    }

    $padded = $input;
    $mod = strlen($input) % 4;
    if ($mod > 0) {
        $padded .= str_repeat('=', 4 - $mod);
    }

    if (!preg_match('#^[A-Za-z0-9+/]+={0,2}$#', $padded)) {
        return false;
    }

    $decoded = base64_decode($padded, true);
    if ($decoded === false || $decoded === '') {
        return false;
    }

    // Strong signals: padding or base64 punctuation
    if (strpbrk($input, '+/=') !== false) {
        return true;
    }

    // Pure digits → numeric base, not base64 ("1000" etc. can decode by chance)
    if (preg_match('/^[0-9]+$/', $input)) {
        return false;
    }

    // Hex alphabet → prefer base 16 over base64
    if (preg_match('/^[0-9A-Fa-f]+$/', $input)) {
        return false;
    }

    // Mixed alphanumeric that decodes cleanly and is mostly printable
    if (strlen($input) < 4) {
        return false;
    }

    $printable = 0;
    $bytes = strlen($decoded);
    for ($i = 0; $i < $bytes; $i++) {
        $o = ord($decoded[$i]);
        if ($o === 9 || $o === 10 || $o === 13 || ($o >= 32 && $o <= 126)) {
            $printable++;
        }
    }
    return $bytes > 0 && ($printable / $bytes) >= 0.85;
}

# ─────────────────────────────────────────────────────────────────────────── //
#                            FUNCTION: str_to_bytes                           //
# ─────────────────────────────────────────────────────────────────────────── //
function str_to_bytes($s) {
    return array_values(unpack('C*', $s)); // UTF-8 raw bytes
}

# ─────────────────────────────────────────────────────────────────────────── //
#                            FUNCTION: bytes_to_str                           //
# ─────────────────────────────────────────────────────────────────────────── //
function bytes_to_str($bytes) {
    if (!$bytes) return '';
    return pack('C*', ...$bytes);
}

# ─────────────────────────────────────────────────────────────────────────── //
#                           FUNCTION: validate_unary                          //
# ─────────────────────────────────────────────────────────────────────────── //
function validate_unary($s) {
    if ($s === '') return;
    // allow only '1' characters
    if (str_replace('1', '', $s) !== '') {
        throw new InvalidArgumentException("Unary expects only '1' characters.");
    }
}

# ─────────────────────────────────────────────────────────────────────────── //
#                          FUNCTION: integer_to_digits                        //
# ─────────────────────────────────────────────────────────────────────────── //
function integer_to_digits($n, $base) {
    if ($n === 0) return array(array(0), $base);
    $out = array();
    while ($n > 0) {
        array_unshift($out, $n % $base);
        $n = intdiv($n, $base);
    }
    return array($out, $base);
}

# ─────────────────────────────────────────────────────────────────────────── //
#                         FUNCTION: digits_from_string                        //
# ─────────────────────────────────────────────────────────────────────────── //
// Parse string into digit array.
// For bases ≤36, we treat input case-insensitively using ALPH36U.
// For >36, we use ALPH64 case-sensitively.
function digits_from_string($raw, $in, $base, $ALPH64, $ALPH36U) {
    $out = array();
    $len = strlen($in);

    if ($base <= 36) {
        for ($i = 0; $i < $len; $i++) {
            $ch = $in[$i];
            $pos = strpos($ALPH36U, $ch);
            if ($pos === false || $pos >= $base) {
                throw new InvalidArgumentException("Invalid digit '$raw[$i]' for base $base.");
            }
            $out[] = $pos;
        }
    } else {
        for ($i = 0; $i < $len; $i++) {
            $ch = $in[$i];
            $pos = strpos($ALPH64, $ch);
            if ($pos === false || $pos >= $base) {
                throw new InvalidArgumentException("Invalid digit '$raw[$i]' for base $base.");
            }
            $out[] = $pos;
        }
    }
    return $out;
}

# ─────────────────────────────────────────────────────────────────────────── //
#                           FUNCTION: convert_digits                          //
# ─────────────────────────────────────────────────────────────────────────── //
// Convert digit-array between bases using repeated division (works for big integers).
function convert_digits($digits, $fromBase, $toBase) {
    if ($fromBase === $toBase) {
        return $digits ? $digits : array(0);
    }

    // Strip leading zeros
    while (count($digits) > 0 && $digits[0] === 0) array_shift($digits);
    if (!$digits) return array(0);

    $result = array();
    $source = $digits;

    while ($source) {
        $quotient = array();
        $remainder = 0;
        foreach ($source as $d) {
            $acc = $remainder * $fromBase + $d;
            $q = intdiv($acc, $toBase);
            $remainder = $acc % $toBase;
            if (!empty($quotient) || $q !== 0) $quotient[] = $q;
        }
        array_unshift($result, $remainder);
        $source = $quotient;
    }
    return $result ? $result : array(0);
}

# ─────────────────────────────────────────────────────────────────────────── //
#                          FUNCTION: digits_to_string                         //
# ─────────────────────────────────────────────────────────────────────────── //
function digits_to_string($digits, $base, $ALPH64, $ALPH36U) {
    if (!$digits) return '0';
    $s = '';
    if ($base <= 36) {
        foreach ($digits as $d) $s .= $ALPH36U[$d];
    } else {
        foreach ($digits as $d) $s .= $ALPH64[$d];
    }
    $trim = ltrim($s, '0');
    return $trim === '' ? '0' : $trim;
}

# ─────────────────────────────────────────────────────────────────────────── //
#                           FUNCTION: bits_to_php_int                         //
# ─────────────────────────────────────────────────────────────────────────── //
// Turn binary digits (array of 0/1) into a PHP int, with overflow checks.
function bits_to_php_int($bits) {
    $n = 0;
    foreach ($bits as $b) {
        if ($n > (PHP_INT_MAX >> 1)) {
            throw new OverflowException("Value too large for unary conversion on this platform.");
        }
        $n = ($n << 1) + ($b ? 1 : 0);
    }
    return $n;
}

/* -------------- Examples (uncomment to test) -------------- */

// echo convert_any("Hello", "text", 36), PHP_EOL;         // Text -> base36
// echo convert_any("SGVsbG8=", "base64", "text"), PHP_EOL; // Base64 -> text
// echo convert_any("SGVsbG8=", 64, 10), PHP_EOL;           // Numeric base64 -> base10 (trims '=')
// echo convert_any("ff", 36, 10), PHP_EOL;                 // Accepts lowercase for base36
// echo convert_any("1295", 10, 36), PHP_EOL;               // -> ZZ
// echo convert_any("48656c6c6f", "hex", "base64"), PHP_EOL;// -> SGVsbG8=
// echo convert_any(str_repeat('1', 13), 1, 2), PHP_EOL;    // Unary 13 -> 1101

/* ===================================================================== */
/*                     FUNCTION: resolve_rng_seed                           */
/* ===================================================================== */
/**
 * Validates a custom seed (Number Generator, Dice Roller, Coin Flip); if invalid, returns a generated seed and warning.
 * Valid seed: non-empty, digits only, 1–17 characters (mt_srand constraint).
 *
 * @param string|null $customSeed Raw seed value from user (e.g. $_POST['numgenseed'], $_POST['dice_seed'])
 * @return array{seed: string|null, warning: string|null} Effective seed to use; warning message if custom was invalid
 */
function resolve_rng_seed(?string $customSeed): array {
  $trimmed = $customSeed !== null ? trim($customSeed) : '';
  if ($trimmed === '') {
    return ['seed' => null, 'warning' => null];
  }
  if (ctype_digit($trimmed) && strlen($trimmed) >= 1 && strlen($trimmed) <= 17) {
    return ['seed' => $trimmed, 'warning' => null];
  }
  $generated = (string) random_int(0, PHP_INT_MAX);
  return [
    'seed' => $generated,
    'warning' => 'Custom seed was invalid (must be digits only, 1–17 digits). Using generated seed: ' . $generated,
  ];
}

/**
 * A number for display: js/rand_number.js shows it in the visitor's number format, and
 * Copy gives the raw digits. Only for HTML; use number_format() in attributes and plain text.
 *
 * @param int|float|string $n Number, or a digit string too long for an int
 * @param int|null $decimals Fixed number of decimals; null keeps ints and strings as they are
 */
function num_html(int|float|string $n, ?int $decimals = null): string {
  $raw = is_float($n) || $decimals !== null ? number_format((float) $n, $decimals ?? 0, '.', '') : (string) $n;
  $shown = preg_match('/^([+-]?)(\d+)(\.\d+)?$/', $raw, $m)
    ? $m[1] . preg_replace('/\B(?=(\d{3})+$)/', ',', $m[2]) . ($m[3] ?? '')
    : $raw;
  return '<span class="rand-num" data-num="' . htmlspecialchars($raw, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($shown, ENT_QUOTES, 'UTF-8') . '</span>';
}

/* ===================================================================== */
/*                     FUNCTION: joinNumGenResults                        */
/* ===================================================================== */
/**
 * Joins number generator results with the given separator.
 * When separator is newline, right-pads numbers so they align in a column.
 *
 * @param array $results List of numbers (int or string)
 * @param string $separator Separator between items (e.g. ", ", "\n", "\t")
 * @return string Joined string, optionally right-aligned for newline separator
 */
function joinNumGenResults(array $results, string $separator): string {
  if (count($results) === 1) {
    return (string) $results[0];
  }
  $strings = array_map('strval', $results);
  if ($separator === "\n") {
    $maxLen = max(array_map('strlen', $strings));
    $strings = array_map(fn($s) => str_pad($s, $maxLen, ' ', STR_PAD_LEFT), $strings);
  }
  return implode($separator, $strings);
}

/**
 * joinNumGenResults() as HTML with formatted numbers. Null when the separator could be read
 * as part of a number ("1,234, 5,678"); the caller then shows the plain text.
 */
function join_numgen_results_html(array $results, string $separator): ?string {
  if (count($results) === 1) {
    return num_html($results[0]);
  }
  if (preg_match("/^[ ,.']*\\z/", $separator)) {
    return null;
  }
  if ($separator !== "\n") {
    return implode(htmlspecialchars($separator, ENT_QUOTES, 'UTF-8'), array_map('num_html', $results));
  }
  // Right-aligned by the grid; the padding only matters for copied text.
  $width = max(array_map(fn($r) => strlen((string) $r), $results));
  return '<span class="rand-num-col">'
    . implode("\n", array_map(fn($r) => str_repeat(' ', $width - strlen((string) $r)) . num_html($r), $results))
    . '</span>';
}

/* ===================================================================== */
/*                       FUNCTION: copyableOutput                        */
/* ===================================================================== */
/**
 * Creates a copyable output box with a copy-to-clipboard button.
 * Optionally adds a "Use as input" button for two-way converters.
 *
 * @param string $content The content to display and copy.
 * @param string $label Optional label for the output.
 * @param array|null $useAsInput Optional: ['inputName' => string, 'swapNames' => [name1, name2]?, 'setSelectName' => string?, 'setSelectValue' => string?]
 * @param string|null $extraActionsHtml Optional HTML (e.g. download link) appended after Copy, before Use as input.
 * @return string HTML for the copyable output.
 */
function copyableOutput($content, $label = "", $useAsInput = null, ?string $extraActionsHtml = null, ?string $bodyHtml = null) {
  $uniqueId = "copy_" . uniqid();
  $html = "";
  
  if (!empty($label)) {
    $html .= "<strong class='copyable-label'>$label</strong>";
  }
  
  $html .= "<div class='copyable-content'>";
  $html .= "  <div class='copyable-body' id='$uniqueId'>";
  $html .= $bodyHtml ?? htmlspecialchars($content ?? '');
  $html .= "  </div>";
  $html .= "  <div class='copyable-actions'>";
  $html .= "  <button type='button' class='btn btn-sm " . btnClass('light') . "' onclick=\"copyToClipboard('$uniqueId', this)\" style='white-space: nowrap; border: 1px solid #e9ecef;'>";
  $html .= "    <i class='icon-copy'></i> Copy";
  $html .= "  </button>";
  if ($extraActionsHtml !== null && $extraActionsHtml !== '') {
    $html .= $extraActionsHtml;
  }
  if (is_array($useAsInput) && !empty($useAsInput['inputName'])) {
    $inputName = $useAsInput['inputName'];
    $attrs = ' class="btn btn-sm ' . btnClass('info') . ' btn-use-as-input" data-copyable-id="' . htmlspecialchars($uniqueId) . '" data-input-name="' . htmlspecialchars($inputName) . '"';
    if (!empty($useAsInput['swapNames']) && is_array($useAsInput['swapNames']) && count($useAsInput['swapNames']) === 2) {
      $attrs .= ' data-swap-names="' . htmlspecialchars(json_encode($useAsInput['swapNames'])) . '"';
    }
    if (!empty($useAsInput['setSelectName']) && isset($useAsInput['setSelectValue'])) {
      $attrs .= ' data-set-select-name="' . htmlspecialchars($useAsInput['setSelectName']) . '" data-set-select-value="' . htmlspecialchars((string) $useAsInput['setSelectValue']) . '"';
      if (isset($useAsInput['setSelectValueUndo'])) {
        $attrs .= ' data-set-select-value-undo="' . htmlspecialchars((string) $useAsInput['setSelectValueUndo']) . '"';
      }
    }
    $html .= "  <button type='button'" . $attrs . " style='white-space: nowrap; border: 1px solid #0dcaf0;' title='Replace input with this output (click again to undo)'>";
    $html .= "    <i class='icon-arrow-left-right'></i> Use as input";
    $html .= "  </button>";
  }
  $html .= "  </div>";
  $html .= "</div>";
  
  return $html;
}

/**
 * Comprehensive input validation helper
 * 
 * Validates input against various criteria including length, type, format,
 * and custom patterns. Returns detailed validation results.
 *
 * @param mixed $value The value to validate
 * @param array $rules Validation rules array with keys:
 *                     'required' => bool (default: true)
 *                     'minLength' => int
 *                     'maxLength' => int
 *                     'type' => 'string'|'number'|'email'|'url'|'ip'|'hostname'|'hex'|'json'|'base64'
 *                     'pattern' => regex pattern string
 *                     'allowedValues' => array of allowed values
 * @return array ['valid' => bool, 'error' => string|null, 'value' => mixed]
 * 
 * @example
 * $result = validateInput('test@example.com', ['type' => 'email']);
 * $result = validateInput(42, ['minLength' => 1, 'maxLength' => 1000]);
 * $result = validateInput('192.168.1.1', ['type' => 'ip']);
 */
function validateInput($value, $rules = []) {
  // Default rules
  $required = $rules['required'] ?? true;
  $minLength = $rules['minLength'] ?? null;
  $maxLength = $rules['maxLength'] ?? null;
  $type = $rules['type'] ?? null;
  $pattern = $rules['pattern'] ?? null;
  $allowedValues = $rules['allowedValues'] ?? null;
  
  // Check if required but empty
  if ($required && (empty($value) || (is_string($value) && trim($value) === ''))) {
    return ['valid' => false, 'error' => 'This field is required', 'value' => $value];
  }
  
  // Skip further validation if empty and not required
  if (!$required && (empty($value) || (is_string($value) && trim($value) === ''))) {
    return ['valid' => true, 'error' => null, 'value' => $value];
  }
  
  // Sanitize string input
  if (is_string($value)) {
    $value = trim($value);
  }
  
  // Check length constraints
  if ($minLength !== null && strlen((string)$value) < $minLength) {
    return ['valid' => false, 'error' => "Minimum length is {$minLength} characters", 'value' => $value];
  }
  
  if ($maxLength !== null && strlen((string)$value) > $maxLength) {
    return ['valid' => false, 'error' => "Maximum length is {$maxLength} characters", 'value' => $value];
  }
  
  // Type-specific validation
  if ($type !== null) {
    switch (strtolower($type)) {
      case 'number':
        if (!is_numeric($value)) {
          return ['valid' => false, 'error' => 'Must be a valid number', 'value' => $value];
        }
        break;
      
      case 'email':
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
          return ['valid' => false, 'error' => 'Must be a valid email address', 'value' => $value];
        }
        break;
      
      case 'url':
        if (!filter_var($value, FILTER_VALIDATE_URL)) {
          return ['valid' => false, 'error' => 'Must be a valid URL', 'value' => $value];
        }
        break;
      
      case 'ip':
        if (!filter_var($value, FILTER_VALIDATE_IP)) {
          return ['valid' => false, 'error' => 'Must be a valid IPv4 or IPv6 address', 'value' => $value];
        }
        break;
      
      case 'hostname':
        if (!is_hostname($value)) {
          return ['valid' => false, 'error' => 'Must be a valid hostname or domain', 'value' => $value];
        }
        break;
      
      case 'hex':
        if (!preg_match('/^[a-fA-F0-9]+$/', $value)) {
          return ['valid' => false, 'error' => 'Must contain only hexadecimal characters (0-9, a-f, A-F)', 'value' => $value];
        }
        break;
      
      case 'json':
        if (json_decode($value) === null && $value !== 'null') {
          return ['valid' => false, 'error' => 'Must be valid JSON', 'value' => $value];
        }
        break;
      
      case 'base64':
        if (!preg_match('/^[A-Za-z0-9+\/=]+$/', $value) || strlen($value) % 4 !== 0) {
          return ['valid' => false, 'error' => 'Must be valid base64 encoding', 'value' => $value];
        }
        break;
      
      case 'string':
        if (!is_string($value)) {
          return ['valid' => false, 'error' => 'Must be a string', 'value' => $value];
        }
        break;
    }
  }
  
  // Pattern validation
  if ($pattern !== null && !preg_match($pattern, $value)) {
    return ['valid' => false, 'error' => 'Format is invalid', 'value' => $value];
  }
  
  // Allowed values validation
  if ($allowedValues !== null && !in_array($value, $allowedValues, true)) {
    return ['valid' => false, 'error' => 'Value not in allowed list', 'value' => $value];
  }
  
  return ['valid' => true, 'error' => null, 'value' => $value];
}

/**
 * Parse the latest version information from CHANGELOG.md
 *
 * Extracts the most recent version number, date, and major features
 * from the changelog file to dynamically display in the dashboard.
 *
 * @return array|null Associative array with 'version', 'date', and 'features', or null on error
 * 
 * @example
 * $latest = getLatestChangelogVersion();
 * // Returns: ['version' => 'v1.2.3', 'date' => '2025-12-29', 'features' => [...]]
 */
function getLatestChangelogVersion(): ?array {
    $changelogPath = __DIR__ . '/../CHANGELOG.md';

    // is_readable avoids file_get_contents when the process cannot read the file
    // (file_exists alone is true for unreadable files and still emits warnings).
    if (!is_readable($changelogPath)) {
        return null;
    }

    $content = file_get_contents($changelogPath);
    if ($content === false) {
        return null;
    }

    // Skip [Unreleased]; use the first dated release section (dashboard "new in" strip).
    $parts = preg_split('/\n---\n/', $content);
    $releasedBody = null;
    $version = null;
    $date = null;
    foreach ($parts as $part) {
        $part = trim($part);
        if (preg_match('/^## \[v([\d.]+)\]\s*\((.+?)\)\s*\R(.*)$/s', $part, $m)) {
            $version = 'v' . $m[1];
            $date = $m[2];
            $releasedBody = $m[3];
            break;
        }
        if (preg_match('/^## \*\*v([\d.]+)\*\*\s*\((.+?)\)\s*\R(.*)$/s', $part, $m)) {
            $version = 'v' . $m[1];
            $date = $m[2];
            $releasedBody = $m[3];
            break;
        }
    }
    if ($version === null || $releasedBody === null) {
        return null;
    }

    $features = [];
    if (preg_match('/### (?:🎉\s*)?Major Features\s*\n((?:- .+?\n?)+?)(?=\n<details|\n###|$)/s', $releasedBody, $featuresMatch)) {
        $featuresText = $featuresMatch[1];
        if (preg_match_all('/- \*\*(.+?)\*\* [\-–] (.+?)(?:\n|$)/u', $featuresText, $featureMatches, PREG_SET_ORDER)) {
            foreach ($featureMatches as $match) {
                $features[] = [
                    'title' => trim($match[1]),
                    'description' => trim($match[2])
                ];
            }
        }
    }

    return [
        'version' => $version,
        'date' => $date,
        'features' => $features
    ];
}

/**
 * Absolute paths to font files in fonts/ (TTF and OTF), sorted by filename.
 *
 * @return list<string>
 */
function logo_discover_font_files(): array {
    $dir = APP_ROOT . DIRSEP . 'fonts';
    $paths = [];
    foreach (['*.ttf', '*.otf'] as $pattern) {
        $g = glob($dir . DIRSEP . $pattern);
        if (is_array($g)) {
            $paths = array_merge($paths, $g);
        }
    }
    usort($paths, static function (string $a, string $b): int {
        return strcasecmp(basename($a), basename($b));
    });
    return $paths;
}

/**
 * Timezone <select> with every identifier and its current UTC offset.
 *
 * @param string|null $selected Selected identifier; null = the server's default timezone
 * @param string $attrs Extra raw attributes (id, data-*), already escaped
 */
function timezone_select_html(string $inputName = "timezone", string $extraClass = "timezone-select", ?string $selected = null, string $attrs = ""): string {
  $selected ??= (date_default_timezone_get() ?: 'UTC');
  $name = htmlspecialchars($inputName, ENT_QUOTES, 'UTF-8');
  $class = htmlspecialchars(trim("form-select form-select-lg {$extraClass}"), ENT_QUOTES, 'UTF-8');
  $html = "<select name='{$name}' class='{$class}' {$attrs} style='font-family: monospace; border: 2px solid #495057; max-height: 400px;'>";
  foreach (DateTimeZone::listIdentifiers() as $timezone) {
    $offsetSeconds = (new DateTime("now", new DateTimeZone($timezone)))->getOffset();
    $offsetHours = $offsetSeconds / 3600;
    $offset = $offsetSeconds === 0 ? "UTC" : "UTC" . ($offsetHours > 0 ? '+' : '-') . abs($offsetHours);
    $sel = $timezone === $selected ? ' selected' : '';
    $html .= '<option value="' . $timezone . '"' . $sel . '>' . $timezone . ' (' . $offset . ')</option>';
  }
  return $html . "</select>";
}

/**
 * Captioned two-column table (label | copyable value).
 *
 * @param array<string,string> $rows Value by label
 */
function copyable_table_html(string $caption, array $rows): string {
  $html = '<div class="table-responsive mt-3"><table class="table table-dark table-striped table-hover align-middle mb-0" style="border: 1px solid #334155;">';
  if ($caption !== '') {
    $html .= '<caption class="text-start fw-bold" style="caption-side: top; color: var(--bs-body-color);">' . htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') . '</caption>';
  }
  $html .= '<tbody>';
  foreach ($rows as $label => $value) {
    $html .= '<tr><td style="width: 30%;">' . htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8') . '</td><td style="max-width: 360px;">'
      . copyableOutput((string) $value, '') . '</td></tr>';
  }
  return $html . '</tbody></table></div>';
}

/**
 * CSS colour for a number on a log scale: green at or below $low, through yellow and
 * orange, to red at or above $high.
 */
function size_scale_color(int|float $value, int|float $low, int|float $high): string {
  $t = $value <= $low ? 0.0 : ($value >= $high ? 1.0 : log($value / $low) / log($high / $low));
  return 'hsl(' . round(140 * (1 - $t)) . ' 80% 52%)';
}

/**
 * Help text for all tools (includes/data/module_help.php), keyed by module name.
 * @return array<string, string>
 */
function module_help_all(): array {
  static $help = null;
  return $help ??= require __DIR__ . '/data/module_help.php';
}

/** Help HTML for one tool, or null when it has none. */
function module_help_html(string $module): ?string {
  return module_help_all()[$module] ?? null;
}
