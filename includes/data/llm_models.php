<?php
/**
 * LLM models for the Token Calculator (handle_token_calc).
 *
 * Prices are standard-tier USD per 1M tokens (short-context rates). Update `as_of` when editing.
 * Sources: Anthropic model table (claude-api docs), developers.openai.com/api/docs/pricing and /models,
 * api-docs.deepseek.com/quick_start/pricing (off-peak; peak hours cost double),
 * cloud.google.com/vertex-ai/generative-ai/pricing (Gemma),
 * alibabacloud.com/help/en/model-studio/model-pricing (Qwen, international).
 * Open-weight models are priced at their maker's own API; other hosts differ a lot.
 *
 * encoding: tiktoken encoding used for the count, or one of LLM_HF_ENCODINGS (the model's own
 *           tokenizer.json; see scripts/update-tokenizers.php).
 * brands:   icon per provider (images/brands/<icon>.svg, coloured by .brand-icon--<icon> in style.css).
 * exact:    true when the model really uses that encoding; false = estimate (factor applied).
 * factor:   multiplier on the encoding count for estimates (Claude: tokenizer from Opus 4.7 on
 *           uses ~1.0-1.35x as many tokens as older ones; 1.2 is a midpoint).
 */
return [
    'as_of' => '2026-12-19',
    'brands' => [
        'Anthropic' => 'claude',
        'OpenAI'    => 'openai',
        'DeepSeek'  => 'deepseek',
        'Google'    => 'google',
        'Qwen'      => 'qwen',
    ],
    'models' => [
        // Anthropic (no public offline tokenizer: estimated)
        ['id' => 'claude-fable-5-2',  'label' => 'Claude Fable 5.2',  'provider' => 'Anthropic', 'encoding' => 'o200k_base', 'exact' => false, 'factor' => 1.2, 'in' => 8.00, 'out' => 40.00, 'context' => 1_000_000],
        ['id' => 'claude-opus-5-5',   'label' => 'Claude Opus 5.5',   'provider' => 'Anthropic', 'encoding' => 'o200k_base', 'exact' => false, 'factor' => 1.2, 'in' => 4.00, 'out' => 20.00, 'context' => 1_000_000],
        ['id' => 'claude-sonnet-5-5', 'label' => 'Claude Sonnet 5.5', 'provider' => 'Anthropic', 'encoding' => 'o200k_base', 'exact' => false, 'factor' => 1.2, 'in' => 2.00, 'out' => 10.00, 'context' => 1_000_000],
        ['id' => 'claude-haiku-5-5',  'label' => 'Claude Haiku 5.5',  'provider' => 'Anthropic', 'encoding' => 'o200k_base', 'exact' => false, 'factor' => 1.2, 'in' => 0.10, 'out' => 0.50,  'context' => 1_000_000],
        ['id' => 'claude-haiku-4-5',  'label' => 'Claude Haiku 4.5',  'provider' => 'Anthropic', 'encoding' => 'o200k_base', 'exact' => false, 'factor' => 1.0, 'in' => 1.00, 'out' => 5.00,  'context' => 200_000],
        // OpenAI GPT-6 (encoding not published: estimated from o200k_base)
        ['id' => 'gpt-6.3-astra', 'label' => 'GPT-6.3 Astra', 'provider' => 'OpenAI', 'encoding' => 'o200k_base', 'exact' => false, 'factor' => 1.0, 'in' => 8.00, 'out' => 40.00, 'context' => 1_050_000],
        ['id' => 'gpt-6.2-sol',   'label' => 'GPT-6.2 Sol',   'provider' => 'OpenAI', 'encoding' => 'o200k_base', 'exact' => false, 'factor' => 1.0, 'in' => 2.00, 'out' => 10.00, 'context' => 1_050_000],
        ['id' => 'gpt-6.1-terra', 'label' => 'GPT-6.1 Terra', 'provider' => 'OpenAI', 'encoding' => 'o200k_base', 'exact' => false, 'factor' => 1.0, 'in' => 1.00, 'out' => 5.00,  'context' => 1_050_000],
        ['id' => 'gpt-6-luna',    'label' => 'GPT-6 Luna',    'provider' => 'OpenAI', 'encoding' => 'o200k_base', 'exact' => false, 'factor' => 1.0, 'in' => 0.10, 'out' => 0.50,  'context' => 1_050_000],
        // OpenAI GPT-5.x (o200k_base)
        ['id' => 'gpt-5.5',      'label' => 'GPT-5.5',      'provider' => 'OpenAI', 'encoding' => 'o200k_base', 'exact' => true, 'factor' => 1.0, 'in' => 5.00, 'out' => 30.00, 'context' => 1_050_000],
        ['id' => 'gpt-5.4-mini', 'label' => 'GPT-5.4 mini', 'provider' => 'OpenAI', 'encoding' => 'o200k_base', 'exact' => true, 'factor' => 1.0, 'in' => 0.75, 'out' => 4.50,  'context' => 400_000],
        // Open-weight models, counted with their own tokenizers
        ['id' => 'deepseek-v4.1-flash', 'label' => 'DeepSeek V4.1 Flash', 'provider' => 'DeepSeek', 'encoding' => 'deepseek_v4', 'exact' => true, 'factor' => 1.0, 'in' => 0.15, 'out' => 0.60, 'context' => 1_048_576],
        ['id' => 'gemma-4-26b-a4b-it',  'label' => 'Gemma 4 26B',         'provider' => 'Google',   'encoding' => 'gemma4',      'exact' => true, 'factor' => 1.0, 'in' => 0.15, 'out' => 0.60, 'context' => 262_144],
        ['id' => 'qwen3.8-27b',         'label' => 'Qwen3.8 27B',         'provider' => 'Qwen',     'encoding' => 'qwen3',       'exact' => true, 'factor' => 1.0, 'in' => 0.50, 'out' => 3.00, 'context' => 262_144],
    ],
];
