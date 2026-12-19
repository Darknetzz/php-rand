<div id="gen_string" class="content">

    <div class="card">
        <h1 class="card-header">String Generator</h1>
        <div class="card-body">
            <span class="description">Generate random strings with customizable character sets.</span>
            <hr>
            <form class="form" action="gen.php" method="POST" id="stringgen" data-action="stringgen">

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="stringgenLength" class="form-label"><strong>String Length</strong></label>
                        <input type="number" data-number-format="integer" name="digits" class="form-control form-control-lg" id="stringgenLength" value="10" min="1" style="font-family: monospace; font-size: 1.5rem;">
                    </div>
                    <div class="col-md-6">
                        <label for="strings" class="form-label"><strong>Number of Strings</strong></label>
                        <input type="number" data-number-format="integer" name="strings" class="form-control form-control-lg" id="strings" value="1" min="1" style="font-family: monospace; font-size: 1.5rem;">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="cryptoSafe" name="cryptoSafe" value="1" checked>
                            <label class="form-check-label" for="cryptoSafe">
                                <strong>🔐 Cryptographically Secure</strong>
                                <small class="text-muted d-block">Use random_int() for security-critical applications</small>
                            </label>
                        </div>
                    </div>
                </div>

                <?php
                $opts = [
                  "a" => [
                    "desc" =>"Alphanumeric",
                    "checked" => "",
                    "chars" => "0-9a-zA-Z",
                  ],
                  "n" => [
                    "desc" =>"Numbers",
                    "checked" => "checked",
                    "chars" => "0-9",
                  ],
                  "l" => [
                    "desc" =>"Lowercase letters",
                    "checked" => "checked",
                    "chars" => "a-z",
                  ],
                  "u" => [
                    "desc" =>"Uppercase letters",
                    "checked" => "checked",
                    "chars" => "A-Z",
                  ],
                  "s" => [
                    "desc" =>"Symbols",
                    "checked" => "",
                    "chars" => "!#¤%&\/() = ?;: -_.,'\"*^<>{}[]@~+´`",
                  ],
                  "e" => [
                    "desc" =>"Extended symbols",
                    "checked" => "",
                    "chars" => "ƒ†‡™•",
                  ],
                  "x" => [
                    "desc" =>"Hexadecimal (lowercase)",
                    "checked" => "",
                    "chars" => "0-9a-f",
                  ],
                  "X" => [
                    "desc" =>"Hexadecimal (uppercase)",
                    "checked" => "",
                    "chars" => "0-9A-F",
                  ],
                  "c" => [
                    "desc" =>"Custom characters",
                    "checked" => "",
                    "chars" => "",
                  ],
                ];

                echo '
                <div class="card border-primary mb-3">
                <h5 class="card-header bg-primary text-white">Character Set Options</h5>
                <div class="card-body" style="padding: 20px;">
                ';
                foreach ($opts as $opt => $data) {
                  $checked  = $data["checked"];
                  $desc     = $data["desc"];
                  $chars    = $data["chars"];

                  echo '<input type="hidden" name="'.$opt.'" value="0">';
                  echo '
                  <div class="stringgen-charset-row d-flex justify-content-between align-items-center mb-3 p-2" data-charset="'.$opt.'" style="background-color: rgba(0,0,0,0.03); border-radius: 0.25rem;">
                    <div class="form-check form-switch">
                      <input type="checkbox" class="form-check-input" id="'.$opt.'" name="'.$opt.'" value="1" '.$checked.'>
                      <label class="form-check-label" for="'.$opt.'"><strong>'.$desc.'</strong></label>
                    </div>
                    <div>
                      '.(!empty($chars) ? "<code class='px-3 py-2' style='font-size: 1rem; background-color: #e9ecef; color: #212529; border-radius: 0.25rem;'>".$chars."</code>" : "").'
                    </div>
                  </div>';
                }
                echo '
                <div id="cchars" style="display:none;">
                <label class="form-label mt-2"><strong>Custom Characters</strong></label>
                <textarea class="form-control" name="cchars" placeholder="Enter your custom characters here" rows="3" style="font-family: monospace;"></textarea>
                <div class="form-text mt-2">
                  <small>Your custom characters will be added to the character set. To use only custom characters, uncheck all other options above.</small>
                </div>
                </div>
                </div>
                </div>
                ';
                ?>

                <div class="card border-secondary mb-3">
                    <h5 class="card-header">Character Rules</h5>
                    <div class="card-body" style="padding: 20px;">
                        <div class="form-check form-switch mb-3">
                            <input type="hidden" name="avoidAmbiguous" value="0">
                            <input type="checkbox" class="form-check-input" id="avoidAmbiguous" name="avoidAmbiguous" value="1">
                            <label class="form-check-label" for="avoidAmbiguous">
                                <strong>Avoid ambiguous characters</strong>
                                <small class="text-muted d-block">Leaves out look-alikes: <code><?= htmlspecialchars(implode(' ', utf8_chars(STRINGGEN_AMBIGUOUS_CHARS))) ?></code></small>
                            </label>
                        </div>
                        <?php foreach (['min' => ['Min per type', 'leave empty or 0 for no minimum', '0'], 'max' => ['Max per type', 'leave empty for no limit', '∞']] as $kind => [$title, $hint, $placeholder]): ?>
                        <label class="form-label<?= $kind === 'max' ? ' mt-3' : '' ?>"><strong><?= $title ?></strong> <small class="text-muted">(<?= $hint ?>)</small></label>
                        <div class="row g-2">
                            <?php foreach (STRINGGEN_CHAR_TYPES as $type => $label): ?>
                            <div class="col-6 col-md-3">
                                <div class="input-group">
                                    <span class="input-group-text"><?= htmlspecialchars($label) ?></span>
                                    <input type="number" class="form-control" name="<?= $kind ?>_<?= $type ?>" id="stringgen<?= ucfirst($kind) ?>_<?= $type ?>" min="0" placeholder="<?= $placeholder ?>" aria-label="<?= ucfirst($kind) ?> <?= htmlspecialchars($label) ?>">
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>
                        <div class="form-text mt-2">
                            <small>Special counts every character that is not a digit or letter (symbols, extended and custom symbols). Example: Min Numbers = 2 guarantees at least two digits; Max Special = 1 gives at most one special character.</small>
                        </div>
                    </div>
                </div>

                <?= submitBtn("stringgen") ?>
                
                <div class="responseDiv mt-3" id="stringgenresponse" style="border: 1px solid #dee2e6; padding: 20px; min-height: 100px; background-color: rgba(0,0,0,0.1); border-radius: 0.25rem; font-family: monospace; word-break: break-all;"></div>
            </form>
        </div>
    </div>

</div>

<script>
    (function() {
        const $form = $("#stringgen");
        const $alphanumeric = $form.find("#a");
        const $alphanumericRow = $form.find('.stringgen-charset-row[data-charset="a"]');
        const otherThanNumbers = "#l, #u, #s, #e, #x, #X, #c";
        const nonHexSets = "#a, #n, #l, #u, #s, #e";

        function syncAlphanumericOption(immediate) {
            const hideAlphanumeric = $form.find(otherThanNumbers).is(":checked");
            if (hideAlphanumeric) {
                $alphanumeric.prop("checked", false).prop("disabled", true);
                immediate ? $alphanumericRow.hide() : $alphanumericRow.slideUp();
            } else {
                $alphanumeric.prop("disabled", false);
                immediate ? $alphanumericRow.show() : $alphanumericRow.slideDown();
            }
        }

        $form.find("#c").on("change", function() {
            if ($(this).is(":checked")) {
                $("#cchars").slideDown();
            } else {
                $("#cchars").slideUp();
            }
        });

        // Hex is a complete set on its own: picking one case clears the other
        // built-in sets (custom characters stay) so the output is pure hex.
        $form.find("#x, #X").on("change", function() {
            if (!$(this).is(":checked")) return;
            $form.find(nonHexSets).prop("checked", false);
            $form.find(this.id === "x" ? "#X" : "#x").prop("checked", false);
        });

        $form.find(otherThanNumbers).on("change", function() {
            syncAlphanumericOption(false);
        });
        syncAlphanumericOption(true);
    })();
</script>