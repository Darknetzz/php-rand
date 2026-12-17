<?php
$tokenGenModels = (require __DIR__ . '/../includes/data/llm_models.php')['models'];
$tokenGenGroups = [];
foreach ($tokenGenModels as $m) {
    $tokenGenGroups[$m['provider']][] = $m;
}
?>
<div id="token_calc" class="content">
    <div class="card card-primary">
        <h1 class="card-header">Token Calculator</h1>
        <div class="card-body">
            <nav class="module-subnav token-calc-subnav" aria-label="Token Calculator mode">
                <a class="subnav-pill" data-subtab="count" href="#token_calc/count"><?= icon("calculator") ?> Count</a>
                <a class="subnav-pill" data-subtab="generate" href="#token_calc/generate"><?= icon("file-text") ?> Generate</a>
            </nav>

            <div class="subnav-panel" data-panel="count">
            <p class="text-muted mb-4">Count LLM tokens in a prompt, estimate what it costs per model and see how much of each model's context window it fills. OpenAI GPT-5.x counts are exact (tiktoken <code>o200k_base</code>); Claude and GPT-6 counts are estimates.</p>
            <form class="form" action="gen.php" method="POST" id="tokenCalcForm" data-action="token_calc">
                <div class="row g-4 mb-4">
                    <div class="col-12 col-lg-5">
                        <label for="token_text" class="form-label mb-3"><strong style="font-size: 1.1rem;">Prompt / text</strong></label>
                        <textarea class="form-control" name="token_text" id="token_text" placeholder="Paste text to count..." style="min-height: 320px; border: 2px solid #495057; font-family: monospace; font-size: 0.95rem;"></textarea>
                        <div class="row g-3 mt-3">
                            <div class="col-12 col-md-6">
                                <label for="token_output" class="form-label"><strong>Expected output tokens</strong></label>
                                <input type="number" class="form-control form-control-lg" name="token_output" id="token_output" value="0" min="0" step="1" style="border: 2px solid #495057;">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="token_calls" class="form-label"><strong>Number of calls</strong></label>
                                <input type="number" class="form-control form-control-lg" name="token_calls" id="token_calls" value="1" min="1" step="1" style="border: 2px solid #495057;">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-7 d-flex flex-column">
                        <label class="form-label mb-3"><strong style="font-size: 1.1rem;">Result</strong></label>
                        <div class="responseDiv flex-grow-1" id="token_calcresponse" style="border: 2px solid #495057; padding: 20px; min-height: 300px; border-radius: 0.5rem;">
                            <div style="opacity: 0.5; text-align: center; padding-top: 120px;">
                                <div style="font-size: 3rem;">🪙</div>
                                <div>Token counts and costs will appear here...</div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100"><?= icon("calculator") ?> Count Tokens</button>
            </form>
            </div>

            <div class="subnav-panel" data-panel="generate">
            <p class="text-muted mb-4">Generate lorem ipsum that is a given number of tokens long for a model. GPT-5.x hits the count exactly; for Claude and GPT-6 the text matches the estimate the Count tab shows.</p>
            <form class="form" action="gen.php" method="POST" id="tokenGenForm" data-action="token_generate" data-no-random-buttons>
                <div class="row g-4 mb-4">
                    <div class="col-12 col-lg-5">
                        <label for="token_gen_target" class="form-label"><strong>Tokens</strong></label>
                        <input type="number" class="form-control form-control-lg mb-3" name="token_gen_target" id="token_gen_target" value="1000" min="1" max="<?= TOKEN_GEN_MAX_TOKENS ?>" step="1" required style="border: 2px solid #495057;">
                        <label for="token_gen_model" class="form-label"><strong>Model</strong></label>
                        <select class="form-select form-select-lg mb-3" name="token_gen_model" id="token_gen_model" style="border: 2px solid #495057;">
                            <?php foreach ($tokenGenGroups as $provider => $models): ?>
                                <optgroup label="<?= htmlspecialchars($provider) ?>">
                                    <?php foreach ($models as $m): ?>
                                        <option value="<?= htmlspecialchars($m['id']) ?>"><?= htmlspecialchars($m['label']) ?><?= $m['exact'] ? '' : ' (estimate)' ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="token_gen_classic" name="token_gen_classic" value="1" checked>
                            <label class="form-check-label" for="token_gen_classic">Start with &ldquo;Lorem ipsum dolor sit amet&rdquo;</label>
                        </div>
                    </div>
                    <div class="col-12 col-lg-7 d-flex flex-column">
                        <label class="form-label mb-3"><strong style="font-size: 1.1rem;">Result</strong></label>
                        <div class="responseDiv flex-grow-1" id="token_generateresponse" style="border: 2px solid #495057; padding: 20px; min-height: 300px; border-radius: 0.5rem;">
                            <div style="opacity: 0.5; text-align: center; padding-top: 120px;">
                                <div style="font-size: 3rem;">📝</div>
                                <div>Generated text will appear here...</div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100"><?= icon("file-text") ?> Generate Text</button>
            </form>
            </div>
        </div>
    </div>
</div>
