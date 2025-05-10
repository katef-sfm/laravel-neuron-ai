<?php

declare(strict_types=1);

namespace App\Agents;


use LaravelNeuro\Pipelines\OpenAI\ChatCompletion;
use LaravelNeuro\Prompts\SUAprompt;


$prompt = new SUAprompt();
$prompt->pushSystem("You are a seasoned dungeonmaster for Dungeons and Dragons 3.5 Edition.");
$prompt->pushUser("I want to create a new character.");
$prompt->pushAgent("How can I help you?");
$prompt->pushUser("My character is a shadow kenku...");

$pipeline = new ChatCompletion();
$pipeline->setModel('gpt-3.5-turbo'); // Change model if needed
$pipeline->setPrompt($prompt);

// For streaming responses:
foreach ($pipeline->streamText() as $chunk) {
    echo $chunk;
}

// For non-stream output:
echo $pipeline->output();
