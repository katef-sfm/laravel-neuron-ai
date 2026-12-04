<?php

return [
    'openai' => [
        'key' => env('AGENT_OPENAI_KEY', ''),
        'model' => env('AGENT_OPENAI_MODEL', 'gpt-4.1'),
    ],
    'anthropic' => [
        'key' => env('AGENT_ANTHROPIC_KEY', ''),
        'model' => env('AGENT_ANTHROPIC_MODEL', ''),
    ],
    'gemini' => [
        'key' => env('AGENT_GEMINI_KEY', ''),
        'model' => env('AGENT_GEMINI_MODEL', ''),
    ]
];
