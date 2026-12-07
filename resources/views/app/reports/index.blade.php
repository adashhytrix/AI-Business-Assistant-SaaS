@extends('layouts.admin')

@section('title', 'AI sales reports')

@section('content')
    <div class="page-heading">
        <div><h1>AI sales reports</h1><p>Daily summaries based on your lead and conversion activity.</p></div>
    </div>
    @unless ($aiConfigured)
        <div class="alert alert-warning admin-alert">Set <code>OPENAI_API_KEY</code> in the server environment to enable AI sales reports.</div>
    @endunless
    <section class="admin-card">
        @forelse ($reports as $report)
            <article class="py-3 border-bottom">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                    <h2 class="section-title mb-0">{{ $report->report_date->format('l, F j, Y') }}</h2>
                    <span class="text-secondary small">{{ $report->generated_at?->format('g:i a') }}</span>
                </div>
                <div class="d-flex flex-wrap gap-3 mb-2 small">
                    <span><strong>{{ $report->metrics['new_leads'] ?? 0 }}</strong> new leads</span>
                    <span><strong>{{ $report->metrics['converted_leads'] ?? 0 }}</strong> converted</span>
                    <span><strong>{{ $report->metrics['conversion_rate_percent'] ?? 0 }}%</strong> conversion rate</span>
                </div>
                <p class="small text-secondary mb-0">{{ $report->summary }}</p>
            </article>
        @empty
            <div class="empty-state">No reports yet. Reports are generated daily at 6:00 PM after OpenAI is configured.</div>
        @endforelse
        @if ($reports->hasPages())
            <div class="mt-3">{{ $reports->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
@endsection
