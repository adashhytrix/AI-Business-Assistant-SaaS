<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Services\OpenAIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;
use UnexpectedValueException;

class AnalyzeLead implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(public int $leadId, public ?int $userId = null) {}

    public function handle(OpenAIService $openAI): void
    {
        $lead = Lead::with('business')->findOrFail($this->leadId);
        $lead->update(['ai_status' => 'processing']);
        $result = $openAI->completeJson(
            $lead->business,
            $lead,
            'lead_analysis',
            'Classify this customer enquiry. Return JSON with intent_category (sales, support, or general), priority (hot, warm, or cold), lead_score (integer 0 to 100), summary (one concise sentence), and suggested_reply (a helpful reply in the business voice). Do not invent business policies, availability, prices, or promises.',
            [
                'business_name' => $lead->business->name,
                'industry' => $lead->business->industry,
                'customer_name' => $lead->name,
                'enquiry' => $lead->message,
            ],
            $this->userId,
        );

        $category = $result['intent_category'] ?? null;
        $priority = $result['priority'] ?? null;
        $score = filter_var($result['lead_score'] ?? null, FILTER_VALIDATE_INT);
        $summary = $result['summary'] ?? null;
        $suggestedReply = $result['suggested_reply'] ?? null;

        if (
            ! in_array($category, ['sales', 'support', 'general'], true)
            || ! in_array($priority, ['hot', 'warm', 'cold'], true)
            || $score === false
            || $score < 0
            || $score > 100
            || ! is_string($summary)
            || ! is_string($suggestedReply)
        ) {
            throw new UnexpectedValueException('The AI provider returned lead analysis in an unsupported format.');
        }

        $lead->update([
            'intent_category' => $category,
            'priority' => $priority,
            'lead_score' => $score,
            'summary' => $summary,
            'suggested_reply' => $suggestedReply,
            'ai_status' => 'complete',
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        Lead::whereKey($this->leadId)->update(['ai_status' => 'failed']);
        Log::error('AI lead analysis job failed.', [
            'lead_id' => $this->leadId,
            'exception' => $exception?->getMessage(),
        ]);
    }
}
