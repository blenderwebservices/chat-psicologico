<?php

namespace Database\Seeders;

use App\Models\AiProvider;
use App\Models\AiModel;
use Illuminate\Database\Seeder;

class AiSeeder extends Seeder
{
    public function run(): void
    {
        $providers = [
            [
                'name' => 'OpenAI',
                'identifier' => 'openai',
                'models' => [
                    ['name' => 'o1-preview', 'identifier' => 'o1-preview'],
                    ['name' => 'o1-mini', 'identifier' => 'o1-mini'],
                    ['name' => 'GPT-4o', 'identifier' => 'gpt-4o'],
                    ['name' => 'GPT-4o Mini', 'identifier' => 'gpt-4o-mini'],
                ]
            ],
            [
                'name' => 'Anthropic',
                'identifier' => 'anthropic',
                'models' => [
                    ['name' => 'Claude 3.5 Sonnet', 'identifier' => 'claude-3-5-sonnet-latest'],
                    ['name' => 'Claude 3.5 Haiku', 'identifier' => 'claude-3-5-haiku-latest'],
                    ['name' => 'Claude 3 Opus', 'identifier' => 'claude-3-opus-latest'],
                ]
            ],
            [
                'name' => 'Google',
                'identifier' => 'google',
                'models' => [
                    ['name' => 'Gemini 1.5 Pro', 'identifier' => 'gemini-1.5-pro'],
                    ['name' => 'Gemini 1.5 Flash', 'identifier' => 'gemini-1.5-flash'],
                    ['name' => 'Gemini 2.0 Flash', 'identifier' => 'gemini-2.0-flash-exp'],
                ]
            ],
            [
                'name' => 'Groq',
                'identifier' => 'groq',
                'models' => [
                    ['name' => 'Llama 3.1 70B', 'identifier' => 'llama-3.1-70b-versatile'],
                    ['name' => 'Llama 3.1 8B', 'identifier' => 'llama-3.1-8b-instant'],
                    ['name' => 'Mixtral 8x7B', 'identifier' => 'mixtral-8x7b-32768'],
                ]
            ],
            [
                'name' => 'xAI',
                'identifier' => 'xai',
                'models' => [
                    ['name' => 'Grok-1', 'identifier' => 'grok-1'],
                    ['name' => 'Grok-beta', 'identifier' => 'grok-beta'],
                ]
            ],
            [
                'name' => 'Microsoft',
                'identifier' => 'microsoft',
                'models' => [
                    ['name' => 'Azure GPT-4o', 'identifier' => 'gpt-4o'],
                    ['name' => 'Phi-3 Mini', 'identifier' => 'phi-3-mini-4k-instruct'],
                ]
            ],
        ];

        foreach ($providers as $pData) {
            $provider = AiProvider::updateOrCreate(
                ['identifier' => $pData['identifier']],
                ['name' => $pData['name'], 'is_active' => true]
            );

            foreach ($pData['models'] as $mData) {
                AiModel::updateOrCreate(
                    ['identifier' => $mData['identifier'], 'ai_provider_id' => $provider->id],
                    ['name' => $mData['name'], 'is_active' => true, 'connection_status' => true]
                );
            }
        }
    }
}
