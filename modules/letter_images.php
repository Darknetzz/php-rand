<div id="letter_images" class="content">
    <div class="card card-primary">
        <h1 class="card-header"><?= icon('images') ?> Text to Letter Images</h1>
        <div class="card-body">
            <p class="text-muted mb-4">
                Turns text or Markdown into HTML where every letter is its own PNG image. Runs in your browser; nothing is sent to the server.
            </p>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6 col-xl-3">
                    <label for="letterImagesFormat" class="form-label"><strong>Input format</strong></label>
                    <select id="letterImagesFormat" class="form-select">
                        <option value="markdown" selected>Markdown</option>
                        <option value="text">Plain text</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <label for="letterImagesNames" class="form-label"><strong>Image names</strong></label>
                    <select id="letterImagesNames" class="form-select" aria-describedby="letterImagesNamesHint">
                        <option value="plain" selected>Plain (a.png)</option>
                        <option value="letter">Random per letter</option>
                        <option value="occurrence">Random per occurrence</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <label for="letterImagesFont" class="form-label"><strong>Font</strong></label>
                    <select id="letterImagesFont" class="form-select">
                        <option value="Ubuntu" selected>Ubuntu</option>
                        <option value="DejaVuSans">DejaVu Sans</option>
                        <option value="DejaVuSerif">DejaVu Serif</option>
                        <option value="JuliaMono">JuliaMono</option>
                        <option value="MapleMono">Maple Mono</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <label for="letterImagesSize" class="form-label"><strong>Text size</strong></label>
                    <select id="letterImagesSize" class="form-select">
                        <?php foreach ([12, 14, 16, 18, 20, 24, 32, 48] as $size): ?>
                        <option value="<?= $size ?>"<?= $size === 16 ? ' selected' : '' ?>><?= $size ?> px</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 mt-2">
                    <div class="form-text mt-0" id="letterImagesNamesHint"></div>
                </div>
                <div class="col-12 d-flex flex-wrap align-items-center gap-4">
                    <div class="d-flex align-items-center gap-2">
                        <input type="color" id="letterImagesColor" class="form-control form-control-color" value="#1f2328">
                        <label for="letterImagesColor">Text</label>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <input type="color" id="letterImagesLinkColor" class="form-control form-control-color" value="#0969da">
                        <label for="letterImagesLinkColor">Links</label>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <input type="color" id="letterImagesBackground" class="form-control form-control-color" value="#ffffff">
                        <label for="letterImagesBackground">Page background</label>
                    </div>
                    <label class="form-check form-switch mb-0">
                        <input type="checkbox" id="letterImagesTransparent" class="form-check-input">
                        <span class="form-check-label">No background</span>
                    </label>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-12 col-lg-6">
                    <label for="letterImagesInput" class="form-label"><strong>Input</strong></label>
                    <textarea id="letterImagesInput" class="form-control rand-code-textarea" rows="18" wrap="soft" spellcheck="false" placeholder="Write text or Markdown here…"># Every letter is an image

This looks like normal text, but **each letter is a PNG**.

- *Italic*, **bold** and `code` work
- So do [links](https://example.com/) and emoji 🎲</textarea>
                </div>
                <div class="col-12 col-lg-6 d-flex flex-column">
                    <span class="form-label"><strong>Preview</strong></span>
                    <iframe id="letterImagesPreview" class="letter-images-preview flex-grow-1" sandbox="" title="Preview of the letter images"></iframe>
                </div>
            </div>

            <div id="letterImagesStatus" class="mb-3" role="status"></div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" id="letterImagesZip" class="btn <?= btnClass('primary') ?>" disabled><?= icon('folder-archive') ?> Download ZIP</button>
                <button type="button" id="letterImagesHtml" class="btn <?= btnClass('info') ?>" disabled><?= icon('file-code') ?> Download HTML</button>
                <button type="button" id="letterImagesCopy" class="btn <?= btnClass('light') ?>" disabled><?= icon('copy') ?> Copy HTML</button>
            </div>
            <div class="form-text">The ZIP has <code>index.html</code> and an <code>images/</code> folder. The HTML versions have the images embedded, so they contain no file names.</div>
        </div>
    </div>
</div>
