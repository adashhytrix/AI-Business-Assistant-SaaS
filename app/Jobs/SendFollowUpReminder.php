<?php

namespace App\Jobs;

use App\Models\FollowUp;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class SendFollowUpReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public int $followUpId) {}

    public function handle(): void
    {
        $followUp = FollowUp::with(['createdBy', 'lead.business'])->findOrFail($this->followUpId);

        if (! $followUp->createdBy) {
            throw new RuntimeException('The follow-up owner no longer exists, so its reminder cannot be delivered.');
        }

        $body = "Follow-up reminder for {$followUp->lead->name}."
            .($followUp->note ? "\n\nNote: {$followUp->note}" : '')
            ."\n\nBusiness: {$followUp->lead->business->name}"
            ."\nScheduled: ".$followUp->scheduled_at->toDayDateTimeString();

        Mail::raw($body, function ($mail) use ($followUp) {
            $mail->to($followUp->createdBy->email)
                ->subject('Follow-up reminder: '.$followUp->lead->name);
        });

        $followUp->update(['reminded_at' => now()]);
    }

    public function failed(?Throwable $exception): void
    {
        FollowUp::whereKey($this->followUpId)
            ->whereNull('reminded_at')
            ->update(['reminder_queued_at' => null]);
        Log::error('Follow-up reminder job failed.', [
            'follow_up_id' => $this->followUpId,
            'exception' => $exception?->getMessage(),
        ]);
    }
}
