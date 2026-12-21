<?php

function cli_find_binary(string $binary): string {
    if ($binary === '' || !preg_match('/^[A-Za-z0-9._-]+$/', $binary)) {
        return '';
    }

    if (!function_exists('shell_exec')) {
        return '';
    }

    $path = trim((string) @shell_exec('command -v ' . escapeshellarg($binary) . ' 2>/dev/null'));
    return is_file($path) ? $path : '';
}

function cli_run_command(array $command, ?string $stdin = null): array {
    if (!function_exists('proc_open')) {
        return [
            'ok' => false,
            'error' => 'proc_open() is disabled on this server.',
            'stdout' => '',
            'stderr' => '',
            'exit_code' => 127,
        ];
    }

    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $process = @proc_open($command, $descriptors, $pipes, null, null, ['bypass_shell' => true]);
    if (!is_resource($process)) {
        return [
            'ok' => false,
            'error' => 'Unable to start external process.',
            'stdout' => '',
            'stderr' => '',
            'exit_code' => 127,
        ];
    }

    if (isset($pipes[0])) {
        if ($stdin !== null) {
            fwrite($pipes[0], $stdin);
        }
        fclose($pipes[0]);
    }

    $stdout = isset($pipes[1]) ? (string) stream_get_contents($pipes[1]) : '';
    if (isset($pipes[1])) {
        fclose($pipes[1]);
    }

    $stderr = isset($pipes[2]) ? (string) stream_get_contents($pipes[2]) : '';
    if (isset($pipes[2])) {
        fclose($pipes[2]);
    }

    $exitCode = proc_close($process);

    return [
        'ok' => true,
        'error' => null,
        'stdout' => $stdout,
        'stderr' => $stderr,
        'exit_code' => is_int($exitCode) ? $exitCode : 1,
    ];
}

/**
 * Apply ShellCheck auto-fixes using `shellcheck -f diff` and GNU patch (patch reads the diff on stdin).
 * Updates $scriptPath in place, then returns the full file contents (caller should unlink the temp file).
 *
 * @param  string $scriptPath   Path to the script file (must exist)
 * @param  string $shellcheckPath Absolute path to shellcheck binary
 * @param  list<string> $shellcheckArgs Flags after shellcheck (e.g. --severity=info, --shell=bash)
 * @return string|null Patched script contents, or null if nothing to fix / patch unavailable / failure
 */
function shellcheck_apply_autofix(string $scriptPath, string $shellcheckPath, array $shellcheckArgs): ?string {
    $patchPath = cli_find_binary('patch');
    if ($patchPath === '' || !is_file($scriptPath)) {
        return null;
    }

    $diffCmd = array_merge([$shellcheckPath, '-f', 'diff'], $shellcheckArgs, [$scriptPath]);
    $diffResult = cli_run_command($diffCmd);
    if (($diffResult['ok'] ?? false) !== true) {
        return null;
    }

    $diff = trim((string) ($diffResult['stdout'] ?? ''));
    if ($diff === '' || str_contains($diff, 'none were auto-fixable')) {
        return null;
    }

    $patchCmd = array_merge([$patchPath, '-u', '--batch', '--forward', $scriptPath]);
    $patchResult = cli_run_command($patchCmd, $diff . "\n");
    if (($patchResult['ok'] ?? false) !== true || (int) ($patchResult['exit_code'] ?? 1) !== 0) {
        return null;
    }

    $fixed = @file_get_contents($scriptPath);
    if ($fixed === false) {
        return null;
    }

    return $fixed;
}

function cron_month_labels(): array {
    return [
        1 => 'January',
        2 => 'February',
        3 => 'March',
        4 => 'April',
        5 => 'May',
        6 => 'June',
        7 => 'July',
        8 => 'August',
        9 => 'September',
        10 => 'October',
        11 => 'November',
        12 => 'December',
    ];
}

function cron_weekday_labels(): array {
    return [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];
}

function cron_ordinal(int $value): string {
    $abs = abs($value);
    $mod100 = $abs % 100;
    if ($mod100 >= 11 && $mod100 <= 13) {
        return $value . 'th';
    }

    return match ($abs % 10) {
        1 => $value . 'st',
        2 => $value . 'nd',
        3 => $value . 'rd',
        default => $value . 'th',
    };
}

function cron_join_human(array $items, string $glue = 'and'): string {
    $items = array_values(array_filter(array_map(static fn($item) => trim((string) $item), $items), static fn($item) => $item !== ''));
    $count = count($items);
    if ($count === 0) {
        return '';
    }
    if ($count === 1) {
        return $items[0];
    }
    if ($count === 2) {
        return $items[0] . ' ' . $glue . ' ' . $items[1];
    }

    $last = array_pop($items);
    return implode(', ', $items) . ', ' . $glue . ' ' . $last;
}

function cron_is_wildcard(string $expression): bool {
    $expression = trim($expression);
    return $expression === '*' || $expression === '?';
}

function cron_label_value(string $field, string $value): string {
    $value = trim($value);
    $upper = strtoupper($value);

    if ($field === 'month') {
        $months = cron_month_labels();
        $monthAliases = [
            'JAN' => 1,
            'FEB' => 2,
            'MAR' => 3,
            'APR' => 4,
            'MAY' => 5,
            'JUN' => 6,
            'JUL' => 7,
            'AUG' => 8,
            'SEP' => 9,
            'OCT' => 10,
            'NOV' => 11,
            'DEC' => 12,
        ];
        if (isset($monthAliases[$upper])) {
            return $months[$monthAliases[$upper]];
        }
        if (ctype_digit($value)) {
            $month = intval($value);
            return $months[$month] ?? (string) $month;
        }
    }

    if ($field === 'dow') {
        $weekdays = cron_weekday_labels();
        $dayAliases = [
            'SUN' => 0,
            'MON' => 1,
            'TUE' => 2,
            'WED' => 3,
            'THU' => 4,
            'FRI' => 5,
            'SAT' => 6,
        ];
        if (isset($dayAliases[$upper])) {
            return $weekdays[$dayAliases[$upper]];
        }
        if (ctype_digit($value)) {
            $day = intval($value);
            return $weekdays[$day] ?? (string) $day;
        }
    }

    if (ctype_digit($value)) {
        return (string) intval($value);
    }

    return $value;
}

function cron_describe_token(string $token, string $field): string {
    $token = trim($token);

    $plurals = [
        'minute' => 'minutes',
        'hour' => 'hours',
        'dom' => 'days',
        'month' => 'months',
        'dow' => 'days of the week',
    ];

    if (cron_is_wildcard($token)) {
        return 'every ' . $plurals[$field];
    }

    if ($field === 'dom' && strtoupper($token) === 'L') {
        return 'the last day of the month';
    }

    if ($field === 'dom' && strtoupper($token) === 'LW') {
        return 'the last weekday of the month';
    }

    if ($field === 'dom' && preg_match('/^(\d{1,2})W$/i', $token, $matches)) {
        return 'the weekday nearest to day ' . intval($matches[1]);
    }

    if ($field === 'dow' && preg_match('/^([0-7A-Z]{1,3})L$/i', $token, $matches)) {
        return 'the last ' . cron_label_value('dow', $matches[1]) . ' of the month';
    }

    if ($field === 'dow' && preg_match('/^([0-7A-Z]{1,3})#([1-5])$/i', $token, $matches)) {
        return 'the ' . cron_ordinal((int) $matches[2]) . ' ' . cron_label_value('dow', $matches[1]) . ' of the month';
    }

    if (preg_match('/^\*\/(\d+)$/', $token, $matches)) {
        return 'every ' . intval($matches[1]) . ' ' . $plurals[$field];
    }

    if (preg_match('/^([0-9A-Z]+)-([0-9A-Z]+)\/(\d+)$/i', $token, $matches)) {
        return 'every ' . intval($matches[3]) . ' ' . $plurals[$field] . ' from '
            . cron_label_value($field, $matches[1]) . ' through ' . cron_label_value($field, $matches[2]);
    }

    if (preg_match('/^([0-9A-Z]+)-([0-9A-Z]+)$/i', $token, $matches)) {
        $start = cron_label_value($field, $matches[1]);
        $end = cron_label_value($field, $matches[2]);
        return match ($field) {
            'minute' => 'minutes ' . $start . ' through ' . $end,
            'hour' => 'hours ' . $start . ' through ' . $end,
            'dom' => 'days ' . $start . ' through ' . $end,
            default => $start . ' through ' . $end,
        };
    }

    $label = cron_label_value($field, $token);

    return match ($field) {
        'minute' => 'at minute ' . $label,
        'hour' => 'at hour ' . str_pad((string) intval((string) $label), 2, '0', STR_PAD_LEFT),
        'dom' => 'day ' . $label . ' of the month',
        default => $label,
    };
}

function cron_describe_field(string $expression, string $field): string {
    $tokens = preg_split('/\s*,\s*/', trim($expression));
    if (!is_array($tokens) || $tokens === []) {
        return trim($expression);
    }

    $descriptions = array_map(static fn($token) => cron_describe_token($token, $field), $tokens);
    return cron_join_human($descriptions);
}

function cron_is_simple_value(string $expression): bool {
    return (bool) preg_match('/^[0-9A-Z]+$/i', trim($expression));
}

function cron_time_summary(string $minuteExpression, string $hourExpression): string {
    $minuteExpression = trim($minuteExpression);
    $hourExpression = trim($hourExpression);

    // Step-of-1 (*/1) is the same as * for that field; parsers accept both.
    if (preg_match('/^\*\/1$/', $hourExpression)) {
        $hourExpression = '*';
    }
    if (preg_match('/^\*\/1$/', $minuteExpression)) {
        $minuteExpression = '*';
    }

    if ($minuteExpression === '*' && $hourExpression === '*') {
        return 'Every minute';
    }

    if (preg_match('/^\*\/(\d+)$/', $minuteExpression, $step) && $hourExpression === '*') {
        $n = intval($step[1]);
        return $n === 1 ? 'Every minute' : 'Every ' . $n . ' minutes';
    }

    if (cron_is_simple_value($minuteExpression) && $hourExpression === '*') {
        return 'At minute ' . intval($minuteExpression) . ' past every hour';
    }

    if (cron_is_simple_value($minuteExpression) && preg_match('/^\*\/(\d+)$/', $hourExpression, $step)) {
        return 'At minute ' . intval($minuteExpression) . ' past every ' . intval($step[1]) . ' hours';
    }

    if (cron_is_simple_value($minuteExpression) && cron_is_simple_value($hourExpression) && ctype_digit($minuteExpression) && ctype_digit($hourExpression)) {
        return 'At ' . str_pad((string) intval($hourExpression), 2, '0', STR_PAD_LEFT)
            . ':' . str_pad((string) intval($minuteExpression), 2, '0', STR_PAD_LEFT);
    }

    return 'Runs on a custom schedule';
}

function cron_build_summary(array $parts): string {
    $minute = $parts[0] ?? '*';
    $hour = $parts[1] ?? '*';
    $dayOfMonth = $parts[2] ?? '*';
    $month = $parts[3] ?? '*';
    $dayOfWeek = $parts[4] ?? '*';

    $segments = [cron_time_summary($minute, $hour)];

    if (!cron_is_wildcard($month)) {
        $segments[] = 'in ' . cron_describe_field($month, 'month');
    }

    if (cron_is_wildcard($dayOfMonth) && cron_is_wildcard($dayOfWeek)) {
        $segments[] = 'every day';
    } elseif (!cron_is_wildcard($dayOfMonth) && cron_is_wildcard($dayOfWeek)) {
        $segments[] = 'on ' . cron_describe_field($dayOfMonth, 'dom');
    } elseif (cron_is_wildcard($dayOfMonth) && !cron_is_wildcard($dayOfWeek)) {
        $segments[] = 'on ' . cron_describe_field($dayOfWeek, 'dow');
    } else {
        $segments[] = 'when either ' . cron_describe_field($dayOfMonth, 'dom')
            . ' or ' . cron_describe_field($dayOfWeek, 'dow') . ' matches';
    }

    return rtrim(implode(' ', array_filter($segments)), '.') . '.';
}

/**
 * Validate trim, length, @reboot, and CronExpression construction (shared by crontab tool and syntax validator).
 *
 * @return array{ok: true, reboot: true, trimmed: string}|array{ok: true, reboot: false, trimmed: string, cron: \Cron\CronExpression}|array{ok: false, error: string}
 */
function cron_parse_expression_fields(string $expression): array {
    $expression = trim($expression);
    if ($expression === '') {
        return ['ok' => false, 'error' => 'Cron expression is required.'];
    }
    if (strlen($expression) > 120) {
        return ['ok' => false, 'error' => 'Cron expression is too long. Maximum 120 characters allowed.'];
    }

    // Vixie cron extension: not a repeating 5-field schedule; dragonmantank/cron-expression has no alias.
    if (strcasecmp($expression, '@reboot') === 0) {
        return ['ok' => true, 'reboot' => true, 'trimmed' => '@reboot'];
    }

    try {
        $cron = new \Cron\CronExpression($expression);

        return ['ok' => true, 'reboot' => false, 'trimmed' => $expression, 'cron' => $cron];
    } catch (Throwable $e) {
        return ['ok' => false, 'error' => 'Invalid cron expression: ' . $e->getMessage()];
    }
}

function cron_evaluate_schedule(
    string $expression,
    string $timezone,
    string $referenceRaw = '',
    bool $allowCurrent = false,
    int $runCount = 8
): array {
    $parsed = cron_parse_expression_fields($expression);
    if (!$parsed['ok']) {
        return ['ok' => false, 'error' => $parsed['error']];
    }
    $expression = $parsed['trimmed'];

    if (!in_array($timezone, DateTimeZone::listIdentifiers(), true)) {
        return ['ok' => false, 'error' => 'Invalid timezone selected.'];
    }

    $runCount = max(1, min(20, $runCount));

    try {
        $referenceTime = $referenceRaw !== ''
            ? new DateTime($referenceRaw, new DateTimeZone($timezone))
            : new DateTime('now', new DateTimeZone($timezone));
    } catch (Throwable) {
        return ['ok' => false, 'error' => 'Reference time is invalid. Use a valid local date/time.'];
    }

    if ($parsed['reboot']) {
        return [
            'ok' => true,
            'reboot' => true,
            'expression' => '@reboot',
            'timezone' => $timezone,
            'reference_time' => $referenceTime,
            'run_count' => $runCount,
            'allow_current' => $allowCurrent,
            'cron' => null,
            'parts' => null,
            'normalized_expression' => '@reboot',
            'summary' => 'Runs once when the cron daemon starts (usually after a reboot). This is not a repeating time-based schedule, so calendar “next run” times do not apply.',
            'is_due' => false,
            'previous_run' => null,
            'next_runs' => [],
        ];
    }

    $cron = $parsed['cron'];

    try {
        $parts = $cron->getParts();
        $normalizedExpression = (string) $cron->getExpression();
        $summary = cron_build_summary($parts);
        $isDue = $cron->isDue(clone $referenceTime, $timezone);
        $previousRun = $cron->getPreviousRunDate(clone $referenceTime, 0, $allowCurrent, $timezone);
        $nextRuns = $cron->getMultipleRunDates($runCount, clone $referenceTime, false, $allowCurrent, $timezone);
    } catch (Throwable $e) {
        return ['ok' => false, 'error' => 'Unable to evaluate this cron expression right now: ' . $e->getMessage()];
    }

    return [
        'ok' => true,
        'expression' => $expression,
        'timezone' => $timezone,
        'reference_time' => $referenceTime,
        'run_count' => $runCount,
        'allow_current' => $allowCurrent,
        'cron' => $cron,
        'parts' => $parts,
        'normalized_expression' => $normalizedExpression,
        'summary' => $summary,
        'is_due' => $isDue,
        'previous_run' => $previousRun,
        'next_runs' => $nextRuns,
    ];
}

/**
 * Relative time helpers – parse instants, humanize durations, evaluate offsets.
 */

function relative_time_timezone(string $timezone): array {
    $timezone = trim($timezone);
    if ($timezone === '') {
        $timezone = date_default_timezone_get() ?: 'UTC';
    }
    if (!in_array($timezone, DateTimeZone::listIdentifiers(), true)) {
        return ['ok' => false, 'error' => 'Invalid timezone selected.'];
    }
    return ['ok' => true, 'timezone' => $timezone, 'tz' => new DateTimeZone($timezone)];
}

/**
 * Parse an absolute instant from unix seconds/ms or a date/time string.
 *
 * @return array{ok:bool, datetime?:DateTimeImmutable, error?:string, source?:string}
 */
function relative_time_parse_instant(string $raw, DateTimeZone $tz): array {
    $raw = trim($raw);
    if ($raw === '') {
        return ['ok' => false, 'error' => 'Date/time value is required.'];
    }

    if (preg_match('/^-?\d+$/', $raw)) {
        $num = (int) $raw;
        // Heuristic: 13+ digit values are milliseconds.
        if (abs($num) >= 1_000_000_000_000) {
            $seconds = intdiv($num, 1000);
            $source = 'unix_ms';
        } else {
            $seconds = $num;
            $source = 'unix_s';
        }
        try {
            $dt = (new DateTimeImmutable('@' . $seconds))->setTimezone($tz);
        } catch (Throwable $e) {
            return ['ok' => false, 'error' => 'Invalid unix timestamp: ' . $e->getMessage()];
        }
        return ['ok' => true, 'datetime' => $dt, 'source' => $source];
    }

    // Normalize "datetime-local" style (YYYY-MM-DDTHH:MM[:SS]) for DateTime.
    $normalized = str_replace('T', ' ', $raw);
    try {
        $dt = new DateTimeImmutable($normalized, $tz);
    } catch (Throwable $e) {
        return ['ok' => false, 'error' => 'Could not parse date/time: ' . $e->getMessage()];
    }
    return ['ok' => true, 'datetime' => $dt, 'source' => 'datetime'];
}

/**
 * Parse a relative expression (strtotime-style) relative to a reference instant.
 *
 * @return array{ok:bool, datetime?:DateTimeImmutable, error?:string}
 */
function relative_time_parse_expression(string $expression, DateTimeImmutable $reference): array {
    $expression = trim($expression);
    if ($expression === '') {
        return ['ok' => false, 'error' => 'Relative expression is required.'];
    }

    // Reject pure numbers here – those belong in absolute parse.
    if (preg_match('/^-?\d+(\.\d+)?$/', $expression)) {
        return ['ok' => false, 'error' => 'That looks like a number. Use Absolute → Relative for unix timestamps, or add a unit (e.g. "+3 hours").'];
    }

    try {
        $dt = $reference->modify($expression);
    } catch (Throwable $e) {
        return ['ok' => false, 'error' => 'Invalid relative expression: ' . $e->getMessage()];
    }
    if ($dt === false) {
        return ['ok' => false, 'error' => 'Could not evaluate relative expression. Try forms like "2 days ago", "+3 hours", or "next Monday".'];
    }
    return ['ok' => true, 'datetime' => $dt];
}

/**
 * Build a relative DateTime from amount + unit + direction.
 *
 * @return array{ok:bool, datetime?:DateTimeImmutable, expression?:string, error?:string}
 */
function relative_time_apply_offset(
    DateTimeImmutable $reference,
    float $amount,
    string $unit,
    string $direction
): array {
    $units = [
        'seconds' => 'seconds',
        'minutes' => 'minutes',
        'hours' => 'hours',
        'days' => 'days',
        'weeks' => 'weeks',
        'months' => 'months',
        'years' => 'years',
    ];
    if (!isset($units[$unit])) {
        return ['ok' => false, 'error' => 'Invalid offset unit.'];
    }
    if (!is_finite($amount)) {
        return ['ok' => false, 'error' => 'Offset amount must be a finite number.'];
    }

    $abs = abs($amount);
    // Prefer integer wording when possible for modify() friendliness.
    $amountStr = (floor($abs) == $abs) ? (string) (int) $abs : rtrim(rtrim(sprintf('%.6F', $abs), '0'), '.');

    // For "ago", use "X unit ago" which strtotime handles; for future use "+X unit".
    if ($direction === 'ago' || $direction === 'before') {
        $expression = $amountStr . ' ' . $units[$unit] . ' ago';
    } else {
        $expression = '+' . $amountStr . ' ' . $units[$unit];
    }

    $parsed = relative_time_parse_expression($expression, $reference);
    if (!$parsed['ok']) {
        return $parsed;
    }
    return ['ok' => true, 'datetime' => $parsed['datetime'], 'expression' => $expression];
}

/**
 * Short human relative phrase between reference and target.
 */
function relative_time_humanize(DateTimeInterface $target, DateTimeInterface $reference): string {
    $diffSeconds = $target->getTimestamp() - $reference->getTimestamp();
    $abs = abs($diffSeconds);

    if ($abs < 5) {
        return 'just now';
    }

    $units = [
        ['year', 31536000],
        ['month', 2628000],
        ['week', 604800],
        ['day', 86400],
        ['hour', 3600],
        ['minute', 60],
        ['second', 1],
    ];

    $value = 0;
    $label = 'second';
    foreach ($units as [$name, $factor]) {
        if ($abs >= $factor) {
            $value = (int) floor($abs / $factor);
            $label = $name;
            break;
        }
    }
    if ($value !== 1) {
        $label .= 's';
    }

    if ($diffSeconds < 0) {
        return $value . ' ' . $label . ' ago';
    }
    return 'in ' . $value . ' ' . $label;
}

/**
 * Calendar-style interval breakdown (years…seconds) via DateTime::diff.
 *
 * @return array{interval:DateInterval, parts:array<string,int>, signed_seconds:int, human:string, precise:string}
 */
function relative_time_diff_details(DateTimeInterface $from, DateTimeInterface $to): array {
    $fromImm = $from instanceof DateTimeImmutable ? $from : DateTimeImmutable::createFromInterface($from);
    $toImm = $to instanceof DateTimeImmutable ? $to : DateTimeImmutable::createFromInterface($to);
    $interval = $fromImm->diff($toImm);
    $signedSeconds = $toImm->getTimestamp() - $fromImm->getTimestamp();

    $parts = [
        'years' => (int) $interval->y,
        'months' => (int) $interval->m,
        'days' => (int) $interval->d,
        'hours' => (int) $interval->h,
        'minutes' => (int) $interval->i,
        'seconds' => (int) $interval->s,
    ];

    $chunks = [];
    foreach ($parts as $name => $val) {
        if ($val === 0) {
            continue;
        }
        $label = $val === 1 ? rtrim($name, 's') : $name;
        if ($name === 'months' && $val === 1) {
            $label = 'month';
        }
        $chunks[] = $val . ' ' . $label;
    }
    if ($chunks === []) {
        $precise = '0 seconds';
    } else {
        $precise = implode(', ', $chunks);
    }

    $human = relative_time_humanize($toImm, $fromImm);

    return [
        'interval' => $interval,
        'parts' => $parts,
        'signed_seconds' => $signedSeconds,
        'human' => $human,
        'precise' => $precise,
        'inverted' => (bool) $interval->invert,
    ];
}

/**
 * Format an instant for display / copy in several common formats.
 *
 * @return array<string,string>
 */
function relative_time_format_instant(DateTimeImmutable $dt): array {
    return [
        'iso8601' => $dt->format('c'),
        'rfc2822' => $dt->format('r'),
        'local' => $dt->format('Y-m-d H:i:s T'),
        'unix' => (string) $dt->getTimestamp(),
        'unix_ms' => (string) ($dt->getTimestamp() * 1000),
    ];
}

/** What every count in the Token Calculator covers. */
const LLM_TOKEN_SCOPE_NOTE = 'Counts are for the text only: BOS, role and chat-template tokens are not included, and special tokens written in the text count as ordinary text.';

/** Encodings counted by HfBpeEncoder instead of TiktokenBpeEncoder (data in includes/data/tokenizers/). */
const LLM_HF_ENCODINGS = ['deepseek_v4', 'gemma4', 'qwen3'];

/**
 * Average characters and words per token for the Token Calculator's Convert tab, before the
 * model's factor. English is the usual rule of thumb; code was measured on this repo's JS and
 * PHP with the bundled tokenizers (3.3-3.8 characters, 0.34-0.40 words).
 */
const TOKEN_CONVERT_RATIOS = [
    'english' => ['label' => 'English text', 'chars' => 4, 'words' => 0.75],
    'code' => ['label' => 'Source code', 'chars' => 3.6, 'words' => 0.4],
];

/**
 * Encoder for a tiktoken encoding (o200k_base, cl100k_base, ...) or one of LLM_HF_ENCODINGS.
 * Vocab files are shipped in includes/data/ so nothing is downloaded at runtime; each encoding is
 * loaded the first time it is used. Throws if it cannot be loaded.
 */
function llm_encoder(string $encoding): BpeEncoder {
    static $encoders = [];
    if (!isset($encoders[$encoding])) {
        if (in_array($encoding, LLM_HF_ENCODINGS, true)) {
            require_once __DIR__ . '/hf_bpe_encoder.php';
            $encoders[$encoding] = new HfBpeEncoder($encoding, __DIR__ . '/data/tokenizers');
        } else {
            require_once __DIR__ . '/tiktoken_bpe_encoder.php';
            $encoders[$encoding] = new TiktokenBpeEncoder($encoding, __DIR__ . '/data/tiktoken');
        }
    }
    return $encoders[$encoding];
}

/**
 * Count tokens with llm_encoder().
 * Only the text is counted: no BOS or chat-template tokens, and special tokens in it are plain text.
 * Returns null if the encoder cannot be loaded or cannot handle the text.
 */
function llm_token_count(string $text, string $encoding): ?int {
    static $cache = [];
    if ($text === '') {
        return 0;
    }
    $key = $encoding . ':' . md5($text);
    if (isset($cache[$key])) {
        return $cache[$key];
    }
    try {
        return $cache[$key] = llm_encoder($encoding)->countTokens($text);
    } catch (\Throwable $e) {
        error_log('llm_token_count(' . $encoding . '): ' . $e->getMessage());
        return null;
    }
}

/**
 * Split text into the text of each token. Returns null if the encoder cannot be loaded, or if the
 * tokens don't join back to exactly this text.
 *
 * @return list<string>|null
 */
function llm_token_strings(string $text, string $encoding): ?array {
    try {
        $strings = llm_encoder($encoding)->tokenStrings($text);
    } catch (\Throwable $e) {
        error_log('llm_token_strings(' . $encoding . '): ' . $e->getMessage());
        return null;
    }
    return implode('', $strings) === $text ? $strings : null;
}

/** Rough fallback when no encoder is available: ~4 characters per token. */
function llm_token_estimate(string $text): int {
    return (int) ceil(mb_strlen($text, 'UTF-8') / 4);
}

/** AEAD ciphers carry an authentication tag (GCM, CCM, OCB, SIV, ChaCha20-Poly1305). */
function openssl_tool_is_aead(string $cipher): bool {
    return (bool) preg_match('/-(gcm|ccm|ocb|siv)$|poly1305/i', $cipher);
}

/** Length of the AEAD tag appended to the ciphertext by openssl_tool_encrypt(). */
const OPENSSL_TOOL_TAG_LENGTH = 16;

/**
 * Encrypt for the OpenSSL tool. Returns base64; for AEAD ciphers the 16-byte tag is
 * appended to the raw ciphertext before encoding, so the output alone can be decrypted.
 */
function openssl_tool_encrypt(string $data, string $cipher, string $key, string $iv): string|false {
    if (!openssl_tool_is_aead($cipher)) {
        return openssl_encrypt($data, $cipher, $key, 0, $iv);
    }
    $tag = '';
    $raw = openssl_encrypt($data, $cipher, $key, OPENSSL_RAW_DATA, $iv, $tag, '', OPENSSL_TOOL_TAG_LENGTH);
    return $raw === false ? false : base64_encode($raw . $tag);
}

/** Reverse of openssl_tool_encrypt(). */
function openssl_tool_decrypt(string $data, string $cipher, string $key, string $iv): string|false {
    if (!openssl_tool_is_aead($cipher)) {
        return openssl_decrypt($data, $cipher, $key, 0, $iv);
    }
    $bytes = base64_decode(trim($data), true);
    if ($bytes === false || strlen($bytes) < OPENSSL_TOOL_TAG_LENGTH) {
        return false;
    }
    return openssl_decrypt(substr($bytes, 0, -OPENSSL_TOOL_TAG_LENGTH), $cipher, $key, OPENSSL_RAW_DATA, $iv, substr($bytes, -OPENSSL_TOOL_TAG_LENGTH));
}

/**
 * Ciphers the OpenSSL tool can use: every openssl_get_cipher_methods() entry that survives an
 * encrypt/decrypt round trip (drops modes PHP's API can't drive, such as CTS, XTS, key wrap).
 * @return list<string>
 */
function openssl_tool_ciphers(): array {
    static $ciphers = null;
    if ($ciphers !== null) {
        return $ciphers;
    }
    $ciphers = [];
    foreach (openssl_get_cipher_methods() as $cipher) {
        $ivLength = openssl_cipher_iv_length($cipher);
        $iv = $ivLength ? random_bytes($ivLength) : '';
        $encrypted = @openssl_tool_encrypt('rand', $cipher, 'key', $iv);
        if ($encrypted !== false && @openssl_tool_decrypt($encrypted, $cipher, 'key', $iv) === 'rand') {
            $ciphers[] = $cipher;
        }
    }
    return $ciphers;
}
