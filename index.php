<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous"> -->
<link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.4/dist/css/tabler.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lucide-static@1.94.0/font/lucide.css">

<script defer src="https://code.jquery.com/jquery-4.1.0.min.js"
    integrity="sha256-hjRvPkFLO1JGZFMXGrzdpG6TlsHDyjp4PQeqLWRcMzk=" crossorigin="anonymous"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script> -->
<script defer
  src="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.4/dist/js/tabler.min.js">
</script>

<!-- Marked / Highlight.js (e.g. markdown) are loaded on demand in js/rand.js -->

<!-- Axios for AJAX requests -->
<script defer src="js/axios.min.js"></script>

<link rel="stylesheet" href="style.css">

<!--In the <head>-->

<title>Rand</title>
<link rel="icon" href="favicon.ico" sizes="48x48">
<link rel="icon" href="images/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="images/apple-touch-icon.png">
<meta name="theme-color" content="#111111">

<body class="theme-dark">
    <script src="js/rand_ui_boot.js"></script>
    <?php
        require_once("includes/_includes.php");
        require_once("includes/navbar.php");
    ?>
    <script>window.RAND_BTN_OUTLINE = <?= BTN_OUTLINE ? 'true' : 'false' ?>; window.RAND_LOREM_WORDS = <?= json_encode(lorem_words()) ?>;</script>
    <main class="rand-main">
    <div class="container pt-5">



        <!-------------------------------------------------------------------------------->

        <?php
include_once("modules/dashboard.php");
?>

        <!-------------------------------------------------------------------------------->

    </div> <!-- CONTAINER END -->
    </main>

    <div class="modal fade" tabindex="-1" id="aboutModal" aria-labelledby="aboutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h4 mb-0" id="aboutModalLabel"><?= icon("info") ?> About php-rand</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <ul class="nav nav-tabs px-3 pt-2" id="aboutModalTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="aboutTabBtn" data-bs-toggle="tab" data-bs-target="#aboutTabPane" type="button" role="tab" aria-controls="aboutTabPane" aria-selected="true">About</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="changelogTabBtn" data-bs-toggle="tab" data-bs-target="#changelogTabPane" type="button" role="tab" aria-controls="changelogTabPane" aria-selected="false">Changelog</button>
                        </li>
                    </ul>
                    <div class="tab-content p-3 about-modal-tab-content" id="aboutModalTabContent">
                        <div class="tab-pane fade show active" id="aboutTabPane" role="tabpanel" aria-labelledby="aboutTabBtn" tabindex="0">
                            <p class="mb-3"><?= github_button() ?></p>
                            <div id="aboutInfoPanel">
                                <div class="tool-loading">
                                    <div class="spinner-border text-primary tool-loading-spinner" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="tool-loading-text">Loading environment details...</p>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="changelogTabPane" role="tabpanel" aria-labelledby="changelogTabBtn" tabindex="0">
                            <div id="changelogMarkdown">
                                <div class="tool-loading">
                                    <div class="spinner-border text-primary tool-loading-spinner" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="tool-loading-text">Loading changelog...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="privacyModal" aria-labelledby="privacyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h4 mb-0" id="privacyModalLabel"><?= icon("shield-lock") ?> Privacy & Data Flow</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">
                        Inputs are submitted to the server for processing in most tools, but this app does not persist submitted input data in its own database, files, or sessions.
                    </p>

                    <h4 class="h6">Processed on server (submitted to <code>gen.php</code>)</h4>
                    <p class="text-muted small mb-3">
                        Most tools (generators, crypto, encoding, text &amp; data, math, and misc tools) send input to the server and return results immediately.
                    </p>

                    <h4 class="h6">Client-side only</h4>
                    <ul class="mb-3">
                        <li><code>dashboard</code> (display only)</li>
                        <li><code>markdown</code> (rendered in browser with JS)</li>
                        <li><code>letter_images</code> (letters drawn as images in browser)</li>
                        <li><code>syntax_highlight</code> (highlight.js in browser; rich copy for Word/OneNote)</li>
                        <li><code>gen_image</code> (opens external image generator page)</li>
                    </ul>

                    <h4 class="h6">Important note</h4>
                    <p class="mb-0">
                        Server/proxy logs may still retain request metadata depending on infrastructure configuration. This modal describes app-level behavior.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Shared help modal: rand.js adds a ? button to tools listed in data-help-titles and loads module_help.php into the body.
    $helpTitles = [];
    foreach ($navbarItems as $navCategory) {
        foreach ($navCategory["subitems"] ?? [] as $navName => $navItem) {
            if (module_help_html($navName) !== null) {
                $helpTitles[$navName] = $navItem["formalName"] ?? ucfirst($navName);
            }
        }
    }
    ?>
    <div class="modal fade" tabindex="-1" id="moduleHelpModal" aria-labelledby="moduleHelpModalLabel" aria-hidden="true"
        data-help-titles="<?= htmlspecialchars(json_encode($helpTitles), ENT_QUOTES, 'UTF-8') ?>">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h4 mb-0" id="moduleHelpModalLabel"><?= icon("circle-question-mark") ?> <span class="module-help-title">Help</span></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body module-help-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div id="error"></div>


    <footer>Made with ❤️ by <a href="https://github.com/Darknetzz" target="_blank" style="color:grey;">Darknetzz</a>
    </footer>
</body>

<script defer src="js/rand_sound.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/autonumeric@4.10.10/dist/autoNumeric.min.js"
    integrity="sha384-l6rNDG7vksGfvuvINwBtO+5RC7Eo6VDHNGysvO5bP4/KmEIkGr3WlSIc880RWSu9" crossorigin="anonymous"></script>
<script defer src="js/rand_number.js"></script>
<script defer src="js/rand.js"></script>

<script>
const COPY_UNAVAILABLE_TITLE =
    "Copy to clipboard is not available in this browser or page context. Use HTTPS (or localhost), or select the text and copy manually.";

function canUseClipboardCopy() {
    if (window._copyUiForceUnavailable) {
        return false;
    }
    const hasModernClipboard = !!(navigator.clipboard && navigator.clipboard.writeText);
    const hasExecCommand = typeof document.queryCommandSupported === "function"
        ? document.queryCommandSupported("copy")
        : typeof document.execCommand === "function";
    return hasModernClipboard || hasExecCommand;
}

function findCopyButtons(root) {
    return root.querySelectorAll(
        'button[onclick*="copyToClipboard"], button[onclick*="copyRichHtmlToClipboard"], button.copyOutput, button.copyText, button.btn-copy-rich'
    );
}

function setCopyButtonEnabled(btn, enabled) {
    const wrapClass = "copy-btn-tooltip-wrap";
    let wrap = btn.closest("." + wrapClass);

    if (enabled) {
        btn.disabled = false;
        btn.removeAttribute("aria-disabled");
        btn.classList.remove("btn-copy-unavailable");
        if (wrap && wrap.parentNode) {
            wrap.parentNode.insertBefore(btn, wrap);
            wrap.remove();
        }
        return;
    }

    if (!wrap) {
        wrap = document.createElement("span");
        wrap.className = wrapClass;
        btn.parentNode.insertBefore(wrap, btn);
        wrap.appendChild(btn);
    }
    wrap.title = COPY_UNAVAILABLE_TITLE;
    btn.disabled = true;
    btn.setAttribute("aria-disabled", "true");
    btn.classList.add("btn-copy-unavailable");
}

function refreshCopyUiAvailability(scope) {
    const root = scope || document;
    const canCopy = canUseClipboardCopy();
    findCopyButtons(root).forEach((btn) => setCopyButtonEnabled(btn, canCopy));
}

/** Dev/test: pass true to simulate unavailable clipboard, false to restore detection. */
function setCopyUiTestMode(unavailable) {
    window._copyUiForceUnavailable = !!unavailable;
    refreshCopyUiAvailability(document);
}

window.canUseClipboardCopy = canUseClipboardCopy;
window.refreshCopyUiAvailability = refreshCopyUiAvailability;
window.setCopyUiTestMode = setCopyUiTestMode;

// Copy to clipboard function with fallback and explicit button target
function copyToClipboard(elementId, btnEl) {
    if (!canUseClipboardCopy()) {
        return;
    }
    const element = document.getElementById(elementId);
    if (!element) return;
    // Form fields hold their live value in .value; copy it verbatim
    const text = (element.tagName === "TEXTAREA" || element.tagName === "INPUT")
        ? element.value
        : window.randNumber.rawText(element).trim();
    const btn = btnEl || (document.activeElement?.closest && document.activeElement.closest('button')) || null;

    const setFeedback = (ok) => setCopyButtonFeedback(btn, ok);

    // Modern API path
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => setFeedback(true)).catch(() => {
            // Fallback if HTTPS or permissions blocked
            fallbackCopy(text, setFeedback);
        });
        return;
    }

    // Fallback for older browsers or non-secure origins
    fallbackCopy(text, setFeedback);
}

function fallbackCopy(text, setFeedback) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.top = '-1000px';
    ta.style.left = '-1000px';
    document.body.appendChild(ta);
    ta.select();
    try {
        const ok = document.execCommand('copy');
        setFeedback(ok);
    } catch (e) {
        setFeedback(false);
    }
    document.body.removeChild(ta);
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => refreshCopyUiAvailability(document));
} else {
    refreshCopyUiAvailability(document);
}
</script>

</html>