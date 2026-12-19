<?php
$dashToolCount = array_sum(array_map(fn($m) => count($m["subitems"] ?? []), $navbarItems));

$dashFacts = [
    ["icon" => "dice-3", "title" => "Pseudo-randomness",
     "text" => "Computers are deterministic, so software usually generates pseudo-random values from a seed. Same seed, same sequence. Security-critical randomness comes from physical entropy sources."],
    ["icon" => "shield-check", "title" => "Hash functions",
     "text" => "A good hash function produces a completely different output when a single character of the input changes, which is what makes hashes useful for checking data integrity."],
    ["icon" => "dices", "title" => "Opposite faces",
     "text" => "On a standard d6 the opposite faces always add up to 7. Most polyhedral dice follow the same rule: opposite faces sum to the number of sides plus one."],
    ["icon" => "key-round", "title" => "Passphrase entropy",
     "text" => "Each word picked from the 7,776-word EFF list adds about 12.9 bits of entropy, so six random words beat most complex-looking 10-character passwords."],
];
$dashFact = $dashFacts[array_rand($dashFacts)];

$dashWhyChips = [
    ["icon" => "lock",     "label" => "Private",     "hint" => "No input data is stored on the server"],
    ["icon" => "zap",      "label" => "Instant",     "hint" => "Real-time processing"],
    ["icon" => "infinity", "label" => "No limits",   "hint" => "Use as much as you need"],
    ["icon" => "git-fork", "label" => "Open source", "hint" => "Free and transparent"],
];

$latestVersion = getLatestChangelogVersion();
$dashWhatsNew  = null;
if ($latestVersion && !empty($latestVersion['features'])) {
    $titles = array_values(array_filter(array_map('trim', array_column($latestVersion['features'], 'title'))));
    if ($titles) {
        $dashWhatsNew = [
            "version" => $latestVersion['version'],
            "text"    => count($titles) > 3
                ? implode(', ', array_slice($titles, 0, 3)) . ' and ' . (count($titles) - 3) . ' more'
                : implode(', ', $titles),
        ];
    }
}

$e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
?>
<div id="dashboard" class="content dash">

    <!-- Header -->
    <header class="dash-hero">
        <div class="dash-hero-brand">
            <span class="dash-hero-logo"><?= icon("dice-" . mt_rand(1, 6), 2, null, 0) ?></span>
            <div>
                <h1 class="dash-hero-title">RAND<span class="text-muted">OM</span></h1>
                <p class="dash-hero-tagline">Random generation, encoding, cryptography and data tools in one place.</p>
            </div>
        </div>
        <div class="dash-hero-actions">
            <button type="button" class="dash-hero-btn" data-bs-toggle="modal" data-bs-target="#aboutModal">
                <?= icon("info", 1, null, 0) ?> About
            </button>
            <a href="https://github.com/Darknetzz/phprand" target="_blank" rel="noopener noreferrer" class="dash-hero-btn">
                <svg viewBox="0 0 16 16" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8z"/></svg>
                GitHub
            </a>
        </div>
    </header>

    <?php if ($dashWhatsNew): ?>
    <!-- What's new -->
    <button type="button" class="dash-whatsnew" data-bs-toggle="modal" data-bs-target="#aboutModal" data-open-changelog>
        <span class="dash-whatsnew-badge"><?= icon("sparkles", 1, null, 0) ?> New in <?= $e($dashWhatsNew["version"]) ?></span>
        <span class="dash-whatsnew-text"><?= $e($dashWhatsNew["text"]) ?></span>
        <span class="dash-whatsnew-more">Changelog <?= icon("arrow-right", 1, null, 0) ?></span>
    </button>
    <?php endif; ?>

    <!-- Recently used (filled by renderRecentTools() in js/rand.js from the sidebar links) -->
    <section class="dash-section">
        <h2 class="dash-section-title"><?= icon("history", 1, null, 0) ?> Recently used</h2>
        <div class="dash-grid" id="dashRecent"></div>
        <p class="dash-panel-text d-none mb-0" id="dashRecentEmpty">
            Tools you open will show up here. Pick one from the sidebar, or
            <a href="#" data-focus-nav-search>search all <?= (int) $dashToolCount ?> tools</a> (press <kbd>/</kbd>).
        </p>
    </section>

    <!-- Footer -->
    <div class="row g-3 mt-1">
        <div class="col-lg-6">
            <div class="dash-panel h-100">
                <h3 class="dash-panel-title"><?= icon("zap", 1, null, 0) ?> Why rand</h3>
                <div class="dash-chips">
                <?php foreach ($dashWhyChips as $chip): ?>
                    <span class="dash-chip" title="<?= $e($chip["hint"]) ?>"><?= icon($chip["icon"], 1, null, 0) ?> <?= $e($chip["label"]) ?></span>
                <?php endforeach; ?>
                </div>
                <p class="dash-panel-text">
                    No input data is stored on the server.
                    <button type="button" class="btn btn-link btn-sm p-0 align-baseline" data-bs-toggle="modal" data-bs-target="#privacyModal">How data flows</button>
                </p>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="dash-panel h-100">
                <h3 class="dash-panel-title"><?= icon("lightbulb", 1, null, 0) ?> Did you know?</h3>
                <p class="dash-panel-text mb-0">
                    <strong><?= icon($dashFact["icon"], 1, null, 0) ?> <?= $e($dashFact["title"]) ?>.</strong>
                    <?= $e($dashFact["text"]) ?>
                </p>
            </div>
        </div>
    </div>

    <p class="dash-disclaimer">
        <?= icon("triangle-alert", 1, null, 0) ?>
        A personal project made for fun and learning. It may contain bugs and isn't meant as a professional tool.
        Contributions welcome on <a href="https://github.com/Darknetzz/phprand" target="_blank" rel="noopener noreferrer">GitHub</a>.
    </p>

</div>
