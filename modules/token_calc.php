<?php
$tokenGenData = require __DIR__ . '/../includes/data/llm_models.php';
$tokenGenGroups = [];
foreach ($tokenGenData['models'] as $m) {
    $tokenGenGroups[$m['provider']][] = $m;
}
// <option>s of the model lists; $showAccuracy adds whether Count is exact for the model.
$tokenModelOptions = function (bool $showAccuracy) use ($tokenGenData, $tokenGenGroups): void {
    foreach ($tokenGenGroups as $provider => $models): ?>
        <?php $brand = htmlspecialchars($tokenGenData['brands'][$provider] ?? ''); ?>
        <optgroup label="<?= htmlspecialchars($provider) ?>" data-brand="<?= $brand ?>">
            <?php foreach ($models as $m): ?>
                <option value="<?= htmlspecialchars($m['id']) ?>" data-brand="<?= $brand ?>" data-factor="<?= $m['factor'] ?>"><?= htmlspecialchars($m['label']) ?><?= $showAccuracy ? ($m['exact'] ? ' (exact)' : ' (estimate)') : '' ?></option>
            <?php endforeach; ?>
        </optgroup>
    <?php endforeach;
};
?>
<div id="token_calc" class="content">
    <div class="card card-primary">
        <h1 class="card-header">Token Calculator</h1>
        <div class="card-body">
            <nav class="module-subnav token-calc-subnav" aria-label="Token Calculator mode">
                <a class="subnav-pill" data-subtab="count" href="#token_calc/count"><?= icon("calculator") ?> Count</a>
                <a class="subnav-pill" data-subtab="generate" href="#token_calc/generate"><?= icon("file-text") ?> Generate</a>
                <a class="subnav-pill" data-subtab="convert" href="#token_calc/convert"><?= icon("arrow-left-right") ?> Convert</a>
            </nav>

            <div class="subnav-panel" data-panel="count">
            <p class="text-muted mb-4">Count LLM tokens in a prompt, estimate what it costs per model and see how much of each model's context window it fills. Counts are exact for GPT-5.x, DeepSeek V4.1 Flash, Gemma 4 26B and Qwen3.8 27B, which use the models' real tokenizers; Claude and GPT-6 counts are estimates. <?= htmlspecialchars(LLM_TOKEN_SCOPE_NOTE) ?></p>
            <form class="form" action="gen.php" method="POST" id="tokenCalcForm" data-action="token_calc">
                <label for="token_text" class="form-label"><strong style="font-size: 1.1rem;">Prompt / text</strong></label>
                <textarea class="form-control mb-3" name="token_text" id="token_text" placeholder="Paste text to count..." style="min-height: 240px; border: 2px solid #495057; font-family: monospace; font-size: 0.95rem;"></textarea>
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="token_output" class="form-label"><strong>Expected output tokens</strong></label>
                        <input type="number" data-number-format="integer" class="form-control form-control-lg" name="token_output" id="token_output" value="0" min="0" step="1" style="border: 2px solid #495057;">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="token_calls" class="form-label"><strong>Number of calls</strong></label>
                        <input type="number" data-number-format="integer" class="form-control form-control-lg" name="token_calls" id="token_calls" value="1" min="1" step="1" style="border: 2px solid #495057;">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-4"><?= icon("calculator") ?> Count Tokens</button>
                <label class="form-label"><strong style="font-size: 1.1rem;">Result</strong></label>
                <div class="responseDiv" id="token_calcresponse" style="border: 2px solid #495057; padding: 20px; min-height: 160px; border-radius: 0.5rem;">
                    <div style="opacity: 0.5; text-align: center; padding-top: 30px;">
                        <div style="font-size: 3rem;">🪙</div>
                        <div>Token counts and costs will appear here...</div>
                    </div>
                </div>
            </form>
            </div>

            <div class="subnav-panel" data-panel="generate">
            <p class="text-muted mb-4">Generate lorem ipsum that is a given number of tokens long for a model. GPT-5.x, DeepSeek, Gemma and Qwen hit the count exactly; for Claude and GPT-6 the text matches the estimate the Count tab shows.</p>
            <form class="form" action="gen.php" method="POST" id="tokenGenForm" data-action="token_generate" data-no-random-buttons>
                <div class="row g-3 mb-3 align-items-end">
                    <div class="col-12 col-md-4">
                        <label for="token_gen_target" class="form-label"><strong>Tokens</strong></label>
                        <input type="number" data-number-format="integer" class="form-control form-control-lg" name="token_gen_target" id="token_gen_target" value="1000" min="1" max="<?= TOKEN_GEN_MAX_TOKENS ?>" step="1" required style="border: 2px solid #495057;">
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="token_gen_model" class="form-label"><strong>Model</strong></label>
                        <select class="form-select form-select-lg" name="token_gen_model" id="token_gen_model" data-icon-select style="border: 2px solid #495057;">
                            <?php $tokenModelOptions(true); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-check form-switch mb-md-2">
                            <input class="form-check-input" type="checkbox" id="token_gen_classic" name="token_gen_classic" value="1" checked>
                            <label class="form-check-label" for="token_gen_classic">Start with &ldquo;Lorem ipsum dolor sit amet&rdquo;</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-4"><?= icon("file-text") ?> Generate Text</button>
                <label class="form-label"><strong style="font-size: 1.1rem;">Result</strong></label>
                <div class="responseDiv" id="token_generateresponse" style="border: 2px solid #495057; padding: 20px; min-height: 160px; border-radius: 0.5rem;">
                    <div style="opacity: 0.5; text-align: center; padding-top: 30px;">
                        <div style="font-size: 3rem;">📝</div>
                        <div>Generated text will appear here...</div>
                    </div>
                </div>
            </form>
            </div>

            <div class="subnav-panel" data-panel="convert" id="tokenConvert" data-no-random-buttons>
            <p class="text-muted mb-4">Convert between characters, words and tokens without any text: fill in one field and the others follow. Results are estimates from typical averages, for every model. Languages other than English usually need more tokens. For a real prompt, use <strong>Count</strong>.</p>
            <div class="row g-3 mb-3">
                <?php foreach (['chars' => 'Characters', 'words' => 'Words', 'tokens' => 'Tokens'] as $unit => $label): ?>
                <div class="col-12 col-md-4">
                    <label for="token_convert_<?= $unit ?>" class="form-label"><strong><?= $label ?></strong></label>
                    <input type="number" data-number-format="integer" class="form-control form-control-lg" id="token_convert_<?= $unit ?>" data-token-unit="<?= $unit ?>" value="<?= $unit === 'tokens' ? 1000 : '' ?>" min="0" step="1" style="border: 2px solid #495057;">
                </div>
                <?php endforeach; ?>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-4">
                    <label for="token_convert_model" class="form-label"><strong>Model</strong></label>
                    <select class="form-select form-select-lg" id="token_convert_model" data-icon-select style="border: 2px solid #495057;">
                        <?php $tokenModelOptions(false); ?>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label for="token_convert_type" class="form-label"><strong>Text type</strong></label>
                    <select class="form-select form-select-lg" id="token_convert_type" style="border: 2px solid #495057;">
                        <?php foreach (TOKEN_CONVERT_RATIOS as $type => $ratio): ?>
                            <option value="<?= $type ?>" data-chars="<?= $ratio['chars'] ?>" data-words="<?= $ratio['words'] ?>"><?= htmlspecialchars($ratio['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <p class="text-muted mb-0" id="token_convert_ratio" aria-live="polite"></p>
            </div>
        </div>
    </div>
</div>
