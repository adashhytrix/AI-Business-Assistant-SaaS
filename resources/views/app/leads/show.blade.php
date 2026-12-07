@extends('layouts.admin')

@section('title', $lead->name)

@section('content')
    <div class="page-heading">
        <div><h1>{{ $lead->name }}</h1><p>{{ $lead->email ?: 'No email' }} · {{ $lead->phone ?: 'No phone' }} · Added {{ $lead->created_at->format('M j, Y') }}</p></div>
        <a class="btn btn-outline-secondary" href="{{ route('app.leads.index') }}">Back to leads</a>
    </div>
    <div class="lead-detail-grid">
        <div>
            <section class="admin-card mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="section-title mb-0">AI lead insights</h2><span class="badge-soft {{ $lead->priority }}">{{ $lead->priority }} priority</span></div>
                @if ($lead->intent_category)
                    <div class="row g-3 mb-3">
                        <div class="col-sm-4"><div class="metric-label">Category</div><strong>{{ ucfirst($lead->intent_category) }}</strong></div>
                        <div class="col-sm-4"><div class="metric-label">Lead score</div><strong>{{ $lead->lead_score ?? '—' }} / 100</strong></div>
                        <div class="col-sm-4"><div class="metric-label">Source</div><strong>{{ ucfirst($lead->source) }}</strong></div>
                    </div>
                    <p class="small text-secondary mb-2">{{ $lead->summary }}</p>
                    <div class="p-3 rounded bg-light small"><strong>Suggested reply</strong><div class="mt-2">{{ $lead->suggested_reply }}</div></div>
                @else
                    <p class="small text-secondary">
                        @if ($lead->ai_status === 'queued')
                            AI analysis is queued and will appear here when the queue worker processes it.
                        @elseif ($lead->ai_status === 'processing')
                            AI analysis is in progress.
                        @elseif ($lead->ai_status === 'failed')
                            The last AI analysis failed. Check the application logs before trying again.
                        @else
                            This enquiry has not been analyzed yet. Configure OpenAI to categorize it and draft a suggested response.
                        @endif
                    </p>
                @endif
                <form class="mt-3" method="POST" action="{{ route('app.leads.analyze', $lead) }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Analyze with AI</button>
                </form>
            </section>

            <section class="admin-card mb-3">
                <h2 class="section-title">Enquiry</h2>
                <p class="small text-secondary mb-0">{{ $lead->message ?: 'No enquiry text was provided.' }}</p>
            </section>

            <section class="admin-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title mb-0">Conversations</h2>
                    <span class="badge-soft">{{ $lead->conversations->count() }} threads</span>
                </div>
                @forelse ($lead->conversations as $conversation)
                    <div class="border-bottom mb-3 pb-2">
                        <div class="d-flex justify-content-between mb-3"><strong class="small text-capitalize">{{ $conversation->channel }}</strong><span class="text-secondary small">{{ $conversation->status }}</span></div>
                        @forelse ($conversation->messages as $message)
                            <div class="conversation-message {{ in_array($message->sender, ['business', 'assistant'], true) ? 'outgoing' : '' }}">{{ $message->body }}</div>
                            <div class="conversation-meta text-end">{{ ucfirst($message->sender) }} · {{ $message->created_at->format('M j, g:i a') }} · {{ $message->status }}</div>
                        @empty
                            <div class="empty-state py-2">No messages in this conversation.</div>
                        @endforelse
                    </div>
                @empty
                    <div class="empty-state">No conversation started yet.</div>
                @endforelse
                @if ($whatsappConnected)
                    @if ($lead->phone)
                        <form method="POST" action="{{ route('app.messages.store', $lead) }}" class="mt-3">
                            @csrf
                            <label class="form-label" for="whatsapp-message">Send WhatsApp message</label>
                            <textarea class="form-control mb-2" id="whatsapp-message" name="message" rows="3" maxlength="4096" required>{{ old('message', $lead->suggested_reply) }}</textarea>
                            <button class="btn btn-primary" type="submit">Queue WhatsApp message</button>
                        </form>
                    @else
                        <div class="alert alert-warning admin-alert mb-0">Add a phone number to this lead before sending WhatsApp messages.</div>
                    @endif
                @else
                    <div class="alert alert-light border admin-alert mb-0">Connect WhatsApp in <a href="{{ route('app.settings.whatsapp') }}">settings</a> to send messages.</div>
                @endif
            </section>
        </div>

        <aside>
            <section class="admin-card mb-3">
                <h2 class="section-title">Lead status</h2>
                <form method="POST" action="{{ route('app.leads.update', $lead) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label" for="status">Pipeline stage</label>
                        <select class="form-select" id="status" name="status">
                            @foreach (['new', 'interested', 'converted', 'lost'] as $status)
                                <option value="{{ $status }}" @selected($lead->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="priority">Priority</label>
                        <select class="form-select" id="priority" name="priority">
                            @foreach (['hot', 'warm', 'cold'] as $priority)
                                <option value="{{ $priority }}" @selected($lead->priority === $priority)>{{ ucfirst($priority) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Save changes</button>
                </form>
            </section>

            <section class="admin-card mb-3">
                <h2 class="section-title">Schedule a follow-up</h2>
                <form method="POST" action="{{ route('app.follow-ups.store', $lead) }}">
                    @csrf
                    <div class="mb-3"><label class="form-label" for="scheduled_at">Reminder time</label><input class="form-control" id="scheduled_at" name="scheduled_at" type="datetime-local" min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" value="{{ old('scheduled_at') }}" required></div>
                    <div class="mb-3"><label class="form-label" for="note">Note</label><textarea class="form-control" id="note" name="note" rows="2" maxlength="2000">{{ old('note') }}</textarea></div>
                    <button class="btn btn-outline-secondary w-100" type="submit">Set reminder</button>
                </form>
                <hr>
                @forelse ($lead->followUps as $followUp)
                    <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom">
                        <div><strong class="small">{{ $followUp->scheduled_at->format('M j, Y g:i a') }}</strong><div class="text-secondary small">{{ $followUp->note ?: 'Follow-up' }}</div></div>
                        @if ($followUp->completed_at)
                            <span class="badge-soft converted">Done</span>
                        @else
                            <form method="POST" action="{{ route('app.follow-ups.complete', [$lead, $followUp]) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Done</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="text-secondary small">No follow-ups scheduled.</div>
                @endforelse
            </section>
        </aside>
    </div>
@endsection
