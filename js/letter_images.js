/**
 * Text to Letter Images (modules/letter_images.php): turns text or Markdown into HTML
 * where every letter is a PNG. Loaded on demand by loadModule() in js/rand.js.
 */
(function() {
    "use strict";

    // Every letter becomes an <img>, so long texts would make the page crawl.
    const MAX_LETTERS = 5000;
    const RENDER_DELAY_MS = 400;

    // Glyph box in em: the image is taller and wider than the letter so accents, descenders
    // and slanted letters are not cut off. GLYPH_CSS undoes the extra room again.
    const BOX_HEIGHT = 1.5;
    const BASELINE = 1.1;
    const SIDE_PAD = 0.2;
    const GLYPH_CSS = "img.l{height:" + BOX_HEIGHT + "em;width:auto;margin:0 -" + SIDE_PAD + "em;vertical-align:-"
        + (BOX_HEIGHT - BASELINE).toFixed(1) + "em}";

    // Files in fonts/, as [regular, bold, italic, bold italic]. Missing italics are slanted by the browser.
    const FONT_FILES = {
        Ubuntu: ["Ubuntu-R", "Ubuntu-B", "Ubuntu-RI", "Ubuntu-BI"],
        DejaVuSans: ["DejaVuSans", "DejaVuSans-Bold"],
        DejaVuSerif: ["DejaVuSerif", "DejaVuSerif-Bold"],
        JuliaMono: ["JuliaMono-Regular", "JuliaMono-Bold", "JuliaMono-RegularItalic", "JuliaMono-BoldItalic"],
        UbuntuMono: ["UbuntuMono-R", "UbuntuMono-B", "UbuntuMono-RI", "UbuntuMono-BI"],
        MapleMono: ["MapleMono-Regular", "MapleMono-Bold", "MapleMono-Italic", "MapleMono-BoldItalic"]
    };
    const CODE_FONT = "UbuntuMono";

    const NAME_HINTS = {
        plain: "Files are named after their letter: a.png, upper_a.png, u002e.png (Unicode number for other characters).",
        letter: "Each distinct letter gets one random name. Small output, but the same letter always uses the same file, so the text can be worked out like a substitution cipher.",
        occurrence: "Every single letter gets its own file with a random name and slightly different pixels, so equal letters can't be matched by name or file hash. Larger output."
    };

    // Everything else is unwrapped (its text is kept), except DROP_TAGS, which go with their content.
    const KEEP_TAGS = new Set(("a b blockquote br caption code dd del details div dl dt em h1 h2 h3 h4 h5 h6 hr i img ins kbd li mark ol p pre "
        + "q s samp small span strike strong sub summary sup table tbody td tfoot th thead tr u ul var").split(" "));
    const DROP_TAGS = new Set(("audio base button canvas embed head iframe link math meta noscript object script select style svg "
        + "template textarea title video").split(" "));
    const KEEP_ATTRIBUTES = {
        a: ["href"],
        img: ["src", "width", "height"],
        ol: ["start"],
        td: ["align", "colspan", "rowspan"],
        th: ["align", "colspan", "rowspan"]
    };
    // Whitespace directly inside these is only source formatting.
    const STRUCTURE_TAGS = new Set("body blockquote details dl ol table tbody tfoot thead tr ul".split(" "));

    const loadedFaces = new Map();

    function loadFace(family, bold, italic) {
        const files = FONT_FILES[family];
        const hasItalic = italic && files.length > 2;
        const file = files[(bold ? 1 : 0) + (hasItalic ? 2 : 0)];
        if (!loadedFaces.has(file)) {
            const face = new FontFace("LetterImages " + family, "url(fonts/" + file + ".ttf)", {
                weight: bold ? "700" : "400",
                style: hasItalic ? "italic" : "normal"
            });
            document.fonts.add(face);
            const loading = face.load().catch(function() {
                loadedFaces.delete(file);
                document.fonts.delete(face);
                throw new Error("Could not load the font " + file + ".ttf.");
            });
            loadedFaces.set(file, loading);
        }
        return loadedFaces.get(file);
    }

    function splitGraphemes(text) {
        if (typeof Intl !== "undefined" && Intl.Segmenter) {
            return Array.from(new Intl.Segmenter().segment(text), function(part) { return part.segment; });
        }
        return Array.from(text);
    }

    function isSafeUrl(value, isImage) {
        try {
            const url = new URL(value, "https://relative.invalid/");
            return isImage
                ? /^https?:$/.test(url.protocol) || /^data:image\//i.test(url.href)
                : /^(https?|mailto|tel):$/.test(url.protocol);
        } catch (e) {
            return false;
        }
    }

    /** Reduce the parsed input to known tags and attributes, so nothing active or revealing is left. */
    function cleanNode(parent, obfuscate) {
        Array.from(parent.childNodes).forEach(function(node) {
            if (node.nodeType === Node.TEXT_NODE) {
                return;
            }
            const tag = node.nodeType === Node.ELEMENT_NODE ? node.localName : "";
            if (!tag || DROP_TAGS.has(tag)) {
                node.remove();
                return;
            }
            if (tag === "input") {
                // Markdown task lists
                const isCheckbox = node.getAttribute("type") === "checkbox";
                node.replaceWith(isCheckbox ? (node.hasAttribute("checked") ? "☑" : "☐") : "");
                return;
            }
            cleanNode(node, obfuscate);
            if (!KEEP_TAGS.has(tag)) {
                node.replaceWith(...node.childNodes);
                return;
            }
            const keep = (KEEP_ATTRIBUTES[tag] || []).concat(obfuscate ? [] : ["title", "alt"]);
            Array.from(node.attributes).forEach(function(attr) {
                const isUrl = attr.name === "href" || attr.name === "src";
                if (!keep.includes(attr.name) || (isUrl && !isSafeUrl(attr.value, tag === "img"))) {
                    node.removeAttribute(attr.name);
                }
            });
        });
    }

    function parseInput(source, format, obfuscate) {
        // A DOMParser document is inert: scripts don't run and images don't load.
        const doc = new DOMParser().parseFromString("", "text/html");
        if (format === "markdown") {
            doc.body.innerHTML = marked.parse(source);
            cleanNode(doc.body, obfuscate);
            doc.body.normalize();
        } else {
            const block = doc.createElement("div");
            block.className = "t";
            block.textContent = source;
            doc.body.appendChild(block);
        }
        return doc;
    }

    function styleFor(tag, style) {
        const next = Object.assign({}, style);
        if (/^(b|strong|th|dt|h[1-6])$/.test(tag)) { next.bold = true; }
        if (/^(i|em|var)$/.test(tag)) { next.italic = true; }
        if (/^(code|pre|kbd|samp)$/.test(tag)) { next.code = true; }
        if (/^(s|del|strike)$/.test(tag)) { next.strike = true; }
        if (/^(u|ins)$/.test(tag)) { next.underline = true; }
        if (tag === "a") { next.link = true; }
        if (tag === "pre") { next.pre = true; }
        return next;
    }

    /** Replace every letter in the document with an <img> and return those as [{ img, letter, style }]. */
    function replaceLetters(doc) {
        const letters = [];

        function replaceText(node, style) {
            const text = node.nodeValue;
            if (!text.trim() && STRUCTURE_TAGS.has(node.parentNode.localName)) {
                return;
            }
            const out = doc.createDocumentFragment();
            text.split(/(\s+)/).forEach(function(part) {
                if (!part) {
                    return;
                }
                // Lines never break between images on their own (white-space in the CSS); <wbr> marks where they may.
                if (!part.trim()) {
                    out.append(part);
                    if (!style.pre) {
                        out.append(doc.createElement("wbr"));
                    }
                    return;
                }
                const graphemes = splitGraphemes(part);
                graphemes.forEach(function(letter) {
                    const img = doc.createElement("img");
                    img.className = "l";
                    out.append(img);
                    if (!style.pre && graphemes.length > 24) {
                        out.append(doc.createElement("wbr"));
                    }
                    letters.push({ img: img, letter: letter, style: style });
                });
            });
            node.replaceWith(out);
        }

        function walk(parent, style) {
            Array.from(parent.childNodes).forEach(function(node) {
                if (node.nodeType === Node.TEXT_NODE) {
                    replaceText(node, style);
                } else {
                    walk(node, styleFor(node.localName, style));
                }
            });
        }

        walk(doc.body, {});
        return letters;
    }

    function styleSuffix(style) {
        return ["bold", "italic", "code", "link", "strike", "underline"]
            .filter(function(name) { return style[name]; })
            .map(function(name) { return "-" + name; })
            .join("");
    }

    function plainName(letter, style) {
        let base;
        if (/^[a-z0-9]$/.test(letter)) {
            base = letter;
        } else if (/^[A-Z]$/.test(letter)) {
            // A.png and a.png would be the same file on Windows and macOS.
            base = "upper_" + letter.toLowerCase();
        } else {
            base = "u" + Array.from(letter, function(ch) {
                return ch.codePointAt(0).toString(16).padStart(4, "0");
            }).join("_");
        }
        return base + styleSuffix(style);
    }

    function randomName() {
        return Array.from(crypto.getRandomValues(new Uint8Array(8)), function(byte) {
            return byte.toString(16).padStart(2, "0");
        }).join("");
    }

    function drawLetter(letter, style, options) {
        const em = options.em;
        const family = style.code ? CODE_FONT : options.font;
        const font = (style.italic ? "italic " : "") + (style.bold ? "700 " : "400 ") + em
            + "px \"LetterImages " + family + "\", " + (style.code ? "monospace" : "sans-serif");
        const canvas = document.createElement("canvas");
        const ctx = canvas.getContext("2d", { willReadFrequently: true });
        ctx.font = font;
        const pad = Math.round(SIDE_PAD * em);
        const advance = Math.max(1, Math.round(ctx.measureText(letter).width));
        canvas.width = advance + pad * 2;
        canvas.height = Math.round(BOX_HEIGHT * em);
        // Resizing the canvas resets its state.
        ctx.font = font;
        ctx.fillStyle = style.link ? options.linkColor : options.color;
        ctx.textBaseline = "alphabetic";
        const baseline = Math.round(BASELINE * em);
        ctx.fillText(letter, pad, baseline);
        const lineWidth = Math.max(1, Math.round(em / 16));
        if (style.strike) {
            ctx.fillRect(pad, baseline - Math.round(em * 0.28), advance, lineWidth);
        }
        if (style.underline) {
            ctx.fillRect(pad, baseline + Math.round(em * 0.12), advance, lineWidth);
        }
        return canvas;
    }

    /** Change the opacity of a few random pixels by an invisible amount, so the file differs. */
    function addNoise(ctx, original) {
        const image = new ImageData(new Uint8ClampedArray(original.data), original.width, original.height);
        crypto.getRandomValues(new Uint32Array(12)).forEach(function(random) {
            const alpha = (random % (image.width * image.height)) * 4 + 3;
            image.data[alpha] += image.data[alpha] > 127 ? -1 - (random >>> 30) : 1 + (random >>> 30);
        });
        ctx.putImageData(image, 0, 0);
    }

    function decodeDataUri(dataUri) {
        return Uint8Array.from(atob(dataUri.split(",")[1]), function(ch) { return ch.charCodeAt(0); });
    }

    function pageCss(options) {
        return [
            "body{margin:0;padding:1.5em;font:" + options.size + "px/1.6 sans-serif;color:" + options.color
                + (options.background ? ";background:" + options.background : "") + ";white-space:nowrap}",
            GLYPH_CSS,
            ".t,pre{white-space:pre}",
            "a,s,del,strike,u,ins{text-decoration:none}",
            "code,kbd,samp{font-size:.9em;background:rgba(128,128,128,.15);padding:.1em .3em;border-radius:.25em}",
            "pre{padding:1em;overflow:auto;background:rgba(128,128,128,.15);border-radius:.4em;font-size:1em}",
            "pre code{padding:0;background:none}",
            "blockquote{margin:1em 0;padding-left:1em;border-left:.25em solid rgba(128,128,128,.4)}",
            "table{border-collapse:collapse}",
            "th,td{border:1px solid rgba(128,128,128,.4);padding:.3em .7em}",
            "img:not(.l){max-width:100%}"
        ].join("\n");
    }

    function buildPage(doc, options) {
        return "<!DOCTYPE html>\n<html>\n<head>\n<meta charset=\"utf-8\">\n"
            + "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n<title>Document</title>\n<style>\n"
            + pageCss(options) + "\n</style>\n</head>\n<body>\n" + doc.body.innerHTML.trim() + "\n</body>\n</html>\n";
    }

    /**
     * Convert the input. Returns { letters, images: [{ name, bytes }], zipPage, singlePage },
     * or null when isStale() says a newer conversion has started.
     */
    async function convert(source, options, isStale) {
        const obfuscate = options.names !== "plain";
        const doc = parseInput(source, options.format, obfuscate);
        const letters = replaceLetters(doc);
        if (letters.length > MAX_LETTERS) {
            throw new Error("The text has " + letters.length.toLocaleString("en") + " letters. The limit is "
                + MAX_LETTERS.toLocaleString("en") + ", because every letter is an image.");
        }

        await Promise.all(letters.map(function(item) {
            return loadFace(item.style.code ? CODE_FONT : options.font, item.style.bold, item.style.italic);
        }));

        const glyphs = new Map();
        const images = [];
        for (const item of letters) {
            if (isStale()) {
                return null;
            }
            const key = item.letter + styleSuffix(item.style);
            let glyph = glyphs.get(key);
            if (!glyph) {
                glyph = { canvas: drawLetter(item.letter, item.style, options), image: null, pixels: null };
                glyphs.set(key, glyph);
            }
            if (options.names === "occurrence") {
                const ctx = glyph.canvas.getContext("2d");
                glyph.pixels = glyph.pixels || ctx.getImageData(0, 0, glyph.canvas.width, glyph.canvas.height);
                addNoise(ctx, glyph.pixels);
                glyph.image = null;
            }
            if (!glyph.image) {
                // Not toBlob(): browsers only run it when idle, which is slow for thousands of images.
                const dataUri = glyph.canvas.toDataURL("image/png");
                glyph.image = {
                    name: (obfuscate ? randomName() : plainName(item.letter, item.style)) + ".png",
                    bytes: decodeDataUri(dataUri),
                    dataUri: dataUri
                };
                images.push(glyph.image);
                if (images.length % 100 === 0) {
                    // Let the page respond to input.
                    await new Promise(function(resolve) { setTimeout(resolve, 0); });
                }
            }
            item.image = glyph.image;
            item.img.alt = obfuscate ? "" : item.letter;
        }

        letters.forEach(function(item) { item.img.setAttribute("src", "images/" + item.image.name); });
        const zipPage = buildPage(doc, options);
        letters.forEach(function(item) { item.img.setAttribute("src", item.image.dataUri); });
        return isStale() ? null : { letters: letters.length, images: images, zipPage: zipPage, singlePage: buildPage(doc, options) };
    }

    function formatSize(bytes) {
        return bytes < 1024 * 1024 ? (bytes / 1024).toFixed(1) + " KB" : (bytes / 1024 / 1024).toFixed(1) + " MB";
    }

    function saveFile(name, data, type) {
        const url = URL.createObjectURL(new Blob([data], { type: type }));
        const link = document.createElement("a");
        link.href = url;
        link.download = name;
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(function() { URL.revokeObjectURL(url); }, 10000);
    }

    window.initLetterImagesUi = function($scope) {
        const $root = $scope.find("#letter_images").addBack("#letter_images");
        if (!$root.length || $root.data("letterImagesInited")) {
            return;
        }
        $root.data("letterImagesInited", true);

        const $status = $root.find("#letterImagesStatus");
        const $buttons = $root.find("#letterImagesZip, #letterImagesHtml, #letterImagesCopy");
        const preview = $root.find("#letterImagesPreview")[0];
        let renderTimer = null;
        let renderSeq = 0;
        let result = null;

        function readOptions() {
            const size = parseInt($root.find("#letterImagesSize").val(), 10);
            return {
                format: $root.find("#letterImagesFormat").val(),
                names: $root.find("#letterImagesNames").val(),
                font: $root.find("#letterImagesFont").val(),
                size: size,
                // Pixels per em: enough for headings (2em) on high-density screens.
                em: Math.min(size * 4, 128),
                color: $root.find("#letterImagesColor").val(),
                linkColor: $root.find("#letterImagesLinkColor").val(),
                background: $root.find("#letterImagesTransparent").prop("checked") ? "" : $root.find("#letterImagesBackground").val()
            };
        }

        function showError(message) {
            preview.srcdoc = "";
            $status.html($("<div class='alert alert-danger mb-0'>").text(message));
        }

        async function render() {
            const seq = ++renderSeq;
            const source = String($root.find("#letterImagesInput").val() || "");
            if (!source.trim()) {
                preview.srcdoc = "";
                $status.empty();
                return;
            }
            $status.text("Drawing letters…");
            try {
                const converted = await convert(source, readOptions(), function() { return seq !== renderSeq; });
                if (!converted) {
                    return;
                }
                result = converted;
                // Links would open inside the preview frame.
                preview.srcdoc = converted.singlePage.replace("</head>", "<style>a{pointer-events:none}</style></head>");
                const imageBytes = converted.images.reduce(function(sum, image) { return sum + image.bytes.length; }, 0);
                $status.text(converted.letters.toLocaleString("en") + " letters, " + converted.images.length.toLocaleString("en")
                    + " image files (" + formatSize(imageBytes) + "). Single HTML file: " + formatSize(new Blob([converted.singlePage]).size) + ".");
                $buttons.prop("disabled", false);
            } catch (error) {
                if (seq === renderSeq) {
                    showError(error.message);
                }
            }
        }

        function scheduleRender() {
            // Downloads must never hand out a result for older input or settings.
            result = null;
            renderSeq++;
            $buttons.prop("disabled", true);
            clearTimeout(renderTimer);
            renderTimer = setTimeout(render, RENDER_DELAY_MS);
        }

        function updateNameHint() {
            $root.find("#letterImagesNamesHint").text(NAME_HINTS[$root.find("#letterImagesNames").val()]);
        }

        $root.find("#letterImagesInput, input[type=color]").on("input", scheduleRender);
        $root.find("select, #letterImagesTransparent").on("change", scheduleRender);
        $root.find("#letterImagesNames").on("change", updateNameHint);

        $root.find("#letterImagesZip").on("click", function() {
            const current = result;
            ensureZipAssets().then(function() {
                const files = { "index.html": [fflate.strToU8(current.zipPage), { level: 6 }] };
                current.images.forEach(function(image) { files["images/" + image.name] = image.bytes; });
                // PNG is already compressed.
                saveFile("letter-images.zip", fflate.zipSync(files, { level: 0 }), "application/zip");
            }).fail(function() {
                $status.html($("<div class='alert alert-danger mb-0'>").text("Could not load the ZIP library. Check your connection, or use Download HTML."));
            });
        });
        $root.find("#letterImagesHtml").on("click", function() {
            saveFile("letter-images.html", result.singlePage, "text/html");
        });
        $root.find("#letterImagesCopy").on("click", function() {
            const button = this;
            const html = result.singlePage;
            const done = function(ok) { setCopyButtonFeedback(button, ok); };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(html).then(function() { done(true); }, function() { fallbackCopy(html, done); });
            } else {
                fallbackCopy(html, done);
            }
        });

        updateNameHint();
        render();
    };
})();
