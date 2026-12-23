<?php

use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;

/**
 * Handler Registry - Functional approach to mapping actions to handler functions
 * 
 * Maintains a centralized registry of all available tool handlers.
 * Each action key maps to a handler function name that processes that specific tool.
 * Simplifies adding new tools by just registering them here.
 *
 * @return array Associative array where keys are action names and values are handler function names
 * 
 * @example
 * $registry = getHandlerRegistry();
 * $handler = $registry['hash']; // Returns: 'handle_hash'
 */
function getHandlerRegistry(): array {
    return [
        'stringgen' => 'handle_stringgen',
        'hash' => 'handle_hash',
        'hasher' => 'handle_hash',
        'numgen' => 'handle_numgen',
        'base' => 'handle_base',
        'hex' => 'handle_hex',
        'rot' => 'handle_rot',
        'openssl' => 'handle_openssl',
        'datetime' => 'handle_datetime',
        'relative_time' => 'handle_relative_time',
        'stringtools' => 'handle_stringtools',
        'ip' => 'handle_ip',
        'urlencode' => 'handle_urlencode',
        'htmlentities' => 'handle_htmlentities',
        'minify' => 'handle_minify',
        'metaphone' => 'handle_metaphone',
        'levenshtein' => 'handle_levenshtein',
        'token_calc' => 'handle_token_calc',
        'token_generate' => 'handle_token_generate',
        'diff' => 'handle_diff',
        'serialization' => 'handle_serialization',
        'spinwheel' => 'handle_spinwheel',
        'dice_roll' => 'handle_dice_roll',
        'coin_flip' => 'handle_coin_flip',
        'list_shuffle' => 'handle_list_shuffle',
        'passphrase' => 'handle_passphrase',
        'eightball' => 'handle_eightball',
        'card_draw' => 'handle_card_draw',
        'calc' => 'handle_calculator',
        'currency' => 'handle_currency',
        'qrcode' => 'handle_qrcode',
        'logo_generate' => 'handle_logo_generate',
        'regex' => 'handle_regex',
        'crontab' => 'handle_crontab',
        'brainfuck' => 'handle_brainfuck',
        'genid' => 'handle_genid',
        'id_decode' => 'handle_id_decode',
        'lorem' => 'handle_lorem',
        'fake_data' => 'handle_fake_data',
        'jwt' => 'handle_jwt',
        'shellcheck' => 'handle_shellcheck',
        'syntax_validate' => 'handle_syntax_validate',
        'ssh_keygen' => 'handle_ssh_keygen',
        'keypair_generate' => 'handle_keypair_generate',
        'csr_generate' => 'handle_csr_generate',
        'pem_openssh_convert' => 'handle_pem_openssh_convert',
        'crypto_diagnostics' => 'handle_crypto_diagnostics',
        'ssh_key_verify' => 'handle_ssh_key_verify',
        'keypair_sign_verify' => 'handle_keypair_sign_verify',
    ];
}

/**
 * Execute a handler function based on the request action
 * 
 * Looks up and executes the appropriate handler function for a given action.
 * Falls back to special case checks for handlers that use non-standard request keys.
 * Returns the handler's output or null if no matching handler found.
 *
 * @param array $request The request data, typically from $_POST
 *                       Should contain an 'action' key for normal routing
 * @return string|null The handler's output HTML/text, or null if no handler matched
 * 
 * @example
 * $request = ['action' => 'hash', 'hash' => 'md5', 'input' => 'hello'];
 * echo executeHandler($request); // Calls handle_hash() and returns its output
 */
function executeHandler(array $request): ?string {
    $action = $request['action'] ?? '';
    $registry = getHandlerRegistry();
    
    // Check if handler exists
    if (isset($registry[$action]) && function_exists($registry[$action])) {
        return call_user_func($registry[$action], $request);
    }
    
    // Check for special cases (hash, numgen with different POST keys)
    if (isset($request['hash'])) {
        return handle_hash($request);
    }
    if (isset($request['numgenfrom']) && isset($request['numgento'])) {
        return handle_numgen($request);
    }
    if (isset($request['rot'])) {
        return handle_rot($request);
    }
    
    return null;
}

// ============================================================================
// Request Helper Functions
// ============================================================================

/**
 * Get a value from the request array with a default fallback
 *
 * @param array $request The request array (typically $_POST)
 * @param string $key The key to retrieve
 * @param mixed $default The value to return if key doesn't exist. Default: null
 * @return mixed The requested value or default
 */
function req_get(array $request, string $key, $default = null) {
    return $request[$key] ?? $default;
}

/**
 * Get and cast an integer value from the request array
 *
 * @param array $request The request array (typically $_POST)
 * @param string $key The key to retrieve
 * @param int $default The value to return if key doesn't exist. Default: 0
 * @return int The integer value or default
 */
function req_int(array $request, string $key, int $default = 0): int {
    return isset($request[$key]) ? intval($request[$key]) : $default;
}

/**
 * Get and cast a float value from the request array
 *
 * @param array $request The request array (typically $_POST)
 * @param string $key The key to retrieve
 * @param float $default The value to return if key doesn't exist. Default: 0.0
 * @return float The float value or default
 */
function req_float(array $request, string $key, float $default = 0.0): float {
    return isset($request[$key]) ? floatval($request[$key]) : $default;
}

/**
 * Check if a boolean value exists and equals 1 in the request array
 *
 * @param array $request The request array (typically $_POST)
 * @param string $key The key to check
 * @return bool True if key exists and equals 1, false otherwise
 */
function req_bool(array $request, string $key): bool {
    return isset($request[$key]) && $request[$key] == 1;
}

/**
 * Validate a request value with specified rules
 *
 * @param array $request The request array (typically $_POST)
 * @param string $key The key to validate
 * @param array $rules Validation rules (see validateInput() for format)
 * @return array ['valid' => bool, 'error' => string|null, 'value' => mixed]
 */
function req_validate(array $request, string $key, array $rules = []): array {
    $value = $request[$key] ?? null;
    return validateInput($value, $rules);
}

/**
 * Get and validate a string from request with rules
 *
 * @param array $request The request array
 * @param string $key The key to retrieve
 * @param int|null $minLength Minimum string length
 * @param int|null $maxLength Maximum string length
 * @return array ['valid' => bool, 'error' => string|null, 'value' => string]
 */
function req_string(array $request, string $key, ?int $minLength = null, ?int $maxLength = null): array {
    $rules = ['type' => 'string', 'required' => true];
    if ($minLength !== null) $rules['minLength'] = $minLength;
    if ($maxLength !== null) $rules['maxLength'] = $maxLength;
    return req_validate($request, $key, $rules);
}

/**
 * Get and validate an integer from request with range
 *
 * @param array $request The request array
 * @param string $key The key to retrieve
 * @param int|null $min Minimum value
 * @param int|null $max Maximum value
 * @return array ['valid' => bool, 'error' => string|null, 'value' => int]
 */
function req_int_validated(array $request, string $key, ?int $min = null, ?int $max = null): array {
    $value = req_int($request, $key, 0);
    
    if ($min !== null && $value < $min) {
        return ['valid' => false, 'error' => "Value must be at least {$min}", 'value' => $value];
    }
    
    if ($max !== null && $value > $max) {
        return ['valid' => false, 'error' => "Value must be at most {$max}", 'value' => $value];
    }
    
    return ['valid' => true, 'error' => null, 'value' => $value];
}

/**
 * Read the seed_field_html() fields: null seed (secure random_int()) when the switch is off
 * or the seed is empty. An invalid seed is replaced by a generated one, with a warning
 * (resolve_rng_seed()).
 *
 * @return array{valid: bool, seed: ?string, warning: ?string, error?: string}
 */
function req_seed(array $request, string $prefix): array {
    if (!req_bool($request, $prefix . 'useseed') || trim((string) req_get($request, $prefix . 'seed', '')) === '') {
        return ['valid' => true, 'seed' => null, 'warning' => null];
    }
    $validation = req_string($request, $prefix . 'seed', 1, 100);
    if (!$validation['valid']) {
        return ['valid' => false, 'seed' => null, 'warning' => null, 'error' => 'Seed: ' . $validation['error']];
    }
    return ['valid' => true] + resolve_rng_seed($validation['value']);
}

/**
 * Notes shown under seeded output: invalid-seed warning, "not secure" notice and the seed used.
 * Empty when no seed was used.
 */
function rng_seed_notes(?string $seed, ?string $warning): string {
    if ($seed === null) {
        return '';
    }
    $out = $warning ? formatOutput($warning, 6, "warning") : '';
    $out .= rng_source_notice('seeded mt_rand() (reproducible)');
    $out .= "<div class='rng-seed-used'><small><strong>Seed used:</strong> " . htmlspecialchars($seed) . "</small></div>";
    return $out;
}

/**
 * Wrap content in a copyable output container
 *
 * @param string $content The content to display and copy
 * @param string $label Optional label for the output section. Default: ""
 * @param array|null $useAsInput Optional use-as-input button config for two-way converters
 * @return string HTML formatted copyable output element
 */
function output_copyable(string $content, string $label = "", ?array $useAsInput = null, ?string $extraActionsHtml = null, ?string $bodyHtml = null): string {
    return "<div style='margin-bottom: 15px;'>" . copyableOutput($content, $label, $useAsInput, $extraActionsHtml, $bodyHtml) . "</div>";
}

// ============================================================================
// Handler Functions - Tool-specific request processors
// ============================================================================

/**
 * Handle random string generation requests
 *
 * Processes requests to generate random strings with specified character sets
 * and options. Returns formatted output with generated strings and statistics.
 *
 * @param array $req Request array containing: 'digits', 'strings', 'a', 'l', 'u', 'n', 's', 'e', 'x', 'X', 'c', 'cchars'
 * @return string Formatted HTML output with generated strings or error message
 */
function handle_stringgen(array $req): string {
    // Validate digits input
    $digitValidation = req_int_validated($req, 'digits', 1, 1000000);
    if (!$digitValidation['valid']) {
        return formatOutput($digitValidation['error'], type: "danger");
    }
    $length = $digitValidation['value'];

    // Validate strings count
    $stringsValidation = req_int_validated($req, 'strings', 1, 10000);
    if (!$stringsValidation['valid']) {
        return formatOutput($stringsValidation['error'], type: "danger");
    }
    $strings = $stringsValidation['value'];
    
    $charsets = '';
    foreach (['a', 'l', 'u', 'n', 's', 'e', 'x', 'X', 'c'] as $opt) {
        if (req_bool($req, $opt)) {
            $charsets .= $opt;
        }
    }
    
    if (empty($charsets)) {
        return formatOutput("You must select at least one character set.", type: "danger");
    }
    
    $cchars = req_get($req, 'cchars', '');
    $cryptoSafe = req_bool($req, 'cryptoSafe');
    $avoidAmbiguous = req_bool($req, 'avoidAmbiguous');

    // Optional min/max count per character type; empty field = no limit
    $limits = ['min' => [], 'max' => []];
    foreach ($limits as $kind => $_) {
        foreach (STRINGGEN_CHAR_TYPES as $type => $label) {
            $raw = trim((string) req_get($req, "{$kind}_$type", ''));
            if ($raw === '') {
                continue;
            }
            if (!ctype_digit($raw)) {
                return formatOutput(ucfirst($kind) . " $label must be a whole number of 0 or more.", type: "danger");
            }
            $limits[$kind][$type] = (int) $raw;
        }
    }
    ['min' => $min, 'max' => $max] = $limits;

    $pool = stringgen_charset_chars($charsets, $cchars, $avoidAmbiguous);
    $limitError = stringgen_validate_limits($pool, $length, $max, $min);
    if ($limitError !== null) {
        return formatOutput($limitError, type: "danger");
    }
    $poolSize = count($pool);
    $opts = ['avoidAmbiguous' => $avoidAmbiguous, 'min' => $min, 'max' => $max];

    $results = [];
    $infoTables = [];

    for ($i = 0; $i < $strings; $i++) {
        if ($cryptoSafe) {
            $string = genStrCrypto($charsets, $length, $cchars, $opts);
        } else {
            $string = genStr($charsets, $length, $cchars, $opts);
        }
        $results[] = $string;
        
        $table = "<table class='table table-default'>";
        $table .= "<tr><td>String</td><td><pre>$string</pre></td></tr>";
        $table .= "<tr><td>MD5</td><td><pre>" . hash('md5', $string) . "</pre></td></tr>";
        $table .= "<tr><td>SHA1</td><td><pre>" . hash('sha1', $string) . "</pre></td></tr>";
        $table .= "<tr><td>SHA256</td><td><pre>" . hash('sha256', $string) . "</pre></td></tr>";
        $table .= "<tr><td>SHA512</td><td><pre>" . hash('sha512', $string) . "</pre></td></tr>";
        $combinations = num_html($poolSize ** $length);
        $limitNote = (empty($max) && empty(array_filter($min))) ? '' : "<br><small>Upper bound: min/max limits reduce this</small>";
        $table .= "<tr><td>Possible combinations</td><td><pre>$combinations (" . $poolSize . "^$length)</pre>$limitNote</td></tr>";
        $table .= "<tr><td>Entropy</td><td>" . entropy_badge_html($length * log($poolSize, 2)) . "$limitNote</td></tr>";
        $table .= "</table>";
        $infoTables[] = $table;
    }

    $output = "<hr>";
    $output .= rng_source_notice($cryptoSafe ? null : 'mt_rand()');
    foreach ($results as $string) {
        $output .= output_copyable($string);
    }

    $infoContent = implode('', $infoTables);
    $output .= "
    <button class='btn btn-info' type='button' data-bs-toggle='collapse' data-bs-target='#additionalInfo' aria-expanded='false' aria-controls='additionalInfo'>" . icon('info') . "</button>
    <div id='additionalInfo' class='collapse' style='margin:15px;'>
      <div class='card border-info'>
        <h4 class='card-header text-bg-info'>" . icon('info') . " Info</h4>
        <div class='card-body'>$infoContent</div>
      </div>
    </div>";

    return $output;
}

/**
 * Handle cryptographic hashing requests
 *
 * Generates hash values for input text using specified or all available
 * algorithms (MD5, SHA1, SHA256, SHA512, etc.).
 *
 * @param array $req Request array containing: 'hash' (input), 'hashalgo' (optional algorithm)
 * @return string Formatted HTML with hash values for each algorithm
 */
function handle_hash(array $req): string {
    // Validate input exists
    $input = req_get($req, 'hash', '');
    
    if (empty($input)) {
        return formatOutput("Input text is required for hashing.", type: "danger");
    }
    
    // Validate input length
    if (strlen($input) > 100000) {
        return formatOutput("Input text must be at most 100,000 characters.", type: "danger");
    }

    $hashRounds = isset($req['hashrounds']) ? (int) $req['hashrounds'] : 1;
    $hashRounds = max(1, min(1000, $hashRounds));
    
    $hashalgo = req_get($req, 'hashalgo', 'all');
    
    // Validate algorithm if provided and not 'all'
    if ($hashalgo !== 'all' && !in_array($hashalgo, hash_algos())) {
        return formatOutput("Invalid hash algorithm selected.", type: "danger");
    }
    
    $types = ($hashalgo !== 'all' && in_array($hashalgo, hash_algos())) 
        ? [$hashalgo] 
        : hash_algos();

    $output = "";
    $useAsInput = ['inputName' => 'hash'];
    foreach ($types as $type) {
        $hashValue = (string) $input;
        for ($round = 0; $round < $hashRounds; $round++) {
            $hashValue = hash($type, $hashValue);
        }
        $label = $hashRounds > 1 ? "$type ({$hashRounds} rounds)" : $type;
        $output .= output_copyable($hashValue, $label, $useAsInput);
    }
    
    return formatOutput($output);
}

/**
 * Handle random number generation requests
 *
 * Generates a random integer between two values (or within a digit range) with
 * optional seed support. Supports filtering by type: any, prime, odd, even.
 *
 * @param array $req Request array: 'numgenfrom'/'numgento' or 'numgenrangemode'='digits' with 'numgenmindig'/'numgenmaxdig'
 * @return string Formatted HTML with generated number and seed info if provided
 */
function handle_numgen(array $req): string {
    $rangeMode = isset($req['numgenrangemode']) && $req['numgenrangemode'] === 'digits' ? 'digits' : 'numeric';
    $minDigits = null;
    $maxDigits = null;
    $useLargeDigitPath = false;

    if ($rangeMode === 'digits') {
        $digitBounds = resolve_numgen_digit_bounds($req);
        if ($digitBounds === null) {
            $maxDigitsAllowed = max_configurable_numgen_digits();
            return formatOutput("Invalid digit range. Use digits 1-{$maxDigitsAllowed} and ensure min <= max.", type: "danger");
        }
        [$minDigits, $maxDigits] = $digitBounds;
        $useLargeDigitPath = $maxDigits > max_supported_numgen_digits();

        if (!$useLargeDigitPath) {
            $range = digit_range_to_numeric($minDigits, $maxDigits);
            if ($range === null) {
                $maxDigitsAllowed = max_supported_numgen_digits();
                return formatOutput("Invalid digit range. Use digits 1-{$maxDigitsAllowed} and ensure min <= max.", type: "danger");
            }
            [$from, $to] = $range;
        }
    } else {
        // Validate 'from' parameter
        $fromValidation = req_int_validated($req, 'numgenfrom', -1000000000, 1000000000);
        if (!$fromValidation['valid']) {
            return formatOutput($fromValidation['error'], type: "danger");
        }
        $from = $fromValidation['value'];

        // Validate 'to' parameter
        $toValidation = req_int_validated($req, 'numgento', -1000000000, 1000000000);
        if (!$toValidation['valid']) {
            return formatOutput($toValidation['error'], type: "danger");
        }
        $to = $toValidation['value'];

        // Ensure 'from' is not greater than 'to'
        if ($from > $to) {
            return formatOutput("'From' value must be less than or equal to 'To' value.", type: "danger");
        }
    }

    // Validate number type
    $allowedTypes = ['any', 'prime', 'composite', 'odd', 'even', 'square', 'palindromic', 'fibonacci'];
    $type = isset($req['numgentype']) && in_array($req['numgentype'], $allowedTypes, true)
        ? $req['numgentype']
        : 'any';

    if ($useLargeDigitPath && !numgen_type_supports_large_values($type)) {
        $nativeDigits = max_supported_numgen_digits();
        $largeCap = max_configurable_numgen_digits();
        return formatOutput("Type '{$type}' is only supported up to {$nativeDigits} digits. For digit ranges above that (up to {$largeCap} digits), use any, odd, even, palindromic, prime, or composite (requires GMP).", type: "danger");
    }
    if ($useLargeDigitPath && !numgen_large_gmp_available()) {
        return formatOutput("Large digit generation requires the GMP PHP extension (including gmp_prob_prime).", type: "danger");
    }

    // Resolve seed: validate custom seed if provided; invalid → use generated seed + warning
    $seedRes = req_seed($req, 'numgen');
    if (!$seedRes['valid']) {
        return formatOutput($seedRes['error'], type: "danger");
    }
    $seed = $seedRes['seed'];

    // Validate quantity (1–500)
    $qty = isset($req['numgenqty']) ? (int) $req['numgenqty'] : 1;
    $qty = max(1, min(500, $qty));

    // Separator for multiple numbers (preset or custom, max 20 chars)
    $sepPresets = [ 'comma' => ', ', 'newline' => "\n", 'tab' => "\t", 'space' => ' ', 'pipe' => ' | ' ];
    $preset = isset($req['numgensep_preset']) ? $req['numgensep_preset'] : '';
    $separator = isset($sepPresets[$preset]) ? $sepPresets[$preset] : (isset($req['numgenseparator']) ? (string)$req['numgenseparator'] : ', ');
    $separator = mb_substr($separator, 0, 20);
    if ($separator === '') {
        $separator = ', ';
    }

    // Secure (random_int) by default; a seed switches to seeded mt_rand once so the
    // same seed gives a reproducible sequence for multiple numbers.
    rng_seed($seed !== null ? (int) $seed : null);

    $results = [];
    for ($i = 0; $i < $qty; $i++) {
        if ($useLargeDigitPath) {
            $result = random_large_numgen_value_by_digits($minDigits, $maxDigits, $type);
            if (is_string($result) && str_contains($result, "alert alert-")) {
                return $result;
            }
            $results[] = $result;
            continue;
        }

        $result = numGen($from, $to, null, $type);
        if (is_string($result)) {
            return $result;
        }
        $results[] = $result;
    }

    $joined = joinNumGenResults($results, $separator);
    $output = output_copyable($joined, bodyHtml: join_numgen_results_html($results, $separator));

    $output .= $seed !== null ? rng_seed_notes($seed, $seedRes['warning']) : rng_source_notice(null);
    rng_seed(null);

    return $output;
}

/**
 * Handle base conversion requests
 *
 * Converts data between different encoding formats (text, base64, base32, hex, etc.)
 * Supports bidirectional conversion between any supported base formats.
 *
 * @param array $req Request array containing: 'base' (input), 'from' (source format), 'to' (target format)
 * @return string Formatted HTML with conversion result or error message
 */
function handle_base(array $req): string {
    // Get and validate input
    $input = req_get($req, 'base', '');
    
    // Validate input length (up to 1MB encoded)
    if (strlen($input) > 1000000) {
        return formatOutput("Input must be at most 1,000,000 characters.", type: "danger");
    }

    $fromRaw = req_get($req, 'from', 'auto');
    $to = req_get($req, 'to', 'base64');
    $autoDetected = false;

    if (strtolower(trim((string) $fromRaw)) === 'auto') {
        try {
            $from = detect_convert_any_selector($input);
            $autoDetected = true;
        } catch (Exception $e) {
            return formatOutput($e->getMessage(), type: "danger");
        }
    } else {
        $from = $fromRaw;
        if (!is_convert_any_selector($from)) {
            return formatOutput("Invalid source format specified.", type: "danger");
        }
    }

    if (!is_convert_any_selector($to)) {
        return formatOutput("Invalid target format specified.", type: "danger");
    }

    try {
        $result = convert_any($input, $from, $to);
        $fromLabel = convert_any_selector_label($from);
        $toLabel = convert_any_selector_label($to);
        $heading = htmlspecialchars($fromLabel . ' → ' . $toLabel, ENT_QUOTES, 'UTF-8');
        if ($autoDetected) {
            $heading .= ' <span class="text-muted fw-normal">(auto-detected source)</span>';
        }
        $output = "<div style='margin-bottom: 20px;'>";
        $output .= "<div style='margin-bottom: 15px;'><strong>{$heading}</strong></div>";
        $output .= copyableOutput($result, '', ['inputName' => 'base', 'swapNames' => ['from', 'to']]);
        $output .= "</div>";
        return $output;
    } catch (Exception $e) {
        return formatOutput($e->getMessage(), type: "danger");
    }
}

/**
 * Handle binary/hex conversion and IP/hex conversion requests
 *
 * Processes requests for bin2hex, hex2bin, ip2hex, and hex2ip conversions.
 * Handles multiple IPs with comma separation for ip2hex conversion.
 *
 * @param array $req Request array containing: 'tool' (bin2hex|hex2bin|ip2hex|hex2ip), 'binhex'|'iphex' (input),
 *                   'split' (optional), 'delimiter', 'chunklength'
 * @return string Formatted HTML with conversion result or error message
 */
/**
 * "01001000 01101001" -> "4869". Space-separated groups are bytes (each padded to 8 bits);
 * one unbroken run is left-padded to a whole number of bytes.
 */
function binhex_bits_to_hex(string $bits): string {
    $groups = preg_split('/\s+/', trim($bits), -1, PREG_SPLIT_NO_EMPTY);
    if (count($groups) === 1) {
        $run = $groups[0];
        $groups = str_split(str_pad($run, (int) ceil(strlen($run) / 8) * 8, '0', STR_PAD_LEFT), 8);
    }
    $hex = '';
    foreach ($groups as $group) {
        foreach (str_split(str_pad($group, (int) ceil(strlen($group) / 8) * 8, '0', STR_PAD_LEFT), 8) as $byte) {
            $hex .= str_pad(dechex(bindec($byte)), 2, '0', STR_PAD_LEFT);
        }
    }
    return $hex;
}

function handle_hex(array $req): string {
    // Validate tool selection
    $allowedTools = ['bin2hex', 'hex2bin', 'ip2hex', 'hex2ip'];
    $tool = req_get($req, 'tool');
    if (!in_array($tool, $allowedTools)) {
        return formatOutput("Invalid tool selected.", type: "danger");
    }

    // Get input - try binhex first, then iphex
    $input = trim(req_get($req, 'binhex', '') ?: req_get($req, 'iphex', ''));
    
    if (empty($input)) {
        return formatOutput("Input is required.", type: "danger");
    }
    
    // Validate input length
    if (strlen($input) > 100000) {
        return formatOutput("Input must be at most 100,000 characters.", type: "danger");
    }

    // Validate chunk length for split output
    $chunkLength = req_int($req, 'chunklength', 2);
    if ($chunkLength < 1 || $chunkLength > 100) {
        return formatOutput("Chunk length must be between 1 and 100.", type: "danger");
    }

    $split = req_bool($req, 'split');
    $delimiter = req_get($req, 'delimiter', ':');

    $output = '';
    
    if ($tool == 'bin2hex') {
        // Bits ("01001000 01101001") become hex per byte; any other input is hex-encoded as text bytes.
        $output = preg_match('/^[01\s]+$/', $input) ? binhex_bits_to_hex($input) : bin2hex($input);
        if ($split) {
            $output = chunk_split($output, $chunkLength, $delimiter);
            $output = rtrim($output, $delimiter);
        }
    } 
    elseif ($tool == 'hex2bin') {
        $input = preg_replace('/^0x|[^a-zA-Z0-9]/', '', $input);
        if (!ctype_xdigit($input) || (strlen($input) % 2) != 0) {
            return formatOutput("Input must only include hexadecimal and have an even length.", type: "danger");
        }
        $bytes = hex2bin($input);
        $bits = array_map(fn($byte) => str_pad(decbin(ord($byte)), 8, '0', STR_PAD_LEFT), str_split($bytes));
        $output = implode($split ? $delimiter : ' ', $bits);
        if (mb_check_encoding($bytes, 'UTF-8') && !preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $bytes)) {
            $output .= "\n\nAs text: " . $bytes;
        }
    }
    elseif ($tool == 'ip2hex') {
        $input = str_replace(" ", "", $input);
        if (strpos($input, ",") !== false) {
            $ips = explode(",", $input);
            // Several IPs: one per line with "Add line breaks", otherwise comma-separated.
            $separator = req_bool($req, 'linebreak') ? "\n" : ", ";
            $output = implode($separator, array_map(fn($ip) => ip2hex($ip, $split, $delimiter), array_filter($ips, fn($ip) => $ip !== '')));
        } else {
            $output = ip2hex($input, $split, $delimiter);
        }
    }
    elseif ($tool == 'hex2ip') {
        $output = hex2ip($input);
    }

    $inputName = !empty($req['binhex']) ? 'binhex' : 'iphex';
    return output_copyable($output, '', ['inputName' => $inputName]);
}

/**
 * Normalize subnet field: dotted IPv4 mask or /prefix (e.g. /24).
 */
function handle_ip_normalize_subnet_mask(string $subnet): ?string {
    $subnet = trim($subnet);
    if ($subnet === '') {
        return null;
    }
    if (preg_match('/^\/?(\d{1,2})$/', $subnet, $m)) {
        $p = (int) $m[1];
        if ($p < 0 || $p > 32) {
            return null;
        }
        if ($p === 0) {
            return '0.0.0.0';
        }
        if ($p === 32) {
            return '255.255.255.255';
        }
        $mask = (-1 << (32 - $p)) & 0xFFFFFFFF;

        return long2ip($mask);
    }
    if (filter_var($subnet, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        return $subnet;
    }

    return null;
}

/**
 * Parse IPv4 alone or IPv4/CIDR (e.g. 10.0.0.0/20).
 *
 * @return array{ip: string, prefix: ?int}|null
 */
function handle_ip_parse_ipv4_optional_cidr(string $raw): ?array {
    $raw = trim($raw);
    if ($raw === '') {
        return null;
    }
    if (preg_match('/^(\d{1,3}(?:\.\d{1,3}){3})\s*\/\s*(\d{1,2})$/', $raw, $m)) {
        if (filter_var($m[1], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
            return null;
        }
        $prefix = (int) $m[2];
        if ($prefix < 0 || $prefix > 32) {
            return null;
        }

        return ['ip' => $m[1], 'prefix' => $prefix];
    }
    if (filter_var($raw, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
        return null;
    }

    return ['ip' => $raw, 'prefix' => null];
}

/**
 * Convert a contiguous dotted IPv4 mask to a CIDR prefix length.
 */
function handle_ip_mask_to_prefix(string $mask): ?int {
    if (filter_var($mask, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
        return null;
    }
    $long = ip2long($mask);
    if ($long === false) {
        return null;
    }
    $unsigned = (int) sprintf('%u', $long);
    if ($unsigned === 0) {
        return 0;
    }
    if ($unsigned === 0xFFFFFFFF) {
        return 32;
    }
    $host = (~$unsigned) & 0xFFFFFFFF;
    // Contiguous mask: host bits form 2^n - 1
    if (($host & ($host + 1)) !== 0) {
        return null;
    }

    return 32 - (int) log($host + 1, 2);
}

/**
 * Render a key/value result table for networking tools.
 *
 * @param array<string, string> $rows
 */
function handle_ip_kv_table(array $rows): string {
    $out = '<div class="table-responsive"><table class="table table-dark table-striped table-hover align-middle mb-0" style="border: 1px solid #334155;"><tbody>';
    foreach ($rows as $k => $v) {
        $out .= '<tr><th class="text-nowrap" scope="row">' . htmlspecialchars((string) $k, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</th><td style="font-family: monospace;">' . htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</td></tr>';
    }
    $out .= '</tbody></table></div>';

    return $out;
}

/**
 * Handle DNS lookup, CIDR/range conversion, and subnet calculator (action ip).
 *
 * @param array $req Request with 'tool': dnslookup|cidr2range|range2cidr|subnetmask
 */
function handle_ip(array $req): string {
    $allowedTools = ['dnslookup', 'cidr2range', 'range2cidr', 'subnetmask'];
    $tool = req_get($req, 'tool');
    if (!in_array($tool, $allowedTools, true)) {
        return formatOutput('Invalid networking tool selected.', type: 'danger');
    }

    if ($tool === 'dnslookup') {
        $q = trim(req_get($req, 'hostname', ''));
        if ($q === '') {
            return formatOutput('Hostname or IP is required.', type: 'danger');
        }
        if (strlen($q) > 253 || preg_match('/\s/', $q)) {
            return formatOutput('Invalid input.', type: 'danger');
        }

        if (filter_var($q, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_IPV6)) {
            $ptr = @gethostbyaddr($q);
            $ptrLabel = ($ptr !== false && $ptr !== $q) ? $ptr : '—';

            return handle_ip_kv_table(['Query' => $q, 'PTR (reverse DNS)' => $ptrLabel]);
        }

        if (filter_var($q, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false) {
            return formatOutput('Invalid hostname.', type: 'danger');
        }

        $ipv4 = [];
        $ipv6 = [];
        if (function_exists('dns_get_record')) {
            foreach (@dns_get_record($q, DNS_A) ?: [] as $rec) {
                if (!empty($rec['ip'])) {
                    $ipv4[] = $rec['ip'];
                }
            }
            foreach (@dns_get_record($q, DNS_AAAA) ?: [] as $rec) {
                if (!empty($rec['ipv6'])) {
                    $ipv6[] = $rec['ipv6'];
                }
            }
        }
        $gb = @gethostbyname($q);
        if ($gb !== $q && filter_var($gb, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            if (!in_array($gb, $ipv4, true)) {
                array_unshift($ipv4, $gb);
            }
        }

        return handle_ip_kv_table([
            'Query' => $q,
            'A (IPv4)' => $ipv4 ? implode(', ', array_unique($ipv4)) : '—',
            'AAAA (IPv6)' => $ipv6 ? implode(', ', array_unique($ipv6)) : '—',
        ]);
    }

    if ($tool === 'cidr2range') {
        $cidr = trim(req_get($req, 'cidr', ''));
        if ($cidr === '') {
            return formatOutput('CIDR is required.', type: 'danger');
        }
        if (strlen($cidr) > 128) {
            return formatOutput('CIDR input is too long.', type: 'danger');
        }
        $range = cidr2range($cidr);
        if ($range === false) {
            return formatOutput('Invalid CIDR notation.', type: 'danger');
        }

        $prefix = (int) (explode('/', $range['cidr'], 2)[1] ?? -1);
        $mask = handle_ip_normalize_subnet_mask('/' . $prefix);

        return handle_ip_kv_table([
            'CIDR' => $range['cidr'],
            'Subnet mask' => $mask ?? '—',
            'Start' => $range['start'],
            'End' => $range['end'],
            'Total addresses' => (string) $range['total'],
        ]);
    }

    if ($tool === 'range2cidr') {
        $start = trim(req_get($req, 'startip', ''));
        $end = trim(req_get($req, 'endip', ''));
        if ($start === '' || $end === '') {
            return formatOutput('Start and end IP are required.', type: 'danger');
        }
        if (ip2long($start) !== false && ip2long($end) !== false && ip2long($start) > ip2long($end)) {
            [$start, $end] = [$end, $start];
        }
        $result = range2cidr($start, $end);
        if ($result === false || empty($result['cidrs'])) {
            return formatOutput('Invalid IPv4 range.', type: 'danger');
        }

        return handle_ip_kv_table([
            'Start' => $result['start'],
            'End' => $result['end'],
            'CIDR block(s)' => implode(', ', $result['cidrs']),
            'Block count' => (string) $result['total'],
            'IPs in range' => (string) $result['total_ips'],
        ]);
    }

    // subnetmask
    $ipRaw = trim(req_get($req, 'ip', ''));
    $subnetRaw = trim(req_get($req, 'subnet', ''));
    if ($ipRaw === '') {
        return formatOutput('IP address is required (optionally with /prefix, e.g. 10.0.0.0/20).', type: 'danger');
    }
    $parsed = handle_ip_parse_ipv4_optional_cidr($ipRaw);
    if ($parsed === null) {
        return formatOutput('Invalid IPv4 address or CIDR (e.g. 192.168.1.100 or 10.0.0.0/20).', type: 'danger');
    }
    $ip = $parsed['ip'];
    if ($subnetRaw === '' && $parsed['prefix'] !== null) {
        $subnetRaw = '/' . $parsed['prefix'];
    }
    if ($subnetRaw === '') {
        return formatOutput('Subnet (mask or /prefix) is required.', type: 'danger');
    }
    $subnet = handle_ip_normalize_subnet_mask($subnetRaw);
    if ($subnet === null) {
        return formatOutput('Invalid subnet mask or prefix (use dotted mask or /0–/32).', type: 'danger');
    }
    $info = subnetmask($ip, $subnet);
    if ($info === false) {
        return formatOutput('Could not compute subnet information.', type: 'danger');
    }

    return handle_ip_kv_table([
        'Address' => $ip,
        'Subnet mask' => $info['subnet'],
        'CIDR' => $info['cidr'],
        'Network' => $info['network'],
        'Broadcast' => $info['broadcast'],
        'First usable' => $info['start'],
        'Last usable' => $info['end'],
        'Usable hosts' => (string) $info['total_ips'],
        'Total addresses' => (string) $info['total'],
    ]);
}

/**
 * Handle ROT cipher requests
 *
 * Performs ROT (rotate cipher) transformation on text. Can apply a single
 * rotation amount or brute force all 26 possible rotations.
 *
 * @param array $req Request array containing: 'rot' (input), 'rotations' (shift amount),
 *                   'bruteforce' (optional, shows all 26 rotations)
 * @return string Formatted HTML with rotated text or all brute force options
 */
function handle_rot(array $req): string {
    // Get and validate input
    $input = req_get($req, 'rot', '');
    
    if (empty($input)) {
        return formatOutput("Input text is required.", type: "danger");
    }
    
    if (strlen($input) > 100000) {
        return formatOutput("Input must be at most 100,000 characters.", type: "danger");
    }

    $bruteforce = req_bool($req, 'bruteforce');

    if ($bruteforce) {
        $output = "";
        for ($i = 0; $i < 26; $i++) {
            $rotated = str_rot($input, $i);
            $output .= output_copyable($rotated, "ROT" . $i, ['inputName' => 'rot']);
        }
        return $output;
    }

    // Normalize rotation amount to 0-25 so larger/negative inputs still work
    $rotationsRaw = req_int($req, 'rotations', 13);
    $rotations = (($rotationsRaw % 26) + 26) % 26;

    $result = str_rot($input, $rotations);

    $note = '';
    if ($rotationsRaw !== $rotations) {
        $note = formatOutput("Rotation normalized to $rotations (input: $rotationsRaw).", type: "info");
    }

    return $note . output_copyable($result, '', ['inputName' => 'rot']);
}

/**
 * Handle OpenSSL encryption/decryption requests
 *
 * Encrypts or decrypts data using OpenSSL ciphers. Supports automatic IV generation
 * if not provided, with warning about security implications.
 *
 * @param array $req Request array containing: 'tool' (encrypt|decrypt), 'openssl' (input data),
 *                   'cipher' (algorithm), 'key', 'iv' (initialization vector)
 * @return string Formatted HTML with result, warnings, and encryption details
 */
function handle_openssl(array $req): string {
    // Validate tool selection
    $allowedTools = ['encrypt', 'decrypt'];
    $tool = req_get($req, 'tool');
    if (!in_array($tool, $allowedTools)) {
        return formatOutput("Invalid tool selected.", type: "danger");
    }

    // Get and validate input data
    $string = req_get($req, 'openssl', '');
    if (strlen($string) > 1000000) {
        return formatOutput("Input must be at most 1,000,000 characters.", type: "danger");
    }

    // Get and validate key
    $key = req_get($req, 'key', '');
    if (strlen($key) > 1000) {
        return formatOutput("Key must be at most 1,000 characters.", type: "danger");
    }

    // Validate cipher and IV
    $cipher = req_get($req, 'cipher', 'aes-256-cbc');
    $iv = req_get($req, 'iv', '');

    // Ensure cipher is not empty or null
    if (empty($cipher) || $cipher === 'null' || $cipher === null) {
        $cipher = 'aes-256-cbc';
    }

    if (!in_array($cipher, openssl_tool_ciphers(), true)) {
        return formatOutput("Cipher `" . htmlspecialchars($cipher ?? 'null') . "` is not supported.", type: "danger");
    }

    $warnings = '';

    // IV: hex. Ciphers without an IV (ECB, SIV) take none; otherwise a random one is made when empty.
    $ivlen = openssl_cipher_iv_length($cipher);
    if ($ivlen === false) {
        return formatOutput("Failed to determine IV length for cipher `" . htmlspecialchars($cipher) . "`.", type: "danger");
    }
    $ivHex = trim((string) $iv);
    if ($ivlen === 0) {
        if ($ivHex !== '') {
            $warnings .= formatOutput("Cipher `" . htmlspecialchars($cipher) . "` uses no IV, so the IV you entered is ignored.", type: "warning");
        }
        $ivHex = '';
    } elseif ($ivHex === '') {
        if ($tool === 'decrypt') {
            return formatOutput("Enter the IV that was used to encrypt the data.", type: "danger");
        }
        $ivHex = bin2hex(random_bytes($ivlen));
        $warnings .= formatOutput("No IV specified, using random IV: $ivHex", type: "warning");
    } elseif (!ctype_xdigit($ivHex)) {
        return formatOutput("Invalid IV format. IV must be a valid hexadecimal string (0-9, a-f, A-F).", type: "danger");
    } elseif (strlen($ivHex) !== $ivlen * 2) {
        return formatOutput("Invalid IV length. For cipher '$cipher', IV must be exactly " . ($ivlen * 2) . " hexadecimal characters (" . $ivlen . " bytes).", type: "danger");
    }
    $ivBinary = $ivHex === '' ? '' : hex2bin($ivHex);

    // Key: used as raw bytes (OpenSSL pads or cuts it to the cipher's key length).
    if ($key === '') {
        if ($tool === 'decrypt') {
            return formatOutput("Enter the key that was used to encrypt the data.", type: "danger");
        }
        $keyLength = openssl_cipher_key_length($cipher) ?: 32;
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        for ($i = 0; $i < $keyLength; $i++) {
            $key .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        $warnings .= formatOutput("No key specified, using random key: <code>" . htmlspecialchars($key) . "</code>. Keep it: you need it to decrypt.", type: "warning");
    }

    $result = match($tool) {
        'encrypt' => openssl_tool_encrypt($string, $cipher, $key, $ivBinary),
        'decrypt' => openssl_tool_decrypt($string, $cipher, $key, $ivBinary),
        default => ''
    };

    if ($result === false) {
        return $warnings . formatOutput($tool === 'decrypt'
            ? "Decryption failed: check the key, IV, cipher and input."
            : "Encryption failed for cipher `" . htmlspecialchars($cipher) . "`.", type: "danger");
    }
    if ($result === '') {
        $result = "[empty]";
    }

    $output = $warnings;
    $output .= output_copyable($result);
    $output .= "<div style='margin-top: 20px; padding: 15px; background-color: rgba(255, 193, 7, 0.1); border-radius: 0.5rem;'>
        <strong>Encryption Details:</strong><br>
        🔑 <strong>Cipher:</strong> <code>" . htmlspecialchars($cipher ?? '') . "</code><br>
        🔓 <strong>Key:</strong> <code>" . htmlspecialchars($key ?? '') . "</code><br>
        📍 <strong>IV (Hex):</strong> <code>" . htmlspecialchars($ivHex ?? '') . "</code>
    </div>";

    return $output;
}

/**
 * Handle datetime unit conversion requests
 *
 * Converts time values from the selected source unit to all other units
 * (seconds, minutes, hours, days, weeks, months, years).
 *
 * @param array $req Request array containing: 'time' (value), 'timefrom_unit' (source unit)
 * @return string Formatted HTML with conversion results or error message
 */
function handle_datetime(array $req): string {
    // Validate time value is numeric
    $timeValidation = req_int_validated($req, 'time', -2147483648, 2147483647);
    if (!$timeValidation['valid']) {
        return formatOutput("Time value must be a valid number.", type: "danger");
    }
    $time = $timeValidation['value'];

    $validUnits = ['s', 'i', 'h', 'd', 'w', 'M', 'y'];
    $fromUnit = req_get($req, 'timefrom_unit');

    if (empty($fromUnit)) {
        return formatOutput("You must select a unit.", type: "danger");
    }

    if (!in_array($fromUnit, $validUnits)) {
        return formatOutput("Invalid source time unit.", type: "danger");
    }

    $units = [
        "s" => ["seconds", 1],
        "i" => ["minutes", 60],
        "h" => ["hours", 3600],
        "d" => ["days", 86400],
        "w" => ["weeks", 604800],
        "M" => ["months", 2628000],
        "y" => ["years", 31536000]
    ];

    $fromSeconds = $time * $units[$fromUnit][1];
    $fromLabel = "$time " . $units[$fromUnit][0];

    $output = '<div class="table-responsive"><table class="table table-dark table-striped table-hover align-middle mb-0" style="border: 1px solid #334155;">';
    $output .= '<caption class="text-start fw-bold" style="caption-side: top; color: var(--bs-body-color);">' . htmlspecialchars($fromLabel) . '</caption>';
    $output .= '<thead><tr><th>Unit</th><th>Value</th></tr></thead><tbody>';

    foreach ($units as $key => [$name, $factor]) {
        if ($key === $fromUnit) {
            continue;
        }
        $converted = round($fromSeconds / $factor, 6);
        $value = $converted . " " . $name;
        $output .= '<tr><td>' . htmlspecialchars($name) . '</td><td style="max-width: 280px;">' . copyableOutput($value, "") . '</td></tr>';
    }

    $output .= '</tbody></table></div>';
    return $output;
}

/**
 * Handle relative time calculator requests (absolute↔relative, diffs).
 *
 * @param array $req Request with mode + mode-specific fields
 * @return string Formatted HTML
 */
function handle_relative_time(array $req): string {
    $mode = trim((string) req_get($req, 'relative_mode', 'to_relative'));
    $validModes = ['to_relative', 'from_relative', 'diff'];
    if (!in_array($mode, $validModes, true)) {
        return formatOutput('Invalid relative-time mode.', type: 'danger');
    }

    $tzResult = relative_time_timezone((string) req_get($req, 'relative_timezone', ''));
    if (!$tzResult['ok']) {
        return formatOutput(htmlspecialchars($tzResult['error'], ENT_QUOTES, 'UTF-8'), type: 'danger');
    }
    /** @var DateTimeZone $tz */
    $tz = $tzResult['tz'];
    $timezone = (string) $tzResult['timezone'];

    $referenceRaw = trim((string) req_get($req, 'relative_reference', ''));
    if ($referenceRaw === '') {
        $reference = new DateTimeImmutable('now', $tz);
    } else {
        $refParsed = relative_time_parse_instant($referenceRaw, $tz);
        if (!$refParsed['ok']) {
            return formatOutput(htmlspecialchars('Reference time: ' . $refParsed['error'], ENT_QUOTES, 'UTF-8'), type: 'danger');
        }
        $reference = $refParsed['datetime'];
    }

    if ($mode === 'to_relative') {
        $instantRaw = trim((string) req_get($req, 'relative_instant', ''));
        $parsed = relative_time_parse_instant($instantRaw, $tz);
        if (!$parsed['ok']) {
            return formatOutput(htmlspecialchars($parsed['error'], ENT_QUOTES, 'UTF-8'), type: 'danger');
        }
        /** @var DateTimeImmutable $target */
        $target = $parsed['datetime'];
        $details = relative_time_diff_details($reference, $target);
        $formats = relative_time_format_instant($target);

        $output = relative_time_result_header($details['human'], $timezone);
        $output .= output_copyable($details['human'], 'Relative');
        $output .= output_copyable($details['precise'], 'Exact difference');
        $output .= relative_time_formats_table($formats);
        $output .= relative_time_meta_line($reference, $target, $details['signed_seconds']);
        return $output;
    }

    if ($mode === 'from_relative') {
        $inputStyle = trim((string) req_get($req, 'relative_input_style', 'expression'));
        if ($inputStyle === 'offset') {
            $amountRaw = trim((string) req_get($req, 'relative_amount', ''));
            if ($amountRaw === '' || !is_numeric($amountRaw)) {
                return formatOutput('Offset amount must be a number.', type: 'danger');
            }
            $amount = (float) $amountRaw;
            $unit = trim((string) req_get($req, 'relative_unit', 'days'));
            $direction = trim((string) req_get($req, 'relative_direction', 'from_now'));
            $applied = relative_time_apply_offset($reference, $amount, $unit, $direction);
            if (!$applied['ok']) {
                return formatOutput(htmlspecialchars($applied['error'], ENT_QUOTES, 'UTF-8'), type: 'danger');
            }
            $target = $applied['datetime'];
            $expressionUsed = (string) ($applied['expression'] ?? '');
        } else {
            $expression = trim((string) req_get($req, 'relative_expression', ''));
            $applied = relative_time_parse_expression($expression, $reference);
            if (!$applied['ok']) {
                return formatOutput(htmlspecialchars($applied['error'], ENT_QUOTES, 'UTF-8'), type: 'danger');
            }
            $target = $applied['datetime'];
            $expressionUsed = $expression;
        }

        $details = relative_time_diff_details($reference, $target);
        $formats = relative_time_format_instant($target);

        $output = relative_time_result_header($formats['local'], $timezone);
        if ($expressionUsed !== '') {
            $output .= output_copyable($expressionUsed, 'Expression evaluated');
        }
        $output .= output_copyable($details['human'], 'Relative to reference');
        $output .= relative_time_formats_table($formats);
        $output .= relative_time_meta_line($reference, $target, $details['signed_seconds']);
        return $output;
    }

    // diff
    $fromRaw = trim((string) req_get($req, 'relative_from', ''));
    $toRaw = trim((string) req_get($req, 'relative_to', ''));
    $fromParsed = relative_time_parse_instant($fromRaw, $tz);
    if (!$fromParsed['ok']) {
        return formatOutput(htmlspecialchars('From: ' . $fromParsed['error'], ENT_QUOTES, 'UTF-8'), type: 'danger');
    }
    $toParsed = relative_time_parse_instant($toRaw, $tz);
    if (!$toParsed['ok']) {
        return formatOutput(htmlspecialchars('To: ' . $toParsed['error'], ENT_QUOTES, 'UTF-8'), type: 'danger');
    }
    /** @var DateTimeImmutable $from */
    $from = $fromParsed['datetime'];
    /** @var DateTimeImmutable $to */
    $to = $toParsed['datetime'];
    $details = relative_time_diff_details($from, $to);

    $directionLabel = $details['signed_seconds'] < 0
        ? 'To is before From'
        : ($details['signed_seconds'] > 0 ? 'To is after From' : 'Same instant');

    $output = relative_time_result_header($details['human'], $timezone);
    $output .= '<div class="mb-3"><span class="badge bg-secondary">' . htmlspecialchars($directionLabel, ENT_QUOTES, 'UTF-8') . '</span></div>';
    $output .= output_copyable($details['human'], 'Short relative');
    $output .= output_copyable($details['precise'], 'Exact difference');
    $output .= output_copyable((string) abs($details['signed_seconds']), 'Absolute seconds');
    $output .= relative_time_parts_table($details['parts']);
    $output .= '<div class="mt-3 small text-muted">From: <code>'
        . htmlspecialchars($from->format('Y-m-d H:i:s T'), ENT_QUOTES, 'UTF-8')
        . '</code> → To: <code>'
        . htmlspecialchars($to->format('Y-m-d H:i:s T'), ENT_QUOTES, 'UTF-8')
        . '</code></div>';
    return $output;
}

function relative_time_result_header(string $headline, string $timezone): string {
    return '<div class="border border-primary border-opacity-25 rounded-3 px-4 py-4 mb-4 text-center bg-primary bg-opacity-10">'
        . '<p class="mb-2 fs-3 fw-semibold lh-sm">' . htmlspecialchars($headline, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>'
        . '<span class="badge bg-primary text-white">' . icon('earth') . ' '
        . htmlspecialchars($timezone, ENT_QUOTES, 'UTF-8') . '</span>'
        . '</div>';
}

function relative_time_formats_table(array $formats): string {
    $labels = [
        'local' => 'Local (with TZ)',
        'iso8601' => 'ISO 8601',
        'rfc2822' => 'RFC 2822',
        'unix' => 'Unix (seconds)',
        'unix_ms' => 'Unix (milliseconds)',
    ];
    $rows = [];
    foreach ($labels as $key => $label) {
        if (isset($formats[$key])) {
            $rows[$label] = $formats[$key];
        }
    }
    return copyable_table_html('Absolute formats', $rows);
}

function relative_time_parts_table(array $parts): string {
    return copyable_table_html('Breakdown', array_map('strval', $parts));
}

function relative_time_meta_line(DateTimeImmutable $reference, DateTimeImmutable $target, int $signedSeconds): string {
    return '<div class="mt-3 small text-muted">Reference: <code>'
        . htmlspecialchars($reference->format('Y-m-d H:i:s T'), ENT_QUOTES, 'UTF-8')
        . '</code> · Target: <code>'
        . htmlspecialchars($target->format('Y-m-d H:i:s T'), ENT_QUOTES, 'UTF-8')
        . '</code> · Δt = <code>'
        . htmlspecialchars((string) $signedSeconds, ENT_QUOTES, 'UTF-8')
        . 's</code></div>';
}

/**
 * Normalize CRLF/CR line endings to LF.
 */
function stringtools_normalize_line_endings_to_lf(string $string): string {
    return preg_replace('/\r\n?/', "\n", $string) ?? $string;
}

/**
 * Convert any line endings to CRLF.
 */
function stringtools_convert_line_endings_to_crlf(string $string): string {
    return str_replace("\n", "\r\n", stringtools_normalize_line_endings_to_lf($string));
}

/**
 * Remove all occurrences of the given characters from a string.
 */
function stringtools_remove_custom_characters(string $string, string $characters): string {
    if ($characters === '') {
        return $string;
    }
    $quoted = preg_quote($characters, '/');

    return preg_replace('/[' . $quoted . ']/u', '', $string) ?? $string;
}

/**
 * Split text into words for programming-case conversions.
 *
 * Splits on anything that is not a letter or digit (spaces, `-`, `_`, `.`, punctuation)
 * and on camelCase boundaries (`myVarName` → my, Var, Name; `XMLHttp` → XML, Http).
 * Works on UTF-8 text.
 *
 * @return array<int, string>
 */
function stringtools_split_words(string $string): array {
    $words = [];
    foreach (preg_split('/[^\p{L}\p{M}\p{N}]+/u', $string, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $chunk) {
        $parts = preg_split('/(?<=[\p{Ll}\p{N}])(?=\p{Lu})|(?<=\p{Lu})(?=\p{Lu}\p{Ll})/u', $chunk, -1, PREG_SPLIT_NO_EMPTY);
        array_push($words, ...($parts ?: [$chunk]));
    }
    return $words;
}

/**
 * Upper-case the first character of a UTF-8 word and lower-case the rest.
 */
function stringtools_capitalize_word(string $word): string {
    return mb_strtoupper(mb_substr($word, 0, 1, 'UTF-8'), 'UTF-8') . mb_strtolower(mb_substr($word, 1, null, 'UTF-8'), 'UTF-8');
}

/**
 * Convert text to a programming case, one line at a time so lists of names keep their lines.
 *
 * @param string $style camel, pascal, snake, constant, kebab or dot
 */
function stringtools_convert_case(string $string, string $style): string {
    $lines = preg_split('/(\r\n|\r|\n)/', $string, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$string];
    foreach ($lines as $i => $line) {
        if ($i % 2 === 1) {
            continue; // line ending
        }
        if ($style === 'kebab') {
            $line = utf8_to_ascii($line); // URL-friendly: transliterate (blåbær → blabaer)
        }
        $words = stringtools_split_words($line);
        if ($style === 'kebab') {
            $words = array_values(array_filter(array_map(fn($w) => preg_replace('/[^A-Za-z0-9]/', '', $w), $words), 'strlen'));
        }
        $lower = array_map(fn($w) => mb_strtolower($w, 'UTF-8'), $words);
        $lines[$i] = match ($style) {
            'camel' => $words ? $lower[0] . implode('', array_map('stringtools_capitalize_word', array_slice($words, 1))) : '',
            'pascal' => implode('', array_map('stringtools_capitalize_word', $words)),
            'snake' => implode('_', $lower),
            'constant' => mb_strtoupper(implode('_', $lower), 'UTF-8'),
            'kebab' => implode('-', $lower),
            'dot' => implode('.', $lower),
        };
    }
    return implode('', $lines);
}

/**
 * Handle string transformation requests
 *
 * Applies various text transformations such as case conversion, whitespace handling,
 * URL encoding, etc. Supports 30+ different string manipulation tools.
 *
 * @param array $req Request array containing: 'string' (input text), 'tool' (transformation type),
 *                   'outputToTextbox' (optional, for direct output)
 * @return string Formatted HTML with transformed string or plain text
 */
function handle_stringtools(array $req): string {
    // Get and validate input string
    $string = req_get($req, 'string', '');
    
    if (strlen($string) > 1000000) {
        http_response_code(422);
        return formatOutput("Input must be at most 1,000,000 characters.", type: "danger");
    }
    if (!mb_check_encoding($string, 'UTF-8')) {
        http_response_code(422);
        return formatOutput("Input must be valid UTF-8 text.", type: "danger");
    }

    // Validate tool selection
    $allowedTools = [
        'trim', 'removewhitespace', 'reverse', 'repeat', 'shuffle', 'uppercase', 'lowercase',
        'titlecase', 'camelcase', 'pascalcase', 'snakecase', 'constantcase', 'dotcase',
        'slugify', 'kebabcase', 'randomcase', 'invertedcase',
        'l33t5p34k', 'crlf2lf', 'lf2crlf', 'formatlineendings', 'removehtmltags',
        'removepunctuation', 'removenewlines', 'removetabs', 'removespaces', 'removeslashes',
        'removebackslashes', 'removenonascii', 'removenonprintable', 'removewhitespaceext',
        'removenumbers', 'removeletters', 'removesymbols', 'removeextendedsymbols',
        'removecustomcharacters'
    ];
    $tool = req_get($req, 'tool', '');

    if (empty($tool) || !in_array($tool, $allowedTools)) {
        http_response_code(422);
        return formatOutput("Invalid tool selected.", type: "danger");
    }

    if ($tool === 'removecustomcharacters') {
        $customCharacters = (string) req_get($req, 'custom_characters', '');
        if ($customCharacters === '') {
            http_response_code(422);
            return formatOutput('Enter characters to remove in the "Custom characters" field.', type: 'danger');
        }
    }

    // Apply string transformations
    $string = match($tool) {
        'trim' => trim($string),
        'removewhitespace' => preg_replace('/\s+/', '', $string),
        'reverse' => utf8_reverse($string),
        'repeat' => str_repeat($string, 2),
        'shuffle' => utf8_shuffle($string),
        'uppercase' => mb_strtoupper($string, 'UTF-8'),
        'lowercase' => mb_strtolower($string, 'UTF-8'),
        'titlecase' => mb_convert_case($string, MB_CASE_TITLE, 'UTF-8'),
        'camelcase' => stringtools_convert_case($string, 'camel'),
        'pascalcase' => stringtools_convert_case($string, 'pascal'),
        'snakecase' => stringtools_convert_case($string, 'snake'),
        'constantcase' => stringtools_convert_case($string, 'constant'),
        'dotcase' => stringtools_convert_case($string, 'dot'),
        'slugify' => strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', str_replace([" ", "-"], "_", utf8_to_ascii($string)))),
        'kebabcase' => stringtools_convert_case($string, 'kebab'),
        'randomcase' => implode('', array_map(fn($c) => (mt_rand(0, 100) >= 50) ? mb_strtoupper($c, 'UTF-8') : mb_strtolower($c, 'UTF-8'), utf8_chars($string))),
        'invertedcase' => utf8_invert_case($string),
        'l33t5p34k' => str_replace(['a','e','o','t','l','s','b','A','E','O','T','L','S','B'], ['4','3','0','7','1','5','6','4','3','0','7','1','5','6'], $string),
        'crlf2lf' => stringtools_normalize_line_endings_to_lf($string),
        'lf2crlf' => stringtools_convert_line_endings_to_crlf($string),
        'formatlineendings' => stringtools_normalize_line_endings_to_lf($string),
        'removecustomcharacters' => stringtools_remove_custom_characters($string, (string) req_get($req, 'custom_characters', '')),
        'removehtmltags' => strip_tags($string),
        'removepunctuation' => preg_replace('/[^\p{L}\p{M}\p{N}_\s]/u', '', $string),
        'removenewlines' => str_replace(["\r\n", "\r", "\n"], '', $string),
        'removetabs' => str_replace("\t", '', $string),
        'removespaces' => str_replace(" ", '', $string),
        'removeslashes' => str_replace(["/", "\\"], '', $string),
        'removebackslashes' => str_replace("\\", "", $string),
        'removenonascii' => preg_replace('/[^\x00-\x7F]/', '', $string),
        'removenonprintable' => preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $string),
        'removewhitespaceext' => preg_replace('/\s+/', '', $string),
        'removenumbers' => preg_replace('/\d/', '', $string),
        'removeletters' => preg_replace('/[\p{L}\p{M}]/u', '', $string),
        'removesymbols' => preg_replace('/[^\p{L}\p{M}\p{N}\s]/u', '', $string),
        'removeextendedsymbols' => preg_replace('/[^\p{L}\p{M}\p{N}\s\-_.]/u', '', $string),
        default => $string
    };

    // Plain text: the module renders this into a read-only textarea
    return $string;
}

function handle_urlencode(array $req): string {
    $input = (string) req_get($req, 'urlencode', '');
    if ($input === '') {
        return formatOutput('Input text is required.', type: 'danger');
    }
    if (strlen($input) > 1_000_000) {
        return formatOutput('Input must be at most 1,000,000 characters.', type: 'danger');
    }
    $encoded = rawurlencode($input);
    $decodedTry = rawurldecode($input);
    $blocks = '<div class="mb-3"><strong>Original</strong><pre class="mb-0 p-2 rounded" style="background:rgba(0,0,0,0.2);white-space:pre-wrap;word-break:break-word;">'
        . htmlspecialchars($input, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre></div>';
    $blocks .= '<div class="mb-3"><strong>URL-encoded (RFC 3986)</strong><pre class="mb-0 p-2 rounded" style="background:rgba(0,0,0,0.2);white-space:pre-wrap;word-break:break-all;">'
        . htmlspecialchars($encoded, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre></div>';
    $blocks .= '<div class="mb-0"><strong>Decoded from input</strong><p class="text-muted small">If the input was encoded, this shows the decoded form; otherwise it may match the original.</p><pre class="mb-0 p-2 rounded" style="background:rgba(0,0,0,0.2);white-space:pre-wrap;word-break:break-word;">'
        . htmlspecialchars($decodedTry, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre></div>';
    return formatOutput($blocks);
}

function handle_htmlentities(array $req): string {
    $input = (string) req_get($req, 'htmlentities', '');
    if ($input === '') {
        return formatOutput('Input text is required.', type: 'danger');
    }
    if (strlen($input) > 1_000_000) {
        return formatOutput('Input must be at most 1,000,000 characters.', type: 'danger');
    }
    $mode = strtolower((string) req_get($req, 'htmlentities_mode', 'auto'));
    if (!in_array($mode, ['auto', 'encode', 'decode', 'both'], true)) {
        $mode = 'auto';
    }
    if ($mode === 'auto') {
        $mode = preg_match('/&(?:#(?:x[0-9a-fA-F]+|\d+)|[a-zA-Z][a-zA-Z0-9]*);/', $input) ? 'decode' : 'encode';
    }
    $encoded = htmlspecialchars($input, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $decoded = html_entity_decode($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $html = '';
    if ($mode === 'encode' || $mode === 'both') {
        $html .= '<div class="mb-3"><strong>HTML-encoded</strong><pre class="mb-0 p-2 rounded" style="background:rgba(0,0,0,0.2);white-space:pre-wrap;word-break:break-word;">'
            . htmlspecialchars($encoded, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre></div>';
    }
    if ($mode === 'decode' || $mode === 'both') {
        $html .= '<div class="mb-0"><strong>Decoded</strong><pre class="mb-0 p-2 rounded" style="background:rgba(0,0,0,0.2);white-space:pre-wrap;word-break:break-word;">'
            . htmlspecialchars($decoded, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre></div>';
    }
    return formatOutput($html);
}

function handle_levenshtein(array $req): string {
    $s1 = (string) req_get($req, 'levenshtein1', '');
    $s2 = (string) req_get($req, 'levenshtein2', '');
    $ins = max(0, req_int($req, 'insertion_cost', 1));
    $rep = max(0, req_int($req, 'replacement_cost', 1));
    $del = max(0, req_int($req, 'deletion_cost', 1));
    if (!mb_check_encoding($s1, 'UTF-8') || !mb_check_encoding($s2, 'UTF-8')) {
        return formatOutput('Input must be valid UTF-8 text.', type: 'danger');
    }
    $max = LEVENSHTEIN_MAX_CHARS;
    if (mb_strlen($s1, 'UTF-8') > $max || mb_strlen($s2, 'UTF-8') > $max) {
        return formatOutput(
            'Each string must be at most ' . number_format($max) . ' characters for Levenshtein distance. Shorten the input or compare smaller chunks.',
            type: 'warning'
        );
    }
    $dist = utf8_levenshtein($s1, $s2, $ins, $rep, $del);
    $body = '<p class="lead mb-2"><strong>Distance:</strong> ' . (int) $dist . '</p>';
    $body .= '<p class="text-muted small mb-0">Costs used — insertion: ' . $ins . ', replacement: ' . $rep . ', deletion: ' . $del . '</p>';
    return formatOutput($body);
}

/**
 * Green-to-red log scales for the Token Calculator's headline numbers, [low, high].
 * Roughly in step: ~4 characters and ~0.75 words per token, ~100 tokens per paragraph.
 */
const TOKEN_CALC_SCALES = [
    'tokens' => [100, 100_000],
    'characters' => [400, 400_000],
    'words' => [75, 75_000],
    'paragraphs' => [1, 1_000],
];

/** Inline style that colours a headline number by its size (TOKEN_CALC_SCALES). */
function token_calc_number_style(int $value, string $kind): string {
    [$low, $high] = TOKEN_CALC_SCALES[$kind];
    return ' style="--num-color: ' . size_scale_color($value, $low, $high) . '"';
}

/**
 * Token calculator: token counts (llm_token_count), cost estimates and context-window usage per LLM.
 * Model list and prices: includes/data/llm_models.php
 */
function handle_token_calc(array $req): string {
    // Browsers submit textarea line breaks as CRLF; count the LF text a prompt would use.
    $text = str_replace("\r\n", "\n", (string) req_get($req, 'token_text', ''));
    $outTokens = max(0, req_int($req, 'token_output', 0));
    $calls = max(1, req_int($req, 'token_calls', 1));
    if ($text === '') {
        return formatOutput('Enter some text to count.', type: 'warning');
    }
    if (!mb_check_encoding($text, 'UTF-8')) {
        return formatOutput('Input must be valid UTF-8 text.', type: 'danger');
    }
    if (strlen($text) > TOKEN_CALC_MAX_BYTES) {
        return formatOutput('Input must be at most ' . number_format(TOKEN_CALC_MAX_BYTES) . ' bytes.', type: 'warning');
    }

    $data = require __DIR__ . '/data/llm_models.php';
    $h = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    $money = fn(float $v) => '$' . num_html($v, $v > 0 && $v < 0.01 ? 6 : 4);

    $counts = [];
    $fallback = []; // encodings whose tokenizer could not be used
    foreach (array_unique(['o200k_base', 'cl100k_base', ...array_column($data['models'], 'encoding')]) as $enc) {
        $counts[$enc] = llm_token_count($text, $enc);
        if ($counts[$enc] === null) {
            $counts[$enc] = llm_token_estimate($text);
            $fallback[$enc] = true;
        }
    }

    $words = (int) preg_match_all('/\S+/u', $text);
    $chars = mb_strlen($text, 'UTF-8');
    $lines = substr_count(str_replace(["\r\n", "\r"], "\n", $text), "\n") + 1;
    $headline = $counts['o200k_base'];
    $claudeFactor = 1.0;
    foreach ($data['models'] as $m) {
        if ($m['provider'] === 'Anthropic') {
            $claudeFactor = $m['factor'];
            break;
        }
    }

    // Stat tile: formatted value, raw value copied by the button.
    $tile = function (string $label, int $value) use ($h): string {
        $id = 'tc_' . uniqid();
        return '<div class="token-calc-tile"><div class="token-calc-tile-label">' . $h($label) . '</div>'
            . '<div class="token-calc-tile-value">' . num_html($value)
            . '<span class="d-none" id="' . $id . '">' . $value . '</span>'
            . '<button type="button" class="token-calc-copy" title="Copy" aria-label="Copy ' . $h($label) . '" onclick="copyToClipboard(\'' . $id . '\', this)"><i class="icon-copy"></i></button>'
            . '</div></div>';
    };

    $heroId = 'tc_' . uniqid();
    $body = '<div class="token-calc-result">'
        . '<div class="token-calc-hero">'
        . '<div class="token-calc-hero-value"><span class="token-calc-hero-number"' . token_calc_number_style($headline, 'tokens') . '>' . (isset($fallback['o200k_base']) ? '≈ ' : '') . num_html($headline) . '</span>'
        . '<span class="d-none" id="' . $heroId . '">' . $headline . '</span>'
        . '<button type="button" class="token-calc-copy" title="Copy" aria-label="Copy token count" onclick="copyToClipboard(\'' . $heroId . '\', this)"><i class="icon-copy"></i></button></div>'
        . '<div class="token-calc-hero-label">tokens <span class="text-muted">(o200k_base)</span></div>'
        . '<div class="token-calc-hero-sub text-muted">≈ ' . num_html((int) round($headline * $claudeFactor)) . ' Claude (est.) · '
        . num_html($chars) . ' chars · ' . num_html($words) . ' words</div>'
        . '</div>';

    $body .= '<details class="token-calc-details" open><summary>Details: counts, cost and context per model</summary>';
    $body .= '<div class="token-calc-tiles">'
        . $tile('Characters', $chars) . $tile('Bytes', strlen($text)) . $tile('Words', $words)
        . $tile('Lines', $lines) . $tile('Tokens o200k', $counts['o200k_base']) . $tile('Tokens cl100k', $counts['cl100k_base'])
        . '</div>';

    // Group models by provider, keeping data order.
    $groups = [];
    foreach ($data['models'] as $m) {
        $groups[$m['provider']][] = $m;
    }

    $filter = '<div class="token-calc-filter" role="group" aria-label="Filter models">'
        . '<button type="button" class="btn btn-sm btn-outline-secondary" data-tc-provider="">All</button>';
    $menu = '';
    foreach ($groups as $provider => $models) {
        $brand = brand_icon($data['brands'][$provider] ?? null);
        $filter .= '<button type="button" class="btn btn-sm btn-outline-secondary" data-tc-provider="' . $h($provider) . '">' . $brand . $h($provider) . '</button>';
        $menu .= '<li><h6 class="dropdown-header">' . $brand . $h($provider) . '</h6></li>';
        foreach ($models as $m) {
            $menu .= '<li><label class="dropdown-item token-calc-model-check"><input type="checkbox" class="form-check-input me-2" value="' . $h($m['id']) . '" checked> ' . $h($m['label']) . '</label></li>';
        }
    }
    $filter .= '<div class="dropdown">'
        . '<button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">Models</button>'
        . '<ul class="dropdown-menu token-calc-model-menu">'
        . '<li class="d-flex gap-2 px-3 pb-2"><button type="button" class="btn btn-sm btn-outline-secondary flex-fill" data-tc-select="all">Select all</button>'
        . '<button type="button" class="btn btn-sm btn-outline-secondary flex-fill" data-tc-select="none">Select none</button></li>'
        . $menu . '</ul></div></div>';

    $rows = '';
    foreach ($groups as $provider => $models) {
        $rows .= '<tr class="table-group-header" data-provider="' . $h($provider) . '" data-brand="' . $h($data['brands'][$provider] ?? '') . '"><th colspan="6">' . brand_icon($data['brands'][$provider] ?? null) . $h($provider) . '</th></tr>';
        foreach ($models as $m) {
            $tokens = (int) round($counts[$m['encoding']] * $m['factor']);
            $exact = $m['exact'] && !isset($fallback[$m['encoding']]);
            $inCost = $tokens * $calls * $m['in'] / 1_000_000;
            $outCost = $outTokens * $calls * $m['out'] / 1_000_000;
            $total = $inCost + $outCost;
            $pct = ($tokens + $outTokens) / $m['context'] * 100;
            $bar = $pct > 100 ? 'bg-danger' : ($pct > 80 ? 'bg-warning' : 'bg-success');
            $rows .= '<tr class="token-calc-row" data-model="' . $h($m['id']) . '" data-provider="' . $h($provider) . '" data-total="' . $h(sprintf('%.10F', $total)) . '">'
                . '<td title="' . $h($m['id']) . '"><strong>' . $h($m['label']) . '</strong> <span class="token-calc-cheapest badge text-bg-success d-none">cheapest</span>'
                . '<div class="text-muted token-calc-price">$' . num_html($m['in'], 2) . ' / $' . num_html($m['out'], 2) . ' per MTok</div></td>'
                . '<td class="text-end">' . ($exact ? '' : '≈ ') . num_html($tokens) . '</td>'
                . '<td class="text-end">' . $money($inCost) . '</td>'
                . '<td class="text-end">' . $money($outCost) . '</td>'
                . '<td class="text-end"><strong>' . $money($total) . '</strong></td>'
                . '<td class="token-calc-context" title="' . $h(number_format($pct, $pct < 1 ? 3 : 1)) . '% of ' . $h(number_format($m['context'])) . ' tokens">'
                . '<div class="progress" role="progressbar" aria-label="Context used" aria-valuenow="' . (int) min(100, $pct) . '" aria-valuemin="0" aria-valuemax="100">'
                . '<div class="progress-bar ' . $bar . '" style="width:' . number_format(min(100, $pct), 2, '.', '') . '%"></div></div>'
                . '<small class="text-muted">' . num_html($pct, $pct < 1 ? 3 : 1) . '%</small></td>'
                . '</tr>';
        }
    }
    $rows .= '<tr class="token-calc-empty d-none"><td colspan="6" class="text-center text-muted">No models selected.</td></tr>';

    $body .= '<div class="token-calc-table-head"><strong>Cost per model' . ($calls > 1 ? ' (× ' . num_html($calls) . ' calls)' : '') . '</strong>' . $filter . '</div>';
    $body .= '<div class="table-responsive"><table class="table table-dark table-hover align-middle mb-0 small token-calc-table">'
        . '<thead><tr><th>Model</th><th class="text-end">Input tok</th><th class="text-end">Input</th><th class="text-end">Output (' . num_html($outTokens) . ' tok)</th><th class="text-end">Total</th><th>Context</th></tr></thead>'
        . '<tbody>' . $rows . '</tbody></table></div>';
    $notes = LLM_TOKEN_SCOPE_NOTE . ' ≈ = estimate. Claude has no public offline tokenizer, and the GPT-6 encoding is not published, so those counts are derived from o200k_base. '
        . 'Prices are standard-tier list prices as of ' . $data['as_of'] . ' and exclude caching, batch and long-context rates.';
    if ($fallback !== []) {
        $notes = 'Could not run the tokenizer for ' . implode(', ', array_keys($fallback)) . ' (missing, or the text has a very long stretch without breaks): those counts are rough estimates (~4 chars/token). ' . $notes;
    }
    $body .= '<p class="text-muted small mt-2 mb-0">' . $h($notes) . '</p>';
    return $body . '</details></div>';
}

/**
 * Lorem ipsum of exactly $target tokens in an encoding: whole sentences while they
 * fit, then a last sentence filled word by word. Tokens only merge where a "." meets the
 * next piece (".\n\n" is one token), so each piece is measured after a ".".
 * Without a tokenizer it falls back to ~4 characters per token.
 *
 * @return array{text: string, tokens: int, exact: bool}
 */
function lorem_for_tokens(int $target, string $encoding, bool $classic): array {
    $lead = $classic ? ['lorem', 'ipsum', 'dolor', 'sit', 'amet'] : [];
    $count = fn(string $s): ?int => llm_token_count($s, $encoding);

    if ($count('.') === null) {
        $maxChars = $target * 4;
        $text = '';
        while (mb_strlen($text, 'UTF-8') < $maxChars) {
            $text .= ($text === '' ? '' : ' ') . lorem_sentence(lead: $text === '' ? $lead : []);
        }
        $text = rtrim(mb_substr($text, 0, $maxChars, 'UTF-8'));
        return ['text' => $text, 'tokens' => llm_token_estimate($text), 'exact' => false];
    }

    // Cost of a piece that follows a "." (every sentence ends with one).
    $after = fn(string $piece): int => $count('.' . $piece) - 1;
    $pieces = [];
    $costs = [];
    $total = 0;
    $inPara = 0;
    $paraLen = rng_int(4, 7);
    while (true) {
        $first = $pieces === [];
        $newPara = !$first && $inPara >= $paraLen;
        $piece = ($first ? '' : ($newPara ? "\n\n" : ' ')) . lorem_sentence(lead: $first ? $lead : []);
        $cost = $first ? $count($piece) : $after($piece);
        if ($total + $cost > $target) {
            break;
        }
        $pieces[] = $piece;
        $costs[] = $cost;
        $total += $cost;
        if ($newPara) {
            $inPara = 1;
            $paraLen = rng_int(4, 7);
        } else {
            $inPara++;
        }
    }

    // A last sentence needs at least a word and its ".": give back one sentence when 1 token is left.
    $left = $target - $total;
    if ($left === 1 && $pieces !== []) {
        array_pop($pieces);
        $left += array_pop($costs);
    }
    if ($left > 0) {
        $withPrefix = $pieces !== [];
        $firstCost = fn(string $w): int => $withPrefix ? $after(' ' . $w) : $count($w);
        $budget = $left === 1 ? 1 : $left - 1;
        $queue = $pieces === [] ? $lead : [];
        $out = [];
        while ($budget > 0) {
            $isFirst = $out === [];
            $cost = fn(string $w): int => $isFirst ? $firstCost(ucfirst($w)) : $count(' ' . $w);
            $next = array_shift($queue);
            if ($next === null || $cost($next) > $budget) {
                $queue = [];
                $fit = array_filter(lorem_words(), fn($w) => $cost($w) <= $budget);
                if ($fit === []) {
                    break;
                }
                $next = rng_pick($fit);
            }
            $budget -= $cost($next);
            $out[] = $isFirst ? ucfirst($next) : $next;
        }
        if ($out !== []) {
            $pieces[] = ($withPrefix ? ' ' : '') . implode(' ', $out) . ($left === 1 ? '' : '.');
        }
    }

    $text = implode('', $pieces);
    $tokens = $text === '' ? 0 : (int) $count($text);
    return ['text' => $text, 'tokens' => $tokens, 'exact' => $tokens === $target];
}

/**
 * Token calculator, Generate mode: lorem ipsum of a given token count for one model.
 * Estimated models (Claude, GPT-6) target round(N / factor) in their base encoding,
 * so the Count mode shows the same ≈ N for that model.
 */
function handle_token_generate(array $req): string {
    $targetRes = req_int_validated($req, 'token_gen_target', 1, TOKEN_GEN_MAX_TOKENS);
    if (!$targetRes['valid']) {
        return formatOutput('Token count: ' . $targetRes['error'], type: 'danger');
    }
    $target = $targetRes['value'];
    $data = require __DIR__ . '/data/llm_models.php';
    $modelId = (string) req_get($req, 'token_gen_model', '');
    $model = $data['models'][0];
    foreach ($data['models'] as $m) {
        if ($m['id'] === $modelId) {
            $model = $m;
            break;
        }
    }
    $h = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

    rng_seed(null);
    $baseTarget = max(1, (int) round($target / $model['factor']));
    $res = lorem_for_tokens($baseTarget, $model['encoding'], req_bool($req, 'token_gen_classic'));
    $modelTokens = (int) round($res['tokens'] * $model['factor']);
    $fallback = llm_token_count('.', $model['encoding']) === null;
    $estimated = $fallback || !$model['exact'] || !$res['exact'];

    // The token count is what was asked for, so the headline is the size of the text.
    $sub = ($estimated ? '≈ ' : '') . num_html($modelTokens) . ' tokens for ' . $h($model['label']);
    if ($fallback) {
        $sub .= ' · tokenizer unavailable, sized at ~4 characters per token';
    } elseif ($model['exact']) {
        $sub .= ($res['exact'] ? ' · exact (' : ' · closest match (') . $h($model['encoding']) . '), text only';
    } else {
        $sub .= ' · estimate: ' . num_html($res['tokens']) . ' in ' . $h($model['encoding']) . ' × ' . $h($model['factor']) . ', as Count shows it';
    }
    $stat = fn(int $value, string $kind, string $label): string => '<div class="token-gen-stat"><span class="token-calc-hero-number"' . token_calc_number_style($value, $kind) . '>' . num_html($value) . '</span>'
        . '<div class="token-calc-hero-label">' . $label . '</div></div>';
    $paragraphs = count(preg_split('/\n\s*\n/', trim($res['text'])) ?: []);

    $bodyHtml = null;
    $note = '';
    if (!$fallback && $res['tokens'] > TOKEN_GEN_MAX_HIGHLIGHT) {
        $note = 'Tokens are highlighted up to ' . num_html(TOKEN_GEN_MAX_HIGHLIGHT) . ' tokens; longer text is shown plain.';
    } elseif (!$fallback && ($tokens = llm_token_strings($res['text'], $model['encoding'])) !== null) {
        $bodyHtml = '';
        foreach ($tokens as $i => $token) {
            $bodyHtml .= '<i class="t' . $i % 4 . '">' . $h($token) . '</i>';
        }
        $note = $model['exact']
            ? 'Each highlight is one token.'
            : 'Each highlight is one ' . $h($model['encoding']) . ' token (' . num_html(count($tokens)) . ' in all). The tokenizer for ' . $h($model['label']) . ' is not published, so its own tokens will differ.';
    }

    return '<div class="token-calc-result">'
        . '<div class="token-calc-hero">'
        . '<div class="token-gen-stats">'
        . $stat(mb_strlen($res['text'], 'UTF-8'), 'characters', 'characters')
        . $stat((int) preg_match_all('/\S+/u', $res['text']), 'words', 'words')
        . $stat($paragraphs, 'paragraphs', $paragraphs === 1 ? 'paragraph' : 'paragraphs')
        . '</div>'
        . '<div class="token-calc-hero-sub text-muted">' . $sub . '</div>'
        . ($note === '' ? '' : '<div class="token-calc-hero-sub text-muted">' . $note . '</div>')
        . '</div>'
        . '<div class="token-gen-output">' . copyableOutput($res['text'], '', null,
            '<button type="button" class="btn btn-sm btn-outline-secondary token-gen-count" title="Count this text in the Count tab">' . icon('calculator') . ' Count it</button>', $bodyHtml) . '</div>'
        . '</div>';
}

/**
 * @return string Unified-style diff text (plain)
 */
function diff_unified_fallback(string $old, string $new): string {
    $a = explode("\n", str_replace(["\r\n", "\r"], "\n", $old));
    $b = explode("\n", str_replace(["\r\n", "\r"], "\n", $new));
    $lines = ['--- old', '+++ new'];
    $n = max(count($a), count($b));
    for ($i = 0; $i < $n; $i++) {
        $oa = $a[$i] ?? '';
        $ob = $b[$i] ?? '';
        if ($oa !== $ob) {
            $lines[] = '@@ line ' . ($i + 1) . ' @@';
            $lines[] = '-' . $oa;
            $lines[] = '+' . $ob;
        }
    }
    if (count($lines) === 2) {
        return 'No differences.';
    }
    return implode("\n", $lines);
}

/**
 * Escape unified diff text and wrap each line for red/green (and muted headers) in HTML.
 */
function diff_output_to_colored_html(string $out): string {
    $out = str_replace(["\r\n", "\r"], "\n", $out);
    if ($out === 'No differences.' || $out === '') {
        return htmlspecialchars($out, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    $lines = explode("\n", $out);
    $chunks = [];
    foreach ($lines as $line) {
        $class = 'diff-line-context';
        if (str_starts_with($line, '---')) {
            $class = 'diff-line-meta';
        } elseif (str_starts_with($line, '+++')) {
            $class = 'diff-line-meta';
        } elseif (str_starts_with($line, '@@')) {
            $class = 'diff-line-hunk';
        } elseif (str_starts_with($line, '-')) {
            $class = 'diff-line-del';
        } elseif (str_starts_with($line, '+')) {
            $class = 'diff-line-add';
        } elseif (str_starts_with($line, '\\')) {
            $class = 'diff-line-meta';
        }
        $chunks[] = '<span class="' . $class . '">' . htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>';
    }
    return implode("\n", $chunks);
}

function handle_diff(array $req): string {
    $old = (string) req_get($req, 'diff1', '');
    $new = (string) req_get($req, 'diff2', '');
    if (strlen($old) > 500_000 || strlen($new) > 500_000) {
        return formatOutput('Each side must be at most 500,000 characters.', type: 'danger');
    }
    $out = '';
    $t1 = @tempnam(sys_get_temp_dir(), 'rndd1_');
    $t2 = @tempnam(sys_get_temp_dir(), 'rndd2_');
    if ($t1 !== false && $t2 !== false) {
        if (file_put_contents($t1, $old) !== false && file_put_contents($t2, $new) !== false) {
            $cmd = 'diff -u ' . escapeshellarg($t1) . ' ' . escapeshellarg($t2) . ' 2>/dev/null';
            $shellOut = shell_exec($cmd);
            if (is_string($shellOut) && $shellOut !== '') {
                $out = $shellOut;
            } elseif ($old === $new) {
                $out = 'No differences.';
            }
        }
        @unlink($t1);
        @unlink($t2);
    }
    if ($out === '') {
        $out = diff_unified_fallback($old, $new);
    }
    return formatOutput('<pre class="diff-colored-output mb-0 text-start" style="white-space:pre-wrap;word-break:break-word;">'
        . diff_output_to_colored_html($out) . '</pre>');
}

function serialization_strip_comment_lines(string $input): string {
    $lines = preg_split('/\R/', $input);
    if ($lines === false) {
        return $input;
    }
    $kept = [];
    foreach ($lines as $line) {
        $t = ltrim($line);
        if ($t === '' || str_starts_with($t, '#') || str_starts_with($t, '//')) {
            continue;
        }
        $kept[] = $line;
    }
    return implode("\n", $kept);
}

/**
 * @return array{0: mixed, 1: string} Parsed data and detected source label
 */
function serialization_parse_input(string $input): array {
    $input = str_replace("\r\n", "\n", $input);
    $input = preg_replace('/^\xEF\xBB\xBF/', '', $input) ?? $input;
    $trimmed = trim($input);
    if ($trimmed === '') {
        throw new InvalidArgumentException('Input is empty.');
    }
    try {
        $data = json_decode($trimmed, true, 512, JSON_THROW_ON_ERROR);
        if (is_object($data)) {
            $data = (array) $data;
        }
        if (!is_array($data)) {
            $data = ['value' => $data];
        }
        return [$data, 'JSON'];
    } catch (\JsonException) {
        // try YAML / XML
    }
    $lastYaml = null;
    try {
        $data = Yaml::parse($trimmed);
        if ($data === null || $data === '') {
            throw new InvalidArgumentException('YAML parsed to empty value.');
        }
        if (!is_array($data)) {
            $data = ['value' => $data];
        }
        return [$data, 'YAML'];
    } catch (ParseException $e) {
        $lastYaml = $e->getMessage();
    } catch (InvalidArgumentException $e) {
        $lastYaml = $e->getMessage();
    }
    libxml_use_internal_errors(true);
    $xml = simplexml_load_string($trimmed, 'SimpleXMLElement', LIBXML_NONET);
    if ($xml === false) {
        $hint = $lastYaml !== null ? ' Could not parse as YAML: ' . $lastYaml : '';
        throw new InvalidArgumentException('Could not parse as JSON, YAML, or XML.' . $hint);
    }
    $asJson = json_encode($xml);
    if ($asJson === false) {
        throw new InvalidArgumentException('Could not convert XML to data.');
    }
    $data = json_decode($asJson, true);
    return [is_array($data) ? $data : ['value' => $data], 'XML'];
}

function rand_dom_append_data(DOMDocument $dom, DOMElement $parent, mixed $data, string $listItemTag = 'item'): void {
    if (!is_array($data)) {
        $parent->appendChild($dom->createTextNode((string) $data));
        return;
    }
    foreach ($data as $key => $value) {
        $name = is_int($key)
            ? $listItemTag
            : (preg_replace('/[^a-zA-Z0-9_-]/', '_', (string) $key) ?: 'key');
        $el = $dom->createElement($name);
        $parent->appendChild($el);
        if (is_array($value)) {
            rand_dom_append_data($dom, $el, $value, $listItemTag);
        } else {
            $el->appendChild($dom->createTextNode((string) $value));
        }
    }
}

function serialization_render_output(array $data, string $type): string {
    $type = strtoupper(trim($type));
    if ($type === 'JSON') {
        $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        $json = json_encode($data, $flags);
        if ($json === false) {
            throw new RuntimeException('Could not encode JSON.');
        }
        return $json;
    }
    if ($type === 'YAML') {
        return Yaml::dump($data, 6, 2, Yaml::DUMP_MULTI_LINE_LITERAL_BLOCK);
    }
    if ($type === 'XML') {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;
        $root = $dom->createElement('root');
        $dom->appendChild($root);
        rand_dom_append_data($dom, $root, $data);
        $xml = $dom->saveXML();
        if ($xml === false) {
            throw new RuntimeException('Could not build XML.');
        }
        return $xml;
    }
    throw new InvalidArgumentException('Unknown output type.');
}

function handle_serialization(array $req): string {
    $input = (string) req_get($req, 'input', '');
    if (req_bool($req, 'stripcomments')) {
        $input = serialization_strip_comment_lines($input);
    }
    $type = (string) req_get($req, 'type', 'JSON');
    try {
        [$data, $src] = serialization_parse_input($input);
        $out = serialization_render_output($data, $type);
    } catch (Throwable $e) {
        return formatOutput(htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), type: 'danger');
    }
    $note = '<p class="text-muted small mb-2">Detected input as <strong>' . htmlspecialchars($src, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        . '</strong> → output <strong>' . htmlspecialchars(strtoupper($type), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</strong></p>';
    return formatOutput(
        $note . '<pre class="mb-0" style="white-space:pre-wrap;word-break:break-word;">'
        . htmlspecialchars($out, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>'
    );
}

function handle_spinwheel(array $req): string {
    $items = $req['wheelitem'] ?? [];
    if (!is_array($items)) {
        return formatOutput('Invalid wheel items.', type: 'danger');
    }
    $weights = $req['wheelweight'] ?? [];
    $useWeights = !empty($req['wheel_use_weights']);
    $labels = [];
    $itemWeights = [];
    foreach ($items as $i => $v) {
        $t = trim((string) $v);
        if ($t === '') {
            continue;
        }
        $labels[] = $t;
        $w = 1;
        if ($useWeights && isset($weights[$i])) {
            $w = max(1, (int) $weights[$i]);
        }
        $itemWeights[] = $w;
    }
    if ($labels === []) {
        return formatOutput('Add at least one non-empty wheel item.', type: 'warning');
    }
    if ($useWeights) {
        $total = array_sum($itemWeights);
        $roll = random_int(1, $total);
        $running = 0;
        $pick = $labels[0];
        foreach ($labels as $idx => $label) {
            $running += $itemWeights[$idx];
            if ($roll <= $running) {
                $pick = $label;
                break;
            }
        }
    } else {
        $pick = rng_pick($labels);
    }
    return formatOutput(
        '<div class="alert alert-success mb-0">Winner: <strong>'
        . htmlspecialchars($pick, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</strong></div>'
    );
}

/**
 * Roll dice on the server; renderDiceRoll() in js/rand.js animates the result.
 *
 * @param array $req Request array containing: 'dice_count', 'dice_sides', optional 'dice_useseed' + 'dice_seed'
 * @return string HTML with the rolls in data attributes and a copyable summary, or an error message
 */
function handle_dice_roll(array $req): string {
    $notation = trim((string) req_get($req, 'dice_notation', ''));
    if ($notation !== '') {
        return handle_dice_notation_roll($notation, $req);
    }
    $countValidation = req_int_validated($req, 'dice_count', 1, DICE_MAX_COUNT);
    if (!$countValidation['valid']) {
        return formatOutput('Number of dice: ' . $countValidation['error'], type: 'danger');
    }
    $sidesValidation = req_int_validated($req, 'dice_sides', DICE_MIN_SIDES, DICE_MAX_SIDES);
    if (!$sidesValidation['valid']) {
        return formatOutput('Sides per die: ' . $sidesValidation['error'], type: 'danger');
    }
    $seedRes = req_seed($req, 'dice_');
    if (!$seedRes['valid']) {
        return formatOutput($seedRes['error'], type: 'danger');
    }
    $count = $countValidation['value'];
    $sides = $sidesValidation['value'];

    rng_seed($seedRes['seed'] !== null ? (int) $seedRes['seed'] : null);
    $rolls = [];
    for ($i = 0; $i < $count; $i++) {
        $rolls[] = rng_int(1, $sides);
    }
    rng_seed(null);

    $list = implode(', ', $rolls);
    $summary = "{$count}d{$sides}: {$list}" . ($count > 1 ? ' = ' . array_sum($rolls) : '');

    return dice_tray_html($rolls, $sides, "Rolled {$list}", $summary, historyTool: 'dice_roll', total: $count > 1 ? array_sum($rolls) : null)
        . rng_seed_notes($seedRes['seed'], $seedRes['warning']);
}

/**
 * Parse tabletop dice notation: terms like `3d6`, `d%` (d100), `4d6kh3` / `4d6dl1`
 * (keep highest / drop lowest; also kl, dh, and k = kh, d = dl) and constants,
 * joined with + or - (`1d20+2d6+3`). Spaces and case are ignored.
 *
 * @return array{valid: bool, error?: string, terms?: list<array{sign: int, count?: int, sides?: int, keep?: string, keepN?: int, value?: int, label: string}>}
 */
function parse_dice_notation(string $notation): array {
    $expr = strtolower((string) preg_replace('/\s+/', '', $notation));
    if ($expr === '') {
        return ['valid' => false, 'error' => 'Enter a dice expression like 2d6+3.'];
    }
    if (strlen($expr) > DICE_NOTATION_MAX_LENGTH) {
        return ['valid' => false, 'error' => 'Dice expression is too long (max ' . DICE_NOTATION_MAX_LENGTH . ' characters).'];
    }
    $termRe = '/\G([+-]?)(?:(\d*)d(\d+|%)(?:(kh|kl|dh|dl|k|d)(\d+))?|(\d+))/';
    $terms = [];
    $pos = 0;
    $totalDice = 0;
    $groups = 0;
    while ($pos < strlen($expr)) {
        if (!preg_match($termRe, $expr, $m, 0, $pos) || ($pos > 0 && $m[1] === '')) {
            return ['valid' => false, 'error' => 'Could not read the dice expression at "' . substr($expr, $pos) . '". Use terms like 2d6, 4d6kh3, d% or 5, joined with + or -.'];
        }
        $pos += strlen($m[0]);
        $sign = ($m[1] ?? '') === '-' ? -1 : 1;
        if (isset($m[6]) && $m[6] !== '') {
            $value = (int) $m[6];
            if (strlen($m[6]) > 7 || $value > DICE_NOTATION_MAX_CONSTANT) {
                return ['valid' => false, 'error' => 'Constants can be at most ' . DICE_NOTATION_MAX_CONSTANT . '.'];
            }
            $terms[] = ['sign' => $sign, 'value' => $value, 'label' => (string) $value];
            continue;
        }
        $count = $m[2] === '' ? 1 : (int) $m[2];
        $sides = $m[3] === '%' ? 100 : (int) $m[3];
        if ($count < 1 || strlen($m[2]) > 4) {
            return ['valid' => false, 'error' => "Each group needs 1–" . DICE_MAX_COUNT . " dice (got {$m[2]})."];
        }
        if ($sides < DICE_MIN_SIDES || $sides > DICE_MAX_SIDES || strlen($m[3]) > 5) {
            return ['valid' => false, 'error' => 'Dice need ' . DICE_MIN_SIDES . '–' . DICE_MAX_SIDES . " sides (got d{$m[3]})."];
        }
        $term = ['sign' => $sign, 'count' => $count, 'sides' => $sides, 'label' => "{$count}d" . ($m[3] === '%' ? '%' : $sides)];
        if (($m[4] ?? '') !== '') {
            $keep = ['k' => 'kh', 'd' => 'dl'][$m[4]] ?? $m[4];
            $n = (int) $m[5];
            $isKeep = $keep[0] === 'k';
            if (strlen($m[5]) > 4 || ($isKeep && ($n < 1 || $n > $count)) || (!$isKeep && ($n < 1 || $n >= $count))) {
                return ['valid' => false, 'error' => $isKeep
                    ? "Can only keep 1–{$count} of {$term['label']}."
                    : "Can only drop 1–" . ($count - 1) . " of {$term['label']}."];
            }
            $term['keep'] = $keep;
            $term['keepN'] = $n;
            $term['label'] .= $keep . $n;
        }
        $totalDice += $count;
        $groups++;
        $terms[] = $term;
    }
    if ($groups === 0) {
        return ['valid' => false, 'error' => 'The expression needs at least one dice group, like 1d20.'];
    }
    if ($groups > DICE_NOTATION_MAX_GROUPS) {
        return ['valid' => false, 'error' => 'At most ' . DICE_NOTATION_MAX_GROUPS . ' dice groups per roll.'];
    }
    if ($totalDice > DICE_MAX_COUNT) {
        return ['valid' => false, 'error' => 'At most ' . DICE_MAX_COUNT . " dice per roll (this expression has {$totalDice})."];
    }
    return ['valid' => true, 'terms' => $terms];
}

/**
 * Which rolls of one keep/drop group are dropped.
 *
 * @param int[] $rolls
 * @return array<int,bool> Dropped flags by roll index
 */
function dice_dropped_flags(array $rolls, string $keep, int $n): array {
    $order = array_keys($rolls);
    // Lowest first; ties keep their roll order so the result is stable.
    usort($order, fn($a, $b) => [$rolls[$a], $a] <=> [$rolls[$b], $b]);
    $count = count($rolls);
    $drop = match ($keep) {
        'kh' => array_slice($order, 0, $count - $n),
        'kl' => array_slice($order, $n),
        'dh' => array_slice($order, $count - $n),
        'dl' => array_slice($order, 0, $n),
        default => [],
    };
    $flags = array_fill(0, $count, false);
    foreach ($drop as $i) {
        $flags[$i] = true;
    }
    return $flags;
}

/**
 * Roll a dice-notation expression (parse_dice_notation()); summary like
 * `4d6kh3+3: [6, 5, 3, (1)] + 3 = 17`, dropped dice in parentheses.
 */
function handle_dice_notation_roll(string $notation, array $req): string {
    $parsed = parse_dice_notation($notation);
    if (!$parsed['valid']) {
        return formatOutput($parsed['error'], type: 'danger');
    }
    $seedRes = req_seed($req, 'dice_');
    if (!$seedRes['valid']) {
        return formatOutput($seedRes['error'], type: 'danger');
    }

    rng_seed($seedRes['seed'] !== null ? (int) $seedRes['seed'] : null);
    $rolls = [];
    $dieSides = [];
    $dropped = [];
    $parts = [];
    $total = 0;
    $expr = '';
    foreach ($parsed['terms'] as $i => $term) {
        $expr .= ($term['sign'] < 0 ? '-' : ($i > 0 ? '+' : '')) . $term['label'];
        $op = $i === 0 ? ($term['sign'] < 0 ? '-' : '') : ($term['sign'] < 0 ? ' - ' : ' + ');
        if (isset($term['value'])) {
            $total += $term['sign'] * $term['value'];
            $parts[] = $op . $term['value'];
            continue;
        }
        $group = [];
        for ($j = 0; $j < $term['count']; $j++) {
            $group[] = rng_int(1, $term['sides']);
        }
        $flags = isset($term['keep'])
            ? dice_dropped_flags($group, $term['keep'], $term['keepN'])
            : array_fill(0, count($group), false);
        $shown = [];
        foreach ($group as $j => $r) {
            $rolls[] = $r;
            $dieSides[] = $term['sides'];
            $dropped[] = $flags[$j];
            $shown[] = $flags[$j] ? "({$r})" : (string) $r;
            if (!$flags[$j]) {
                $total += $term['sign'] * $r;
            }
        }
        $parts[] = $op . '[' . implode(', ', $shown) . ']';
    }
    rng_seed(null);

    $summary = "{$expr}: " . implode('', $parts) . " = {$total}";
    $kept = [];
    foreach ($rolls as $i => $r) {
        $kept[] = $dropped[$i] ? "{$r} (dropped)" : (string) $r;
    }

    return dice_tray_html($rolls, max($dieSides), "Rolled {$expr}: " . implode(', ', $kept) . ", total {$total}", $summary,
            historyTool: 'dice_roll', dieSides: $dieSides, dropped: $dropped, total: $total)
        . rng_seed_notes($seedRes['seed'], $seedRes['warning']);
}

/**
 * Attributes that make rand.js add a result to a result_history_html() list
 * (recordResultHistory()). Empty when $tool is empty.
 *
 * @param array<string,int> $tally Counts added to the history's running tally
 */
function result_history_attrs(string $tool, string $text, array $tally = []): string {
    if ($tool === '') {
        return '';
    }
    $attrs = " data-history-tool='" . htmlspecialchars($tool, ENT_QUOTES) . "'"
        . " data-history-text='" . htmlspecialchars($text, ENT_QUOTES) . "'";
    if ($tally) {
        $attrs .= " data-history-tally='" . htmlspecialchars(json_encode($tally), ENT_QUOTES) . "'";
    }
    return $attrs;
}

/**
 * Markup for a roll that renderDiceRoll() in js/rand.js animates.
 *
 * @param int[] $rolls Results, 1..$sides
 * @param array<int,string> $labels Optional face text by value (e.g. coin H/T); numbers otherwise
 * @param string $historyTool result_history_html() key that records $summary once the roll lands
 * @param array<string,int> $tally Counts added to that history's running tally (e.g. Heads/Tails)
 * @param int[] $dieSides Sides of each die when they differ (dice notation); $sides otherwise
 * @param bool[] $dropped Dice dropped by keep/drop notation, drawn dimmed
 * @param int|null $total Sum that $summary ends with, shown as a formatted number
 */
function dice_tray_html(array $rolls, int $sides, string $ariaLabel, string $summary, array $labels = [], string $trayClass = '', string $historyTool = '', array $tally = [], array $dieSides = [], array $dropped = [], ?int $total = null): string {
    $attrs = "data-dice-rolls='" . json_encode($rolls) . "' data-dice-sides='{$sides}'";
    if ($dieSides) {
        $attrs .= " data-dice-sides-list='" . json_encode(array_values($dieSides)) . "'";
    }
    if (in_array(true, $dropped, true)) {
        $attrs .= " data-dice-dropped='" . json_encode(array_values($dropped)) . "'";
    }
    if ($labels) {
        $attrs .= " data-dice-labels='" . htmlspecialchars(json_encode($labels), ENT_QUOTES) . "'";
    }
    $summaryHtml = $total === null ? null
        : htmlspecialchars(substr($summary, 0, -strlen((string) $total)), ENT_QUOTES, 'UTF-8') . num_html($total);
    $class = trim("dice-tray {$trayClass}");
    return "<div class='dice-roll'" . result_history_attrs($historyTool, $summary, $tally) . ">"
        . "<div class='{$class}' role='img' aria-label='" . htmlspecialchars($ariaLabel, ENT_QUOTES) . "' {$attrs}></div>"
        . "<div class='dice-summary'>" . output_copyable($summary, bodyHtml: $summaryHtml) . "</div>"
        . "</div>";
}

/**
 * Flip coins on the server; drawn with the dice roller's d2 coin (H/T faces).
 *
 * @param array $req Request array containing: 'coin_count', optional 'coin_useseed' + 'coin_seed'
 * @return string HTML for renderDiceRoll() with a copyable summary, or an error message
 */
function handle_coin_flip(array $req): string {
    $countValidation = req_int_validated($req, 'coin_count', 1, COIN_MAX_COUNT);
    if (!$countValidation['valid']) {
        return formatOutput('Number of coins: ' . $countValidation['error'], type: 'danger');
    }
    $seedRes = req_seed($req, 'coin_');
    if (!$seedRes['valid']) {
        return formatOutput($seedRes['error'], type: 'danger');
    }
    $count = $countValidation['value'];

    $names = [1 => 'Heads', 2 => 'Tails'];
    rng_seed($seedRes['seed'] !== null ? (int) $seedRes['seed'] : null);
    $flips = [];
    for ($i = 0; $i < $count; $i++) {
        $flips[] = rng_int(1, 2);
    }
    rng_seed(null);

    $list = implode(', ', array_map(fn($f) => $names[$f], $flips));
    $summary = $list;
    $heads = count(array_keys($flips, 1, true));
    $tails = $count - $heads;
    if ($count > 1) {
        $summary = "{$count} coins: {$list} ({$heads} " . ($heads === 1 ? 'head' : 'heads') . ", {$tails} " . ($tails === 1 ? 'tail' : 'tails') . ")";
    }

    return dice_tray_html($flips, 2, "Flipped {$list}", $summary, [1 => 'H', 2 => 'T'], 'dice-tray-coin', 'coin_flip', ['Heads' => $heads, 'Tails' => $tails])
        . rng_seed_notes($seedRes['seed'], $seedRes['warning']);
}

/**
 * Passphrase generator: words from the EFF large wordlist picked with rng_pick() (random_int()).
 *
 * @param array $req Request array containing: 'pp_words', 'pp_count', 'pp_separator' (hyphen|space|dot|underscore|none),
 *                   'pp_case' (none|first|random), optional 'pp_digit', 'pp_symbol'
 * @return string Copyable passphrase(s) with an entropy badge, or an error message
 */
function handle_passphrase(array $req): string {
    $wordsV = req_int_validated($req, 'pp_words', PASSPHRASE_MIN_WORDS, PASSPHRASE_MAX_WORDS);
    if (!$wordsV['valid']) {
        return formatOutput('Number of words: ' . $wordsV['error'], type: 'danger');
    }
    $countV = req_int_validated($req, 'pp_count', 1, PASSPHRASE_MAX_COUNT);
    if (!$countV['valid']) {
        return formatOutput('Number of passphrases: ' . $countV['error'], type: 'danger');
    }
    $separators = ['hyphen' => '-', 'space' => ' ', 'dot' => '.', 'underscore' => '_', 'none' => ''];
    $sepKey = (string) req_get($req, 'pp_separator', 'hyphen');
    $case = (string) req_get($req, 'pp_case', 'none');
    if (!isset($separators[$sepKey]) || !in_array($case, ['none', 'first', 'random'], true)) {
        return formatOutput('Invalid separator or capitalisation.', type: 'danger');
    }
    $wordlist = passphrase_wordlist();
    if (count($wordlist) < 2) {
        return formatOutput('The word list (includes/data/eff_large_wordlist.txt) is missing.', type: 'danger');
    }
    $words = $wordsV['value'];
    $addDigit = req_bool($req, 'pp_digit');
    $addSymbol = req_bool($req, 'pp_symbol');
    $symbols = utf8_chars(PASSPHRASE_SYMBOLS);

    rng_seed(null); // always secure
    $results = [];
    for ($n = 0; $n < $countV['value']; $n++) {
        $picked = [];
        for ($i = 0; $i < $words; $i++) {
            $word = rng_pick($wordlist);
            if ($case === 'first' || ($case === 'random' && rng_int(0, 1) === 1)) {
                $word = ucfirst($word);
            }
            $picked[] = $word;
        }
        $phrase = implode($separators[$sepKey], $picked);
        if ($addDigit) {
            $phrase .= (string) rng_int(0, 9);
        }
        if ($addSymbol) {
            $phrase .= rng_pick($symbols);
        }
        $results[] = $phrase;
    }

    // Each word adds log2(list size); random capitalisation 1 bit per word; extras their own pool.
    $bits = $words * log(count($wordlist), 2)
        + ($case === 'random' ? $words : 0)
        + ($addDigit ? log(10, 2) : 0)
        + ($addSymbol ? log(count($symbols), 2) : 0);

    $count = count($results);
    $out = "<div class='passphrase-meta'>" . entropy_badge_html($bits)
        . " <small class='text-muted'>{$words} words from a " . num_html(count($wordlist)) . "-word list"
        . ($addDigit ? ' + digit' : '') . ($addSymbol ? ' + symbol' : '') . "</small></div>";
    $out .= output_copyable(implode("\n", $results), $count > 1 ? "{$count} passphrases" : '');
    $out .= rng_source_notice(null);
    return $out;
}

/**
 * Magic 8-ball answers (original wording): 10 positive, 5 neutral, 5 negative.
 *
 * @return array<string, list<string>> Answers by tone
 */
function eightball_answers(): array {
    return [
        'positive' => [
            'Absolutely.', 'Everything lines up: yes.', 'Yes, go for it.', 'No question about it.',
            'The odds are in your favour.', 'Count on it.', 'Looks good from here.',
            'Yes, and sooner than you think.', 'It\'s a safe bet.', 'The stars agree.',
        ],
        'neutral' => [
            'Hard to say right now.', 'Ask again after a coffee.', 'The picture is still blurry.',
            'Could go either way.', 'Not enough information yet.',
        ],
        'negative' => [
            'Not likely.', 'I wouldn\'t bet on it.', 'The answer is no.', 'Doubtful at best.', 'Better not.',
        ],
    ];
}

/**
 * Magic 8-ball / yes-no answer, picked server-side with rng_pick(); the ball reveal is CSS (style.css).
 *
 * @param array $req Request array containing: 'eightball_mode' (eightball|yesno), optional 'eightball_question',
 *                   optional 'eightball_useseed' + 'eightball_seed'
 * @return string The ball with the answer, a copyable summary and history attributes, or an error message
 */
function handle_eightball(array $req): string {
    $mode = req_get($req, 'eightball_mode', 'eightball') === 'yesno' ? 'yesno' : 'eightball';
    $question = trim((string) req_get($req, 'eightball_question', ''));
    if (!mb_check_encoding($question, 'UTF-8') || mb_strlen($question, 'UTF-8') > EIGHTBALL_MAX_QUESTION) {
        return formatOutput('The question must be valid text of at most ' . EIGHTBALL_MAX_QUESTION . ' characters.', type: 'danger');
    }
    $seedRes = req_seed($req, 'eightball_');
    if (!$seedRes['valid']) {
        return formatOutput($seedRes['error'], type: 'danger');
    }

    rng_seed($seedRes['seed'] !== null ? (int) $seedRes['seed'] : null);
    if ($mode === 'yesno') {
        [$answer, $tone] = rng_int(0, 1) === 1 ? ['Yes', 'positive'] : ['No', 'negative'];
    } else {
        $all = [];
        foreach (eightball_answers() as $t => $list) {
            foreach ($list as $a) {
                $all[] = [$a, $t];
            }
        }
        [$answer, $tone] = rng_pick($all);
    }
    rng_seed(null);

    $summary = $question !== '' ? "Q: {$question}\nA: {$answer}" : $answer;
    $h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    return "<div class='eightball-result'" . result_history_attrs('eightball', $question !== '' ? "{$question} → {$answer}" : $answer) . ">"
        . ($question !== '' ? "<div class='eightball-question'>“" . $h($question) . "”</div>" : '')
        . "<div class='eightball eightball-{$tone}' role='img' aria-label='" . $h("Answer: {$answer}") . "'>"
        . "<div class='eightball-window'><span class='eightball-answer'>" . $h($answer) . "</span></div></div>"
        . "<div class='eightball-summary'>" . output_copyable($summary) . "</div>"
        . "</div>"
        . rng_seed_notes($seedRes['seed'], $seedRes['warning']);
}

/**
 * A 52-card deck (A–K in ♠♥♦♣), optionally with a red and a black joker.
 *
 * @return list<array{rank: string, suit: string, name: string, red: bool}>
 */
function card_deck(bool $jokers = false): array {
    $suits = ['♠' => ['spades', false], '♥' => ['hearts', true], '♦' => ['diamonds', true], '♣' => ['clubs', false]];
    $ranks = ['A' => 'Ace', '2' => 'Two', '3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six', '7' => 'Seven',
        '8' => 'Eight', '9' => 'Nine', '10' => 'Ten', 'J' => 'Jack', 'Q' => 'Queen', 'K' => 'King'];
    $deck = [];
    foreach ($suits as $suit => [$suitName, $red]) {
        foreach ($ranks as $rank => $rankName) {
            $deck[] = ['rank' => $rank, 'suit' => $suit, 'name' => "{$rankName} of {$suitName}", 'red' => $red];
        }
    }
    if ($jokers) {
        $deck[] = ['rank' => 'Joker', 'suit' => '★', 'name' => 'Red joker', 'red' => true];
        $deck[] = ['rank' => 'Joker', 'suit' => '★', 'name' => 'Black joker', 'red' => false];
    }
    return $deck;
}

/**
 * Draw cards without replacement from a shuffled deck (rng_shuffle(): random_int(), or seeded mt_rand()).
 *
 * @param array $req Request array containing: 'card_count', optional 'card_jokers', optional 'card_useseed' + 'card_seed'
 * @return string Dealt cards (CSS deal animation), a copyable summary and history attributes, or an error message
 */
function handle_card_draw(array $req): string {
    $deck = card_deck(req_bool($req, 'card_jokers'));
    $countV = req_int_validated($req, 'card_count', 1, count($deck));
    if (!$countV['valid']) {
        return formatOutput('Number of cards: ' . $countV['error'], type: 'danger');
    }
    $seedRes = req_seed($req, 'card_');
    if (!$seedRes['valid']) {
        return formatOutput($seedRes['error'], type: 'danger');
    }

    rng_seed($seedRes['seed'] !== null ? (int) $seedRes['seed'] : null);
    $hand = array_slice(rng_shuffle($deck), 0, $countV['value']);
    rng_seed(null);

    $short = fn(array $c) => $c['rank'] === 'Joker' ? $c['name'] : $c['rank'] . $c['suit'];
    $summary = implode(', ', array_map($short, $hand));
    $cards = '';
    foreach ($hand as $i => $c) {
        $color = $c['red'] ? 'playing-card-red' : 'playing-card-black';
        $joker = $c['rank'] === 'Joker' ? ' playing-card-joker' : '';
        $corner = "<span class='playing-card-corner'>{$c['rank']}<br>{$c['suit']}</span>";
        $cards .= "<div class='playing-card {$color}{$joker}' style='--i: {$i}' role='img' aria-label='" . htmlspecialchars($c['name'], ENT_QUOTES) . "'>"
            . $corner . "<span class='playing-card-pip'>{$c['suit']}</span>"
            . "<span class='playing-card-corner playing-card-corner-end'>{$c['rank']}<br>{$c['suit']}</span></div>";
    }
    $n = count($hand);
    return "<div class='card-draw'" . result_history_attrs('card_draw', $summary) . ">"
        . "<div class='card-draw-table'>{$cards}</div>"
        . "<div class='card-draw-summary'>" . output_copyable($summary, $n > 1 ? "{$n} cards" : '') . "</div>"
        . "</div>"
        . rng_seed_notes($seedRes['seed'], $seedRes['warning']);
}

/**
 * Deal items round-robin into $groups groups, so group sizes differ by at most one.
 *
 * @return array<int, array<int, string>>
 */
function list_shuffle_deal(array $items, int $groups): array {
    $out = array_fill(0, $groups, []);
    foreach (array_values($items) as $i => $item) {
        $out[$i % $groups][] = $item;
    }
    return $out;
}

/**
 * List Shuffler: shuffle a list, pick N items, or split it into groups (server-side, rng_shuffle()).
 *
 * @param array $req Request array containing: 'list_items' (one per line), 'list_mode' (shuffle|pick|groups),
 *                   'list_pick', 'list_group_by' (count|size), 'list_group_n', optional 'list_dedupe',
 *                   optional 'list_useseed' + 'list_seed'
 * @return string Copyable result(s) with the RNG notice, or an error message
 */
function handle_list_shuffle(array $req): string {
    $raw = (string) req_get($req, 'list_items', '');
    if (strlen($raw) > LIST_SHUFFLE_MAX_BYTES) {
        return formatOutput('The list must be at most ' . number_format(LIST_SHUFFLE_MAX_BYTES) . ' bytes.', type: 'danger');
    }
    if (!mb_check_encoding($raw, 'UTF-8')) {
        return formatOutput('The list must be valid UTF-8 text.', type: 'danger');
    }
    $items = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw)), fn($l) => $l !== ''));
    $removed = 0;
    if (req_bool($req, 'list_dedupe')) {
        $unique = array_values(array_unique($items));
        $removed = count($items) - count($unique);
        $items = $unique;
    }
    $total = count($items);
    if ($total === 0) {
        return formatOutput('Enter at least one item, one per line.', type: 'danger');
    }
    if ($total > LIST_SHUFFLE_MAX_ITEMS) {
        return formatOutput('The list can have at most ' . number_format(LIST_SHUFFLE_MAX_ITEMS) . " items ({$total} given).", type: 'danger');
    }

    $mode = (string) req_get($req, 'list_mode', 'shuffle');
    if (!in_array($mode, ['shuffle', 'pick', 'groups'], true)) {
        return formatOutput('Invalid mode.', type: 'danger');
    }
    $n = 0;
    $groupBy = req_get($req, 'list_group_by', 'count') === 'size' ? 'size' : 'count';
    if ($mode === 'pick') {
        $v = req_int_validated($req, 'list_pick', 1, $total);
        if (!$v['valid']) {
            return formatOutput('Number to pick: ' . $v['error'], type: 'danger');
        }
        $n = $v['value'];
    } elseif ($mode === 'groups') {
        $v = req_int_validated($req, 'list_group_n', 1, $total);
        if (!$v['valid']) {
            return formatOutput(($groupBy === 'size' ? 'Items per group: ' : 'Number of groups: ') . $v['error'], type: 'danger');
        }
        $n = $v['value'];
    }

    $seedRes = req_seed($req, 'list_');
    if (!$seedRes['valid']) {
        return formatOutput($seedRes['error'], type: 'danger');
    }
    rng_seed($seedRes['seed'] !== null ? (int) $seedRes['seed'] : null);
    $shuffled = rng_shuffle($items);
    rng_seed(null);

    $itemWord = fn(int $c) => $c === 1 ? 'item' : 'items';
    if ($mode === 'shuffle') {
        $out = output_copyable(implode("\n", $shuffled), "Shuffled {$total} {$itemWord($total)}");
    } elseif ($mode === 'pick') {
        $out = output_copyable(implode("\n", array_slice($shuffled, 0, $n)), "Picked {$n} of {$total}");
    } else {
        $groupCount = $groupBy === 'size' ? (int) ceil($total / $n) : $n;
        $groups = list_shuffle_deal($shuffled, $groupCount);
        $out = "<div class='row g-3'>";
        $all = [];
        foreach ($groups as $i => $group) {
            $label = 'Group ' . ($i + 1) . ' (' . count($group) . ')';
            $out .= "<div class='col-md-6 col-xl-4'>" . output_copyable(implode("\n", $group), $label) . "</div>";
            $all[] = $label . ":\n" . implode("\n", $group);
        }
        $out .= "</div>";
        $out .= output_copyable(implode("\n\n", $all), "All {$groupCount} groups");
    }

    if ($removed > 0) {
        $out .= formatOutput("Removed {$removed} duplicate " . ($removed === 1 ? 'line' : 'lines') . '.', 6, 'info');
    }
    $out .= $seedRes['seed'] !== null ? rng_seed_notes($seedRes['seed'], $seedRes['warning']) : rng_source_notice(null);
    return $out;
}

function handle_calculator(array $req): string {
    return formatOutput(
        'This calculator runs entirely in your browser. Use the keypad, keyboard, or paste a number/expression (Ctrl/Cmd+V). Copy the result with Ctrl/Cmd+C or by clicking the display.',
        type: 'info'
    );
}

function handle_currency(array $req): string {
    $amount = req_float($req, 'currency_amount', 0.0);
    $from = strtoupper(trim((string) req_get($req, 'currency_from', '')));
    $to = strtoupper(trim((string) req_get($req, 'currency_to', '')));
    $overrideRaw = req_get($req, 'currency_rate', null);
    if ($amount < 0 || !is_finite($amount)) {
        return formatOutput('Enter a valid non-negative amount.', type: 'danger');
    }
    if ($from === '' || $to === '' || !preg_match('/^[A-Z]{3}$/', $from) || !preg_match('/^[A-Z]{3}$/', $to)) {
        return formatOutput('Select valid source and target currencies.', type: 'danger');
    }
    if ($from === $to) {
        $formatted = num_html($amount, 2);
        return formatOutput(
            '<p class="mb-0"><strong>' . $formatted . ' ' . htmlspecialchars($from, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</strong> (same currency)</p>'
        );
    }
    $rate = null;
    if ($overrideRaw !== null && $overrideRaw !== '') {
        $rate = floatval($overrideRaw);
        if ($rate <= 0 || !is_finite($rate)) {
            return formatOutput('Custom exchange rate must be a positive number.', type: 'danger');
        }
    } else {
        $url = 'https://api.exchangerate-api.com/v4/latest/' . rawurlencode($from);
        $ctx = stream_context_create([
            'http' => ['timeout' => 12, 'header' => "Accept: application/json\r\n"],
            'https' => ['timeout' => 12, 'header' => "Accept: application/json\r\n"],
        ]);
        $raw = @file_get_contents($url, false, $ctx);
        if ($raw === false) {
            return formatOutput('Could not reach the exchange-rate service. Try again later or enter a custom rate.', type: 'danger');
        }
        try {
            $payload = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return formatOutput('Unexpected response from exchange-rate service.', type: 'danger');
        }
        if (!is_array($payload) || empty($payload['rates'][$to])) {
            return formatOutput('Rate for the selected currency pair was not found.', type: 'danger');
        }
        $rate = (float) $payload['rates'][$to];
    }
    $converted = $amount * $rate;
    $outAmt = num_html($converted, 2);
    $outRate = num_html(rtrim(rtrim(number_format($rate, 8, '.', ''), '0'), '.') ?: '0');
    $html = '<p class="lead mb-1"><strong>' . num_html($amount, 2) . ' '
        . htmlspecialchars($from, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</strong> = <strong>'
        . $outAmt . ' ' . htmlspecialchars($to, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</strong></p>';
    $html .= '<p class="text-muted small mb-0">Applied rate: 1 ' . htmlspecialchars($from, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ' = '
        . $outRate . ' ' . htmlspecialchars($to, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
    return formatOutput($html);
}

/**
 * Metaphone phonetic keys per word (line structure preserved).
 *
 * @param array $req Request with POST field `metaphone`
 */
function handle_metaphone(array $req): string {
    $input = (string) req_get($req, 'metaphone', '');
    if (trim($input) === '') {
        return formatOutput("Input text is required.", type: "danger");
    }
    if (strlen($input) > 1_000_000) {
        return formatOutput("Input must be at most 1,000,000 characters.", type: "danger");
    }

    $blocks = [];
    foreach (preg_split('/\R/u', $input) as $line) {
        $words = preg_split('/\s+/u', $line, -1, PREG_SPLIT_NO_EMPTY);
        if ($words === []) {
            $blocks[] = '';
            continue;
        }
        $pairs = [];
        foreach ($words as $word) {
            $key = metaphone($word);
            $pairs[] = htmlspecialchars($word, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                . ' → '
                . htmlspecialchars($key === false ? '' : $key, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        $blocks[] = implode("\n", $pairs);
    }
    $text = implode("\n\n", $blocks);

    return formatOutput(nl2br($text));
}

/**
 * Parse #RRGGBB color to RGB tuple.
 *
 * @return array{0:int,1:int,2:int}
 */
function logo_hex_to_rgb(string $hex, string $fallback = '#1f2937'): array {
    $value = trim($hex);
    if (!preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
        $value = $fallback;
    }
    return [
        hexdec(substr($value, 1, 2)),
        hexdec(substr($value, 3, 2)),
        hexdec(substr($value, 5, 2)),
    ];
}

function logo_get_fonts(): array {
    return logo_discover_font_files();
}

function logo_pick_font(string $fontFile): ?string {
    $fonts = logo_get_fonts();
    if (empty($fonts)) {
        return null;
    }
    foreach ($fonts as $fontPath) {
        if (basename($fontPath) === $fontFile) {
            return $fontPath;
        }
    }
    return $fonts[0];
}

/**
 * Whether (x, y) lies inside the ellipse drawn by imagefilledellipse(..., w/2, h/2, w, h, ...).
 */
function logo_point_inside_ellipse(int $x, int $y, int $w, int $h): bool {
    if ($w <= 0 || $h <= 0) {
        return false;
    }
    $cx = $w / 2.0;
    $cy = $h / 2.0;
    $rx = max($w / 2.0, 1e-9);
    $ry = max($h / 2.0, 1e-9);
    $dx = ($x - $cx) / $rx;
    $dy = ($y - $cy) / $ry;
    return ($dx * $dx + $dy * $dy) <= 1.0;
}

/**
 * Whether (x, y) is inside a rounded rectangle matching logo generator GD drawing (radius r).
 */
function logo_point_inside_rounded_rect(int $x, int $y, int $w, int $h, int $r): bool {
    if ($x < 0 || $y < 0 || $x >= $w || $y >= $h) {
        return false;
    }
    if ($r <= 0) {
        return true;
    }
    if ($x >= $r && $x <= $w - $r) {
        return true;
    }
    if ($y >= $r && $y <= $h - $r) {
        return true;
    }
    if ($x < $r && $y < $r) {
        $dx = $x - $r;
        $dy = $y - $r;
        return ($dx * $dx + $dy * $dy) <= $r * $r;
    }
    if ($x >= $w - $r && $y < $r) {
        $dx = $x - ($w - $r);
        $dy = $y - $r;
        return ($dx * $dx + $dy * $dy) <= $r * $r;
    }
    if ($x < $r && $y >= $h - $r) {
        $dx = $x - $r;
        $dy = $y - ($h - $r);
        return ($dx * $dx + $dy * $dy) <= $r * $r;
    }
    if ($x >= $w - $r && $y >= $h - $r) {
        $dx = $x - ($w - $r);
        $dy = $y - ($h - $r);
        return ($dx * $dx + $dy * $dy) <= $r * $r;
    }
    return false;
}

/**
 * Copy $src to a new image, making pixels outside the shape fully transparent.
 * Destroys $src and returns the new handle.
 *
 * @param resource|\GdImage $src
 * @return resource|\GdImage
 */
function logo_apply_shape_alpha_mask($src, string $shape, int $width, int $height) {
    $radius = 0;
    if ($shape === 'rounded') {
        $radius = (int) max(12, min((int) floor(min($width, $height) * 0.15), 80));
    }

    $out = imagecreatetruecolor($width, $height);
    imagealphablending($out, false);
    imagesavealpha($out, true);
    $transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
    imagefilledrectangle($out, 0, 0, $width - 1, $height - 1, $transparent);

    for ($y = 0; $y < $height; $y++) {
        for ($x = 0; $x < $width; $x++) {
            $inside = $shape === 'circle'
                ? logo_point_inside_ellipse($x, $y, $width, $height)
                : logo_point_inside_rounded_rect($x, $y, $width, $height, $radius);
            if ($inside) {
                imagesetpixel($out, $x, $y, imagecolorat($src, $x, $y));
            }
        }
    }

    imagealphablending($out, true);
    return $out;
}

function logo_build_png_data_uri($image): string {
    ob_start();
    imagepng($image);
    $binary = (string) ob_get_clean();
    return 'data:image/png;base64,' . base64_encode($binary);
}

/**
 * Flatten alpha onto an opaque canvas (for JPEG output).
 *
 * @param resource|\GdImage $src
 * @return resource|\GdImage
 */
function logo_flatten_image_for_lossy($src, int $w, int $h, array $matteRgb) {
    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, true);
    imagesavealpha($dst, false);
    $matte = imagecolorallocate($dst, $matteRgb[0], $matteRgb[1], $matteRgb[2]);
    imagefilledrectangle($dst, 0, 0, max(0, $w - 1), max(0, $h - 1), $matte);
    imagecopy($dst, $src, 0, 0, 0, 0, $w, $h);
    return $dst;
}

/**
 * Encode GD image to a data URI (PNG, JPEG, or WebP).
 *
 * @param resource|\GdImage $image
 * @return array{mime:string,data_uri:string,ext:string,format:string}
 */
function logo_build_raster_data_uri($image, string $format, int $quality, array $matteRgb, int $w, int $h): array {
    $format = strtolower($format);
    if (!in_array($format, ['png', 'jpeg', 'webp'], true)) {
        $format = 'png';
    }
    $qLossy = max(60, min(95, $quality));

    if ($format === 'jpeg' && function_exists('imagejpeg')) {
        $flat = logo_flatten_image_for_lossy($image, $w, $h, $matteRgb);
        ob_start();
        imagejpeg($flat, null, $qLossy);
        $binary = (string) ob_get_clean();

        return [
            'mime' => 'image/jpeg',
            'data_uri' => 'data:image/jpeg;base64,' . base64_encode($binary),
            'ext' => 'jpg',
            'format' => 'jpeg',
        ];
    }

    if ($format === 'webp' && function_exists('imagewebp')) {
        ob_start();
        imagewebp($image, null, $qLossy);
        $binary = (string) ob_get_clean();

        return [
            'mime' => 'image/webp',
            'data_uri' => 'data:image/webp;base64,' . base64_encode($binary),
            'ext' => 'webp',
            'format' => 'webp',
        ];
    }

    ob_start();
    imagepng($image);
    $binary = (string) ob_get_clean();

    return [
        'mime' => 'image/png',
        'data_uri' => 'data:image/png;base64,' . base64_encode($binary),
        'ext' => 'png',
        'format' => 'png',
    ];
}

function logo_ttf_line_width(string $fontPath, float $fontSize, string $line): int {
    if ($line === '') {
        return 0;
    }
    $bbox = imagettfbbox($fontSize, 0, $fontPath, $line);
    if ($bbox === false) {
        return 0;
    }

    return (int) abs(($bbox[2] ?? 0) - ($bbox[0] ?? 0));
}

function logo_ttf_line_height(string $fontPath, float $fontSize): int {
    $bbox = imagettfbbox($fontSize, 0, $fontPath, 'Mg');
    if ($bbox === false) {
        return (int) max(12, round($fontSize * 1.2));
    }

    return (int) abs(($bbox[7] ?? 0) - ($bbox[1] ?? 0));
}

/**
 * Split a single token into chunks that fit maxWidth.
 *
 * @return list<string>
 */
function logo_hard_break_token(string $token, string $fontPath, float $fontSize, int $maxWidth): array {
    if ($token === '' || $maxWidth < 4) {
        return $token === '' ? [] : [$token];
    }
    if (logo_ttf_line_width($fontPath, $fontSize, $token) <= $maxWidth) {
        return [$token];
    }
    $out = [];
    $len = mb_strlen($token);
    $buf = '';
    for ($i = 0; $i < $len; $i++) {
        $ch = mb_substr($token, $i, 1);
        $trial = $buf . $ch;
        if ($buf !== '' && logo_ttf_line_width($fontPath, $fontSize, $trial) > $maxWidth) {
            $out[] = $buf;
            $buf = $ch;
        } else {
            $buf = $trial;
        }
    }
    if ($buf !== '') {
        $out[] = $buf;
    }

    return $out !== [] ? $out : [$token];
}

/**
 * Word-wrap one paragraph to a maximum pixel width (TTF).
 *
 * @return list<string>
 */
function logo_wrap_paragraph(string $paragraph, string $fontPath, float $fontSize, int $maxWidth): array {
    $paragraph = trim($paragraph);
    if ($paragraph === '') {
        return [];
    }
    $words = preg_split('/\s+/u', $paragraph, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $lines = [];
    $current = '';
    foreach ($words as $w) {
        $chunks = logo_hard_break_token($w, $fontPath, $fontSize, $maxWidth);
        foreach ($chunks as $chunk) {
            $trial = $current === '' ? $chunk : $current . ' ' . $chunk;
            if (logo_ttf_line_width($fontPath, $fontSize, $trial) <= $maxWidth) {
                $current = $trial;
            } else {
                if ($current !== '') {
                    $lines[] = $current;
                }
                $current = $chunk;
            }
        }
    }
    if ($current !== '') {
        $lines[] = $current;
    }

    return $lines;
}

/**
 * Build display lines from user text: explicit newlines + soft wrap per paragraph.
 *
 * @return list<string>
 */
function logo_build_wrapped_lines(string $displayText, string $fontPath, float $fontSize, int $maxWidth): array {
    $parts = preg_split("/\r\n|\n|\r/", $displayText);
    $all = [];
    $first = true;
    foreach ($parts as $part) {
        if (!$first && $part === '' && $all !== []) {
            $all[] = '';
        }
        $first = false;
        if ($part === '') {
            continue;
        }
        $wrapped = logo_wrap_paragraph($part, $fontPath, $fontSize, $maxWidth);
        foreach ($wrapped as $ln) {
            $all[] = $ln;
        }
    }

    return $all;
}

/**
 * Split on line breaks only — no word-wrapping (used when Autofit is off).
 *
 * @return list<string>
 */
function logo_split_explicit_lines_only(string $displayText): array {
    $parts = preg_split("/\r\n|\n|\r/", $displayText);
    $all = [];
    $first = true;
    foreach ($parts as $part) {
        if (!$first && $part === '' && $all !== []) {
            $all[] = '';
        }
        $first = false;
        if ($part === '') {
            continue;
        }
        $all[] = $part;
    }

    return $all;
}

/**
 * @param list<string> $lines
 * @return array{w:int,h:int,lineH:int,gap:int}
 */
function logo_measure_text_block(string $fontPath, float $fontSize, array $lines): array {
    $lineH = logo_ttf_line_height($fontPath, $fontSize);
    $gap = max(2, (int) round($fontSize * 0.12));
    $maxW = 0;
    foreach ($lines as $ln) {
        $draw = $ln === '' ? ' ' : $ln;
        $maxW = max($maxW, logo_ttf_line_width($fontPath, $fontSize, $draw));
    }
    $n = count($lines);
    $totalH = $n === 0 ? 0 : $n * $lineH + ($n - 1) * $gap;

    return ['w' => $maxW, 'h' => $totalH, 'lineH' => $lineH, 'gap' => $gap];
}

/**
 * Largest font size (within [12, $maxSize]) so wrapped text fits the inner box.
 */
function logo_autofit_font_size(
    string $displayText,
    string $fontPath,
    int $maxSize,
    int $maxTextW,
    int $maxTextH
): int {
    $maxSize = max(12, min(400, $maxSize));
    if ($maxTextW < 8 || $maxTextH < 8) {
        return 12;
    }
    $low = 12;
    $high = $maxSize;
    $best = 12;
    while ($low <= $high) {
        $mid = intdiv($low + $high, 2);
        $lines = logo_build_wrapped_lines($displayText, $fontPath, (float) $mid, $maxTextW);
        $m = logo_measure_text_block($fontPath, (float) $mid, $lines);
        if ($m['h'] <= $maxTextH && $m['w'] <= $maxTextW) {
            $best = $mid;
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }

    return $best;
}

/**
 * Draw centered, multi-line TTF text with optional pixel offsets.
 *
 * @param resource|\GdImage $image
 * @param list<string> $lines
 */
function logo_draw_ttf_text_block(
    $image,
    string $fontPath,
    float $fontSize,
    array $lines,
    int $canvasW,
    int $canvasH,
    int $fontColor,
    int $offsetX,
    int $offsetY
): void {
    if ($lines === []) {
        return;
    }
    $m = logo_measure_text_block($fontPath, $fontSize, $lines);
    $lineH = $m['lineH'];
    $gap = $m['gap'];
    $totalH = $m['h'];
    $top = (int) floor(($canvasH - $totalH) / 2) + $offsetY;
    $yCursor = $top;

    foreach ($lines as $line) {
        $draw = $line === '' ? ' ' : $line;
        $bbox = imagettfbbox($fontSize, 0, $fontPath, $draw);
        if ($bbox === false) {
            continue;
        }
        $ymin = (int) min($bbox[1], $bbox[3], $bbox[5], $bbox[7]);
        $baselineY = $yCursor - $ymin;
        $w = logo_ttf_line_width($fontPath, $fontSize, $draw);
        $x = (int) floor(($canvasW - $w) / 2) + $offsetX;
        imagettftext($image, $fontSize, 0, $x, $baselineY, $fontColor, $fontPath, $draw);
        $yCursor += $lineH + $gap;
    }
}

/**
 * Draw TTF text with a vertical gradient (top = rgbStart, bottom = rgbEnd) using a white-on-black mask.
 *
 * @param resource|\GdImage $image
 * @param list<string> $lines
 * @param array{0:int,1:int,2:int} $rgbStart
 * @param array{0:int,1:int,2:int} $rgbEnd
 * @param float $gradientStrength 0–100; scales how far the fill moves toward the end color (0 = solid start color, 100 = full top-to-bottom blend)
 */
function logo_draw_ttf_text_block_gradient(
    $image,
    string $fontPath,
    float $fontSize,
    array $lines,
    int $canvasW,
    int $canvasH,
    array $rgbStart,
    array $rgbEnd,
    int $offsetX,
    int $offsetY,
    float $gradientStrength = 100.0
): void {
    if ($lines === []) {
        return;
    }

    $tmp = imagecreatetruecolor($canvasW, $canvasH);
    if ($tmp === false) {
        return;
    }
    imagealphablending($tmp, true);
    $black = imagecolorallocate($tmp, 0, 0, 0);
    if ($black === false) {
        return;
    }
    imagefilledrectangle($tmp, 0, 0, $canvasW, $canvasH, $black);
    $white = imagecolorallocate($tmp, 255, 255, 255);
    if ($white === false) {
        return;
    }
    logo_draw_ttf_text_block($tmp, $fontPath, $fontSize, $lines, $canvasW, $canvasH, $white, $offsetX, $offsetY);

    $s = max(0.0, min(100.0, $gradientStrength)) / 100.0;
    $colCache = [];
    for ($y = 0; $y < $canvasH; $y++) {
        $t = $canvasH > 1 ? $y / ($canvasH - 1) : 0;
        $tEff = $t * $s;
        $gr = (int) round($rgbStart[0] + ($rgbEnd[0] - $rgbStart[0]) * $tEff);
        $gg = (int) round($rgbStart[1] + ($rgbEnd[1] - $rgbStart[1]) * $tEff);
        $gb = (int) round($rgbStart[2] + ($rgbEnd[2] - $rgbStart[2]) * $tEff);
        for ($x = 0; $x < $canvasW; $x++) {
            $ci = imagecolorat($tmp, $x, $y);
            $mr = ($ci >> 16) & 0xFF;
            if ($mr < 1) {
                continue;
            }
            $m = $mr / 255.0;
            $base = imagecolorat($image, $x, $y);
            $br = ($base >> 16) & 0xFF;
            $bgc = ($base >> 8) & 0xFF;
            $bb = $base & 0xFF;
            $nr = (int) round($br * (1.0 - $m) + $gr * $m);
            $ng = (int) round($bgc * (1.0 - $m) + $gg * $m);
            $nb = (int) round($bb * (1.0 - $m) + $gb * $m);
            $k = ($nr << 16) | ($ng << 8) | $nb;
            if (!isset($colCache[$k])) {
                $colCache[$k] = imagecolorallocate($image, $nr, $ng, $nb);
            }
            /** @var int $ciOut */
            $ciOut = $colCache[$k];
            if ($ciOut === false) {
                continue;
            }
            imagesetpixel($image, $x, $y, $ciOut);
        }
    }
}

function logo_draw_background($image, int $width, int $height, string $style, array $bgRgb, array $accentRgb, float $gradientStrength = 100.0): void {
    if ($style === 'gradient') {
        $s = max(0.0, min(100.0, $gradientStrength)) / 100.0;
        for ($y = 0; $y < $height; $y++) {
            $t = $height > 1 ? ($y / ($height - 1)) : 0;
            $tEff = $t * $s;
            $r = (int) round($bgRgb[0] + ($accentRgb[0] - $bgRgb[0]) * $tEff);
            $g = (int) round($bgRgb[1] + ($accentRgb[1] - $bgRgb[1]) * $tEff);
            $b = (int) round($bgRgb[2] + ($accentRgb[2] - $bgRgb[2]) * $tEff);
            $line = imagecolorallocate($image, $r, $g, $b);
            imageline($image, 0, $y, $width, $y, $line);
        }
        return;
    }

    $bg = imagecolorallocate($image, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
    imagefilledrectangle($image, 0, 0, $width, $height, $bg);
}

/**
 * Handle logo generator requests.
 *
 * @param array $req Request array containing logo configuration options
 * @return string HTML preview with download link
 */
function handle_logo_generate(array $req): string {
    if (!extension_loaded('gd')) {
        return formatOutput("GD extension is required for logo generation.", type: "danger");
    }

    $text = (string) req_get($req, 'logo_text', 'Rand');
    $text = str_replace(["\r\n", "\r"], "\n", $text);
    $text = trim($text);
    if ($text === '') {
        $text = 'Rand';
    }
    $text = mb_substr($text, 0, 500);

    $width = max(128, min(1600, req_int($req, 'logo_width', 512)));
    $height = max(128, min(1600, req_int($req, 'logo_height', 512)));
    $fontSizeReq = max(12, min(400, req_int($req, 'logo_font_size', 96)));
    $shape = (string) req_get($req, 'logo_shape', 'rounded');
    $style = (string) req_get($req, 'logo_style', 'gradient');
    $textStyle = (string) req_get($req, 'logo_text_style', 'solid');
    if (!in_array($textStyle, ['solid', 'gradient'], true)) {
        $textStyle = 'solid';
    }
    $uppercase = req_bool($req, 'logo_uppercase');
    $useInitials = req_bool($req, 'logo_initials');
    $border = max(0, min(24, req_int($req, 'logo_border', 0)));
    $fontFile = (string) req_get($req, 'logo_font', '');
    $autofit = req_bool($req, 'logo_autofit');
    $format = strtolower((string) req_get($req, 'logo_format', 'png'));
    if (!in_array($format, ['png', 'jpeg', 'webp'], true)) {
        $format = 'png';
    }
    $quality = max(60, min(95, req_int($req, 'logo_jpeg_quality', 90)));

    $offsetMax = 400;
    $offsetX = max(-$offsetMax, min($offsetMax, req_int($req, 'logo_text_offset_x', 0)));
    $offsetY = max(-$offsetMax, min($offsetMax, req_int($req, 'logo_text_offset_y', 0)));

    $displayText = $uppercase ? mb_strtoupper($text) : $text;
    if ($useInitials) {
        $forInitials = preg_replace('/\s+/u', ' ', trim(str_replace("\n", ' ', $displayText)));
        $parts = preg_split('/\s+/u', $forInitials, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $initials = '';
        foreach ($parts as $part) {
            if ($part !== '') {
                $initials .= mb_substr($part, 0, 1);
            }
        }
        $displayText = $initials !== '' ? mb_substr($initials, 0, 4) : mb_substr(preg_replace('/\s+/u', '', $forInitials), 0, 3);
    }

    $bgGradStrength = max(0, min(100, req_int($req, 'logo_bg_gradient_strength', 100)));
    $textGradStrength = max(0, min(100, req_int($req, 'logo_text_gradient_strength', 100)));

    $bgRgb = logo_hex_to_rgb((string) req_get($req, 'logo_bg_color', '#000000'));
    $accentRgb = logo_hex_to_rgb((string) req_get($req, 'logo_accent_color', '#1d4ed8'));
    $textRgb = logo_hex_to_rgb((string) req_get($req, 'logo_text_color', '#ffffff'), '#ffffff');
    $textAccentRgb = logo_hex_to_rgb((string) req_get($req, 'logo_text_accent_color', '#94a3b8'), '#94a3b8');
    $borderRgb = logo_hex_to_rgb((string) req_get($req, 'logo_border_color', '#ffffff'), '#ffffff');

    $image = imagecreatetruecolor($width, $height);
    imagealphablending($image, true);
    imagesavealpha($image, true);

    logo_draw_background($image, $width, $height, $style, $bgRgb, $accentRgb, (float) $bgGradStrength);

    // imagecopymerge + white mask incorrectly painted the interior white; copy pixels only inside the shape.
    if ($shape === 'circle' || $shape === 'rounded') {
        $image = logo_apply_shape_alpha_mask($image, $shape, $width, $height);
    }

    if ($border > 0) {
        $borderColor = imagecolorallocate($image, $borderRgb[0], $borderRgb[1], $borderRgb[2]);
        for ($i = 0; $i < $border; $i++) {
            imagerectangle($image, $i, $i, $width - 1 - $i, $height - 1 - $i, $borderColor);
        }
    }

    $fontColor = imagecolorallocate($image, $textRgb[0], $textRgb[1], $textRgb[2]);
    $fontPath = logo_pick_font($fontFile);
    $padding = max(8, (int) round(min($width, $height) * 0.06));
    $maxTextW = max(8, $width - 2 * $border - 2 * $padding);
    $maxTextH = max(8, $height - 2 * $border - 2 * $padding);

    if ($fontPath !== null && function_exists('imagettfbbox') && function_exists('imagettftext')) {
        $fontSize = (float) $fontSizeReq;
        if ($autofit) {
            $fontSize = (float) logo_autofit_font_size($displayText, $fontPath, $fontSizeReq, $maxTextW, $maxTextH);
            $lines = logo_build_wrapped_lines($displayText, $fontPath, $fontSize, $maxTextW);
        } else {
            $lines = logo_split_explicit_lines_only($displayText);
        }
        if ($lines === []) {
            $lines = [' '];
        }
        if ($textStyle === 'gradient') {
            logo_draw_ttf_text_block_gradient(
                $image,
                $fontPath,
                $fontSize,
                $lines,
                $width,
                $height,
                $textRgb,
                $textAccentRgb,
                $offsetX,
                $offsetY,
                (float) $textGradStrength
            );
        } else {
            logo_draw_ttf_text_block($image, $fontPath, $fontSize, $lines, $width, $height, $fontColor, $offsetX, $offsetY);
        }
    } else {
        $font = 5;
        $line = preg_replace('/\s+/u', ' ', trim(str_replace("\n", ' ', $displayText)));
        $textWidth = imagefontwidth($font) * strlen($line);
        $textHeight = imagefontheight($font);
        $x = (int) floor(($width - $textWidth) / 2) + $offsetX;
        $y = (int) floor(($height - $textHeight) / 2) + $offsetY;
        imagestring($image, $font, $x, $y, $line, $fontColor);
    }

    $encoded = logo_build_raster_data_uri($image, $format, $quality, $bgRgb, $width, $height);

    $dataUri = $encoded['data_uri'];
    $ext = $encoded['ext'];
    $dlLabel = strtoupper($ext === 'jpg' ? 'JPEG' : $ext);

    $safeDataUri = htmlspecialchars($dataUri, ENT_QUOTES, 'UTF-8');
    $altLine = preg_replace('/\s+/u', ' ', trim(str_replace("\n", ' ', $displayText)));
    $safeAlt = htmlspecialchars(mb_substr($altLine, 0, 120), ENT_QUOTES, 'UTF-8');
    $filenameSeed = preg_split("/\r\n|\n|\r/", $displayText)[0] ?? 'logo';
    $filenameSeed = preg_replace('/\s+/u', ' ', trim($filenameSeed));
    $filenameBase = preg_replace('/[^a-zA-Z0-9_-]+/', '-', strtolower($filenameSeed)) ?: 'logo';
    $filename = $filenameBase . '.' . $ext;

    $output = "<div style='text-align:center; padding:12px;'>";
    $output .= "<img src='{$safeDataUri}' alt='{$safeAlt}' style='max-width:100%; height:auto; border-radius:8px; border:1px solid #334155;' />";
    $output .= "<div style='margin-top:12px;'>";
    $output .= "<a class='btn btn-primary btn-sm' href='{$safeDataUri}' download='" . htmlspecialchars($filename, ENT_QUOTES, 'UTF-8') . "'>" . icon('download') . " Download {$dlLabel}</a>";
    $output .= "</div>";
    $output .= "</div>";

    return $output;
}

/**
 * Handle QR code generation requests
 *
 * Generates QR codes locally using the bundled QR library so the module
 * does not depend on a third-party API.
 *
 * @param array $req Request array containing: 'qrcode', 'size', 'ecc', 'margin', 'fg', 'bg'
 * @return string Formatted HTML with QR code image and download option
 */
function handle_qrcode(array $req): string {
    $data = trim(req_get($req, 'qrcode', ''));

    if ($data === '') {
        return formatOutput("Input data is required to generate a QR code.", type: "danger");
    }

    if (strlen($data) > 4000) {
        return formatOutput("Input data is too long. Maximum 4000 characters allowed.", type: "danger");
    }

    $size = req_int($req, 'size', 300);
    if (!in_array($size, [200, 300, 400, 500], true)) {
        $size = 300;
    }

    $ecc = strtoupper(req_get($req, 'ecc', 'M'));
    if (!in_array($ecc, ['L', 'M', 'Q', 'H'], true)) {
        $ecc = 'M';
    }

    $margin = req_int($req, 'margin', 4);
    $margin = max(0, min(10, $margin));

    $foreground = qrcode_normalize_hex(req_get($req, 'fg', '#000000'), '#000000');
    $background = qrcode_normalize_hex(req_get($req, 'bg', '#ffffff'), '#ffffff');

    try {
        $png = qrcode_generate_png($data, $size, $ecc, $margin, $foreground, $background);
    } catch (Throwable) {
        return formatOutput("Unable to generate the QR code locally right now.", type: "danger");
    }

    $qrDataUri = qrcode_png_data_uri($png);
    $escapedData = htmlspecialchars($data, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $escapedQrDataUri = htmlspecialchars($qrDataUri, ENT_QUOTES, 'UTF-8');

    $output = "<div style='text-align: center; padding: 20px;'>";
    $output .= "<img src='{$escapedQrDataUri}' alt='QR Code' width='{$size}' height='{$size}' style='max-width: 100%; height: auto; border: 2px solid #495057; border-radius: 0.5rem; background: {$background}; padding: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);' />";
    $output .= "<div style='margin-top: 20px; display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;'>";
    $output .= "<a href='{$escapedQrDataUri}' download='qrcode.png' class='btn btn-primary'>";
    $output .= icon('download') . " Download PNG";
    $output .= "</a>";
    $output .= "</div>";
    $output .= "<div style='margin-top: 20px; text-align: left; padding: 15px; background: rgba(255,255,255,0.04); border-radius: 0.5rem; border: 1px solid #495057;'>";
    $output .= "<div style='margin-bottom: 10px;'><strong>Encoded Data</strong></div>";
    $output .= "<code style='display: block; word-break: break-all; white-space: pre-wrap;'>{$escapedData}</code>";
    $output .= "<div style='margin-top: 15px; color: #adb5bd;'>";
    $output .= "<strong>Settings:</strong> {$size}x{$size}px, ECC {$ecc}, margin {$margin}, foreground {$foreground}, background {$background}";
    $output .= "</div>";
    $output .= "</div>";
    $output .= "</div>";

    return $output;
}

/**
 * Build HTML for the full test string with full-match regions wrapped in a green highlight.
 *
 * @param array $allMatches Output of preg_match_all with PREG_SET_ORDER | PREG_OFFSET_CAPTURE
 */
function regex_format_test_string_with_highlights(string $testString, array $allMatches): string {
    $intervals = [];
    foreach ($allMatches as $matchSet) {
        if (!isset($matchSet[0]) || !is_array($matchSet[0])) {
            continue;
        }
        $text = $matchSet[0][0];
        $start = (int) $matchSet[0][1];
        $end = $start + strlen($text);
        if ($end < $start) {
            continue;
        }
        $intervals[] = [$start, $end];
    }
    if ($intervals === []) {
        return htmlspecialchars($testString, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    usort($intervals, static fn(array $a, array $b): int => $a[0] <=> $b[0]);
    $merged = [];
    foreach ($intervals as [$s, $e]) {
        if ($merged === []) {
            $merged[] = [$s, $e];
            continue;
        }
        $last = count($merged) - 1;
        [$ls, $le] = $merged[$last];
        if ($s <= $le) {
            $merged[$last] = [$ls, max($le, $e)];
        } else {
            $merged[] = [$s, $e];
        }
    }

    $esc = static fn(string $chunk): string => htmlspecialchars($chunk, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $hlOpen = '<span style="background-color: rgba(74, 222, 128, 0.45); border-radius: 2px; box-decoration-break: clone; -webkit-box-decoration-break: clone;">';
    $hlClose = '</span>';
    $zeroWidthMarker = '<span style="display:inline-block;width:0;height:1em;vertical-align:bottom;border-left:2px solid rgba(74,222,128,0.95);" title="Zero-width match"></span>';

    $len = strlen($testString);
    $html = '';
    $pos = 0;
    foreach ($merged as [$s, $e]) {
        $s = max(0, min($s, $len));
        $e = max(0, min($e, $len));
        if ($s < $pos) {
            continue;
        }
        if ($s > $pos) {
            $html .= $esc(substr($testString, $pos, $s - $pos));
        }
        if ($e > $s) {
            $html .= $hlOpen . $esc(substr($testString, $s, $e - $s)) . $hlClose;
        } else {
            $html .= $hlOpen . $zeroWidthMarker . $hlClose;
        }
        $pos = $e;
    }
    if ($pos < $len) {
        $html .= $esc(substr($testString, $pos));
    }

    return $html;
}

/**
 * Handle regex testing requests
 *
 * Tests regular expressions against input text, showing matches, groups,
 * and optional replacements. Supports common regex flags.
 *
 * @param array $req Request array containing: 'pattern', 'teststring', 'replacement', flags
 * @return string Formatted HTML with regex test results
 */
function handle_regex(array $req): string {
    // Get and validate input
    $pattern = req_get($req, 'pattern', '');
    $testString = req_get($req, 'teststring', '');
    $replacement = req_get($req, 'replacement', '');
    
    if (empty($pattern)) {
        return formatOutput("Regular expression pattern is required.", type: "danger");
    }
    
    if (empty($testString)) {
        return formatOutput("Test string is required.", type: "danger");
    }
    
    // Validate pattern length
    if (strlen($pattern) > 5000) {
        return formatOutput("Pattern is too long. Maximum 5000 characters allowed.", type: "danger");
    }
    
    // Validate test string length
    if (strlen($testString) > 100000) {
        return formatOutput("Test string is too long. Maximum 100,000 characters allowed.", type: "danger");
    }
    
    // Build regex flags
    $flags = '';
    if (req_bool($req, 'caseless')) {
        $flags .= 'i';
    }
    if (req_bool($req, 'multiline')) {
        $flags .= 'm';
    }
    // Global (g): list and replace every match; off = only the first one (JavaScript-style).
    $global = req_bool($req, 'global');
    
    // Remove delimiters if present (e.g., /pattern/ or #pattern#)
    $pattern = trim($pattern);
    $delimiter = '';
    if (preg_match('/^([^\w\s\\\\])(.*)\\1([gimsxADSUXu]*)$/', $pattern, $matches)) {
        $delimiter = $matches[1];
        $pattern = $matches[2];
        // Merge flags if provided in pattern
        if (!empty($matches[3])) {
            $global = $global || str_contains($matches[3], 'g');
            $existingFlags = str_replace('g', '', $matches[3]); // PCRE has no g flag: handled by $global
            $flags = implode('', array_unique(str_split($flags . $existingFlags)));
        }
    }
    
    // Add flags to pattern (PHP style: add flags at the end)
    $delim = $delimiter ?: '/';
    // Escape delimiter in pattern if it matches
    // Escape delimiter characters that are not escaped yet (e.g. a bare "a/b").
    $pattern = preg_replace('/(?<!\\\\)' . preg_quote($delim, '/') . '/', '\\\\' . $delim, $pattern);
    $fullPattern = $delim . $pattern . $delim . $flags;
    
    $output = "<div style='font-family: monospace;'>";
    
    // Test the regex
    $matchCount = 0;
    $allMatches = [];
    
    try {
        // Use preg_match_all for global matching (always get all matches)
        $matchCount = preg_match_all($fullPattern, $testString, $allMatches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        
        if ($matchCount === false) {
            // Invalid regex
            $error = error_get_last();
            return formatOutput("Invalid regular expression pattern. Error: " . htmlspecialchars($error['message'] ?? 'Unknown error'), type: "danger");
        }
        if (!$global && $matchCount > 1) {
            $allMatches = array_slice($allMatches, 0, 1);
            $matchCount = 1;
        }
        
        // Display results
        $output .= "<div style='margin-bottom: 20px; padding: 15px; background: rgba(32, 201, 151, 0.1); border-radius: 0.5rem; border-left: 4px solid #20c997;'>";
        $output .= "<strong>" . icon('circle-check', 1, '#20c997') . " Pattern Valid</strong><br>";
        $output .= "<code style='word-break: break-all;'>" . htmlspecialchars($fullPattern) . "</code><br>";
        $output .= "<strong>Matches Found:</strong> " . ($matchCount > 0 ? "<span style='color: #20c997; font-weight: bold;'>{$matchCount}</span>" : "<span style='color: #dc3545;'>0</span>");
        $output .= "</div>";
        
        if ($matchCount > 0) {
            $output .= "<div style='margin-bottom: 20px;'>";
            $output .= "<h5 style='margin-bottom: 10px;'>Full test string (matches highlighted)</h5>";
            $output .= "<div style='padding: 10px; background: #0f172a; color: #e9ecef; border-radius: 0.25rem; white-space: pre-wrap; word-break: break-word; line-height: 1.5;'>";
            $output .= regex_format_test_string_with_highlights($testString, $allMatches);
            $output .= "</div>";
            $output .= "</div>";

            // Display matches
            $output .= "<div style='margin-bottom: 20px;'>";
            $output .= "<h5 style='margin-bottom: 15px;'>Match Details:</h5>";
            
            foreach ($allMatches as $matchIndex => $matchSet) {
                $output .= "<div style='margin-bottom: 15px; padding: 15px; background: rgba(13, 110, 253, 0.1); border-radius: 0.5rem; border-left: 4px solid #0d6efd;'>";
                $output .= "<strong>Match #" . ($matchIndex + 1) . ":</strong><br>";
                
                if (isset($matchSet[0]) && is_array($matchSet[0])) {
                    $fullMatch = $matchSet[0][0];
                    $offset = $matchSet[0][1];
                    $output .= "<div style='margin: 10px 0; padding: 10px; background: #0f172a; color: #e9ecef; border-radius: 0.25rem;'>";
                    $output .= "<strong>Full Match:</strong> <code style='color: #51cf66;'>" . htmlspecialchars($fullMatch) . "</code><br>";
                    $output .= "<strong>Position:</strong> {$offset}";
                    $output .= "</div>";
                }
                
                // Display capture groups
                if (count($matchSet) > 1) {
                    $output .= "<strong>Capture Groups:</strong><br>";
                    for ($i = 1; $i < count($matchSet); $i++) {
                        if (isset($matchSet[$i]) && is_array($matchSet[$i])) {
                            $group = $matchSet[$i][0];
                            $groupOffset = $matchSet[$i][1];
                            $output .= "<div style='margin: 5px 0; padding: 8px; background: rgba(255,255,255,0.1); border-radius: 0.25rem;'>";
                            $output .= "<strong>Group {$i}:</strong> <code style='color: #ffc107;'>" . htmlspecialchars($group) . "</code> (position: {$groupOffset})";
                            $output .= "</div>";
                        }
                    }
                }
                
                $output .= "</div>";
            }
            
            $output .= "</div>";
            
            // Show replacement if provided
            if (!empty($replacement)) {
                try {
                    $replaced = preg_replace($fullPattern, $replacement, $testString, $global ? -1 : 1);
                    if ($replaced !== null) {
                        $output .= "<div style='margin-bottom: 20px; padding: 15px; background: rgba(255, 193, 7, 0.1); border-radius: 0.5rem; border-left: 4px solid #ffc107;'>";
                        $output .= "<h5 style='margin-bottom: 10px;'>Replacement Result:</h5>";
                        $output .= "<div style='padding: 10px; background: #0f172a; color: #e9ecef; border-radius: 0.25rem; white-space: pre-wrap; word-break: break-word;'>";
                        $output .= htmlspecialchars($replaced);
                        $output .= "</div>";
                        $output .= "</div>";
                    }
                } catch (Throwable $e) {
                    $output .= formatOutput("Error during replacement: " . htmlspecialchars($e->getMessage()), type: "warning");
                }
            }
        } else {
            $output .= "<div style='padding: 15px; background: rgba(220, 53, 69, 0.1); border-radius: 0.5rem; border-left: 4px solid #dc3545;'>";
            $output .= "<strong>" . icon('circle-x', 1, '#dc3545') . " No matches found</strong><br>";
            $output .= "The pattern does not match the test string.";
            $output .= "</div>";
        }
        
    } catch (Throwable $e) {
        return formatOutput("Error testing regex: " . htmlspecialchars($e->getMessage()), type: "danger");
    }
    
    $output .= "</div>";
    
    return $output;
}

function crontab_human_summary_block(string $summary): string {
    return '<div class="crontab-human-summary border border-primary border-opacity-25 rounded-3 px-4 py-4 mb-4 text-center bg-primary bg-opacity-10">'
        . '<p class="mb-0 fs-3 fw-semibold lh-sm">' . htmlspecialchars($summary, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>'
        . '</div>';
}

function handle_crontab(array $req): string {
    $timezone = trim((string) req_get($req, 'cron_timezone', date_default_timezone_get() ?: 'UTC'));
    $runCount = req_int($req, 'cron_run_count', 8);
    $referenceRaw = trim((string) req_get($req, 'cron_reference_time', ''));
    $allowCurrent = req_bool($req, 'cron_include_current');

    $evaluation = cron_evaluate_schedule(
        (string) req_get($req, 'cron_expression', ''),
        $timezone,
        $referenceRaw,
        $allowCurrent,
        $runCount
    );
    if (($evaluation['ok'] ?? false) !== true) {
        return formatOutput(
            htmlspecialchars((string) ($evaluation['error'] ?? 'Unable to evaluate cron expression.'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            type: "danger"
        );
    }

    if (!empty($evaluation['reboot'])) {
        $summary = (string) $evaluation['summary'];
        $referenceTime = $evaluation['reference_time'];
        $timezone = (string) $evaluation['timezone'];

        $output = '';
        $output .= "<div class='row g-3 align-items-start crontab-analysis-cols'>";
        $output .= "<div class='col-12 col-xl-6'>";
        $output .= "<div class='card border-info mb-3 mb-xl-0'><h5 class='card-header'>Schedule Summary</h5><div class='card-body'>";
        $output .= crontab_human_summary_block($summary);
        $output .= "<div class='d-flex flex-wrap gap-2 mb-3'>";
        $output .= "<span class='badge bg-info text-white'>" . icon('refresh-cw') . " One-shot at cron startup</span>";
        $output .= "<span class='badge bg-primary text-white'>" . icon('earth') . ' ' . htmlspecialchars($timezone, ENT_QUOTES, 'UTF-8') . "</span>";
        $output .= "</div>";
        $output .= "<div class='alert alert-info mb-3'><strong>@reboot</strong> is a Vixie-style crontab extension: the job runs once when the cron daemon starts (often after a system reboot), not on a repeating calendar schedule.</div>";
        $output .= "<div class='mb-3'><strong>Reference time:</strong> <code>" . htmlspecialchars($referenceTime->format('Y-m-d H:i:s T'), ENT_QUOTES, 'UTF-8') . "</code></div>";
        $output .= copyableOutput('@reboot', 'Expression');
        $output .= "</div></div>";
        $output .= "</div>";

        $output .= "<div class='col-12 col-xl-6'>";
        $output .= "<div class='card border-secondary mb-3'><h5 class='card-header'>Field Breakdown</h5><div class='card-body p-0'>";
        $output .= "<div class='table-responsive'><table class='table table-sm table-dark table-striped mb-0'><tbody>";
        $output .= "<tr><td colspan='3' class='text-muted'>"
            . htmlspecialchars('@reboot is not a five-field cron pattern; there are no minute/hour/day/month/day-of-week fields to expand.', ENT_QUOTES, 'UTF-8')
            . "</td></tr>";
        $output .= "</tbody></table></div></div>";

        $output .= "<div class='card border-success mb-0'><h5 class='card-header'>Upcoming Run Times</h5><div class='card-body p-0'>";
        $output .= "<div class='table-responsive'><table class='table table-sm table-dark table-striped mb-0'><tbody>";
        $output .= "<tr><td colspan='3' class='text-muted'>No repeating schedule — periodic next run times are not applicable.</td></tr>";
        $output .= "</tbody></table></div></div>";
        $output .= "</div>";
        $output .= "</div>";

        return $output;
    }

    $expression = (string) $evaluation['expression'];
    $parts = $evaluation['parts'];
    $normalizedExpression = (string) $evaluation['normalized_expression'];
    $summary = (string) $evaluation['summary'];
    $isDue = (bool) $evaluation['is_due'];
    $referenceTime = $evaluation['reference_time'];
    $previousRun = $evaluation['previous_run'];
    $nextRuns = $evaluation['next_runs'];
    $runCount = intval($evaluation['run_count']);
    $timezone = (string) $evaluation['timezone'];

    $fieldMap = [
        ['label' => 'Minute', 'expression' => $parts[0] ?? '*', 'field' => 'minute'],
        ['label' => 'Hour', 'expression' => $parts[1] ?? '*', 'field' => 'hour'],
        ['label' => 'Day of month', 'expression' => $parts[2] ?? '*', 'field' => 'dom'],
        ['label' => 'Month', 'expression' => $parts[3] ?? '*', 'field' => 'month'],
        ['label' => 'Day of week', 'expression' => $parts[4] ?? '*', 'field' => 'dow'],
    ];

    $fieldRows = '';
    foreach ($fieldMap as $field) {
        $fieldRows .= '<tr>'
            . '<td><code>' . htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8') . '</code></td>'
            . '<td><code>' . htmlspecialchars($field['expression'], ENT_QUOTES, 'UTF-8') . '</code></td>'
            . '<td>' . htmlspecialchars(cron_describe_field((string) $field['expression'], (string) $field['field']), ENT_QUOTES, 'UTF-8') . '</td>'
            . '</tr>';
    }

    $nextRunRows = '';
    foreach ($nextRuns as $index => $date) {
        $nextRunRows .= '<tr>'
            . '<td>' . ($index + 1) . '</td>'
            . '<td><code>' . htmlspecialchars($date->format('Y-m-d H:i:s T'), ENT_QUOTES, 'UTF-8') . '</code></td>'
            . '<td>' . htmlspecialchars($date->format('D, j M Y'), ENT_QUOTES, 'UTF-8') . '</td>'
            . '</tr>';
    }

    $dueBadge = $isDue
        ? "<span class='badge bg-success text-white'>" . icon('circle-check') . " Due at reference time</span>"
        : "<span class='badge bg-secondary text-white'>" . icon('clock') . " Not due at reference time</span>";

    $macroNotice = '';
    if (str_starts_with($expression, '@') && $normalizedExpression !== $expression) {
        $macroNotice = "<div class='alert alert-info mb-3'><strong>Macro expanded:</strong> <code>"
            . htmlspecialchars($expression, ENT_QUOTES, 'UTF-8')
            . "</code> becomes <code>"
            . htmlspecialchars($normalizedExpression, ENT_QUOTES, 'UTF-8')
            . "</code>.</div>";
    }

    $orSemanticsNotice = '';
    if (!cron_is_wildcard($parts[2] ?? '*') && !cron_is_wildcard($parts[4] ?? '*')) {
        $orSemanticsNotice = "<div class='alert alert-warning mb-0'><strong>Day-of-month vs day-of-week:</strong> standard cron treats these as an <strong>OR</strong> match, so the schedule runs when either field matches.</div>";
    }

    $output = '';
    $output .= "<div class='row g-3 align-items-start crontab-analysis-cols'>";
    $output .= "<div class='col-12 col-xl-6'>";
    $output .= "<div class='card border-info mb-3 mb-xl-0'><h5 class='card-header'>Schedule Summary</h5><div class='card-body'>";
    $output .= crontab_human_summary_block($summary);
    $output .= "<div class='d-flex flex-wrap gap-2 mb-3'>{$dueBadge}";
    $output .= "<span class='badge bg-primary text-white'>" . icon('earth') . ' ' . htmlspecialchars($timezone, ENT_QUOTES, 'UTF-8') . "</span>";
    $output .= "<span class='badge bg-dark text-white'>" . icon('list-ordered') . ' ' . intval($runCount) . " future runs</span>";
    $output .= "</div>";
    $output .= $macroNotice;
    $output .= "<div class='mb-3'><strong>Reference time:</strong> <code>" . htmlspecialchars($referenceTime->format('Y-m-d H:i:s T'), ENT_QUOTES, 'UTF-8') . "</code></div>";
    $output .= "<div class='mb-3'><strong>Previous matching run:</strong> <code>" . htmlspecialchars($previousRun->format('Y-m-d H:i:s T'), ENT_QUOTES, 'UTF-8') . "</code></div>";
    $output .= copyableOutput($normalizedExpression, 'Normalized expression');
    $output .= "</div></div>";
    $output .= "</div>";

    $output .= "<div class='col-12 col-xl-6'>";
    $output .= "<div class='card border-secondary mb-3'><h5 class='card-header'>Field Breakdown</h5><div class='card-body p-0'>";
    $output .= "<div class='table-responsive'><table class='table table-sm table-dark table-striped mb-0'><thead><tr><th>Field</th><th>Value</th><th>Meaning</th></tr></thead><tbody>{$fieldRows}</tbody></table></div>";
    $output .= "</div></div>";

    $output .= "<div class='card border-success mb-3 mb-xl-0'><h5 class='card-header'>Upcoming Run Times</h5><div class='card-body p-0'>";
    $output .= "<div class='table-responsive'><table class='table table-sm table-dark table-striped mb-0'><thead><tr><th>#</th><th>Date/Time</th><th>Day</th></tr></thead><tbody>{$nextRunRows}</tbody></table></div>";
    $output .= "</div></div>";

    if ($orSemanticsNotice !== '') {
        $output .= $orSemanticsNotice;
    }
    $output .= "</div>";
    $output .= "</div>";

    return $output;
}

function shellcheck_level_badge_html(string $level): string {
    $level = strtolower(trim($level));
    return match ($level) {
        'error' => "<span class='badge bg-danger text-white'>error</span>",
        'warning' => "<span class='badge bg-warning text-dark'>warning</span>",
        'style' => "<span class='badge bg-info text-dark'>style</span>",
        default => "<span class='badge bg-secondary text-white'>" . htmlspecialchars($level !== '' ? $level : 'info', ENT_QUOTES, 'UTF-8') . "</span>",
    };
}

function shellcheck_excerpt_html(array $lines, array $comment): string {
    $lineNumber = max(1, intval($comment['line'] ?? 1));
    $column = max(1, intval($comment['column'] ?? 1));
    $endColumn = max($column, intval($comment['endColumn'] ?? $column + 1));

    $line = $lines[$lineNumber - 1] ?? '';
    $line = str_replace("\t", '    ', $line);
    $pointer = str_repeat(' ', max(0, $column - 1)) . str_repeat('^', max(1, $endColumn - $column));

    return "<pre style='margin: 0; background: #0f172a; color: #e9ecef; padding: 12px; border-radius: 0.5rem; overflow-x: auto;'><code>"
        . htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        . "\n"
        . htmlspecialchars($pointer, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        . "</code></pre>";
}

function handle_shellcheck(array $req): string {
    $script = (string) req_get($req, 'shellcheck_script', '');
    // CRLF / Mac CR: shellcheck SC1017 otherwise; normalize like tr -d '\r'
    $script = str_replace("\r", '', $script);
    if (trim($script) === '') {
        return formatOutput("Shell script input is required.", type: "danger");
    }
    if (strlen($script) > 200000) {
        return formatOutput("Shell script input is too large. Maximum 200,000 characters allowed.", type: "danger");
    }

    $severity = strtolower(trim((string) req_get($req, 'shellcheck_severity', 'info')));
    $allowedSeverities = ['style', 'info', 'warning', 'error'];
    if (!in_array($severity, $allowedSeverities, true)) {
        return formatOutput("Invalid severity selected.", type: "danger");
    }

    $shell = strtolower(trim((string) req_get($req, 'shellcheck_shell', 'auto')));
    $allowedShells = ['auto', 'bash', 'sh', 'dash', 'ksh'];
    if (!in_array($shell, $allowedShells, true)) {
        return formatOutput("Invalid shell dialect selected.", type: "danger");
    }

    $filenameInput = trim((string) req_get($req, 'shellcheck_filename', 'snippet.sh'));
    if (strlen($filenameInput) > 180) {
        return formatOutput("Filename hint is too long. Maximum 180 characters allowed.", type: "danger");
    }
    $displayFilename = basename(str_replace('\\', '/', $filenameInput));
    $displayFilename = preg_replace('/[^A-Za-z0-9._-]+/', '-', $displayFilename ?? '') ?: 'snippet.sh';

    $shellcheckPath = cli_find_binary('shellcheck');
    if ($shellcheckPath === '') {
        return formatOutput("shellcheck is not available on this host.", type: "danger");
    }

    $tempBase = tempnam(sys_get_temp_dir(), 'shellcheck_');
    if ($tempBase === false) {
        return formatOutput("Unable to create a temporary file for linting.", type: "danger");
    }

    $extension = pathinfo($displayFilename, PATHINFO_EXTENSION);
    $suffix = $extension !== '' ? '.' . $extension : ($shell === 'bash' ? '.bash' : '.sh');
    $tempPath = $tempBase . $suffix;
    if (!@rename($tempBase, $tempPath)) {
        $tempPath = $tempBase;
    }

    if (@file_put_contents($tempPath, $script) === false) {
        @unlink($tempPath);
        return formatOutput("Unable to write temporary shell script for linting.", type: "danger");
    }

    $command = [
        $shellcheckPath,
        '--format=json1',
        '--severity=' . $severity,
    ];
    if ($shell !== 'auto') {
        $command[] = '--shell=' . $shell;
    }
    $command[] = $tempPath;

    $result = cli_run_command($command);

    if (($result['ok'] ?? false) !== true) {
        @unlink($tempPath);
        return formatOutput((string) ($result['error'] ?? 'Unable to run shellcheck.'), type: "danger");
    }

    $exitCode = intval($result['exit_code'] ?? 1);
    $stdout = trim((string) ($result['stdout'] ?? ''));
    $stderr = trim((string) ($result['stderr'] ?? ''));

    if (!in_array($exitCode, [0, 1], true)) {
        @unlink($tempPath);
        $message = $stderr !== '' ? $stderr : ($stdout !== '' ? $stdout : 'shellcheck returned an unexpected error.');
        return formatOutput(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), type: "danger");
    }

    $decoded = $stdout !== '' ? json_decode($stdout, true) : ['comments' => []];
    if (!is_array($decoded)) {
        @unlink($tempPath);
        return formatOutput("shellcheck produced unreadable output.", type: "danger");
    }

    $shellArgs = ['--severity=' . $severity];
    if ($shell !== 'auto') {
        $shellArgs[] = '--shell=' . $shell;
    }
    $fixedScript = shellcheck_apply_autofix($tempPath, $shellcheckPath, $shellArgs);
    @unlink($tempPath);

    $comments = $decoded['comments'] ?? [];
    if (!is_array($comments)) {
        $comments = [];
    }

    $counts = ['error' => 0, 'warning' => 0, 'info' => 0, 'style' => 0];
    foreach ($comments as $comment) {
        $level = strtolower((string) ($comment['level'] ?? 'info'));
        if (!isset($counts[$level])) {
            $counts[$level] = 0;
        }
        $counts[$level]++;
    }

    $lines = preg_split("/\r\n|\r|\n/", $script);
    if (!is_array($lines)) {
        $lines = [];
    }

    $output = '';
    $output .= "<div class='card border-info mb-3'><h5 class='card-header'>ShellCheck Summary</h5><div class='card-body'>";
    $output .= "<div class='d-flex flex-wrap gap-2 mb-3'>";
    $output .= "<span class='badge bg-primary text-white'>" . icon('terminal') . ' ' . htmlspecialchars($displayFilename, ENT_QUOTES, 'UTF-8') . "</span>";
    $output .= "<span class='badge bg-dark text-white'>" . icon('funnel') . ' min severity: ' . htmlspecialchars($severity, ENT_QUOTES, 'UTF-8') . "</span>";
    $output .= "<span class='badge bg-secondary text-white'>" . icon('cpu') . ' shell: ' . htmlspecialchars($shell === 'auto' ? 'auto' : $shell, ENT_QUOTES, 'UTF-8') . "</span>";
    $output .= "<span class='badge bg-success text-white'>" . icon('circle-check') . ' binary: ' . htmlspecialchars($shellcheckPath, ENT_QUOTES, 'UTF-8') . "</span>";
    $output .= "</div>";
    $output .= "<div class='d-flex flex-wrap gap-2'>";
    foreach (['error', 'warning', 'info', 'style'] as $level) {
        $badgeClass = match ($level) {
            'error' => 'bg-danger text-white',
            'warning' => 'bg-warning text-dark',
            'info' => 'bg-secondary text-white',
            default => 'bg-info text-dark',
        };
        $output .= "<span class='badge {$badgeClass}'>" . strtoupper($level) . ': ' . intval($counts[$level] ?? 0) . "</span>";
    }
    $output .= "</div></div></div>";

    if ($fixedScript !== null && $fixedScript !== '' && $fixedScript !== $script) {
        $output .= "<div class='card border-success mb-3'><h5 class='card-header'>" . icon('wand-sparkles') . " Auto-fixed script</h5><div class='card-body'>";
        $output .= "<p class='small text-muted mb-2'>ShellCheck suggested edits (for the same severity and shell options) were applied with GNU <code>patch</code>. Review the result before running it.</p>";
        $output .= copyableOutput($fixedScript, '', ['inputName' => 'shellcheck_script']);
        $output .= "</div></div>";
    }

    if ($comments === []) {
        $output .= "<div class='alert alert-success mb-0'><strong>No issues found.</strong> This script passed ShellCheck for the selected severity threshold.</div>";
        return $output;
    }

    foreach ($comments as $comment) {
        $code = intval($comment['code'] ?? 0);
        $level = strtolower((string) ($comment['level'] ?? 'info'));
        $lineNumber = max(1, intval($comment['line'] ?? 1));
        $endLine = max($lineNumber, intval($comment['endLine'] ?? $lineNumber));
        $column = max(1, intval($comment['column'] ?? 1));
        $endColumn = max($column, intval($comment['endColumn'] ?? ($column + 1)));
        $message = (string) ($comment['message'] ?? 'Unknown ShellCheck diagnostic.');
        $hasFix = !empty($comment['fix']);
        $wikiUrl = 'https://www.shellcheck.net/wiki/SC' . str_pad((string) $code, 4, '0', STR_PAD_LEFT);

        $output .= "<div class='card border-warning mb-3'><div class='card-header d-flex flex-wrap justify-content-between align-items-center gap-2'>";
        $output .= "<div><strong><code>SC" . str_pad((string) $code, 4, '0', STR_PAD_LEFT) . "</code></strong></div>";
        $output .= "<div class='d-flex gap-2 align-items-center'>" . shellcheck_level_badge_html($level);
        if ($hasFix) {
            $output .= "<span class='badge bg-success text-white'>autofix available</span>";
        }
        $output .= "</div></div><div class='card-body'>";
        $output .= "<div class='mb-2'>" . htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</div>";
        $output .= "<div class='small text-muted mb-3'>Line " . $lineNumber . ':' . $column;
        if ($endLine !== $lineNumber || $endColumn !== $column) {
            $output .= ' to ' . $endLine . ':' . $endColumn;
        }
        $output .= "</div>";
        $output .= shellcheck_excerpt_html($lines, $comment);
        $output .= "<div class='mt-3'><a href='" . htmlspecialchars($wikiUrl, ENT_QUOTES, 'UTF-8') . "' target='_blank' rel='noopener noreferrer' class='btn btn-sm " . btnClass('light') . "'>"
            . icon('external-link') . " Open SC" . str_pad((string) $code, 4, '0', STR_PAD_LEFT) . " docs</a></div>";
        $output .= "</div></div>";
    }

    return $output;
}

function handle_syntax_validate(array $req): string {
    require_once __DIR__ . '/syntax_validate.php';

    $kind = strtolower(trim((string) req_get($req, 'syntax_validate_kind', 'json')));
    if (!in_array($kind, syntax_validate_allowed_kinds(), true)) {
        return formatOutput('Invalid language selected.', type: 'danger');
    }

    $input = (string) req_get($req, 'syntax_validate_input', '');
    $input = str_replace("\r", '', $input);
    if (strlen($input) > syntax_validate_max_len()) {
        return formatOutput('Input is too large (max ' . (string) syntax_validate_max_len() . ' characters).', type: 'danger');
    }

    $result = syntax_validate_dispatch($kind, $input);
    $msg = htmlspecialchars($result['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    if (!empty($result['detail'])) {
        $msg .= '<br><small class="text-muted">' . htmlspecialchars((string) $result['detail'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</small>';
    }

    return formatOutput($msg, type: $result['ok'] ? 'success' : 'danger');
}

/**
 * Handle Brainfuck conversion requests
 *
 * Converts text to Brainfuck code or executes Brainfuck code to produce text output.
 * Supports two modes:
 * - text2bf: Converts text to Brainfuck code that outputs that text
 * - bf2text: Executes Brainfuck code and captures the output
 *
 * @param array $req Request array containing: 'brainfuck' (input), 'mode' (text2bf|bf2text)
 * @return string Formatted HTML with conversion result or error message
 */
function handle_brainfuck(array $req): string {
    $input = req_get($req, 'brainfuck', '');
    $mode = req_get($req, 'mode', 'text2bf');
    
    if (empty($input)) {
        return formatOutput("Input cannot be empty.", type: "danger");
    }
    
    // Validate input length
    if (strlen($input) > 100000) {
        return formatOutput("Input must be at most 100,000 characters.", type: "danger");
    }
    
    try {
        if ($mode === 'text2bf') {
            // Convert text to Brainfuck code
            $bfCode = textToBrainfuck($input);
            $output = "<div style='margin-bottom: 20px;'>";
            $output .= "<div style='margin-bottom: 15px;'><strong>Text → Brainfuck</strong></div>";
            $output .= copyableOutput($bfCode, '', ['inputName' => 'brainfuck', 'setSelectName' => 'mode', 'setSelectValue' => 'bf2text', 'setSelectValueUndo' => 'text2bf']);
            $output .= "<div style='margin-top: 15px; padding: 12px; background-color: rgba(255, 193, 7, 0.15); border-radius: 0.5rem;'>";
            $output .= "<strong>📊 Stats:</strong><br>";
            $output .= "Input length: <code>" . strlen($input) . " characters</code><br>";
            $output .= "Brainfuck code length: <code>" . strlen($bfCode) . " characters</code><br>";
            $output .= "Ratio: <code>" . num_html(strlen($bfCode) / strlen($input), 2) . "x</code>";
            $output .= "</div>";
            $output .= "</div>";
            return $output;
        } elseif ($mode === 'bf2text') {
            // Execute Brainfuck code
            $result = executeBrainfuck($input);
            if ($result['success']) {
                $output = "<div style='margin-bottom: 20px;'>";
                $output .= "<div style='margin-bottom: 15px;'><strong>Brainfuck → Text</strong></div>";
                $output .= copyableOutput($result['output'], '', ['inputName' => 'brainfuck', 'setSelectName' => 'mode', 'setSelectValue' => 'text2bf', 'setSelectValueUndo' => 'bf2text']);
                if (!empty($result['warnings'])) {
                    $output .= "<div style='margin-top: 15px; padding: 12px; background-color: rgba(255, 193, 7, 0.15); border-radius: 0.5rem;'>";
                    $output .= "<strong>⚠️ Warnings:</strong><br>";
                    $output .= htmlspecialchars($result['warnings']);
                    $output .= "</div>";
                }
                $output .= "</div>";
                return $output;
            } else {
                return formatOutput("Brainfuck execution error: " . htmlspecialchars($result['error']), type: "danger");
            }
        } else {
            return formatOutput("Invalid mode specified.", type: "danger");
        }
    } catch (Exception $e) {
        return formatOutput("Error: " . htmlspecialchars($e->getMessage()), type: "danger");
    }
}

/**
 * Convert text to Brainfuck code
 *
 * Generates Brainfuck code that outputs the given text by setting each cell
 * to the ASCII value of each character and outputting it.
 *
 * @param string $text The text to convert
 * @return string Brainfuck code that outputs the text
 */
function textToBrainfuck(string $text): string {
    $bfCode = '';
    $currentValue = 0;
    
    for ($i = 0; $i < strlen($text); $i++) {
        $targetValue = ord($text[$i]);
        $diff = $targetValue - $currentValue;
        
        if ($diff == 0) {
            // Already at target value, just output
            $bfCode .= '.';
        } else {
            // Calculate the most efficient way to reach target
            // Use absolute value and determine direction
            if (abs($diff) <= 10) {
                // Small difference: just increment/decrement
                if ($diff > 0) {
                    $bfCode .= str_repeat('+', $diff);
                } else {
                    $bfCode .= str_repeat('-', -$diff);
                }
            } else {
                // Large difference: reset to 0 and build up
                // Reset current value to 0
                if ($currentValue > 0) {
                    $bfCode .= str_repeat('-', $currentValue);
                }
                $currentValue = 0;
                
                // Build up to target
                $bfCode .= str_repeat('+', $targetValue);
            }
            
            $bfCode .= '.';
            $currentValue = $targetValue;
        }
        
        // Move to next cell for next character (optional optimization)
        // For simplicity, we'll reuse the same cell
    }
    
    return $bfCode;
}

/**
 * Execute Brainfuck code and capture output
 *
 * Implements a Brainfuck interpreter with:
 * - 30,000 cell tape (standard Brainfuck)
 * - Cell values 0-255 (wrapping)
 * - Input support (reads from empty string if not provided)
 * - Loop support with bracket matching
 *
 * @param string $code The Brainfuck code to execute
 * @param string $input Optional input string for ',' commands
 * @return array ['success' => bool, 'output' => string, 'error' => string|null, 'warnings' => string]
 */
function executeBrainfuck(string $code, string $input = ''): array {
    $tape = array_fill(0, 30000, 0);
    $pointer = 0;
    $output = '';
    $inputIndex = 0;
    $codeIndex = 0;
    $codeLength = strlen($code);
    $maxSteps = 10000000; // Safety limit to prevent infinite loops
    $stepCount = 0;
    $warnings = '';
    
    // Validate brackets are balanced
    $bracketCount = 0;
    for ($i = 0; $i < $codeLength; $i++) {
        if ($code[$i] === '[') $bracketCount++;
        if ($code[$i] === ']') $bracketCount--;
        if ($bracketCount < 0) {
            return ['success' => false, 'output' => '', 'error' => 'Unmatched closing bracket at position ' . $i, 'warnings' => ''];
        }
    }
    if ($bracketCount !== 0) {
        return ['success' => false, 'output' => '', 'error' => 'Unmatched opening brackets', 'warnings' => ''];
    }
    
    // Precompute bracket pairs for efficient loop handling
    $bracketPairs = [];
    $stack = [];
    for ($i = 0; $i < $codeLength; $i++) {
        if ($code[$i] === '[') {
            $stack[] = $i;
        } elseif ($code[$i] === ']') {
            if (empty($stack)) {
                return ['success' => false, 'output' => '', 'error' => 'Unmatched closing bracket at position ' . $i, 'warnings' => ''];
            }
            $start = array_pop($stack);
            $bracketPairs[$start] = $i;
            $bracketPairs[$i] = $start;
        }
    }
    
    // Execute the code
    while ($codeIndex < $codeLength && $stepCount < $maxSteps) {
        $stepCount++;
        $command = $code[$codeIndex];
        
        switch ($command) {
            case '>':
                $pointer++;
                if ($pointer >= 30000) {
                    $pointer = 0; // Wrap around
                }
                break;
                
            case '<':
                $pointer--;
                if ($pointer < 0) {
                    $pointer = 29999; // Wrap around
                }
                break;
                
            case '+':
                $tape[$pointer] = ($tape[$pointer] + 1) % 256;
                break;
                
            case '-':
                $tape[$pointer] = ($tape[$pointer] - 1 + 256) % 256;
                break;
                
            case '.':
                $output .= chr($tape[$pointer]);
                break;
                
            case ',':
                if ($inputIndex < strlen($input)) {
                    $tape[$pointer] = ord($input[$inputIndex]);
                    $inputIndex++;
                } else {
                    $tape[$pointer] = 0; // EOF: set to 0
                }
                break;
                
            case '[':
                if ($tape[$pointer] == 0) {
                    // Jump to matching ']'
                    $codeIndex = $bracketPairs[$codeIndex];
                }
                break;
                
            case ']':
                if ($tape[$pointer] != 0) {
                    // Jump back to matching '['
                    $codeIndex = $bracketPairs[$codeIndex];
                }
                break;
        }
        
        $codeIndex++;
    }
    
    if ($stepCount >= $maxSteps) {
        $warnings = "Execution stopped after {$maxSteps} steps (possible infinite loop).";
    }
    
    return [
        'success' => true,
        'output' => $output,
        'error' => null,
        'warnings' => $warnings
    ];
}

/**
 * Handle ID generator requests (UUIDv4, ULID, NanoID)
 *
 * @param array $req Request array containing: 'idtype', 'idqty', 'nanoid_length', 'id_uppercase'
 * @return string Formatted HTML with generated IDs
 */
function handle_genid(array $req): string {
    $idType = req_get($req, 'idtype', 'uuid4');
    $allowedTypes = ['uuid4', 'ulid', 'nanoid'];
    if (!in_array($idType, $allowedTypes, true)) {
        return formatOutput("Invalid ID type selected.", type: "danger");
    }

    $qty = req_int($req, 'idqty', 1);
    $qty = max(1, min(500, $qty));

    $nanoLength = req_int($req, 'nanoid_length', 21);
    $nanoLength = max(6, min(128, $nanoLength));

    $uppercase = req_bool($req, 'id_uppercase');
    $ids = [];
    for ($i = 0; $i < $qty; $i++) {
        $id = match ($idType) {
            'uuid4' => gen_uuid4(),
            'ulid' => gen_ulid(),
            'nanoid' => gen_nanoid($nanoLength),
            default => '',
        };
        $ids[] = $uppercase ? strtoupper($id) : $id;
    }

    $label = strtoupper($idType) . ($idType === 'nanoid' ? " ({$nanoLength} chars)" : "");
    $output = output_copyable(implode("\n", $ids), $label);
    $output .= "<div style='margin-top: 8px; font-size: 0.85rem; opacity: 0.75;'>Generated <strong>{$qty}</strong> ID" . ($qty > 1 ? "s" : "") . ".</div>";

    return $output;
}

/**
 * Guess an ID's type: 'uuid', 'ulid', 'snowflake' or null.
 */
function id_detect_type(string $id): ?string {
    if (preg_match('/^[0-9a-f]{8}-?[0-9a-f]{4}-?[0-9a-f]{4}-?[0-9a-f]{4}-?[0-9a-f]{12}$/i', $id)) {
        return 'uuid';
    }
    if (preg_match('/^[0-7][0-9A-HJKMNP-TV-Z]{25}$/i', $id)) {
        return 'ulid';
    }
    if (preg_match('/^\d{1,20}$/', $id)) {
        return 'snowflake';
    }
    return null;
}

/**
 * Time rows for a decoded ID: UTC, the chosen timezone, ISO 8601, Unix ms and relative.
 *
 * @param int $unixMs Milliseconds since the Unix epoch
 * @param string $precision Extra sub-millisecond digits to show (UUID v1/v6 100 ns ticks)
 * @return array<string,string>
 */
function id_decode_time_rows(int $unixMs, DateTimeZone $tz, string $precision = ''): array {
    $seconds = intdiv($unixMs, 1000);
    $msPart = $unixMs % 1000;
    if ($msPart < 0) {
        $seconds--;
        $msPart += 1000;
    }
    $utc = (new DateTimeImmutable('@' . $seconds))->setTimezone(new DateTimeZone('UTC'));
    $local = $utc->setTimezone($tz);
    $frac = sprintf('.%03d', $msPart) . $precision;
    return [
        'UTC' => $utc->format('Y-m-d H:i:s') . $frac . ' UTC',
        $tz->getName() => $local->format('Y-m-d H:i:s') . $frac . ' ' . $local->format('T (P)'),
        'ISO 8601' => $local->format('Y-m-d\TH:i:s') . sprintf('.%03d', $msPart) . $local->format('P'),
        'Unix (milliseconds)' => (string) $unixMs,
        'Relative' => relative_time_humanize($utc, new DateTimeImmutable('now')),
    ];
}

/**
 * Decode a ULID: 48-bit millisecond timestamp + 80 random bits.
 *
 * @return array{ms: int, fields: array<string,string>}
 */
function id_decode_ulid(string $id): array {
    $alphabet = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';
    $id = strtoupper($id);
    $bits = '';
    for ($i = 0; $i < 26; $i++) {
        $bits .= str_pad(decbin(strpos($alphabet, $id[$i])), 5, '0', STR_PAD_LEFT);
    }
    $bits = substr($bits, 2); // 130 bits encode 128
    $ms = bindec(substr($bits, 0, 48));
    $randomHex = '';
    foreach (str_split(substr($bits, 48), 4) as $nibble) {
        $randomHex .= dechex(bindec($nibble));
    }
    return ['ms' => (int) $ms, 'fields' => [
        'Type' => 'ULID',
        'Timestamp part' => substr($id, 0, 10),
        'Randomness part' => substr($id, 10),
        'Randomness (hex)' => $randomHex,
    ]];
}

/**
 * Decode a UUID's version/variant and, for v1/v6/v7, its timestamp.
 *
 * @return array{ms: ?int, precision: string, fields: array<string,string>}
 */
function id_decode_uuid(string $id): array {
    $hex = strtolower(str_replace('-', '', $id));
    $canonical = substr($hex, 0, 8) . '-' . substr($hex, 8, 4) . '-' . substr($hex, 12, 4) . '-' . substr($hex, 16, 4) . '-' . substr($hex, 20);
    $fields = ['Type' => 'UUID', 'Canonical form' => $canonical];
    if ($hex === str_repeat('0', 32) || $hex === str_repeat('f', 32)) {
        $fields['Version'] = $hex[0] === '0' ? 'Nil UUID (all zeros)' : 'Max UUID (all ones)';
        return ['ms' => null, 'precision' => '', 'fields' => $fields];
    }
    $version = hexdec($hex[12]);
    $variantNibble = hexdec($hex[16]);
    $variant = match (true) {
        $variantNibble < 8 => 'NCS (reserved, backward compatibility)',
        $variantNibble < 12 => 'RFC 9562 / RFC 4122',
        $variantNibble < 14 => 'Microsoft (reserved)',
        default => 'Reserved for future definition',
    };
    $versionNames = [
        1 => 'Version 1 (Gregorian time + node)',
        2 => 'Version 2 (DCE Security)',
        3 => 'Version 3 (MD5 name-based)',
        4 => 'Version 4 (random)',
        5 => 'Version 5 (SHA-1 name-based)',
        6 => 'Version 6 (reordered Gregorian time)',
        7 => 'Version 7 (Unix time + random)',
        8 => 'Version 8 (custom)',
    ];
    $fields['Version'] = $versionNames[$version] ?? "Version {$version} (unknown)";
    $fields['Variant'] = $variant;
    $ms = null;
    $precision = '';
    if ($variantNibble >= 8 && $variantNibble < 12 && in_array($version, [1, 6], true)) {
        $ticks = $version === 1
            ? (hexdec(substr($hex, 13, 3)) << 48) | (hexdec(substr($hex, 8, 4)) << 32) | hexdec(substr($hex, 0, 8))
            : (hexdec(substr($hex, 0, 8)) << 28) | (hexdec(substr($hex, 8, 4)) << 12) | hexdec(substr($hex, 13, 3));
        // 100 ns ticks since 1582-10-15 → Unix ms; the last 4 digits are sub-millisecond.
        $sinceUnix = $ticks - 122192928000000000;
        $ms = intdiv($sinceUnix, 10000) - ($sinceUnix < 0 && $sinceUnix % 10000 !== 0 ? 1 : 0);
        $precision = sprintf('%04d', $sinceUnix - $ms * 10000);
        $node = substr($hex, 20);
        $fields['Timestamp (100 ns ticks since 1582-10-15)'] = (string) $ticks;
        $fields['Clock sequence'] = (string) (hexdec(substr($hex, 16, 4)) & 0x3fff);
        $fields['Node'] = implode(':', str_split($node, 2))
            . ((hexdec($node[1]) & 1) ? ' (multicast bit set: random node, not a MAC)' : ' (MAC address)');
    } elseif ($variantNibble >= 8 && $variantNibble < 12 && $version === 7) {
        $ms = (int) hexdec(substr($hex, 0, 12));
        $fields['Timestamp (hex)'] = substr($hex, 0, 12);
        $fields['Random (rand_a + rand_b)'] = substr($hex, 13, 3) . substr($hex, 17);
    } else {
        $fields['Timestamp'] = 'None (this UUID version has no embedded time)';
    }
    return ['ms' => $ms, 'precision' => $precision, 'fields' => $fields];
}

/**
 * Decode a Snowflake ID: 41-bit ms timestamp since $epochMs, 10-bit machine, 12-bit sequence.
 *
 * @return array{ms: int, fields: array<string,string>}
 */
function id_decode_snowflake(int $id, int $epochMs, string $epochLabel): array {
    $machine = ($id >> 12) & 0x3ff;
    return ['ms' => ($id >> 22) + $epochMs, 'fields' => [
        'Type' => 'Snowflake',
        'Epoch' => "{$epochLabel} ({$epochMs} ms)",
        'Timestamp (ms since epoch)' => (string) ($id >> 22),
        'Machine ID (10 bits)' => (string) $machine,
        'Worker / datacenter ID (upper 5 bits)' => (string) ($machine >> 5),
        'Process / worker ID (lower 5 bits)' => (string) ($machine & 0x1f),
        'Sequence (12 bits)' => (string) ($id & 0xfff),
    ]];
}

/**
 * Decode an ID's embedded timestamp and fields (ULID, UUID, Snowflake).
 *
 * @param array $req 'id_decode_value', 'id_decode_type' (auto|ulid|uuid|snowflake),
 *                   'id_decode_epoch' (SNOWFLAKE_EPOCHS key or custom), 'id_decode_custom_epoch', 'id_decode_timezone'
 */
function handle_id_decode(array $req): string {
    $raw = trim((string) req_get($req, 'id_decode_value', ''));
    $id = (string) preg_replace('/^(urn:uuid:|\{)|\}$/i', '', $raw);
    if ($id === '') {
        return formatOutput('Paste an ID to decode.', type: 'danger');
    }
    if (strlen($id) > 64) {
        return formatOutput('That is too long to be a ULID, UUID or Snowflake.', type: 'danger');
    }
    $tzResult = relative_time_timezone((string) req_get($req, 'id_decode_timezone', ''));
    if (!$tzResult['ok']) {
        return formatOutput($tzResult['error'], type: 'danger');
    }

    $type = (string) req_get($req, 'id_decode_type', 'auto');
    $detected = id_detect_type($id);
    if ($type === 'auto') {
        if ($detected === null) {
            return formatOutput('Could not recognise this ID. Expected a UUID (32 hex digits), a ULID (26 Crockford Base32 characters) or a Snowflake (a number).', type: 'danger');
        }
        $type = $detected;
    } elseif (!in_array($type, ['ulid', 'uuid', 'snowflake'], true)) {
        return formatOutput('Invalid ID type selected.', type: 'danger');
    } elseif ($detected !== $type) {
        return formatOutput('This is not a valid ' . strtoupper($type) . '.', type: 'danger');
    }

    $precision = '';
    if ($type === 'ulid') {
        $decoded = id_decode_ulid($id);
    } elseif ($type === 'uuid') {
        $decoded = id_decode_uuid($id);
        $precision = $decoded['precision'];
    } else {
        if (strlen(ltrim($id, '0')) > 19 || (strlen(ltrim($id, '0')) === 19 && strcmp(ltrim($id, '0'), (string) PHP_INT_MAX) > 0)) {
            return formatOutput('Snowflake IDs are 63-bit numbers (at most ' . PHP_INT_MAX . ').', type: 'danger');
        }
        $epochKey = (string) req_get($req, 'id_decode_epoch', 'twitter');
        if ($epochKey === 'custom') {
            $customRaw = trim((string) req_get($req, 'id_decode_custom_epoch', ''));
            if (!preg_match('/^-?\d{1,15}$/', $customRaw)) {
                return formatOutput('Custom epoch must be a Unix timestamp in milliseconds.', type: 'danger');
            }
            [$epochLabel, $epochMs] = ['Custom', (int) $customRaw];
        } elseif (isset(SNOWFLAKE_EPOCHS[$epochKey])) {
            [$epochLabel, $epochMs] = SNOWFLAKE_EPOCHS[$epochKey];
        } else {
            return formatOutput('Invalid Snowflake epoch selected.', type: 'danger');
        }
        $decoded = id_decode_snowflake((int) $id, $epochMs, $epochLabel);
    }

    $output = copyable_table_html('Fields', $decoded['fields']);
    if ($decoded['ms'] !== null) {
        $output .= copyable_table_html('Embedded time', id_decode_time_rows($decoded['ms'], $tzResult['tz'], $precision));
    }
    return $output;
}

/**
 * One lorem ipsum sentence of $min–$max words, capitalised, with an occasional comma.
 *
 * @param list<string> $lead Words to start with (the classic "Lorem ipsum dolor sit amet")
 */
function lorem_sentence(int $min = 6, int $max = 14, array $lead = []): string {
    $words = lorem_words();
    $count = max(count($lead) + 2, rng_int($min, $max));
    $out = $lead;
    while (count($out) < $count) {
        $out[] = rng_pick($words);
    }
    if ($count >= 8) {
        $comma = rng_int(max(count($lead), 2), $count - 3);
        $out[$comma] .= ',';
    }
    return ucfirst(implode(' ', $out)) . '.';
}

/**
 * Lorem ipsum text: N paragraphs, sentences or words.
 *
 * @param array $req 'lorem_unit' (paragraphs|sentences|words), 'lorem_count', 'lorem_classic', optional seed
 */
function handle_lorem(array $req): string {
    $unit = (string) req_get($req, 'lorem_unit', 'paragraphs');
    if (!isset(LOREM_MAX[$unit])) {
        return formatOutput('Invalid unit selected.', type: 'danger');
    }
    $countValidation = req_int_validated($req, 'lorem_count', 1, LOREM_MAX[$unit]);
    if (!$countValidation['valid']) {
        return formatOutput('Number of ' . $unit . ': ' . $countValidation['error'], type: 'danger');
    }
    $seedRes = req_seed($req, 'lorem_');
    if (!$seedRes['valid']) {
        return formatOutput($seedRes['error'], type: 'danger');
    }
    $count = $countValidation['value'];
    $lead = req_bool($req, 'lorem_classic') ? ['lorem', 'ipsum', 'dolor', 'sit', 'amet'] : [];

    rng_seed($seedRes['seed'] !== null ? (int) $seedRes['seed'] : null);
    if ($unit === 'words') {
        $words = $lead ? array_slice($lead, 0, $count) : [];
        while (count($words) < $count) {
            $words[] = rng_pick(lorem_words());
        }
        $text = ucfirst(implode(' ', $words)) . '.';
    } elseif ($unit === 'sentences') {
        $sentences = [];
        for ($i = 0; $i < $count; $i++) {
            $sentences[] = lorem_sentence(lead: $i === 0 ? $lead : []);
        }
        $text = implode(' ', $sentences);
    } else {
        $paragraphs = [];
        for ($p = 0; $p < $count; $p++) {
            $sentences = [];
            $n = rng_int(4, 7);
            for ($i = 0; $i < $n; $i++) {
                $sentences[] = lorem_sentence(lead: ($p === 0 && $i === 0) ? $lead : []);
            }
            $paragraphs[] = implode(' ', $sentences);
        }
        $text = implode("\n\n", $paragraphs);
    }
    rng_seed(null);

    $words = str_word_count($text);
    return output_copyable($text, "{$count} " . ($count === 1 ? rtrim($unit, 's') : $unit) . " ({$words} words, " . mb_strlen($text) . ' characters)')
        . rng_seed_notes($seedRes['seed'], $seedRes['warning']);
}

/**
 * One row of fake data. Emails and URLs use reserved example/.test domains, IPs the
 * documentation ranges (RFC 5737, RFC 3849), phone numbers the fictional 555-01xx block
 * and MACs are locally administered.
 *
 * @param list<string> $fields Keys of fake_data_fields()
 * @return array<string,string>
 */
function fake_data_row(array $fields): array {
    static $data = null;
    $data ??= require __DIR__ . '/data/fake_data.php';
    $first = rng_pick($data['first_names']);
    $last = rng_pick($data['last_names']);
    $ascii = fn(string $s) => strtolower(utf8_to_ascii($s));
    $row = [];
    foreach ($fields as $field) {
        $row[$field] = match ($field) {
            'name' => "{$first} {$last}",
            'email' => $ascii($first) . '.' . $ascii($last) . (rng_int(0, 1) ? rng_int(1, 99) : '') . '@' . rng_pick($data['domains']),
            'username' => $ascii($first) . rng_pick(['', '_', '.']) . $ascii(substr($last, 0, rng_int(1, strlen($last)))) . rng_int(1, 999),
            'phone' => sprintf('+1 (%d) 555-01%02d', rng_int(201, 989), rng_int(0, 99)),
            'address' => rng_int(1, 9999) . ' ' . rng_pick($data['streets']) . ' ' . rng_pick($data['street_types'])
                . ', ' . rng_pick($data['cities']) . ' ' . sprintf('%05d', rng_int(10000, 99999)),
            'ipv4' => rng_pick($data['ipv4_prefixes']) . '.' . rng_int(1, 254),
            'ipv6' => '2001:db8:' . implode(':', array_map(fn() => dechex(rng_int(0, 0xffff)), range(1, 6))),
            'mac' => implode(':', array_map(fn($i) => sprintf('%02x', $i === 0 ? (rng_int(0, 255) & 0xfc) | 0x02 : rng_int(0, 255)), range(0, 5))),
            'url' => 'https://' . rng_pick(['www.example.com', 'example.org', 'app.example.net', 'site.test'])
                . '/' . rng_pick($data['url_words']) . '/' . rng_pick(lorem_words()) . '-' . rng_int(1, 999),
            'date' => date('Y-m-d', rng_int(strtotime('2000-01-01'), time())),
            default => '',
        };
    }
    return $row;
}

/**
 * Fake test data rows as plain lines (tab-separated), CSV or JSON.
 *
 * @param array $req 'fake_fields' (list of fake_data_fields() keys), 'fake_rows', 'fake_format' (lines|csv|json), optional seed
 */
function handle_fake_data(array $req): string {
    $requested = req_get($req, 'fake_fields', []);
    $requested = is_array($requested) ? $requested : [$requested];
    $fields = array_values(array_intersect(array_keys(fake_data_fields()), $requested));
    if (!$fields) {
        return formatOutput('Select at least one field.', type: 'danger');
    }
    $rowsValidation = req_int_validated($req, 'fake_rows', 1, FAKE_DATA_MAX_ROWS);
    if (!$rowsValidation['valid']) {
        return formatOutput('Rows: ' . $rowsValidation['error'], type: 'danger');
    }
    $format = (string) req_get($req, 'fake_format', 'lines');
    if (!in_array($format, ['lines', 'csv', 'json'], true)) {
        return formatOutput('Invalid output format selected.', type: 'danger');
    }
    $seedRes = req_seed($req, 'fake_');
    if (!$seedRes['valid']) {
        return formatOutput($seedRes['error'], type: 'danger');
    }

    rng_seed($seedRes['seed'] !== null ? (int) $seedRes['seed'] : null);
    $rows = [];
    for ($i = 0; $i < $rowsValidation['value']; $i++) {
        $rows[] = fake_data_row($fields);
    }
    rng_seed(null);

    if ($format === 'json') {
        $text = json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    } elseif ($format === 'csv') {
        $fh = fopen('php://temp', 'r+');
        fputcsv($fh, $fields, ',', '"', '');
        foreach ($rows as $row) {
            fputcsv($fh, array_values($row), ',', '"', '');
        }
        rewind($fh);
        $text = rtrim((string) stream_get_contents($fh), "\n");
        fclose($fh);
    } else {
        $text = implode("\n", array_map(fn($row) => implode("\t", $row), $rows));
    }

    $count = count($rows);
    return "<div class='fake-data-output'>" . output_copyable($text, "{$count} row" . ($count === 1 ? '' : 's') . ' (' . strtoupper($format === 'lines' ? 'text' : $format) . ')') . "</div>"
        . rng_seed_notes($seedRes['seed'], $seedRes['warning']);
}

/**
 * Light HTML minification: strip comments and collapse whitespace between tags.
 */
function handle_minify_html_whitespace(string $html): string {
    $html = preg_replace('/<!--[\s\S]*?-->/', '', $html) ?? $html;
    $html = preg_replace('/>\s+</', '><', $html) ?? $html;

    return trim($html);
}

/**
 * Minify JS/CSS (matthiasmullie/minify) or apply light cleanup for HTML.
 *
 * @param array $req Request with input, type (js|css|html)
 */
function handle_minify(array $req): string {
    $input = req_get($req, 'input', '');
    if ($input === '') {
        return formatOutput('Input code is required.', type: 'danger');
    }

    $maxLen = 500000;
    if (strlen($input) > $maxLen) {
        return formatOutput("Input is too long. Maximum {$maxLen} characters allowed.", type: 'danger');
    }

    $type = strtolower(trim((string) req_get($req, 'type', 'js')));
    if (!in_array($type, ['js', 'css', 'html'], true)) {
        return formatOutput('Invalid code type.', type: 'danger');
    }

    try {
        if ($type === 'js') {
            $minifier = new \MatthiasMullie\Minify\JS($input);
            $out = $minifier->minify();
        } elseif ($type === 'css') {
            $minifier = new \MatthiasMullie\Minify\CSS($input);
            $out = $minifier->minify();
        } else {
            $out = handle_minify_html_whitespace($input);
        }
    } catch (\Throwable $e) {
        return formatOutput(
            'Minify failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            type: 'danger'
        );
    }

    $inLen = strlen($input);
    $outLen = strlen($out);
    $pct = $inLen > 0 ? round(100 * (1 - $outLen / $inLen), 1) : 0.0;
    $delta = $pct >= 0
        ? htmlspecialchars((string) $pct, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '% smaller'
        : htmlspecialchars((string) abs($pct), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '% larger';

    $meta = '<div class="small text-muted mb-2">'
        . (int) $inLen . ' → ' . (int) $outLen . ' bytes (~' . $delta . ')</div>';

    return $meta . output_copyable($out, 'Minified', ['inputName' => 'input']);
}

function crypto_available_key_algorithms(): array {
    $algorithms = ['rsa', 'ecdsa'];
    if (defined('OPENSSL_KEYTYPE_ED25519')) {
        $algorithms[] = 'ed25519';
    }
    return $algorithms;
}

function crypto_resolve_requested_algorithms(string $selected): array {
    $available = crypto_available_key_algorithms();
    if ($selected === 'all-available') {
        return $available;
    }
    if (in_array($selected, $available, true)) {
        return [$selected];
    }
    return [];
}

function crypto_make_key_config(string $algorithm, int $rsaBits = 4096, string $curve = 'prime256v1'): ?array {
    if ($algorithm === 'rsa') {
        $bits = in_array($rsaBits, [2048, 3072, 4096], true) ? $rsaBits : 4096;
        return [
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
            'private_key_bits' => $bits,
        ];
    }

    if ($algorithm === 'ecdsa') {
        $allowedCurves = ['prime256v1', 'secp384r1', 'secp521r1'];
        $resolvedCurve = in_array($curve, $allowedCurves, true) ? $curve : 'prime256v1';
        return [
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'curve_name' => $resolvedCurve,
        ];
    }

    if ($algorithm === 'ed25519') {
        if (!defined('OPENSSL_KEYTYPE_ED25519')) {
            return null;
        }
        return [
            'private_key_type' => OPENSSL_KEYTYPE_ED25519,
        ];
    }

    return null;
}

/**
 * Passphrase from generate forms that use the enable toggle (passphrase_enabled=1).
 * When the toggle is off, always return '' so the private key stays unencrypted.
 */
function crypto_req_optional_passphrase(array $req): array {
    if (!req_bool($req, 'passphrase_enabled')) {
        return ['ok' => true, 'passphrase' => ''];
    }
    $passphrase = trim((string) req_get($req, 'passphrase', ''));
    if ($passphrase === '') {
        return ['ok' => false, 'error' => 'Passphrase protection is enabled, but no passphrase was entered.'];
    }
    if (strlen($passphrase) > 256) {
        return ['ok' => false, 'error' => 'Passphrase must be at most 256 characters.'];
    }
    return ['ok' => true, 'passphrase' => $passphrase];
}

function crypto_generate_keypair(string $algorithm, int $rsaBits = 4096, string $curve = 'prime256v1', string $passphrase = ''): array {
    $config = crypto_make_key_config($algorithm, $rsaBits, $curve);
    if ($config === null) {
        return ['ok' => false, 'error' => "Algorithm {$algorithm} is not available on this host."];
    }

    $privateKey = openssl_pkey_new($config);
    if ($privateKey === false) {
        return ['ok' => false, 'error' => "Unable to generate {$algorithm} keypair."];
    }

    // Pass null (not "") when unencrypted: openssl_pkey_export with "" still emits
    // BEGIN ENCRYPTED PRIVATE KEY with an empty password, which makes ssh-add prompt.
    $exportOptions = [];
    $exportPassphrase = null;
    if ($passphrase !== '') {
        $exportOptions = ['cipher' => 'aes-256-cbc'];
        $exportPassphrase = $passphrase;
    }

    $privatePem = '';
    $privateExported = openssl_pkey_export($privateKey, $privatePem, $exportPassphrase, $exportOptions);
    if ($privateExported === false || $privatePem === '') {
        return ['ok' => false, 'error' => "Unable to export private key for {$algorithm}."];
    }

    $details = openssl_pkey_get_details($privateKey);
    if (!is_array($details) || empty($details['key'])) {
        return ['ok' => false, 'error' => "Unable to export public key for {$algorithm}."];
    }

    return [
        'ok' => true,
        'algorithm' => $algorithm,
        'private_pem' => $privatePem,
        'public_pem' => $details['key'],
    ];
}

function crypto_data_download_link(string $filename, string $content, string $label): string {
    $href = 'data:text/plain;charset=utf-8,' . rawurlencode($content);
    $safeHref = htmlspecialchars($href, ENT_QUOTES, 'UTF-8');
    $safeFilename = htmlspecialchars($filename, ENT_QUOTES, 'UTF-8');
    $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
    return "<a class='btn " . btnClass('light') . " btn-sm' href='{$safeHref}' download='{$safeFilename}' style='white-space: nowrap; border: 1px solid #e9ecef;'>" . icon('download') . " {$safeLabel}</a>";
}

function crypto_render_key_output(array $items, string $title): string {
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $output = "<div class='card border-info mb-3'><h5 class='card-header'>{$safeTitle}</h5><div class='card-body'>";

    foreach ($items as $item) {
        $rawLabel = (string) ($item['label'] ?? '');
        $label = htmlspecialchars($rawLabel, ENT_QUOTES, 'UTF-8');
        $content = (string) ($item['content'] ?? '');
        $filename = (string) ($item['filename'] ?? '');
        $extraDl = $filename !== '' ? crypto_data_download_link($filename, $content, 'Download ' . $rawLabel) : null;
        $output .= output_copyable($content, $label, null, $extraDl);
    }

    $output .= "</div></div>";
    return $output;
}

/**
 * SSH keygen: public PEM vs OpenSSH selectable; private PEM always shown below.
 *
 * @param list<array{label: string, content: string, filename?: string, ssh_output_slot: string}> $items
 */
function crypto_render_ssh_key_output(array $items, string $title): string {
    $publicSlots = ['pem-public', 'openssh-public'];
    $publicSlotLabels = [
        'pem-public' => 'PEM',
        'openssh-public' => 'OpenSSH (one-line)',
    ];
    $bySlot = [];
    foreach ($items as $item) {
        $slot = (string) ($item['ssh_output_slot'] ?? '');
        if ($slot === '') {
            continue;
        }
        $bySlot[$slot] = $item;
    }

    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $output = "<div class='card border-info mb-3 crypto-ssh-key-output-card' data-crypto-ssh-output><h5 class='card-header'>{$safeTitle}</h5><div class='card-body'>";

    $presentPublic = [];
    foreach ($publicSlots as $slot) {
        if (isset($bySlot[$slot])) {
            $presentPublic[] = $slot;
        }
    }
    $publicCount = count($presentPublic);

    if ($publicCount > 1) {
        $output .= '<div class="mb-3 crypto-ssh-public-format-row d-flex flex-wrap align-items-center gap-2">';
        $output .= '<label class="form-label mb-0 me-1"><strong>Public key output</strong></label>';
        $output .= '<select class="form-select form-select-lg crypto-ssh-output-format" style="max-width: 22rem;">';
        foreach ($presentPublic as $slot) {
            $sEsc = htmlspecialchars($slot, ENT_QUOTES, 'UTF-8');
            $lbl = htmlspecialchars((string) ($publicSlotLabels[$slot] ?? $slot), ENT_QUOTES, 'UTF-8');
            $output .= "<option value=\"{$sEsc}\">{$lbl}</option>";
        }
        $output .= '</select></div>';
    }

    $output .= '<div class="crypto-ssh-output-panels">';
    $first = true;
    foreach ($presentPublic as $slot) {
        $item = $bySlot[$slot];
        $rawLabel = (string) ($item['label'] ?? '');
        $label = htmlspecialchars($rawLabel, ENT_QUOTES, 'UTF-8');
        $content = (string) ($item['content'] ?? '');
        $filename = (string) ($item['filename'] ?? '');
        $sEsc = htmlspecialchars($slot, ENT_QUOTES, 'UTF-8');
        $panelClass = 'crypto-ssh-output-panel';
        if ($publicCount > 1 && !$first) {
            $panelClass .= ' d-none';
        }
        $first = false;

        $extraDl = $filename !== '' ? crypto_data_download_link($filename, $content, 'Download ' . $rawLabel) : null;
        $output .= "<div class=\"{$panelClass}\" data-format=\"{$sEsc}\">";
        $output .= output_copyable($content, $label, null, $extraDl);
        $output .= '</div>';
    }
    $output .= '</div>';

    if (isset($bySlot['private-pem'])) {
        $priv = $bySlot['private-pem'];
        $rawPl = (string) ($priv['label'] ?? '');
        $pl = htmlspecialchars($rawPl, ENT_QUOTES, 'UTF-8');
        $pc = (string) ($priv['content'] ?? '');
        $pf = (string) ($priv['filename'] ?? '');
        $extraPriv = $pf !== '' ? crypto_data_download_link($pf, $pc, 'Download ' . $rawPl) : null;
        $output .= "<div class='crypto-ssh-private-block mt-3 pt-3 border-top border-secondary'>";
        $output .= output_copyable($pc, $pl, null, $extraPriv);
        $output .= '</div>';
    }

    $output .= '</div></div>';

    return $output;
}

function crypto_ssh_pack_string(string $value): string {
    return pack('N', strlen($value)) . $value;
}

function crypto_ssh_pack_mpint(string $value): string {
    $value = ltrim($value, "\x00");
    if ($value === '') {
        return pack('N', 0);
    }
    if ((ord($value[0]) & 0x80) !== 0) {
        $value = "\x00" . $value;
    }
    return pack('N', strlen($value)) . $value;
}

function crypto_openssh_curve_name(string $curve): ?string {
    return match ($curve) {
        'prime256v1' => 'nistp256',
        'secp384r1' => 'nistp384',
        'secp521r1' => 'nistp521',
        default => null,
    };
}

function crypto_public_pem_to_openssh(string $publicPem, string $comment = ''): array {
    $publicHandle = openssl_pkey_get_public($publicPem);
    if ($publicHandle === false) {
        return ['ok' => false, 'error' => 'Unable to parse public key PEM for OpenSSH conversion.'];
    }

    $details = openssl_pkey_get_details($publicHandle);
    if (!is_array($details)) {
        return ['ok' => false, 'error' => 'Unable to read public key details for OpenSSH conversion.'];
    }

    if (($details['type'] ?? null) === OPENSSL_KEYTYPE_RSA && isset($details['rsa']['e'], $details['rsa']['n'])) {
        $blob = crypto_ssh_pack_string('ssh-rsa')
            . crypto_ssh_pack_mpint($details['rsa']['e'])
            . crypto_ssh_pack_mpint($details['rsa']['n']);
        $line = 'ssh-rsa ' . base64_encode($blob);
        if ($comment !== '') {
            $line .= ' ' . $comment;
        }
        return ['ok' => true, 'line' => $line, 'type' => 'ssh-rsa'];
    }

    if (($details['type'] ?? null) === OPENSSL_KEYTYPE_EC && isset($details['ec']['curve_name'], $details['ec']['x'], $details['ec']['y'])) {
        $sshCurve = crypto_openssh_curve_name((string) $details['ec']['curve_name']);
        if ($sshCurve === null) {
            return ['ok' => false, 'error' => 'Unsupported ECDSA curve for OpenSSH export.'];
        }
        $point = "\x04" . $details['ec']['x'] . $details['ec']['y'];
        $algo = 'ecdsa-sha2-' . $sshCurve;
        $blob = crypto_ssh_pack_string($algo)
            . crypto_ssh_pack_string($sshCurve)
            . crypto_ssh_pack_string($point);
        $line = $algo . ' ' . base64_encode($blob);
        if ($comment !== '') {
            $line .= ' ' . $comment;
        }
        return ['ok' => true, 'line' => $line, 'type' => $algo];
    }

    if (isset($details['ed25519']['pub_key']) && is_string($details['ed25519']['pub_key'])) {
        $raw = $details['ed25519']['pub_key'];
        if (strlen($raw) === 32) {
            $blob = crypto_ssh_pack_string('ssh-ed25519') . crypto_ssh_pack_string($raw);
            $line = 'ssh-ed25519 ' . base64_encode($blob);
            if ($comment !== '') {
                $line .= ' ' . $comment;
            }
            return ['ok' => true, 'line' => $line, 'type' => 'ssh-ed25519'];
        }
    }

    return ['ok' => false, 'error' => 'OpenSSH export is unavailable for this key type on current OpenSSL/PHP build.'];
}

function crypto_openssh_to_pem_with_ssh_keygen(string $opensshLine): array {
    if (!function_exists('shell_exec')) {
        return ['ok' => false, 'error' => 'shell_exec() is disabled on this server.'];
    }

    $sshKeygenPath = trim((string) @shell_exec('command -v ssh-keygen 2>/dev/null'));
    if ($sshKeygenPath === '') {
        return ['ok' => false, 'error' => 'ssh-keygen is not available on this host.'];
    }

    $tempBase = tempnam(sys_get_temp_dir(), 'sshpub_');
    if ($tempBase === false) {
        return ['ok' => false, 'error' => 'Unable to create temporary file for conversion.'];
    }
    $inputPath = $tempBase . '.pub';
    @rename($tempBase, $inputPath);

    if (@file_put_contents($inputPath, trim($opensshLine) . PHP_EOL) === false) {
        @unlink($inputPath);
        return ['ok' => false, 'error' => 'Unable to write temporary OpenSSH key file.'];
    }

    $cmd = escapeshellarg($sshKeygenPath) . ' -f ' . escapeshellarg($inputPath) . ' -e -m PKCS8 2>&1';
    $output = (string) @shell_exec($cmd);
    @unlink($inputPath);

    if (strpos($output, 'BEGIN PUBLIC KEY') === false) {
        $trimmed = trim($output);
        return ['ok' => false, 'error' => $trimmed !== '' ? $trimmed : 'Unable to convert OpenSSH key to PEM via ssh-keygen.'];
    }

    return ['ok' => true, 'pem' => trim($output) . PHP_EOL];
}

/** @param OpenSSLAsymmetricKey|resource $key */
function crypto_signature_digest_for_key($key): int {
    $d = openssl_pkey_get_details($key);
    if (!is_array($d)) {
        return OPENSSL_ALGO_SHA256;
    }
    $type = $d['type'] ?? null;
    if ($type === OPENSSL_KEYTYPE_RSA) {
        return OPENSSL_ALGO_SHA256;
    }
    if ($type === OPENSSL_KEYTYPE_EC) {
        $curve = (string) ($d['ec']['curve_name'] ?? '');
        return match ($curve) {
            'secp384r1' => OPENSSL_ALGO_SHA384,
            'secp521r1' => OPENSSL_ALGO_SHA512,
            default => OPENSSL_ALGO_SHA256,
        };
    }
    if (defined('OPENSSL_KEYTYPE_ED25519') && $type === OPENSSL_KEYTYPE_ED25519) {
        return OPENSSL_ALGO_SHA512;
    }
    if (isset($d['ed25519'])) {
        return OPENSSL_ALGO_SHA512;
    }

    return OPENSSL_ALGO_SHA256;
}

/**
 * Algorithm argument for openssl_sign/openssl_verify. PHP 8.4+ expects 0 for pure Ed25519/Ed448 (not a digest OID).
 *
 * @param OpenSSLAsymmetricKey|resource $key
 */
function crypto_openssl_sign_verify_algorithm_for_key($key): int {
    if (PHP_VERSION_ID >= 80400) {
        $d = openssl_pkey_get_details($key);
        if (is_array($d)) {
            $type = $d['type'] ?? null;
            if (defined('OPENSSL_KEYTYPE_ED25519') && $type === OPENSSL_KEYTYPE_ED25519) {
                return 0;
            }
            if (defined('OPENSSL_KEYTYPE_ED448') && $type === OPENSSL_KEYTYPE_ED448) {
                return 0;
            }
            if (isset($d['ed25519']) || isset($d['ed448'])) {
                return 0;
            }
        }
    }

    return crypto_signature_digest_for_key($key);
}

function crypto_digest_label(int $algo): string {
    return match ($algo) {
        0 => 'Ed25519/Ed448 (native)',
        OPENSSL_ALGO_SHA384 => 'SHA-384',
        OPENSSL_ALGO_SHA512 => 'SHA-512',
        OPENSSL_ALGO_SHA256 => 'SHA-256',
        default => 'SHA-256',
    };
}

/** @param OpenSSLAsymmetricKey|resource $key */
function crypto_openssl_key_type_is_rsa($key): bool {
    $d = openssl_pkey_get_details($key);

    return is_array($d) && ($d['type'] ?? null) === OPENSSL_KEYTYPE_RSA;
}

/**
 * RSA / RSA-PSS keys: OpenSSL 3 RSA-PSS may surface as type -1 in openssl_pkey_get_details() until PHP maps EVP_PKEY_RSA_PSS.
 *
 * @param OpenSSLAsymmetricKey|resource $key
 */
function crypto_openssl_key_may_be_rsa_for_pss_retry($key): bool {
    $d = openssl_pkey_get_details($key);
    if (!is_array($d)) {
        return false;
    }
    $t = $d['type'] ?? null;
    if ($t === OPENSSL_KEYTYPE_RSA) {
        return true;
    }
    if (defined('OPENSSL_KEYTYPE_RSA_PSS') && $t === OPENSSL_KEYTYPE_RSA_PSS) {
        return true;
    }
    if ($t === OPENSSL_KEYTYPE_EC || $t === OPENSSL_KEYTYPE_DSA || $t === OPENSSL_KEYTYPE_DH) {
        return false;
    }
    if (defined('OPENSSL_KEYTYPE_ED25519') && ($t === OPENSSL_KEYTYPE_ED25519 || $t === OPENSSL_KEYTYPE_X25519)) {
        return false;
    }
    if (defined('OPENSSL_KEYTYPE_ED448') && ($t === OPENSSL_KEYTYPE_ED448 || $t === OPENSSL_KEYTYPE_X448)) {
        return false;
    }

    return $t === -1;
}

/**
 * PKCS#1 v1.5 RSASSA first; for RSA keys, retry with RSASSA-PSS when v1.5 is refused (PHP 8.5+).
 *
 * @param OpenSSLAsymmetricKey|resource $privateKey
 * @return array{ok: true, rsa_padding: 'pkcs1'|'pss'|null}|array{ok: false}
 */
function crypto_openssl_sign_rsa_padding_fallback(string $message, string &$signature, $privateKey, int $digestAlgorithm): array {
    $signature = '';
    if (@openssl_sign($message, $signature, $privateKey, $digestAlgorithm)) {
        return ['ok' => true, 'rsa_padding' => crypto_openssl_key_type_is_rsa($privateKey) ? 'pkcs1' : null];
    }
    if (!crypto_openssl_key_may_be_rsa_for_pss_retry($privateKey)) {
        return ['ok' => false];
    }
    if (PHP_VERSION_ID < 80500 || !defined('OPENSSL_PKCS1_PSS_PADDING')) {
        return ['ok' => false];
    }
    if (@openssl_sign($message, $signature, $privateKey, $digestAlgorithm, OPENSSL_PKCS1_PSS_PADDING)) {
        return ['ok' => true, 'rsa_padding' => 'pss'];
    }

    return ['ok' => false];
}

/**
 * Verify PKCS#1 v1.5 signature; if invalid (0) and RSA, try RSASSA-PSS (PHP 8.5+).
 *
 * @param OpenSSLAsymmetricKey|resource $publicKey
 */
function crypto_openssl_verify_rsa_padding_fallback(string $message, string $signature, $publicKey, int $digestAlgorithm): int {
    $r = openssl_verify($message, $signature, $publicKey, $digestAlgorithm);
    if ($r === 1 || $r === -1) {
        return $r;
    }
    if (!crypto_openssl_key_may_be_rsa_for_pss_retry($publicKey)) {
        return 0;
    }
    if (PHP_VERSION_ID < 80500 || !defined('OPENSSL_PKCS1_PSS_PADDING')) {
        return 0;
    }

    return openssl_verify($message, $signature, $publicKey, $digestAlgorithm, OPENSSL_PKCS1_PSS_PADDING);
}

function crypto_pem_public_from_private_pem(string $privatePem, string $passphrase = ''): ?string {
    $res = openssl_pkey_get_private($privatePem, $passphrase !== '' ? $passphrase : '');
    if ($res === false) {
        return null;
    }
    $d = openssl_pkey_get_details($res);
    if (!is_array($d) || empty($d['key'])) {
        return null;
    }

    return (string) $d['key'];
}

function crypto_pem_strings_equal(string $a, string $b): bool {
    $norm = static function (string $s): string {
        return trim(preg_replace('/\s+/', "\n", $s));
    };

    return $norm($a) === $norm($b);
}

/**
 * @return array{ok: bool, summary?: string, bits?: int, error?: string}
 */
function crypto_verify_pem_public(string $pem): array {
    $res = openssl_pkey_get_public($pem);
    if ($res === false) {
        return ['ok' => false, 'error' => 'Not a valid PEM public key (or unsupported format).'];
    }
    $d = openssl_pkey_get_details($res);
    if (!is_array($d)) {
        return ['ok' => false, 'error' => 'Unable to read public key details.'];
    }
    $type = $d['type'] ?? null;
    if ($type === OPENSSL_KEYTYPE_RSA) {
        $bits = (int) ($d['bits'] ?? 0);

        return ['ok' => true, 'summary' => 'RSA', 'bits' => $bits];
    }
    if ($type === OPENSSL_KEYTYPE_EC) {
        $curve = (string) ($d['ec']['curve_name'] ?? 'unknown');

        return ['ok' => true, 'summary' => 'ECDSA (' . $curve . ')', 'bits' => (int) ($d['bits'] ?? 0)];
    }
    if (defined('OPENSSL_KEYTYPE_ED25519') && $type === OPENSSL_KEYTYPE_ED25519) {
        return ['ok' => true, 'summary' => 'Ed25519', 'bits' => 256];
    }
    if (isset($d['ed25519'])) {
        return ['ok' => true, 'summary' => 'Ed25519', 'bits' => 256];
    }

    return ['ok' => true, 'summary' => 'Asymmetric key (type ' . (string) $type . ')', 'bits' => (int) ($d['bits'] ?? 0)];
}

/**
 * @return array{ok: bool, summary?: string, bits?: int, encrypted?: bool, error?: string}
 */
function crypto_verify_pem_private(string $pem, string $passphrase = ''): array {
    $res = openssl_pkey_get_private($pem, $passphrase !== '' ? $passphrase : '');
    if ($res === false) {
        return ['ok' => false, 'error' => 'Not a valid PEM private key, wrong passphrase, or unsupported format.'];
    }
    $d = openssl_pkey_get_details($res);
    if (!is_array($d)) {
        return ['ok' => false, 'error' => 'Unable to read private key details.'];
    }
    $encrypted = strpos($pem, 'ENCRYPTED') !== false || strpos($pem, 'Proc-Type: 4,ENCRYPTED') !== false;
    $type = $d['type'] ?? null;
    if ($type === OPENSSL_KEYTYPE_RSA) {
        $bits = (int) ($d['bits'] ?? 0);

        return ['ok' => true, 'summary' => 'RSA', 'bits' => $bits, 'encrypted' => $encrypted];
    }
    if ($type === OPENSSL_KEYTYPE_EC) {
        $curve = (string) ($d['ec']['curve_name'] ?? 'unknown');

        return ['ok' => true, 'summary' => 'ECDSA (' . $curve . ')', 'bits' => (int) ($d['bits'] ?? 0), 'encrypted' => $encrypted];
    }
    if (defined('OPENSSL_KEYTYPE_ED25519') && $type === OPENSSL_KEYTYPE_ED25519) {
        return ['ok' => true, 'summary' => 'Ed25519', 'bits' => 256, 'encrypted' => $encrypted];
    }
    if (isset($d['ed25519'])) {
        return ['ok' => true, 'summary' => 'Ed25519', 'bits' => 256, 'encrypted' => $encrypted];
    }

    return ['ok' => true, 'summary' => 'Private key (type ' . (string) $type . ')', 'bits' => (int) ($d['bits'] ?? 0), 'encrypted' => $encrypted];
}

/**
 * @return array{ok: bool, lines?: list<string>, error?: string}
 */
function crypto_ssh_keygen_inspect_openssh_line(string $opensshLine): array {
    if (!function_exists('shell_exec')) {
        return ['ok' => false, 'error' => 'shell_exec() is disabled; cannot run ssh-keygen.'];
    }
    $sshKeygenPath = trim((string) @shell_exec('command -v ssh-keygen 2>/dev/null'));
    if ($sshKeygenPath === '') {
        return ['ok' => false, 'error' => 'ssh-keygen is not available on this host.'];
    }
    $line = trim($opensshLine);
    if ($line === '' || strpos($line, "\n") !== false) {
        return ['ok' => false, 'error' => 'Provide a single-line OpenSSH public key (e.g. ssh-ed25519 AAAA...).'];
    }

    $tempBase = tempnam(sys_get_temp_dir(), 'sshchk_');
    if ($tempBase === false) {
        return ['ok' => false, 'error' => 'Unable to create temporary file.'];
    }
    $pubPath = $tempBase . '.pub';
    @rename($tempBase, $pubPath);
    if (@file_put_contents($pubPath, $line . PHP_EOL) === false) {
        @unlink($pubPath);

        return ['ok' => false, 'error' => 'Unable to write temporary key file.'];
    }

    $cmd = escapeshellarg($sshKeygenPath) . ' -l -E sha256 -f ' . escapeshellarg($pubPath) . ' 2>&1';
    $out = (string) @shell_exec($cmd);
    @unlink($pubPath);
    $out = trim($out);
    if ($out === '' || strpos(strtolower($out), 'error') !== false || strpos($out, 'not a public key') !== false) {
        return ['ok' => false, 'error' => $out !== '' ? $out : 'ssh-keygen could not read this public key.'];
    }

    $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\n|\r/', $out))));

    return ['ok' => true, 'lines' => $lines];
}

/**
 * Split a single "public key" paste into PEM vs OpenSSH, or return an error (auto mode only).
 *
 * @return array{pem: string, openssh: string, detected: ?string, error: ?string}
 */
function crypto_classify_verify_public_key(string $raw, string $mode): array {
    $raw = trim($raw);
    $empty = ['pem' => '', 'openssh' => '', 'detected' => null, 'error' => null];
    if ($raw === '') {
        return $empty;
    }

    $mode = strtolower($mode);
    if (!in_array($mode, ['auto', 'pem', 'openssh'], true)) {
        $mode = 'auto';
    }

    if ($mode === 'pem') {
        return ['pem' => $raw, 'openssh' => '', 'detected' => 'pem', 'error' => null];
    }
    if ($mode === 'openssh') {
        $lines = preg_split('/\r\n|\n|\r/', $raw);
        $first = '';
        foreach ($lines as $ln) {
            $ln = trim((string) $ln);
            if ($ln !== '') {
                $first = $ln;
                break;
            }
        }

        return ['pem' => '', 'openssh' => $first, 'detected' => 'openssh', 'error' => $first === '' ? 'OpenSSH public key line is empty.' : null];
    }

    if (preg_match('/-----BEGIN\s+(?:RSA\s+)?PUBLIC\s+KEY-----/i', $raw)
        || preg_match('/-----BEGIN\s+EC\s+PUBLIC\s+KEY-----/i', $raw)) {
        return ['pem' => $raw, 'openssh' => '', 'detected' => 'pem', 'error' => null];
    }

    $lines = preg_split('/\r\n|\n|\r/', $raw);
    $first = '';
    foreach ($lines as $ln) {
        $ln = trim((string) $ln);
        if ($ln !== '') {
            $first = $ln;
            break;
        }
    }
    // Use # delimiters: / inside [A-Za-z0-9+/] would end a /.../ pattern early (preg "Unknown modifier").
    if ($first !== '' && preg_match('#^(ssh-rsa|ssh-ed25519|ssh-dss|ecdsa-sha2-[a-z0-9]+)\s+[A-Za-z0-9+/]+=*(\s+.*)?$#', $first)) {
        return ['pem' => '', 'openssh' => $first, 'detected' => 'openssh', 'error' => null];
    }

    return [
        'pem' => '',
        'openssh' => '',
        'detected' => null,
        'error' => 'Could not tell if this is PEM or an OpenSSH public line. Choose <strong>PEM</strong> or <strong>OpenSSH one-line</strong> under Public key format, or check the paste.',
    ];
}

function handle_ssh_key_verify(array $req): string {
    $maxLen = 524288;
    $publicUnified = trim((string) req_get($req, 'verify_public_input', ''));
    $publicFormat = strtolower((string) req_get($req, 'verify_public_format', 'auto'));
    $publicPemLegacy = trim((string) req_get($req, 'verify_public_pem', ''));
    $publicOpensshLegacy = trim((string) req_get($req, 'verify_openssh_public', ''));
    $privatePem = trim((string) req_get($req, 'verify_private_pem', ''));
    $pass = trim((string) req_get($req, 'verify_private_passphrase', ''));

    $publicPem = '';
    $publicOpenssh = '';
    $detectNote = '';

    if ($publicUnified !== '') {
        if ($publicPemLegacy !== '' || $publicOpensshLegacy !== '') {
            return formatOutput('Use either the single <strong>Public key</strong> field or the legacy split fields, not both.', type: 'danger');
        }
        if (strlen($publicUnified) > $maxLen) {
            return formatOutput('Key material is too large.', type: 'danger');
        }
        $classified = crypto_classify_verify_public_key($publicUnified, $publicFormat);
        if (($classified['error'] ?? null) !== null && (string) $classified['error'] !== '') {
            return formatOutput((string) $classified['error'], type: 'danger');
        }
        $publicPem = (string) $classified['pem'];
        $publicOpenssh = (string) $classified['openssh'];
        if ($publicFormat === 'auto' && ($classified['detected'] ?? null) !== null) {
            $detectNote = $classified['detected'] === 'pem' ? 'PEM public' : 'OpenSSH one-line';
        }
    } else {
        $publicPem = $publicPemLegacy;
        $publicOpenssh = $publicOpensshLegacy;
    }

    if (strlen($publicPem) > $maxLen || strlen($publicOpenssh) > $maxLen || strlen($privatePem) > $maxLen) {
        return formatOutput('Key material is too large.', type: 'danger');
    }

    if ($publicPem === '' && $publicOpenssh === '' && $privatePem === '') {
        return formatOutput('Paste at least one of: a public key (PEM or OpenSSH), or a PEM private key.', type: 'danger');
    }

    $intro = 'Validation uses OpenSSL on the server and <code>ssh-keygen</code> for OpenSSH fingerprints when available. Private keys are not stored. Results follow the same order as the form (public checks, then private).';
    if ($detectNote !== '') {
        $intro .= ' <strong>Auto-detected public format:</strong> ' . htmlspecialchars($detectNote, ENT_QUOTES, 'UTF-8') . '.';
    }
    $output = formatOutput($intro, type: 'info');

    $derivedPublic = null;
    $privateSection = '';
    if ($privatePem !== '') {
        $pv = crypto_verify_pem_private($privatePem, $pass);
        if (!$pv['ok']) {
            $privateSection = formatOutput('<strong>PEM private key:</strong> ' . htmlspecialchars((string) $pv['error'], ENT_QUOTES, 'UTF-8'), type: 'danger');
        } else {
            $enc = !empty($pv['encrypted']) ? 'yes' : 'no';
            $bits = (int) ($pv['bits'] ?? 0);
            $privateSection = formatOutput(
                '<strong>PEM private key:</strong> valid — ' . htmlspecialchars((string) $pv['summary'], ENT_QUOTES, 'UTF-8')
                . ($bits > 0 ? ' — ' . $bits . ' bits' : '')
                . ' — passphrase protected: ' . $enc,
                type: 'success'
            );
            $derivedPublic = crypto_pem_public_from_private_pem($privatePem, $pass);
        }
    }

    $publicPemSection = '';
    if ($publicPem !== '') {
        $pub = crypto_verify_pem_public($publicPem);
        if (!$pub['ok']) {
            $publicPemSection = formatOutput('<strong>PEM public key:</strong> ' . htmlspecialchars((string) $pub['error'], ENT_QUOTES, 'UTF-8'), type: 'danger');
        } else {
            $bits = (int) ($pub['bits'] ?? 0);
            $publicPemSection = formatOutput(
                '<strong>PEM public key:</strong> valid — ' . htmlspecialchars((string) $pub['summary'], ENT_QUOTES, 'UTF-8')
                . ($bits > 0 ? ' — ' . $bits . ' bits' : ''),
                type: 'success'
            );
        }
    }

    $opensshSection = '';
    if ($publicOpenssh !== '') {
        $insp = crypto_ssh_keygen_inspect_openssh_line($publicOpenssh);
        if (!$insp['ok']) {
            $opensshSection = formatOutput('<strong>OpenSSH public key:</strong> ' . htmlspecialchars((string) $insp['error'], ENT_QUOTES, 'UTF-8'), type: 'warning');
        } else {
            $joined = htmlspecialchars(implode("\n", $insp['lines'] ?? []), ENT_QUOTES, 'UTF-8');
            $opensshSection = formatOutput('<strong>OpenSSH public key (ssh-keygen -l):</strong><pre class="mb-0" style="white-space:pre-wrap;">' . $joined . '</pre>', type: 'success');
        }
    }

    $output .= $publicPemSection . $opensshSection . $privateSection;

    if ($derivedPublic !== null && $publicPem !== '') {
        $match = crypto_pem_strings_equal($derivedPublic, $publicPem);
        $output .= formatOutput(
            '<strong>PEM public vs private:</strong> ' . ($match ? 'public key matches the private key.' : 'public key does <em>not</em> match the private key.'),
            type: $match ? 'success' : 'danger'
        );
    }

    if ($derivedPublic !== null && $publicOpenssh !== '') {
        $conv = crypto_openssh_to_pem_with_ssh_keygen($publicOpenssh);
        if (($conv['ok'] ?? false) !== true) {
            $output .= formatOutput(
                '<strong>OpenSSH public vs private:</strong> could not convert OpenSSH line to PEM to compare — '
                . htmlspecialchars((string) ($conv['error'] ?? 'unknown error'), ENT_QUOTES, 'UTF-8'),
                type: 'warning'
            );
        } else {
            $pemFromSsh = (string) $conv['pem'];
            $match = crypto_pem_strings_equal($derivedPublic, $pemFromSsh);
            $output .= formatOutput(
                '<strong>OpenSSH public vs private:</strong> ' . ($match ? 'OpenSSH public key matches the private key.' : 'OpenSSH public key does <em>not</em> match the private key.'),
                type: $match ? 'success' : 'danger'
            );
        }
    }

    return $output;
}

function handle_keypair_sign_verify(array $req): string {
    $mode = strtolower((string) req_get($req, 'keypair_sign_mode', 'sign'));
    $message = (string) req_get($req, 'keypair_message', '');
    $maxMsg = 262144;
    if (strlen($message) > $maxMsg) {
        return formatOutput('Message is too large (max ' . $maxMsg . ' bytes).', type: 'danger');
    }

    if ($mode === 'sign') {
        $privPem = trim((string) req_get($req, 'keypair_private_pem', ''));
        $pass = trim((string) req_get($req, 'keypair_private_passphrase', ''));
        if ($privPem === '') {
            return formatOutput('Private key PEM is required to sign.', type: 'danger');
        }

        $res = openssl_pkey_get_private($privPem, $pass !== '' ? $pass : '');
        if ($res === false) {
            return formatOutput('Could not load private key (check PEM and passphrase).', type: 'danger');
        }

        $digest = crypto_openssl_sign_verify_algorithm_for_key($res);
        $digestLabel = crypto_digest_label($digest);
        $sig = '';
        $signed = crypto_openssl_sign_rsa_padding_fallback($message, $sig, $res, $digest);
        if (!$signed['ok']) {
            $hint = (crypto_openssl_key_may_be_rsa_for_pss_retry($res) && PHP_VERSION_ID < 80500)
                ? ' RSA PSS-only keys need PHP 8.5+ for RSASSA-PSS signing here.'
                : '';

            return formatOutput(
                'Signing failed for this key type (RSA/EC/Ed25519 required), or the key cannot use the default RSA padding. RSA-PSS-only keys need RSASSA-PSS (PHP 8.5+).' . $hint,
                type: 'danger'
            );
        }

        $b64 = base64_encode($sig);
        $paddingHtml = '';
        if (($signed['rsa_padding'] ?? null) === 'pss') {
            $paddingHtml = ' <strong>RSA RSASSA-PSS</strong> padding — verify on PHP 8.5+ with the same message and key.';
        } elseif (($signed['rsa_padding'] ?? null) === 'pkcs1') {
            $paddingHtml = ' RSA PKCS#1 v1.5 padding.';
        }
        $info = formatOutput(
            'Signed with OpenSSL using <strong>' . htmlspecialchars($digestLabel, ENT_QUOTES, 'UTF-8') . '</strong> (chosen for this key type).' . $paddingHtml . ' Verify with the matching public key and the same message.',
            type: 'info'
        );

        return $info . crypto_render_key_output([
            [
                'label' => 'Signature (base64)',
                'content' => $b64,
                'filename' => 'signature.b64.txt',
            ],
        ], 'Sign result');
    }

    if ($mode === 'verify') {
        $pubPem = trim((string) req_get($req, 'keypair_public_pem', ''));
        $sigB64 = trim((string) req_get($req, 'keypair_signature_b64', ''));
        if ($pubPem === '') {
            return formatOutput('Public key PEM is required to verify.', type: 'danger');
        }
        if ($sigB64 === '') {
            return formatOutput('Signature (base64) is required.', type: 'danger');
        }

        $sig = base64_decode($sigB64, true);
        if ($sig === false || $sig === '') {
            return formatOutput('Signature is not valid base64.', type: 'danger');
        }

        $pub = openssl_pkey_get_public($pubPem);
        if ($pub === false) {
            return formatOutput('Could not load public key PEM.', type: 'danger');
        }

        $digest = crypto_openssl_sign_verify_algorithm_for_key($pub);
        $ok = crypto_openssl_verify_rsa_padding_fallback($message, $sig, $pub, $digest);
        if ($ok === 1) {
            return formatOutput(
                '<strong>Signature valid.</strong> Digest: ' . htmlspecialchars(crypto_digest_label($digest), ENT_QUOTES, 'UTF-8'),
                type: 'success'
            );
        }
        if ($ok === 0) {
            return formatOutput('Signature does <strong>not</strong> verify (wrong key, message, or signature).', type: 'danger');
        }

        return formatOutput('OpenSSL could not verify (error).', type: 'danger');
    }

    return formatOutput('Invalid mode. Use sign or verify.', type: 'danger');
}

function handle_keypair_generate(array $req): string {
    $mode = (string) req_get($req, 'generation_mode', 'server');
    $mode = strtolower($mode) ?: 'server';

    $algorithmRequest = req_get($req, 'algorithm', 'ed25519');
    $algorithm = is_string($algorithmRequest) ? $algorithmRequest : 'ed25519';
    $algorithms = crypto_resolve_requested_algorithms($algorithm);
    if (empty($algorithms)) {
        return formatOutput("No supported algorithm selected for key generation.", type: "danger");
    }

    $passphraseResult = crypto_req_optional_passphrase($req);
    if (!($passphraseResult['ok'] ?? false)) {
        return formatOutput((string) ($passphraseResult['error'] ?? 'Invalid passphrase.'), type: 'danger');
    }
    $passphrase = (string) $passphraseResult['passphrase'];

    $rsaBits = req_int($req, 'rsa_bits', 4096);
    $curve = (string) req_get($req, 'ecdsa_curve', 'prime256v1');

    $modeLabel = $mode === 'client'
        ? 'client-only (WebCrypto)'
        : ($mode === 'auto' ? 'auto (resolved to server-side OpenSSL for this run)' : 'server-side (OpenSSL)');
    $output = formatOutput(
        "Keypair generation mode: " . htmlspecialchars($modeLabel, ENT_QUOTES, 'UTF-8'),
        type: "info"
    );
    foreach ($algorithms as $algo) {
        $result = crypto_generate_keypair($algo, $rsaBits, $curve, $passphrase);
        if (!$result['ok']) {
            $output .= formatOutput((string) $result['error'], type: "warning");
            continue;
        }

        $suffix = $algo === 'rsa' ? "-{$rsaBits}" : ($algo === 'ecdsa' ? "-{$curve}" : '');
        $items = [
            [
                'label' => strtoupper($algo) . ' Public Key (PEM)',
                'content' => (string) $result['public_pem'],
                'filename' => "public-{$algo}{$suffix}.pem",
            ],
            [
                'label' => strtoupper($algo) . ' Private Key (PEM)',
                'content' => (string) $result['private_pem'],
                'filename' => "private-{$algo}{$suffix}.pem",
            ],
        ];
        $output .= crypto_render_key_output($items, strtoupper($algo) . " Keypair");
    }

    return $output === '' ? formatOutput("Unable to generate any keypairs.", type: "danger") : $output;
}

function handle_pem_openssh_convert(array $req): string {
    $mode = (string) req_get($req, 'convert_mode', 'pem_to_openssh');
    $comment = trim((string) req_get($req, 'ssh_comment', 'generated-by-phprand'));
    if (strlen($comment) > 200) {
        return formatOutput("SSH comment must be at most 200 characters.", type: "danger");
    }

    if ($mode === 'pem_to_openssh') {
        $pem = trim((string) req_get($req, 'public_pem', ''));
        if ($pem === '') {
            return formatOutput("Public PEM input is required.", type: "danger");
        }
        $converted = crypto_public_pem_to_openssh($pem, $comment);
        if (($converted['ok'] ?? false) !== true) {
            return formatOutput((string) ($converted['error'] ?? 'Conversion failed.'), type: "danger");
        }
        return crypto_render_key_output([
            [
                'label' => 'OpenSSH Public Key',
                'content' => (string) $converted['line'],
                'filename' => 'converted.pub',
            ],
        ], 'PEM -> OpenSSH');
    }

    if ($mode === 'openssh_to_pem') {
        $openssh = trim((string) req_get($req, 'openssh_public', ''));
        if ($openssh === '') {
            return formatOutput("OpenSSH public key input is required.", type: "danger");
        }
        $converted = crypto_openssh_to_pem_with_ssh_keygen($openssh);
        if (($converted['ok'] ?? false) !== true) {
            return formatOutput((string) ($converted['error'] ?? 'Conversion failed.'), type: "danger");
        }
        return crypto_render_key_output([
            [
                'label' => 'PEM Public Key',
                'content' => (string) $converted['pem'],
                'filename' => 'converted-public.pem',
            ],
        ], 'OpenSSH -> PEM');
    }

    return formatOutput("Invalid converter mode selected.", type: "danger");
}

function handle_crypto_diagnostics(array $req): string {
    $algorithms = crypto_available_key_algorithms();
    $rows = [];
    $okBadge = "<span class='badge bg-success text-white'>" . icon('circle-check') . " OK</span>";
    $warnBadge = "<span class='badge bg-warning text-dark'>" . icon('triangle-alert') . " Warning</span>";
    $errBadge = "<span class='badge bg-danger text-white'>" . icon('circle-x') . " Error</span>";

    foreach (['rsa', 'ecdsa', 'ed25519'] as $algo) {
        if (!in_array($algo, $algorithms, true)) {
            $rows[] = "<tr><td>" . strtoupper($algo) . "</td><td>{$warnBadge}</td><td>{$warnBadge}</td></tr>";
            continue;
        }
        $generated = crypto_generate_keypair($algo);
        if (($generated['ok'] ?? false) !== true) {
            $rows[] = "<tr><td>" . strtoupper($algo) . "</td><td>{$errBadge}</td><td>{$warnBadge}</td></tr>";
            continue;
        }
        $openssh = crypto_public_pem_to_openssh((string) $generated['public_pem']);
        $opensshStatus = (($openssh['ok'] ?? false) === true) ? $okBadge : $warnBadge;
        $rows[] = "<tr><td>" . strtoupper($algo) . "</td><td>{$okBadge}</td><td>{$opensshStatus}</td></tr>";
    }

    $sshKeygenPath = function_exists('shell_exec')
        ? trim((string) @shell_exec('command -v ssh-keygen 2>/dev/null'))
        : '';
    $sshKeygenStatus = $sshKeygenPath !== ''
        ? "<span class='badge bg-success text-white me-2'>" . icon('circle-check') . " OK</span><code>" . htmlspecialchars($sshKeygenPath, ENT_QUOTES, 'UTF-8') . "</code>"
        : "<span class='badge bg-warning text-dark'>" . icon('triangle-alert') . " Not found</span>";

    $output = "<div class='card border-info mb-3'><h5 class='card-header'>Crypto Runtime Diagnostics (Server)</h5><div class='card-body'>";
    $output .= "<div class='mb-3'><strong>Available key algorithms:</strong> " . htmlspecialchars(implode(', ', $algorithms), ENT_QUOTES, 'UTF-8') . "</div>";
    $output .= "<div class='mb-3'><strong>ssh-keygen binary:</strong> {$sshKeygenStatus}</div>";
    $output .= "<div class='table-responsive'><table class='table table-dark table-striped'><thead><tr><th>Algorithm</th><th>OpenSSL Keygen</th><th>OpenSSH Export</th></tr></thead><tbody>" . implode('', $rows) . "</tbody></table></div>";
    $output .= "</div></div>";

    // Placeholder container for client-side diagnostics; populated by JS on the crypto diagnostics page.
    $output .= "<div id='clientCryptoDiagnosticsRoot' class='mt-3'></div>";

    return $output;
}

function handle_ssh_keygen(array $req): string {
    $mode = (string) req_get($req, 'generation_mode', 'server');
    $mode = strtolower($mode) ?: 'server';
    $comment = trim((string) req_get($req, 'ssh_comment', 'generated-by-phprand'));
    if ($comment !== '' && strlen($comment) > 200) {
        return formatOutput("SSH comment must be at most 200 characters.", type: "danger");
    }

    $algorithmRequest = req_get($req, 'algorithm', 'ed25519');
    $algorithm = is_string($algorithmRequest) ? $algorithmRequest : 'ed25519';
    $algorithms = crypto_resolve_requested_algorithms($algorithm);
    if (empty($algorithms)) {
        return formatOutput("No supported algorithm selected for key generation.", type: "danger");
    }

    $passphraseResult = crypto_req_optional_passphrase($req);
    if (!($passphraseResult['ok'] ?? false)) {
        return formatOutput((string) ($passphraseResult['error'] ?? 'Invalid passphrase.'), type: 'danger');
    }
    $passphrase = (string) $passphraseResult['passphrase'];

    $rsaBits = req_int($req, 'rsa_bits', 4096);
    $curve = (string) req_get($req, 'ecdsa_curve', 'prime256v1');

    $modeLabel = $mode === 'client'
        ? 'client-only (WebCrypto)'
        : ($mode === 'auto' ? 'auto (server-preferred for SSH / OpenSSH output)' : 'server-side (OpenSSL)');

    $output = '';
    $output .= formatOutput(
        "SSH generation mode: " . htmlspecialchars($modeLabel, ENT_QUOTES, 'UTF-8'),
        type: "info"
    );
    $output .= formatOutput(
        "Generated PEM key material and OpenSSH public keys when supported. Comment: " . htmlspecialchars($comment, ENT_QUOTES, 'UTF-8'),
        type: "info"
    );

    foreach ($algorithms as $algo) {
        $result = crypto_generate_keypair($algo, $rsaBits, $curve, $passphrase);
        if (!$result['ok']) {
            $output .= formatOutput((string) $result['error'], type: "warning");
            continue;
        }

        $suffix = $algo === 'rsa' ? "-{$rsaBits}" : ($algo === 'ecdsa' ? "-{$curve}" : '');
        $publicPem = (string) $result['public_pem'];
        $items = [
            [
                'label' => strtoupper($algo) . ' Public Key (PEM)',
                'content' => $publicPem,
                'filename' => "public-{$algo}{$suffix}.pem",
                'ssh_output_slot' => 'pem-public',
            ],
        ];

        $sshLine = crypto_public_pem_to_openssh($publicPem, $comment);
        if (($sshLine['ok'] ?? false) === true) {
            $items[] = [
                'label' => strtoupper($algo) . ' Public Key (OpenSSH)',
                'content' => (string) $sshLine['line'],
                'filename' => "public-{$algo}{$suffix}.pub",
                'ssh_output_slot' => 'openssh-public',
            ];
        } else {
            $output .= formatOutput(
                strtoupper($algo) . ': ' . (string) ($sshLine['error'] ?? 'OpenSSH export unavailable.'),
                type: "warning"
            );
        }

        $items[] = [
            'label' => strtoupper($algo) . ' Private Key (PEM)',
            'content' => (string) $result['private_pem'],
            'filename' => "private-{$algo}{$suffix}.pem",
            'ssh_output_slot' => 'private-pem',
        ];

        $output .= crypto_render_ssh_key_output($items, strtoupper($algo) . ' SSH Key Material');
    }

    return $output;
}

function handle_csr_generate(array $req): string {
    $algorithm = (string) req_get($req, 'algorithm', 'rsa');
    if ($algorithm === 'all-available') {
        $algorithm = 'rsa';
    }
    $resolved = crypto_resolve_requested_algorithms($algorithm);
    if (empty($resolved)) {
        return formatOutput("Selected algorithm is not supported for CSR generation.", type: "danger");
    }
    $algorithm = $resolved[0];

    $passphraseResult = crypto_req_optional_passphrase($req);
    if (!($passphraseResult['ok'] ?? false)) {
        return formatOutput((string) ($passphraseResult['error'] ?? 'Invalid passphrase.'), type: 'danger');
    }
    $passphrase = (string) $passphraseResult['passphrase'];

    $rsaBits = req_int($req, 'rsa_bits', 4096);
    $curve = (string) req_get($req, 'ecdsa_curve', 'prime256v1');
    $keyResult = crypto_generate_keypair($algorithm, $rsaBits, $curve, $passphrase);
    if (!$keyResult['ok']) {
        return formatOutput((string) $keyResult['error'], type: "danger");
    }

    $cn = trim((string) req_get($req, 'csr_cn', ''));
    if ($cn === '') {
        return formatOutput("Common Name (CN) is required for CSR generation.", type: "danger");
    }

    $dn = [
        'commonName' => $cn,
        'organizationName' => trim((string) req_get($req, 'csr_o', '')),
        'organizationalUnitName' => trim((string) req_get($req, 'csr_ou', '')),
        'countryName' => trim((string) req_get($req, 'csr_c', '')),
        'stateOrProvinceName' => trim((string) req_get($req, 'csr_st', '')),
        'localityName' => trim((string) req_get($req, 'csr_l', '')),
        'emailAddress' => trim((string) req_get($req, 'csr_email', '')),
    ];
    $dn = array_filter($dn, fn($v) => $v !== '');

    $privateHandle = openssl_pkey_get_private((string) $keyResult['private_pem'], $passphrase);
    if ($privateHandle === false) {
        return formatOutput("Unable to load generated private key for CSR creation.", type: "danger");
    }

    // Ed25519 signs without a separate digest; OpenSSL rejects sha256 for it ("invalid digest").
    $csr = openssl_csr_new($dn, $privateHandle, ['digest_alg' => $algorithm === 'ed25519' ? 'null' : 'sha256']);
    if ($csr === false) {
        return formatOutput("Unable to generate CSR with provided subject fields.", type: "danger");
    }

    $csrPem = '';
    if (!openssl_csr_export($csr, $csrPem) || $csrPem === '') {
        return formatOutput("Unable to export CSR in PEM format.", type: "danger");
    }

    $suffix = $algorithm === 'rsa' ? "-{$rsaBits}" : ($algorithm === 'ecdsa' ? "-{$curve}" : '');
    $items = [
        [
            'label' => "CSR (PEM)",
            'content' => $csrPem,
            'filename' => "request-{$algorithm}{$suffix}.csr.pem",
        ],
        [
            'label' => strtoupper($algorithm) . " Public Key (PEM)",
            'content' => (string) $keyResult['public_pem'],
            'filename' => "public-{$algorithm}{$suffix}.pem",
        ],
        [
            'label' => strtoupper($algorithm) . " Private Key (PEM)",
            'content' => (string) $keyResult['private_pem'],
            'filename' => "private-{$algorithm}{$suffix}.pem",
        ],
    ];

    return crypto_render_key_output($items, "CSR + Key Material");
}

/**
 * Handle JWT requests: decode, verify, and sign (HMAC algorithms)
 *
 * @param array $req Request array containing JWT inputs
 * @return string Formatted HTML with JWT results
 */
function handle_jwt(array $req): string {
    $mode = req_get($req, 'jwt_mode', 'decode');
    $allowedModes = ['decode', 'verify', 'sign'];
    if (!in_array($mode, $allowedModes, true)) {
        return formatOutput("Invalid JWT mode selected.", type: "danger");
    }

    if ($mode === 'sign') {
        $secret = (string) req_get($req, 'jwt_secret', '');
        if ($secret === '') {
            return formatOutput("Secret is required for signing.", type: "danger");
        }

        $alg = req_get($req, 'jwt_alg', 'HS256');
        if (!in_array($alg, ['HS256', 'HS384', 'HS512'], true)) {
            return formatOutput("Only HS256/HS384/HS512 are supported for signing.", type: "danger");
        }

        $payloadJson = trim((string) req_get($req, 'jwt_payload', ''));
        if ($payloadJson === '') {
            return formatOutput("Payload JSON is required for signing.", type: "danger");
        }
        $payload = json_decode($payloadJson, true);
        if (!is_array($payload)) {
            return formatOutput("Payload must be valid JSON object.", type: "danger");
        }

        $headerJson = trim((string) req_get($req, 'jwt_header', ''));
        $header = ['typ' => 'JWT', 'alg' => $alg];
        if ($headerJson !== '') {
            $customHeader = json_decode($headerJson, true);
            if (!is_array($customHeader)) {
                return formatOutput("Header must be valid JSON object.", type: "danger");
            }
            $header = array_merge($header, $customHeader);
            $header['alg'] = $alg;
        }

        $token = jwt_build_hmac($header, $payload, $secret, $alg);
        return output_copyable($token, "Signed JWT", ['inputName' => 'jwt_token']);
    }

    $token = trim((string) req_get($req, 'jwt_token', ''));
    if ($token === '') {
        return formatOutput("JWT token is required.", type: "danger");
    }

    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return formatOutput("Invalid JWT format. Expected header.payload.signature", type: "danger");
    }

    [$headerB64, $payloadB64, $sigB64] = $parts;
    $headerJson = jwt_b64url_decode($headerB64);
    $payloadJson = jwt_b64url_decode($payloadB64);
    if ($headerJson === false || $payloadJson === false) {
        return formatOutput("Invalid base64url section in token.", type: "danger");
    }

    $header = json_decode($headerJson, true);
    $payload = json_decode($payloadJson, true);
    if (!is_array($header) || !is_array($payload)) {
        return formatOutput("JWT header/payload must be valid JSON.", type: "danger");
    }

    $output = output_copyable(json_encode($header, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "Header");
    $output .= output_copyable(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "Payload", ['inputName' => 'jwt_payload']);
    $output .= output_copyable($sigB64, "Signature (base64url)");

    if ($mode === 'verify') {
        $secret = (string) req_get($req, 'jwt_secret', '');
        if ($secret === '') {
            return $output . formatOutput("Secret is required to verify signature.", type: "warning");
        }
        $alg = (string) ($header['alg'] ?? '');
        if (!in_array($alg, ['HS256', 'HS384', 'HS512'], true)) {
            return $output . formatOutput("Verify currently supports HMAC JWTs only (HS256/HS384/HS512).", type: "warning");
        }
        $isValid = jwt_verify_hmac($token, $secret, $alg);
        $output .= formatOutput(
            $isValid ? "Signature is valid ({$alg})." : "Signature verification failed ({$alg}).",
            type: $isValid ? "success" : "danger"
        );

        if (isset($payload['exp']) && is_numeric($payload['exp'])) {
            $expired = time() >= (int) $payload['exp'];
            $output .= formatOutput(
                $expired ? "Token is expired (exp claim)." : "Token is not expired (exp claim).",
                type: $expired ? "warning" : "info"
            );
        }
    }

    return $output;
}

function jwt_build_hmac(array $header, array $payload, string $secret, string $alg): string {
    $headerEncoded = jwt_b64url_encode(json_encode($header, JSON_UNESCAPED_SLASHES));
    $payloadEncoded = jwt_b64url_encode(json_encode($payload, JSON_UNESCAPED_SLASHES));
    $signingInput = $headerEncoded . "." . $payloadEncoded;
    $signature = jwt_sign_hmac($signingInput, $secret, $alg);
    return $signingInput . "." . jwt_b64url_encode($signature);
}

function jwt_verify_hmac(string $token, string $secret, string $alg): bool {
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return false;
    }
    [$headerB64, $payloadB64, $signatureB64] = $parts;
    $expected = jwt_sign_hmac($headerB64 . "." . $payloadB64, $secret, $alg);
    $provided = jwt_b64url_decode($signatureB64);
    if ($provided === false) {
        return false;
    }
    return hash_equals($expected, $provided);
}

function jwt_sign_hmac(string $data, string $secret, string $alg): string {
    $hashAlgo = match ($alg) {
        'HS256' => 'sha256',
        'HS384' => 'sha384',
        'HS512' => 'sha512',
        default => 'sha256',
    };
    return hash_hmac($hashAlgo, $data, $secret, true);
}

function jwt_b64url_encode(string $input): string {
    return rtrim(strtr(base64_encode($input), '+/', '-_'), '=');
}

function jwt_b64url_decode(string $input): string|false {
    $padding = strlen($input) % 4;
    if ($padding > 0) {
        $input .= str_repeat('=', 4 - $padding);
    }
    return base64_decode(strtr($input, '-_', '+/'), true);
}

function gen_uuid4(): string {
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function gen_ulid(): string {
    $timeMs = (int) floor(microtime(true) * 1000);
    $timeBytes = '';
    for ($i = 5; $i >= 0; $i--) {
        $timeBytes .= chr(($timeMs >> ($i * 8)) & 0xff);
    }
    $randomBytes = random_bytes(10);
    return ulid_encode_crockford($timeBytes . $randomBytes);
}

function ulid_encode_crockford(string $bytes): string {
    $alphabet = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';
    $bits = '';
    for ($i = 0; $i < strlen($bytes); $i++) {
        $bits .= str_pad(decbin(ord($bytes[$i])), 8, '0', STR_PAD_LEFT);
    }
    $bits = str_pad($bits, 130, '0', STR_PAD_LEFT);
    $encoded = '';
    for ($i = 0; $i < 130; $i += 5) {
        $chunk = substr($bits, $i, 5);
        $encoded .= $alphabet[bindec($chunk)];
    }
    return substr($encoded, 0, 26);
}

function gen_nanoid(int $length = 21): string {
    $alphabet = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ-_';
    $alphabetLength = strlen($alphabet);
    $mask = (2 << (int) floor(log($alphabetLength - 1, 2))) - 1;
    $step = (int) ceil(1.6 * $mask * $length / $alphabetLength);
    $id = '';

    while (strlen($id) < $length) {
        $bytes = random_bytes($step);
        for ($i = 0; $i < $step; $i++) {
            $index = ord($bytes[$i]) & $mask;
            if ($index < $alphabetLength) {
                $id .= $alphabet[$index];
                if (strlen($id) === $length) {
                    break;
                }
            }
        }
    }
    return $id;
}

// Additional handlers can be added here following the same pattern...
