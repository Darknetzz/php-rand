<div id="token_calc" class="content">
    <div class="card card-primary">
        <h1 class="card-header">Token Calculator</h1>
        <div class="card-body">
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
    </div>
</div>
