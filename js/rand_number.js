/**
 * Number formatting in the style chosen in the sidebar settings (randUiPrefs.numberFormat).
 * Loaded before rand.js; exposes window.randNumber.
 *
 * Results: <span class="rand-num" data-num="RAW"> (html() here, num_html() in PHP).
 * Inputs: type="number" fields with data-number-format="integer|decimal" are handed to
 * autoNumeric. $(input).val(), and so form.serialize(), still reads and writes raw numbers.
 */
(function () {
    const NBSP = "\u00a0";
    const STYLES = {
        "comma-dot": { group: ",", decimal: "." },
        "space-comma": { group: NBSP, decimal: "," },
        "dot-comma": { group: ".", decimal: "," },
        "off": { group: "", decimal: "." }
    };
    const PLAIN = /^([+-]?)(\d+)(?:\.(\d+))?$/;
    // autoNumeric's default limit is 10 trillion; fields check min/max themselves.
    const LIMIT = "9".repeat(40);

    /** Group and decimal characters, and the size of the groups left of the first one (2 for en-IN). */
    function separators() {
        const key = window.randUiPrefs ? window.randUiPrefs.read().numberFormat : "auto";
        if (STYLES[key]) {
            return Object.assign({ secondary: 3 }, STYLES[key]);
        }
        try {
            const parts = new Intl.NumberFormat(navigator.language, { numberingSystem: "latn" }).formatToParts(1234567890.5);
            const group = (parts.find(function(p) { return p.type === "group"; }) || { value: "" }).value;
            const decimal = (parts.find(function(p) { return p.type === "decimal"; }) || { value: "." }).value;
            const ints = parts.filter(function(p) { return p.type === "integer"; });
            return { group: group, decimal: decimal, secondary: ints.length > 2 ? ints[ints.length - 2].value.length : 3 };
        } catch (e) {
            return Object.assign({ secondary: 3 }, STYLES["comma-dot"]);
        }
    }

    /** Works on the digit string, so long numbers keep every digit. Other text is returned unchanged. */
    function format(raw, sep) {
        const text = String(raw);
        const m = PLAIN.exec(text);
        if (!m) {
            return text;
        }
        sep = sep || separators();
        let int = m[2];
        if (sep.group && int.length > 3) {
            const head = int.slice(0, -3).replace(new RegExp("\\B(?=(\\d{" + sep.secondary + "})+$)", "g"), sep.group);
            int = head + sep.group + int.slice(-3);
        }
        return m[1] + int + (m[3] ? sep.decimal + m[3] : "");
    }

    function escapeHtml(text) {
        return String(text).replace(/[&<>"']/g, function(c) { return "&#" + c.charCodeAt(0) + ";"; });
    }

    function html(raw) {
        return '<span class="rand-num" data-num="' + escapeHtml(raw) + '">' + escapeHtml(format(raw)) + "</span>";
    }

    /** Text of an element with formatted numbers as raw digits: what Copy and "Use as input" use. */
    function rawText(el) {
        if (!el.querySelector("[data-num]")) {
            return el.textContent || "";
        }
        const clone = el.cloneNode(true);
        clone.querySelectorAll("[data-num]").forEach(function(n) { n.textContent = n.dataset.num; });
        return clone.textContent || "";
    }

    function managed(el) {
        return el.randNumeric || null;
    }

    function inputOptions(sep) {
        return {
            digitGroupSeparator: sep.group,
            decimalCharacter: sep.decimal,
            decimalCharacterAlternative: sep.decimal === "," && sep.group !== "." ? "." : null,
            digitalGroupSpacing: String(sep.secondary)
        };
    }

    /** min/max only work on type="number", so report them the same way here. */
    function checkLimits(el) {
        const raw = managed(el).getNumericString();
        const value = parseFloat(raw);
        const min = parseFloat(el.getAttribute("min"));
        const max = parseFloat(el.getAttribute("max"));
        let message = "";
        if (!isNaN(value) && value < min) {
            message = "Value must be greater than or equal to " + format(min) + ".";
        } else if (!isNaN(value) && value > max) {
            message = "Value must be less than or equal to " + format(max) + ".";
        }
        el.setCustomValidity(message);
    }

    /**
     * autoNumeric follows key presses. Text that arrives without them (phone keyboards,
     * dictation, autofill) would be lost, so take it over here. No-op after normal typing.
     */
    function syncTypedText(el) {
        const sep = separators();
        let text = el.value.replace(/\s/g, "");
        if (sep.group) {
            text = text.split(sep.group).join("");
        }
        text = text.replace(sep.decimal, ".");
        const m = PLAIN.exec(text);
        if (text !== "" && !m) {
            return; // unfinished, e.g. "-" or "12."
        }
        if (m && el.dataset.numberFormat !== "decimal") {
            text = m[1] + m[2];
        }
        const raw = managed(el).getNumericString() || "";
        if (text === raw || (text !== "" && raw !== "" && Number(text) === Number(raw))) {
            return;
        }
        const after = el.value.length - el.selectionEnd;
        managed(el).set(text === "" ? null : text);
        const caret = Math.max(0, el.value.length - after);
        el.setSelectionRange(caret, caret);
    }

    /** Without autoNumeric (CDN blocked) the fields stay native number inputs. */
    function initInputs(scope) {
        if (typeof window.AutoNumeric !== "function") {
            return;
        }
        const sep = separators();
        $(scope).find("input[type='number'][data-number-format]").each(function() {
            const el = this;
            const raw = el.value;
            const decimals = el.dataset.numberFormat === "decimal" ? 10 : 0;
            const min = parseFloat(el.getAttribute("min"));
            const step = parseFloat(el.getAttribute("step"));
            el.type = "text";
            el.inputMode = min >= 0 ? (decimals ? "decimal" : "numeric") : "text";
            el.autocomplete = "off";
            el.value = "";
            try {
                el.randNumeric = new window.AutoNumeric(el, raw === "" ? null : raw, Object.assign(inputOptions(sep), {
                    decimalPlaces: decimals,
                    allowDecimalPadding: false,
                    minimumValue: min >= 0 ? "0" : "-" + LIMIT,
                    maximumValue: LIMIT,
                    emptyInputBehavior: "null",
                    modifyValueOnWheel: false,
                    upDownStep: String(step > 0 ? step : 1),
                    selectOnFocus: false,
                    onInvalidPaste: "ignore",
                    showWarnings: false
                }));
            } catch (e) {
                console.warn("[randNumber] Keeping a native number input:", e);
                el.type = "number";
                el.value = raw;
                return;
            }
            el.addEventListener("autoNumeric:rawValueModified", function() { checkLimits(el); });
            el.addEventListener("input", function() { syncTypedText(el); });
            checkLimits(el);
        });
    }

    /** Re-render results and inputs, e.g. after the setting changed. */
    function refresh(scope) {
        const sep = separators();
        $(scope).find("[data-num]").addBack("[data-num]").each(function() {
            this.textContent = format(this.dataset.num, sep);
        });
        $(scope).find("input[data-number-format]").each(function() {
            if (managed(this)) {
                managed(this).update(inputOptions(sep));
                checkLimits(this);
            }
        });
    }

    $.valHooks.text = {
        get: function(el) {
            return managed(el) ? managed(el).getNumericString() || "" : undefined;
        },
        set: function(el, value) {
            if (!managed(el)) {
                return undefined;
            }
            managed(el).set(PLAIN.test(value) ? value : null);
            return true;
        }
    };

    window.randNumber = {
        format: format,
        html: html,
        rawText: rawText,
        initInputs: initInputs,
        refresh: refresh,
        isManaged: function(el) { return !!managed(el); }
    };
})();
