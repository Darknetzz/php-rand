<?php
/**
 * Help text for each tool, shown in the shared help modal (index.php #moduleHelpModal).
 * Keys are module names (modules/<name>.php). Values are trusted HTML: h3.h5 sections,
 * p, ul/li, strong, em, code, kbd. A tool without an entry gets no help button.
 */
return [
    'token_calc' => <<<'HTML'
<h3 class="h5">Result</h3>
<p>The big number is the <code>o200k_base</code> token count, with a Claude estimate below it. Its colour goes from green to red as the text grows (red is around 100,000 tokens). <strong>Details</strong> (open by default) has all counts and the cost and context per model.</p>
<ul>
    <li><strong>All</strong> and the provider buttons (<strong>Anthropic</strong>, <strong>OpenAI</strong>, <strong>DeepSeek</strong>, <strong>Google</strong>, <strong>Qwen</strong>) show only those models; <strong>Models</strong> picks single models, with <strong>Select all</strong> / <strong>Select none</strong>.</li>
    <li>The cheapest model among those shown is marked. Your selection and whether Details is open are remembered in this browser.</li>
</ul>
<h3 class="h5 mt-4">Expected output tokens</h3>
<p>How many tokens you expect the model to write back. Output usually costs 5&ndash;6&times; as much as input, so this changes the total a lot.</p>
<ul>
    <li>The <strong>Output</strong> column is this number &times; the model's output price.</li>
    <li>It also counts toward the <strong>Context</strong> bar, because the reply has to fit in the context window along with the prompt.</li>
    <li>Leave it at 0 to price the prompt only. A short answer is a few hundred tokens; a long write-up is a few thousand.</li>
</ul>
<h3 class="h5 mt-4">Number of calls</h3>
<p>How many times you send this prompt, for example once per document in a batch, or per request per day.</p>
<ul>
    <li>Input and output cost are both multiplied by it, and the table heading shows &ldquo;&times; N calls&rdquo;.</li>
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
<p>These counts are exact, made with the model's real tokenizer:</p>
<ul>
    <li><strong>OpenAI GPT-5.x</strong>: tiktoken <code>o200k_base</code>.</li>
    <li><strong>DeepSeek V4.1 Flash</strong>, <strong>Gemma 4 26B</strong> and <strong>Qwen3.8 27B</strong>: the <code>tokenizer.json</code> published with each model.</li>
</ul>
<p>Counts marked &asymp; are estimates: Claude has no public offline tokenizer, and the GPT-6 encoding is not published. An exact model also shows &asymp; if the text has a stretch of more than 200,000 characters without a break (about 67,000 for Chinese or Japanese), which is too long to tokenize.</p>
<p>Every count is for the text only. BOS, role and chat-template tokens are not included, so a real chat request is slightly larger. Special tokens written in the text, such as <code>&lt;|im_end|&gt;</code>, count as ordinary text.</p>
<p>Line breaks are counted as <code>\n</code>, the way a prompt is usually sent, although the browser submits them as <code>\r\n</code>.</p>
<h3 class="h5 mt-4">Generate</h3>
<p>The <strong>Generate</strong> tab works the other way round: enter a number of tokens and pick a model, and it writes lorem ipsum of that length (up to 100,000 tokens). The result shows how many characters, words and paragraphs that is, coloured by size the same way.</p>
<ul>
    <li>GPT-5.x, DeepSeek, Gemma and Qwen: the text is exactly that many tokens.</li>
    <li>Claude and GPT-6: the text is sized so the Count tab shows the same &asymp; number for that model. It is still an estimate of what the real tokenizer would count.</li>
    <li>Each token in the text is highlighted, up to 20,000 tokens; longer text is shown plain. For Claude and GPT-6 the highlights are <code>o200k_base</code> tokens, so there are fewer or more of them than the number you asked for.</li>
    <li><strong>Count it</strong> sends the text to the Count tab, to compare costs or check the count.</li>
</ul>
<h3 class="h5 mt-4">Convert</h3>
<p>The <strong>Convert</strong> tab needs no text: enter a number of characters, words or tokens and the other two follow. The field you edited last is kept when you change the model or text type.</p>
<ul>
    <li><strong>English text</strong>: 4 characters or 0.75 words per token.</li>
    <li><strong>Source code</strong>: 3.6 characters or 0.4 words per token.</li>
    <li>Models estimated at more tokens than <code>o200k_base</code> (most Claude models, &times; 1.2) get fewer characters and words per token.</li>
</ul>
<p>Example: 750 words of English is about 1,000 tokens for GPT-5.5 and 1,200 for Claude Opus 5.5. These are averages, so real text differs, and other languages usually need more tokens.</p>
<p class="text-muted small mb-0">Costs use standard list prices (open-weight models: their maker's own API, DeepSeek off-peak) and leave out prompt caching, batch discounts and OpenAI's higher rates above 272K input tokens, so real bills can be lower or higher.</p>
HTML,
    'gen_number' => <<<'HTML'
<h3 class="h5">Range by</h3>
<p>Choose how you set the range the number is drawn from.</p>
<ul>
<li><strong>Numeric range (From / To)</strong>: any whole number from <strong>From</strong> to <strong>To</strong>, both included. Each value must be between &minus;1,000,000,000 and 1,000,000,000, and <strong>From</strong> cannot be greater than <strong>To</strong>. Defaults: 1 to 100.</li>
<li><strong>Digit range (min&ndash;max digits)</strong>: a number with a given count of digits, up to 50 digits.</li>
</ul>
<h3 class="h5 mt-4">Length (digit range only)</h3>
<ul>
<li><strong>Fixed length</strong>: every number has exactly <strong>Number of digits</strong> digits. 4 gives 1000&ndash;9999.</li>
<li><strong>Range (min&ndash;max)</strong>: numbers from <strong>Min digits</strong> to <strong>Max digits</strong> long. 2&ndash;4 gives 10&ndash;9999.</li>
</ul>
<p>Every number in the range is equally likely, so longer lengths come up far more often: with 2&ndash;4 digits, about 90% of results have 4 digits. A 1-digit number is 1&ndash;9 (never 0).</p>
<p>Up to 18 digits the server uses normal integer maths. Above 18 digits it switches to the GMP extension, and only <em>Any</em>, <em>Odd</em>, <em>Even</em>, <em>Palindromic</em>, <em>Prime</em> and <em>Composite</em> are allowed.</p>
<h3 class="h5 mt-4">Number type</h3>
<p>Limits the result to one kind of number inside the range. If the range holds no such number, you get a warning instead.</p>
<ul>
<li><strong>Any number</strong>: no filter.</li>
<li><strong>Prime only</strong> / <strong>Composite only</strong>: primes, or whole numbers of 2 or more that are not prime. On ranges wider than 100,000 numbers the tool tests random candidates (up to 50,000 tries) instead of listing every match.</li>
<li><strong>Odd only</strong> / <strong>Even only</strong>.</li>
<li><strong>Perfect square only</strong>: 1, 4, 9, 16&hellip; Only up to 18 digits.</li>
<li><strong>Palindromic only</strong>: reads the same both ways, such as 1221. Negative numbers never count.</li>
<li><strong>Fibonacci only</strong>: 1, 2, 3, 5, 8, 13&hellip; Only up to 18 digits.</li>
</ul>
<h3 class="h5 mt-4">Quantity and Separator</h3>
<ul>
<li><strong>Quantity</strong>: 1&ndash;500 numbers per run (default 1). Numbers are drawn independently, so repeats are possible.</li>
<li><strong>Separator</strong>: what goes between the numbers when you generate more than one: comma and space (default), newline, tab, space, pipe, or <strong>Custom&hellip;</strong> (up to 20 characters). With <em>Newline</em>, the numbers are padded on the left so they line up in a column.</li>
</ul>
<h3 class="h5 mt-4">Use custom seed</h3>
<p>By default numbers come from PHP's <code>random_int()</code>, which is cryptographically secure. Turn on <strong>Use custom seed</strong> and enter 1&ndash;17 digits in <strong>Seed value</strong> to switch to the seeded <code>mt_rand()</code>: the same seed and settings always give the same numbers, but they are not secure. If the seed is not 1&ndash;17 digits, the tool picks a seed for you, shows a warning, and shows the seed it used.</p>
<p class="text-muted small mb-0">Everything is generated on the server.</p>
HTML,
    'gen_string' => <<<'HTML'
<h3 class="h5">String Length and Number of Strings</h3>
<ul>
<li><strong>String Length</strong>: characters per string, 1&ndash;1,000,000 (default 10).</li>
<li><strong>Number of Strings</strong>: how many strings to make, 1&ndash;10,000 (default 1). Each one gets its own copy box.</li>
</ul>
<h3 class="h5 mt-4">Cryptographically Secure</h3>
<p>On by default: each character is picked with <code>random_int()</code>, which is safe for passwords, tokens and keys. Turn it off and <code>mt_rand()</code> is used instead, which is not secure. There is no reason to turn it off unless you need the old behaviour.</p>
<h3 class="h5 mt-4">Character Set Options</h3>
<p>Turn on the sets the string may use. All selected sets are merged into one pool with duplicates removed, so overlapping sets (for example <strong>Numbers</strong> and <strong>Hexadecimal</strong>) do not make some characters more likely.</p>
<ul>
<li><strong>Numbers</strong>, <strong>Lowercase letters</strong>, <strong>Uppercase letters</strong>: on by default.</li>
<li><strong>Alphanumeric</strong>: 0&ndash;9, a&ndash;z, A&ndash;Z in one switch. It is hidden while any set other than <strong>Numbers</strong> is on.</li>
<li><strong>Symbols</strong> and <strong>Extended symbols</strong>: the characters shown next to each switch.</li>
<li><strong>Hexadecimal (lowercase)</strong> / <strong>(uppercase)</strong>: 0&ndash;9 plus a&ndash;f or A&ndash;F. Turning one on clears the other built-in sets and the other hex case, so the result is pure hex.</li>
<li><strong>Custom characters</strong>: opens a box where you type extra characters to add to the pool. To use only your own characters, turn off all other sets.</li>
</ul>
<h3 class="h5 mt-4">Character Rules</h3>
<ul>
<li><strong>Avoid ambiguous characters</strong>: removes look-alikes (<code>0 O o 1 l I |</code>) from the pool.</li>
<li><strong>Min per type</strong>: the least number of <em>Numbers</em>, <em>Lowercase</em>, <em>Uppercase</em> or <em>Special</em> characters each string must contain. Empty or 0 means no minimum.</li>
<li><strong>Max per type</strong>: the most of each type allowed. Empty means no limit; 0 bans that type.</li>
</ul>
<p><em>Special</em> means any character that is not a digit or a letter. When limits are set, the required characters are placed first and the whole string is then shuffled, so they end up in random positions. The tool shows an error if the limits cannot be met, for example if the minimums add up to more than the length.</p>
<p>Example: length 16, all letters and numbers on, <strong>Min per type</strong> Numbers = 2, <strong>Max per type</strong> Special = 0 gives 16 letters and digits with at least two digits.</p>
<h3 class="h5 mt-4">Info button</h3>
<p>The blue info button under the results opens a table for each string with its MD5, SHA1, SHA256 and SHA512 hashes, the number of possible combinations (pool size to the power of the length) and the entropy in bits. With min/max limits, those two figures are an upper bound.</p>
HTML,
    'gen_passphrase' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>The tool picks words at random from the EFF large wordlist (7,776 words). Each word adds about 12.9 bits of entropy. Words are always picked on the server with <code>random_int()</code>; there is no seed option. The badge above the result shows the total entropy and a rough strength label.</p>
<h3 class="h5 mt-4">Options</h3>
<ul>
<li><strong>Number of words</strong>: 3&ndash;20 (default 6).</li>
<li><strong>Number of passphrases</strong>: 1&ndash;100 (default 1), one per line in the result.</li>
<li><strong>Separator</strong>: hyphen (default), space, dot, underscore or none.</li>
<li><strong>Capitalisation</strong>: <em>None</em> keeps all words lowercase; <em>First letter of each word</em> capitalises every word (adds no entropy); <em>Random words</em> capitalises each word with a 50% chance, which adds 1 bit per word.</li>
<li><strong>Append a digit (0&ndash;9)</strong>: adds one random digit at the end (about 3.3 bits).</li>
<li><strong>Append a symbol</strong>: adds one random symbol from <code>!@#$%^&amp;*?=+</code> at the end, after the digit if both are on.</li>
</ul>
<p>The digit and symbol are for sites that demand them. An extra word adds much more strength.</p>
<p>Example: 6 words with a hyphen and <em>Random words</em> capitalisation gives six words such as <code>word-Word-word-word-Word-word</code>, about 83.5 bits (6 &times; 12.9 + 6).</p>
HTML,
    'gen_image' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>The preview updates on every change; there is no submit button. Each change sends the settings to the server, which draws the image with PHP's GD extension. Use the <strong>Download</strong> button under the preview to save it. Your settings are kept in your browser (localStorage) and restored when you come back.</p>
<h3 class="h5 mt-4">Quick presets and Shuffle colors</h3>
<ul>
<li><strong>App icon</strong>: 512&times;512, rounded square, gradient, initials in capitals, font size 120, no border.</li>
<li><strong>Banner</strong>: 1200&times;400 rectangle, gradient, full text, font size 110, no border.</li>
<li><strong>Initials badge</strong>: 384&times;384 circle, solid fill, initials in capitals, font size 132, 8&nbsp;px border.</li>
<li><strong>Shuffle colors</strong>: picks random background, accent, text accent and border colours and sets the text colour to white. It changes nothing else.</li>
</ul>
<p>Presets do not change your colours, text or font.</p>
<h3 class="h5 mt-4">Content &amp; size</h3>
<ul>
<li><strong>Text</strong>: up to 500 characters. Press Enter for a new line. If empty, &ldquo;Rand&rdquo; is used.</li>
<li><strong>Width &times; height</strong>: 128&ndash;1600&nbsp;px each (default 512&times;512).</li>
<li><strong>Typeface</strong>: the TTF/OTF font files in the app's <code>fonts/</code> folder. With no fonts installed, a small built-in GD font is used and size, autofit and gradient text have no effect.</li>
<li><strong>Size (px)</strong> and the <strong>Scale</strong> slider: font size, 12&ndash;400&nbsp;px. They stay in sync.</li>
<li><strong>Autofit text in canvas</strong>: wraps long text and shrinks it to fit inside the image. <strong>Size</strong> then acts as the largest size allowed. Without it, lines break only where you pressed Enter and text can run off the edge.</li>
<li><strong>Nudge X</strong> / <strong>Y</strong>: move the text from the centre, &minus;400 to 400&nbsp;px. Positive X moves right, positive Y moves down. <strong>Reset nudge</strong> sets both to 0.</li>
</ul>
<h3 class="h5 mt-4">Look</h3>
<ul>
<li><strong>Export format</strong>: <em>PNG</em> (default) and <em>WebP</em> keep transparent corners; <em>JPEG</em> fills them with the background colour. If the server's GD lacks WebP or JPEG support, you get a PNG.</li>
<li><strong>Border</strong>: <strong>Enable border</strong> shows a width field (0&ndash;24&nbsp;px) and a colour picker. The border is drawn along the edges of the canvas.</li>
<li><strong>Background</strong>: with <strong>Gradient background</strong> off, the image is filled with <strong>Background</strong> only. With it on (default), it blends from <strong>Background</strong> towards <strong>Accent</strong> at the bottom; <strong>Gradient blend</strong> sets how far (0% = flat, 100% = full accent at the bottom).</li>
<li><strong>Text fill</strong>: solid <strong>Text</strong> colour, or with <strong>Gradient text fill</strong> on, a top-to-bottom blend into <strong>Text accent</strong>, with its own <strong>Gradient blend</strong>.</li>
<li><strong>Mask shape</strong>: <em>Rounded square</em> (default), <em>Rectangle</em> or <em>Circle</em>. On a non-square canvas the circle becomes an ellipse.</li>
</ul>
<p>The shuffle button next to each colour picker sets just that colour to a random value.</p>
<h3 class="h5 mt-4">Text transform</h3>
<ul>
<li><strong>ALL CAPS</strong>: shows the text in capitals.</li>
<li><strong>Use initials only</strong>: keeps the first letter of each word, at most 4 (&ldquo;Rand Studio&rdquo; becomes &ldquo;RS&rdquo;).</li>
</ul>
<p class="text-muted small mb-0">The download file is named after the first line of the displayed text, for example <code>rs.png</code>.</p>
HTML,
    'colour_gen' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Colours are made in your browser with <code>crypto.getRandomValues()</code>; nothing is sent to the server. A new set appears when the page loads and each time you press <strong>Generate</strong>, change the mode or change the scheme.</p>
<h3 class="h5 mt-4">Mode</h3>
<ul>
<li><strong>Single colour</strong>: one fully random colour.</li>
<li><strong>Palette</strong> (default): five colours built from the chosen <strong>Scheme</strong>.</li>
</ul>
<h3 class="h5 mt-4">Scheme (palette only)</h3>
<p>Each scheme starts from a random base hue and adds a little random variation to every colour.</p>
<ul>
<li><strong>Random</strong>: five unrelated random colours.</li>
<li><strong>Analogous</strong> (default): neighbouring hues, about 20&deg; apart.</li>
<li><strong>Complementary</strong>: the base hue and its opposite (180&deg;), alternating, from dark to light.</li>
<li><strong>Triadic</strong>: three hues 120&deg; apart.</li>
<li><strong>Monochrome</strong>: one hue in five steps from dark to light.</li>
</ul>
<h3 class="h5 mt-4">Locking colours</h3>
<p>Click the lock icon on a swatch to keep it when you generate again; only unlocked swatches change. In a palette, the first locked colour's hue becomes the base hue, so the new colours fit around it.</p>
<h3 class="h5 mt-4">Values and CSS variables</h3>
<p>Each swatch shows its HEX, RGB and HSL value with a copy button. Below, a <code>:root</code> block lists every colour as a CSS variable plus an <code>-rgb</code> variant, which you can copy or download as a <code>.css</code> file.</p>
<ul>
<li><strong>CSS variable prefix</strong>: the variable name stem (default <code>color</code>, up to 40 characters). Letters are lowercased and other characters become hyphens.</li>
</ul>
<p>Example: prefix <code>brand</code> with a palette gives <code>--brand-1</code> to <code>--brand-5</code> and <code>--brand-1-rgb</code> to <code>--brand-5-rgb</code>. In single-colour mode you get <code>--brand</code> and <code>--brand-rgb</code>.</p>
HTML,
    'qrcode' => <<<'HTML'
<h3 class="h5">Input Data</h3>
<p>The text, URL or other data to encode, up to 4,000 bytes. Spaces and line breaks at the start and end are removed. The code is made on the server with a bundled library; nothing is sent to an outside QR service.</p>
<h3 class="h5 mt-4">QR Code Settings</h3>
<ul>
<li><strong>Size</strong>: 200, 300 (default), 400 or 500 pixels square. This is the size of the downloaded PNG.</li>
<li><strong>Error Correction Level</strong>: how much of the code can be damaged or covered and still scan: L ~7%, M ~15% (default), Q ~25%, H ~30%. Higher levels make the pattern denser for the same data.</li>
<li><strong>Margin</strong>: the blank border (quiet zone) around the code, in modules: 0, 2, 4 (default) or 8.</li>
<li><strong>Foreground</strong> / <strong>Background</strong>: the module and background colours (default black on white).</li>
</ul>
<h3 class="h5 mt-4">Result</h3>
<p>Press <strong>Generate QR Code</strong>. You get the image, a <strong>Download PNG</strong> button (saved as <code>qrcode.png</code>), the encoded data and a summary of the settings used.</p>
HTML,
    'gen_id' => <<<'HTML'
<h3 class="h5">Generate</h3>
<p>Makes random IDs on the server, using <code>random_bytes()</code> (cryptographically secure). The result is one ID per line in a single copy box.</p>
<ul>
<li><strong>ID Type</strong>:
<ul>
<li><em>UUIDv4</em>: 36 characters, 122 random bits, such as <code>a8213467-a34d-480c-9cc9-3bd359572d30</code>.</li>
<li><em>ULID</em>: 26 characters in Crockford Base32. The first 10 encode the current time in milliseconds, so ULIDs made later sort after earlier ones; the other 16 are random (80 bits).</li>
<li><em>NanoID</em>: URL-safe characters (<code>A&ndash;Z a&ndash;z 0&ndash;9 _ -</code>), all random.</li>
</ul></li>
<li><strong>Quantity</strong>: 1&ndash;500 IDs (default 5).</li>
<li><strong>NanoID length</strong>: 6&ndash;128 characters (default 21, about 126 bits). Shown only for NanoID.</li>
<li><strong>Uppercase output</strong>: converts the IDs to capitals. When off, each type keeps its normal case: UUIDs lowercase, ULIDs uppercase, NanoIDs mixed. Uppercasing a NanoID merges upper- and lowercase letters, so it has fewer possible values.</li>
<li><strong>Show pattern notation</strong>: adds a regular expression that matches the chosen format to the <strong>Key format</strong> box. It does not change the output.</li>
</ul>
<h3 class="h5 mt-4">Decode timestamp</h3>
<p>Reads the fields and embedded time out of an existing ID.</p>
<ul>
<li><strong>ID</strong>: paste the ID. A <code>urn:uuid:</code> prefix or curly braces around a UUID are removed for you.</li>
<li><strong>Type</strong>: <em>Auto-detect</em> (default) tries UUID first (32 hex digits, hyphens optional), then ULID (26 Crockford Base32 characters), then Snowflake (a number of up to 20 digits). Pick a type to force it; the tool then shows an error if the ID does not fit that type.</li>
<li><strong>Snowflake epoch</strong>: the start date the Snowflake time counts from: <em>Twitter / X</em> (default), <em>Discord</em>, <em>Unix (0)</em> or <em>Custom&hellip;</em>, where you enter the epoch as Unix milliseconds. The wrong epoch gives a wrong date.</li>
<li><strong>Show time in</strong>: the time zone for the decoded time. It starts at your browser's time zone.</li>
</ul>
<p>Only UUID versions 1, 6 and 7 carry a time; other versions show their version and variant only. For a Snowflake the tool also shows the machine ID and sequence number. The time is shown in UTC, in your chosen zone, as ISO 8601, as Unix milliseconds, and relative to now.</p>
HTML,
    'spin_the_wheel' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Type your options under <strong>Wheel Items</strong> and click <strong>SPIN</strong> in the middle of the wheel. The wheel redraws as you type. The spin and the winner are worked out in your browser with <code>Math.random()</code>, which is fine for games but not cryptographically secure. The winner appears below the wheel.</p>
<h3 class="h5 mt-4">Items</h3>
<ul>
<li>An empty item still gets a slice, labelled &ldquo;Item #N&rdquo;, and can win.</li>
<li><strong>Add Item</strong>: adds a new row.</li>
<li>The trash button removes a row. The wheel always keeps at least 2 items.</li>
<li><strong>Clear All</strong>: goes back to two empty items with weight 1.</li>
</ul>
<h3 class="h5 mt-4">Use weights</h3>
<p>Shows a weight field (a whole number, 1 or more) next to each item. An item's chance of winning is its weight divided by the total of all weights, and its slice is drawn that size. With weights on, the winner is chosen first and the wheel is steered to land on it.</p>
<p>Example: A = 3, B = 1 gives A a 75% chance and B 25%.</p>
<h3 class="h5 mt-4">Split into slices</h3>
<p>Only works with <strong>Use weights</strong> on. Each weight unit becomes its own equal slice, spread around the wheel instead of one big block, so A = 3, B = 1 is drawn as A, B, A, A. The odds stay the same.</p>
<p class="text-muted small mb-0">Without weights, every slice is the same size and the winner is the slice under the pointer when the wheel stops.</p>
<h3 class="h5 mt-4">Sounds</h3>
<p>The wheel ticks as slices pass the pointer and plays a short tune for the winner. The speaker button at the top turns sounds off or on for all tools, as does <strong>Sounds</strong> in the sidebar settings. The choice is remembered in your browser.</p>
HTML,
    'dice_roller' => <<<'HTML'
<h3 class="h5">Number of dice and Sides per die</h3>
<p>The simple way to roll: <strong>Number of dice</strong> 1&ndash;100 (default 1) and <strong>Sides per die</strong> 2&ndash;1000 (default 6). The result shows each die and, for more than one, the total.</p>
<h3 class="h5 mt-4">Dice notation</h3>
<p>Optional. If you fill this in, it is used instead of the two fields above. Spaces and capitals are ignored.</p>
<ul>
<li><code>NdS</code>: roll N dice with S sides, such as <code>3d6</code>. <code>d20</code> means one die.</li>
<li><code>d%</code>: a d100.</li>
<li><code>+K</code> / <code>-K</code>: add or subtract a fixed number, up to 1,000,000.</li>
<li>Join groups with <code>+</code> or <code>-</code>: <code>1d20+2d6+3</code>.</li>
<li><code>khN</code> / <code>klN</code>: keep the N highest or lowest dice of that group. <code>kN</code> means <code>khN</code>.</li>
<li><code>dhN</code> / <code>dlN</code>: drop the N highest or lowest dice. <code>dN</code> after a die size means <code>dlN</code>.</li>
</ul>
<p>Limits: up to 100 characters, 20 dice groups and 100 dice in total per roll. Dropped dice are shown in parentheses and dimmed, and do not count towards the total.</p>
<p>Example: <code>4d6kh3+3</code> might give <code>[6, 5, 3, (1)] + 3 = 17</code>.</p>
<h3 class="h5 mt-4">Use custom seed</h3>
<p>By default rolls use PHP's <code>random_int()</code> on the server, which is cryptographically secure. With <strong>Use custom seed</strong> on and a seed of 1&ndash;17 digits, the roll uses seeded <code>mt_rand()</code>: the same seed and dice give the same rolls, but they are not secure. An invalid seed is replaced with a generated one, and the tool shows the seed it used.</p>
<h3 class="h5 mt-4">Recent results</h3>
<p>Your last 20 rolls are listed below the form. They are kept in your browser only. <strong>Clear history</strong> empties the list. Times are relative, such as <em>5 minutes ago</em>; hover over or click one for the full date.</p>
<h3 class="h5 mt-4">Sounds</h3>
<p>The dice clack as they bounce. The speaker button at the top turns sounds off or on for all tools, as does <strong>Sounds</strong> in the sidebar settings. The choice is remembered in your browser.</p>
HTML,
    'coin_flip' => <<<'HTML'
<h3 class="h5">Options</h3>
<ul>
<li><strong>Number of coins</strong>: 1&ndash;100 (default 1). With more than one, the result also counts heads and tails.</li>
<li><strong>Use custom seed</strong>: flips use PHP's <code>random_int()</code> on the server, which is cryptographically secure. Turn this on and enter 1&ndash;17 digits to use seeded <code>mt_rand()</code> instead, so the same seed gives the same flips (not secure). An invalid seed is replaced with a generated one and shown.</li>
</ul>
<h3 class="h5 mt-4">Recent results</h3>
<p>Your last 20 flips are listed below the form, with a running heads/tails tally and percentages. The tally keeps counting after old flips drop off the list. Both are kept in your browser only; <strong>Clear history</strong> resets them. Times are relative, such as <em>5 minutes ago</em>; hover over or click one for the full date.</p>
<h3 class="h5 mt-4">Sounds</h3>
<p>The coins ring when flipped and clink as they land. The speaker button at the top turns sounds off or on for all tools, as does <strong>Sounds</strong> in the sidebar settings. The choice is remembered in your browser.</p>
HTML,
    'card_draw' => <<<'HTML'
<h3 class="h5">Options</h3>
<ul>
<li><strong>Number of cards</strong>: 1&ndash;52 (default 5), or 1&ndash;54 with jokers. Each draw uses a freshly shuffled full deck, and cards are dealt without replacement, so one draw never contains the same card twice.</li>
<li><strong>Include two jokers (54 cards)</strong>: adds a red and a black joker to the deck.</li>
<li><strong>Use custom seed</strong>: the deck is shuffled on the server with PHP's <code>random_int()</code>, which is cryptographically secure. Turn this on and enter 1&ndash;17 digits to use seeded <code>mt_rand()</code> instead, so the same seed gives the same cards (not secure). An invalid seed is replaced with a generated one and shown.</li>
</ul>
<h3 class="h5 mt-4">Result</h3>
<p>The cards are dealt on screen, with a copyable list such as <code>A&spades;, 10&hearts;, Red joker</code>. Your last 20 draws are listed under <strong>Recent results</strong>, kept in your browser only; <strong>Clear history</strong> empties the list. Times are relative, such as <em>5 minutes ago</em>; hover over or click one for the full date.</p>
<h3 class="h5 mt-4">Sounds</h3>
<p>Each card snaps as it is dealt. The speaker button at the top turns sounds off or on for all tools, as does <strong>Sounds</strong> in the sidebar settings. The choice is remembered in your browser.</p>
HTML,
    'magic_8ball' => <<<'HTML'
<h3 class="h5">Options</h3>
<ul>
<li><strong>Your question</strong>: optional, up to 200 characters. It is shown with the answer and in the history, but does not affect the answer.</li>
<li><strong>Answers</strong>: <em>8-ball</em> (default) picks one of 20 answers: 10 positive, 5 neutral and 5 negative. <em>Plain yes / no</em> gives Yes or No with equal odds.</li>
<li><strong>Use custom seed</strong>: answers are picked on the server with PHP's <code>random_int()</code>. Turn this on and enter 1&ndash;17 digits to use seeded <code>mt_rand()</code>, so the same seed always gives the same answer. An invalid seed is replaced with a generated one and shown.</li>
</ul>
<p>Press <strong>Shake</strong> to get an answer. Your last 20 answers are listed under <strong>Recent results</strong>, kept in your browser only; <strong>Clear history</strong> empties the list. Times are relative, such as <em>5 minutes ago</em>; hover over or click one for the full date.</p>
<h3 class="h5 mt-4">Sounds</h3>
<p>The ball sloshes when shaken, and the chime with the answer differs for positive, neutral and negative answers. The speaker button at the top turns sounds off or on for all tools, as does <strong>Sounds</strong> in the sidebar settings. The choice is remembered in your browser.</p>
HTML,
    'placeholder_data' => <<<'HTML'
<h3 class="h5">Lorem ipsum</h3>
<p>Generates filler text on the server.</p>
<ul>
<li><strong>How many</strong> and <strong>Of</strong>: the amount and the unit. Limits depend on the unit: up to 50 paragraphs, 500 sentences or 5,000 words (hover a unit to see its limit).</li>
<li>Each paragraph has 4&ndash;7 sentences and each sentence 6&ndash;14 words, with an occasional comma.</li>
<li><strong>Start with "Lorem ipsum dolor sit amet"</strong> (on by default): the text opens with the classic five words. In <strong>Words</strong> mode with fewer than five words you get only the first ones.</li>
</ul>
<p>The output label shows the word and character count.</p>
<h3 class="h5 mt-4">Fake data</h3>
<p>Generates rows of made-up test data on the server.</p>
<ul>
<li><strong>Fields</strong>: tick the columns you want (Name, Email and Phone by default). Columns appear in the fixed order of the checkboxes. At least one is required.</li>
<li><strong>Rows</strong>: 1&ndash;1,000.</li>
<li><strong>Format</strong>: <strong>Plain lines</strong> (one row per line, tab-separated, no header), <strong>CSV</strong> (with a header row of field keys) or <strong>JSON</strong> (a pretty-printed array of objects).</li>
</ul>
<p>The values are safe to use in tests: emails and URLs use reserved domains (<code>example.com</code>, <code>.test</code>), IPs come from the documentation ranges, phone numbers look like <code>+1 (NNN) 555-01NN</code>, MAC addresses are locally administered and dates fall between 2000-01-01 and today.</p>
<h3 class="h5 mt-4">Use custom seed</h3>
<p>Both tabs use a cryptographically secure generator (<code>random_int()</code>) by default. Turn on <strong>Use custom seed</strong> and enter a <strong>Seed value</strong> to switch to <code>mt_rand()</code>: the same seed and settings always give the same output, which is handy for repeatable fixtures.</p>
<ul>
<li>The seed must be 1&ndash;17 digits. An invalid seed is replaced by a generated one, with a warning showing the seed that was used.</li>
<li>Seeded output is not secure.</li>
</ul>
HTML,
    'list_shuffler' => <<<'HTML'
<h3 class="h5">Items</h3>
<p>Paste one item per line. Leading and trailing spaces are trimmed and blank lines are ignored. The counter above the box shows how many items you have.</p>
<ul>
<li>Up to 10,000 items and 1,000,000 bytes of text.</li>
<li><strong>Remove duplicate lines</strong>: drops repeated lines (exact, case-sensitive match after trimming) before randomizing, and reports how many were removed.</li>
</ul>
<h3 class="h5 mt-4">Mode</h3>
<ul>
<li><strong>Shuffle</strong>: returns the whole list in random order.</li>
<li><strong>Pick</strong>: returns <strong>Number to pick</strong> random items with no repeats (1 up to the number of items).</li>
<li><strong>Split into groups</strong>: shuffles, then deals the items round-robin into groups. Group sizes differ by at most one. You get one box per group plus an <strong>All groups</strong> box to copy everything at once.</li>
</ul>
<h3 class="h5 mt-4">Split by</h3>
<ul>
<li><strong>Number of groups</strong>: makes exactly that many groups.</li>
<li><strong>Items per group</strong>: makes as many groups as needed (number of items &divide; size, rounded up), then deals evenly, so the value is the largest group size.</li>
</ul>
<p>Example: 10 names with <strong>Items per group</strong> = 4 gives 3 groups of 4, 3 and 3.</p>
<h3 class="h5 mt-4">Use custom seed</h3>
<p>By default the shuffle uses <code>random_int()</code> (cryptographically secure). With a seed (1&ndash;17 digits) it uses <code>mt_rand()</code>, so the same list, settings and seed always give the same result. An invalid seed is replaced by a generated one, with a warning. Seeded results are not secure, so don't use them for draws where fairness matters.</p>
<h3 class="h5 mt-4">Sounds</h3>
<p>You hear a card riffle when the list is shuffled. The speaker button at the top turns sounds off or on for all tools, as does <strong>Sounds</strong> in the sidebar settings. The choice is remembered in your browser.</p>
HTML,
    'openssl' => <<<'HTML'
<h3 class="h5">What it does</h3>
<p>Encrypts or decrypts text on the server with PHP's <code>openssl_encrypt()</code> / <code>openssl_decrypt()</code>. <strong>Encrypt Data</strong> returns base64 ciphertext; <strong>Decrypt Data</strong> expects that base64 text as input. Below the result, <strong>Encryption Details</strong> shows the cipher, key and IV used, which you need to decrypt later.</p>
<h3 class="h5 mt-4">Input Data</h3>
<p>The plaintext to encrypt, or the base64 ciphertext to decrypt. Up to 1,000,000 characters.</p>
<h3 class="h5 mt-4">Cipher Method</h3>
<p>Every cipher the server's OpenSSL reports, default <code>aes-256-cbc</code>.</p>
<ul>
<li>Only ciphers that work through PHP's OpenSSL functions are listed. Modes it can't drive (CTS, XTS, key wrap, the HMAC-combined ones) are left out.</li>
<li>Ciphers without an IV (the <code>-ecb</code> ones and SIV) ignore the IV field.</li>
<li>Authenticated modes (<code>-gcm</code>, <code>-ccm</code>, <code>-ocb</code>, <code>-siv</code>, <code>chacha20-poly1305</code>) append their 16-byte authentication tag to the ciphertext before base64-encoding it, so the output alone is enough to decrypt. Decryption fails if the data was changed.</li>
</ul>
<h3 class="h5 mt-4">Encryption Key</h3>
<p>Used as raw bytes, with no key derivation: a key shorter than the cipher needs is padded with zero bytes, a longer one is cut off. Up to 1,000 characters.</p>
<ul>
<li>Leave it empty when encrypting to get a random key of the cipher's key length (letters and digits). It is shown in a warning and in the details box: keep it, you need it to decrypt.</li>
<li>Decrypting requires a key.</li>
</ul>
<h3 class="h5 mt-4">Initialization Vector (IV)</h3>
<p>Must be hexadecimal and exactly twice the cipher's IV length in bytes (32 hex characters for AES-CBC). Leave it empty when encrypting to get a random IV; it is shown in a warning and in the details box. Decrypting needs the same IV, so it is required there.</p>
<p>Example: encrypt <code>hello</code> with key <code>secret</code> and an empty IV, copy the result and the IV, then paste both back with the same key and press <strong>Decrypt Data</strong>.</p>
<p class="text-muted small mb-0">If decryption fails (wrong key, IV, cipher or changed data) you get an error instead of output. Your key and data are sent to the server for this request.</p>
HTML,
    'hash' => <<<'HTML'
<h3 class="h5">Input Text</h3>
<p>The text to hash, up to 100,000 characters. It is hashed on the server exactly as typed (UTF-8 bytes, including spaces and newlines).</p>
<h3 class="h5 mt-4">Hash Algorithm</h3>
<p><strong>All Available Algorithms</strong> (the default) lists the hash of the input under every algorithm the server's PHP supports (<code>hash_algos()</code>). Pick one to get just that hash. Output is lowercase hex.</p>
<h3 class="h5 mt-4">Rounds</h3>
<p>How many times the hash is applied, 1&ndash;1,000. Each round hashes the <em>hex text</em> of the previous result, not the raw bytes, so 2 rounds of SHA-256 equals <code>sha256(sha256_hex(input))</code>. Values outside the range are clamped.</p>
<p class="text-muted small mb-0">Repeated rounds of a fast hash are not a substitute for a password hash such as bcrypt or Argon2.</p>
HTML,
    'rot' => <<<'HTML'
<h3 class="h5">What it does</h3>
<p>Shifts each letter of the <strong>Input Text</strong> a fixed number of places through the alphabet, wrapping from Z back to A. Only the ASCII letters A&ndash;Z and a&ndash;z change; case is kept and digits, punctuation and other characters pass through as they are. Input is limited to 100,000 characters.</p>
<h3 class="h5 mt-4">Bruteforce Mode</h3>
<p>On by default. Shows all 26 rotations, ROT0 (unchanged) to ROT25, so you can spot the readable one when you don't know the shift.</p>
<h3 class="h5 mt-4">Number of Rotations</h3>
<p>Shown when <strong>Bruteforce Mode</strong> is off. Default 13 (ROT13). Any whole number works: it is reduced modulo 26, and a note tells you when that happened (for example 27 becomes 1 and -1 becomes 25).</p>
<p>ROT13 is its own inverse: applying it twice gives the original text. To undo a shift of <em>n</em>, rotate by 26 &minus; <em>n</em>.</p>
<p class="text-muted small mb-0">ROT ciphers hide text from a casual glance only; they are not encryption.</p>
HTML,
    'jwt' => <<<'HTML'
<h3 class="h5">Mode</h3>
<ul>
<li><strong>Decode</strong>: splits the <strong>JWT Token</strong> and shows its header and payload as JSON plus the raw signature. No secret needed and nothing is checked.</li>
<li><strong>Verify</strong>: decodes, then checks the HMAC signature with the <strong>Secret</strong>, and reports whether the <code>exp</code> claim (if present) has passed.</li>
<li><strong>Sign</strong>: builds a new token from <strong>Payload JSON</strong> and <strong>Header JSON</strong>.</li>
</ul>
<h3 class="h5 mt-4">Algorithm</h3>
<p>HS256, HS384 or HS512 (HMAC with SHA-256/384/512). Only used in <strong>Sign</strong> mode. <strong>Verify</strong> uses the <code>alg</code> from the token's own header and only accepts those three; tokens with RS256, ES256 and so on can be decoded but not verified.</p>
<h3 class="h5 mt-4">Secret</h3>
<p>The HMAC key, used as plain text (not base64-decoded). Required for Verify and Sign.</p>
<h3 class="h5 mt-4">Payload and header</h3>
<ul>
<li><strong>Payload JSON</strong> must be valid JSON. The default sample sets <code>iat</code> to the time the page loaded.</li>
<li><strong>Header JSON</strong> is optional. Your fields are merged over <code>{"typ":"JWT"}</code>, and <code>alg</code> is always set to the chosen algorithm, whatever you type.</li>
<li>The signed token appears with a button to copy it into the <strong>JWT Token</strong> field, so you can switch to Verify and check it.</li>
</ul>
<p class="text-muted small mb-0">Only <code>exp</code> is checked; <code>nbf</code>, <code>iat</code>, <code>aud</code> and <code>iss</code> are shown but not validated. Tokens and secrets are processed on the server for this request.</p>
HTML,
    'keypair' => <<<'HTML'
<h3 class="h5">Generation Mode</h3>
<ul>
<li><strong>Auto (Client preferred)</strong>: generates the keys in your browser with WebCrypto. It falls back to the server when you turn on a passphrase or the browser can't make the chosen key type (for example Ed25519 in an older browser).</li>
<li><strong>Client-side only (WebCrypto)</strong>: keys are made in the browser and never sent to the server. Passphrase protection is not available in this mode.</li>
<li><strong>Server-side only (OpenSSL)</strong>: keys are made by PHP's OpenSSL on the server.</li>
</ul>
<p>Auto and client-only need HTTPS (or <code>localhost</code>) and WebCrypto. Without them a banner appears and the mode is locked to server-side.</p>
<h3 class="h5 mt-4">Algorithm, RSA Bits, ECDSA Curve</h3>
<ul>
<li><strong>Ed25519</strong> (default): small, fast keys.</li>
<li><strong>RSA</strong>: uses <strong>RSA Bits</strong>, 2048, 3072 or 4096 (default). Larger keys take longer to generate.</li>
<li><strong>ECDSA</strong>: uses <strong>ECDSA Curve</strong>: prime256v1 (P-256, default), secp384r1 (P-384) or secp521r1 (P-521).</li>
</ul>
<p>Only the field for the chosen algorithm matters; the other is ignored. Ed25519 on the server needs a PHP build that supports it.</p>
<h3 class="h5 mt-4">Protect private key with a passphrase</h3>
<p>Off by default, so the private key is exported unencrypted. When on, the server encrypts the private key with AES-256-CBC under your passphrase (up to 256 characters). Store the passphrase safely: you can't recover the key without it.</p>
<h3 class="h5 mt-4">Output</h3>
<p>The public key (<code>BEGIN PUBLIC KEY</code>) and private key (<code>BEGIN PRIVATE KEY</code>, or <code>BEGIN ENCRYPTED PRIVATE KEY</code>) in PEM format, each with copy and download buttons. A note at the top says where the keys were generated.</p>
<h3 class="h5 mt-4">Sign / Verify</h3>
<p>Runs on the server with OpenSSL. The key type decides the hash: SHA-256 for RSA (PKCS#1 v1.5 padding), SHA-256/384/512 for ECDSA P-256/P-384/P-521, and Ed25519's own scheme for Ed25519.</p>
<ul>
<li><strong>Sign</strong>: paste the <strong>Message</strong> and a <strong>Private key (PEM)</strong>, plus <strong>Private key passphrase</strong> if it is encrypted. You get a base64 signature.</li>
<li><strong>Verify</strong>: paste the same <strong>Message</strong>, the matching <strong>Public key (PEM)</strong> and the <strong>Signature (base64)</strong>. The result is valid or not valid.</li>
<li>The message is signed byte for byte, so an extra space or newline makes verification fail. Messages are limited to 262,144 bytes.</li>
</ul>
<p class="text-muted small mb-0">In server mode and in Sign / Verify, private keys pass through the server for that request only. Use client-only mode if the key must never leave your browser.</p>
HTML,
    'ssh_keygen' => <<<'HTML'
<h3 class="h5">Generation Mode</h3>
<ul>
<li><strong>Auto (Client preferred)</strong>: for SSH keys, Auto always uses the server, so the OpenSSH public line is included.</li>
<li><strong>Client-side only (WebCrypto)</strong>: keys are made in your browser and never sent to the server, but you only get PEM output (no OpenSSH line) and no passphrase protection.</li>
<li><strong>Server-side only (OpenSSL)</strong>: keys are made by PHP's OpenSSL on the server.</li>
</ul>
<p>Client-only needs HTTPS (or <code>localhost</code>) and WebCrypto; without them the mode is locked to server-side and a banner explains why. The <strong>ssh-keygen detected</strong> badge refers to the server; generation itself doesn't need <code>ssh-keygen</code>, but the <strong>Verify Keys</strong> tab does for OpenSSH keys.</p>
<h3 class="h5 mt-4">Algorithm, RSA Bits, ECDSA Curve</h3>
<ul>
<li><strong>Ed25519</strong> (default): gives an <code>ssh-ed25519</code> line.</li>
<li><strong>RSA</strong>: 2048, 3072 or 4096 bits (default 4096); gives an <code>ssh-rsa</code> line.</li>
<li><strong>ECDSA</strong>: prime256v1, secp384r1 or secp521r1; gives an <code>ecdsa-sha2-nistp256/384/521</code> line.</li>
</ul>
<p>Only the field for the chosen algorithm is used.</p>
<h3 class="h5 mt-4">SSH Comment</h3>
<p>Text added to the end of the OpenSSH public line, typically <code>user@host</code>. Default <code>generated-by-phprand</code>, up to 200 characters. Leave it empty for no comment.</p>
<h3 class="h5 mt-4">Protect private key with a passphrase</h3>
<p>Off by default. When on, the server encrypts the private key with AES-256-CBC under your passphrase (up to 256 characters). Not available in client-only mode.</p>
<h3 class="h5 mt-4">Output</h3>
<p>Each key gets a card. <strong>Public key output</strong> switches between <strong>PEM</strong> and <strong>OpenSSH (one-line)</strong>: the same public key in two encodings. The OpenSSH line is what goes into <code>authorized_keys</code>. The private key is always shown below in PEM format (<code>BEGIN PRIVATE KEY</code>), not the <code>BEGIN OPENSSH PRIVATE KEY</code> format that <code>ssh-keygen</code> writes. Every item has copy and download buttons.</p>
<h3 class="h5 mt-4">Verify Keys</h3>
<p>Checks keys you already have, on the server. Nothing is stored.</p>
<ul>
<li><strong>Public key encoding</strong>: <strong>Auto-detect</strong> recognises PEM blocks and lines starting with <code>ssh-rsa</code>, <code>ssh-ed25519</code>, <code>ssh-dss</code> or <code>ecdsa-sha2-</code>. Force <strong>PEM</strong> or <strong>OpenSSH one-line</strong> if detection fails; in OpenSSH mode only the first non-empty line is used.</li>
<li><strong>Public key</strong>: a PEM key is checked with OpenSSL (type and size). An OpenSSH line is fingerprinted with <code>ssh-keygen -l -E sha256</code>, which needs <code>ssh-keygen</code> on the server.</li>
<li><strong>Private key (PEM)</strong>: optional. Reports the type, size and whether it is passphrase-protected. Enter <strong>Private key passphrase</strong> if it is encrypted. It must be a PEM key OpenSSL can read; the <code>BEGIN OPENSSH PRIVATE KEY</code> format is not supported.</li>
<li>With both a public and a private key, the tool tells you whether they belong together. For an OpenSSH line it first converts it to PEM with <code>ssh-keygen</code>.</li>
<li>Each field is limited to 512 KB.</li>
</ul>
HTML,
    'csr' => <<<'HTML'
<h3 class="h5">What it does</h3>
<p>Creates a new private key and a certificate signing request (CSR) for it on the server with OpenSSL. You send the CSR to a certificate authority and keep the private key. The CSR is signed with SHA-256. Every run makes a new key.</p>
<h3 class="h5 mt-4">Key type</h3>
<ul>
<li><strong>Algorithm</strong>: RSA (default), ECDSA or Ed25519. Ed25519 needs PHP support on the server, and many public CAs don't accept it.</li>
<li><strong>RSA key size</strong>: 2048, 3072 or 4096 bits (default 4096). Shown only for RSA.</li>
<li><strong>ECDSA curve</strong>: prime256v1 (P-256, default), secp384r1 or secp521r1. Shown only for ECDSA.</li>
</ul>
<h3 class="h5 mt-4">Certificate subject (DN)</h3>
<ul>
<li><strong>Common Name (CN)</strong> is required, usually the domain name (for example <code>example.com</code> or <code>*.example.com</code>).</li>
<li><strong>Email</strong>, <strong>Organization (O)</strong>, <strong>Organizational unit (OU)</strong>, <strong>State / province (ST)</strong> and <strong>Locality (L)</strong> are optional; empty fields are left out.</li>
<li><strong>Country (C)</strong> must be a two-letter code such as <code>US</code> or <code>NO</code>, or the CSR can't be created.</li>
</ul>
<p>The CSR contains only these subject fields; no Subject Alternative Name (SAN) extension is added. If your CA needs SANs, it usually adds them from the CN or its order form.</p>
<h3 class="h5 mt-4">Protect private key with a passphrase</h3>
<p>Off by default, so the private key is exported unencrypted. When on, the private key is encrypted with AES-256-CBC under your passphrase (up to 256 characters). Web servers then need the passphrase to load it.</p>
<h3 class="h5 mt-4">Output</h3>
<p>The CSR (<code>BEGIN CERTIFICATE REQUEST</code>), the public key and the private key, all PEM, each with copy and download buttons. Save the private key now: it isn't stored anywhere and you can't get it back.</p>
<p class="text-muted small mb-0">The private key is generated on the server for this request. For production certificates you may prefer to generate keys on the machine that will use them.</p>
HTML,
    'password_strength' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Type a password into <strong>Password</strong> and it is scored as you type by zxcvbn, which runs in your browser. The password is never sent to the server, saved or added to the history. The zxcvbn library is loaded from a CDN the first time you open the page; if that fails the check can't run.</p>
<ul>
<li>The eye button shows or hides the password.</li>
<li>Only the first 100 characters are checked.</li>
</ul>
<h3 class="h5 mt-4">Reading the result</h3>
<ul>
<li>The meter and label give a score from 0 to 4 (Very weak to Very strong), with the estimated number of guesses (as a power of ten) and the equivalent bits.</li>
<li>Below it, a warning and suggestions appear when zxcvbn finds a weakness.</li>
<li><strong>Estimated time to crack</strong>: the guess count turned into time for four attacks: an online login limited to 100 guesses per hour, an online login with no limit (10 per second), an offline attack on a slow hash like bcrypt (10,000 per second) and on a fast hash like MD5 (10 billion per second).</li>
<li><strong>What zxcvbn found</strong>: how the password was split into parts (common passwords, dictionary words, names, keyboard patterns, repeats, sequences, dates, random characters) and how many guesses each part costs.</li>
</ul>
<p class="text-muted small mb-0">zxcvbn estimates how an attacker who guesses common patterns first would do. A high score means no obvious pattern was found, not that the password is unbreakable; it can't know if the password has leaked.</p>
HTML,
    'pem_openssh' => <<<'HTML'
<h3 class="h5">Conversion Mode</h3>
<p>Converts a <em>public</em> key between the two encodings. Only the input box for the chosen mode is read; the other is ignored. Private keys are not supported.</p>
<ul>
<li><strong>PEM -&gt; OpenSSH</strong>: paste a <code>BEGIN PUBLIC KEY</code> block into <strong>Public Key (PEM)</strong>. PHP builds the one-line OpenSSH key itself, so <code>ssh-keygen</code> isn't needed. Supports RSA, ECDSA on P-256, P-384 and P-521, and Ed25519.</li>
<li><strong>OpenSSH -&gt; PEM</strong>: paste a line such as <code>ssh-ed25519 AAAA&hellip; comment</code> into <strong>Public Key (OpenSSH)</strong>. The server runs <code>ssh-keygen -e -m PKCS8</code>, so this mode only works when <code>ssh-keygen</code> is installed on the server.</li>
</ul>
<h3 class="h5 mt-4">SSH Comment (PEM -&gt; OpenSSH)</h3>
<p>Text appended to the OpenSSH line, default <code>generated-by-phprand</code>, up to 200 characters. Leave it empty for no comment. Not used for OpenSSH -&gt; PEM (PEM has no comment).</p>
<h3 class="h5 mt-4">Output</h3>
<p>The converted key with copy and download buttons (<code>converted.pub</code> or <code>converted-public.pem</code>).</p>
HTML,
    'crypto_diagnostics' => <<<'HTML'
<h3 class="h5">What it checks</h3>
<p><strong>Run Diagnostics</strong> shows what the key tools (Keypair, SSH Keygen, CSR, PEM / OpenSSH) can do on this server and in your browser. It has no options.</p>
<ul>
<li><strong>Available key algorithms</strong>: the key types PHP's OpenSSL offers here (RSA, ECDSA, and Ed25519 when supported).</li>
<li><strong>ssh-keygen binary</strong>: the path, or <em>Not found</em>. Without it, OpenSSH &rarr; PEM conversion and OpenSSH fingerprints in Verify Keys don't work.</li>
<li><strong>OpenSSL Keygen</strong>: actually generates a test key for each algorithm (RSA at 4,096 bits, so this can take a moment). <em>Warning</em> means the algorithm isn't available; <em>Error</em> means generation failed.</li>
<li><strong>OpenSSH Export</strong>: whether that test key could be turned into an OpenSSH public line.</li>
<li><strong>Client-side Crypto Diagnostics (Browser)</strong>: whether WebCrypto is available and the page is a secure context (HTTPS or <code>localhost</code>), plus your user agent. Both are needed for the client-side generation modes.</li>
</ul>
<p class="text-muted small mb-0">The test keys are thrown away and never shown.</p>
HTML,
    'base' => <<<'HTML'
<h3 class="h5">Input</h3>
<p>The text or encoded value to convert, up to 1,000,000 characters. Leading and trailing whitespace is ignored. The conversion runs on the server when you press <strong>Convert</strong>.</p>
<h3 class="h5 mt-4">Convert From and Convert To</h3>
<p>The two lists hold three kinds of format:</p>
<ul>
<li><strong>Text</strong> &ndash; the input's UTF-8 bytes.</li>
<li><strong>Base64 (encoding)</strong> &ndash; standard RFC 4648 Base64 of those bytes, with <code>=</code> padding.</li>
<li><strong>Base 2, 8, 10, 16</strong> and <strong>Base 32</strong> to <strong>Base 64</strong> &ndash; the input is one big number written in that base. Digits run <code>0-9</code>, <code>A-Z</code>, <code>a-z</code>, <code>+</code>, <code>/</code>. Bases up to 36 accept upper or lower case.</li>
</ul>
<p>Converting <strong>Text</strong> to a numeric base treats all bytes as one large number, not byte by byte, so leading zeros are not kept. For example <code>Hi</code> to <strong>Base 2</strong> gives <code>100100001101001</code>, and to <strong>Base64 (encoding)</strong> gives <code>SGk=</code>.</p>
<p>The numeric <strong>Base 32</strong> and <strong>Base 64</strong> are plain number bases with the alphabet above. They are not the RFC 4648 Base32 or Base64 encodings; use <strong>Base64 (encoding)</strong> for the usual Base64.</p>
<h3 class="h5 mt-4">Auto-detect</h3>
<p><strong>Convert From</strong> defaults to <strong>Auto-detect</strong>. The result heading shows which source it picked. Roughly:</p>
<ul>
<li>Input with spaces or line breaks is read as <strong>Text</strong>.</li>
<li>Valid Base64 that decodes to mostly printable text, or that contains <code>+</code>, <code>/</code> or <code>=</code>, is read as <strong>Base64 (encoding)</strong>.</li>
<li>Only <code>0</code> and <code>1</code> is binary; only digits is decimal; only <code>0-9 A-F</code> is hexadecimal.</li>
<li>Other single words in mixed or lower case are read as text; all-caps words and other letter/digit mixes are read as a higher base (32, 36 or up to 64).</li>
</ul>
<p>Pick the source yourself when the guess is wrong, for example <code>1010</code> meant as decimal, or <code>CAFE</code> meant as text.</p>
<h3 class="h5 mt-4">Buttons</h3>
<ul>
<li>The arrows button between the lists swaps <strong>Convert From</strong> and <strong>Convert To</strong>. If the source is <strong>Auto-detect</strong>, the target moves to the source and the target becomes <strong>Text</strong>.</li>
<li><strong>Copy</strong> copies the result.</li>
<li><strong>Use as input</strong> puts the result in the input box and swaps the two lists, so you can convert back. Click it again to undo.</li>
</ul>
HTML,
    'binhex' => <<<'HTML'
<h3 class="h5">What it converts</h3>
<p>The conversion runs on the server. Input is up to 100,000 characters; leading and trailing whitespace is removed.</p>
<ul>
<li><strong>Binary &rarr; Hex</strong>: input made only of <code>0</code>, <code>1</code> and spaces is read as bits. Each space-separated group is a byte (padded to 8 bits on the left); one unbroken run is split into bytes from the right. <code>01001000 01101001</code> becomes <code>4869</code>, and <code>0101</code> becomes <code>05</code>.</li>
<li>Any other input is treated as text: each byte becomes two hex digits, so <code>Hello</code> becomes <code>48656c6c6f</code>.</li>
<li><strong>Hex &rarr; Binary</strong> turns hex into bits, one 8-bit group per byte. A leading <code>0x</code> and every character that is not a letter or digit (spaces, colons, dashes) are removed first; what remains must be hex digits only and of even length. When the bytes are readable text, an <strong>As text</strong> line shows it too: <code>4869</code> gives <code>01001000 01101001</code> and <em>As text: Hi</em>.</li>
</ul>
<h3 class="h5 mt-4">Split output with delimiter</h3>
<p>Turn this on to separate the output bytes with your own delimiter.</p>
<ul>
<li><strong>Delimiter Character</strong> is placed between bytes. Default is <code>:</code>; it can be more than one character, or a space.</li>
<li><strong>Binary &rarr; Hex</strong>: hex byte pairs, for example <code>48:65:6c:6c:6f</code>.</li>
<li><strong>Hex &rarr; Binary</strong>: replaces the space between 8-bit groups. Split hex is accepted as input either way, since separators are stripped.</li>
</ul>
<h3 class="h5 mt-4">Output buttons</h3>
<p><strong>Copy</strong> copies the result. <strong>Use as input</strong> replaces the input with the result so you can convert it back; click it again to undo.</p>
HTML,
    'urlencoding' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Paste text or an encoded string and press <strong>Convert</strong>. The server always shows three blocks, so you do not need to choose a direction:</p>
<ul>
<li><strong>Original</strong> &ndash; your input unchanged.</li>
<li><strong>URL-encoded (RFC 3986)</strong> &ndash; every character except <code>A-Z a-z 0-9 - _ . ~</code> becomes <code>%XX</code>. Spaces become <code>%20</code>, not <code>+</code>.</li>
<li><strong>Decoded from input</strong> &ndash; <code>%XX</code> sequences in your input turned back into characters. If the input was not encoded, this matches the original. A <code>+</code> is left as <code>+</code>, not turned into a space.</li>
</ul>
<p>Example: <code>a b&amp;c</code> encodes to <code>a%20b%26c</code>.</p>
<p class="text-muted small mb-0">Encoding is applied to the whole input, including <code>:</code>, <code>/</code> and <code>?</code>, so it suits query values and path segments rather than complete URLs. Input limit: 1,000,000 characters.</p>
HTML,
    'htmlentities' => <<<'HTML'
<h3 class="h5">Output Mode</h3>
<ul>
<li><strong>Auto detect</strong> (default) &ndash; if the input contains an entity such as <code>&amp;amp;</code>, <code>&amp;#39;</code> or <code>&amp;#x27;</code>, it is decoded; otherwise it is encoded.</li>
<li><strong>Encode only</strong> &ndash; shows the <strong>HTML-encoded</strong> block.</li>
<li><strong>Decode only</strong> &ndash; shows the <strong>Decoded</strong> block.</li>
<li><strong>Show both</strong> &ndash; shows both blocks.</li>
</ul>
<h3 class="h5 mt-4">What encoding and decoding do</h3>
<ul>
<li>Encoding escapes only the five special characters: <code>&amp;</code>, <code>&lt;</code>, <code>&gt;</code>, <code>"</code> and <code>'</code>. Other characters, including accented letters and emoji, are left as they are. Existing entities are encoded again (<code>&amp;amp;</code> becomes <code>&amp;amp;amp;</code>).</li>
<li>Decoding understands all named HTML5 entities and numeric ones in decimal or hex.</li>
</ul>
<p>Example: <code>&lt;b&gt;Tom &amp; Jerry&lt;/b&gt;</code> encodes to <code>&amp;lt;b&amp;gt;Tom &amp;amp; Jerry&amp;lt;/b&amp;gt;</code>.</p>
<p class="text-muted small mb-0">Runs on the server when you press <strong>Convert</strong>. Input limit: 1,000,000 characters.</p>
HTML,
    'string_tools' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Type or paste text in <strong>Input String</strong>, then click a tool button. The text is sent to the server and the result appears in <strong>Output</strong>. Input is limited to 1,000,000 bytes of valid UTF-8. The <strong>Characters</strong>, <strong>Words</strong> and <strong>Lines</strong> counters update in the browser as you type.</p>
<h3 class="h5 mt-4">Options</h3>
<ul>
<li><strong>Auto-apply to input</strong> &ndash; also writes the result back into the input, so you can chain tools (for example <strong>Trim</strong>, then <strong>Lowercase</strong>, then <strong>Slugify</strong>).</li>
<li><strong>Custom characters to remove</strong> &ndash; the characters that the <strong>Custom characters</strong> tool removes. Each character is removed on its own, wherever it appears; <code>@#*</code> removes every <code>@</code>, <code>#</code> and <code>*</code>.</li>
</ul>
<h3 class="h5 mt-4">Buttons below the input</h3>
<ul>
<li><strong>Undo</strong> and <strong>Redo</strong> step back and forward through the versions of the input that <strong>Auto-apply to input</strong> created, including the text as it was before each apply. Applying a tool after an undo drops the redo steps.</li>
<li><strong>Clear</strong> empties the input, the output and the undo history.</li>
<li><strong>Copy Output</strong> copies the result.</li>
</ul>
<h3 class="h5 mt-4">Sanitize</h3>
<ul>
<li><strong>Trim</strong> &ndash; removes whitespace from the start and end.</li>
<li><strong>Remove whitespace</strong> &ndash; removes all spaces, tabs and line breaks.</li>
<li><strong>Slugify</strong> &ndash; turns accented letters into plain ASCII (<code>æ</code> &rarr; <code>ae</code>), replaces spaces and hyphens with <code>_</code>, drops everything except letters, digits and <code>_</code>, and lowercases. <code>Blåbær Pie-2</code> becomes <code>blabaer_pie_2</code>.</li>
<li><strong>Kebabcase</strong> &ndash; see the programming cases below.</li>
</ul>
<h3 class="h5 mt-4">Character</h3>
<ul>
<li><strong>Reverse</strong> &ndash; reverses the characters (multi-byte characters stay intact).</li>
<li><strong>Repeat</strong> &ndash; writes the text twice in a row.</li>
<li><strong>Shuffle</strong> &ndash; puts the characters in random order.</li>
</ul>
<h3 class="h5 mt-4">Case</h3>
<ul>
<li><strong>Lowercase</strong>, <strong>Uppercase</strong>, <strong>Titlecase</strong> (first letter of each word upper case, the rest lower case), <strong>Invertedcase</strong> (swaps the case of each letter) and <strong>Randomcase</strong> (each character randomly upper or lower). All of these handle non-English letters such as <code>å</code>.</li>
<li>Programming cases: <strong>Camelcase</strong>, <strong>PascalCase</strong>, <strong>snake_case</strong>, <strong>CONSTANT_CASE</strong>, <strong>dot.case</strong> and <strong>Kebabcase</strong>. The text is split into words at anything that is not a letter or digit, and at camelCase boundaries (<code>XMLHttpRequest</code> &rarr; XML, Http, Request). Each line is converted on its own, so you can convert a list of names at once.</li>
<li>Example: <code>my_var name</code> becomes <code>myVarName</code>, <code>MyVarName</code>, <code>my_var_name</code>, <code>MY_VAR_NAME</code>, <code>my.var.name</code> and <code>my-var-name</code>.</li>
<li><strong>Kebabcase</strong> also turns accented letters into ASCII and drops other characters, so the result is safe in URLs.</li>
</ul>
<h3 class="h5 mt-4">Misc</h3>
<ul>
<li><strong>L33t5p34k</strong> &ndash; replaces a&rarr;4, e&rarr;3, o&rarr;0, t&rarr;7, l&rarr;1, s&rarr;5, b&rarr;6 (either case).</li>
<li><strong>Regex</strong> &ndash; opens the Regex tool with your input as its test string. Nothing is sent to the server.</li>
</ul>
<h3 class="h5 mt-4">Formatting (line endings)</h3>
<ul>
<li><strong>CRLF to LF</strong> &ndash; converts Windows (<code>\r\n</code>) and old Mac (<code>\r</code>) line endings to <code>\n</code>.</li>
<li><strong>LF to CRLF</strong> &ndash; converts all line endings to <code>\r\n</code>.</li>
<li><strong>Format</strong> &ndash; currently does the same as <strong>CRLF to LF</strong>.</li>
</ul>
<h3 class="h5 mt-4">Remove</h3>
<ul>
<li><strong>HTML tags</strong> &ndash; strips HTML and PHP tags and keeps the text between them.</li>
<li><strong>Punctuation</strong> &ndash; keeps only letters, digits, <code>_</code> and whitespace.</li>
<li><strong>Symbols</strong> &ndash; keeps only letters, digits and whitespace (also removes <code>_</code>).</li>
<li><strong>Extended symbols</strong> &ndash; like <strong>Symbols</strong> but keeps <code>-</code>, <code>_</code> and <code>.</code>.</li>
<li><strong>Newlines</strong>, <strong>Tabs</strong>, <strong>Spaces</strong> &ndash; remove just that character. <strong>Whitespace</strong> removes all of them (same as <strong>Remove whitespace</strong> above).</li>
<li><strong>Slashes</strong> removes both <code>/</code> and <code>\</code>; <strong>Backslashes</strong> removes only <code>\</code>.</li>
<li><strong>Non-ASCII</strong> &ndash; removes every character outside basic ASCII, including accented letters and emoji.</li>
<li><strong>Non-printable</strong> &ndash; removes ASCII control characters but keeps tab, line feed and carriage return.</li>
<li><strong>Numbers</strong> removes the digits 0&ndash;9; <strong>Letters</strong> removes letters in any alphabet, including accents.</li>
<li><strong>Custom characters</strong> &ndash; removes the characters in the <strong>Custom characters to remove</strong> field. It shows an error if that field is empty.</li>
</ul>
HTML,
    'serialization' => <<<'HTML'
<h3 class="h5">Input</h3>
<p>Paste JSON, YAML or XML. You do not choose the input format: the server tries JSON first, then YAML, then XML, and the output starts with a line saying what it detected. A UTF-8 byte order mark is ignored.</p>
<ul>
<li><strong>Random sample</strong> fills the input with random example data in the format chosen under <strong>Output type</strong>.</li>
<li><strong>Remove comment lines (# or //)</strong> drops every line whose first non-space character is <code>#</code> or <code>//</code> before parsing. It also drops empty lines. Comments at the end of a line are kept.</li>
</ul>
<h3 class="h5 mt-4">Output type</h3>
<ul>
<li><strong>JSON</strong> &ndash; pretty-printed with 4-space indent; non-ASCII characters and slashes are not escaped.</li>
<li><strong>XML (beta)</strong> &ndash; wrapped in a <code>&lt;root&gt;</code> element. List items become <code>&lt;item&gt;</code> elements, and characters not allowed in tag names become <code>_</code>.</li>
<li><strong>YAML (beta)</strong> &ndash; 2-space indent, nested up to 6 levels before switching to inline style; multi-line strings use literal blocks.</li>
</ul>
<p>Example: <code>{"name": "rand", "tags": ["a", "b"]}</code> to <strong>XML</strong> gives <code>&lt;root&gt;&lt;name&gt;rand&lt;/name&gt;&lt;tags&gt;&lt;item&gt;a&lt;/item&gt;&lt;item&gt;b&lt;/item&gt;&lt;/tags&gt;&lt;/root&gt;</code> (indented).</p>
<h3 class="h5 mt-4">Things to know</h3>
<ul>
<li>A single value (a plain string or number) is wrapped as <code>value: ...</code>.</li>
<li>XML input goes through a simple XML-to-data step: the root element name is dropped and attributes appear under an <code>@attributes</code> key. That is why the XML and YAML outputs are marked beta.</li>
<li><strong>Copy Output</strong> copies the result, including the detection line.</li>
</ul>
HTML,
    'markdown' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Everything runs in your browser; nothing is sent to the server. As you type in <strong>Markdown Input</strong>, the <strong>Live Preview</strong> updates about 0.3 seconds after you stop. Rendering uses marked.js, which supports GitHub-flavoured Markdown such as tables, fenced code blocks and strikethrough.</p>
<p>As in standard Markdown, a single line break inside a paragraph is joined into one line. End the line with two spaces for a line break, or leave a blank line for a new paragraph.</p>
<ul>
<li>Fenced code blocks are coloured with highlight.js. Add a language after the opening fence (for example <code>```python</code>) for the best result.</li>
<li>HTML you write inside the Markdown is passed through and rendered as is.</li>
</ul>
<h3 class="h5 mt-4">HTML Output</h3>
<p>Shows the HTML that marked.js produced. <strong>Copy HTML</strong> copies it so you can paste it into a page or CMS. The highlight colours from the preview are not included.</p>
HTML,
    'letter_images' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Every letter in your text or Markdown is drawn as a small PNG, and the result is an HTML page made of those images. Everything runs in your browser; nothing is sent to the server. Spaces stay as normal text, so lines still wrap between words. The limit is 5,000 letters.</p>
<h3 class="h5 mt-4">Image names</h3>
<ul>
<li><strong>Plain</strong> names each file after its letter: <code>a.png</code>, <code>upper_a.png</code>, or the Unicode number for other characters (<code>u002e.png</code> is a full stop). The letter is also the image's alt text, so screen readers and copying still work.</li>
<li><strong>Random per letter</strong> gives each distinct letter one random name. The output is small, but the same letter always uses the same file, so someone can work out the text by counting letters.</li>
<li><strong>Random per occurrence</strong> gives every letter in the text its own file and name, with tiny invisible pixel differences so the file hashes differ too.</li>
</ul>
<p>Both random modes also remove alt texts and titles.</p>
<h3 class="h5 mt-4">Output</h3>
<ul>
<li><strong>Download ZIP</strong>: <code>index.html</code> plus an <code>images/</code> folder.</li>
<li><strong>Download HTML</strong> and <strong>Copy HTML</strong>: one file with the images embedded. It has no image files, so there are no names to see. An embedded image is repeated each time its letter is used, so this version is larger.</li>
</ul>
<h3 class="h5 mt-4">Good to know</h3>
<ul>
<li>This stops copying and simple scraping, not a determined reader: OCR (text recognition) can still read the images.</li>
<li>Link addresses, image addresses and word lengths stay visible in the HTML in every mode.</li>
<li>Screen readers can't read the output of the random modes.</li>
<li>Markdown is reduced to common formatting tags. Scripts, styles and embedded content are removed.</li>
</ul>
HTML,
    'syntax_highlight' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Paste code in <strong>Code</strong>. The <strong>Highlighted preview</strong> updates in your browser shortly after you stop typing, using highlight.js. Nothing is sent to the server.</p>
<h3 class="h5 mt-4">Language</h3>
<ul>
<li><strong>Auto-detect</strong> (default) lets highlight.js guess. The line under the list shows what it detected. Detection on short snippets can be wrong.</li>
<li>Pick a specific language from the list (every language highlight.js supports) to force it. Unknown syntax is then ignored rather than causing a failure.</li>
</ul>
<h3 class="h5 mt-4">Theme</h3>
<p><strong>Dark</strong> or <strong>Light</strong> colours for the preview and for <strong>Copy rich</strong>. Your choice is remembered in this browser.</p>
<h3 class="h5 mt-4">Copy buttons</h3>
<ul>
<li><strong>Copy rich (Word/OneNote)</strong> copies the code as HTML with the colours written inline, plus a plain-text version. Paste into Word, OneNote, Outlook or another rich editor to keep the colours.</li>
<li><strong>Copy plain</strong> copies the code as plain text without colours.</li>
</ul>
HTML,
    'minify' => <<<'HTML'
<h3 class="h5">Code Type</h3>
<p>Choose what you pasted; the tool does not detect it. Default is <strong>JavaScript</strong>.</p>
<ul>
<li><strong>JavaScript</strong> and <strong>CSS</strong> use the matthiasmullie/minify library: comments and unneeded whitespace are removed and some code is shortened. Variable names are not renamed.</li>
<li><strong>HTML</strong> is a light cleanup only: it removes all <code>&lt;!-- --&gt;</code> comments and the whitespace between a <code>&gt;</code> and the next <code>&lt;</code>, then trims the result. Inline scripts and styles are not minified.</li>
</ul>
<h3 class="h5 mt-4">Output</h3>
<p>Press <strong>Minify Code</strong>. The result shows the size before and after in bytes and how much smaller it got.</p>
<ul>
<li><strong>Copy</strong> copies the minified code.</li>
<li><strong>Use as input</strong> replaces the input with the result; click it again to undo.</li>
</ul>
<p class="text-muted small mb-0">HTML mode also removes whitespace-only gaps between tags inside <code>&lt;pre&gt;</code> and <code>&lt;textarea&gt;</code>, and removes conditional comments. Check the result if your page relies on those. Input limit: 500,000 characters.</p>
HTML,
    'metaphone' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Enter one or more words and press <strong>Generate Key</strong>. Each word gets a Metaphone key: a short code for how the word sounds in English. Words that sound alike usually get the same key, which helps with fuzzy name matching and &ldquo;did you mean&rdquo; searches.</p>
<ul>
<li>Words are split on whitespace and each is shown as <code>word &rarr; KEY</code>. Each input line becomes its own group in the output.</li>
<li>Example: <code>Smith</code> and <code>Smyth</code> both give <code>SM0</code> (<code>0</code> stands for &ldquo;th&rdquo;); <code>Knight</code> and <code>Night</code> both give <code>NFT</code>.</li>
<li>Digits and punctuation are ignored, so <code>123</code> gives an empty key. The rules are for English; non-English letters are skipped.</li>
</ul>
<p class="text-muted small mb-0">Uses PHP's built-in <code>metaphone()</code> on the server. Input limit: 1,000,000 characters.</p>
HTML,
    'brainfuck' => <<<'HTML'
<h3 class="h5">Conversion Mode</h3>
<ul>
<li><strong>Text &rarr; Brainfuck</strong> (default) writes a Brainfuck program that prints your text. It reuses one cell: for each byte it adds or subtracts directly when the change is 10 or less, otherwise it resets the cell to 0 and counts up. The output also shows input length, code length and the ratio.</li>
<li><strong>Brainfuck &rarr; Text</strong> runs your program on the server and shows what it prints.</li>
</ul>
<h3 class="h5 mt-4">The interpreter</h3>
<ul>
<li>30,000 cells of one byte each; values wrap from 255 to 0 and back. Moving the pointer past either end wraps to the other end.</li>
<li>All characters except <code>&gt; &lt; + - . , [ ]</code> are ignored, so you can write comments.</li>
<li>There is no input field: <code>,</code> always reads 0.</li>
<li>Unbalanced brackets are reported as an error before running.</li>
<li>Execution stops after 10,000,000 steps (every character counts as a step) and shows a warning, so an endless loop cannot hang the tool.</li>
</ul>
<h3 class="h5 mt-4">Notes</h3>
<ul>
<li>Text is converted byte by byte, so non-ASCII characters become several UTF-8 bytes; running the code gives the same text back.</li>
<li><strong>Copy</strong> copies the result. <strong>Use as input</strong> puts it in the input box and switches the mode, so you can convert it straight back; click it again to undo both.</li>
</ul>
<p class="text-muted small mb-0">Input limit: 100,000 characters.</p>
HTML,
    'calculator' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>A standard calculator that runs entirely in your browser. The small line above the result shows the expression you are building.</p>
<ul>
<li>Operators work in the order you press them: <kbd>2</kbd> <kbd>+</kbd> <kbd>3</kbd> <kbd>&times;</kbd> <kbd>4</kbd> <kbd>=</kbd> gives 20, not 14.</li>
<li>Results of 1,000,000,000,000 or more, or smaller than 0.000001, are shown in scientific notation; otherwise up to 10 decimals.</li>
<li>Dividing by zero, <strong>1/x</strong> of 0 and <strong>&sup2;&radic;x</strong> of a negative number show <code>Error</code>.</li>
</ul>
<h3 class="h5 mt-4">Keys</h3>
<ul>
<li><strong>C</strong> clears everything. <strong>CE</strong> clears only the number you are typing. The backspace key deletes the last digit.</li>
<li><strong>+/-</strong> flips the sign. <strong>1/x</strong>, <strong>x&sup2;</strong> and <strong>&sup2;&radic;x</strong> act on the number shown.</li>
<li><strong>%</strong> after <kbd>+</kbd> or <kbd>&minus;</kbd> adds or subtracts that percentage of the first number: <kbd>200</kbd> <kbd>+</kbd> <kbd>10</kbd> <kbd>%</kbd> gives 220. Otherwise it divides the number shown by 100, so <kbd>200</kbd> <kbd>&times;</kbd> <kbd>10</kbd> <kbd>%</kbd> <kbd>=</kbd> gives 20.</li>
</ul>
<h3 class="h5 mt-4">Memory</h3>
<ul>
<li><strong>MS</strong> stores the number shown, <strong>MR</strong> recalls it, <strong>M+</strong> and <strong>M-</strong> add it to or subtract it from memory, <strong>MC</strong> sets memory to 0.</li>
<li>Memory is lost when you reload the page.</li>
</ul>
<h3 class="h5 mt-4">Keyboard, copy and paste</h3>
<ul>
<li>Digits, <kbd>.</kbd>, <kbd>+</kbd>, <kbd>-</kbd>, <kbd>*</kbd>, <kbd>/</kbd>, <kbd>Enter</kbd> or <kbd>=</kbd>, <kbd>Backspace</kbd>, and <kbd>Esc</kbd> (clear) work while the calculator is open and you are not typing in another field.</li>
<li>Click the result, or press <kbd>Ctrl</kbd>+<kbd>C</kbd> (<kbd>Cmd</kbd>+<kbd>C</kbd> on Mac), to copy it.</li>
<li><kbd>Ctrl</kbd>+<kbd>V</kbd> pastes a number or a whole expression such as <code>1,200 &times; 3 + 4</code>. Thousands commas are dropped and <code>x</code>, <code>&times;</code>, <code>&divide;</code> are understood. Pasted expressions do follow normal precedence (&times; and &divide; before + and &minus;). Brackets are not supported and give <code>Error</code>.</li>
</ul>
HTML,
    'currency' => <<<'HTML'
<h3 class="h5">Amount, From and To</h3>
<p>Enter a non-negative <strong>Amount</strong> and pick the two currencies. The list has 20 common currencies. The conversion runs on the server.</p>
<ul>
<li>The result is rounded to 2 decimals, and the rate that was used is shown below it (up to 8 decimals).</li>
<li>If <strong>From</strong> and <strong>To</strong> are the same, the amount is shown unchanged.</li>
</ul>
<h3 class="h5 mt-4">Where the rates come from</h3>
<p>When you click <strong>Convert</strong>, the server fetches the latest rates for the <strong>From</strong> currency from exchangerate-api.com (free tier). Rates are fetched on every conversion and are not cached. They are indicative and may differ from what a bank charges.</p>
<p>If the service can't be reached within about 12 seconds, you get an error. Enter your own rate to work offline.</p>
<h3 class="h5 mt-4">Exchange Rate (advanced)</h3>
<p>Optional. Enter how many units of <strong>To</strong> you get for 1 unit of <strong>From</strong>. When this field has a value, no rates are fetched and the result is simply <em>amount &times; rate</em>. It must be a positive number.</p>
<p>Example: 100 EUR to NOK with a rate of 11.5 gives <code>1,150.00 NOK</code>.</p>
HTML,
    'units' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>Pick a category tab, enter a <strong>Value</strong>, choose the <strong>From unit</strong> and click <strong>Convert</strong>. You get a table with the value in every other unit of that category, each with a copy button. Conversion runs entirely in your browser.</p>
<ul>
<li>Results are shown with up to 10 significant digits (temperature: 6 decimals).</li>
<li>Each unit is converted through a base unit using a fixed factor, so values are as precise as those factors.</li>
</ul>
<h3 class="h5 mt-4">Volume</h3>
<p>Liter, milliliter, cubic meter, cubic foot, cubic inch, and US gallon, quart, pint, cup and fluid ounce. All US units are US customary, not imperial.</p>
<h3 class="h5 mt-4">Length</h3>
<p>Meter, kilometer, centimeter, millimeter, mile, yard, foot, inch and nautical mile (1,852 m).</p>
<h3 class="h5 mt-4">Weight &amp; mass</h3>
<p>Kilogram, gram, milligram, pound, ounce, metric ton (1,000 kg) and US short ton (907.185 kg).</p>
<h3 class="h5 mt-4">Temperature</h3>
<p>Celsius, Fahrenheit and Kelvin, converted with the usual formulas (not a factor), for example &deg;F = &deg;C &times; 1.8 + 32.</p>
<h3 class="h5 mt-4">Energy</h3>
<p>Joule, kilojoule, calorie (4.184 J), kilocalorie, kilowatt-hour, electronvolt and BTU.</p>
<h3 class="h5 mt-4">Area</h3>
<p>Square meter, square kilometer, square foot, square inch, hectare and acre.</p>
<h3 class="h5 mt-4">Speed</h3>
<p>Meter/second, kilometer/hour, mile/hour, knot and foot/second.</p>
<h3 class="h5 mt-4">Time</h3>
<p>Second, minute, hour, day, week, month and year. A month is fixed at 30 days and a year at 365 days, so calendar months and leap years are not taken into account.</p>
<h3 class="h5 mt-4">Power</h3>
<p>Watt, kilowatt, metric horsepower (PS, 735.499 W), US horsepower (hp, 745.7 W) and BTU/hour.</p>
<h3 class="h5 mt-4">Data</h3>
<p>Bits and bytes, each in decimal and binary prefixes, grouped in the unit list:</p>
<ul>
<li><strong>Decimal</strong> (KB, MB, GB, TB, and kb, Mb, Gb, Tb): powers of 1,000. 1 MB = 1,000,000 bytes.</li>
<li><strong>Binary</strong> (KiB, MiB, GiB, TiB, and Kib, Mib, Gib, Tib): powers of 1,024. 1 MiB = 1,048,576 bytes.</li>
<li>Lower-case <code>b</code> is bits, upper-case <code>B</code> is bytes (8 bits).</li>
</ul>
<p>Example: 1 TB shows as about 931.32 GiB, which is why a "1 TB" disk looks smaller in many operating systems.</p>
<h3 class="h5 mt-4">Pressure</h3>
<p>Pascal, kilopascal, bar, psi, atmosphere, mmHg and inHg.</p>
<h3 class="h5 mt-4">Angle</h3>
<p>Degree, radian, gradian (400 per circle), arcminute and arcsecond.</p>
HTML,
    'datetime' => <<<'HTML'
<h3 class="h5">Time Converter</h3>
<p>Converts a whole number of one time unit into all the others. Enter the number in <strong>From</strong>, pick its <strong>Unit</strong> and click <strong>Convert</strong>.</p>
<ul>
<li>Only whole numbers are accepted, between &minus;2,147,483,648 and 2,147,483,647.</li>
<li>A month is counted as 2,628,000 seconds (about 30.42 days) and a year as 365 days, so results are averages, not calendar-exact.</li>
<li>Results are rounded to 6 decimals.</li>
</ul>
<h3 class="h5 mt-4">Relative Time</h3>
<p>Works with real dates on the server. Pick a <strong>Mode</strong> and a <strong>Timezone</strong>. The timezone defaults to the server's zone; it is used for dates you type without an offset and for how results are shown.</p>
<p>Dates can be typed in most formats PHP understands (<code>2026-09-20 12:00</code>, <code>2026-09-20T12:00</code>, <code>20 Sep 2026</code>, with or without a time zone). A whole number is read as a Unix timestamp: 13 digits or more means milliseconds, otherwise seconds.</p>
<p><strong>Absolute &rarr; Relative</strong></p>
<ul>
<li><strong>Date / time or unix timestamp</strong>: the moment you want described.</li>
<li><strong>Reference (optional)</strong>: compare against this instead of now.</li>
<li>You get a short phrase such as <code>in 3 days</code> or <code>2 hours ago</code> (<code>just now</code> under 5 seconds), the exact calendar difference (for example <code>1 month, 2 days, 4 hours</code>) and the moment in several formats: local, ISO 8601, RFC 2822, and Unix seconds and milliseconds.</li>
</ul>
<p><strong>Relative &rarr; Absolute</strong> has two input styles:</p>
<ul>
<li><strong>Expression</strong>: a PHP relative format such as <code>+3 hours</code>, <code>2 days ago</code>, <code>next Monday</code> or <code>last day of next month</code>. A bare number is rejected; use Absolute &rarr; Relative for timestamps.</li>
<li><strong>Amount + unit</strong>: choose an <strong>Amount</strong> (default 2), a <strong>Unit</strong> (default days) and a <strong>Direction</strong> (<em>ago</em>, or <em>from now / after</em>, the default). This is turned into an expression like <code>+2 days</code>, shown as <strong>Expression evaluated</strong>.</li>
<li><strong>Reference (optional)</strong> is the starting point in both styles; leave it empty to start from now.</li>
</ul>
<p><strong>Difference between two times</strong></p>
<ul>
<li>Enter <strong>From</strong> and <strong>To</strong>. Both are required; the reference is not used.</li>
<li>You get the short phrase, the exact calendar difference, the absolute number of seconds, a breakdown table, and a badge saying whether To is before or after From.</li>
</ul>
<p class="text-muted small">The short phrase rounds down to the largest unit, using 365-day years and 30.42-day months. The exact difference uses real calendar months and years.</p>
<h3 class="h5 mt-4">Current Time</h3>
<p>A live clock that updates every second in your browser. When the page opens it shows your device's local time with its UTC offset. Pick a zone in <strong>Select Timezone</strong> to show the current time there instead. The list shows each zone's current UTC offset.</p>
HTML,
    'networking' => <<<'HTML'
<h3 class="h5">DNS Lookup</h3>
<p>Enter a hostname or an IP address and click <strong>Lookup</strong>. The lookup runs on the server, using the server's own DNS resolver, so answers reflect what the server sees (internal names, split DNS and caching included).</p>
<ul>
<li><strong>Hostname</strong> (for example <code>example.com</code>): shows its <strong>A (IPv4)</strong> and <strong>AAAA (IPv6)</strong> records. Enter a bare name, not a URL.</li>
<li><strong>IP address</strong> (IPv4 or IPv6): shows the <strong>PTR (reverse DNS)</strong> name.</li>
<li>&mdash; means no record was found. Input is limited to 253 characters with no spaces.</li>
</ul>
<h3 class="h5 mt-4">CIDR to Range</h3>
<p>Enter a block in CIDR notation, such as <code>192.168.1.0/24</code>, and click <strong>Calculate Range</strong>. The <code>/prefix</code> is required.</p>
<ul>
<li>You get the <strong>Subnet mask</strong>, the <strong>Start</strong> (network address) and <strong>End</strong> (broadcast address) of the block, and <strong>Total addresses</strong>, which includes both of these.</li>
<li>The address does not have to be the network address: <code>192.168.1.77/24</code> gives the block <code>192.168.1.0/24</code>, 192.168.1.0&ndash;192.168.1.255.</li>
<li>IPv6 works too, for example <code>2001:db8::/64</code> gives 18,446,744,073,709,551,616 addresses (shown without separators). The dotted subnet mask is IPv4 only.</li>
</ul>
<h3 class="h5 mt-4">Range to CIDR</h3>
<p>Enter a start and end IPv4 address and click <strong>Convert to CIDR</strong>. You get the smallest list of CIDR blocks that exactly covers the range, plus the block count and the number of IPs. If start is higher than end, they are swapped.</p>
<p>Example: <code>10.0.0.0</code> to <code>10.0.0.5</code> gives <code>10.0.0.0/30, 10.0.0.4/31</code>.</p>
<h3 class="h5 mt-4">Subnet Calculator</h3>
<p>Works out the network for an IPv4 address and mask. Click <strong>Calculate</strong> when the fields are filled.</p>
<ul>
<li><strong>IP</strong>: an address such as <code>192.168.1.100</code>, or address and prefix such as <code>10.0.0.0/20</code>. Pasting the <code>/prefix</code> form splits it into the address and the prefix box.</li>
<li><strong>/ prefix box</strong>: the prefix length, 0&ndash;32. Changing it updates the subnet field.</li>
<li><strong>Subnet</strong>: a dotted mask (<code>255.255.240.0</code>) or a prefix (<code>/20</code>). Typing a mask updates the prefix box. This field is what the server uses; if it is empty, the prefix from the IP field is used.</li>
</ul>
<p>The result lists the network and broadcast addresses, the first and last usable host, the number of usable hosts, the total addresses, and the mask in both notations. Example: <code>10.0.0.0/20</code> gives 10.0.0.1&ndash;10.0.15.254, with 4,094 usable hosts out of 4,096 addresses.</p>
<ul>
<li>A <code>/31</code> (point-to-point link) and a <code>/32</code> (single host) count every address as usable.</li>
<li>The mask must be contiguous; something like <code>255.0.255.0</code> is rejected.</li>
</ul>
<h3 class="h5 mt-4">IP/Hex Converter</h3>
<p>Converts IP addresses to hexadecimal and back, on the server. IPv4 and IPv6 both work.</p>
<ul>
<li><strong>IP &rarr; Hex</strong>: <code>192.168.1.10</code> becomes <code>c0a8010a</code>. Separate several IPs with commas to convert them all. Spaces are ignored.</li>
<li><strong>Hex &rarr; IP</strong>: <code>C0A8010A</code> becomes <code>192.168.1.10</code>. Non-hex characters such as <code>:</code> are stripped first, so <code>c0:a8:01:0a</code> also works. 8 hex digits give IPv4, 32 give IPv6. Only one value at a time.</li>
<li><strong>Hex: Split output</strong>: for IP &rarr; Hex, puts the <strong>Delimiter</strong> (default <code>:</code>) between each byte, for example <code>c0:a8:01:0a</code>.</li>
<li><strong>Add line breaks</strong> appears when the input has a comma or space. With several IPs, results are comma-separated; tick it to put each on its own line.</li>
</ul>
HTML,
    'levenshtein' => <<<'HTML'
<h3 class="h5">String 1 and String 2</h3>
<p>The two texts to compare. The result is the cheapest total cost of the edits that turn String 1 into String 2, one character at a time. The calculation runs on the server.</p>
<ul>
<li>Characters are counted as Unicode characters, so <code>&eacute;</code> or an emoji counts as one.</li>
<li>Comparison is case-sensitive, and spaces and line breaks count as characters.</li>
<li>Each string can be at most 1,000 characters; longer input is rejected.</li>
<li>An empty string is allowed: the distance is then the other string's length times its insertion or deletion cost.</li>
</ul>
<p>Example: <code>kitten</code> &rarr; <code>sitting</code> has a distance of 3 (replace k, replace e, insert g).</p>
<h3 class="h5 mt-4">Insertion, Replacement and Deletion Cost</h3>
<p>Whole numbers, default 1 each. Negative values are treated as 0.</p>
<ul>
<li><strong>Insertion Cost</strong>: cost of adding a character that is in String 2.</li>
<li><strong>Deletion Cost</strong>: cost of removing a character from String 1.</li>
<li><strong>Replacement Cost</strong>: cost of changing one character into another. If it is more than insertion plus deletion, the cheaper delete-and-insert is used instead.</li>
</ul>
<p>The costs used are listed under the result.</p>
HTML,
    'diff' => <<<'HTML'
<h3 class="h5">Old Data and New Data</h3>
<p>Paste the original text in <strong>Old Data</strong> and the changed text in <strong>New Data</strong>, then click <strong>Generate Diff</strong>. Each side can be up to 500,000 characters.</p>
<h3 class="h5 mt-4">Diff Result</h3>
<p>The server runs <code>diff -u</code> on the two texts and shows a colored unified diff:</p>
<ul>
<li>Lines starting with <code>-</code> are only in Old Data, lines with <code>+</code> are only in New Data, and lines starting with a space are unchanged context (3 lines around each change).</li>
<li><code>@@ -a,b +c,d @@</code> headers give the starting line and line count of each change in the old and new text.</li>
<li>The <code>---</code>/<code>+++</code> header lines name temporary files; you can ignore them.</li>
<li>If both sides are identical, you see <em>No differences.</em></li>
</ul>
<p class="text-muted small mb-0">If <code>diff</code> is not available on the server, a simpler line-by-line comparison is used: it compares line 1 with line 1, line 2 with line 2 and so on, so an inserted line marks every later line as changed.</p>
HTML,
    'regex' => <<<'HTML'
<h3 class="h5">Regular Expression Pattern</h3>
<p>Patterns use PHP's PCRE flavour (<code>preg_match_all</code>) and run on the server. Up to 5,000 characters.</p>
<ul>
<li>You can type the pattern bare (<code>\d+</code>) or with delimiters (<code>/\d+/</code>, <code>#\d+#i</code>). Flags after the closing delimiter, such as <code>i</code>, <code>m</code>, <code>s</code>, <code>x</code> or <code>u</code>, are applied. A trailing <code>g</code> turns on <strong>Global Match</strong>.</li>
<li>A bare pattern is wrapped in <code>/.../</code>; any <code>/</code> in it is escaped for you.</li>
<li>A pattern that starts and ends with the same symbol, such as <code>.a.</code>, is read as delimited by that symbol. Wrap it in <code>/.../</code> if that is not what you mean.</li>
</ul>
<h3 class="h5 mt-4">Test String</h3>
<p>The text to search, up to 100,000 characters. The result shows the full pattern that was used, the number of matches, the test string with matches highlighted, and each match with its capture groups.</p>
<p><strong>Position</strong> values are byte offsets from the start of the text, so characters outside ASCII count as more than one.</p>
<h3 class="h5 mt-4">Replacement (Optional)</h3>
<p>If you enter a replacement, the result also shows the text after <code>preg_replace</code>. Use <code>$1</code>, <code>\1</code> or <code>${1}</code> for capture groups and <code>$0</code> for the whole match. With <strong>Global Match</strong> on every match is replaced, otherwise only the first. The replacement is only shown when there is at least one match.</p>
<h3 class="h5 mt-4">Regex Options</h3>
<ul>
<li><strong>Case Insensitive (i)</strong>: letters match regardless of case.</li>
<li><strong>Multiline (m)</strong>: <code>^</code> and <code>$</code> match at the start and end of each line, not only of the whole text.</li>
<li><strong>Global Match (g)</strong>: on by default. On, every match is listed and replaced; off, only the first one, as in JavaScript without <code>g</code>.</li>
</ul>
<p>Example: pattern <code>(\w+)@(\w+)\.com</code>, replacement <code>$2: $1</code> turns <code>ann@example.com</code> into <code>example: ann</code>.</p>
HTML,
    'browser' => <<<'HTML'
<h3 class="h5">What it does</h3>
<p>Click <strong>Detect Browser Details</strong> to see what this browser reports about itself. Everything is collected by JavaScript in your browser; nothing is sent to this site's server.</p>
<p>The basic report is always included: browser and user-agent details, user-agent hints, locale and timezone, screen and viewport size, hardware hints (CPU threads, memory, touch points), network hints, supported APIs, and WebGL (version, renderer and vendor). Some fields are only filled in by some browsers; <strong>N/A</strong> means the browser didn't provide that field.</p>
<h3 class="h5 mt-4">Detection Mode</h3>
<ul>
<li><strong>Include permissions status checks</strong>: reads the current state (granted, denied or prompt) of geolocation, notifications, microphone, camera, and clipboard read and write. It only reads the state and does not ask you for any permission.</li>
<li><strong>Include WebRTC local candidate probe</strong>: starts a local WebRTC connection with no STUN server and lists the network candidates (protocol, address, port, type) the browser offers within about 1.2 seconds. This can show local network addresses.</li>
<li><strong>Include public IP lookup (external service)</strong>: your browser asks <code>api.ipify.org</code> for your public IP address. This sends a request to that third-party service.</li>
</ul>
<h3 class="h5 mt-4">Output</h3>
<p>Each section is a table with a <strong>Status</strong> badge per field. Below the tables, <strong>Raw JSON</strong> has the full report with a <strong>Copy JSON</strong> button.</p>
HTML,
    'crontab' => <<<'HTML'
<h3 class="h5">Cron expression</h3>
<p>Type a standard 5-field expression: <code>minute hour day-of-month month day-of-week</code>. The analysis updates about 0.4 seconds after you stop typing; <strong>Analyze Schedule</strong> runs it straight away. Parsing is done on the server with the <code>dragonmantank/cron-expression</code> library. Up to 120 characters.</p>
<ul>
<li>Usual syntax: <code>*</code>, lists <code>1,15</code>, ranges <code>9-17</code>, steps <code>*/15</code>, and names such as <code>MON-FRI</code> or <code>JAN</code>.</li>
<li>Advanced tokens: <code>L</code> (last day of the month, or <code>5L</code> for the last Friday), <code>W</code> (<code>15W</code>: nearest weekday to the 15th), <code>#</code> (<code>1#2</code>: second Monday).</li>
<li>Macros: <code>@yearly</code>/<code>@annually</code>, <code>@monthly</code>, <code>@weekly</code>, <code>@daily</code>/<code>@midnight</code>, <code>@hourly</code>. They are expanded to their 5-field form.</li>
<li><code>@reboot</code> is accepted, but it runs when the cron daemon starts, so it has no run times to list.</li>
<li>There is no seconds field and no command part: enter the schedule only.</li>
</ul>
<h3 class="h5 mt-4">More options</h3>
<ul>
<li><strong>Timezone</strong>: the zone the schedule is evaluated in. Defaults to the server's timezone.</li>
<li><strong>Upcoming runs to list</strong>: 1&ndash;20, default 8.</li>
<li><strong>Reference time</strong>: the moment that "previous" and "next" are counted from, read in the selected timezone. It is filled in with the time the page loaded; clear it to use the current time.</li>
<li><strong>Include the reference time when it already matches the schedule</strong>: off by default. When on, a reference time that matches the schedule is listed as the first upcoming run (and as the previous run).</li>
</ul>
<h3 class="h5 mt-4">Schedule analysis</h3>
<ul>
<li><strong>Schedule Summary</strong>: a plain-English description, whether the schedule is due at the reference time, the previous matching run and the <strong>Normalized expression</strong>.</li>
<li><strong>Field Breakdown</strong>: what each of the five fields means.</li>
<li><strong>Upcoming Run Times</strong>: the next runs with date, time and weekday.</li>
<li>If both day-of-month and day-of-week are set, a warning reminds you that cron runs when <em>either</em> matches, not both.</li>
</ul>
<p>Example: <code>0 9 1 * MON</code> runs at 09:00 on the 1st of every month <em>and</em> at 09:00 every Monday.</p>
HTML,
    'shellcheck' => <<<'HTML'
<h3 class="h5">Shell Script</h3>
<p>Paste a script and click <strong>Lint Script</strong>. The server writes it to a temporary file, runs the <code>shellcheck</code> program on it and deletes the file afterwards. Nothing is executed. Up to 200,000 characters; Windows line endings are converted first.</p>
<h3 class="h5 mt-4">Lint options</h3>
<ul>
<li><strong>Filename (Optional)</strong>: shown in the summary, and its extension is used for the temporary file as a hint to ShellCheck. Without one, <code>snippet.sh</code> is used (or <code>.bash</code> when the dialect is bash). Up to 180 characters.</li>
<li><strong>Shell Dialect</strong>: <em>Auto detect</em> (default) lets ShellCheck decide, mainly from the shebang line such as <code>#!/bin/bash</code>. Choose bash, sh, dash or ksh to force a dialect, for example for a snippet with no shebang.</li>
<li><strong>Minimum Severity</strong>: hides findings below this level. The levels from lowest to highest are style, info (default), warning and error.</li>
</ul>
<h3 class="h5 mt-4">Diagnostics</h3>
<ul>
<li><strong>ShellCheck Summary</strong>: the filename, the options used, the path of the ShellCheck program, and a count per severity.</li>
<li><strong>Auto-fixed script</strong>: if ShellCheck has automatic fixes for some findings, they are applied (with GNU <code>patch</code>) and the fixed script is shown. Review it before using it.</li>
<li>One card per finding with its <code>SC</code> code, severity, an <em>autofix available</em> badge where it applies, the line and column, the source line with <code>^</code> marks under the problem, and a link to the rule's page on shellcheck.net.</li>
</ul>
HTML,
    'chmod' => <<<'HTML'
<h3 class="h5">How it works</h3>
<p>One Unix file mode, shown three ways that stay in sync: the checkbox grid, <strong>Octal</strong> and <strong>Symbolic</strong>. Change any of them and the others update. Everything runs in your browser. The starting mode is <code>644</code>.</p>
<h3 class="h5 mt-4">Permission grid</h3>
<p>Rows are <strong>Owner</strong>, <strong>Group</strong> and <strong>Others</strong>; columns are <strong>Read</strong> (4), <strong>Write</strong> (2) and <strong>Execute</strong> (1). Each octal digit is the sum for one row, so read + execute = 5.</p>
<h3 class="h5 mt-4">Special bits</h3>
<ul>
<li><strong>Setuid</strong> (4000): a program runs as the file's owner.</li>
<li><strong>Setgid</strong> (2000): a program runs as the file's group; new files in a directory inherit the directory's group.</li>
<li><strong>Sticky</strong> (1000): in a directory, only a file's owner can delete or rename it (as in <code>/tmp</code>).</li>
</ul>
<h3 class="h5 mt-4">Octal and Symbolic</h3>
<ul>
<li><strong>Octal</strong>: 3 or 4 digits, each 0&ndash;7. The optional first of 4 digits holds the special bits. A fourth digit is only shown when a special bit is set.</li>
<li><strong>Symbolic</strong>: 9 characters like <code>rwxr-xr-x</code>. You can also paste the 10-character form from <code>ls -l</code> (<code>-rwxr-xr-x</code>, <code>drwxr-xr-x</code>); the first character is ignored. In the execute position, <code>s</code>/<code>t</code> means the special bit plus execute, and <code>S</code>/<code>T</code> means the special bit without execute.</li>
<li>Invalid input is marked in red and the other views keep their last valid value.</li>
</ul>
<h3 class="h5 mt-4">Command</h3>
<p>A ready-to-copy <code>chmod &lt;octal&gt; file</code>. Replace <code>file</code> with your path.</p>
<p>Example: <code>4755</code> = <code>rwsr-xr-x</code>: everyone can read and run the file, only the owner can write to it, and it runs as the owner.</p>
HTML,
    'validators' => <<<'HTML'
<h3 class="h5">Language and Input</h3>
<p>Choose a <strong>Language</strong>, paste the content and click <strong>Validate</strong>. The server checks the syntax only: code is never run, and nothing beyond syntax (types, style, logic) is checked. Input can be up to 200,000 characters. <strong>Random sample</strong> fills the input with an example for the selected language.</p>
<p>The result is a green success message, or a red message with the parser's error (usually with a line number).</p>
<h3 class="h5 mt-4">Data formats (parsed in PHP)</h3>
<ul>
<li><strong>JSON</strong>: strict JSON. Comments and trailing commas are errors.</li>
<li><strong>YAML</strong>: parsed with the Symfony YAML parser; errors show the line they are near.</li>
<li><strong>XML</strong>: checked for well-formedness (not against a schema or DTD). Network access is disabled while parsing. The first error is shown with its line.</li>
<li><strong>INI</strong>: parsed with PHP's <code>parse_ini_string</code>, with sections. That is classic INI; some <code>.env</code> styles are not accepted.</li>
<li><strong>JSON Lines</strong>: one JSON value per line. Blank lines are skipped; the first invalid line is reported. At most 25,000 lines.</li>
<li><strong>Cron</strong>: the first line that is not empty and not a <code>#</code> comment is checked, with the same rules as the Crontab tool (5 fields or a macro such as <code>@daily</code>).</li>
</ul>
<h3 class="h5 mt-4">Code (checked with command-line tools)</h3>
<ul>
<li><strong>PHP</strong>: <code>php -l</code>. If the input doesn't start with <code>&lt;?php</code>, it is added for you.</li>
<li><strong>Python</strong>: <code>ast.parse</code> with <code>python3</code> (or <code>python</code>), so the Python version installed on the server decides what syntax is valid.</li>
<li><strong>Ruby</strong>: <code>ruby -c</code>.</li>
<li><strong>JavaScript</strong>: <code>node --check</code>.</li>
<li><strong>Shell</strong>: <code>bash -n</code>, or <code>sh -n</code> if bash is missing. This only catches parse errors; use ShellCheck for real linting.</li>
</ul>
<p class="text-muted small mb-0">If a tool is not installed on the server, you get a message saying so instead of a result.</p>
HTML,
];
