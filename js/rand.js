/* ===================================================================== */
/*                         FUNCTION: getTimeZone                         */
/* ===================================================================== */
function getTimeZone() {
    var date    = new Date();
    var offset  = -date.getTimezoneOffset();
    var hours   = Math.floor(Math.abs(offset) / 60);
    var minutes = Math.abs(offset) % 60;
    var sign    = offset >= 0 ? '+' : '-';
    var tz      = 'UTC' + sign + (hours < 10 ? '0' : '') + hours + ':' + (minutes < 10 ? '0' : '') + minutes;
    return tz
}

/* ===================================================================== */
/*                         FUNCTION: setTimeZone                         */
/* ===================================================================== */
function setTimeZone(tz = null) {
    if (tz == null) {
        tz = getTimeZone();
    }
    console.log("[setTimeZone] Setting timezone to: " + tz);
    $(".timezone").text(tz);
    // Set the timezone in the datetime object
    var date = new Date();
    date.toLocaleString("en-US", { timeZone: tz });
    updateTime(tz);
}

/* ===================================================================== */
/*                          FUNCTION: updateTime                         */
/* ===================================================================== */
function updateTime(tz = null) {
    const obj = $(".datetime");
    let now;
    if (tz && tz.match(/^[A-Za-z_/\-]+$/)) {
        // Only use toLocaleString if tz is a valid IANA time zone name
        now = new Date(new Date().toLocaleString("en-US", { timeZone: tz }));
    } else {
        now = new Date();
    }
    const pad = n => n.toString().padStart(2, '0');
    const formatted = now.getFullYear() + '-' +
        pad(now.getMonth() + 1) + '-' +
        pad(now.getDate()) + ' ' +
        pad(now.getHours()) + ':' +
        pad(now.getMinutes()) + ':' +
        pad(now.getSeconds());
    obj.text(formatted)
}

/* ===================================================================== */
/*                           FUNCTION: showData                          */
/* ===================================================================== */
function initSshKeyOutputFormatUi($root) {
    $root.find(".crypto-ssh-key-output-card").each(function() {
        const $card = $(this);
        const $sel = $card.find(".crypto-ssh-output-format");
        if (!$sel.length) {
            return;
        }
        function syncFormat() {
            const v = $sel.val();
            $card.find(".crypto-ssh-output-panels .crypto-ssh-output-panel").each(function() {
                $(this).toggleClass("d-none", $(this).attr("data-format") !== v);
            });
        }
        $sel.off("change.sshKeyOutFmt").on("change.sshKeyOutFmt", syncFormat);
        syncFormat();
    });
}

function showData(obj, data) {
    if (obj.is("div")) {
        obj.html(data);
        window.randNumber.refresh(obj);
        if (typeof window.refreshCopyUiAvailability === "function") {
            window.refreshCopyUiAvailability(obj[0]);
        }
        if (obj.find(".crypto-ssh-key-output-card").length) {
            initSshKeyOutputFormatUi(obj);
        }
        obj.find(".token-calc-result").each(function() {
            initTokenCalcResult($(this));
        });
    } else {
        data = data.replace(/<(.|\n)*?>/g, '');
        obj.val(data.trim());
    }
}

/* ===================================================================== */
/*                       FUNCTION: buildLoadingHtml                       */
/* ===================================================================== */
function buildLoadingHtml(message = "Generating...") {
    return '<div class="tool-loading"><div class="spinner-border text-primary tool-loading-spinner" role="status"><span class="visually-hidden">Loading...</span></div><p class="tool-loading-text">' + message + '</p></div>';
}

/* ===================================================================== */
/*                      FUNCTION: loadScriptOnce                          */
/* ===================================================================== */
window._assetPromises = window._assetPromises || {};
function loadScriptOnce(src) {
    const key = "script:" + src;
    if (window._assetPromises[key]) {
        return window._assetPromises[key];
    }
    const deferred = $.Deferred();
    const existing = document.querySelector('script[src="' + src + '"]');
    if (existing) {
        deferred.resolve();
    } else {
        const script = document.createElement("script");
        script.src = src;
        script.async = true;
        script.onload = () => deferred.resolve();
        script.onerror = () => deferred.reject(new Error("Failed to load script: " + src));
        document.head.appendChild(script);
    }
    window._assetPromises[key] = deferred.promise();
    return window._assetPromises[key];
}

/* ===================================================================== */
/*                       FUNCTION: loadStyleOnce                          */
/* ===================================================================== */
function loadStyleOnce(href) {
    const key = "style:" + href;
    if (window._assetPromises[key]) {
        return window._assetPromises[key];
    }
    const deferred = $.Deferred();
    const existing = document.querySelector('link[rel="stylesheet"][href="' + href + '"]');
    if (existing) {
        deferred.resolve();
    } else {
        const link = document.createElement("link");
        link.rel = "stylesheet";
        link.href = href;
        link.onload = () => deferred.resolve();
        link.onerror = () => deferred.reject(new Error("Failed to load stylesheet: " + href));
        document.head.appendChild(link);
    }
    window._assetPromises[key] = deferred.promise();
    return window._assetPromises[key];
}

/* ===================================================================== */
/*                    Highlight.js (shared CDN helpers)                   */
/* ===================================================================== */
const HLJS_VERSION = "11.13.0";
const HLJS_CDN = "https://cdnjs.cloudflare.com/ajax/libs/highlight.js/" + HLJS_VERSION;
const HLJS_THEME_STORAGE_KEY = "randSyntaxHighlightTheme";
const HLJS_ALL_LANGUAGE_IDS = [
    "1c", "abnf", "accesslog", "actionscript", "ada", "angelscript", "apache", "applescript", "arcade", "arduino", "armasm", "asciidoc",
    "aspectj", "autohotkey", "autoit", "avrasm", "awk", "axapta", "bash", "basic", "bnf", "brainfuck", "c", "cal",
    "capnproto", "ceylon", "clean", "clojure", "clojure-repl", "cmake", "coffeescript", "coq", "cos", "cpp", "crmsh", "crystal",
    "csharp", "csp", "css", "d", "dart", "delphi", "diff", "django", "dns", "dockerfile", "dos", "dsconfig",
    "dts", "dust", "ebnf", "elixir", "elm", "erb", "erlang", "erlang-repl", "excel", "fix", "flix", "fortran",
    "freedesktop", "fsharp", "gams", "gauss", "gcode", "gherkin", "glsl", "gml", "go", "golo", "gradle", "graphql",
    "groovy", "haml", "handlebars", "haskell", "haxe", "hsp", "http", "hy", "inform7", "ini", "irpf90", "isbl",
    "java", "javascript", "jboss-cli", "json", "julia", "julia-repl", "kotlin", "lasso", "latex", "ldif", "leaf", "less",
    "lisp", "livecodeserver", "livescript", "llvm", "lsl", "lua", "makefile", "markdown", "mathematica", "matlab", "maxima", "mel",
    "mercury", "mipsasm", "mizar", "mojolicious", "monkey", "moonscript", "n1ql", "nestedtext", "nginx", "nim", "nix", "node-repl",
    "nsis", "objectivec", "ocaml", "openscad", "oxygene", "parser3", "perl", "pf", "pgsql", "php", "php-template", "plaintext",
    "pony", "powershell", "processing", "profile", "prolog", "properties", "protobuf", "puppet", "purebasic", "python", "python-repl", "q",
    "qml", "r", "reasonml", "rib", "roboconf", "routeros", "rsl", "ruby", "ruleslanguage", "rust", "sas", "scala",
    "scheme", "scilab", "scss", "shell", "smali", "smalltalk", "sml", "sqf", "sql", "stan", "stata", "step21",
    "stylus", "subunit", "swift", "taggerscript", "tap", "tcl", "thrift", "tp", "twig", "typescript", "vala", "vbnet",
    "vbscript", "vbscript-html", "verilog", "vhdl", "vim", "wasm", "wren", "x86asm", "xl", "xml", "xquery", "yaml",
    "zephir"
];

function hljsThemeHref(theme) {
    return HLJS_CDN + "/styles/" + (theme === "light" ? "github" : "github-dark") + ".min.css";
}

function ensureHighlightJsCore() {
    return loadScriptOnce(HLJS_CDN + "/highlight.min.js");
}

function ensureHighlightJsTheme(theme) {
    const normalized = theme === "light" ? "light" : "dark";
    const activeHref = hljsThemeHref(normalized);
    const otherHref = hljsThemeHref(normalized === "light" ? "dark" : "light");
    return $.when(loadStyleOnce(activeHref), loadStyleOnce(otherHref)).then(function() {
        document.querySelectorAll('link[rel="stylesheet"][href*="highlight.js"][href*="/styles/"]').forEach(function(link) {
            const href = link.getAttribute("href") || "";
            if (href === activeHref) {
                link.disabled = false;
                link.setAttribute("data-hljs-theme-active", "1");
            } else if (href === otherHref || /\/styles\/(dark|github|github-dark)\.min\.css/.test(href)) {
                link.disabled = true;
                link.removeAttribute("data-hljs-theme-active");
            }
        });
        return normalized;
    });
}

function ensureHighlightJsLanguage(langId) {
    const id = String(langId || "").toLowerCase().trim();
    if (!id || id === "auto" || id === "plaintext") {
        return $.Deferred().resolve().promise();
    }
    if (typeof hljs !== "undefined" && hljs.getLanguage && hljs.getLanguage(id)) {
        return $.Deferred().resolve().promise();
    }
    return loadScriptOnce(HLJS_CDN + "/languages/" + encodeURIComponent(id) + ".min.js");
}

function ensureHighlightJsAllLanguages() {
    if (window._hljsAllLangsPromise) {
        return window._hljsAllLangsPromise;
    }
    const deferred = $.Deferred();
    window._hljsAllLangsPromise = deferred.promise();
    ensureHighlightJsCore().then(function() {
        const missing = HLJS_ALL_LANGUAGE_IDS.filter(function(id) {
            return !(typeof hljs !== "undefined" && hljs.getLanguage && hljs.getLanguage(id));
        });
        let offset = 0;
        const batchSize = 12;
        function nextBatch() {
            if (offset >= missing.length) {
                deferred.resolve();
                return;
            }
            const batch = missing.slice(offset, offset + batchSize);
            offset += batchSize;
            $.when.apply($, batch.map(function(id) {
                return ensureHighlightJsLanguage(id);
            })).always(nextBatch);
        }
        nextBatch();
    }).fail(function() {
        deferred.reject();
    });
    return window._hljsAllLangsPromise;
}

function ensureHighlightJsAssets(theme) {
    return ensureHighlightJsCore().then(function() {
        return ensureHighlightJsTheme(theme || "dark");
    });
}

/**
 * Syntax-highlight a copyable body in place with highlight.js (loaded on demand),
 * using the theme that matches the page. The plain text stays as the fallback,
 * and Copy still gets the plain text (copyToClipboard reads textContent).
 */
function highlightCopyableBody(el, code, lang) {
    if (!el) {
        return;
    }
    const theme = document.documentElement.getAttribute("data-bs-theme") === "light" ? "light" : "dark";
    ensureHighlightJsAssets(theme).then(function() {
        return ensureHighlightJsLanguage(lang);
    }).then(function() {
        // Skip if the output was re-rendered while highlight.js loaded.
        if (!el.isConnected || el.textContent !== code || typeof hljs === "undefined" || !hljs.getLanguage(lang)) {
            return;
        }
        el.innerHTML = hljs.highlight(code, { language: lang, ignoreIllegals: true }).value;
        el.classList.add("hljs", "copyable-code");
    });
}

/* ===================================================================== */
/*                    FUNCTION: ensureMarkdownAssets                      */
/* ===================================================================== */
function ensureMarkdownAssets() {
    return $.when(
        loadScriptOnce("https://cdn.jsdelivr.net/npm/marked@18.4.2/lib/marked.umd.js"),
        ensureHighlightJsAssets("dark")
    );
}

/** Text to Letter Images: its own script plus marked for Markdown input. */
function ensureLetterImagesAssets() {
    return $.when(
        loadScriptOnce("https://cdn.jsdelivr.net/npm/marked@18.4.2/lib/marked.umd.js"),
        loadScriptOnce("js/letter_images.js")
    );
}

function ensureZipAssets() {
    return loadScriptOnce("https://cdn.jsdelivr.net/npm/fflate@0.8.4/umd/index.js");
}

function hljsLanguageLabel(langId) {
    const id = String(langId || "");
    if (typeof hljs !== "undefined" && hljs.getLanguage) {
        const meta = hljs.getLanguage(id);
        if (meta && meta.name) {
            return meta.name;
        }
    }
    return id.replace(/-/g, " ").replace(/\b\w/g, function(ch) {
        return ch.toUpperCase();
    });
}

function bakeHighlightedHtmlForPaste(sourceEl) {
    if (!sourceEl) {
        return "";
    }
    const csRoot = window.getComputedStyle(sourceEl);
    const pre = document.createElement("pre");
    pre.style.cssText = [
        "font-family:" + (csRoot.fontFamily || "Consolas, 'Courier New', monospace"),
        "font-size:11pt",
        "line-height:1.45",
        "white-space:pre",
        "tab-size:4",
        "margin:0",
        "padding:12px",
        "background:" + (csRoot.backgroundColor || "#0d1117"),
        "color:" + (csRoot.color || "#e6edf3"),
        "border-radius:4px"
    ].join(";");

    function walk(src, dstParent) {
        src.childNodes.forEach(function(node) {
            if (node.nodeType === Node.TEXT_NODE) {
                dstParent.appendChild(document.createTextNode(node.textContent || ""));
                return;
            }
            if (node.nodeType !== Node.ELEMENT_NODE) {
                return;
            }
            const span = document.createElement("span");
            const s = window.getComputedStyle(node);
            const parts = [];
            if (s.color) {
                parts.push("color:" + s.color);
            }
            if (s.fontWeight && s.fontWeight !== "400" && s.fontWeight !== "normal") {
                parts.push("font-weight:" + s.fontWeight);
            }
            if (s.fontStyle === "italic") {
                parts.push("font-style:italic");
            }
            if (s.backgroundColor && s.backgroundColor !== "rgba(0, 0, 0, 0)" && s.backgroundColor !== "transparent") {
                parts.push("background-color:" + s.backgroundColor);
            }
            if (parts.length) {
                span.style.cssText = parts.join(";");
            }
            walk(node, span);
            dstParent.appendChild(span);
        });
    }

    walk(sourceEl, pre);
    const wrap = document.createElement("div");
    wrap.appendChild(pre);
    return wrap.innerHTML;
}

/**
 * Bootstrap button color class honoring BTN_OUTLINE (includes/config.php, exposed as window.RAND_BTN_OUTLINE).
 * @param {string} color e.g. "primary", "light"
 * @returns {string} "btn-primary" or "btn-outline-primary"
 */
function btnClass(color) {
    return (window.RAND_BTN_OUTLINE ? "btn-outline-" : "btn-") + color;
}

function setCopyButtonFeedback(btn, ok) {
    if (!btn) {
        return;
    }
    const originalText = btn.getAttribute("data-original-text") || btn.innerHTML;
    const originalClass = btn.getAttribute("data-original-class") || btn.className;
    btn.setAttribute("data-original-text", originalText);
    btn.setAttribute("data-original-class", originalClass);
    btn.className = originalClass.replace(/\bbtn-(?:outline-)?(?:primary|secondary|success|danger|warning|info|light|dark)\b/g, "")
        + (ok ? " btn-success" : " btn-danger");
    btn.innerHTML = ok ? '<i class="icon-check"></i> Copied!' : '<i class="icon-triangle-alert"></i> Failed';
    setTimeout(function() {
        btn.innerHTML = originalText;
        btn.className = originalClass;
    }, 1600);
}

function fallbackCopyRichHtml(html, plainText, setFeedback) {
    const host = document.createElement("div");
    host.contentEditable = "true";
    host.innerHTML = html;
    host.style.position = "fixed";
    host.style.left = "-9999px";
    host.style.top = "0";
    document.body.appendChild(host);
    const selection = window.getSelection();
    const range = document.createRange();
    range.selectNodeContents(host);
    selection.removeAllRanges();
    selection.addRange(range);
    let ok = false;
    try {
        ok = document.execCommand("copy");
    } catch (e) {
        ok = false;
    }
    selection.removeAllRanges();
    document.body.removeChild(host);
    if (!ok && plainText && typeof fallbackCopy === "function") {
        fallbackCopy(plainText, setFeedback);
        return;
    }
    setFeedback(ok);
}

function copyRichHtmlToClipboard(elementId, btnEl) {
    if (typeof canUseClipboardCopy === "function" && !canUseClipboardCopy()) {
        return;
    }
    const element = document.getElementById(elementId);
    if (!element) {
        return;
    }
    const btn = btnEl || null;
    const setFeedback = function(ok) {
        setCopyButtonFeedback(btn, ok);
    };
    const html = bakeHighlightedHtmlForPaste(element);
    const plain = (element.textContent || "").replace(/\n$/, "");

    if (navigator.clipboard && window.ClipboardItem) {
        const item = new ClipboardItem({
            "text/html": new Blob([html], { type: "text/html" }),
            "text/plain": new Blob([plain], { type: "text/plain" })
        });
        navigator.clipboard.write([item]).then(function() {
            setFeedback(true);
        }).catch(function() {
            fallbackCopyRichHtml(html, plain, setFeedback);
        });
        return;
    }

    fallbackCopyRichHtml(html, plain, setFeedback);
}

window.copyRichHtmlToClipboard = copyRichHtmlToClipboard;
window.ensureHighlightJsAssets = ensureHighlightJsAssets;
window.ensureHighlightJsLanguage = ensureHighlightJsLanguage;
window.HLJS_ALL_LANGUAGE_IDS = HLJS_ALL_LANGUAGE_IDS;

/* ===================================================================== */
/*                 FUNCTION: initSyntaxHighlightUi                        */
/* ===================================================================== */
function initSyntaxHighlightUi($scope) {
    const $root = ($scope && $scope.length) ? $scope.find("#syntax_highlight").addBack("#syntax_highlight") : $("#syntax_highlight");
    if (!$root.length) {
        return;
    }
    if ($root.data("syntaxHighlightInited")) {
        const theme = $root.find("#syntaxHighlightTheme").val() === "light" ? "light" : "dark";
        ensureHighlightJsTheme(theme);
        return;
    }
    $root.data("syntaxHighlightInited", true);

    const $input = $root.find("#syntaxHighlightInput");
    const $lang = $root.find("#syntaxHighlightLang");
    const $theme = $root.find("#syntaxHighlightTheme");
    const $code = $root.find("#syntaxHighlightCode");
    const $detected = $root.find("#syntaxHighlightDetected");
    let renderTimer = null;
    let renderSeq = 0;

    function readStoredTheme() {
        try {
            const t = window.localStorage.getItem(HLJS_THEME_STORAGE_KEY);
            return t === "light" ? "light" : "dark";
        } catch (e) {
            return "dark";
        }
    }

    function storeTheme(theme) {
        try {
            window.localStorage.setItem(HLJS_THEME_STORAGE_KEY, theme === "light" ? "light" : "dark");
        } catch (e) {
            // ignore
        }
    }

    function fillLanguageSelect() {
        const current = $lang.val() || "auto";
        const opts = ['<option value="auto">Auto-detect</option>'];
        HLJS_ALL_LANGUAGE_IDS.forEach(function(id) {
            opts.push('<option value="' + id + '">' + hljsLanguageLabel(id) + " (" + id + ")</option>");
        });
        $lang.html(opts.join(""));
        $lang.val(current);
        $lang.data("filled", true);
    }

    function setPreviewThemeClass(theme) {
        $code.removeClass("syntax-highlight-theme-dark syntax-highlight-theme-light");
        $code.addClass(theme === "light" ? "syntax-highlight-theme-light" : "syntax-highlight-theme-dark");
        $root.attr("data-syntax-theme", theme === "light" ? "light" : "dark");
    }

    function renderHighlight() {
        const seq = ++renderSeq;
        const code = $input.val() || "";
        const lang = String($lang.val() || "auto").toLowerCase();
        const theme = $theme.val() === "light" ? "light" : "dark";

        ensureHighlightJsAssets(theme).then(function() {
            const langPromise = (lang === "auto")
                ? $.Deferred().resolve().promise()
                : ensureHighlightJsLanguage(lang);
            return langPromise;
        }).then(function() {
            if (seq !== renderSeq || typeof hljs === "undefined") {
                return;
            }
            setPreviewThemeClass(theme);
            $code.removeClass(function(i, cls) {
                return (cls.match(/(^|\s)language-\S+/g) || []).join(" ");
            });

            if (!code.trim()) {
                $code.text("// Paste code to highlight…");
                $detected.text("");
                return;
            }

            let result;
            try {
                if (lang === "auto") {
                    result = hljs.highlightAuto(code);
                    const detectedId = result.language || "unknown";
                    const label = detectedId === "unknown" ? "unknown" : hljsLanguageLabel(detectedId);
                    $detected.text("Detected: " + label + (detectedId !== "unknown" ? " (" + detectedId + ")" : ""));
                } else {
                    result = hljs.highlight(code, { language: lang, ignoreIllegals: true });
                    $detected.text("Language: " + hljsLanguageLabel(lang) + " (" + lang + ")");
                }
            } catch (err) {
                $code.text(code);
                $detected.text("Highlight failed; showing plain text.");
                return;
            }

            $code.html(result.value);
            if (result.language) {
                $code.addClass("language-" + result.language);
            } else if (lang !== "auto") {
                $code.addClass("language-" + lang);
            }
        });
    }

    function scheduleRender() {
        clearTimeout(renderTimer);
        renderTimer = setTimeout(renderHighlight, 250);
    }

    fillLanguageSelect();
    const initialTheme = readStoredTheme();
    $theme.val(initialTheme);
    setPreviewThemeClass(initialTheme);

    $input.on("input", scheduleRender);
    $lang.on("change", scheduleRender);
    $theme.on("change", function() {
        const theme = $theme.val() === "light" ? "light" : "dark";
        storeTheme(theme);
        ensureHighlightJsTheme(theme).always(scheduleRender);
    });

    renderHighlight();
    ensureHighlightJsAllLanguages().always(function() {
        fillLanguageSelect();
        if (String($lang.val() || "auto") === "auto") {
            scheduleRender();
        }
    });
}

/* ===================================================================== */
/*                    FUNCTION: ensureEnhancersForScope                   */
/* ===================================================================== */
function ensureEnhancersForScope($scope) {
    return $.Deferred().resolve().promise();
}

/* ===================================================================== */
/*                        FUNCTION: submitToolForm                        */
/* ===================================================================== */
function submitToolForm($form, options = {}) {
    var form = $form;
    var responseObj = options.responseObj || form.find(".responseDiv");
    var responseType = options.responseType || form.data("responsetype") || "html";
    var action = options.action || form.data("action") || form.find("input[name=action]").val();
    var url = options.url || form.attr("action") || "gen.php";
    var loadingMessage = options.loadingMessage || "Generating...";
    var onSuccess = options.onSuccess || function(dataOut) { showData(responseObj, dataOut); };
    var onError = options.onError || function(xhr) {
        // Status 0: the request never got an answer (server down, offline, blocked).
        var text = xhr.status === 0
            ? "Could not reach the server. Check your connection and try again."
            : "Error " + xhr.status + (xhr.statusText ? ": " + xhr.statusText : "");
        var message = responseType === "html"
            ? $("<div class='alert alert-danger'>").text(text).prop("outerHTML")
            : text;
        showData(responseObj, message);
    };

    setFormVal(form, "responsetype", responseType);
    if (action) {
        setFormVal(form, "action", action);
    }
    // Serialize after the hidden action/responsetype inputs exist.
    var data = options.data || form.serialize();

    if (responseObj.length === 0) {
        $("#error").html("<br><div class='alert alert-danger'>No response object found.</div>").show();
        return;
    }
    $("#error").hide();

    showData(responseObj, buildLoadingHtml(loadingMessage));

    $.ajax({
        type: "POST",
        url: url,
        data: data,
        success: onSuccess,
        error: onError
    });
}

function arrayBufferToBase64(buffer) {
    const bytes = new Uint8Array(buffer);
    let binary = "";
    for (let i = 0; i < bytes.byteLength; i++) {
        binary += String.fromCharCode(bytes[i]);
    }
    return btoa(binary);
}

function derToPem(buffer, label) {
    const base64 = arrayBufferToBase64(buffer);
    const wrapped = base64.match(/.{1,64}/g)?.join("\n") || base64;
    return "-----BEGIN " + label + "-----\n" + wrapped + "\n-----END " + label + "-----\n";
}

function htmlEscape(text) {
    return $("<div>").text(text).html();
}

function capabilityAvailable(value) {
    return value !== undefined && value !== null;
}

function normalizeCapabilityValue(value) {
    if (value === undefined || value === null || value === "") {
        return "N/A";
    }
    if (typeof value === "boolean") {
        return value ? "Yes" : "No";
    }
    if (Array.isArray(value)) {
        return value.length ? value.join(", ") : "N/A";
    }
    if (typeof value === "object") {
        try {
            return JSON.stringify(value);
        } catch (error) {
            return "N/A";
        }
    }
    return String(value);
}

function mapToCollectorItems(entries) {
    return entries.map(function(entry) {
        return {
            key: entry.key,
            label: entry.label,
            value: normalizeCapabilityValue(entry.value),
            available: capabilityAvailable(entry.value),
            error: entry.error || null
        };
    });
}

function collectBaseBrowserInfo() {
    const nav = navigator || {};
    const tzName = (Intl && Intl.DateTimeFormat) ? Intl.DateTimeFormat().resolvedOptions().timeZone : null;
    const conn = nav.connection || nav.mozConnection || nav.webkitConnection || null;

    const userAgentDataBrands = (nav.userAgentData && Array.isArray(nav.userAgentData.brands))
        ? nav.userAgentData.brands.map(function(brand) {
            return brand.brand + " " + brand.version;
        })
        : null;

    return {
        generatedAt: new Date().toISOString(),
        sections: [
            {
                key: "browser",
                title: "Browser",
                items: mapToCollectorItems([
                    { key: "userAgent", label: "User Agent", value: nav.userAgent || null },
                    { key: "platform", label: "Platform", value: nav.platform || null },
                    { key: "vendor", label: "Vendor", value: nav.vendor || null },
                    { key: "product", label: "Product", value: nav.product || null },
                    { key: "cookieEnabled", label: "Cookies Enabled", value: nav.cookieEnabled },
                    { key: "doNotTrack", label: "Do Not Track", value: nav.doNotTrack || null },
                    { key: "webdriver", label: "Webdriver", value: nav.webdriver },
                    { key: "onLine", label: "Online", value: nav.onLine }
                ])
            },
            {
                key: "uaHints",
                title: "User-Agent Hints",
                items: mapToCollectorItems([
                    { key: "brands", label: "Brands", value: userAgentDataBrands },
                    { key: "mobile", label: "Mobile", value: nav.userAgentData ? nav.userAgentData.mobile : null },
                    { key: "platform", label: "UA Platform", value: nav.userAgentData ? nav.userAgentData.platform : null }
                ])
            },
            {
                key: "localeTime",
                title: "Locale & Time",
                items: mapToCollectorItems([
                    { key: "language", label: "Language", value: nav.language || null },
                    { key: "languages", label: "Languages", value: nav.languages || null },
                    { key: "timezone", label: "Timezone", value: tzName || null },
                    { key: "timezoneOffsetMinutes", label: "Timezone Offset (minutes)", value: new Date().getTimezoneOffset() },
                    { key: "currentLocalTime", label: "Current Local Time", value: new Date().toString() }
                ])
            },
            {
                key: "screen",
                title: "Screen & Viewport",
                items: mapToCollectorItems([
                    { key: "screenWidth", label: "Screen Width", value: window.screen ? window.screen.width : null },
                    { key: "screenHeight", label: "Screen Height", value: window.screen ? window.screen.height : null },
                    { key: "availWidth", label: "Available Width", value: window.screen ? window.screen.availWidth : null },
                    { key: "availHeight", label: "Available Height", value: window.screen ? window.screen.availHeight : null },
                    { key: "colorDepth", label: "Color Depth", value: window.screen ? window.screen.colorDepth : null },
                    { key: "pixelDepth", label: "Pixel Depth", value: window.screen ? window.screen.pixelDepth : null },
                    { key: "innerWidth", label: "Viewport Width", value: window.innerWidth || null },
                    { key: "innerHeight", label: "Viewport Height", value: window.innerHeight || null },
                    { key: "devicePixelRatio", label: "Device Pixel Ratio", value: window.devicePixelRatio || null }
                ])
            },
            {
                key: "hardware",
                title: "Hardware",
                items: mapToCollectorItems([
                    { key: "hardwareConcurrency", label: "CPU Threads", value: nav.hardwareConcurrency || null },
                    { key: "deviceMemory", label: "Device Memory (GB, hint)", value: nav.deviceMemory || null },
                    { key: "maxTouchPoints", label: "Max Touch Points", value: nav.maxTouchPoints || null }
                ])
            },
            {
                key: "network",
                title: "Network Hints",
                items: mapToCollectorItems([
                    { key: "effectiveType", label: "Effective Type", value: conn ? conn.effectiveType : null },
                    { key: "downlink", label: "Downlink (Mbps)", value: conn ? conn.downlink : null },
                    { key: "rtt", label: "RTT (ms)", value: conn ? conn.rtt : null },
                    { key: "saveData", label: "Save-Data", value: conn ? conn.saveData : null }
                ])
            },
            {
                key: "capabilities",
                title: "Capabilities",
                items: mapToCollectorItems([
                    { key: "clipboard", label: "Clipboard API", value: !!(nav.clipboard && nav.clipboard.writeText) },
                    { key: "serviceWorker", label: "Service Worker", value: !!nav.serviceWorker },
                    { key: "geolocation", label: "Geolocation API", value: !!nav.geolocation },
                    { key: "notifications", label: "Notifications API", value: ("Notification" in window) },
                    { key: "bluetooth", label: "Web Bluetooth", value: !!nav.bluetooth },
                    { key: "usb", label: "WebUSB", value: !!nav.usb },
                    { key: "nfc", label: "WebNFC", value: !!nav.nfc },
                    { key: "webgpu", label: "WebGPU", value: !!nav.gpu },
                    { key: "webAssembly", label: "WebAssembly", value: ("WebAssembly" in window) },
                    { key: "sharedWorker", label: "SharedWorker", value: ("SharedWorker" in window) },
                    { key: "indexedDb", label: "IndexedDB", value: ("indexedDB" in window) },
                    { key: "localStorage", label: "localStorage", value: ("localStorage" in window) },
                    { key: "sessionStorage", label: "sessionStorage", value: ("sessionStorage" in window) },
                    { key: "crypto", label: "WebCrypto", value: !!(window.crypto && window.crypto.subtle) }
                ])
            }
        ]
    };
}

function collectWebGlInfo() {
    const section = { key: "webgl", title: "WebGL", items: [] };
    const canvas = document.createElement("canvas");
    const gl = canvas.getContext("webgl") || canvas.getContext("experimental-webgl");
    if (!gl) {
        section.items = mapToCollectorItems([
            { key: "supported", label: "WebGL Supported", value: false }
        ]);
        return section;
    }

    let renderer = null;
    let vendor = null;
    try {
        const ext = gl.getExtension("WEBGL_debug_renderer_info");
        if (ext) {
            renderer = gl.getParameter(ext.UNMASKED_RENDERER_WEBGL);
            vendor = gl.getParameter(ext.UNMASKED_VENDOR_WEBGL);
        }
    } catch (error) {
        renderer = null;
        vendor = null;
    }

    section.items = mapToCollectorItems([
        { key: "supported", label: "WebGL Supported", value: true },
        { key: "version", label: "WebGL Version", value: gl.getParameter(gl.VERSION) || null },
        { key: "shadingLanguageVersion", label: "Shading Language Version", value: gl.getParameter(gl.SHADING_LANGUAGE_VERSION) || null },
        { key: "renderer", label: "Renderer", value: renderer },
        { key: "vendor", label: "Vendor", value: vendor }
    ]);
    return section;
}

async function collectPermissionsSection() {
    const section = { key: "permissions", title: "Permissions", items: [] };
    if (!navigator.permissions || !navigator.permissions.query) {
        section.items = mapToCollectorItems([
            { key: "supported", label: "Permissions API", value: false }
        ]);
        return section;
    }

    const permissionNames = [
        "geolocation",
        "notifications",
        "microphone",
        "camera",
        "clipboard-read",
        "clipboard-write"
    ];
    const items = [{ key: "supported", label: "Permissions API", value: true }];

    for (const name of permissionNames) {
        try {
            const status = await navigator.permissions.query({ name: name });
            items.push({
                key: name,
                label: name,
                value: status && status.state ? status.state : null
            });
        } catch (error) {
            items.push({
                key: name,
                label: name,
                value: null,
                error: "Unsupported or blocked"
            });
        }
    }

    section.items = mapToCollectorItems(items);
    return section;
}

async function collectWebRtcSection() {
    const section = { key: "webrtc", title: "WebRTC Candidates", items: [] };
    if (typeof RTCPeerConnection === "undefined") {
        section.items = mapToCollectorItems([
            { key: "supported", label: "RTCPeerConnection", value: false }
        ]);
        return section;
    }

    const localCandidates = [];
    let candidateError = null;

    try {
        const pc = new RTCPeerConnection({ iceServers: [] });
        pc.createDataChannel("probe");
        pc.onicecandidate = function(event) {
            if (!event || !event.candidate || !event.candidate.candidate) {
                return;
            }
            const candidate = event.candidate.candidate;
            const parts = candidate.split(" ");
            if (parts.length >= 8) {
                localCandidates.push({
                    protocol: parts[2] || null,
                    address: parts[4] || null,
                    port: parts[5] || null,
                    type: parts[7] || null
                });
            }
        };

        const offer = await pc.createOffer();
        await pc.setLocalDescription(offer);
        await new Promise(function(resolve) { setTimeout(resolve, 1200); });
        pc.close();
    } catch (error) {
        candidateError = error && error.message ? error.message : "Failed to collect WebRTC candidates.";
    }

    section.items = mapToCollectorItems([
        { key: "supported", label: "RTCPeerConnection", value: true },
        { key: "candidateCount", label: "Candidate Count", value: localCandidates.length },
        { key: "candidates", label: "Candidates", value: localCandidates.length ? localCandidates : null },
        { key: "error", label: "Probe Error", value: candidateError }
    ]);
    return section;
}

async function collectPublicIpSection() {
    const section = { key: "publicIp", title: "Public IP (External)", items: [] };
    try {
        const response = await fetch("https://api.ipify.org?format=json", { method: "GET" });
        const data = await response.json();
        section.items = mapToCollectorItems([
            { key: "ip", label: "Public IP", value: data && data.ip ? data.ip : null }
        ]);
    } catch (error) {
        section.items = mapToCollectorItems([
            { key: "ip", label: "Public IP", value: null, error: "Lookup failed" }
        ]);
    }
    return section;
}

async function collectBrowserInfo(options) {
    const opts = options || {};
    const info = collectBaseBrowserInfo();
    info.sections.push(collectWebGlInfo());

    if (opts.includePermissions) {
        info.sections.push(await collectPermissionsSection());
    }
    if (opts.includeWebRtc) {
        info.sections.push(await collectWebRtcSection());
    }
    if (opts.includePublicIp) {
        info.sections.push(await collectPublicIpSection());
    }

    return info;
}

function getClientCryptoEnvironment() {
    const subtle = window.crypto && window.crypto.subtle;
    return {
        hasSubtle: !!subtle,
        secure: !!window.isSecureContext
    };
}

/** True when browser client-side key generation (auto/client) can run. */
function clientCryptoClientGenerationAvailable() {
    const env = getClientCryptoEnvironment();
    return env.secure && env.hasSubtle;
}

/**
 * Single HTTPS / WebCrypto warning for key generators and crypto diagnostics.
 * @param {string} marginClass - Bootstrap margin on the alert (e.g. mb-2, mb-3).
 * @returns {string} Empty when client generation is available; otherwise one alert with icon.
 */
function buildClientCryptoWarningBannerHtml(marginClass) {
    if (clientCryptoClientGenerationAvailable()) {
        return "";
    }
    marginClass = marginClass || "mb-3";
    const env = getClientCryptoEnvironment();
    let detail = "";
    if (!env.secure && !env.hasSubtle) {
        detail = "This page is not a secure context (use HTTPS or <code>localhost</code>) and <code>window.crypto.subtle</code> is unavailable.";
    } else if (!env.secure) {
        detail = "This page is not a secure context. Browsers restrict WebCrypto on plain HTTP; use HTTPS or <code>localhost</code>.";
    } else {
        detail = "<code>window.crypto.subtle</code> is not available in this browser.";
    }
    return "<div class=\"alert alert-warning " + marginClass + " d-flex align-items-start gap-2\" role=\"alert\">" +
        "<i class=\"icon-triangle-alert flex-shrink-0 mt-1\" aria-hidden=\"true\"></i>" +
        "<div><strong>Client-side generation unavailable.</strong> " + detail +
        " <strong>Generation mode is set to server-side only.</strong> Auto and client-only are disabled until this environment supports WebCrypto.</div>" +
        "</div>";
}

/** Force server mode and disable auto/client when WebCrypto cannot be used. */
function applyKeygenGenerationModeConstraints($scope) {
    const $forms = ($scope && $scope.length)
        ? $scope.find("form[data-action='keypair_generate'], form[data-action='ssh_keygen']")
        : $("form[data-action='keypair_generate'], form[data-action='ssh_keygen']");
    const canUseClient = clientCryptoClientGenerationAvailable();
    $forms.each(function() {
        const $form = $(this);
        const $sel = $form.find("select[name='generation_mode']");
        if (!$sel.length) {
            return;
        }
        const $auto = $sel.find("option[value='auto']");
        const $client = $sel.find("option[value='client']");
        if (canUseClient) {
            $auto.prop("disabled", false);
            $client.prop("disabled", false);
        } else {
            $auto.prop("disabled", true);
            $client.prop("disabled", true);
            $sel.val("server");
        }
        updatePassphraseStateForForm($form);
    });
}

function refreshClientCryptoGeneratorUi($scope) {
    const $targets = ($scope && $scope.length)
        ? $scope.find(".client-crypto-generator-banner")
        : $(".client-crypto-generator-banner");
    const html = buildClientCryptoWarningBannerHtml("mb-2");
    $targets.each(function() {
        $(this).html(html);
    });
    applyKeygenGenerationModeConstraints($scope);
}

function buildClientCryptoDiagnosticsHtml() {
    const env = getClientCryptoEnvironment();

    const items = [
        { label: "WebCrypto available", value: env.hasSubtle ? "Yes" : "No" },
        { label: "Secure context (HTTPS / localhost)", value: env.secure ? "Yes" : "No" },
        { label: "User agent", value: (navigator && navigator.userAgent) || "N/A" }
    ];

    let html = "<div class='card border-info mt-3 mb-3'><h5 class='card-header'>Client-side Crypto Diagnostics (Browser)</h5><div class='card-body'>";
    html += "<p class='mb-3 text-muted'>Basic browser-side crypto/runtime signals. Detailed browser diagnostics are available in the Browser Inspector tool.</p>";

    html += buildClientCryptoWarningBannerHtml("mb-3");

    html += "<div class='table-responsive'><table class='table table-dark table-striped mb-0'><thead><tr><th>Field</th><th>Value</th></tr></thead><tbody>";
    items.forEach(function(item) {
        html += "<tr><td style='width: 30%;'><code>" + htmlEscape(item.label) + "</code></td><td>" + htmlEscape(item.value) + "</td></tr>";
    });
    html += "</tbody></table></div>";

    if (env.secure && env.hasSubtle) {
        html += "<div class='alert alert-success mb-0' role='alert'><strong>Client-side crypto OK.</strong> HTTPS (or localhost) and WebCrypto are available; browser key generation can run when you choose client or auto mode.</div>";
    }

    html += "</div></div>";
    return html;
}

function buildBrowserInspectorStatusBadgeHtml(item) {
    if (item.error) {
        const full = String(item.error);
        const short = full.length > 56 ? full.slice(0, 53) + "…" : full;
        return "<span class='badge bg-danger text-white' title=\"" + htmlEscape(full) + "\">" + htmlEscape(short) + "</span>";
    }
    if (!item.available) {
        return "<span class='badge bg-secondary text-white'>N/A</span>";
    }
    const raw = item.value === undefined || item.value === null ? "" : String(item.value).trim();
    const lower = raw.toLowerCase();
    if (lower === "granted") {
        return "<span class='badge bg-success text-white'>Granted</span>";
    }
    if (lower === "denied") {
        return "<span class='badge bg-danger text-white'>Denied</span>";
    }
    if (lower === "prompt") {
        return "<span class='badge bg-warning text-dark'>Prompt</span>";
    }
    if (raw === "Yes") {
        return "<span class='badge bg-success text-white'>Yes</span>";
    }
    if (raw === "No") {
        return "<span class='badge bg-secondary text-white'>No</span>";
    }
    return "<span class='badge bg-success text-white'>OK</span>";
}

function renderBrowserSections(info) {
    const sections = Array.isArray(info.sections) ? info.sections : [];
    let html = "<div class='mb-3'><strong>Generated:</strong> " + htmlEscape(info.generatedAt || "") + "</div>";

    sections.forEach(function(section) {
        html += "<div class='card border-info mb-3'>";
        html += "<h5 class='card-header'>" + htmlEscape(section.title || section.key || "Section") + "</h5>";
        html += "<div class='card-body p-0'>";
        html += "<div class='table-responsive'><table class='table table-dark table-striped mb-0'><thead><tr><th>Field</th><th>Value</th><th>Status</th></tr></thead><tbody>";
        (section.items || []).forEach(function(item) {
            html += "<tr>";
            html += "<td style='width: 30%;'><code>" + htmlEscape(item.label || item.key || "") + "</code></td>";
            html += "<td style='white-space: pre-wrap; word-break: break-word;'>" + htmlEscape(item.value) + "</td>";
            html += "<td style='width: 18%; white-space: nowrap;'>" + buildBrowserInspectorStatusBadgeHtml(item) + "</td>";
            html += "</tr>";
        });
        html += "</tbody></table></div></div></div>";
    });

    return html;
}

function renderBrowserInfoHtml(info) {
    const rawJson = JSON.stringify(info, null, 2);
    let html = renderBrowserSections(info);
    html += "<div class='card border-secondary mt-3'>";
    html += "<h5 class='card-header'><span>Raw JSON</span></h5>";
    html += "<div class='card-body'>";
    html += "<div class='copyable-content'>";
    html += "<pre class='copyable-body' id='browserInfoJson' style='margin: 0; font-family: inherit; font-size: inherit;'>" + htmlEscape(rawJson) + "</pre>";
    html += "<div class='copyable-actions'>";
    html += "<button type='button' class='btn btn-sm " + btnClass("light") + "' onclick='copyToClipboard(\"browserInfoJson\", this)' style='white-space: nowrap; border: 1px solid #e9ecef;'><i class='icon-clipboard'></i> Copy JSON</button>";
    html += "</div></div>";
    html += "</div></div>";
    return html;
}

async function maybeHandleBrowserInspector(form, responseObj) {
    const action = (form.data("action") || "").toLowerCase();
    if (action !== "browser_inspect") {
        return false;
    }

    showData(responseObj, buildLoadingHtml("Detecting browser details..."));

    try {
        const info = await collectBrowserInfo({
            includePermissions: form.find("[name='include_permissions']").is(":checked"),
            includeWebRtc: form.find("[name='include_webrtc']").is(":checked"),
            includePublicIp: form.find("[name='include_public_ip']").is(":checked")
        });
        showData(responseObj, renderBrowserInfoHtml(info));
    } catch (error) {
        const message = error && error.message ? error.message : "Failed to inspect browser details.";
        showData(responseObj, "<div class='alert alert-danger'>" + htmlEscape(message) + "</div>");
    }

    return true;
}

function newClientCopyableElementId() {
    if (window.crypto && typeof window.crypto.randomUUID === "function") {
        return "copy_" + window.crypto.randomUUID().replace(/-/g, "");
    }
    return "copy_cli_" + Date.now().toString(36) + "_" + Math.random().toString(36).slice(2, 12);
}

/**
 * Labelled copyable output with Copy and Download buttons, built in the browser.
 * @param {{label: string, content: string, filename: string}} item
 */
function clientCopyableBlockHtml(item) {
    const copyId = newClientCopyableElementId();
    const encoded = "data:text/plain;charset=utf-8," + encodeURIComponent(item.content);
    return "<div style='margin-bottom:15px;'>"
        + "<strong class='copyable-label'>" + htmlEscape(item.label) + "</strong>"
        + "<div class='copyable-content'>"
        + "<div class='copyable-body' id='" + htmlEscape(copyId) + "'>" + htmlEscape(item.content) + "</div>"
        + "<div class='copyable-actions'>"
        + "<button type='button' class='btn btn-sm " + btnClass("light") + "' onclick=\"copyToClipboard('" + htmlEscape(copyId) + "', this)\" style='white-space: nowrap; border: 1px solid #e9ecef;'>"
        + "<i class='icon-copy'></i> Copy</button>"
        + "<a class='btn " + btnClass("light") + " btn-sm' download='" + htmlEscape(item.filename) + "' href='" + encoded + "' style='white-space: nowrap; border: 1px solid #e9ecef;'>"
        + "<i class='icon-download'></i> Download " + htmlEscape(item.label)
        + "</a></div></div></div>";
}

function buildClientKeyOutput(items, title) {
    let html = "<div class='card border-info mb-3'><h5 class='card-header'>" + htmlEscape(title) + "</h5><div class='card-body'>";
    items.forEach(function(item) {
        html += clientCopyableBlockHtml(item);
    });
    html += "</div></div>";
    return html;
}

/** SSH client output: public only in panels; private always visible (matches server when no OpenSSH). */
function buildClientSshKeyOutput(slotItems, title) {
    const publicSlotLabels = {
        "pem-public": "PEM",
        "openssh-public": "OpenSSH (one-line)"
    };
    const publicOrder = ["pem-public", "openssh-public"];
    const bySlot = {};
    slotItems.forEach(function(it) {
        bySlot[it.slot] = it;
    });

    const presentPublic = [];
    publicOrder.forEach(function(slot) {
        if (bySlot[slot]) {
            presentPublic.push(slot);
        }
    });
    const publicCount = presentPublic.length;

    let selectRow = "";
    if (publicCount > 1) {
        let optionsHtml = "";
        presentPublic.forEach(function(slot) {
            optionsHtml += "<option value=\"" + htmlEscape(slot) + "\">" + htmlEscape(publicSlotLabels[slot]) + "</option>";
        });
        selectRow = "<div class=\"mb-3 crypto-ssh-public-format-row d-flex flex-wrap align-items-center gap-2\">"
            + "<label class=\"form-label mb-0 me-1\"><strong>Public key output</strong></label>"
            + "<select class=\"form-select form-select-lg crypto-ssh-output-format\" style=\"max-width:22rem\">"
            + optionsHtml
            + "</select></div>";
    }

    let panelsHtml = "";
    let isFirst = true;
    presentPublic.forEach(function(slot) {
        const item = bySlot[slot];
        let panelClass = "crypto-ssh-output-panel";
        if (publicCount > 1 && !isFirst) {
            panelClass += " d-none";
        }
        isFirst = false;
        panelsHtml += "<div class=\"" + panelClass + "\" data-format=\"" + htmlEscape(slot) + "\">";
        panelsHtml += clientCopyableBlockHtml(item) + "</div>";
    });

    let privateHtml = "";
    const priv = bySlot["private-pem"];
    if (priv) {
        privateHtml = "<div class=\"crypto-ssh-private-block mt-3 pt-3 border-top border-secondary\">"
            + clientCopyableBlockHtml(priv) + "</div>";
    }

    return "<div class=\"card border-info mb-3 crypto-ssh-key-output-card\" data-crypto-ssh-output>"
        + "<h5 class=\"card-header\">" + htmlEscape(title) + "</h5>"
        + "<div class=\"card-body\">"
        + selectRow
        + "<div class=\"crypto-ssh-output-panels\">" + panelsHtml + "</div>"
        + privateHtml
        + "</div></div>";
}

async function clientGeneratePemPair(algorithm, rsaBits, ecdsaCurve) {
    const subtle = window.crypto && window.crypto.subtle;
    if (!subtle) throw new Error("WebCrypto is unavailable in this browser.");

    let algo;
    if (algorithm === "rsa") {
        algo = {
            name: "RSA-PSS",
            modulusLength: rsaBits,
            publicExponent: new Uint8Array([1, 0, 1]),
            hash: "SHA-256"
        };
    } else if (algorithm === "ecdsa") {
        const namedCurve = ecdsaCurve === "secp384r1" ? "P-384" : (ecdsaCurve === "secp521r1" ? "P-521" : "P-256");
        algo = { name: "ECDSA", namedCurve: namedCurve };
    } else if (algorithm === "ed25519") {
        algo = { name: "Ed25519" };
    } else {
        throw new Error("Unsupported client algorithm: " + algorithm);
    }

    const keyPair = await subtle.generateKey(algo, true, ["sign", "verify"]);
    const privatePkcs8 = await subtle.exportKey("pkcs8", keyPair.privateKey);
    const publicSpki = await subtle.exportKey("spki", keyPair.publicKey);

    return {
        privatePem: derToPem(privatePkcs8, "PRIVATE KEY"),
        publicPem: derToPem(publicSpki, "PUBLIC KEY")
    };
}

async function maybeHandleClientSideKeygen(form, responseObj) {
    const action = form.data("action") || "";
    if (action !== "keypair_generate" && action !== "ssh_keygen") {
        return false;
    }

    const mode = (form.find("[name='generation_mode']").val() || "server").toLowerCase();
    if (mode === "server") {
        return false;
    }

    const passphraseEnabled = form.find("[name='passphrase_enabled']").is(":checked");
    const passphrase = passphraseEnabled ? (form.find("[name='passphrase']").val() || "").trim() : "";
    const isSsh = action === "ssh_keygen";
    if (passphraseEnabled && passphrase === "") {
        showData(responseObj, "<div class='alert alert-danger'>Passphrase protection is enabled, but no passphrase was entered.</div>");
        return true;
    }
    if (passphraseEnabled && passphrase !== "") {
        if (mode === "auto") return false;
        showData(responseObj, "<div class='alert alert-warning'>Client-side mode does not support private-key passphrase encryption yet. Use server mode.</div>");
        return true;
    }

    if (isSsh && mode === "auto") {
        // Prefer server for SSH in auto mode so OpenSSH output is always included.
        return false;
    }

    const subtle = window.crypto && window.crypto.subtle;
    if (!subtle) {
        if (mode === "auto") return false;
        showData(responseObj, "<div class='alert alert-danger'>WebCrypto is unavailable in this browser. Use server mode.</div>");
        return true;
    }

    const selected = form.find("[name='algorithm']").val() || "ed25519";
    const rsaBits = parseInt(form.find("[name='rsa_bits']").val() || "4096", 10);
    const ecdsaCurve = form.find("[name='ecdsa_curve']").val() || "prime256v1";
    const list = selected === "all-available" ? ["rsa", "ecdsa", "ed25519"] : [selected];

    let output = "";
    let generatedCount = 0;
    for (const algorithm of list) {
        try {
            const pair = await clientGeneratePemPair(algorithm, rsaBits, ecdsaCurve);
            const suffix = algorithm === "rsa" ? ("-" + rsaBits) : (algorithm === "ecdsa" ? ("-" + ecdsaCurve) : "");
            if (isSsh) {
                output += "<div class='alert alert-warning'>OpenSSH one-line public keys are not generated in the browser—public PEM and private PEM are shown; use server mode for OpenSSH + PEM public together.</div>";
                const slotItems = [
                    { slot: "pem-public", label: algorithm.toUpperCase() + " Public Key (PEM)", content: pair.publicPem, filename: "public-" + algorithm + suffix + ".pem" },
                    { slot: "private-pem", label: algorithm.toUpperCase() + " Private Key (PEM)", content: pair.privatePem, filename: "private-" + algorithm + suffix + ".pem" }
                ];
                output += buildClientSshKeyOutput(slotItems, algorithm.toUpperCase() + " Client-side SSH Key Material");
            } else {
                const items = [
                    { label: algorithm.toUpperCase() + " Public Key (PEM)", content: pair.publicPem, filename: "public-" + algorithm + suffix + ".pem" },
                    { label: algorithm.toUpperCase() + " Private Key (PEM)", content: pair.privatePem, filename: "private-" + algorithm + suffix + ".pem" }
                ];
                output += buildClientKeyOutput(items, algorithm.toUpperCase() + " Client-side Keypair");
            }
            generatedCount++;
        } catch (err) {
            if (mode === "auto") {
                continue;
            }
            output += "<div class='alert alert-warning'>" + htmlEscape((algorithm.toUpperCase() + ": " + (err && err.message ? err.message : "Client generation failed."))) + "</div>";
        }
    }

    if (generatedCount === 0) {
        if (mode === "auto") return false;
        showData(responseObj, output || "<div class='alert alert-danger'>No keys were generated client-side.</div>");
        return true;
    }

    output = "<div class='alert alert-info'>Generated via browser WebCrypto (client-side).</div>" + output;
    showData(responseObj, output);
    return true;
}

function updatePassphraseStateForForm($form) {
    const $field = $form.find("[data-crypto-passphrase-field]");
    const $pass = $form.find("input[name='passphrase']");
    const $toggle = $form.find("input[name='passphrase_enabled']");
    const $inputWrap = $field.find("[data-crypto-passphrase-input]");
    if (!$pass.length) return;

    const mode = ($form.find("[name='generation_mode']").val() || "").toLowerCase();
    const isClientOnly = mode === "client";
    const originalPlaceholder = $pass.attr("data-original-placeholder") || "Enter a passphrase to encrypt the private key";

    if (isClientOnly) {
        if ($toggle.length) {
            $toggle.prop("checked", false).prop("disabled", true);
        }
        $pass.val("").prop("disabled", true);
        $pass.attr("placeholder", "Disabled in client-side mode; use server/auto for passphrase protection");
        if ($inputWrap.length) {
            $inputWrap.addClass("d-none");
        }
        return;
    }

    if ($toggle.length) {
        $toggle.prop("disabled", false);
        const enabled = $toggle.is(":checked");
        if ($inputWrap.length) {
            $inputWrap.toggleClass("d-none", !enabled);
        }
        if (enabled) {
            $pass.prop("disabled", false);
            $pass.attr("placeholder", originalPlaceholder);
        } else {
            $pass.val("").prop("disabled", true);
            $pass.attr("placeholder", originalPlaceholder);
        }
        return;
    }

    $pass.prop("disabled", false);
    $pass.attr("placeholder", originalPlaceholder);
}

/* ===================================================================== */
/*                         FUNCTION: setFormVal                          */
/* ===================================================================== */
function setFormVal(form, name = "action", value = "") {
    console.log("[setFormVal] Setting form value " + name + " to: " + value);
    $(form).find(".setFormVal[name='" + name + "']").remove();
    var hiddenInput = $("<input>")
        .attr("class", "setFormVal")
        .attr("type", "hidden")
        .attr("name", name).val(value);
    $(form).append(hiddenInput);
}

/* ===================================================================== */
/*                       FUNCTION: getFormSubmitter                       */
/* ===================================================================== */
/**
 * Resolve the submit button that triggered a form submit.
 * jQuery's serialize() never includes buttons, and on Enter (implicit
 * submission) focus stays in the text field, so `.genBtn:focus` is empty.
 * Order: SubmitEvent.submitter (set by the browser for clicks and Enter),
 * then a focused submit button inside this form, then the form's first
 * submit button (the browser's default button for implicit submission).
 */
function getFormSubmitter(form, e) {
    var $form = $(form);
    var submitter = e && e.originalEvent && e.originalEvent.submitter;
    if (submitter && $form.has(submitter).length) {
        return $(submitter);
    }
    var $focused = $form.find("button[type=submit]:focus, input[type=submit]:focus").first();
    if ($focused.length) {
        return $focused;
    }
    return $form.find("button[type=submit], input[type=submit]").first();
}

const ACTIVE_MODULE_STORAGE_KEY = "rand.activeModule";

function normalizeModuleHash(value) {
    const raw = (value || "").replace(/^#/, "").trim();
    // Strip subtab portion (e.g. "networking/dns" -> "networking")
    const moduleName = raw.split("/")[0];
    return moduleName ? ("#" + moduleName) : "";
}

function getSubtabFromHash(value) {
    const raw = (value || "").replace(/^#/, "").trim();
    const parts = raw.split("/");
    return parts.length > 1 ? parts[1] : "";
}

function persistActiveModule(hashValue) {
    const normalizedHash = normalizeModuleHash(hashValue);
    if (!normalizedHash) {
        return;
    }
    try {
        window.localStorage.setItem(ACTIVE_MODULE_STORAGE_KEY, normalizedHash);
    } catch (error) {
        // localStorage can be unavailable in privacy-restricted contexts.
    }
}

/* ===================================================================== */
/*          Sidebar navigation (includes/navbar.php) + recent tools      */
/* ===================================================================== */
const RECENT_TOOLS_STORAGE_KEY = "rand.recentTools";
const RECENT_TOOLS_MAX = 6;
const NAV_COLLAPSED_STORAGE_KEY = "rand.navCollapsed";
const SIDEBAR_MOBILE_MAX_WIDTH = 991.98;

function readStoredList(key) {
    try {
        const list = JSON.parse(window.localStorage.getItem(key) || "[]");
        return Array.isArray(list) ? list.filter(function(t) { return typeof t === "string"; }) : [];
    } catch (error) {
        return [];
    }
}

function writeStoredList(key, list) {
    try {
        window.localStorage.setItem(key, JSON.stringify(list));
    } catch (error) {
        // localStorage can be unavailable in privacy-restricted contexts.
    }
}

function isSidebarMobile() {
    return window.matchMedia("(max-width: " + SIDEBAR_MOBILE_MAX_WIDTH + "px)").matches;
}

function sidebarToolLink(moduleName) {
    return $("#randSidebarNav .rand-nav-link").filter(function() { return this.dataset.show === moduleName; }).first();
}

function setSidebarActive(moduleName) {
    $("#randSidebar .rand-nav-link.active").removeClass("active").removeAttr("aria-current");
    const $link = sidebarToolLink(moduleName);
    if (!$link.length) {
        return;
    }
    $link.addClass("active").attr("aria-current", "page");
    // Open the group for this visit without changing the saved collapsed state.
    $link.closest(".rand-nav-group").removeClass("is-collapsed")
        .find("[data-nav-group-toggle]").attr("aria-expanded", "true");
    $link[0].scrollIntoView({ block: "nearest" });
    // On small screens the sidebar is a dropdown; close it once a tool is picked.
    if (isSidebarMobile()) {
        $("#randSidebarBody").removeClass("show");
        $(".rand-sidebar-toggler").attr("aria-expanded", "false");
    }
}

function setNavGroupCollapsed($group, collapsed) {
    $group.toggleClass("is-collapsed", collapsed)
        .find("[data-nav-group-toggle]").attr("aria-expanded", collapsed ? "false" : "true");
}

function filterSidebarTools(query) {
    const words = (query || "").toLowerCase().split(/\s+/).filter(Boolean);
    let anyVisible = false;
    $("#randSidebarNav .rand-nav-group").each(function() {
        let groupVisible = false;
        $(this).find(".rand-nav-link").each(function() {
            const haystack = this.dataset.search || "";
            const match = words.every(function(w) { return haystack.indexOf(w) !== -1; });
            this.parentElement.classList.toggle("d-none", !match);
            groupVisible = groupVisible || match;
        });
        this.classList.toggle("d-none", !groupVisible);
        anyVisible = anyVisible || groupVisible;
    });
    $("#randSidebarNav").toggleClass("is-filtering", words.length > 0);
    $("#randSidebarNav .rand-nav-top").toggleClass("d-none", words.length > 0);
    $("#navEmpty").toggleClass("d-none", anyVisible);
}

function recordRecentTool(moduleName) {
    if (!moduleName || moduleName === "dashboard") {
        return;
    }
    const list = readStoredList(RECENT_TOOLS_STORAGE_KEY).filter(function(t) { return t !== moduleName; });
    list.unshift(moduleName);
    writeStoredList(RECENT_TOOLS_STORAGE_KEY, list.slice(0, RECENT_TOOLS_MAX));
}

// Builds dashboard tiles from the sidebar links, so tool names, icons and colours live in navbar.php only.
function renderRecentTools() {
    const $recent = $("#dashRecent");
    if (!$recent.length) {
        return;
    }
    $recent.empty();
    readStoredList(RECENT_TOOLS_STORAGE_KEY).forEach(function(tool) {
        const $link = sidebarToolLink(tool);
        if (!$link.length) {
            return;
        }
        const accent = $link.closest(".rand-nav-group").data("accent") || "";
        const $tile = $("<a>", { class: "link dash-tool", href: "#" + tool })
            .css("--dash-accent", accent)
            .append($("<span>", { class: "dash-tool-icon" }).append($link.find("i").first().clone()))
            .append($("<span>", { class: "dash-tool-name", text: $link.data("name") || tool }));
        $recent.append($tile);
    });
    $("#dashRecentEmpty").toggleClass("d-none", $recent.children().length > 0);
}

function focusSidebarSearch() {
    const search = document.getElementById("navSearch");
    if (!search) {
        return;
    }
    if (isSidebarMobile()) {
        $("#randSidebarBody").addClass("show");
        $(".rand-sidebar-toggler").attr("aria-expanded", "true");
    }
    search.focus();
    search.select();
}

function initSidebarNav() {
    const collapsed = readStoredList(NAV_COLLAPSED_STORAGE_KEY);
    $("#randSidebarNav .rand-nav-group").each(function() {
        setNavGroupCollapsed($(this), collapsed.indexOf(this.dataset.group) !== -1);
    });

    $(document).on("click", "[data-nav-group-toggle]", function() {
        const $group = $(this).closest(".rand-nav-group");
        setNavGroupCollapsed($group, !$group.hasClass("is-collapsed"));
        const groups = $("#randSidebarNav .rand-nav-group.is-collapsed").map(function() { return this.dataset.group; }).get();
        writeStoredList(NAV_COLLAPSED_STORAGE_KEY, groups);
    });

    $(document).on("input", "#navSearch", function() {
        filterSidebarTools(this.value);
    });
    $(document).on("keydown", "#navSearch", function(e) {
        if (e.key === "Enter") {
            const $first = $("#randSidebarNav .rand-nav-group:not(.d-none) li:not(.d-none) .rand-nav-link").first();
            if ($first.length) {
                e.preventDefault();
                navigate($first.attr("href"));
                this.value = "";
                filterSidebarTools("");
                this.blur();
            }
        } else if (e.key === "Escape") {
            this.value = "";
            filterSidebarTools("");
            this.blur();
        }
    });
    // "/" jumps to the tool filter unless the user is typing somewhere.
    $(document).on("keydown", function(e) {
        if (e.key !== "/" || e.ctrlKey || e.metaKey || e.altKey) {
            return;
        }
        const el = document.activeElement;
        if (el && (el.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(el.tagName))) {
            return;
        }
        e.preventDefault();
        focusSidebarSearch();
    });
    // Dashboard tiles are built after the .link click handler is bound.
    $(document).on("click", "#dashRecent .link, [data-focus-nav-search]", function(e) {
        e.preventDefault();
        if (this.hasAttribute("data-focus-nav-search")) {
            focusSidebarSearch();
        } else {
            navigate($(this).attr("href"));
        }
    });
    // "New in vX" strip opens the About modal on the Changelog tab.
    $(document).on("click", "[data-open-changelog]", function() {
        $("#aboutModal").one("shown.bs.modal", function() {
            const tabBtn = document.getElementById("changelogTabBtn");
            if (tabBtn) {
                tabBtn.click();
            }
        });
    });

    renderRecentTools();
}

function getPreferredInitialModule() {
    // Preserve subtab from URL hash (e.g. #networking/dns)
    const rawHash = (window.location.hash || "").replace(/^#/, "").trim();
    if (rawHash) {
        return "#" + rawHash;
    }
    try {
        const storedModule = normalizeModuleHash(window.localStorage.getItem(ACTIVE_MODULE_STORAGE_KEY));
        if (storedModule) {
            return storedModule;
        }
    } catch (error) {
        // Ignore storage read errors and fallback to dashboard.
    }
    return "#dashboard";
}

/* ===================================================================== */
/*                        FUNCTION: initCsrFormUi                         */
/* ===================================================================== */
function initCsrFormUi($scope) {
    if (!$scope.find("#csrForm").length) {
        return;
    }
    const algEl = document.getElementById("csrAlgorithm");
    const rsaWrap = document.getElementById("csrOptRsa");
    const ecdsaWrap = document.getElementById("csrOptEcdsa");
    if (!algEl || !rsaWrap || !ecdsaWrap) {
        return;
    }
    function syncCsrKeyOptions() {
        const v = algEl.value;
        rsaWrap.classList.toggle("d-none", v !== "rsa");
        ecdsaWrap.classList.toggle("d-none", v !== "ecdsa");
    }
    $(algEl).off("change.csrKeyOpts").on("change.csrKeyOpts", syncCsrKeyOptions);
    syncCsrKeyOptions();
}

/* ===================================================================== */
/*                      FUNCTION: initKeypairSignFormUi                   */
/* ===================================================================== */
function initKeypairSignFormUi($scope) {
    if (!$scope.find("#keypairSignForm").length) {
        return;
    }
    const modeEl = document.getElementById("keypairSignMode");
    if (!modeEl) {
        return;
    }
    function syncKeypairSignVisibility() {
        const mode = (modeEl.value || "sign").toLowerCase();
        $scope.find(".keypair-sign-only").toggleClass("d-none", mode !== "sign");
        $scope.find(".keypair-verify-only").toggleClass("d-none", mode !== "verify");
    }
    $(modeEl).off("change.keypairSign").on("change.keypairSign", syncKeypairSignVisibility);
    syncKeypairSignVisibility();
}

/* ===================================================================== */
/*           Logo generator: localStorage (survives refresh)            */
/* ===================================================================== */
var RAND_LOGO_GENERATOR_STORAGE_KEY = "randLogoGenerator_v1";
var RAND_LOGO_GENERATOR_STORAGE_VER = 1;

function collectLogoGeneratorState(form) {
    var payload = { v: RAND_LOGO_GENERATOR_STORAGE_VER };
    var seen = new Set();
    for (var i = 0; i < form.elements.length; i++) {
        var el = form.elements[i];
        var name = el.name;
        if (!name || name.indexOf("logo_") !== 0) {
            continue;
        }
        if (el.type === "button" || el.type === "submit") {
            continue;
        }
        if (seen.has(name)) {
            continue;
        }
        if (el.type === "radio") {
            seen.add(name);
            var rnodes = form.querySelectorAll("[name=\"" + name + "\"]");
            for (var j = 0; j < rnodes.length; j++) {
                if (rnodes[j].checked) {
                    payload[name] = rnodes[j].value;
                    break;
                }
            }
            continue;
        }
        if (el.type === "checkbox") {
            seen.add(name);
            payload[name] = el.checked;
            continue;
        }
        seen.add(name);
        payload[name] = el.value;
    }
    return payload;
}

function applyLogoGeneratorState(form, payload, setVal) {
    if (!payload || payload.v !== RAND_LOGO_GENERATOR_STORAGE_VER) {
        return;
    }
    var skipFont = false;
    var fontSel = form.querySelector("[name=\"logo_font\"]");
    if (fontSel && payload.logo_font) {
        var fontOk = false;
        for (var fi = 0; fi < fontSel.options.length; fi++) {
            if (fontSel.options[fi].value === payload.logo_font) {
                fontOk = true;
                break;
            }
        }
        if (!fontOk) {
            skipFont = true;
        }
    }
    Object.keys(payload).forEach(function(key) {
        if (key === "v" || key.indexOf("logo_") !== 0) {
            return;
        }
        if (skipFont && key === "logo_font") {
            return;
        }
        setVal(key, payload[key]);
    });
}

function tryLoadLogoGeneratorState(form, setVal) {
    try {
        var raw = localStorage.getItem(RAND_LOGO_GENERATOR_STORAGE_KEY);
        if (!raw) {
            return;
        }
        applyLogoGeneratorState(form, JSON.parse(raw), setVal);
    } catch (e) {
        /* ignore */
    }
}

function trySaveLogoGeneratorState(form) {
    try {
        localStorage.setItem(RAND_LOGO_GENERATOR_STORAGE_KEY, JSON.stringify(collectLogoGeneratorState(form)));
    } catch (e) {
        /* quota / private mode */
    }
}

/* ===================================================================== */
/*                    FUNCTION: initLogoGeneratorUi                      */
/* ===================================================================== */
function initLogoGeneratorUi($scope) {
    const $form = $scope.find("#logoGeneratorForm");
    if (!$form.length) {
        return;
    }
    if ($form.data("randLogoGenBound")) {
        return;
    }
    $form.data("randLogoGenBound", true);

    const form = $form[0];
    const $hint = $scope.find("#logoHintText");
    let debounceTimer = null;
    let sliderPreviewTimer = null;
    let persistTimer = null;
    let activeXhr = null;
    const DEBOUNCE_MS = 0;
    const SLIDER_PREVIEW_DEBOUNCE_MS = 120;
    const PERSIST_DEBOUNCE_MS = 400;

    const setVal = (name, value) => {
        const nodes = form.querySelectorAll("[name=\"" + name + "\"]");
        if (!nodes.length) {
            return;
        }
        const first = nodes[0];
        if (first.type === "checkbox") {
            first.checked = !!value;
            return;
        }
        if (first.type === "radio") {
            const str = String(value);
            nodes.forEach((r) => {
                r.checked = r.value === str;
            });
            return;
        }
        first.value = value;
    };

    const syncGradientSwitchesFromHidden = () => {
        const bg = form.querySelector("#logo_style");
        const bgSw = form.querySelector("#logoGradientSwitch");
        if (bg && bgSw) {
            bgSw.checked = String(bg.value) === "gradient";
        }
        const tx = form.querySelector("#logo_text_style");
        const txSw = form.querySelector("#logoTextGradientSwitch");
        if (tx && txSw) {
            txSw.checked = String(tx.value) === "gradient";
        }
    };

    tryLoadLogoGeneratorState(form, setVal);
    syncGradientSwitchesFromHidden();

    const $borderToggle = $form.find("#logoBorderEnabled");
    const $borderInput = $form.find("#logo_border");
    const $borderWidthWrap = $form.find("#logoBorderWidthWrap");
    const $borderColorWrap = $form.find("#logoBorderColorWrap");
    const $borderColorInput = $form.find("#logo_border_color");
    const $borderColorRandomBtn = $form.find(".logo-color-random[data-target='logo_border_color']");
    const $textAccentWrap = $form.find("#logoTextAccentWrap");
    const $textAccentInput = $form.find("#logo_text_accent_color");
    const $textAccentRandomBtn = $form.find(".logo-color-random[data-target='logo_text_accent_color']");
    const $bgAccentWrap = $form.find("#logoBgAccentWrap");
    const $bgAccentInput = $form.find("#logo_accent_color");
    const $bgAccentRandomBtn = $form.find(".logo-color-random[data-target='logo_accent_color']");
    const $bgGradStrengthWrap = $form.find("#logoBgGradientStrengthWrap");
    const $bgGradStrengthInput = $form.find("#logo_bg_gradient_strength");
    const $textGradStrengthWrap = $form.find("#logoTextGradientStrengthWrap");
    const $textGradStrengthInput = $form.find("#logo_text_gradient_strength");
    const clampBorderWidth = (value, fallback) => {
        let parsed = parseInt(value, 10);
        if (Number.isNaN(parsed)) {
            parsed = fallback;
        }
        return Math.max(0, Math.min(24, parsed));
    };
    const setBorderEnabled = (enabled) => {
        if ($borderToggle.length) {
            $borderToggle.prop("checked", !!enabled);
        }
    };
    const syncBorderUi = () => {
        if (!$borderToggle.length || !$borderInput.length) {
            return;
        }
        const enabled = $borderToggle.prop("checked");
        const currentWidth = clampBorderWidth($borderInput.val(), 0);
        if (currentWidth > 0) {
            $form.data("logoLastBorderWidth", currentWidth);
        }
        if ($borderColorWrap.length) {
            $borderColorWrap.toggleClass("d-none", !enabled);
        }
        if (enabled) {
            const restoredWidth = clampBorderWidth($form.data("logoLastBorderWidth"), 4);
            $borderWidthWrap.removeClass("d-none");
            $borderInput.prop("disabled", false);
            $borderColorInput.prop("disabled", false);
            $borderColorRandomBtn.prop("disabled", false);
            $borderInput.val(String(currentWidth > 0 ? currentWidth : Math.max(1, restoredWidth)));
            return;
        }
        $borderWidthWrap.addClass("d-none");
        $borderInput.val("0").prop("disabled", true);
        $borderColorInput.prop("disabled", true);
        $borderColorRandomBtn.prop("disabled", true);
    };

    const syncBgGradStrengthLabel = () => {
        const r = form.querySelector("#logo_bg_gradient_strength");
        const sp = form.querySelector("#logo_bg_gradient_strength_val");
        if (r && sp) {
            sp.textContent = r.value + "%";
            r.setAttribute("aria-valuenow", r.value);
        }
    };
    const syncTextGradStrengthLabel = () => {
        const r = form.querySelector("#logo_text_gradient_strength");
        const sp = form.querySelector("#logo_text_gradient_strength_val");
        if (r && sp) {
            sp.textContent = r.value + "%";
            r.setAttribute("aria-valuenow", r.value);
        }
    };

    const syncBackgroundStyleUi = () => {
        if (!$bgAccentInput.length) {
            return;
        }
        const styleEl = form.querySelector("[name=\"logo_style\"]");
        const grad = styleEl && String(styleEl.value) === "gradient";
        if ($bgAccentWrap.length) {
            $bgAccentWrap.toggleClass("d-none", !grad);
        }
        $bgAccentInput.prop("disabled", !grad);
        if ($bgAccentRandomBtn.length) {
            $bgAccentRandomBtn.prop("disabled", !grad);
        }
        if ($bgGradStrengthWrap.length) {
            $bgGradStrengthWrap.toggleClass("d-none", !grad);
        }
        if ($bgGradStrengthInput.length) {
            $bgGradStrengthInput.prop("disabled", !grad);
        }
        syncBgGradStrengthLabel();
    };

    const syncTextFillUi = () => {
        if (!$textAccentInput.length) {
            return;
        }
        const styleEl = form.querySelector("[name=\"logo_text_style\"]");
        const grad = styleEl && String(styleEl.value) === "gradient";
        if ($textAccentWrap.length) {
            $textAccentWrap.toggleClass("d-none", !grad);
        }
        $textAccentInput.prop("disabled", !grad);
        if ($textAccentRandomBtn.length) {
            $textAccentRandomBtn.prop("disabled", !grad);
        }
        if ($textGradStrengthWrap.length) {
            $textGradStrengthWrap.toggleClass("d-none", !grad);
        }
        if ($textGradStrengthInput.length) {
            $textGradStrengthInput.prop("disabled", !grad);
        }
        syncTextGradStrengthLabel();
    };

    const $sizeInput = $form.find("#logo_font_size");
    const $sizeRange = $form.find("#logo_font_size_range");
    const syncFontSizeUi = () => {
        if (!$sizeInput.length || !$sizeRange.length) {
            return;
        }
        let v = parseInt($sizeInput.val(), 10);
        if (Number.isNaN(v)) {
            v = 96;
        }
        v = Math.max(12, Math.min(400, v));
        $sizeInput.val(String(v));
        $sizeRange.val(String(v));
    };
    $sizeInput.off("input.randLogoGen").on("input.randLogoGen", syncFontSizeUi);
    $sizeRange.off("input.randLogoGen").on("input.randLogoGen", function() {
        $sizeInput.val($sizeRange.val());
    });

    $form.find("#logo_bg_gradient_strength, #logo_text_gradient_strength").off("input.randLogoGradStr").on("input.randLogoGradStr", function() {
        if (this.id === "logo_bg_gradient_strength") {
            syncBgGradStrengthLabel();
        } else {
            syncTextGradStrengthLabel();
        }
    });

    const runLogoPreview = () => {
        if (typeof setFormVal !== "function" || typeof showData !== "function") {
            return;
        }
        clearTimeout(sliderPreviewTimer);
        sliderPreviewTimer = null;
        syncBackgroundStyleUi();
        syncTextFillUi();
        if (activeXhr) {
            activeXhr.abort();
            activeXhr = null;
        }
        const $response = $form.find(".responseDiv");
        setFormVal($form, "responsetype", "html");
        setFormVal($form, "action", $form.data("action") || "logo_generate");
        activeXhr = $.ajax({
            type: "POST",
            url: $form.attr("action") || "gen.php",
            data: $form.serialize(),
            success: function(html) {
                activeXhr = null;
                showData($response, html);
            },
            error: function(jqXHR, textStatus) {
                activeXhr = null;
                if (textStatus === "abort") {
                    return;
                }
                const msg = jqXHR && jqXHR.statusText ? jqXHR.statusText : "request failed";
                showData($response, "<div class='alert alert-danger'>Preview error: " + msg + "</div>");
            }
        });
    };

    const scheduleLogoPreview = () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(runLogoPreview, DEBOUNCE_MS);
    };

    const scheduleLogoPreviewSoon = () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(runLogoPreview, 0);
    };

    const scheduleLogoPersist = () => {
        clearTimeout(persistTimer);
        persistTimer = setTimeout(function() {
            trySaveLogoGeneratorState(form);
        }, PERSIST_DEBOUNCE_MS);
    };

    $form.find("#logoGradientSwitch").off("change.randLogoGrad").on("change.randLogoGrad", function(e) {
        e.stopPropagation();
        setVal("logo_style", this.checked ? "gradient" : "solid");
        syncBackgroundStyleUi();
        syncTextFillUi();
        clearTimeout(debounceTimer);
        clearTimeout(sliderPreviewTimer);
        sliderPreviewTimer = null;
        runLogoPreview();
        scheduleLogoPersist();
    });
    $form.find("#logoTextGradientSwitch").off("change.randLogoGrad").on("change.randLogoGrad", function(e) {
        e.stopPropagation();
        setVal("logo_text_style", this.checked ? "gradient" : "solid");
        syncBackgroundStyleUi();
        syncTextFillUi();
        clearTimeout(debounceTimer);
        clearTimeout(sliderPreviewTimer);
        sliderPreviewTimer = null;
        runLogoPreview();
        scheduleLogoPersist();
    });

    $form.off(".randLogoLive").on("input.randLogoLive change.randLogoLive", "input:not([type='hidden']), select, textarea", function(ev) {
        const tid = ev.target && ev.target.id;
        if (tid === "logo_bg_gradient_strength" || tid === "logo_text_gradient_strength") {
            clearTimeout(sliderPreviewTimer);
            sliderPreviewTimer = setTimeout(function() {
                sliderPreviewTimer = null;
                scheduleLogoPreview();
            }, SLIDER_PREVIEW_DEBOUNCE_MS);
            scheduleLogoPersist();
            return;
        }
        scheduleLogoPreview();
        scheduleLogoPersist();
    });
    $form.off("submit.randLogoLive").on("submit.randLogoLive", function(e) {
        e.preventDefault();
        e.stopPropagation(); /* keep document’s .form delegate from also submitting */
        scheduleLogoPreviewSoon();
        return false;
    });

    const setPreset = (preset) => {
        if (preset === "app-icon") {
            setVal("logo_width", 512);
            setVal("logo_height", 512);
            setVal("logo_shape", "rounded");
            setVal("logo_style", "gradient");
            setVal("logo_font_size", 120);
            setBorderEnabled(false);
            setVal("logo_border", 0);
            setVal("logo_initials", true);
            setVal("logo_uppercase", true);
            if ($hint.length) {
                $hint.text("App icon: square canvas, rounded shape, initials + caps — good for launcher icons.");
            }
            syncGradientSwitchesFromHidden();
            syncFontSizeUi();
            syncBorderUi();
            scheduleLogoPreviewSoon();
            scheduleLogoPersist();
            return;
        }
        if (preset === "banner") {
            setVal("logo_width", 1200);
            setVal("logo_height", 400);
            setVal("logo_shape", "rectangle");
            setVal("logo_style", "gradient");
            setVal("logo_font_size", 110);
            setBorderEnabled(false);
            setVal("logo_border", 0);
            setVal("logo_initials", false);
            setVal("logo_uppercase", false);
            if ($hint.length) {
                $hint.text("Banner: wide rectangle with full text — headers and cover images.");
            }
            syncGradientSwitchesFromHidden();
            syncFontSizeUi();
            syncBorderUi();
            scheduleLogoPreviewSoon();
            scheduleLogoPersist();
            return;
        }
        if (preset === "initials-badge") {
            setVal("logo_width", 384);
            setVal("logo_height", 384);
            setVal("logo_shape", "circle");
            setVal("logo_style", "solid");
            setVal("logo_font_size", 132);
            setBorderEnabled(true);
            setVal("logo_border", 8);
            setVal("logo_initials", true);
            setVal("logo_uppercase", true);
            if ($hint.length) {
                $hint.text("Initials badge: circle, solid fill, visible border — avatars and seals.");
            }
            syncGradientSwitchesFromHidden();
            syncFontSizeUi();
            syncBorderUi();
            scheduleLogoPreviewSoon();
            scheduleLogoPersist();
        }
    };

    const randomizePalette = () => {
        setVal("logo_bg_color", randomHexColour());
        setVal("logo_accent_color", randomHexColour());
        setVal("logo_text_color", "#ffffff");
        setVal("logo_text_accent_color", randomHexColour());
        setVal("logo_border_color", randomHexColour());
        if ($hint.length) {
            $hint.text("Colors shuffled — preview updating.");
        }
        scheduleLogoPreviewSoon();
        scheduleLogoPersist();
    };

    $form.find(".logo-preset-btn").off("click.randLogoPreset").on("click.randLogoPreset", function() {
        setPreset($(this).data("preset") || "");
    });

    $form.find("#logoRandomizeBtn").off("click.randLogoRand").on("click.randLogoRand", randomizePalette);

    $form.find(".logo-color-random").off("click.randLogoColor").on("click.randLogoColor", function() {
        const id = this.getAttribute("data-target");
        const el = id ? document.getElementById(id) : null;
        if (el && el.type === "color") {
            el.value = randomHexColour();
            scheduleLogoPreviewSoon();
            scheduleLogoPersist();
        }
    });

    $form.find("#logoOffsetReset").off("click.randLogoOff").on("click.randLogoOff", function() {
        setVal("logo_text_offset_x", 0);
        setVal("logo_text_offset_y", 0);
        scheduleLogoPreviewSoon();
        scheduleLogoPersist();
    });

    $borderToggle.off("change.randLogoBorder").on("change.randLogoBorder", function(e) {
        e.stopPropagation();
        syncBorderUi();
        clearTimeout(debounceTimer);
        clearTimeout(sliderPreviewTimer);
        sliderPreviewTimer = null;
        runLogoPreview();
        scheduleLogoPersist();
    });

    $borderInput.off("input.randLogoBorder").on("input.randLogoBorder", function(e) {
        e.stopPropagation();
        const width = clampBorderWidth($borderInput.val(), 0);
        setBorderEnabled(width > 0);
        syncBorderUi();
        clearTimeout(debounceTimer);
        clearTimeout(sliderPreviewTimer);
        sliderPreviewTimer = null;
        runLogoPreview();
        scheduleLogoPersist();
    });

    syncFontSizeUi();
    setBorderEnabled(clampBorderWidth($borderInput.val(), 0) > 0);
    syncBorderUi();
    syncBackgroundStyleUi();
    syncTextFillUi();
    scheduleLogoPreviewSoon();
}

/* ===================================================================== */
/*                    FUNCTION: initCrontabLiveAnalyzeUi                  */
/* ===================================================================== */
function initCrontabLiveAnalyzeUi($scope) {
    const $form = $scope.find("#crontabForm");
    if (!$form.length) {
        return;
    }

    const $expression = $form.find("#crontabExpression");
    const $responseDiv = $form.find(".responseDiv");
    if (!$expression.length || !$responseDiv.length) {
        return;
    }

    if ($form.data("crontabPlaceholderHtml") === undefined) {
        $form.data("crontabPlaceholderHtml", $responseDiv.html());
    }

    let debounceTimer = null;
    let analyzeSeq = 0;

    function getPlaceholderHtml() {
        return $form.data("crontabPlaceholderHtml") || "";
    }

    function runFullAnalyze() {
        const expr = ($expression.val() || "").trim();
        if (!expr) {
            showData($responseDiv, getPlaceholderHtml());
            return;
        }

        const myId = ++analyzeSeq;
        setFormVal($form, "responsetype", "html");
        setFormVal($form, "action", "crontab");
        showData($responseDiv, buildLoadingHtml("Analyzing schedule…"));

        $.ajax({
            type: "POST",
            url: $form.attr("action") || "gen.php",
            data: $form.serialize()
        }).done(function(html) {
            if (myId !== analyzeSeq) {
                return;
            }
            showData($responseDiv, html);
        }).fail(function(xhr) {
            if (myId !== analyzeSeq) {
                return;
            }
            const message = "<div class='alert alert-danger'>Error: " + xhr.statusText + "</div>";
            showData($responseDiv, message);
        });
    }

    function scheduleAnalyze() {
        if (debounceTimer) {
            clearTimeout(debounceTimer);
        }

        const expr = ($expression.val() || "").trim();
        if (!expr) {
            showData($responseDiv, getPlaceholderHtml());
            return;
        }

        debounceTimer = setTimeout(runFullAnalyze, 400);
    }

    $expression.off(".crontabLiveAnalyze").on("input.crontabLiveAnalyze", scheduleAnalyze);
    $form.find("[name='cron_timezone'], [name='cron_run_count'], [name='cron_reference_time']")
        .off(".crontabLiveAnalyze")
        .on("change.crontabLiveAnalyze input.crontabLiveAnalyze", scheduleAnalyze);
    $form.find("[name='cron_include_current']")
        .off(".crontabLiveAnalyze")
        .on("change.crontabLiveAnalyze", scheduleAnalyze);

    scheduleAnalyze();
}

/* ===================================================================== */
/*                      FUNCTION: initRelativeTimeUi                     */
/* ===================================================================== */
function initRelativeTimeUi($root) {
    const $scope = ($root && $root.length) ? $root : $(document);
    const $form = $scope.find("#relativeTimeForm").first();
    if (!$form.length) {
        return;
    }

    function syncRelativeTimeUi() {
        const mode = $form.find("#relativeMode").val() || "to_relative";
        $form.find(".relative-mode-panel").each(function() {
            const $panel = $(this);
            const active = $panel.attr("data-relative-mode") === mode;
            $panel.toggleClass("d-none", !active);
            $panel.find("input, select, textarea").prop("disabled", !active);
        });

        $form.find(".relative-reference-input").prop("disabled", true);
        if (mode === "to_relative") {
            $form.find("#relativeReferenceTo").prop("disabled", false);
        } else if (mode === "from_relative") {
            const style = $form.find('input[name="relative_input_style"]:checked').val() || "expression";
            $form.find(".relative-from-style").each(function() {
                const $panel = $(this);
                const active = $panel.attr("data-from-style") === style;
                $panel.toggleClass("d-none", !active);
                $panel.find("input, select, textarea").prop("disabled", !active);
            });
            if (style === "expression") {
                $form.find("#relativeReferenceFrom").prop("disabled", false);
            } else {
                $form.find("#relativeReferenceOffset").prop("disabled", false);
            }
        }
    }

    if (!$form.data("relative-ui-bound")) {
        $form.data("relative-ui-bound", true);
        $form.on("change", "#relativeMode, input[name='relative_input_style']", syncRelativeTimeUi);
    }
    syncRelativeTimeUi();
}

/* ===================================================================== */
/*                      Colour helpers (shared)                          */
/* ===================================================================== */
// Used by the Colour Generator (initColourGenUi) and the logo generator.

/** Uniform integer in [min, max] from crypto.getRandomValues (rejection sampling). */
function secureRandomInt(min, max) {
    const range = max - min + 1;
    if (!(window.crypto && window.crypto.getRandomValues) || range <= 0) {
        return min + Math.floor(Math.random() * range);
    }
    const limit = Math.floor(0x100000000 / range) * range;
    const buf = new Uint32Array(1);
    do {
        window.crypto.getRandomValues(buf);
    } while (buf[0] >= limit);
    return min + (buf[0] % range);
}

function randomHexColour() {
    return "#" + secureRandomInt(0, 0xffffff).toString(16).padStart(6, "0");
}

function hexToRgb(hex) {
    const n = parseInt(String(hex).replace(/^#/, ""), 16);
    return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 };
}

/** HSL with h in [0, 360), s and l in [0, 100]. */
function rgbToHsl(rgb) {
    const r = rgb.r / 255, g = rgb.g / 255, b = rgb.b / 255;
    const max = Math.max(r, g, b), min = Math.min(r, g, b);
    const l = (max + min) / 2;
    let h = 0, s = 0;
    if (max !== min) {
        const d = max - min;
        s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
        h = max === r ? (g - b) / d + (g < b ? 6 : 0) : (max === g ? (b - r) / d + 2 : (r - g) / d + 4);
        h *= 60;
    }
    return { h: Math.round(h) % 360, s: Math.round(s * 100), l: Math.round(l * 100) };
}

function hslToHex(h, s, l) {
    h = ((h % 360) + 360) % 360;
    s = Math.max(0, Math.min(100, s)) / 100;
    l = Math.max(0, Math.min(100, l)) / 100;
    const k = (n) => (n + h / 30) % 12;
    const a = s * Math.min(l, 1 - l);
    const f = (n) => Math.round(255 * (l - a * Math.max(-1, Math.min(k(n) - 3, 9 - k(n), 1))));
    return "#" + [f(0), f(8), f(4)].map((v) => v.toString(16).padStart(2, "0")).join("");
}

/** "#000000" or "#ffffff", whichever has the higher WCAG contrast on hex. */
function contrastTextColour(hex) {
    const rgb = hexToRgb(hex);
    const lin = (c) => {
        c /= 255;
        return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
    };
    const lum = 0.2126 * lin(rgb.r) + 0.7152 * lin(rgb.g) + 0.0722 * lin(rgb.b);
    // Contrast with black (lum + 0.05) / 0.05 vs white 1.05 / (lum + 0.05)
    return (lum + 0.05) * (lum + 0.05) > 0.0525 ? "#000000" : "#ffffff";
}

/* ===================================================================== */
/*                      FUNCTION: initColourGenUi                        */
/* ===================================================================== */
// Colour Generator (modules/colour_gen.php): one colour or a 5-colour scheme,
// with per-swatch locks kept across re-rolls.
const COLOUR_PALETTE_SIZE = 5;

/** Colour for palette slot i of a scheme around base hue h. */
function colourSchemeHex(scheme, h, i) {
    const r = secureRandomInt;
    switch (scheme) {
        case "analogous":
            return hslToHex(h + (i - 2) * 20 + r(-5, 5), r(45, 80), r(38, 68));
        case "complementary":
            return hslToHex(h + (i % 2 ? 180 : 0) + r(-8, 8), r(45, 85), [30, 45, 55, 65, 78][i]);
        case "triadic":
            return hslToHex(h + (i % 3) * 120 + r(-6, 6), r(45, 85), r(38, 65));
        case "monochrome":
            return hslToHex(h, r(35, 70), [18, 34, 50, 66, 82][i]);
        default:
            return randomHexColour();
    }
}

function initColourGenUi($root) {
    const $scope = ($root && $root.length) ? $root : $(document);
    const $form = $scope.find("#colour_gen_form").first();
    if (!$form.length || $form.data("colour-ui-bound")) {
        return;
    }
    $form.data("colour-ui-bound", true);
    const $swatches = $form.find("#colour_swatches");
    let swatches = []; // [{hex, locked}]

    function mode() {
        return $form.find("input[name='colour_mode']:checked").val() || "palette";
    }

    function generate() {
        const isPalette = mode() === "palette";
        const size = isPalette ? COLOUR_PALETTE_SIZE : 1;
        const scheme = isPalette ? ($form.find("#colour_scheme").val() || "random") : "random";
        swatches = swatches.slice(0, size);
        // Base hue: the first locked colour, so new colours fit around it.
        const locked = swatches.find((s) => s.locked);
        const baseHue = locked ? rgbToHsl(hexToRgb(locked.hex)).h : secureRandomInt(0, 359);
        for (let i = 0; i < size; i++) {
            if (!swatches[i] || !swatches[i].locked) {
                swatches[i] = { hex: colourSchemeHex(scheme, baseHue, i), locked: false };
            }
        }
        render();
    }

    function render() {
        const stamp = Date.now().toString(36);
        $swatches.toggleClass("colour-swatches-single", swatches.length === 1);
        $swatches.html(swatches.map(function(s, i) {
            const hex = s.hex.toUpperCase();
            const rgb = hexToRgb(s.hex);
            const hsl = rgbToHsl(rgb);
            const text = contrastTextColour(s.hex);
            const values = [
                ["HEX", hex],
                ["RGB", "rgb(" + rgb.r + ", " + rgb.g + ", " + rgb.b + ")"],
                ["HSL", "hsl(" + hsl.h + ", " + hsl.s + "%, " + hsl.l + "%)"]
            ];
            return "<div class='colour-swatch" + (s.locked ? " colour-swatch-locked" : "") + "'>"
                + "<div class='colour-swatch-colour' style='background:" + s.hex + ";color:" + text + "'>"
                + "<span class='colour-swatch-hex'>" + hex + "</span>"
                + "<button type='button' class='btn btn-sm colour-lock' data-index='" + i + "' aria-pressed='" + s.locked + "'"
                + " title='" + (s.locked ? "Unlock" : "Lock (keep on re-roll)") + "' style='color:" + text + "'>"
                + "<i class='icon-" + (s.locked ? "lock" : "lock-open") + "' aria-hidden='true'></i></button>"
                + "</div>"
                + "<div class='colour-swatch-values'>"
                + values.map(function(v, j) {
                    const id = "colour_" + stamp + "_" + i + "_" + j;
                    return "<div class='colour-value'><span class='colour-value-label'>" + v[0] + "</span>"
                        + "<code id='" + id + "'>" + v[1] + "</code>"
                        + "<button type='button' class='btn btn-sm " + btnClass("light") + "' title='Copy " + v[0] + "'"
                        + " onclick=\"copyToClipboard('" + id + "', this)\"><i class='icon-copy' aria-hidden='true'></i></button></div>";
                }).join("")
                + "</div></div>";
        }).join(""));
        renderCss();
    }

    /** CSS custom property name prefix, e.g. "color" -> --color-1. */
    function cssPrefix() {
        const p = String($form.find("#colour_css_prefix").val() || "")
            .trim().toLowerCase().replace(/^-+/, "").replace(/[^a-z0-9_-]+/g, "-").replace(/-+$/, "");
        return p || "color";
    }

    function renderCss() {
        const prefix = cssPrefix();
        const single = swatches.length === 1;
        const lines = [];
        swatches.forEach(function(s, i) {
            const name = "--" + prefix + (single ? "" : "-" + (i + 1));
            const rgb = hexToRgb(s.hex);
            lines.push("  " + name + ": " + s.hex.toLowerCase() + ";");
            lines.push("  " + name + "-rgb: " + rgb.r + ", " + rgb.g + ", " + rgb.b + ";");
        });
        const css = ":root {\n" + lines.join("\n") + "\n}\n";
        const $box = $form.find("#colour_css");
        $box.html(clientCopyableBlockHtml({
            label: "CSS variables",
            content: css,
            filename: (single ? prefix : prefix + "-palette") + ".css"
        }));
        highlightCopyableBody($box.find(".copyable-body")[0], css, "css");
    }

    $form.on("click", "#colour_generate", generate);
    $form.on("input", "#colour_css_prefix", renderCss);
    $form.on("change", "input[name='colour_mode']", function() {
        $form.find(".colour-scheme-field").toggleClass("d-none", mode() !== "palette");
        generate();
    });
    $form.on("change", "#colour_scheme", generate);
    $form.on("click", ".colour-lock", function() {
        const s = swatches[parseInt(this.dataset.index, 10)];
        if (s) {
            s.locked = !s.locked;
            render();
        }
    });
    generate();
}

/* ===================================================================== */
/*                      FUNCTION: initPasswordStrengthUi                 */
/* ===================================================================== */
// Password Strength Checker (modules/password_strength.php). Runs zxcvbn in the
// browser; the password is never sent anywhere or stored.
const ZXCVBN_VERSION = "4.4.2";
const ZXCVBN_SRC = "https://cdnjs.cloudflare.com/ajax/libs/zxcvbn/" + ZXCVBN_VERSION + "/zxcvbn.js";
const PWSTRENGTH_LABELS = ["Very weak", "Weak", "Fair", "Strong", "Very strong"];
const PWSTRENGTH_TIMES = [
    ["online_throttling_100_per_hour", "Online attack, rate-limited (100 guesses/hour)"],
    ["online_no_throttling_10_per_second", "Online attack, no rate limit (10 guesses/second)"],
    ["offline_slow_hashing_1e4_per_second", "Offline, slow hash like bcrypt (10k guesses/second)"],
    ["offline_fast_hashing_1e10_per_second", "Offline, fast hash like MD5 (10 billion guesses/second)"]
];

/** Plain-language description of one zxcvbn match. */
function pwstrengthDescribeMatch(m) {
    switch (m.pattern) {
        case "dictionary": {
            const dict = { passwords: "common password", english_wikipedia: "common word", female_names: "name", male_names: "name", surnames: "surname", us_tv_and_film: "word from TV and film", user_inputs: "your input" }[m.dictionary_name] || "dictionary word";
            return dict + (m.reversed ? ", reversed" : "") + (m.l33t ? ", with l33t substitutions" : "") + " (rank " + m.rank + ")";
        }
        case "spatial":
            return "keyboard pattern (" + m.graph + ", " + m.turns + " turn" + (m.turns === 1 ? "" : "s") + ")";
        case "repeat":
            return "repeat of “" + m.base_token + "”";
        case "sequence":
            return (m.sequence_name || "") + " sequence" + (m.ascending ? "" : " (descending)");
        case "regex":
            return m.regex_name === "recent_year" ? "recent year" : (m.regex_name || "pattern");
        case "date":
            return "date";
        case "bruteforce":
            return "random characters";
        default:
            return m.pattern;
    }
}

function initPasswordStrengthUi($root) {
    const $scope = ($root && $root.length) ? $root : $(document);
    const $form = $scope.find("#password_strength_form").first();
    if (!$form.length || $form.data("pwstrength-ui-bound")) {
        return;
    }
    $form.data("pwstrength-ui-bound", true);
    const input = $form.find("#pwstrength_input")[0];
    const toggle = $form.find("#pwstrength_toggle")[0];
    const $card = $form.closest(".card-body");
    const status = $card.find("#pwstrength_status")[0];
    const result = $card.find("#pwstrength_result")[0];
    let timer = null;

    const cell = function(tag, text, className) {
        const el = document.createElement(tag);
        el.textContent = text;
        if (className) {
            el.className = className;
        }
        return el;
    };

    function render() {
        const pw = input.value;
        if (!pw) {
            result.classList.add("d-none");
            status.textContent = "";
            return;
        }
        if (typeof window.zxcvbn !== "function") {
            return;
        }
        // zxcvbn gets slow on very long input; the first 100 characters decide the score anyway.
        const r = window.zxcvbn(pw.slice(0, 100));
        result.classList.remove("d-none");
        status.textContent = pw.length > 100 ? "Only the first 100 characters are checked." : "";

        const meter = $card.find(".pwstrength-meter")[0];
        meter.dataset.score = r.score;
        $card.find("#pwstrength_label").text(r.score + "/4 – " + PWSTRENGTH_LABELS[r.score]).attr("data-score", r.score);
        $card.find("#pwstrength_guesses").text("About 10^" + r.guesses_log10.toFixed(1) + " guesses needed (" + Math.round(r.guesses_log10 * Math.log2(10)) + " bits).");

        const feedback = $card.find("#pwstrength_feedback").empty()[0];
        if (r.feedback.warning) {
            feedback.appendChild(cell("div", r.feedback.warning, "alert alert-warning py-2 mb-2"));
        }
        if (r.feedback.suggestions && r.feedback.suggestions.length) {
            const ul = document.createElement("ul");
            ul.className = "mb-0";
            r.feedback.suggestions.forEach(function(s) { ul.appendChild(cell("li", s)); });
            feedback.appendChild(ul);
        } else if (!r.feedback.warning) {
            feedback.appendChild(cell("div", "No obvious weaknesses found.", "text-success"));
        }

        const times = $card.find("#pwstrength_times").empty()[0];
        PWSTRENGTH_TIMES.forEach(function(t) {
            const tr = document.createElement("tr");
            tr.appendChild(cell("td", t[1]));
            tr.appendChild(cell("td", r.crack_times_display[t[0]], "text-end fw-semibold text-nowrap"));
            times.appendChild(tr);
        });

        const patterns = $card.find("#pwstrength_patterns").empty()[0];
        r.sequence.forEach(function(m) {
            const tr = document.createElement("tr");
            tr.appendChild(cell("td", m.token, "font-monospace"));
            tr.appendChild(cell("td", pwstrengthDescribeMatch(m)));
            tr.appendChild(cell("td", "10^" + Math.log10(Math.max(1, m.guesses)).toFixed(1), "text-nowrap"));
            patterns.appendChild(tr);
        });
    }

    input.addEventListener("input", function() {
        clearTimeout(timer);
        timer = setTimeout(render, 120);
    });
    toggle.addEventListener("click", function() {
        const show = input.type === "password";
        input.type = show ? "text" : "password";
        toggle.setAttribute("aria-pressed", String(show));
        toggle.title = show ? "Hide password" : "Show password";
        toggle.innerHTML = "<i class='icon-" + (show ? "eye-off" : "eye") + "' aria-hidden='true'></i>";
        input.focus();
    });

    status.textContent = "Loading zxcvbn…";
    loadScriptOnce(ZXCVBN_SRC).then(function() {
        status.textContent = "";
        render();
    }, function() {
        status.textContent = "Could not load zxcvbn from the CDN, so the password can't be checked. Check your connection and reload.";
        status.classList.add("text-danger");
    });
}

/* ===================================================================== */
/*                      FUNCTION: initChmodUi                            */
/* ===================================================================== */
// Chmod Calculator (modules/chmod.php): checkboxes, octal and symbolic views
// of one mode (0–07777), kept in sync in the browser.
const CHMOD_CLASSES = [
    { who: "u", shift: 6, special: 0o4000, set: "s" },
    { who: "g", shift: 3, special: 0o2000, set: "s" },
    { who: "o", shift: 0, special: 0o1000, set: "t" }
];
const CHMOD_PERMS = [{ perm: "r", bit: 4 }, { perm: "w", bit: 2 }, { perm: "x", bit: 1 }];
const CHMOD_SPECIAL_BITS = { suid: 0o4000, sgid: 0o2000, sticky: 0o1000 };

function chmodToSymbolic(mode) {
    return CHMOD_CLASSES.map(function(c) {
        const bits = (mode >> c.shift) & 7;
        const special = (mode & c.special) !== 0;
        const exec = (bits & 1) !== 0;
        const x = special ? (exec ? c.set : c.set.toUpperCase()) : (exec ? "x" : "-");
        return ((bits & 4) ? "r" : "-") + ((bits & 2) ? "w" : "-") + x;
    }).join("");
}

/** Mode from "rwxr-xr-x" (or ls-style "-rwxr-xr-x"), or null if invalid. */
function chmodParseSymbolic(text) {
    let s = String(text).trim();
    if (s.length === 10 && "-dlbcps".indexOf(s[0]) !== -1) {
        s = s.slice(1);
    }
    if (!/^[r-][w-][xsS-][r-][w-][xsS-][r-][w-][xtT-]$/.test(s)) {
        return null;
    }
    let mode = 0;
    CHMOD_CLASSES.forEach(function(c, i) {
        const part = s.substr(i * 3, 3);
        let bits = (part[0] === "r" ? 4 : 0) | (part[1] === "w" ? 2 : 0);
        const x = part[2];
        if (x === "x" || x === c.set) {
            bits |= 1;
        }
        if (x === c.set || x === c.set.toUpperCase()) {
            mode |= c.special;
        }
        mode |= bits << c.shift;
    });
    return mode;
}

function chmodToOctal(mode) {
    return mode > 0o777 ? mode.toString(8).padStart(4, "0") : mode.toString(8).padStart(3, "0");
}

function initChmodUi($root) {
    const $scope = ($root && $root.length) ? $root : $(document);
    const $form = $scope.find("#chmod_form").first();
    if (!$form.length || $form.data("chmod-ui-bound")) {
        return;
    }
    $form.data("chmod-ui-bound", true);
    const $octal = $form.find("#chmod_octal");
    const $symbolic = $form.find("#chmod_symbolic");
    const $command = $form.find(".chmod-command .copyable-body");

    function modeFromCheckboxes() {
        let mode = 0;
        $form.find(".chmod-bit").each(function() {
            if (this.checked) {
                const c = CHMOD_CLASSES.find((k) => k.who === this.dataset.who);
                const p = CHMOD_PERMS.find((k) => k.perm === this.dataset.perm);
                mode |= p.bit << c.shift;
            }
        });
        $form.find(".chmod-special").each(function() {
            if (this.checked) {
                mode |= CHMOD_SPECIAL_BITS[this.dataset.special];
            }
        });
        return mode;
    }

    // Show mode everywhere except the field the user is typing in.
    function render(mode, source) {
        $form.find(".chmod-bit").each(function() {
            const c = CHMOD_CLASSES.find((k) => k.who === this.dataset.who);
            const p = CHMOD_PERMS.find((k) => k.perm === this.dataset.perm);
            this.checked = ((mode >> c.shift) & p.bit) !== 0;
        });
        $form.find(".chmod-special").each(function() {
            this.checked = (mode & CHMOD_SPECIAL_BITS[this.dataset.special]) !== 0;
        });
        if (source !== "octal") {
            $octal.val(chmodToOctal(mode)).removeClass("is-invalid");
        }
        if (source !== "symbolic") {
            $symbolic.val(chmodToSymbolic(mode)).removeClass("is-invalid");
        }
        $command.text("chmod " + chmodToOctal(mode) + " file");
    }

    $form.on("change", ".chmod-bit, .chmod-special", function() {
        render(modeFromCheckboxes(), "checkbox");
    });
    $octal.on("input", function() {
        const v = String(this.value).trim();
        const ok = /^[0-7]{3,4}$/.test(v);
        $octal.toggleClass("is-invalid", !ok && v !== "");
        if (ok) {
            render(parseInt(v, 8), "octal");
        }
    });
    $symbolic.on("input", function() {
        const mode = chmodParseSymbolic(this.value);
        $symbolic.toggleClass("is-invalid", mode === null && String(this.value).trim() !== "");
        if (mode !== null) {
            render(mode, "symbolic");
        }
    });

    const initial = /^[0-7]{3,4}$/.test($octal.val()) ? parseInt($octal.val(), 8) : 0o644;
    render(initial, null);
}

/* ===================================================================== */
/*                      FUNCTION: initSubnetMaskUi                       */
/* ===================================================================== */
function initSubnetMaskUi($root) {
    const $scope = ($root && $root.length) ? $root : $(document);
    const $form = $scope.find("#subnetmask").first();
    if (!$form.length || $form.data("subnet-ui-bound")) {
        return;
    }
    $form.data("subnet-ui-bound", true);

    const $ip = $form.find("#ipInput");
    const $prefix = $form.find("#subnetCidrPrefix");
    const $subnet = $form.find("#subnetInput");
    let syncing = false;

    function ipv4PrefixToMask(prefix) {
        if (!Number.isInteger(prefix) || prefix < 0 || prefix > 32) {
            return null;
        }
        const mask = prefix === 0 ? 0 : (0xFFFFFFFF << (32 - prefix)) >>> 0;
        return [(mask >>> 24) & 255, (mask >>> 16) & 255, (mask >>> 8) & 255, mask & 255].join(".");
    }

    function ipv4MaskToPrefix(mask) {
        const parts = String(mask || "").trim().split(".");
        if (parts.length !== 4) {
            return null;
        }
        let bits = 0;
        let seenZero = false;
        for (let i = 0; i < 4; i++) {
            const p = Number(parts[i]);
            if (!Number.isInteger(p) || p < 0 || p > 255) {
                return null;
            }
            for (let b = 7; b >= 0; b--) {
                const bit = (p >> b) & 1;
                if (bit === 1) {
                    if (seenZero) {
                        return null;
                    }
                    bits++;
                } else {
                    seenZero = true;
                }
            }
        }
        return bits;
    }

    function parsePrefixField(raw) {
        const m = String(raw || "").trim().match(/^\/?(\d{1,2})$/);
        if (!m) {
            return null;
        }
        const p = parseInt(m[1], 10);
        return (p >= 0 && p <= 32) ? p : null;
    }

    function parseIpv4OptionalCidr(raw) {
        const value = String(raw || "").trim();
        const cidr = value.match(/^(\d{1,3}(?:\.\d{1,3}){3})\s*\/\s*(\d{1,2})$/);
        if (cidr) {
            const prefix = parseInt(cidr[2], 10);
            if (prefix < 0 || prefix > 32) {
                return null;
            }
            return { ip: cidr[1], prefix: prefix };
        }
        if (/^\d{1,3}(?:\.\d{1,3}){3}$/.test(value)) {
            return { ip: value, prefix: null };
        }
        return null;
    }

    function setPrefix(prefix) {
        const next = (prefix === null || prefix === undefined) ? "" : String(prefix);
        if ($prefix.val() !== next) {
            $prefix.val(next);
        }
    }

    function setSubnetMask(mask) {
        if (mask && $subnet.val() !== mask) {
            $subnet.val(mask);
        }
    }

    function applyPrefixToSubnet(prefix) {
        const mask = ipv4PrefixToMask(prefix);
        if (mask) {
            setSubnetMask(mask);
        }
    }

    function syncFromIpField() {
        if (syncing) {
            return;
        }
        const parsed = parseIpv4OptionalCidr($ip.val());
        if (!parsed || parsed.prefix === null) {
            return;
        }
        syncing = true;
        if ($ip.val() !== parsed.ip) {
            $ip.val(parsed.ip);
        }
        setPrefix(parsed.prefix);
        applyPrefixToSubnet(parsed.prefix);
        syncing = false;
    }

    function syncFromPrefixField() {
        if (syncing) {
            return;
        }
        const prefix = parsePrefixField($prefix.val());
        if (prefix === null) {
            return;
        }
        syncing = true;
        setPrefix(prefix);
        applyPrefixToSubnet(prefix);
        syncing = false;
    }

    function syncFromSubnetField() {
        if (syncing) {
            return;
        }
        const raw = String($subnet.val() || "").trim();
        if (!raw) {
            return;
        }
        let prefix = parsePrefixField(raw);
        if (prefix === null) {
            prefix = ipv4MaskToPrefix(raw);
        }
        if (prefix === null) {
            return;
        }
        syncing = true;
        setPrefix(prefix);
        syncing = false;
    }

    // Split IP/CIDR on paste or when leaving the field (avoid treating "/2" as done while typing "/20")
    $ip.on("paste.subnetUi", function() {
        setTimeout(syncFromIpField, 0);
    });
    $ip.on("change.subnetUi blur.subnetUi", syncFromIpField);
    $prefix.on("input.subnetUi change.subnetUi", syncFromPrefixField);
    $subnet.on("input.subnetUi change.subnetUi", syncFromSubnetField);

    // Initial sync if fields are prefilled
    syncFromIpField();
    syncFromSubnetField();
}

/* ===================================================================== */
/*                      FUNCTION: initModuleSubnav                       */
/* ===================================================================== */
function initModuleSubnav($module, requestedSubtab) {
    const $subnav = $module.find(".module-subnav");
    if (!$subnav.length) {
        return;
    }

    // Already initialized? Just activate the requested subtab.
    if ($subnav.data("subnav-initialized")) {
        if (requestedSubtab) {
            activateSubtab($module, requestedSubtab);
        }
        return;
    }
    $subnav.data("subnav-initialized", true);

    // Determine which subtab to show
    const moduleId = $module.attr("id");
    const storageKey = "rand.subnav." + moduleId;
    let activeTab = requestedSubtab || "";

    if (!activeTab) {
        try { activeTab = window.localStorage.getItem(storageKey) || ""; } catch(e) {}
    }
    if (!activeTab) {
        // Default to first pill
        const $first = $subnav.find(".subnav-pill").first();
        activeTab = $first.data("subtab") || "";
    }

    activateSubtab($module, activeTab);

    // Delegated click handler for pills
    $subnav.on("click", ".subnav-pill", function(e) {
        e.preventDefault();
        const subtab = $(this).data("subtab");
        activateSubtab($module, subtab);
        // Update URL hash
        const newHash = "#" + moduleId + "/" + subtab;
        history.replaceState(null, "", newHash);
        // Persist
        try { window.localStorage.setItem(storageKey, subtab); } catch(e) {}
    });
}

function activateSubtab($module, subtab) {
    const $subnav = $module.find(".module-subnav");
    const $panels = $module.find(".subnav-panel");
    const $pills  = $subnav.find(".subnav-pill");

    // If subtab is empty or not found, fall back to first
    let $targetPill = $pills.filter('[data-subtab="' + subtab + '"]');
    if (!$targetPill.length) {
        $targetPill = $pills.first();
        subtab = $targetPill.data("subtab") || "";
    }

    // Update pills
    $pills.removeClass("active");
    $targetPill.addClass("active");

    // Update panels
    $panels.removeClass("active");
    $module.find('.subnav-panel[data-panel="' + subtab + '"]').addClass("active");
}

/* ===================================================================== */
/*                           FUNCTION: navigate                          */
/* ===================================================================== */
function navigate(to) {
    console.log("[navigate] Navigating to: " + to);

    const raw = (to || "").replace(/^#/, "");
    const moduleName = raw.split("/")[0];
    const subtab = raw.split("/")[1] || "";
    if (!moduleName) {
        return;
    }
    const normalizedTo = "#" + moduleName;

    persistActiveModule(normalizedTo);
    recordRecentTool(moduleName);
    if (moduleName === "dashboard") {
        renderRecentTools();
    }
    if (window.location.hash !== normalizedTo && !subtab) {
        history.replaceState(null, "", normalizedTo);
    } else if (subtab) {
        history.replaceState(null, "", "#" + moduleName + "/" + subtab);
    }

    setSidebarActive(moduleName);

    const showTarget = function() {
        $(".content").hide();
        $(normalizedTo).fadeIn();
        initModuleSubnav($(normalizedTo), subtab);
        addRandomDataButtons($(normalizedTo));
        initLogoGeneratorUi($(normalizedTo));
        initCsrFormUi($(normalizedTo));
        initKeypairSignFormUi($(normalizedTo));
        initCrontabLiveAnalyzeUi($(normalizedTo));
        initRelativeTimeUi($(normalizedTo));
        initSubnetMaskUi($(normalizedTo));
        initChmodUi($(normalizedTo));
        initColourGenUi($(normalizedTo));
        initPasswordStrengthUi($(normalizedTo));
        initSyntaxHighlightUi($(normalizedTo));
        initResultHistoryUi($(normalizedTo));
        refreshClientCryptoGeneratorUi($(normalizedTo));
        addSoundButton($(normalizedTo), moduleName);
        addModuleHelpButton($(normalizedTo), moduleName);
    };

    if ($(normalizedTo).length) {
        showTarget();
        return;
    }

    loadModule(moduleName)
        .done(function() {
            showTarget();
        })
        .fail(function(xhr) {
            const message = xhr && xhr.responseText
                ? xhr.responseText
                : "<div class='alert alert-danger'>Failed to load module: " + moduleName + ".</div>";
            $("#error").html("<br>" + message).show();
        });
}

/* ===================================================================== */
/*                     Tool help (shared #moduleHelpModal)                */
/* ===================================================================== */
const moduleHelpCache = {};

function moduleHelpTitles() {
    const raw = $("#moduleHelpModal").attr("data-help-titles") || "{}";
    try {
        return JSON.parse(raw);
    } catch (e) {
        return {};
    }
}

/** Add a ? button to the tool's header when includes/data/module_help.php has text for it. */
function addModuleHelpButton($scope, moduleName) {
    if (!$scope || !$scope.length || !moduleHelpTitles()[moduleName] || $scope.find(".module-help-btn").length) {
        return;
    }
    const $header = $scope.find(".card-header, .calc-header, h1").first();
    if (!$header.length) {
        return;
    }
    const $btn = $("<button>", {
        type: "button",
        class: "btn btn-sm btn-outline-secondary module-help-btn",
        title: "Help",
        "aria-label": "Help for this tool",
        "data-module": moduleName,
        "data-bs-toggle": "modal",
        "data-bs-target": "#moduleHelpModal",
        html: "<i class='icon-circle-question-mark' style='font-size: 1.5rem;' aria-hidden='true'></i>"
    });
    $header.addClass("has-module-help").append($btn);
}

/* ===================================================================== */
/*                  Sounds (js/rand_sound.js) and mute controls           */
/* ===================================================================== */
const SOUND_MODULES = ["spin_the_wheel", "magic_8ball", "dice_roller", "coin_flip", "card_draw", "list_shuffler"];
const SOUND_ACTIONS = ["eightball", "dice_roll", "coin_flip", "card_draw", "list_shuffle"];
const DICE_SOUND_MAX = 16;

function prefersReducedMotion() {
    return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
}

function playSound(name, opts) {
    if (window.randSound) {
        window.randSound.play(name, opts);
    }
}

/** Add a speaker (mute) button to the header of tools that make sounds. */
function addSoundButton($scope, moduleName) {
    if (!window.randSound || !SOUND_MODULES.includes(moduleName) || $scope.find(".module-sound-btn").length) {
        return;
    }
    $scope.find(".card-header").first().addClass("has-module-help").append($("<button>", {
        type: "button",
        class: "btn btn-sm btn-outline-secondary module-sound-btn",
        "aria-label": "Sounds",
        html: "<i style='font-size: 1.5rem;' aria-hidden='true'></i>"
    }));
    syncSoundControls();
}

function syncSoundControls() {
    const on = !!window.randSound && window.randSound.isEnabled();
    $("#randPrefSound").prop("checked", on);
    $(".module-sound-btn")
        .attr({ "aria-pressed": String(on), title: on ? "Mute sounds" : "Turn sounds on" })
        .find("i").attr("class", on ? "icon-volume-2" : "icon-volume-x");
}

/** Sounds for a finished 8-ball, card or shuffle request; silent for validation errors. */
function playResultSound(action, $response) {
    const still = prefersReducedMotion();
    if (action === "eightball") {
        const $ball = $response.find(".eightball");
        if ($ball.length) {
            if (!still) {
                playSound("ball-shake");
            }
            const tone = ["positive", "negative"].find(function(t) { return $ball.hasClass("eightball-" + t); });
            // The answer fades in 0.6 s after the shake starts (style.css).
            playSound("ball-reveal", { delay: still ? 0 : 0.6, tone: tone || "neutral" });
        }
    } else if (action === "card_draw") {
        // Matches the staggered card-deal animation: 0.06 s apart, at most 20 steps.
        const cards = Math.min($response.find(".playing-card").length, still ? 1 : 21);
        for (let i = 0; i < cards; i++) {
            playSound("card", { delay: still ? 0 : 0.2 + i * 0.06 });
        }
    } else if (action === "list_shuffle" && !$response.find(".alert-danger, .text-danger-emphasis").length) {
        playSound("shuffle");
    }
}

$(document).on("click", ".module-sound-btn", function() {
    window.randSound.setEnabled(!window.randSound.isEnabled());
});
$(document).on("change", "#randPrefSound", function() {
    if (window.randSound) {
        window.randSound.setEnabled(this.checked);
    }
});
document.addEventListener("randsoundchange", syncSoundControls);

function loadModuleHelp(moduleName) {
    const $modal = $("#moduleHelpModal");
    const $body = $modal.find(".module-help-body");
    $modal.find(".module-help-title").text((moduleHelpTitles()[moduleName] || "Tool") + " help");
    if (moduleHelpCache[moduleName]) {
        $body.html(moduleHelpCache[moduleName]);
        return;
    }
    $body.html(buildLoadingHtml("Loading help..."));
    $.get("module_help.php", { module: moduleName })
        .done(function(html) {
            moduleHelpCache[moduleName] = html;
            $body.html(html);
        })
        .fail(function(xhr) {
            $body.html(xhr && xhr.responseText ? xhr.responseText : "<div class='alert alert-danger'>Could not load help.</div>");
        });
}

// The button opens the modal itself (data-bs-toggle); this fills in the title and text.
$(document).on("click", ".module-help-btn", function() {
    loadModuleHelp($(this).attr("data-module"));
});

/* ===================================================================== */
/*          Token Calculator: model filter + details state               */
/* ===================================================================== */
// Hidden model ids are stored, so models added later show by default.
const TOKEN_CALC_HIDDEN_STORAGE_KEY = "rand.tokenCalcHidden";
const TOKEN_CALC_DETAILS_STORAGE_KEY = "rand.tokenCalcDetailsOpen";

function applyTokenCalcFilter($result) {
    const hidden = readStoredList(TOKEN_CALC_HIDDEN_STORAGE_KEY);
    const $rows = $result.find(".token-calc-row");
    let cheapest = null;
    $rows.each(function() {
        const show = hidden.indexOf(this.dataset.model) === -1;
        $(this).toggleClass("d-none", !show).find(".token-calc-cheapest").addClass("d-none");
        if (show && (cheapest === null || parseFloat(this.dataset.total) < parseFloat(cheapest.dataset.total))) {
            cheapest = this;
        }
    });
    if (cheapest !== null && $rows.not(".d-none").length > 1) {
        $(cheapest).find(".token-calc-cheapest").removeClass("d-none");
    }
    $result.find(".table-group-header").each(function() {
        const provider = this.dataset.provider;
        const any = $rows.filter(function() { return this.dataset.provider === provider && !$(this).hasClass("d-none"); }).length > 0;
        $(this).toggleClass("d-none", !any);
    });
    $result.find(".token-calc-empty").toggleClass("d-none", cheapest !== null);
    $result.find(".token-calc-model-check input").each(function() {
        this.checked = hidden.indexOf(this.value) === -1;
    });
    // Highlight the provider button that matches the selection exactly.
    $result.find("[data-tc-provider]").each(function() {
        const provider = this.dataset.tcProvider;
        const match = $rows.toArray().every(function(row) {
            const visible = hidden.indexOf(row.dataset.model) === -1;
            return visible === (provider === "" || row.dataset.provider === provider);
        });
        $(this).toggleClass("active", match);
    });
}

function setTokenCalcHidden($result, hidden) {
    writeStoredList(TOKEN_CALC_HIDDEN_STORAGE_KEY, hidden);
    applyTokenCalcFilter($result);
}

function initTokenCalcResult($result) {
    // Open unless the user closed it.
    let open = true;
    try { open = window.localStorage.getItem(TOKEN_CALC_DETAILS_STORAGE_KEY) !== "0"; } catch (e) {}
    // "toggle" does not bubble, so bind it on the element itself.
    $result.find(".token-calc-details").prop("open", open).on("toggle", function() {
        try { window.localStorage.setItem(TOKEN_CALC_DETAILS_STORAGE_KEY, this.open ? "1" : "0"); } catch (e) {}
    });
    applyTokenCalcFilter($result);
}

$(document).on("click", ".token-calc-result [data-tc-provider]", function() {
    const $result = $(this).closest(".token-calc-result");
    const provider = this.dataset.tcProvider;
    const hidden = $result.find(".token-calc-row").filter(function() {
        return provider !== "" && this.dataset.provider !== provider;
    }).map(function() { return this.dataset.model; }).get();
    setTokenCalcHidden($result, hidden);
});

$(document).on("click", ".token-calc-result [data-tc-select]", function() {
    const $result = $(this).closest(".token-calc-result");
    const hidden = this.dataset.tcSelect === "none"
        ? $result.find(".token-calc-row").map(function() { return this.dataset.model; }).get()
        : [];
    setTokenCalcHidden($result, hidden);
});

// Generate tab: send the generated text to the Count tab and count it.
$(document).on("click", ".token-gen-count", function() {
    // Trimmed like copyToClipboard(): the markup adds whitespace around the text.
    const text = $(this).closest(".copyable-content").find(".copyable-body").text().trim();
    const $module = $("#token_calc");
    activateSubtab($module, "count");
    history.replaceState(null, "", "#token_calc/count");
    try { window.localStorage.setItem("rand.subnav.token_calc", "count"); } catch (e) {}
    $("#token_text").val(text);
    $("#tokenCalcForm").find("button[type=submit]").trigger("click");
});

$(document).on("change", ".token-calc-model-check input", function() {
    const $result = $(this).closest(".token-calc-result");
    const hidden = readStoredList(TOKEN_CALC_HIDDEN_STORAGE_KEY).filter(function(id) { return id !== this.value; }, this);
    if (!this.checked) {
        hidden.push(this.value);
    }
    setTokenCalcHidden($result, hidden);
});

// Convert tab: characters, words and tokens from whichever field was edited last.
let tokenConvertBusy = false;

function updateTokenConvert() {
    const $panel = $("#tokenConvert");
    if (!$panel.length || tokenConvertBusy) {
        return;
    }
    const source = $panel.data("token-source") || "tokens";
    const type = $("#token_convert_type option:selected")[0].dataset;
    const $model = $("#token_convert_model option:selected");
    const factor = parseFloat($model.attr("data-factor"));
    // Units per token of the selected model.
    const perToken = {
        chars: parseFloat(type.chars) / factor,
        words: parseFloat(type.words) / factor,
        tokens: 1
    };
    const value = parseFloat($panel.find('[data-token-unit="' + source + '"]').val());
    const tokens = value / perToken[source];
    // Setting a formatted field can fire input events of its own.
    tokenConvertBusy = true;
    try {
        $panel.find("[data-token-unit]").each(function() {
            const unit = this.dataset.tokenUnit;
            if (unit !== source) {
                $(this).val(isNaN(tokens) || tokens < 0 ? "" : String(Math.round(tokens * perToken[unit])));
            }
        });
    } finally {
        tokenConvertBusy = false;
    }
    $("#token_convert_ratio").html("≈ " + window.randNumber.html(String(Number(perToken.chars.toFixed(2)))) + " characters and "
        + window.randNumber.html(String(Number(perToken.words.toFixed(2)))) + " words per token for ").append(document.createTextNode($model.text() + "."));
}

$(document).on("input", "#tokenConvert [data-token-unit]", function() {
    if (!tokenConvertBusy) {
        $("#tokenConvert").data("token-source", this.dataset.tokenUnit);
        updateTokenConvert();
    }
});

$(document).on("change", "#token_convert_model, #token_convert_type", updateTokenConvert);

/* ===================================================================== */
/*                       FUNCTION: initIconSelects                        */
/* ===================================================================== */
// <select data-icon-select>: brand icons (data-brand on options and optgroups) via
// Tom Select with Tabler's theme. The native select stays if the CDN can't be reached.
const TOM_SELECT_SRC = "https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/js/tom-select.base.min.js";
// Order matters: Tabler's file only overrides Tom Select's Bootstrap 5 theme.
const TOM_SELECT_CSS = [
    "https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/css/tom-select.bootstrap5.min.css",
    "https://cdn.jsdelivr.net/npm/@tabler/core@1.8.4/dist/css/tabler-vendors.min.css"
];

function initIconSelects($scope) {
    const $selects = $scope.find("select[data-icon-select]");
    if (!$selects.length) {
        return;
    }
    const withIcon = function(className, data, label, escape) {
        const icon = data.brand ? '<span class="brand-icon brand-icon--' + escape(data.brand) + '" aria-hidden="true"></span>' : "";
        return '<div class="' + className + '">' + icon + escape(label) + "</div>";
    };
    $.when(loadScriptOnce(TOM_SELECT_SRC), ...TOM_SELECT_CSS.map(loadStyleOnce)).then(function() {
        $selects.each(function() {
            if (this.tomselect) {
                return;
            }
            new TomSelect(this, {
                controlInput: null,
                maxOptions: null,
                render: {
                    option: (data, escape) => withIcon("option", data, data.text, escape),
                    item: (data, escape) => withIcon("item", data, data.text, escape),
                    optgroup_header: (data, escape) => withIcon("optgroup-header", data, data.label, escape)
                }
            });
        });
    });
}

/* ===================================================================== */
/*                         FUNCTION: loadModule                           */
/* ===================================================================== */
function loadModule(moduleName) {
    const selector = "#" + moduleName;
    if ($(selector).length) {
        return ensureEnhancersForScope($(selector));
    }

    const $container = $(".container.pt-5").first();
    const $placeholder = $("<div>", {
        id: moduleName + "_loading",
        class: "content",
        html: buildLoadingHtml("Loading " + moduleName.replace(/_/g, " ") + "...")
    });
    $container.append($placeholder);

    const beforeLoad = moduleName === "markdown"
        ? ensureMarkdownAssets()
        : (moduleName === "syntax_highlight"
            ? ensureHighlightJsAssets("dark")
            : (moduleName === "letter_images"
                ? ensureLetterImagesAssets()
                : $.Deferred().resolve().promise()));

    return beforeLoad.then(function() {
        return $.ajax({
            type: "GET",
            url: "load_module.php",
            data: { module: moduleName },
            cache: true
        }).done(function(html) {
            $placeholder.replaceWith(html);
            const $mod = $(selector);
            ensureEnhancersForScope($mod).always(function() {
                window.randNumber.initInputs($mod);
                window.randNumber.refresh($mod);
                if (moduleName === "token_calc") {
                    updateTokenConvert();
                }
                addRandomDataButtons($mod);
                initSubnetMaskUi($mod);
                initIconSelects($mod);
                initSyntaxHighlightUi($mod);
                if (moduleName === "letter_images") {
                    initLetterImagesUi($mod);
                }
            });
        }).fail(function() {
            $placeholder.remove();
        });
    }).fail(function() {
        $placeholder.remove();
    });
}

/* ===================================================================== */
/*                        FUNCTION: axiosNavigate                        */
/* ===================================================================== */
function axiosNavigate(to, responseSelector = ".responseDiv") {
    console.log("[axiosNavigate] Navigating to: " + to);

    function runAxios() {
        if (typeof axios === "undefined") {
            setTimeout(runAxios, 100);
            return;
        }
        axios({
            method: 'get',
            url: to,
            responseType: 'stream'
        })
        .then(function (response) {
            $(responseSelector).html(response.data);
        })
        .catch(function (error) {
            $(responseSelector).html("<div class='alert alert-danger'>Error: " + error + "</div>");
        });
    }

    runAxios();
}


/* ===================================================================== */
/*                        FUNCTION: randomizeDice                        */
/* ===================================================================== */
function randomizeDice() {
    var dice = [1, 2, 3, 4, 5, 6];
    var diceIcon = dice[Math.floor(Math.random() * dice.length)];
    $(".dice").html('<i class="icon-dice-' + diceIcon + '"></i>');
}

/* ===================================================================== */
/*                       FUNCTION: renderDiceRoll                        */
/* ===================================================================== */
// Each die is drawn with as many faces as it has sides: a coin for d2, the
// Platonic solids for d4/d6/d8/d12/d20, a trapezohedron (d10-style kites)
// for other even counts, a prism (barrel die) for odd counts, and a ball
// above DICE_SHAPE_MAX_FACES, where faces would be too small to see.
// Coordinates follow CSS: x right, y down, z toward the viewer.
const DICE_SHAPE_MAX_FACES = 60;
// Below this font size (fraction of --dice-size) the result also gets a badge.
const DICE_BADGE_MIN_FONT = 0.2;
// Lit cells of a 3x3 grid for each d6 value.
const DICE_PIPS = { 1: [4], 2: [0, 8], 3: [0, 4, 8], 4: [0, 2, 6, 8], 5: [0, 2, 4, 6, 8], 6: [0, 2, 3, 5, 6, 8] };
const DICE_LIGHT = vecNorm([-0.35, -0.6, 1]);
const diceLayoutCache = {};

function randomBetween(min, max) {
    return min + Math.random() * (max - min);
}

function vecAdd(a, b) { return [a[0] + b[0], a[1] + b[1], a[2] + b[2]]; }
function vecSub(a, b) { return [a[0] - b[0], a[1] - b[1], a[2] - b[2]]; }
function vecScale(a, k) { return [a[0] * k, a[1] * k, a[2] * k]; }
function vecDot(a, b) { return a[0] * b[0] + a[1] * b[1] + a[2] * b[2]; }
function vecCross(a, b) { return [a[1] * b[2] - a[2] * b[1], a[2] * b[0] - a[0] * b[2], a[0] * b[1] - a[1] * b[0]]; }
function vecLen(a) { return Math.sqrt(vecDot(a, a)); }
function vecNorm(a) { return vecScale(a, 1 / vecLen(a)); }
function vecMean(points) {
    return vecScale(points.reduce(vecAdd, [0, 0, 0]), 1 / points.length);
}

// 3x3 matrices as row arrays.
function matMul(a, b) {
    return a.map(function(row) {
        return [0, 1, 2].map(function(j) { return row[0] * b[0][j] + row[1] * b[1][j] + row[2] * b[2][j]; });
    });
}
function matApply(m, v) { return [vecDot(m[0], v), vecDot(m[1], v), vecDot(m[2], v)]; }
function matRotX(deg) {
    const r = deg * Math.PI / 180, c = Math.cos(r), s = Math.sin(r);
    return [[1, 0, 0], [0, c, -s], [0, s, c]];
}
function matRotY(deg) {
    const r = deg * Math.PI / 180, c = Math.cos(r), s = Math.sin(r);
    return [[c, 0, s], [0, 1, 0], [-s, 0, c]];
}

// Triangle faces of a solid whose edges all have the shortest vertex distance.
function diceTriangleFaces(verts) {
    let edge = Infinity;
    verts.forEach(function(a, i) {
        verts.forEach(function(b, j) { if (j > i) { edge = Math.min(edge, vecLen(vecSub(a, b))); } });
    });
    const adjacent = function(i, j) { return Math.abs(vecLen(vecSub(verts[i], verts[j])) - edge) < edge * 1e-3; };
    const faces = [];
    for (let i = 0; i < verts.length; i++) {
        for (let j = i + 1; j < verts.length; j++) {
            for (let k = j + 1; k < verts.length; k++) {
                if (adjacent(i, j) && adjacent(j, k) && adjacent(i, k)) {
                    faces.push([verts[i], verts[j], verts[k]]);
                }
            }
        }
    }
    return faces;
}

// Dual solid: one face per vertex, from the centres of the faces around it.
function diceDualFaces(verts, faces) {
    return verts.map(function(v) {
        return faces.filter(function(f) { return f.includes(v); }).map(vecMean);
    });
}

function diceRing(count, offset, map) {
    const ring = [];
    for (let k = 0; k < count; k++) {
        ring.push(map(2 * Math.PI * (k + offset) / count));
    }
    return ring;
}

// Unit-scale faces for a die: { verts, up?, numbered }. `fit` is the
// circumradius relative to --dice-size. Returns null for a ball.
function diceGeometry(sides) {
    const numbered = function(verts, up) { return { verts, up, numbered: true }; };
    const phi = (1 + Math.sqrt(5)) / 2;
    const octa = [[1, 0, 0], [-1, 0, 0], [0, 1, 0], [0, -1, 0], [0, 0, 1], [0, 0, -1]];
    const icosa = [];
    [-1, 1].forEach(function(a) {
        [-phi, phi].forEach(function(b) { icosa.push([0, a, b], [a, b, 0], [b, 0, a]); });
    });

    if (sides === 2) {
        const disc = function(z) { return diceRing(32, 0, function(t) { return [Math.cos(t), Math.sin(t), z]; }); };
        const front = disc(0.12), back = disc(-0.12);
        const faces = [numbered(front), numbered(back)];
        front.forEach(function(v, k) {
            const next = (k + 1) % front.length;
            faces.push({ verts: [v, front[next], back[next], back[k]], numbered: false });
        });
        return { faces, fit: 0.5 };
    }
    if (sides === 4) {
        return { faces: diceTriangleFaces([[1, 1, 1], [1, -1, -1], [-1, 1, -1], [-1, -1, 1]]).map(function(f) { return numbered(f); }), fit: 0.72 };
    }
    if (sides === 6) {
        const octaFaces = diceTriangleFaces(octa);
        // Square faces read best with an edge, not a corner, at the top.
        return { faces: diceDualFaces(octa, octaFaces).map(function(f) { return numbered(f, "edge"); }), fit: 0.72, pips: true, rounded: true };
    }
    if (sides === 8) {
        return { faces: diceTriangleFaces(octa).map(function(f) { return numbered(f); }), fit: 0.66 };
    }
    if (sides === 12 || sides === 20) {
        const icosaFaces = diceTriangleFaces(icosa);
        const faces = sides === 20 ? icosaFaces : diceDualFaces(icosa, icosaFaces);
        return { faces: faces.map(function(f) { return numbered(f); }), fit: 0.62 };
    }
    if (sides > DICE_SHAPE_MAX_FACES) {
        return null;
    }
    if (sides % 2 === 0) {
        // Trapezohedron: two zigzag rings between two poles; the ring height
        // keeps every kite planar.
        const n = sides / 2;
        const cosA = Math.cos(Math.PI / n);
        const c = (1 - cosA) / (1 + cosA);
        const upper = diceRing(n, 0, function(t) { return [Math.cos(t), -c, Math.sin(t)]; });
        const lower = diceRing(n, 0.5, function(t) { return [Math.cos(t), c, Math.sin(t)]; });
        const faces = [];
        for (let k = 0; k < n; k++) {
            faces.push(numbered([[0, -1, 0], upper[k], lower[k], upper[(k + 1) % n]]));
            faces.push(numbered([[0, 1, 0], lower[k], upper[(k + 1) % n], lower[(k + 1) % n]]));
        }
        return { faces, fit: 0.56 };
    }
    // Prism lying along the x axis; labels run along the axis.
    const len = 1.1;
    const ringA = diceRing(sides, 0, function(t) { return [-len, Math.cos(t), Math.sin(t)]; });
    const ringB = diceRing(sides, 0, function(t) { return [len, Math.cos(t), Math.sin(t)]; });
    const faces = [{ verts: ringA, numbered: false }, { verts: ringB, numbered: false }];
    for (let k = 0; k < sides; k++) {
        const next = (k + 1) % sides;
        const t = 2 * Math.PI * (k + 0.5) / sides;
        faces.push(numbered([ringA[k], ringA[next], ringB[next], ringB[k]], [0, -Math.sin(t), Math.cos(t)]));
    }
    return { faces, fit: 0.6 };
}

// Inward edge lines of a convex 2D polygon: { p, n } with dot(q - p, n) >= 0 inside.
function diceEdgeLines(poly, inside) {
    return poly.map(function(p, i) {
        const q = poly[(i + 1) % poly.length];
        let n = [p[1] - q[1], q[0] - p[0]];
        const len = Math.hypot(n[0], n[1]);
        n = [n[0] / len, n[1] / len];
        if ((inside[0] - p[0]) * n[0] + (inside[1] - p[1]) * n[1] < 0) {
            n = [-n[0], -n[1]];
        }
        return { p, n };
    });
}

function diceEdgeDistance(lines, q) {
    return Math.min.apply(null, lines.map(function(l) { return (q[0] - l.p[0]) * l.n[0] + (q[1] - l.p[1]) * l.n[1]; }));
}

// Polygon shrunk by `inset` (convex: intersect neighbouring offset edges).
function diceInsetPolygon(lines, inset) {
    return lines.map(function(b, i) {
        const a = lines[(i - 1 + lines.length) % lines.length];
        const ca = a.p[0] * a.n[0] + a.p[1] * a.n[1] + inset;
        const cb = b.p[0] * b.n[0] + b.p[1] * b.n[1] + inset;
        const det = a.n[0] * b.n[1] - a.n[1] * b.n[0];
        return [(ca * b.n[1] - cb * a.n[1]) / det, (a.n[0] * cb - b.n[0] * ca) / det];
    });
}

// Point deepest inside the polygon (grid search, then a finer pass).
function diceLabelPoint(poly, lines) {
    const xs = poly.map(function(p) { return p[0]; }), ys = poly.map(function(p) { return p[1]; });
    let best = [(Math.min.apply(null, xs) + Math.max.apply(null, xs)) / 2, (Math.min.apply(null, ys) + Math.max.apply(null, ys)) / 2];
    let span = [Math.max.apply(null, xs) - Math.min.apply(null, xs), Math.max.apply(null, ys) - Math.min.apply(null, ys)];
    let bestDist = diceEdgeDistance(lines, best);
    for (let pass = 0; pass < 3; pass++) {
        const center = best;
        for (let i = -6; i <= 6; i++) {
            for (let j = -6; j <= 6; j++) {
                const q = [center[0] + span[0] * i / 12, center[1] + span[1] * j / 12];
                const d = diceEdgeDistance(lines, q);
                if (d > bestDist) {
                    best = q;
                    bestDist = d;
                }
            }
        }
        span = [span[0] / 6, span[1] / 6];
    }
    return best;
}

// Largest font size whose label box fits inside the face.
function diceFitFont(lines, center, digits, margin, max) {
    let lo = 0, hi = max;
    for (let i = 0; i < 18; i++) {
        const fs = (lo + hi) / 2;
        const hw = 0.32 * digits * fs, hh = 0.42 * fs;
        const fits = [[-hw, -hh], [hw, -hh], [hw, hh], [-hw, hh]].every(function(c) {
            return diceEdgeDistance(lines, [center[0] + c[0], center[1] + c[1]]) >= margin;
        });
        if (fits) { lo = fs; } else { hi = fs; }
    }
    return lo;
}

function polygonCss(poly) {
    return "polygon(" + poly.map(function(p) { return p[0].toFixed(2) + "px " + p[1].toFixed(2) + "px"; }).join(", ") + ")";
}

// Numbers like 6 and 9 read as each other upside down, so real dice underline them.
function diceNeedsUnderline(value, sides) {
    const flip = { 0: "0", 1: "1", 6: "9", 8: "8", 9: "6" };
    const digits = String(value).split("");
    if (!digits.every(function(d) { return d in flip; })) {
        return false;
    }
    const turned = digits.reverse().map(function(d) { return flip[d]; }).join("");
    return turned !== String(value) && turned[0] !== "0" && parseInt(turned, 10) <= sides;
}

// Faces placed in px for a die of `size` px: transform, clip path and label.
// The same layout is reused by every die in a roll.
function diceLayout(sides, size) {
    const key = sides + "@" + size;
    if (diceLayoutCache[key] !== undefined) {
        return diceLayoutCache[key];
    }
    const geometry = diceGeometry(sides);
    if (!geometry) {
        diceLayoutCache[key] = null;
        return null;
    }
    const maxRadius = Math.max.apply(null, geometry.faces.map(function(f) {
        return Math.max.apply(null, f.verts.map(vecLen));
    }));
    const scale = geometry.fit * size / maxRadius;
    const half = size / 2;
    const edge = Math.max(1, size * 0.022);
    const digits = String(sides).length;

    const faces = geometry.faces.map(function(face) {
        const verts = face.verts.map(function(v) { return vecScale(v, scale); });
        const center = vecMean(verts);
        let n = vecNorm(vecCross(vecSub(verts[1], verts[0]), vecSub(verts[2], verts[0])));
        if (vecDot(n, center) < 0) {
            n = vecScale(n, -1);
        }
        const project = function(u, v) {
            return function(p) { const d = vecSub(p, center); return [vecDot(d, u), vecDot(d, v)]; };
        };
        // Any in-plane basis first, to order the corners and find the label spot.
        const anyU = vecNorm(vecSub(verts[0], center));
        const flat = project(anyU, vecCross(n, anyU));
        const sorted = verts.slice().sort(function(a, b) {
            const pa = flat(a), pb = flat(b);
            return Math.atan2(pa[1], pa[0]) - Math.atan2(pb[1], pb[0]);
        });
        const flatPoly = sorted.map(flat);
        const flatLabel = diceLabelPoint(flatPoly, diceEdgeLines(flatPoly, [0, 0]));
        const label3d = vecAdd(center, vecAdd(vecScale(anyU, flatLabel[0]), vecScale(vecCross(n, anyU), flatLabel[1])));

        // "Up" for the label: given, an edge midpoint, or the farthest corner.
        let up;
        if (Array.isArray(face.up)) {
            up = face.up;
        } else if (face.up === "edge") {
            up = vecSub(vecMean([sorted[0], sorted[1]]), center);
        } else {
            up = sorted.reduce(function(far, p) {
                return vecLen(vecSub(p, label3d)) > vecLen(vecSub(far, label3d)) ? p : far;
            }, sorted[0]);
            up = vecSub(up, label3d);
        }
        up = vecSub(up, vecScale(n, vecDot(up, n)));
        const v = vecNorm(vecScale(up, -1));
        const u = vecCross(v, n);

        const local = project(u, v);
        const poly = sorted.map(local);
        const minX = Math.min.apply(null, poly.map(function(p) { return p[0]; }));
        const minY = Math.min.apply(null, poly.map(function(p) { return p[1]; }));
        const maxX = Math.max.apply(null, poly.map(function(p) { return p[0]; }));
        const maxY = Math.max.apply(null, poly.map(function(p) { return p[1]; }));
        const boxPoly = poly.map(function(p) { return [p[0] - minX, p[1] - minY]; });
        const lp = local(label3d);
        const labelPoint = [lp[0] - minX, lp[1] - minY];
        const lines = diceEdgeLines(boxPoly, labelPoint);
        const origin = vecAdd(vecAdd(center, vecAdd(vecScale(u, minX), vecScale(v, minY))), [half, half, 0]);

        return {
            normal: n,
            // Rows u, v, n: turns this face to the front with its label upright.
            front: [u, v, n],
            numbered: face.numbered,
            width: maxX - minX,
            height: maxY - minY,
            transform: "matrix3d(" + [u[0], u[1], u[2], 0, v[0], v[1], v[2], 0, n[0], n[1], n[2], 0, origin[0], origin[1], origin[2], 1]
                .map(function(x) { return +x.toFixed(4); }).join(",") + ")",
            clip: polygonCss(boxPoly),
            innerClip: polygonCss(diceInsetPolygon(lines, edge)),
            label: labelPoint,
            fontSize: diceFitFont(lines, labelPoint, digits, edge * 1.6, size * 0.5)
        };
    });

    // Number the faces 1..N, giving opposite faces values that sum to N + 1
    // when the solid has them (as on real dice).
    const numberedFaces = faces.filter(function(f) { return f.numbered; });
    numberedFaces.forEach(function(face) {
        face.opposite = numberedFaces.find(function(o) { return vecDot(o.normal, face.normal) < -0.999; });
    });
    const paired = numberedFaces.every(function(f) { return f.opposite; });
    const byValue = {};
    let next = 1;
    numberedFaces.forEach(function(face) {
        if (face.value) {
            return;
        }
        face.value = next++;
        byValue[face.value] = face;
        if (paired) {
            face.opposite.value = sides + 1 - face.value;
            byValue[face.opposite.value] = face.opposite;
        }
    });

    const layout = { faces, byValue, pips: !!geometry.pips, rounded: !!geometry.rounded };
    diceLayoutCache[key] = layout;
    return layout;
}

// `labels` (optional) maps a value to the text shown for it, e.g. coin H/T.
function buildDiceLabel(value, sides, fontSize, point, labels) {
    const label = document.createElement("span");
    label.className = "dice-face-label";
    label.textContent = labels && labels[value] ? labels[value] : value;
    label.style.fontSize = fontSize.toFixed(1) + "px";
    if (point) {
        label.style.left = point[0].toFixed(2) + "px";
        label.style.top = point[1].toFixed(2) + "px";
    }
    if (!labels && diceNeedsUnderline(value, sides)) {
        label.classList.add("dice-face-label-underline");
    }
    return label;
}

function buildPipFace(face, value) {
    const pips = document.createElement("div");
    pips.className = "dice-face-pips";
    for (let cell = 0; cell < 9; cell++) {
        const pip = document.createElement("span");
        if (DICE_PIPS[value].includes(cell)) {
            pip.className = "dice-pip";
        }
        pips.appendChild(pip);
    }
    return pips;
}

// Lightness of a face once the die is at rest, so the lit side faces the light.
function diceShade(rest, face) {
    const light = Math.max(0, vecDot(matApply(rest, face.normal), DICE_LIGHT));
    return 24 + 24 * light;
}

function buildDie(result, sides, size, labels) {
    const die = document.createElement("div");
    die.className = "dice-die";
    const solid = document.createElement("div");
    solid.className = "dice-solid";
    die.appendChild(solid);

    const layout = diceLayout(sides, size);
    if (!layout) {
        solid.classList.add("dice-ball");
        solid.appendChild(buildDiceLabel(result, sides, size * Math.min(0.42, 1 / String(sides).length)));
        return { die, solid, rest: "rotate(0deg)", from: function() { return "rotate(" + (360 * (2 + Math.floor(Math.random() * 2)) * (Math.random() < 0.5 ? -1 : 1)) + "deg)"; } };
    }

    // Faces too small to read the number on get a flat badge with the result
    // once the die lands; the tiny face numbers stay on the die.
    let badge = null;
    if (layout.byValue[result].fontSize < size * DICE_BADGE_MIN_FONT) {
        badge = document.createElement("span");
        badge.className = "dice-result-badge";
        badge.textContent = result;
        badge.style.fontSize = (size * Math.min(0.32, 0.8 / String(sides).length)).toFixed(1) + "px";
        die.appendChild(badge);
    }

    // Rest pose: the rolled face toward the viewer, slightly tilted to show depth.
    const tiltX = randomBetween(-24, -12), tiltY = randomBetween(-22, 22);
    const front = layout.byValue[result].front;
    const rest = matMul(matMul(matRotX(tiltX), matRotY(tiltY)), front);
    const frontCss = "matrix3d(" + [0, 1, 2].map(function(j) {
        return [front[0][j], front[1][j], front[2][j], 0].map(function(x) { return +x.toFixed(5); }).join(",");
    }).join(",") + ",0,0,0,1)";

    layout.faces.forEach(function(face) {
        const el = document.createElement("div");
        el.className = "dice-poly-face";
        el.style.width = face.width.toFixed(2) + "px";
        el.style.height = face.height.toFixed(2) + "px";
        el.style.transform = face.transform;
        const lightness = diceShade(rest, face);
        el.style.setProperty("--dice-face-l", lightness.toFixed(1) + "%");
        if (layout.rounded) {
            el.classList.add("dice-poly-face-rounded");
            el.appendChild(layout.pips ? buildPipFace(face, face.value) : buildDiceLabel(face.value, sides, face.fontSize));
        } else {
            el.style.clipPath = face.clip;
            const inner = document.createElement("div");
            inner.className = "dice-poly-face-inner";
            inner.style.clipPath = face.innerClip;
            el.appendChild(inner);
            if (face.numbered && face.fontSize >= 3) {
                el.appendChild(buildDiceLabel(face.value, sides, face.fontSize, face.label, labels));
            }
        }
        solid.appendChild(el);
    });

    return {
        die,
        solid,
        badge,
        rest: "rotateX(" + tiltX + "deg) rotateY(" + tiltY + "deg) " + frontCss,
        from: function() {
            const spin = function() {
                const turns = (Math.random() < 0.5 ? -1 : 1) * (2 + Math.floor(Math.random() * 2));
                return turns * 360 + randomBetween(0, 360);
            };
            return "rotateX(" + (tiltX + spin()) + "deg) rotateY(" + (tiltY + spin()) + "deg) " + frontCss;
        }
    };
}

// `sound` (optional) is {name, volume}, played each time the die hits the table.
function animateDie(parts, sound) {
    const tilt = randomBetween(-7, 7);
    const restDie = "rotate(" + tilt + "deg)";
    parts.solid.style.transform = parts.rest;
    parts.die.style.transform = restDie;
    const showBadge = function() {
        if (parts.badge) {
            parts.badge.classList.add("dice-result-badge-shown");
        }
    };
    if (prefersReducedMotion()) {
        showBadge();
        return Promise.resolve();
    }

    const timing = { duration: randomBetween(1000, 1500), delay: randomBetween(0, 200), fill: "backwards" };
    const tumble = parts.solid.animate([
        { transform: parts.from() },
        { transform: parts.rest }
    ], { ...timing, easing: "cubic-bezier(0.2, 0.7, 0.3, 1)" });
    const hop = function(height, offset, angle) {
        return { offset, easing: height ? "ease-in" : "ease-out", transform: "translateY(" + height + "px) rotate(" + (tilt + angle) + "deg)" };
    };
    const bounce = parts.die.animate([
        hop(-70, 0, randomBetween(-40, 40)),
        hop(0, 0.42, 0),
        hop(-24, 0.6, 0),
        hop(0, 0.76, 0),
        hop(-7, 0.88, 0),
        hop(0, 1, 0)
    ], timing);
    if (sound) {
        // Offsets where hop() is back at 0, each bounce softer than the last.
        [[0.42, 1], [0.76, 0.5], [1, 0.25]].forEach(function(hit) {
            playSound(sound.name, { delay: (timing.delay + timing.duration * hit[0]) / 1000, volume: sound.volume * hit[1] });
        });
    }
    return Promise.all([tumble.finished, bounce.finished]).then(showBadge);
}

function renderDiceRoll($response) {
    const $roll = $response.find(".dice-roll");
    const tray = $roll.find(".dice-tray")[0];
    if (!tray) {
        return; // Validation error from the server.
    }
    const rolls = JSON.parse(tray.dataset.diceRolls);
    const sides = parseInt(tray.dataset.diceSides, 10);
    const labels = tray.dataset.diceLabels ? JSON.parse(tray.dataset.diceLabels) : null;
    // Dice notation: sides per die (mixed groups) and dice dropped by keep/drop.
    const sidesList = tray.dataset.diceSidesList ? JSON.parse(tray.dataset.diceSidesList) : null;
    const dropped = tray.dataset.diceDropped ? JSON.parse(tray.dataset.diceDropped) : null;
    tray.classList.toggle("dice-tray-sm", rolls.length > 12 && rolls.length <= 40);
    tray.classList.toggle("dice-tray-xs", rolls.length > 40);
    const size = parseFloat(getComputedStyle(tray).getPropertyValue("--dice-size")) || 72;

    const dice = rolls.map(function(result, i) {
        const parts = buildDie(result, sidesList ? sidesList[i] : sides, size, labels);
        if (dropped && dropped[i]) {
            parts.die.classList.add("dice-die-dropped");
            parts.die.title = "Dropped";
        }
        return parts;
    });
    dice.forEach(function(parts) { tray.appendChild(parts.die); });

    $roll.addClass("dice-roll-rolling");
    const soundName = labels ? "coin" : "dice";
    if (prefersReducedMotion()) {
        playSound(soundName);
    } else if (labels) {
        playSound("coin-flip");
    }
    // A big roll sounds the same with a handful of audible dice.
    const audible = Math.min(dice.length, DICE_SOUND_MAX);
    const sound = { name: soundName, volume: Math.pow(audible, -0.25) };
    return Promise.all(dice.map(function(parts, i) {
        return animateDie(parts, i < audible ? sound : null);
    })).finally(function() {
        $roll.removeClass("dice-roll-rolling");
    });
}


/* ===================================================================== */
/*                    FUNCTION: result history (recent results)           */
/* ===================================================================== */
// Shared "Recent results" list for random tools (result_history_html() in PHP).
// Stored per tool in localStorage as {items: [{t, text}], tally: {label: count}},
// newest first. The tally keeps counting after old items drop off the list.
const RESULT_HISTORY_LIMIT = 20;
const RESULT_HISTORY_STORAGE_PREFIX = "rand.history.";

function readResultHistory(tool) {
    try {
        const data = JSON.parse(window.localStorage.getItem(RESULT_HISTORY_STORAGE_PREFIX + tool) || "null");
        if (data && Array.isArray(data.items)) {
            return { items: data.items, tally: (data.tally && typeof data.tally === "object") ? data.tally : {} };
        }
    } catch (e) {}
    return { items: [], tally: {} };
}

function writeResultHistory(tool, data) {
    try {
        window.localStorage.setItem(RESULT_HISTORY_STORAGE_PREFIX + tool, JSON.stringify(data));
    } catch (e) {}
}

function addResultHistory(tool, text, tally) {
    const data = readResultHistory(tool);
    data.items.unshift({ t: Date.now(), text: String(text) });
    data.items = data.items.slice(0, RESULT_HISTORY_LIMIT);
    Object.entries(tally || {}).forEach(function([label, count]) {
        data.tally[label] = (parseInt(data.tally[label], 10) || 0) + (parseInt(count, 10) || 0);
    });
    writeResultHistory(tool, data);
    renderResultHistory(tool);
}

// Add the result in $response (data-history-* from result_history_attrs()) to its history.
function recordResultHistory($response) {
    const el = $response.find("[data-history-tool]")[0];
    if (!el) {
        return;
    }
    let tally = null;
    try {
        tally = el.dataset.historyTally ? JSON.parse(el.dataset.historyTally) : null;
    } catch (e) {}
    addResultHistory(el.dataset.historyTool, el.dataset.historyText || "", tally);
}

const RESULT_HISTORY_UNITS = [["year", 365], ["month", 30], ["week", 7], ["day", 1]];

// "just now", "5 minutes ago", "yesterday", "3 weeks ago"
function formatRelativeTime(ms) {
    const minutes = Math.floor((Date.now() - ms) / 60000);
    if (minutes < 1) {
        return "just now";
    }
    const exact = new Intl.RelativeTimeFormat("en");
    if (minutes < 60) {
        return exact.format(-minutes, "minute");
    }
    if (minutes < 24 * 60) {
        return exact.format(-Math.floor(minutes / 60), "hour");
    }
    // Calendar days, so "yesterday" is never the day before yesterday
    const days = Math.round((new Date().setHours(0, 0, 0, 0) - new Date(ms).setHours(0, 0, 0, 0)) / 86400000);
    if (days === 1) {
        return "yesterday";
    }
    const [unit, size] = RESULT_HISTORY_UNITS.find(function(entry) { return days >= entry[1]; });
    return exact.format(-Math.floor(days / size), unit);
}

function formatFullDateTime(ms) {
    return new Date(ms).toLocaleString(undefined, { dateStyle: "full", timeStyle: "medium" });
}

// Set the label of a .rand-history-time button: relative, or the full date once clicked
function updateHistoryTime(button) {
    const ms = Date.parse($(button).find("time").attr("datetime"));
    const label = button.classList.contains("is-full") ? formatFullDateTime(ms) : formatRelativeTime(ms);
    $(button).find("time").text(label);
}

function renderResultHistory(tool) {
    const data = readResultHistory(tool);
    $(".rand-history").filter(function() { return this.dataset.history === tool; }).each(function() {
        const $box = $(this).empty();
        if (!data.items.length) {
            $box.prop("hidden", true);
            return;
        }
        const $header = $("<div>", { class: "rand-history-header" })
            .append($("<h3>", { class: "rand-history-title", text: "Recent results" }))
            .append($("<button>", { type: "button", class: "btn btn-sm " + btnClass("secondary"), "data-history-clear": tool })
                .html('<i class="icon-trash-2" aria-hidden="true"></i> Clear history'));
        $box.append($header);

        const labels = Object.keys(data.tally);
        const total = labels.reduce(function(sum, label) { return sum + (parseInt(data.tally[label], 10) || 0); }, 0);
        if (total > 0) {
            const $tally = $("<div>", { class: "rand-history-tally" });
            labels.forEach(function(label) {
                const count = parseInt(data.tally[label], 10) || 0;
                const pct = Math.round((count / total) * 1000) / 10;
                $tally.append($("<span>", { class: "badge text-bg-secondary", text: label + ": " + count + " (" + pct + "%)" }));
            });
            $tally.append($("<span>", { class: "text-muted", text: total + " in total" }));
            $box.append($tally);
        }

        const $list = $("<ol>", { class: "rand-history-list" });
        data.items.forEach(function(item) {
            const $time = $("<button>", { type: "button", class: "rand-history-time", title: formatFullDateTime(item.t) })
                .append($("<time>", { datetime: new Date(item.t).toISOString() }));
            updateHistoryTime($time[0]);
            $list.append($("<li>")
                .append($time)
                .append($("<span>", { text: item.text })));
        });
        $box.append($list).prop("hidden", false);
    });
}

function initResultHistoryUi($scope) {
    $scope.find(".rand-history").each(function() {
        renderResultHistory(this.dataset.history);
    });
}


/* ===================================================================== */
/*                        FUNCTION: document.ready                       */
/* ===================================================================== */
$(document).ready(function() {

    syncSoundControls();

    if (window.randUiPrefs) {
        var p0 = window.randUiPrefs.read();
        $("#randPrefTheme").val(p0.theme);
        $("#randPrefUiScale").val(String(p0.uiScale));
        $("#randPrefSpaceScale").val(String(p0.spaceScale));
        $("#randPrefTheme").on("change.randUiPrefs", function () {
            var p = window.randUiPrefs.read();
            p.theme = ($(this).val() === "light") ? "light" : "dark";
            window.randUiPrefs.save(p);
        });
        $("#randPrefUiScale").on("change.randUiPrefs", function () {
            var p = window.randUiPrefs.read();
            p.uiScale = parseFloat($(this).val(), 10);
            window.randUiPrefs.save(p);
            $("#randPrefUiScale").val(String(window.randUiPrefs.read().uiScale));
        });
        $("#randPrefSpaceScale").on("change.randUiPrefs", function () {
            var p = window.randUiPrefs.read();
            p.spaceScale = parseFloat($(this).val(), 10);
            window.randUiPrefs.save(p);
            $("#randPrefSpaceScale").val(String(window.randUiPrefs.read().spaceScale));
        });
        $("#randPrefNumberFormat").val(p0.numberFormat).on("change.randUiPrefs", function () {
            var p = window.randUiPrefs.read();
            p.numberFormat = $(this).val();
            window.randUiPrefs.save(p);
            window.randNumber.refresh(document);
        });
    }

    var tz = getTimeZone();
    $(".timezone").text(tz);

    console.log("[document.ready] Current timezone: " + tz);

    updateTime(tz);
    setInterval(function() {
        updateTime(tz);
    }, 1000);

    randomizeDice();

    /* ===================================================================== */
    /*                            Timezone update                            */
    /* ===================================================================== */
    $(".timezone").text(getTimeZone());
    $(".timezone-select").change(function() {
        tz = $(this).val();
        setTimeZone(tz);
        updateTime(tz);
    });

    /* ===================================================================== */
    /*                               Code Input                              */
    /* ===================================================================== */
    ensureEnhancersForScope($(".content:visible").first());
    $(".code").on("paste", function() {
        this.style.height = "auto";
    });

    /* =====================================================================───── */
    /*                               Copy to clipboard                            */
    /* =====================================================================───── */
    $(".copyText").click(function() {
        var copyText = $(this).closest(".responseDiv");
        copyText.select();
        // copyText[0].setSelectionRange(0, 99999); /* For mobile devices */
        document.execCommand("copy");
        $(this).html("Copied!");
        $(this).addClass("btn-success");
    });

    $(document).on("click", ".syntax-validate-random-sample", function() {
        var $form = $(this).closest("#syntaxValidateForm");
        if (!$form.length) {
            return;
        }
        var $ta = $form.find("#syntaxValidateInput");
        if (!$ta.length) {
            return;
        }
        randomDataGetCompatibleFormBundle($form);
        var text = generateRandomData("textarea", "Paste content to validate...", $ta);
        $ta.val(text).trigger("change").trigger("input");
    });

    $(document).on("click", ".serialization-random-sample", function() {
        var $form = $(this).closest("#serializationForm");
        if (!$form.length) {
            return;
        }
        var $ta = $form.find("#serializationInput");
        if (!$ta.length) {
            return;
        }
        randomDataGetCompatibleFormBundle($form);
        var text = generateRandomData("textarea", "Paste JSON, YAML, or XML here...", $ta);
        $ta.val(text).trigger("change").trigger("input");
    });

    /* ===================================================================== */
    /*                              Form submit                              */
    /* ===================================================================== */
    //function submitForm(formname, responseid) {
    $(document).on("submit", ".form", async function(e) {
        e.preventDefault(); // avoid to execute the actual submit of the form.

        var form = $(this);

        // Button that submitted the form (also resolved on Enter / implicit submit)
        var clickedGenBtn = getFormSubmitter(form, e);

        // Set response type
        if (form.data("responsetype")) {
            var responsetype = form.data("responsetype");
        } else {
            var responsetype = "html";
        }
        setFormVal(form, "responsetype", responsetype);

        // Set form action
        if (form.data("action")) {
            var action = form.data("action");
        }
        if (form.find("input[name=action]").length) {
            var action = form.find("input[name=action]").val();
        }
        setFormVal(form, "action", action)

        // Set clicked button as form value
        if (clickedGenBtn.length) {
            var name = clickedGenBtn.attr("name") || "";
            var value = clickedGenBtn.attr("value") || "";
            // A button without a name must not reach setFormVal(), whose default name is "action".
            if (name !== "" && name !== "action") {
                setFormVal(form, name, value);
            }
        }

        // NOTE: This is not needed because we are checking for the response object type
        //       in the showData function.
        // Determine response type (text or HTML)
        // var responseType = form.data("responseType");
        // if (responseType == undefined) {
        //   responseType = "html";
        // }

        var serializeForm = form.serialize();
        console.log("[submitForm] Sending form: " + serializeForm);
        const handledBrowserInspector = await maybeHandleBrowserInspector(form, form.find(".responseDiv"));
        if (handledBrowserInspector) {
            randomizeDice();
            return;
        }
        const handledClientSide = await maybeHandleClientSideKeygen(form, form.find(".responseDiv"));
        if (handledClientSide) {
            randomizeDice();
            return;
        }

        const responseDiv = form.find(".responseDiv");
        const submitOpts = {
            data: serializeForm,
            responseType: responsetype,
            loadingMessage: "Generating..."
        };
        if ((form.data("action") || "") === "crypto_diagnostics") {
            submitOpts.onSuccess = function(dataOut) {
                showData(responseDiv, dataOut);
                // After server HTML is in the response div, fill #clientCryptoDiagnosticsRoot (ajaxSuccess ran too early).
                setTimeout(function() {
                    const $root = $("#clientCryptoDiagnosticsRoot");
                    if ($root.length) {
                        $root.html(buildClientCryptoDiagnosticsHtml());
                    }
                }, 0);
            };
        }
        if (["dice_roll", "coin_flip"].includes(form.data("action") || "")) {
            submitOpts.loadingMessage = form.data("action") === "coin_flip" ? "Flipping..." : "Rolling...";
            submitOpts.onSuccess = function(dataOut) {
                showData(responseDiv, dataOut);
                const rolled = renderDiceRoll(responseDiv);
                if (rolled) {
                    // Add to "Recent results" once the dice land, so the list doesn't give the result away.
                    rolled.then(function() { recordResultHistory(responseDiv); });
                }
            };
        }

        const soundAction = form.data("action") || "";
        if (window.randSound && SOUND_ACTIONS.includes(soundAction)) {
            window.randSound.unlock();
        }
        if (["eightball", "card_draw", "list_shuffle"].includes(soundAction)) {
            submitOpts.onSuccess = function(dataOut) {
                showData(responseDiv, dataOut);
                playResultSound(soundAction, responseDiv);
                // CSS reveal/deal animation: add to "Recent results" once it has finished.
                const animations = responseDiv[0].getAnimations ? responseDiv[0].getAnimations({ subtree: true }) : [];
                Promise.allSettled(animations.map(function(a) { return a.finished; }))
                    .then(function() { recordResultHistory(responseDiv); });
            };
        }

        submitToolForm(form, submitOpts);
        randomizeDice();
    });

    /* ===================================================================== */
    /*                    Use as input (two-way converters)                  */
    /* ===================================================================== */
    /** Set a select/input by name; for radio groups, check the radio with that value. */
    function setNamedFieldValue($form, name, value) {
        var $field = $form.find('[name="' + name + '"]');
        if (!$field.length) return;
        if ($field.is(':radio')) {
            $field.filter(function() { return $(this).val() === String(value); }).prop('checked', true).trigger('change');
        } else {
            $field.val(value).trigger('change');
        }
    }
    window._useAsInputUndo = window._useAsInputUndo || {};
    $(document).on('click', '.btn-use-as-input', function() {
        var $btn = $(this);
        var $form = $btn.closest('form');
        if (!$form.length) return;
        var copyableId = $btn.data('copyable-id');
        var inputName = $btn.data('input-name');
        if (!copyableId || !inputName) return;
        var contentEl = document.getElementById(copyableId);
        if (!contentEl) return;
        var text = window.randNumber.rawText(contentEl).replace(/\r\n/g, '\n');
        var $input = $form.find('[name="' + inputName + '"]');
        if (!$input.length) return;

        var stored = window._useAsInputUndo[copyableId];
        if (stored) {
            /* Undo: restore previous input and direction */
            $input.val(stored.input);
            var swapNames = $btn.data('swap-names');
            if (swapNames && Array.isArray(swapNames) && swapNames.length === 2) {
                var $a = $form.find('[name="' + swapNames[0] + '"]');
                var $b = $form.find('[name="' + swapNames[1] + '"]');
                if ($a.length && $b.length) {
                    var tmp = $a.val();
                    $a.val($b.val());
                    $b.val(tmp);
                }
            }
            var setSelectUndo = $btn.data('set-select-value-undo');
            if (setSelectUndo !== undefined && setSelectUndo !== '') {
                var setSelectName = $btn.data('set-select-name');
                if (setSelectName) {
                    setNamedFieldValue($form, setSelectName, setSelectUndo);
                }
            }
            delete window._useAsInputUndo[copyableId];
            return;
        }

        /* Use as input: save current state, then replace */
        var currentInput = $input.val();
        if (currentInput === text) return; /* already showing output, nothing to do */
        window._useAsInputUndo[copyableId] = { input: currentInput };

        $input.val(text);
        var swapNames = $btn.data('swap-names');
        if (swapNames && Array.isArray(swapNames) && swapNames.length === 2) {
            var $a = $form.find('[name="' + swapNames[0] + '"]');
            var $b = $form.find('[name="' + swapNames[1] + '"]');
            if ($a.length && $b.length) {
                var tmp = $a.val();
                $a.val($b.val());
                $b.val(tmp);
            }
        }
        var setSelectName = $btn.data('set-select-name');
        var setSelectValue = $btn.data('set-select-value');
        if (setSelectName && setSelectValue !== undefined) {
            setNamedFieldValue($form, setSelectName, setSelectValue);
        }
    });

    /* ===================================================================== */
    /*                      Navigation (and hash check)                      */
    /* ===================================================================== */
    initSidebarNav();

    var initialModule = getPreferredInitialModule();
    var initialModuleName = initialModule.replace('#', '');
    navigate(initialModule);
    console.log("Initial module: " + initialModule + ", setting nav " + initialModuleName + " as the active tab.");

    /* ===================================================================== */
    /*                               Click link                              */
    /* ===================================================================== */
    $(".link").click(function(e) {
        e.preventDefault();
        var elementToShow = $(this).attr("href");

        navigate(elementToShow);

        if (elementToShow == undefined) {
            console.log("unable to show " + elementToShow);
            $("#error").html("<br><div class='alert alert-danger'>Failed to show page (" +
                elementToShow + ").</div>");
            $("#error").show();
        } else {
            $("#error").hide();
            console.log("Showing " + elementToShow);
        }
    });

    // "Clear history" in a result_history_html() list
    $(document).on("click", "[data-history-clear]", function() {
        const tool = this.dataset.historyClear;
        try {
            window.localStorage.removeItem(RESULT_HISTORY_STORAGE_PREFIX + tool);
        } catch (e) {}
        renderResultHistory(tool);
    });

    // Click a time in the list to switch between relative time and full date
    $(document).on("click", ".rand-history-time", function() {
        this.classList.toggle("is-full");
        updateHistoryTime(this);
    });
    window.setInterval(function() {
        $(".rand-history-time:not(.is-full)").each(function() { updateHistoryTime(this); });
    }, 30000);

    // Seed switch (seed_field_html()): show the seed input only while it is on
    $(document).on("change", "[data-seed-toggle]", function() {
        const $input = $(this).closest("[data-seed-field]").find("[data-seed-input]");
        if ($(this).is(":checked")) {
            $input.slideDown();
        } else {
            $input.slideUp();
        }
    });

    // Keep passphrase inputs in sync with generation mode / enable toggle
    $(document).on("change", "[name='generation_mode'], [name='passphrase_enabled']", function() {
        const $form = $(this).closest("form");
        updatePassphraseStateForForm($form);
    });

    // Initialize state on any already-rendered forms
    $("form[data-action='keypair_generate'], form[data-action='ssh_keygen'], form[data-action='csr_generate']").each(function() {
        updatePassphraseStateForForm($(this));
    });

    // turn off all autocomplete
    $(".form-control").prop("autocomplete", "off");
    $("input[type=checkbox]").addClass("form-check-input");


    /* ===================================================================== */
    /*                         About / Changelog modal                         */
    /* ===================================================================== */
    var aboutInfoPanel = $("#aboutInfoPanel");
    var changelog = $("#changelogMarkdown");
    var aboutInfoLoaded = false;
    var changelogLoaded = false;

    function escapeHtml(text) {
        return $("<div>").text(text == null ? "" : String(text)).html();
    }

    function renderAboutInfo(data) {
        var isDocker = data.environment === "docker";
        var envLabel = isDocker ? "Docker container" : "Native (non-Docker)";
        var envBadgeClass = isDocker ? "bg-azure-lt text-azure" : "bg-secondary-lt text-secondary";

        var rows = [
            ["php-rand version", data.php_rand_version],
            ["PHP version", data.php_version],
            ["PHP SAPI", data.php_sapi],
            ["Environment", '<span class="badge ' + envBadgeClass + '">' + escapeHtml(envLabel) + "</span>"],
            ["Operating system", data.os]
        ];

        if (data.commit) {
            rows.splice(1, 0, ["Commit", '<a href="' + escapeHtml(data.repo_url + "/commit/" + data.commit) + '" target="_blank" rel="noopener noreferrer" title="' + escapeHtml(data.commit) + '"><code>' + escapeHtml(data.commit.slice(0, 7)) + "</code></a>"]);
        }
        if (data.docker_image_version) {
            rows.push(["Docker image label", data.docker_image_version]);
        }
        if (data.server_software) {
            rows.push(["Server software", data.server_software]);
        }

        var html = "";
        html += '<div class="about-info-summary mb-4">';
        html += '<dl class="row about-info-dl mb-0">';
        rows.forEach(function(row) {
            html += '<dt class="col-sm-4 col-lg-3">' + escapeHtml(row[0]) + '</dt>';
            html += '<dd class="col-sm-8 col-lg-9">' + row[1] + "</dd>";
        });
        html += "</dl>";
        if (data.has_unreleased_changes && !isDocker) {
            html += '<p class="text-muted small mb-0 mt-2">This install includes unreleased changes from <code>CHANGELOG.md</code>.</p>';
        }
        html += "</div>";

        html += '<h3 class="h5 mb-2">Key PHP extensions</h3>';
        html += '<p class="text-muted small">Extensions commonly used by php-rand tools.</p>';
        html += '<div class="about-key-extensions mb-4">';
        (data.key_extensions || []).forEach(function(ext) {
            var badgeClass = ext.loaded ? "bg-green-lt text-green" : "bg-red-lt text-red";
            var iconClass = ext.loaded ? "icon-circle-check" : "icon-circle-x";
            html += '<span class="badge ' + badgeClass + ' about-ext-badge me-1 mb-1" title="' + escapeHtml(ext.label) + '">';
            html += '<i class="' + iconClass + ' me-1" aria-hidden="true"></i>';
            html += escapeHtml(ext.name);
            html += "</span>";
        });
        html += "</div>";

        var deps = data.dependencies || [];
        if (deps.length) {
            html += '<h3 class="h5 mb-2">External libraries</h3>';
            html += '<p class="text-muted small">Third-party libraries and the versions this install loads.</p>';
            html += '<div class="table-responsive mb-4"><table class="table table-sm table-vcenter about-deps-table mb-0">';
            html += "<thead><tr><th>Library</th><th>Version</th><th>Type</th><th>Source</th></tr></thead><tbody>";
            deps.forEach(function(dep) {
                html += "<tr>";
                html += '<td><a href="' + escapeHtml(dep.url) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(dep.name) + "</a></td>";
                html += "<td><code>" + escapeHtml(dep.version) + "</code></td>";
                html += "<td>" + escapeHtml(dep.type) + "</td>";
                html += '<td class="text-muted">' + escapeHtml(dep.source) + "</td>";
                html += "</tr>";
            });
            html += "</tbody></table></div>";
        }

        var loaded = data.loaded_extensions || [];
        html += '<details class="about-extensions-all">';
        html += '<summary class="h6 mb-0">All loaded PHP extensions (' + (data.loaded_extension_count || loaded.length) + ")</summary>";
        html += '<div class="about-extensions-list small text-muted mt-2">';
        if (loaded.length) {
            html += escapeHtml(loaded.join(", "));
        } else {
            html += "No extensions reported.";
        }
        html += "</div></details>";

        return html;
    }

    function parseAboutJsonResponse(text) {
        if (text == null) {
            return null;
        }
        var raw = String(text).trim();
        if (!raw) {
            return null;
        }
        try {
            return JSON.parse(raw);
        } catch (e1) {
            var start = raw.indexOf("{");
            var end = raw.lastIndexOf("}");
            if (start === -1 || end <= start) {
                return null;
            }
            try {
                return JSON.parse(raw.slice(start, end + 1));
            } catch (e2) {
                return null;
            }
        }
    }

    function loadAboutInfo() {
        if (aboutInfoLoaded) {
            return;
        }
        aboutInfoPanel.html(buildLoadingHtml("Loading environment details…"));
        $.ajax({
            type: "GET",
            url: "about.php",
            dataType: "text",
            cache: false
        }).done(function(responseText) {
            var data = parseAboutJsonResponse(responseText);
            if (!data) {
                aboutInfoPanel.html("<div class='alert alert-danger'>Failed to load environment details.</div>");
                return;
            }
            aboutInfoPanel.html(renderAboutInfo(data));
            aboutInfoLoaded = true;
        }).fail(function() {
            aboutInfoPanel.html("<div class='alert alert-danger'>Failed to load environment details.</div>");
        });
    }

    function loadChangelog() {
        if (changelogLoaded) {
            return;
        }
        changelog.html(buildLoadingHtml("Loading changelog…"));
        $.ajax({
            type: "GET",
            url: "changelog.php",
            cache: false
        }).done(function(markdownText) {
            ensureMarkdownAssets().done(function() {
                // Options for this call only: a global setOptions() would change the Markdown editor too.
                changelog.html(marked.parse(markdownText, { breaks: true, gfm: true }));
                changelogLoaded = true;
            }).fail(function() {
                changelog.html("<pre>" + $("<div>").text(markdownText).html() + "</pre>");
                changelogLoaded = true;
            });
        }).fail(function() {
            changelog.html("<div class='alert alert-danger'>Failed to load changelog.</div>");
        });
    }

    $("#aboutModal").on("show.bs.modal shown.bs.modal", function() {
        loadAboutInfo();
    });
    $("#navAbout").on("click", function() {
        loadAboutInfo();
    });

    $("#changelogTabBtn").on("shown.bs.tab", function() {
        loadChangelog();
    });

    /* ===================================================================== */
    /*                      Add Random Data Buttons                          */
    /* ===================================================================== */
    addRandomDataButtons($(".content:visible").first());
    initSubnetMaskUi($(".content:visible").first());
    initSyntaxHighlightUi($(".content:visible").first());

}); // document.ready

/* ===================================================================== */
/*           SCENARIO DATA + randomPickAvoidRepeatFromForm              */
/* ===================================================================== */
function randomPickAvoidRepeatFromForm($form, items, storageSubkey) {
    const n = items.length;
    if (n === 0) {
        return null;
    }
    if (n === 1) {
        return items[0];
    }
    const randomInt = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;
    const key = "randomPickLast_" + storageSubkey;
    const lastIdx = $form.data(key);
    let idx = randomInt(0, n - 1);
    let tries = 0;
    while (idx === lastIdx && tries < 64) {
        idx = randomInt(0, n - 1);
        tries++;
    }
    $form.data(key, idx);
    return items[idx];
}

const CRONTAB_RANDOM_SCENARIOS = [
    { expression: "*/15 9-17 * * MON-FRI", timezone: "Europe/Stockholm" },
    { expression: "0 2 1 * *", timezone: "UTC" },
    { expression: "30 6 * * 1-5", timezone: "America/New_York" },
    { expression: "@daily", timezone: "Asia/Tokyo" },
    { expression: "*/5 * * * *", timezone: "UTC" },
    { expression: "0 * * * *", timezone: "Europe/London" },
    { expression: "0 0 * * 0", timezone: "America/Los_Angeles" },
    { expression: "0 0 * * 6", timezone: "Australia/Sydney" },
    { expression: "15 14 * * MON-FRI", timezone: "America/Chicago" },
    { expression: "0 9 * * 1", timezone: "Europe/Berlin" },
    { expression: "45 23 * * *", timezone: "Pacific/Auckland" },
    { expression: "0 0 1,15 * *", timezone: "America/Toronto" },
    { expression: "0 12 * * SUN", timezone: "Africa/Johannesburg" },
    { expression: "*/10 8-18 * * *", timezone: "Asia/Singapore" },
    { expression: "0 3 * * 2,4", timezone: "America/Denver" },
    { expression: "@hourly", timezone: "UTC" },
    { expression: "@weekly", timezone: "Europe/Paris" },
    { expression: "@monthly", timezone: "America/Sao_Paulo" },
    { expression: "0 0 1 1 *", timezone: "UTC" },
    { expression: "30 2 * * *", timezone: "Asia/Kolkata" },
    { expression: "0 0 * * 1-5", timezone: "America/Mexico_City" },
    { expression: "5,25,45 * * * *", timezone: "Europe/Warsaw" },
    { expression: "0 0-23/2 * * *", timezone: "UTC" },
    { expression: "0 0 * * SUN#2", timezone: "America/New_York" },
    { expression: "0 0 L * *", timezone: "UTC" },
    { expression: "0 0 15W * *", timezone: "America/Vancouver" }
];

const RELATIVE_TIME_RANDOM_SCENARIOS = [
    { mode: "to_relative", instant: "2020-01-01 00:00:00", expression: "", from: "", to: "" },
    { mode: "to_relative", instant: "1735689600", expression: "", from: "", to: "" },
    { mode: "to_relative", instant: "2030-06-15T14:30", expression: "", from: "", to: "" },
    { mode: "from_relative", instant: "", expression: "2 days ago", from: "", to: "" },
    { mode: "from_relative", instant: "", expression: "+3 hours", from: "", to: "" },
    { mode: "from_relative", instant: "", expression: "next Monday", from: "", to: "" },
    { mode: "from_relative", instant: "", expression: "first day of next month", from: "", to: "" },
    { mode: "from_relative", instant: "", expression: "-90 minutes", from: "", to: "" },
    { mode: "diff", instant: "", expression: "", from: "2024-01-01 00:00:00", to: "2026-09-20 16:00:00" },
    { mode: "diff", instant: "", expression: "", from: "2000-01-01", to: "2026-01-01" },
    { mode: "diff", instant: "", expression: "", from: "2026-09-20 09:00:00", to: "2026-09-20 17:30:00" }
];

const SYNTAX_VALIDATE_KIND_OPTIONS = [
    { kind: "json" },
    { kind: "yaml" },
    { kind: "xml" },
    { kind: "ini" },
    { kind: "jsonl" },
    { kind: "cron" },
    { kind: "php" },
    { kind: "python" },
    { kind: "ruby" },
    { kind: "javascript" },
    { kind: "shell" }
];

const SYNTAX_VALIDATE_SCENARIOS = [
    {
        kind: "json",
        content: '{\n  "service": "demo",\n  "port": 8080,\n  "enabled": true\n}'
    },
    {
        kind: "yaml",
        content: "app:\n  name: phprand\n  env: production\nlisten:\n  host: 127.0.0.1\n  port: 9000\n"
    },
    {
        kind: "xml",
        content: '<?xml version="1.0" encoding="UTF-8"?>\n<config>\n  <service name="demo" port="8080"/>\n</config>\n'
    },
    {
        kind: "ini",
        content: "; sample ini\n[app]\nname = phprand\nenv = production\n\n[listen]\nhost = 127.0.0.1\nport = 9000\n"
    },
    {
        kind: "jsonl",
        content: '{"id":1,"msg":"alpha"}\n{"id":2,"msg":"beta"}\n{"id":3,"msg":"gamma"}\n'
    },
    {
        kind: "cron",
        content: "# daily at 02:00 (five fields only; command goes in crontab UI elsewhere)\n0 2 * * *\n"
    },
    {
        kind: "php",
        content: "<?php\n\ndeclare(strict_types=1);\n\n$items = [1, 2, 3];\necho array_sum($items);\n"
    },
    {
        kind: "python",
        content: "def total(values: list[int]) -> int:\n    return sum(values)\n\nprint(total([10, 20, 12]))\n"
    },
    {
        kind: "ruby",
        content: "# frozen_string_literal: true\n\ndef total(values)\n  values.sum\nend\n\nputs total([10, 20, 12])\n"
    },
    {
        kind: "javascript",
        content: "function total(values) {\n  return values.reduce((a, b) => a + b, 0);\n}\n\nconsole.log(total([10, 20, 12]));\n"
    },
    {
        kind: "shell",
        content: "#!/usr/bin/env bash\nset -euo pipefail\nfor f in *.log; do\n  echo \"processing $f\"\ndone\n"
    }
];

const SHELLCHECK_RANDOM_SCENARIOS = [
    {
        filename: "deploy.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nfor file in *.log; do\n  echo Processing $file\n  grep ERROR $file\n  rm $file\ndone\n"
    },
    {
        filename: "backup.sh",
        shell: "sh",
        script: "#!/bin/sh\nfor archive in $(ls /var/backups); do\n  echo \"$archive\"\ndone\n"
    },
    {
        filename: "check-users.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nif [ $USER = root ]; then\n  echo admin mode\nfi\n"
    },
    {
        filename: "parse-json.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nname=`jq -r .name < config.json`\necho $name\n"
    },
    {
        filename: "read-lines.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nwhile read line; do\n  echo \"$line\" | wc -c\ndone < input.txt\n"
    },
    {
        filename: "paths.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\npath=\"/tmp/my files/report.txt\"\ncat $path\n"
    },
    {
        filename: "legacy-echo.sh",
        shell: "sh",
        script: "#!/bin/sh\necho -n \"done\"\n"
    },
    {
        filename: "find-exec.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nfind . -name \"*.tmp\" -exec rm {} \\;\n"
    },
    {
        filename: "sudo-tee.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\necho \"config line\" | sudo tee -a /etc/app.conf\n"
    },
    {
        filename: "subshell-cd.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\n(cd /var/log && ls)\npwd\n"
    },
    {
        filename: "array-ish.sh",
        shell: "sh",
        script: "#!/bin/sh\nitems=(one two three)\necho ${items[0]}\n"
    },
    {
        filename: "double-grep.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\ncat access.log | grep GET | grep -v health\n"
    },
    {
        filename: "curl-pipe.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nurl=\"https://example.com/data.json\"\ncurl $url | jq .\n"
    },
    {
        filename: "test-brackets.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nif [[ $1 == \"yes\" ]]; then\n  echo ok\nfi\n"
    },
    {
        filename: "dash-printf.sh",
        shell: "dash",
        script: "#!/bin/dash\nfor i in 1 2 3; do\n  echo $i\ndone\n"
    },
    {
        filename: "ksh-typo.sh",
        shell: "ksh",
        script: "#!/bin/ksh\nset -e\ncd /maybe/missing/dir\nls\n"
    },
    {
        filename: "source-args.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\n. ./lib.sh $1\n"
    },
    {
        filename: "seq-printf.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nfor i in $(seq 1 10); do\n  printf \"%s\\n\" $i\ndone\n"
    },
    {
        filename: "local-wrong.sh",
        shell: "sh",
        script: "#!/bin/sh\nfoo() {\n  local x=1\n  echo $x\n}\nfoo\n"
    },
    {
        filename: "mkdir-cd.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nmkdir -p /tmp/build\ncd /tmp/build || exit 1\nrm -f *.o\n"
    },
    {
        filename: "wget-string.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nname=\"report 2026.pdf\"\nwget -O \"$name\" https://example.com/file\n"
    },
    {
        filename: "eval-dynamic.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\ncmd=\"echo hello\"\neval $cmd\n"
    },
    {
        filename: "sleep-rand.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nsleep $RANDOM % 5\necho done\n"
    },
    {
        filename: "docker-run.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\ndocker run --rm -it myimage:latest /bin/bash -c \"apt update && apt install -y curl\"\n"
    },
    {
        filename: "strict-assign.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\nset -u\necho $UNSET_VAR\n"
    },
    {
        filename: "heredoc-tabs.sh",
        shell: "bash",
        script: "#!/usr/bin/env bash\ncat <<-EOF\n\tindented line\nEOF\n"
    }
];

function randomDataGetCompatibleFormBundle($form) {
    if (!$form || !$form.length) {
        return null;
    }
    let bundle = $form.data("randomDataBundle");
    if (bundle && typeof bundle === "object") {
        return bundle;
    }

    const formAction = String($form.attr("data-action") || "").toLowerCase();
    const formId = String($form.attr("id") || "").toLowerCase();
    const randomInt = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;
    const randomStr = (len) => {
        const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
        let out = "";
        for (let i = 0; i < len; i++) out += chars.charAt(Math.floor(Math.random() * chars.length));
        return out;
    };
    const randomPick = (items) => items[randomInt(0, items.length - 1)];
    /** Prefer a different item than last time (reduces repeat streaks when shuffling). */

    // Shared cryptographic samples used by multiple crypto modules.
    const sample = {
        jwtSecret: "your-256-bit-secret",
        jwtToken: "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c",
        jwtPayload: JSON.stringify({
            sub: "1234567890",
            name: "John Doe",
            iat: 1516239022
        }, null, 2),
        jwtHeader: JSON.stringify({
            typ: "JWT",
            alg: "HS256"
        }, null, 2),
        privatePem: "-----BEGIN PRIVATE KEY-----\nMIICdwIBADANBgkqhkiG9w0BAQEFAASCAmEwggJdAgEAAoGBAPAiPsgyjDSODZlQ\nwn753DTvSplSqnzGcqP3pO20yECSlxXO0wM0wsMe6IxH6w5v2ydKd6ZmV0Y4TurD\nBHGtMeqbiRfoSAiJJvORiEZFI7hJEbEKewoErBeFALimkB0HPF+TNW9uMd1/Ok1q\nuIpK3E17lkatAHzdKzlWh/WRD9tdAgMBAAECgYA7/vJcpnRtNQikw460lsyz1Q14\nXTUHU7WUzezBDyfxKi7hXflOlcILag+D7PwHcV755Bsc0fkALFVbRjo4BKOxlCGh\nBTviXkJQpXdebdxnrfGpzcjVK6HC37Zakc92B/3Cx7I8rVr9zGnbSu5MUwwyxn4R\n0Dvy+10BNP/i6SOUaQJBAPhViJT+FlX2d0anU+P6DbZIhAH3VpzHSCYAhoDTzVnq\noVAbNvh9Pgh0Fn0wcwGPsv5AI+zIL0TvDCOdFhB/ltsCQQD3i+iFxjc1ZhkMPxmC\nW4QzZOZfrsZQ/YE05LS5e0YmBW9A7dAHBKdaYyigJaLhulRXnNyUClmM2nOl6Hd8\nNaAnAkEAyhRASo3g+x7OvM3Y9EE8+0JTOY5eCsIXseTnjtnL1wmZLyiWOOshmZtt\n2X2deH3I+CCVm07jOEMWK7zegZpx1QJBAMx6ljTCWeJTFsel67VhUR9+7kkFPq2x\n6aO+c4ZvTK+ld5PDnT3e2zpvhCRdUmFxH7BLU20562TNIhBeqSxBw6sCQBEMwBcj\nn+Brt59NhqVGg9tEZYLkmbs7LRGFuGPT4JfLk1RmU4s1mi6oCptQjgO+24c+Y6op\n23uswjXgpji6Yh8=\n-----END PRIVATE KEY-----",
        publicPem: "-----BEGIN PUBLIC KEY-----\nMIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQDwIj7IMow0jg2ZUMJ++dw070qZ\nUqp8xnKj96TttMhAkpcVztMDNMLDHuiMR+sOb9snSnemZldGOE7qwwRxrTHqm4kX\n6EgIiSbzkYhGRSO4SRGxCnsKBKwXhQC4ppAdBzxfkzVvbjHdfzpNariKStxNe5ZG\nrQB83Ss5Vof1kQ/bXQIDAQAB\n-----END PUBLIC KEY-----",
        opensshPublic: "ssh-rsa AAAAB3NzaC1yc2EAAAADAQABAAAAgQDwIj7IMow0jg2ZUMJ++dw070qZUqp8xnKj96TttMhAkpcVztMDNMLDHuiMR+sOb9snSnemZldGOE7qwwRxrTHqm4kX6EgIiSbzkYhGRSO4SRGxCnsKBKwXhQC4ppAdBzxfkzVvbjHdfzpNariKStxNe5ZGrQB83Ss5Vof1kQ/bXQ==",
        signatureB64: "EcbiXUIHfKBIw83cJb/KA2jrNeSpD3IgO2KBvb2McXvQgWN9J/xBxqNcjbqyratl7pKzI+PhSWVEHVBoCTDf4X4HIV5VReCRmaI6/cAqn09mNvyS9+6DVQlRbruWJUqa6+gMkKSCGwVGpdOVS1fnXGDVewVwR1/MjIG1jn6S5VU=",
        signMessage: "sample message for signature"
    };
    const regexScenarios = [
        {
            pattern: "([a-z0-9._%+-]+)@([a-z0-9.-]+\\.[a-z]{2,})",
            testString: "Contact alice.smith@example.com or dev-team@test.org for support.",
            replacement: "$1 at $2"
        },
        {
            pattern: "(\\d{4})-(\\d{2})-(\\d{2})",
            testString: "Release dates: 2026-04-02, 2025-12-18, and 2024-07-09.",
            replacement: "$3/$2/$1"
        },
        {
            pattern: "\\b([A-Z][a-z]+)\\s+([A-Z][a-z]+)\\b",
            testString: "Assigned to John Smith, Jane Miller, and Robert Brown.",
            replacement: "$2, $1"
        },
        {
            pattern: "\\b(item)-(\\d{3})\\b",
            testString: "Queued item-104, item-287, and item-931 for review.",
            replacement: "$1#$2"
        }
    ];

    bundle = {};
    if (formAction === "jwt" || formId === "jwtform") {
        bundle = {
            kind: "jwt",
            jwtSecret: sample.jwtSecret,
            jwtToken: sample.jwtToken,
            jwtPayload: sample.jwtPayload,
            jwtHeader: sample.jwtHeader
        };
    } else if (formAction === "keypair_sign_verify") {
        bundle = {
            kind: "keypair_sign_verify",
            keypairMessage: sample.signMessage,
            keypairPrivatePem: sample.privatePem,
            keypairPublicPem: sample.publicPem,
            keypairSignatureB64: sample.signatureB64
        };
    } else if (formAction === "ssh_key_verify") {
        bundle = {
            kind: "ssh_key_verify",
            verifyPublicPem: sample.publicPem,
            verifyPublicOpenSsh: sample.opensshPublic + " random-check@" + randomStr(6).toLowerCase(),
            verifyPrivatePem: sample.privatePem
        };
    } else if (formAction === "pem_openssh_convert") {
        bundle = {
            kind: "pem_openssh_convert",
            publicPem: sample.publicPem,
            opensshPublic: sample.opensshPublic + " generated-by-phprand",
            sshComment: "generated-by-phprand-" + randomStr(4).toLowerCase()
        };
    } else if (formId === "range2cidr") {
        const a = randomInt(10, 172);
        const b = randomInt(0, 255);
        const c = randomInt(0, 255);
        bundle = {
            kind: "range2cidr",
            startIp: a + "." + b + "." + c + ".0",
            endIp: a + "." + b + "." + c + ".255"
        };
    } else if (formId === "subnetmask") {
        const a = randomInt(10, 172);
        const b = randomInt(0, 255);
        const c = randomInt(0, 255);
        const masks = ['255.255.255.0', '255.255.255.128', '255.255.255.192', '255.255.255.224',
                      '255.255.0.0', '255.255.128.0', '255.255.192.0', '255.0.0.0'];
        bundle = {
            kind: "subnetmask",
            ip: a + "." + b + "." + c + "." + randomInt(2, 253),
            subnet: masks[randomInt(0, masks.length - 1)]
        };
    } else if (formAction === "numgen" || formId === "numgen") {
        const from = randomInt(1, 500);
        const to = randomInt(from + 1, from + 1000);
        const minDigits = randomInt(1, 4);
        const maxDigits = randomInt(minDigits, 8);
        bundle = {
            kind: "numgen",
            from: String(from),
            to: String(to),
            minDigits: String(minDigits),
            maxDigits: String(maxDigits),
            fixedDigits: String(randomInt(minDigits, maxDigits)),
            qty: String(randomInt(1, 32)),
            seed: randomStr(12)
        };
    } else if (formAction === "regex" || formId === "regexform") {
        const regexSample = randomPick(regexScenarios);
        bundle = {
            kind: "regex",
            regexPattern: regexSample.pattern,
            regexTestString: regexSample.testString,
            regexReplacement: regexSample.replacement
        };
    } else if (formAction === "crontab" || formId === "crontabform") {
        const cronSample = randomPickAvoidRepeatFromForm($form, CRONTAB_RANDOM_SCENARIOS, "crontabScenario");
        bundle = {
            kind: "crontab",
            cronExpression: cronSample.expression,
            cronTimezone: cronSample.timezone
        };
    } else if (formAction === "relative_time" || formId === "relativetimeform") {
        const rtSample = randomPickAvoidRepeatFromForm($form, RELATIVE_TIME_RANDOM_SCENARIOS, "relativeTimeScenario");
        bundle = {
            kind: "relative_time",
            relativeMode: rtSample.mode,
            relativeInstant: rtSample.instant,
            relativeExpression: rtSample.expression,
            relativeFrom: rtSample.from,
            relativeTo: rtSample.to
        };
    } else if (formAction === "shellcheck" || formId === "shellcheckform") {
        const shellcheckSample = randomPickAvoidRepeatFromForm($form, SHELLCHECK_RANDOM_SCENARIOS, "shellcheckScenario");
        bundle = {
            kind: "shellcheck",
            shellcheckFilename: shellcheckSample.filename,
            shellcheckShell: shellcheckSample.shell,
            shellcheckScript: shellcheckSample.script
        };
    } else if (formAction === "syntax_validate" || formId === "syntaxvalidateform") {
        const svSample = randomPickAvoidRepeatFromForm($form, SYNTAX_VALIDATE_SCENARIOS, "syntaxValidateScenario");
        if (svSample) {
            bundle = {
                kind: "syntax_validate",
                syntaxValidateKind: svSample.kind,
                syntaxValidateInput: svSample.content
            };
        }
    }

    $form.data("randomDataBundle", bundle);
    return bundle;
}

/* ===================================================================== */
/*                    FUNCTION: generateRandomData                       */
/* ===================================================================== */
/**
 * Generate contextually appropriate random data for input fields
 *
 * Detects the form/module context and generates relevant sample data:
 * - Calculator: Math expressions (e.g., "25+8*3")
 * - Networking: IP addresses, CIDR notations, domain names
 * - Hashing/Encoding: Text, JSON, code snippets
 * - String tools: Short lorem ipsum (2–3 sentences for generic textareas), emails
 * And many more context-specific generators
 *
 * @param {string} type - Input type ('text', 'textarea', 'number', etc.)
 * @param {string} placeholder - Input placeholder text for context detection
 * @param {jQuery|string} $input - The input element or container form for additional context
 * @returns {string} Randomly generated data appropriate for the context
 */
function generateRandomData(type, placeholder = '', $input = null) {
    const randomStr = (len) => {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let result = '';
        for (let i = 0; i < len; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return result;
    };

    const randomInt = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;

    const randomText = (sentences = 3, wordMin = 8, wordMax = 15) => {
        // Shared with the Placeholder Data tool: includes/data/lorem_words.txt via index.php
        const words = (Array.isArray(window.RAND_LOREM_WORDS) && window.RAND_LOREM_WORDS.length)
            ? window.RAND_LOREM_WORDS
            : ['lorem', 'ipsum', 'dolor', 'sit', 'amet'];
        let result = [];
        for (let i = 0; i < sentences; i++) {
            let sentence = [];
            const wordCount = randomInt(wordMin, wordMax);
            for (let j = 0; j < wordCount; j++) {
                sentence.push(words[randomInt(0, words.length - 1)]);
            }
            result.push(sentence.join(' ').charAt(0).toUpperCase() + sentence.join(' ').slice(1) + '.');
        }
        return result.join(' ');
    };

    const randomCode = () => {
        const codeSnippets = [
            'function hello() {\n  console.log("Hello, World!");\n  return true;\n}',
            'const data = {\n  id: ' + randomInt(1, 1000) + ',\n  name: "' + randomStr(8) + '",\n  active: true\n};',
            'for (let i = 0; i < 10; i++) {\n  console.log(i);\n}',
            'if (condition) {\n  doSomething();\n} else {\n  doSomethingElse();\n}'
        ];
        return codeSnippets[randomInt(0, codeSnippets.length - 1)];
    };

    const randomEmail = () => {
        const domains = ['example.com', 'test.com', 'sample.org', 'demo.net'];
        return randomStr(8).toLowerCase() + '@' + domains[randomInt(0, domains.length - 1)];
    };

    const randomUrl = () => {
        const protocols = ['http', 'https'];
        const domains = ['example.com', 'test.org', 'sample.net', 'demo.io'];
        return protocols[randomInt(0, 1)] + '://' + domains[randomInt(0, domains.length - 1)] + '/' + randomStr(6).toLowerCase();
    };

    const randomIP = () => {
        return randomInt(1, 255) + '.' + randomInt(0, 255) + '.' + randomInt(0, 255) + '.' + randomInt(1, 254);
    };

    const randomIPv6 = () => {
        const hex = '0123456789abcdef';
        let result = '';
        for (let i = 0; i < 8; i++) {
            if (i > 0) result += ':';
            for (let j = 0; j < 4; j++) {
                result += hex.charAt(randomInt(0, 15));
            }
        }
        return result;
    };

    const randomHex = () => {
        const hex = '0123456789abcdef';
        let result = '';
        for (let i = 0; i < 32; i++) {
            result += hex.charAt(randomInt(0, 15));
        }
        return result;
    };

    const randomBase64 = () => {
        return btoa(randomStr(24));
    };

    const randomJSON = () => {
        return JSON.stringify({
            id: randomInt(1, 1000),
            name: randomStr(10),
            email: randomEmail(),
            active: Math.random() > 0.5,
            timestamp: new Date().toISOString()
        }, null, 2);
    };

    const randomCalculation = () => {
        const operations = ['+', '-', '*', '/'];
        const nums = [randomInt(1, 100), randomInt(1, 100), randomInt(1, 100)];
        const ops = [operations[randomInt(0, 3)], operations[randomInt(0, 3)]];
        return `${nums[0]}${ops[0]}${nums[1]}${ops[1]}${nums[2]}`;
    };

    const randomCIDR = () => {
        return randomInt(10, 172) + '.' + randomInt(0, 255) + '.' + randomInt(0, 255) + '.0/' + randomInt(16, 30);
    };

    const randomIPRange = () => {
        const start = randomInt(10, 172) + '.' + randomInt(0, 255) + '.' + randomInt(0, 255) + '.' + randomInt(1, 200);
        const end = randomInt(10, 172) + '.' + randomInt(0, 255) + '.' + randomInt(0, 255) + '.' + randomInt(200, 254);
        return start + ' to ' + end;
    };

    const randomSubnetMask = () => {
        const masks = ['255.255.255.0', '255.255.255.128', '255.255.255.192', '255.255.255.224', 
                      '255.255.0.0', '255.255.128.0', '255.255.192.0', '255.0.0.0'];
        return masks[randomInt(0, masks.length - 1)];
    };

    const randomDomain = () => {
        const domains = ['example.com', 'test.org', 'sample.net', 'demo.io', 'localhost', 'google.com'];
        return domains[randomInt(0, domains.length - 1)];
    };

    const randomYAML = () => {
        return 'name: ' + randomStr(8) + '\nversion: 1.0.0\nauthor: ' + randomStr(6) + '\ndescription: Sample configuration';
    };

    const randomXML = () => {
        return '<?xml version="1.0" encoding="UTF-8"?>\n<root>\n  <item id="' + randomInt(1, 100) + '">' + randomStr(8) + '</item>\n</root>';
    };

    // Detect form context via $input element
    let formAction = '';
    let formId = '';
    let inputName = '';
    let inputId = '';
    let $form = null;
    if ($input && $input.length) {
        $form = $input.closest('form');
        if ($form.length) {
            formAction = ($form.attr('data-action') || '').toLowerCase();
            formId = ($form.attr('id') || '').toLowerCase();
        }
        inputName = ($input.attr("name") || "").toLowerCase();
        inputId = ($input.attr("id") || "").toLowerCase();
    }
    if ($form && $form.length) {
        if (formAction === "shellcheck" || formId === "shellcheckform") {
            if (inputName === "shellcheck_script" || inputName === "shellcheck_filename") {
                const sample = randomPickAvoidRepeatFromForm($form, SHELLCHECK_RANDOM_SCENARIOS, "shellcheckScenario");
                if (sample) {
                    return inputName === "shellcheck_script" ? sample.script : sample.filename;
                }
            }
        }
        if (formAction === "crontab" || formId === "crontabform") {
            if (inputName === "cron_expression" || inputName === "cron_timezone") {
                const sample = randomPickAvoidRepeatFromForm($form, CRONTAB_RANDOM_SCENARIOS, "crontabScenario");
                if (sample) {
                    return inputName === "cron_expression" ? sample.expression : sample.timezone;
                }
            }
        }
        if (formAction === "relative_time" || formId === "relativetimeform") {
            const sample = randomPickAvoidRepeatFromForm($form, RELATIVE_TIME_RANDOM_SCENARIOS, "relativeTimeScenario");
            if (sample) {
                $form.find("#relativeMode").val(sample.mode);
                $form.find('input[name="relative_input_style"][value="expression"]').prop("checked", true);
                initRelativeTimeUi($form);
                if (sample.instant) {
                    $form.find("#relativeInstant").val(sample.instant);
                }
                if (sample.expression) {
                    $form.find("#relativeExpression").val(sample.expression);
                }
                if (sample.from) {
                    $form.find("#relativeFrom").val(sample.from);
                }
                if (sample.to) {
                    $form.find("#relativeTo").val(sample.to);
                }
                if (inputName === "relative_instant") {
                    return sample.instant || "";
                }
                if (inputName === "relative_expression") {
                    return sample.expression || "";
                }
                if (inputName === "relative_from") {
                    return sample.from || "";
                }
                if (inputName === "relative_to") {
                    return sample.to || "";
                }
                return sample.expression || sample.instant || sample.from || sample.to || "";
            }
        }
        if (formAction === "syntax_validate" || formId === "syntaxvalidateform") {
            if (inputName === "syntax_validate_kind") {
                const picked = randomPickAvoidRepeatFromForm($form, SYNTAX_VALIDATE_KIND_OPTIONS, "syntaxValidateKindOnly");
                return picked ? picked.kind : "json";
            }
            if (inputName === "syntax_validate_input") {
                const kind = String($form.find("[name='syntax_validate_kind']").val() || "json").toLowerCase();
                const pool = SYNTAX_VALIDATE_SCENARIOS.filter((s) => s.kind === kind);
                const usePool = pool.length > 0 ? pool : SYNTAX_VALIDATE_SCENARIOS;
                const sample = randomPickAvoidRepeatFromForm($form, usePool, "syntaxValidateContent_" + kind);
                return sample ? sample.content : "";
            }
        }
    }
    const bundle = randomDataGetCompatibleFormBundle($form);
    // Strict compatibility generators for modules that require related fields.
    if (bundle && bundle.kind === "jwt") {
        if (inputName === "jwt_secret") return bundle.jwtSecret;
        if (inputName === "jwt_token") return bundle.jwtToken;
        if (inputName === "jwt_payload") return bundle.jwtPayload;
        if (inputName === "jwt_header") return bundle.jwtHeader;
    }

    if (bundle && bundle.kind === "keypair_sign_verify") {
        if (inputName === "keypair_message") return bundle.keypairMessage;
        if (inputName === "keypair_private_pem") return bundle.keypairPrivatePem;
        if (inputName === "keypair_public_pem") return bundle.keypairPublicPem;
        if (inputName === "keypair_signature_b64") return bundle.keypairSignatureB64;
        if (inputName === "keypair_private_passphrase") return "";
    }

    if (bundle && bundle.kind === "ssh_key_verify") {
        if (inputName === "verify_private_pem") return bundle.verifyPrivatePem;
        if (inputName === "verify_public_input") {
            const mode = String(($form.find("[name='verify_public_format']").val() || "auto")).toLowerCase();
            return mode === "pem" ? bundle.verifyPublicPem : bundle.verifyPublicOpenSsh;
        }
        if (inputName === "verify_private_passphrase") return "";
    }

    if (bundle && bundle.kind === "pem_openssh_convert") {
        if (inputName === "public_pem") return bundle.publicPem;
        if (inputName === "openssh_public") return bundle.opensshPublic;
        if (inputName === "ssh_comment") return bundle.sshComment;
    }

    if (bundle && bundle.kind === "range2cidr") {
        if (inputName === "startip" || inputId.includes("start")) return bundle.startIp;
        if (inputName === "endip" || inputId.includes("end")) return bundle.endIp;
    }

    if (bundle && bundle.kind === "subnetmask") {
        if (inputName === "ip") {
            $form.find("#subnetInput").val(bundle.subnet).trigger("input");
            return bundle.ip;
        }
        if (inputName === "subnet") return bundle.subnet;
    }

    if (bundle && bundle.kind === "numgen") {
        if (inputName === "numgenfrom") return bundle.from;
        if (inputName === "numgento") return bundle.to;
        if (inputName === "numgenmindig") return bundle.minDigits;
        if (inputName === "numgenmaxdig") return bundle.maxDigits;
        if (inputName === "numgendigits") return bundle.fixedDigits;
        if (inputName === "numgenqty") return bundle.qty;
        if (inputName === "numgenseed") return bundle.seed;
    }

    if (bundle && bundle.kind === "regex") {
        if (inputName === "pattern") return bundle.regexPattern;
        if (inputName === "teststring") return bundle.regexTestString;
        if (inputName === "replacement") return bundle.regexReplacement;
    }

    if (bundle && bundle.kind === "syntax_validate") {
        if (inputName === "syntax_validate_input") return bundle.syntaxValidateInput;
    }

    // Detect what type of data to generate based on context
    const placeholderLower = placeholder.toLowerCase();
    const typeLower = type.toLowerCase();

    // =====================================================================
    // CONTEXT-AWARE DETECTION BY FORM/MODULE
    // =====================================================================

    if (formAction === "logo_generate" || formId === "logogeneratorform") {
        if (type === "textarea" && inputName === "logo_text") {
            const brands = [
                "Acme Co", "Northwind", "Harbor Labs", "Atlas Works", "Rand Studio",
                "Cedar & Co.", "Pixel Foundry", "Blue Oak", "Signal Nine", "Kestrel"
            ];
            const pick = brands[randomInt(0, brands.length - 1)];
            return pick + (Math.random() > 0.45 ? "\n" + randomText(randomInt(1, 2), 3, 8) : "");
        }
    }

    // OpenSSL encryption module - generate hex strings for IV and key
    if (formAction === 'openssl' || formId === 'openssl') {
        const inputName = $input ? $input.attr('name') : '';
        if (inputName === 'iv' || inputName === 'key') {
            return randomHex();
        }
    }

    // Calculator module - generate math expressions
    if (formAction === 'calc' || formId === 'calc' || placeholderLower.includes('calculation')) {
        return randomCalculation();
    }

    // Networking/IP tools
    if (formAction === 'ip' || formId.includes('ip') || formId.includes('dns') || formId.includes('cidr') || formId.includes('subnet')) {
        // CIDR to Range
        if (formId.includes('cidr2range')) {
            return randomCIDR();
        }
        // Range to CIDR
        if (formId.includes('range2cidr')) {
            // For range2cidr, alternate between start and end IP fields
            const inputName = $input ? $input.attr('name') : '';
            if (inputName.includes('end') || inputName.includes('to')) {
                return randomInt(10, 172) + '.' + randomInt(0, 255) + '.' + randomInt(0, 255) + '.' + randomInt(200, 254);
            }
            return randomInt(10, 172) + '.' + randomInt(0, 255) + '.' + randomInt(0, 255) + '.' + randomInt(1, 100);
        }
        // Subnet calculator
        if (formId.includes('subnet')) {
            const inputName = $input ? $input.attr('name') : '';
            if (inputName.includes('subnet')) {
                return randomSubnetMask();
            }
            return randomIP();
        }
        // DNS lookup
        if (formId.includes('dns')) {
            return Math.random() > 0.5 ? randomDomain() : randomIP();
        }
        // IP/Hex converter
        if (formId.includes('iphex')) {
            const inputName = $input ? $input.attr('name') : '';
            if (inputName === 'iphex') {
                return Math.random() > 0.5 ? randomIP() : randomHex();
            }
        }
        // Default for IP context
        return randomIP();
    }

    // Serialization — sample matches selected output format (JSON / YAML / XML)
    if (formAction === "serialization" || formId === "serializationform") {
        if (inputName === "input" || inputId === "serializationinput") {
            const t = String(($form && $form.find("[name='type']").val()) || "JSON").toUpperCase();
            if (t === "YAML") {
                return randomYAML();
            }
            if (t === "XML") {
                return randomXML();
            }
            return randomJSON();
        }
    }

    // Base/Encoding conversion
    if (formAction === 'base' || formId === 'base') {
        return randomStr(20);
    }

    // Diff viewer - generate multi-line text
    if (formAction === 'diff' || formId === 'diff') {
        const inputName = $input ? $input.attr('name') : '';
        if (inputName.includes('old') || inputName === 'diff1') {
            return randomText(3) + '\n' + randomText(2) + '\nOriginal line that stays';
        }
        if (inputName.includes('new') || inputName === 'diff2') {
            return randomText(3) + '\n' + randomText(2) + '\nModified line that changes';
        }
        return randomText(4);
    }

    // =====================================================================
    // PLACEHOLDER-BASED DETECTION (Fallback)
    // =====================================================================

    if (typeLower === 'number') {
        if ($input && $input.length) {
            const minAttr = $input.attr("min");
            const maxAttr = $input.attr("max");
            const hasMin = minAttr !== undefined && minAttr !== "";
            const hasMax = maxAttr !== undefined && maxAttr !== "";
            if (hasMin || hasMax) {
                const min = hasMin ? parseInt(minAttr, 10) : 0;
                const max = hasMax ? parseInt(maxAttr, 10) : (min + 1000);
                const safeMax = max >= min ? max : min;
                return randomInt(min, safeMax).toString();
            }
        }
        return randomInt(1, 1000).toString();
    }

    if (placeholderLower.includes('email')) {
        return randomEmail();
    }

    if (placeholderLower.includes('calculation')) {
        return randomCalculation();
    }

    if (placeholderLower.includes('url') || placeholderLower.includes('link')) {
        return randomUrl();
    }

    /* Avoid "multiple" → false positive on substring "ip" (e.g. logo generator textarea). */
    const looksLikeIpPlaceholder = /\bipv6\b/.test(placeholderLower)
        || /\bipv4\b/.test(placeholderLower)
        || /\b(ip\s+address|ip-address|host\s*ip|enter\s+ip)\b/.test(placeholderLower)
        || /(^|[^a-z0-9])ip([-:\s/]|$)/.test(placeholderLower);
    if (looksLikeIpPlaceholder) {
        if (placeholderLower.includes('ipv6')) {
            return randomIPv6();
        }
        return randomIP();
    }

    if (placeholderLower.includes('cidr') || placeholderLower.includes('subnet')) {
        if (placeholderLower.includes('range')) {
            return randomCIDR();
        }
        return randomSubnetMask();
    }

    if (placeholderLower.includes('hex') || placeholderLower.includes('hash')) {
        return randomHex();
    }

    if (placeholderLower.includes('base64') || placeholderLower.includes('encoded')) {
        return randomBase64();
    }

    if (placeholderLower.includes('json')) {
        return randomJSON();
    }

    if (placeholderLower.includes('yaml')) {
        return randomYAML();
    }

    if (placeholderLower.includes('xml')) {
        return randomXML();
    }

    if (placeholderLower.includes('code')) {
        return randomCode();
    }

    if (placeholderLower.includes('domain')) {
        return randomDomain();
    }

    // For textareas or text inputs, generate appropriate content
    if (type === 'textarea') {
        if (placeholderLower.includes('yaml')) {
            return randomYAML();
        }
        if (placeholderLower.includes('xml')) {
            return randomXML();
        }
        if (placeholderLower.includes('json')) {
            return randomJSON();
        }
        return randomText(randomInt(2, 3), 5, 10);
    }

    // Default for text inputs
    if (type === 'text') {
        return randomStr(12);
    }

    // Fallback
    return randomStr(16);
}

/* ===================================================================== */
/*                   FUNCTION: createRandomDataButton                    */
/* ===================================================================== */
function createRandomDataButton($input, options = {}) {
    const title = options.title || 'Generate random data';
    const alignSelf = options.alignSelf || ($input.is('textarea') ? 'flex-start' : 'center');
    const height = options.height || ($input.is('textarea') ? 'auto' : 'fit-content');

    const $btn = $('<button>', {
        type: 'button',
        class: 'btn btn-sm ' + btnClass('secondary') + ' random-data-btn',
        title: title,
        html: '<i class="icon-shuffle"></i>',
        css: {
            'flex-shrink': '0',
            'height': height,
            'align-self': alignSelf
        }
    });

    $btn.on('click', function() {
        const $form = $input.closest('form');
        const formAction = (($form.attr('data-action') || '') + '').toLowerCase();
        const inputType = $input.is('textarea')
            ? 'textarea'
            : ($input.is('select') ? 'select' : (window.randNumber.isManaged($input[0]) ? 'number' : $input.attr('type')));
        const placeholder = $input.attr('placeholder') || '';
        const randomData = generateRandomData(inputType, placeholder, $input);
        $input.val(randomData).trigger('change').trigger('input');
        if (formAction === 'crontab') {
            const inputName = ($input.attr('name') || '').toLowerCase();
            if (inputName === 'cron_timezone') {
                const det = document.getElementById('crontabMoreDetails');
                if (det) {
                    det.open = true;
                }
            }
        }

        const originalHtml = $btn.html();
        const colorClass = btnClass('secondary');
        $btn.html('<i class="icon-check"></i>').addClass('btn-success').removeClass(colorClass);
        setTimeout(() => {
            $btn.html(originalHtml).removeClass('btn-success').addClass(colorClass);
        }, 1000);
    });

    return $btn;
}

/* ===================================================================== */
/*                   FUNCTION: addRandomDataButtons                      */
/* ===================================================================== */
function addRandomDataButtons($root = null) {
    const $scope = ($root && $root.length) ? $root : $(document);

    // Shared shuffle for a multi-field block (e.g. subnet IP + mask)
    $scope.find('[data-shared-random]').each(function() {
        const $block = $(this);
        if ($block.parent().hasClass('input-with-random-btn') || $block.next('.random-data-btn').length) {
            return;
        }
        const targetSel = String($block.attr('data-shared-random') || '').trim();
        const $input = targetSel ? $block.find(targetSel).first() : $();
        if (!$input.length) {
            return;
        }
        $block.wrap('<div class="input-with-random-btn"></div>');
        const title = $block.attr('data-shared-random-title') || 'Generate random data';
        $block.after(createRandomDataButton($input, { title: title, alignSelf: 'center' }));
    });

    // Find all text inputs, number inputs, and textareas that don't already have a random button
    const selectors = [
        'input[type="text"]:not([readonly]):not([disabled])',
        'input[type="number"]:not([readonly]):not([disabled])',
        'textarea:not([readonly]):not([disabled])',
        '#syntaxValidateKind:not([disabled])',
        '#crontabTimezone:not([disabled])'
    ];

    $scope.find(selectors.join(',')).each(function() {
        const $input = $(this);
        // Wheel rows are .input-group flex rows: keep their button inline next to the item text
        const isWheelItemInput = $input.closest('.wheelitem').length > 0;
        if (isWheelItemInput && (!$input.hasClass('wheelitem-input') || $input.siblings('.random-data-btn').length > 0)) {
            return;
        }
        const $inputGroup = isWheelItemInput ? $() : $input.closest('.input-group');
        const wrapTargetIsGroup = $inputGroup.length > 0;

        // Skip if already has a random button
        if ($input.parent().hasClass('input-with-random-btn')) {
            return;
        }
        if (wrapTargetIsGroup && $inputGroup.parent().hasClass('input-with-random-btn')) {
            return;
        }
        if ($input.closest('.input-with-random-btn').length > 0) {
            return;
        }

        // Skip certain inputs (checkboxes, hidden, etc.)
        const skipIds = ['enablebordercheckbox', 'enablefilterscheckbox', 'enabledebugcheckbox', 'subnetCidrPrefix'];
        if (skipIds.includes($input.attr('id'))) {
            return;
        }

        if ($input.is('[data-no-random-buttons]') || $input.closest('[data-no-random-buttons]').length > 0) {
            return;
        }

        // Skip inputs that are part of special controls
        if ($input.closest('.form-selectgroup').length > 0) {
            return;
        }

        const inputId = $input.attr('id') || 'input_' + Math.random().toString(36).substr(2, 9);
        if (!$input.attr('id')) {
            $input.attr('id', inputId);
        }

        // Wrap the input (or whole input-group) if not already wrapped
        if (!isWheelItemInput) {
            if (wrapTargetIsGroup) {
                if (!$inputGroup.parent().hasClass('input-with-random-btn')) {
                    $inputGroup.wrap('<div class="input-with-random-btn"></div>');
                }
            } else if (!$input.parent().hasClass('input-with-random-btn')) {
                $input.wrap('<div class="input-with-random-btn"></div>');
            }
        }

        let randomBtnTitle = 'Generate random data';
        if (($input.attr('id') || '') === 'syntaxValidateKind') {
            randomBtnTitle = 'Random language';
        }

        const $btn = createRandomDataButton($input, { title: randomBtnTitle });

        // Append button after input or after the input-group
        if (wrapTargetIsGroup) {
            $inputGroup.after($btn);
        } else {
            $input.after($btn);
        }
    });
}

/* ===================================================================== */
/*                      FUNCTION: checkDuplicateIds                       */
/* ===================================================================== */
function checkDuplicateIds() {
    const idCount = {};
    $('[id]').each(function() {
        const id = this.id;
        idCount[id] = (idCount[id] || 0) + 1;
    });

    const duplicates = Object.keys(idCount).filter(id => idCount[id] > 1);
    if (duplicates.length > 0) {
        console.warn('[duplicate-id-check] Duplicate IDs found:', duplicates);
    }
}