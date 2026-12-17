<div id="token_calc" class="content">
    <div class="card card-primary">
        <h1 class="card-header d-flex align-items-center justify-content-between">
            Token Calculator
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#tokenCalcHelpModal" title="How the options work" aria-label="How the options work"><?= icon("circle-question-mark", 1.5, margin: 0) ?></button>
        </h1>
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
    <div class="modal fade" tabindex="-1" id="tokenCalcHelpModal" aria-labelledby="tokenCalcHelpModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h4 mb-0" id="tokenCalcHelpModalLabel"><?= icon("circle-question-mark") ?> Token Calculator options</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h3 class="h5">Expected output tokens</h3>
                    <p>How many tokens you expect the model to write back. Output usually costs 5&ndash;6&times; as much as input, so this changes the total a lot.</p>
                    <ul>
                        <li>The <strong>Output</strong> column is this number &times; the model's output price.</li>
                        <li>It also counts toward the <strong>Context</strong> bar, because the reply has to fit in the context window along with the prompt.</li>
                        <li>Leave it at 0 to price the prompt only. A short answer is a few hundred tokens; a long write-up is a few thousand.</li>
                    </ul>
                    <h3 class="h5 mt-4">Number of calls</h3>
                    <p>How many times you send this prompt, for example once per document in a batch, or per request per day.</p>
                    <ul>
                        <li>Input and output cost are both multiplied by it, and the table caption shows &ldquo;&times; N calls&rdquo;.</li>
                        <li>The <strong>Context</strong> bar is <em>not</em> multiplied: each call fills the window separately.</li>
                    </ul>
                    <h3 class="h5 mt-4">Example</h3>
                    <p class="mb-2">A 2,000-token prompt, 500 output tokens and 100 calls on Claude Opus 5.5 ($4 in / $20 out per million tokens):</p>
                    <ul>
                        <li>Input: 2,000 &times; 100 &times; $4 / 1M = <strong>$0.80</strong></li>
                        <li>Output: 500 &times; 100 &times; $20 / 1M = <strong>$1.00</strong></li>
                        <li>Total: <strong>$1.80</strong></li>
                    </ul>
                    <h3 class="h5 mt-4">Exact and estimated counts</h3>
                    <p>OpenAI GPT-5.x counts are exact (tiktoken <code>o200k_base</code>). Counts marked &asymp; are estimates: Claude has no public offline tokenizer, and the GPT-6 encoding is not published.</p>
                    <p class="text-muted small mb-0">Costs use standard list prices and leave out prompt caching, batch discounts and OpenAI's higher rates above 272K input tokens, so real bills can be lower or higher.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
