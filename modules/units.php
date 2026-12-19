<?php
/**
 * Unit Converter – measurement units only (Volume, Length, Weight, Temperature, etc.).
 * Currency has its own module: Math → Currency Converter.
 * Math → Units
 */
?>
<div id="units" class="content">
    <div class="card card-primary">
        <h1 class="card-header"><?= icon('ruler') ?> Unit Converter</h1>
        <div class="card-body">
            <p class="text-muted mb-4">Choose a category, enter a value and source unit, then convert.</p>
            <ul class="nav nav-tabs mb-4" id="unitsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-volume" data-bs-toggle="tab" data-bs-target="#pane-volume" type="button" role="tab"><?= icon('box') ?> Volume</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-length" data-bs-toggle="tab" data-bs-target="#pane-length" type="button" role="tab"><?= icon('ruler') ?> Length</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-weight" data-bs-toggle="tab" data-bs-target="#pane-weight" type="button" role="tab"><?= icon('gauge') ?> Weight & mass</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-temperature" data-bs-toggle="tab" data-bs-target="#pane-temperature" type="button" role="tab"><?= icon('thermometer') ?> Temperature</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-energy" data-bs-toggle="tab" data-bs-target="#pane-energy" type="button" role="tab"><?= icon('flame') ?> Energy</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-area" data-bs-toggle="tab" data-bs-target="#pane-area" type="button" role="tab"><?= icon('grid-3x3') ?> Area</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-speed" data-bs-toggle="tab" data-bs-target="#pane-speed" type="button" role="tab"><?= icon('gauge') ?> Speed</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-time" data-bs-toggle="tab" data-bs-target="#pane-time" type="button" role="tab"><?= icon('clock') ?> Time</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-power" data-bs-toggle="tab" data-bs-target="#pane-power" type="button" role="tab"><?= icon('zap') ?> Power</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-data" data-bs-toggle="tab" data-bs-target="#pane-data" type="button" role="tab"><?= icon('hard-drive') ?> Data</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-pressure" data-bs-toggle="tab" data-bs-target="#pane-pressure" type="button" role="tab"><?= icon('gauge') ?> Pressure</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-angle" data-bs-toggle="tab" data-bs-target="#pane-angle" type="button" role="tab"><?= icon('pentagon') ?> Angle</button>
                </li>
            </ul>

            <div class="tab-content" id="unitsTabContent">
                <?php
                $mathTabs = ['volume', 'length', 'weight', 'temperature', 'energy', 'area', 'speed', 'time', 'power', 'data', 'pressure', 'angle'];
                foreach ($mathTabs as $cat):
                ?>
                <div class="tab-pane fade<?= $cat === 'volume' ? ' show active' : '' ?>" id="pane-<?= $cat ?>" role="tabpanel">
                    <form class="form units-math-form" data-category="<?= $cat ?>" data-action="units">
                        <input type="hidden" name="action" value="units">
                        <input type="hidden" name="units_category" value="<?= $cat ?>">
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label"><strong>Value</strong></label>
                                <input type="number" data-number-format="decimal" name="units_value" class="form-control form-control-lg" step="any" placeholder="Enter number" required style="font-family: monospace;">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label"><strong>From unit</strong></label>
                                <select name="units_from" class="form-select form-select-lg units-from-select" style="font-family: monospace;"></select>
                            </div>
                        </div>
                        <button type="submit" class="genBtn btn btn-success btn-lg my-3"><?= icon('refresh-cw') ?> Convert</button>
                        <div class="responseDiv units-response"></div>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    // Conversion data: each unit has [label, factor to base]. value_in_base = value * factor.
    var UNITS = {
        volume: { base: 'L', units: { 'L': ['liter (L)', 1], 'mL': ['milliliter (mL)', 0.001], 'gal': ['gallon (US)', 3.78541], 'qt': ['quart (US)', 0.946353], 'pt': ['pint (US)', 0.473176], 'cup': ['cup (US)', 0.236588], 'floz': ['fluid ounce (US)', 0.0295735], 'm3': ['cubic meter', 1000], 'ft3': ['cubic foot', 28.3168], 'in3': ['cubic inch', 0.0163871] }},
        length: { base: 'm', units: { 'm': ['meter', 1], 'km': ['kilometer', 1000], 'cm': ['centimeter', 0.01], 'mm': ['millimeter', 0.001], 'mi': ['mile', 1609.34], 'yd': ['yard', 0.9144], 'ft': ['foot', 0.3048], 'in': ['inch', 0.0254], 'nmi': ['nautical mile', 1852] }},
        weight: { base: 'kg', units: { 'kg': ['kilogram', 1], 'g': ['gram', 0.001], 'mg': ['milligram', 0.000001], 'lb': ['pound', 0.453592], 'oz': ['ounce', 0.0283495], 't_metric': ['ton (metric)', 1000, 't'], 't_us': ['ton (US)', 907.185, 'short ton'] }},
        temperature: { special: true }, // handled separately
        energy: { base: 'J', units: { 'J': ['joule', 1], 'kJ': ['kilojoule', 1000], 'cal': ['calorie', 4.184], 'kcal': ['kilocalorie', 4184], 'kWh': ['kilowatt-hour', 3600000], 'eV': ['electronvolt', 1.602e-19], 'BTU': ['BTU', 1055.06] }},
        area: { base: 'm2', units: { 'm2': ['square meter', 1], 'km2': ['square kilometer', 1e6], 'ft2': ['square foot', 0.092903], 'in2': ['square inch', 0.00064516], 'ha': ['hectare', 10000], 'acre': ['acre', 4046.86] }},
        speed: { base: 'm/s', units: { 'm/s': ['meter/second', 1], 'km/h': ['kilometer/hour', 0.277778], 'mph': ['mile/hour', 0.44704], 'knot': ['knot', 0.514444], 'ft/s': ['foot/second', 0.3048] }},
        time: { base: 's', units: { 's': ['second', 1], 'min': ['minute', 60], 'h': ['hour', 3600], 'd': ['day', 86400], 'w': ['week', 604800], 'mo': ['month (30 d)', 2592000], 'y': ['year (365 d)', 31536000] }},
        power: { base: 'W', units: { 'W': ['watt', 1], 'kW': ['kilowatt', 1000], 'hp_metric': ['horsepower (metric)', 735.499, 'PS'], 'hp_us': ['horsepower (US)', 745.7, 'hp'], 'BTU/h': ['BTU/hour', 0.293071] }},
        data: {
            base: 'B',
            units: {
                'b': ['bit', 0.125], 'kb': ['kilobit', 125], 'Mb': ['megabit', 125000], 'Gb': ['gigabit', 125000000], 'Tb': ['terabit', 125000000000],
                'Kib': ['kibibit', 128], 'Mib': ['mebibit', 131072], 'Gib': ['gibibit', 134217728], 'Tib': ['tebibit', 137438953472],
                'B': ['byte', 1], 'KB': ['kilobyte', 1000], 'MB': ['megabyte', 1e6], 'GB': ['gigabyte', 1e9], 'TB': ['terabyte', 1e12],
                'KiB': ['kibibyte', 1024], 'MiB': ['mebibyte', 1048576], 'GiB': ['gibibyte', 1073741824], 'TiB': ['tebibyte', 1099511627776]
            },
            groups: [
                { label: 'Bits (decimal)', keys: ['b', 'kb', 'Mb', 'Gb', 'Tb'] },
                { label: 'Bits (binary)', keys: ['Kib', 'Mib', 'Gib', 'Tib'] },
                { label: 'Bytes (decimal)', keys: ['B', 'KB', 'MB', 'GB', 'TB'] },
                { label: 'Bytes (binary)', keys: ['KiB', 'MiB', 'GiB', 'TiB'] }
            ]
        },
        pressure: { base: 'Pa', units: { 'Pa': ['pascal', 1], 'kPa': ['kilopascal', 1000], 'bar': ['bar', 100000], 'psi': ['psi', 6894.76], 'atm': ['atmosphere', 101325], 'mmHg': ['mmHg', 133.322], 'inHg': ['inHg', 3386.39] }},
        angle: { base: 'deg', units: { 'deg': ['degree', 1], 'rad': ['radian', 57.2958], 'grad': ['gradian', 0.9], 'arcmin': ['arcminute', 0.0166667], 'arcsec': ['arcsecond', 0.000277778] }}
    };

    var TEMPERATURE_UNITS = {
        C: ['Celsius', 1],
        F: ['Fahrenheit', 1],
        K: ['Kelvin', 1]
    };

    function getUnitShortName(unitKey, unit) {
        return unit[2] || (unitKey.indexOf('_') === -1 ? unitKey : '');
    }

    function formatUnitLabel(unitKey, unit) {
        var label = unit[0];
        var shortName = getUnitShortName(unitKey, unit);
        var normalizedLabel = label.toLowerCase();
        var normalizedShortName = shortName.toLowerCase();
        var alreadyShown = normalizedLabel === normalizedShortName ||
            normalizedLabel.indexOf('(' + normalizedShortName + ')') !== -1 ||
            normalizedLabel.indexOf(normalizedShortName + ' ') === 0;

        return shortName && !alreadyShown ? label + ' (' + shortName + ')' : label;
    }

    function optionHtml(unitKey, unit) {
        return '<option value="' + unitKey + '">' + formatUnitLabel(unitKey, unit) + '</option>';
    }

    function fillSelect(selectEl, category) {
        var data = UNITS[category];
        if (!data || data.special) return;
        var opts = [];
        if (data.groups && data.groups.length) {
            data.groups.forEach(function(group) {
                opts.push('<optgroup label="' + group.label + '">');
                group.keys.forEach(function(k) {
                    if (data.units[k]) opts.push(optionHtml(k, data.units[k]));
                });
                opts.push('</optgroup>');
            });
        } else {
            for (var k in data.units) {
                opts.push(optionHtml(k, data.units[k]));
            }
        }
        selectEl.innerHTML = opts.join('');
    }

    function fillTemperatureSelect(selectEl) {
        var opts = [];
        for (var k in TEMPERATURE_UNITS) {
            opts.push('<option value="' + k + '">' + formatUnitLabel(k, TEMPERATURE_UNITS[k]) + '</option>');
        }
        selectEl.innerHTML = opts.join('');
    }

    function copyableRow(val, id) {
        var id = 'uc_' + (id || Date.now() + '_' + Math.random().toString(36).slice(2));
        var v = typeof val === 'number' ? (Number.isInteger(val) ? val : Number(val.toPrecision(10))) : val;
        return '<div class="copyable-content" style="padding:8px;gap:6px;min-width:0;">' +
            '<div class="copyable-body" id="' + id + '" style="max-height:none;overflow:visible;">' + window.randNumber.html(v) + '</div>' +
            '<div class="copyable-actions"><button type="button" class="btn btn-sm <?= btnClass('light') ?>" onclick="copyToClipboard(\'' + id + '\', this)"><i class="icon-copy"></i> Copy</button></div></div>';
    }

    function copyableRowWithUnit(val, unitLabel, id) {
        var id = 'uc_' + (id || Date.now() + '_' + Math.random().toString(36).slice(2));
        var v = typeof val === 'number' ? (Number.isInteger(val) ? val : Number(val.toPrecision(10))) : val;
        var displayText = window.randNumber.html(v) + ' <span style="color: #a0aec0; font-weight: 600;">' + unitLabel + '</span>';
        return '<div class="copyable-content" style="padding:8px;gap:6px;min-width:0;">' +
            '<div class="copyable-body" id="' + id + '" style="max-height:none;overflow:visible;">' + displayText + '</div>' +
            '<div class="copyable-actions"><button type="button" class="btn btn-sm <?= btnClass('light') ?>" onclick="copyToClipboard(\'' + id + '\', this)"><i class="icon-copy"></i> Copy</button></div></div>';
    }

    function renderTable(caption, rows) {
        var html = '<div class="table-responsive"><table class="table table-dark table-striped table-hover align-middle mb-0" style="border: 1px solid #334155;">';
        html += '<caption class="text-start fw-bold" style="caption-side: top; color: var(--bs-body-color);">' + caption + '</caption>';
        html += '<thead><tr><th>Conversion</th></tr></thead><tbody>';
        for (var i = 0; i < rows.length; i++) {
            var unitLabel = rows[i][0];
            var value = rows[i][1];
            html += '<tr><td style="max-width: 400px;">' + copyableRowWithUnit(value, unitLabel, 'r' + i) + '</td></tr>';
        }
        html += '</tbody></table></div>';
        return html;
    }

    function convertMath(category, value, fromKey) {
        value = parseFloat(value);
        if (isNaN(value)) return '<div class="alert alert-danger">Enter a valid number.</div>';

        if (category === 'temperature') {
            var C = fromKey === 'C' ? value : fromKey === 'F' ? (value - 32) / 1.8 : value - 273.15;
            var rows = [
                [formatUnitLabel('C', TEMPERATURE_UNITS.C), C],
                [formatUnitLabel('F', TEMPERATURE_UNITS.F), C * 1.8 + 32],
                [formatUnitLabel('K', TEMPERATURE_UNITS.K), C + 273.15]
            ];
            return renderTable(window.randNumber.html(value) + ' ' + fromKey, rows.map(function(r) { return [r[0], typeof r[1] === 'number' ? (r[1].toFixed(6)) : r[1]]; }));
        }

        var data = UNITS[category];
        if (!data || !data.units[fromKey]) return '<div class="alert alert-danger">Invalid unit.</div>';
        var baseValue = value * data.units[fromKey][1];
        var rows = [];
        for (var k in data.units) {
            if (k === fromKey) continue;
            var v = baseValue / data.units[k][1];
            rows.push([formatUnitLabel(k, data.units[k]), v]);
        }
        return renderTable(window.randNumber.html(value) + ' ' + formatUnitLabel(fromKey, data.units[fromKey]), rows);
    }

    // Populate "from unit" when tab is shown
    document.querySelectorAll('#unitsTab button[data-bs-toggle="tab"]').forEach(function(btn) {
        btn.addEventListener('show.bs.tab', function(e) {
            var targetId = e.target.getAttribute('data-bs-target').replace('#pane-', '');
            var pane = document.querySelector(e.target.getAttribute('data-bs-target'));
            var sel = pane ? pane.querySelector('.units-from-select') : null;
            if (sel && targetId !== 'currency') {
                if (targetId === 'temperature') {
                    fillTemperatureSelect(sel);
                } else {
                    fillSelect(sel, targetId);
                }
            }
        });
    });

    // First tab (volume) select filled on load if not currency
    var firstMathPane = document.querySelector('#pane-volume');
    if (firstMathPane) {
        var firstSel = firstMathPane.querySelector('.units-from-select');
        if (firstSel) fillSelect(firstSel, 'volume');
    }
    var tempPane = document.querySelector('#pane-temperature');
    if (tempPane) {
        var tempSel = tempPane.querySelector('.units-from-select');
        if (tempSel) fillTemperatureSelect(tempSel);
    }

    // Math form submit: prevent default and stop propagation so global .form handler doesn't POST
    document.querySelectorAll('.units-math-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            var cat = form.getAttribute('data-category');
            var val = $(form).find('[name="units_value"]').val();
            var from = form.querySelector('[name="units_from"]').value;
            var responseDiv = form.querySelector('.units-response');
            if (!responseDiv) return;
            responseDiv.innerHTML = '<div class="text-center py-3"><div class="spinner-border text-primary"></div><p class="text-muted mt-2">Converting...</p></div>';
            setTimeout(function() {
                responseDiv.innerHTML = convertMath(cat, val, from);
            }, 50);
        });
    });

})();
</script>
