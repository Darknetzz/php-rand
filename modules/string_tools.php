<div id="string_tools" class="content">

    <!--
/* ───────────────────────────────────────────────────────────────────── */
/*                                 TOOLS                                 */
/* ───────────────────────────────────────────────────────────────────── */
-->
    <div class="card">
      <h1 class="card-header">✂️ String Tools</h1>
        <div class="card-body">

            <span class="description">This will perform various operations on the input string.</span>
            <hr>
            <form class="form" action="gen.php" method="POST" id="strtools">

                <input type="hidden" name="action" value="stringtools">

                <div class="row">
                    <div class="col-lg-6 d-flex flex-column">
                        <label for="strtoolsinput" class="form-label mb-3"><strong style="font-size: 1.1rem;">Input String</strong></label>
                        <textarea type="text" id="strtoolsinput" name="string" class="form-control mb-3 flex-grow-1" style="min-height:320px; font-family: monospace; resize: vertical; font-size: 0.95rem; border: 2px solid #495057;"
                          placeholder="Enter your text here..."></textarea>

                        <div id="count" class="mb-3 p-3 border border-info rounded" style="background-color: rgba(0,123,255,0.05);">
                            <div class="d-flex justify-content-between flex-wrap">
                                <span><strong>Characters:</strong> <span id="charCount">0</span></span>
                                <span><strong>Words:</strong> <span id="wordCount">0</span></span>
                                <span><strong>Lines:</strong> <span id="lineCount">0</span></span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn <?= btnClass('secondary') ?> undo"
                                data-target="#strtoolsinput"><?= icon("undo-2") ?> Undo</button>
                            <button type="button" class="btn <?= btnClass('secondary') ?> redo"
                                data-target="#strtoolsinput"><?= icon("redo-2") ?> Redo</button>
                            <button type="button" class="btn <?= btnClass('danger') ?> clear" data-target="#strtoolsinput"><?= icon("trash") ?>
                                Clear</button>
                        </div>
                    </div>

                    <div class="col-lg-6 d-flex flex-column">
                        <label class="form-label mb-3"><strong style="font-size: 1.1rem;">Output</strong></label>
                        <textarea id="strtoolsresponse" class="form-control rand-code-textarea mb-2 flex-grow-1" readonly
                          style="min-height:320px; font-family: monospace; resize: vertical; font-size: 0.95rem; border: 2px solid #495057; background-color: var(--bs-secondary-bg); cursor: default;"
                          placeholder="Processed output will appear here..."></textarea>
                        <div id="strtoolsstatus"></div>
                        <div class="d-flex justify-content-end mb-3">
                            <button type="button" class="btn btn-sm <?= btnClass('light') ?> copyOutput" data-target="#strtoolsresponse" style="border: 1px solid #e9ecef;"><?= icon("copy") ?> Copy Output</button>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="card border border-secondary mt-4">
                    <h4 class="card-header text-bg-secondary">Options</h4>
                    <div class="card-body">

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="outputToTextbox" id="outputToTextbox"
                                value="1" role="switch">
                            <label class="form-check-label" for="outputToTextbox">Auto-apply to input</label>
                        </div>

                        <div class="mb-3">
                            <label for="strtoolsCustomChars" class="form-label">Custom characters to remove</label>
                            <input type="text" class="form-control form-control-sm" name="custom_characters"
                                id="strtoolsCustomChars" placeholder="e.g. @#*" autocomplete="off">
                            <div class="form-text">Used by the <strong>Custom characters</strong> remove tool.</div>
                        </div>

                        <hr>

                        <h5>Tools</h5>

                        <?php
      $stringTools = [

        "Sanitize"  => [
          [
            "name"    => "Trim",
            "icon"    => "scissors",
            "value"   => "trim",
            "tooltip" => "Remove whitespace from both sides of the string"
          ],
          [
            "name"    => "Remove whitespace",
            "icon"    => "eraser",
            "value"   => "removewhitespace",
            "tooltip" => "Remove whitespace from the string"
          ],
          [
            "name"    => "Slugify",
            "icon"    => "code",
            "value"   => "slugify",
            "tooltip" => "Convert the string to a URL-friendly slug"
          ],
          [
            "name"    => "Kebabcase",
            "icon"    => "minus",
            "value"   => "kebabcase",
            "tooltip" => "Convert the string to kebab-case (myVarName → my-var-name)"
          ],
        ],

        "Character" => [
          [
            "name"    => "Reverse",
            "icon"    => "arrow-left",
            "value"   => "reverse",
            "tooltip" => "Reverse the string"
          ],
          [
            "name"    => "Repeat",
            "icon"    => "repeat",
            "value"   => "repeat",
            "tooltip" => "Repeat the string"
          ],
          [
            "name"    => "Shuffle",
            "icon"    => "dices",
            "value"   => "shuffle",
            "tooltip" => "Shuffle the characters in the string"
          ],
        ],

        "Case" => [
          [
            "name"    => "Randomcase",
            "icon"    => "shuffle",
            "value"   => "randomcase",
            "tooltip" => "Randomly change the case of characters in the string"
          ],
          [
            "name"    => "Lowercase",
            "icon"    => "case-lower",
            "value"   => "lowercase",
            "tooltip" => "Convert the string to lowercase"
          ],
          [
            "name"    => "Uppercase",
            "icon"    => "case-upper",
            "value"   => "uppercase",
            "tooltip" => "Convert the string to uppercase"
          ],
          [
            "name"    => "Titlecase",
            "icon"    => "type",
            "value"   => "titlecase",
            "tooltip" => "Convert the string to title case"
          ],
          [
            "name"    => "Invertedcase",
            "icon"    => "arrow-down-up",
            "value"   => "invertedcase",
            "tooltip" => "Invert the case of characters in the string"
          ],
          [
            "name"    => "Camelcase",
            "icon"    => "copyright",
            "value"   => "camelcase",
            "tooltip" => "Convert the string to camelCase (my_var_name → myVarName)"
          ],
          [
            "name"    => "PascalCase",
            "icon"    => "case-upper",
            "value"   => "pascalcase",
            "tooltip" => "Convert the string to PascalCase (myVarName → MyVarName)"
          ],
          [
            "name"    => "snake_case",
            "icon"    => "case-lower",
            "value"   => "snakecase",
            "tooltip" => "Convert the string to snake_case (myVarName → my_var_name)"
          ],
          [
            "name"    => "CONSTANT_CASE",
            "icon"    => "case-upper",
            "value"   => "constantcase",
            "tooltip" => "Convert the string to CONSTANT_CASE (myVarName → MY_VAR_NAME)"
          ],
          [
            "name"    => "dot.case",
            "icon"    => "dot",
            "value"   => "dotcase",
            "tooltip" => "Convert the string to dot.case (myVarName → my.var.name)"
          ],
        ],

        "Misc" => [
          [
            "name"    => "L33t5p34k",
            "icon"    => "binary",
            "value"   => "l33t5p34k",
            "tooltip" => "Convert the string to l33t5p34k"
          ],
          [
            "name"    => "Regex",
            "icon"    => "regex",
            "value"   => "regex",
            "tooltip" => "Perform regular expression operations on the string"
          ],
        ],

        "Formatting" => [
          [
            "name"    => "CRLF to LF",
            "icon"    => "wrap-text",
            "value"   => "crlf2lf",
            "tooltip" => "Convert DOS-like (\\r\\n) line endings to LF (\\n) line endings"
          ],
          [
            "name"    => "LF to CRLF",
            "icon"    => "wrap-text",
            "value"   => "lf2crlf",
            "tooltip" => "Convert to LF (\\n) line endings DOS-like (\\r\\n) line endings"
          ],
          [
            "name"    => "Format",
            "icon"    => "wrap-text",
            "value"   => "formatlineendings",
            "tooltip" => "Format line endings"
          ],
        ],

        "Remove" => [
          [
            "name"    => "HTML tags",
            "icon"    => "square-code",
            "value"   => "removehtmltags",
            "tooltip" => "Remove HTML tags"
          ],
          [
            "name"    => "Punctuation",
            "icon"    => "dot",
            "value"   => "removepunctuation",
            "tooltip" => "Remove punctuation"
          ],
          [
            "name"    => "Newlines",
            "icon"    => "square-code",
            "value"   => "removenewlines",
            "tooltip" => "Remove newlines"
          ],
          [
            "name"    => "Tabs",
            "icon"    => "square-code",
            "value"   => "removetabs",
            "tooltip" => "Remove tabs"
          ],
          [
            "name"    => "Spaces",
            "icon"    => "square-code",
            "value"   => "removespaces",
            "tooltip" => "Remove spaces"
          ],
          [
            "name"    => "Slashes",
            "icon"    => "square-code",
            "value"   => "removeslashes",
            "tooltip" => "Remove slashes"
          ],
          [
            "name"    => "Backslashes",
            "icon"    => "square-code",
            "value"   => "removebackslashes",
            "tooltip" => "Remove backslashes"
          ],
          [
            "name"    => "Non-ASCII",
            "icon"    => "square-code",
            "value"   => "removenonascii",
            "tooltip" => "Remove non-ASCII characters"
          ],
          [
            "name" => "Non-printable",
            "icon" => "square-code",
            "value"   => "removenonprintable",
            "tooltip" => "Remove non-printable characters"
          ],
          [
            "name"    => "Whitespace",
            "icon"    => "square-code",
            "value"   => "removewhitespaceext",
            "tooltip" => "Remove whitespace characters"
          ],
          [
            "name"    => "Numbers",
            "icon"    => "square-code",
            "value"   => "removenumbers",
            "tooltip" => "Remove numbers"
          ],
          [
            "name"    => "Letters",
            "icon"    => "square-code",
            "value"   => "removeletters",
            "tooltip" => "Remove letters"
          ],
          [
            "name"    => "Symbols",
            "icon"    => "square-code",
            "value"   => "removesymbols",
            "tooltip" => "Remove symbols"
          ],
          [
            "name"    => "Extended symbols",
            "icon"    => "square-code",
            "value"   => "removeextendedsymbols",
            "tooltip" => "Remove extended symbols"
          ],
          [
            "name"    => "Custom characters",
            "icon"    => "square-code",
            "value"   => "removecustomcharacters",
            "tooltip" => "Remove custom characters"
          ],
        ],
      ];

      echo "<div class='row g-2'>";
      foreach ($stringTools as $cat => $tool) {
        echo "<div class='mb-4'>";
        echo "<h6 class='text-muted mb-2'><strong>$cat</strong></h6>";
        echo "<div class='d-flex flex-wrap gap-2'>";
        foreach ($tool as $t) {
          $postvar = strtolower($t["value"]);
          $name    = $t["name"];
          $icon    = $t["icon"];
          $tooltip = $t["tooltip"];
          echo "
          <button type='button' class='btn btn-sm " . btnClass('primary') . " stringtoolbtn' data-tool='$postvar' title='$tooltip'>
            ".icon($icon)." $name
          </button>
          ";
        }
        echo "</div>";
        echo "</div>";
      }
      echo "</div>";

      ?>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {

    var history = [];
    var historyIndex = -1;

    /* ───────────────────────────────────────────────────────────────────── */
    /*                           updateCharCount();                          */
    /* ───────────────────────────────────────────────────────────────────── */
    function updateCharCount() {
        var text = $("#strtoolsinput").val();
        var charcount = text.length;
        var wordcount = text.trim().split(/\s+/).filter(w => w.length > 0).length;
        var linecount = text.split("\n").length;
        
        $("#charCount").text(charcount);
        $("#wordCount").text(wordcount);
        $("#lineCount").text(linecount);
    }

    /* ───────────────────────────────────────────────────────────────────── */
    /*                         handleToolClick                              */
    /* ───────────────────────────────────────────────────────────────────── */
    $(".stringtoolbtn").click(function(e) {
        e.preventDefault();
        var tool = $(this).data("tool");
        var form = $("#strtools");
        var input = $("#strtoolsinput").val();

        if (tool === "regex") {
            var text = input || "";
            if (typeof navigate === "function") {
                navigate("#regex");
            } else {
                window.location.hash = "#regex";
            }
            var fillRegex = function(attempts) {
                var $regexInput = $("#regexTestString");
                if ($regexInput.length) {
                    if (text) {
                        $regexInput.val(text);
                    }
                    return;
                }
                if (attempts > 0) {
                    setTimeout(function() { fillRegex(attempts - 1); }, 100);
                }
            };
            fillRegex(30);
            return;
        }

        var responseDiv = $("#strtoolsresponse");
        var statusDiv = $("#strtoolsstatus");
        statusDiv.empty();

        if (!input) {
            statusDiv.html('<div class="alert alert-warning mb-2">Please enter some text first.</div>');
            return;
        }

        var formData = form.serialize() + "&tool=" + tool + "&responsetype=text";
        submitToolForm(form, {
            data: formData,
            action: "stringtools",
            responseObj: responseDiv,
            responseType: "text",
            loadingMessage: "Processing text...",
            onSuccess: function(data) {
                responseDiv.val(data);

                // If auto-apply is checked, update input
                if ($("#outputToTextbox").is(":checked")) {
                    // history holds every version; historyIndex is the one in the box.
                    // Applying drops any redo steps, and keeps manual edits as their own step.
                    history = history.slice(0, historyIndex + 1);
                    if (history[historyIndex] !== input) {
                        history.push(input);
                    }
                    history.push(data);
                    historyIndex = history.length - 1;
                    $("#strtoolsinput").val(data);
                    updateCharCount();
                }
            },
            onError: function(xhr) {
                responseDiv.val("");
                statusDiv.html(xhr.responseText || '<div class="alert alert-danger mb-2">Error processing request</div>');
            }
        });
    });

    /* ───────────────────────────────────────────────────────────────────── */
    /*                             clearInput();                             */
    /* ───────────────────────────────────────────────────────────────────── */
    function clearInput() {
        $("#strtoolsinput").val("");
        history = [];
        historyIndex = -1;
        updateCharCount();
        $("#strtoolsresponse").val("");
        $("#strtoolsstatus").empty();
    }

    /* ───────────────────────────────────────────────────────────────────── */
    /*                                undo                                   */
    /* ───────────────────────────────────────────────────────────────────── */
    $(".undo").click(function() {
        if (historyIndex > 0) {
            historyIndex--;
            $("#strtoolsinput").val(history[historyIndex]);
            updateCharCount();
        }
    });

    /* ───────────────────────────────────────────────────────────────────── */
    /*                                redo                                   */
    /* ───────────────────────────────────────────────────────────────────── */
    $(".redo").click(function() {
        if (historyIndex < history.length - 1) {
            historyIndex++;
            $("#strtoolsinput").val(history[historyIndex]);
            updateCharCount();
        }
    });

    /* ───────────────────────────────────────────────────────────────────── */
    /*                                clear                                  */
    /* ───────────────────────────────────────────────────────────────────── */
    $(".clear").click(function() {
        clearInput();
    });

    /* ───────────────────────────────────────────────────────────────────── */
    /*                            copy output                                */
    /* ───────────────────────────────────────────────────────────────────── */
    $(".copyOutput").click(function() {
      const targetId = $(this).data('target') || '#strtoolsresponse';
      const el = document.querySelector(targetId);
      copyToClipboard(el?.id || 'strtoolsresponse', this);
    });

    /* ───────────────────────────────────────────────────────────────────── */
    /*                            on textbox input                           */
    /* ───────────────────────────────────────────────────────────────────── */
    $("#strtoolsinput").on("change keyup", function() {
        updateCharCount();
    });

    // Initialize
    updateCharCount();

});
</script>
