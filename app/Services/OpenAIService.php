<?php

namespace App\Services;

use App\Models\AiUsageLog;
use App\Models\Business;
use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use JsonException;
use RuntimeException;
use UnexpectedValueException;

class OpenAIService
{
    /**
     * @throws JsonException
     */
    public function completeJson(
        Business $business,
        ?Lead $lead,
        string $action,
        string $systemPrompt,
        array $context,
        ?int $userId = null,
    ): array {
        $apiKey = config('services.openai.key');

        if (! $apiKey) {
            throw new RuntimeException('OpenAI is not configured. Set OPENAI_API_KEY to enable AI features.');
        }

        $model = config('services.openai.model', 'gpt-4o-mini');
        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(35)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => json_encode($context, JSON_THROW_ON_ERROR)],
                ],
                'response_format' => ['type' => 'json_object'],
                'temperature' => 0.2,
            ])
            ->throw()
            ->json();

        $content = data_get($response, 'choices.0.message.content');
        $result = json_decode((string) $content, true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($result)) {
            throw new UnexpectedValueException('The AI provider returned an invalid JSON response.');
        }

        AiUsageLog::create([
            'business_id' => $business->id,
            'user_id' => $userId,
            'lead_id' => $lead?->id,
            'action' => $action,
            'model' => data_get($response, 'model', $model),
            'input_tokens' => (int) data_get($response, 'usage.prompt_tokens', 0),
            'output_tokens' => (int) data_get($response, 'usage.completion_tokens', 0),
            'metadata' => ['response_id' => data_get($response, 'id')],
        ]);

        return $result;
    }
}
