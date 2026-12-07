@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Good {{ now()->format('A') === 'AM' ? 'morning' : 'afternoon' }}, {{ auth()->user()->name }}</h1>
            <p>Here’s what’s happening with {{ $business->name }}.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('app.leads.create') }}">＋ Add a lead</a>
    </div>

    <div class="row g-3 kpi-strip">
        <div class="col-6 col-xl-3"><div class="admin-card"><div class="metric-label">Total leads</div><div class="metric-value">{{ number_format($leadCount) }}</div><div class="metric-hint">Across all statuses</div></div></div>
        <div class="col-6 col-xl-3"><div class="admin-card"><div class="metric-label">New leads</div><div class="metric-value">{{ number_format($newLeads) }}</div><div class="metric-hint">Ready for a first reply</div></div></div>
        <div class="col-6 col-xl-3"><div class="admin-card"><div class="metric-label">Interested</div><div class="metric-value">{{ number_format($interestedLeads) }}</div><div class="metric-hint">Active opportunities</div></div></div>
        <div class="col-6 col-xl-3"><div class="admin-card"><div class="metric-label">Converted</div><div class="metric-value">{{ number_format($convertedLeads) }}</div><div class="metric-hint">Marked as customers</div></div></div>
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="admin-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title mb-0">Recent leads</h2>
                    <a class="small text-decoration-none" href="{{ route('app.leads.index') }}">View all →</a>
                </div>
                @if ($recentLeads->isEmpty())
                    <div class="empty-state">Your lead inbox is ready. Add a lead to get started.</div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>Customer</th><th>Category</th><th>Status</th><th>Added</th></tr></thead>
                            <tbody>
                                @foreach ($recentLeads as $lead)
                                    <tr>
                                        <td><a href="{{ route('app.leads.show', $lead) }}">{{ $lead->name }}</a><div class="text-secondary small">{{ $lead->email ?: $lead->phone }}</div></td>
                                        <td>{{ $lead->intent_category ? ucfirst($lead->intent_category) : '—' }}</td>
                                        <td><span class="badge-soft {{ $lead->status }}">{{ $lead->status }}</span></td>
                                        <td>{{ $lead->created_at->format('M j') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
        <div class="col-xl-4">
            <section class="admin-card mb-3">
                <h2 class="section-title">Public enquiry form</h2>
                <p class="small text-secondary">Share this link to collect customer enquiries directly into this workspace.</p>
                <div class="input-group input-group-sm">
                    <input class="form-control" aria-label="Public enquiry URL" value="{{ route('public.inquiry', $business->slug) }}" readonly>
                    <a class="btn btn-outline-secondary" href="{{ route('public.inquiry', $business->slug) }}" target="_blank" rel="noopener">Open</a>
                </div>
            </section>
            <section class="admin-card mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title mb-0">Follow-ups</h2>
                    <span class="badge-soft">{{ $followUps->count() }} open</span>
                </div>
                @forelse ($followUps as $followUp)
                    <div class="d-flex justify-content-between gap-2 py-2 border-bottom">
                        <div><a class="small fw-semibold text-decoration-none" href="{{ route('app.leads.show', $followUp->lead) }}">{{ $followUp->lead->name }}</a><div class="text-secondary small">{{ $followUp->note ?: 'Follow-up' }}</div></div>
                        <time class="text-secondary small text-nowrap">{{ $followUp->scheduled_at->format('M j, g:i a') }}</time>
                    </div>
                @empty
                    <div class="empty-state py-4">No open reminders.</div>
                @endforelse
            </section>
            <section class="admin-card">
                <h2 class="section-title">Your plan</h2>
                @if ($subscription)
                    <div class="d-flex justify-content-between align-items-center"><strong>{{ $subscription->plan->name }}</strong><span class="badge-soft converted">{{ ucfirst($subscription->status) }}</span></div>
                    <div class="text-secondary small mt-2">₹{{ number_format((float) $subscription->plan->monthly_price) }} / month</div>
                @else
                    <div class="text-secondary small mb-3">Choose a subscription when you’re ready to upgrade.</div>
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('plans') }}">Compare plans</a>
                @endif
            </section>
        </div>
    </div>
@endsection
