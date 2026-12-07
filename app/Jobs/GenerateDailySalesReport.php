<?php

namespace App\Jobs;

use App\Models\Business;
use App\Models\DailySalesReport;
use App\Services\OpenAIService;
use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;
use UnexpectedValueException;

class GenerateDailySalesReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(public int $businessId, public string $reportDate) {}

    public function handle(OpenAIService $openAI): void
    {
        $business = Business::findOrFail($this->businessId);
        $date = CarbonImmutable::parse($this->reportDate);
        $leads = $business->leads()->whereDate('created_at', $date);
        $statusCounts = (clone $leads)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();
        $totalLeads = array_sum($statusCounts);
        $converted = (int) ($statusCounts['converted'] ?? 0);
        $categoryCounts = (clone $leads)
            ->whereNotNull('intent_category')
            ->selectRaw('intent_category, count(*) as total')
            ->groupBy('intent_category')
            ->pluck('total', 'intent_category')
            ->all();
        $metrics = [
            'date' => $date->toDateString(),
            'new_leads' => $totalLeads,
            'converted_leads' => $converted,
            'conversion_rate_percent' => $totalLeads > 0 ? round($converted / $totalLeads * 100, 1) : 0,
            'status_counts' => $statusCounts,
            'intent_categories' => $categoryCounts,
        ];

        $result = $openAI->completeJson(
            $business,
            null,
            'daily_sales_report',
            'Write a concise daily sales report from the supplied aggregate metrics. Return JSON with summary (2 to 4 short sentences) and one practical recommendation. Do not invent facts.',
            $metrics,
        );

        if (! is_string($result['summary'] ?? null) || ! is_string($result['recommendation'] ?? null)) {
            throw new UnexpectedValueException('The AI provider returned a sales report in an unsupported format.');
        }

        DailySalesReport::updateOrCreate(
            ['business_id' => $business->id, 'report_date' => $date->toDateString()],
            [
                'metrics' => $metrics,
                'summary' => $result['summary']."\n\nRecommendation: ".$result['recommendation'],
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'generated_at' => now(),
            ],
        );
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Daily AI sales report job failed.', [
            'business_id' => $this->businessId,
            'report_date' => $this->reportDate,
            'exception' => $exception?->getMessage(),
        ]);
    }
}
