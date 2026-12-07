@extends('layouts.admin')

@section('title', 'Leads')

@section('content')
    <div class="page-heading">
        <div><h1>Leads</h1><p>Keep every customer enquiry moving forward.</p></div>
        <a class="btn btn-primary" href="{{ route('app.leads.create') }}">＋ Add a lead</a>
    </div>

    <section class="admin-card">
        <form class="row g-2 align-items-end mb-3" method="GET" action="{{ route('app.leads.index') }}">
            <div class="col-md-6">
                <label class="form-label" for="q">Search customers</label>
                <input class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Name, email or phone">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All statuses</option>
                    @foreach (['new', 'interested', 'converted', 'lost'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a class="btn btn-outline-secondary" href="{{ route('app.leads.index') }}">Clear</a>
            </div>
        </form>
        @if ($leads->isEmpty())
            <div class="empty-state">No leads found. Add your first customer enquiry.</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Customer</th><th>Category</th><th>Priority</th><th>Status</th><th>Source</th><th>Added</th></tr></thead>
                    <tbody>
                        @foreach ($leads as $lead)
                            <tr>
                                <td><a href="{{ route('app.leads.show', $lead) }}">{{ $lead->name }}</a><div class="text-secondary small">{{ $lead->email ?: $lead->phone }}</div></td>
                                <td>{{ $lead->intent_category ? ucfirst($lead->intent_category) : 'Not analyzed' }}</td>
                                <td><span class="badge-soft {{ $lead->priority }}">{{ ucfirst($lead->priority) }}</span></td>
                                <td><span class="badge-soft {{ $lead->status }}">{{ ucfirst($lead->status) }}</span></td>
                                <td>{{ ucfirst($lead->source) }}</td>
                                <td>{{ $lead->created_at->format('M j, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $leads->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
@endsection
