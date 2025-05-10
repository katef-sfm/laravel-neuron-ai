<?php

declare(strict_types=1);

namespace App\Agents;

use NeuronAI\Agent;
use NeuronAI\Chat\History\AbstractChatHistory;
use NeuronAI\Chat\History\FileChatHistory;
use NeuronAI\Chat\History\InMemoryChatHistory;
use NeuronAI\MCP\McpConnector;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\OpenAI\OpenAI;
use NeuronAI\SystemPrompt;

class SearchAgent extends Agent
{
    protected function provider(): AIProviderInterface
    {
        return new OpenAI(
            key: config('agent.openai.key'),
            model: config('agent.openai.model', 'gpt-4.1'),
        );
    }

    public function instructions(): string
    {
        $prompt = new SystemPrompt(
            background: [
                "Tu es un assistant AI specialise dans la recherche d'informations sur les entreprises francais"
            ],
            steps: [
                "Recupere les informations de l'entreprise",
                "Utilise les outils que tu as disponibles pour recuprer les informations de lentreprise",
                "retroune un resultat avec des balises HTML, pas de json."
            ],
            output: [
                "Resume des informations de lentreprise en un paragraphe dans un champs de texte avec toues les informations recuperees de manierses exhostive. retroune un resultat avec des balises HTML."
            ]
        );

        return $prompt->__toString();
    }

    protected function tools(): array
    {
        return [
            ...McpConnector::make([
                'command' => 'npx',
                'args' => ['mpc-recherche-entreprise'],
            ])->tools(),
        ];
    }

    public function chatHistory(): AbstractChatHistory
    {
        return new FileChatHistory(
            directory: storage_path('neuron_chats'),
            key: '[user-id]', // Store different conversations separately
            contextWindow: 5000
        );
    }
}
