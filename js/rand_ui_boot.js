/**
 * Applies saved UI preferences before the rest of the page renders.
 * Loaded synchronously at the top of <body>; exposes window.randUiPrefs for rand.js.
 */
(function () {
    var KEY = "randUiPrefs";
    var DEFAULTS = { theme: "dark", uiScale: 0.92, spaceScale: 1, sound: true, numberFormat: "auto" };
    var SCALE_OPTIONS = [0.8, 0.85, 0.92, 1, 1.08, 1.16];
    var SPACE_SCALE_OPTIONS = [0.85, 0.95, 1, 1.1, 1.2];
    var NUMBER_FORMATS = ["auto", "comma-dot", "space-comma", "dot-comma", "off"]; // styles: js/rand_number.js

    function snapScale(s) {
        var best = SCALE_OPTIONS[0];
        for (var i = 0; i < SCALE_OPTIONS.length; i++) {
            if (Math.abs(SCALE_OPTIONS[i] - s) < Math.abs(best - s)) {
                best = SCALE_OPTIONS[i];
            }
        }
        return Math.max(0.75, Math.min(1.25, best));
    }

    function snapSpaceScale(s) {
        var best = SPACE_SCALE_OPTIONS[0];
        for (var i = 0; i < SPACE_SCALE_OPTIONS.length; i++) {
            if (Math.abs(SPACE_SCALE_OPTIONS[i] - s) < Math.abs(best - s)) {
                best = SPACE_SCALE_OPTIONS[i];
            }
        }
        return Math.max(0.8, Math.min(1.25, best));
    }

    function validNumberFormat(f) {
        return NUMBER_FORMATS.indexOf(f) === -1 ? DEFAULTS.numberFormat : f;
    }

    function readPrefs() {
        try {
            var p = JSON.parse(localStorage.getItem(KEY) || "{}");
            if (p.theme !== "light") {
                p.theme = "dark";
            }
            var s = parseFloat(p.uiScale, 10);
            if (isNaN(s)) {
                s = DEFAULTS.uiScale;
            }
            p.uiScale = snapScale(s);
            var ss = parseFloat(p.spaceScale, 10);
            if (isNaN(ss)) {
                ss = DEFAULTS.spaceScale;
            }
            p.spaceScale = snapSpaceScale(ss);
            p.sound = p.sound !== false;
            p.numberFormat = validNumberFormat(p.numberFormat);
            return p;
        } catch (e) {
            return { theme: DEFAULTS.theme, uiScale: DEFAULTS.uiScale, spaceScale: DEFAULTS.spaceScale, sound: DEFAULTS.sound, numberFormat: DEFAULTS.numberFormat };
        }
    }

    function apply(p) {
        p = p || readPrefs();
        var doc = document.documentElement;
        doc.setAttribute("data-bs-theme", p.theme);
        doc.style.fontSize = (p.uiScale * 100) + "%";
        doc.style.setProperty("--rand-space-scale", String(p.spaceScale));
        if (document.body) {
            document.body.classList.remove("theme-dark", "theme-light");
            document.body.classList.add(p.theme === "light" ? "theme-light" : "theme-dark");
        }
    }

    function save(p) {
        p.theme = p.theme === "light" ? "light" : "dark";
        var s = parseFloat(p.uiScale, 10);
        p.uiScale = snapScale(isNaN(s) ? DEFAULTS.uiScale : s);
        var ss = parseFloat(p.spaceScale, 10);
        p.spaceScale = snapSpaceScale(isNaN(ss) ? DEFAULTS.spaceScale : ss);
        p.sound = p.sound !== false;
        p.numberFormat = validNumberFormat(p.numberFormat);
        localStorage.setItem(KEY, JSON.stringify(p));
        apply(p);
    }

    window.randUiPrefs = {
        KEY: KEY,
        DEFAULTS: DEFAULTS,
        SCALE_OPTIONS: SCALE_OPTIONS.slice(),
        SPACE_SCALE_OPTIONS: SPACE_SCALE_OPTIONS.slice(),
        read: readPrefs,
        apply: apply,
        save: save
    };

    apply(readPrefs());
})();
