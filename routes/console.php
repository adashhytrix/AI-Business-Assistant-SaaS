<?php

use App\Jobs\GenerateDailySalesReport;
use App\Jobs\SendFollowUpReminder;
use App\Models\Business;
use App\Models\FollowUp;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('reports:generate-daily', function () {
    Business::query()->select('id')->chunkById(100, function ($businesses) {
        foreach ($businesses as $business) {
            GenerateDailySalesReport::dispatch($business->id, today()->toDateString());
        }
    });

    $this->info('Daily report jobs queued for all businesses.');
})->purpose('Queue an AI sales report for every business');

Artisan::command('followups:queue-reminders', function () {
    FollowUp::query()
        ->whereNull('completed_at')
        ->whereNull('reminded_at')
        ->whereNull('reminder_queued_at')
        ->where('scheduled_at', '<=', now())
        ->select('id')
        ->chunkById(100, function ($followUps) {
            foreach ($followUps as $followUp) {
                $claimed = DB::table('follow_ups')
                    ->where('id', $followUp->id)
                    ->whereNull('completed_at')
                    ->whereNull('reminder_queued_at')
                    ->update(['reminder_queued_at' => now()]);

                if ($claimed) {
                    SendFollowUpReminder::dispatch($followUp->id);
                }
            }
        });

    $this->info('Due follow-up reminder jobs queued.');
})->purpose('Queue email reminders for due follow-ups');

Schedule::command('reports:generate-daily')->dailyAt('18:00')->withoutOverlapping();
Schedule::command('followups:queue-reminders')->everyMinute()->withoutOverlapping();
