@extends('layouts.admin')

@section('title', 'Add a lead')

@section('content')
    <div class="page-heading">
        <div><h1>Add a lead</h1><p>Capture an enquiry and keep the conversation attached to the customer.</p></div>
        <a class="btn btn-outline-secondary" href="{{ route('app.leads.index') }}">Back to leads</a>
    </div>
    <section class="admin-card">
        <form method="POST" action="{{ route('app.leads.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label" for="name">Customer name</label>
                <input class="form-control" id="name" name="name" value="{{ old('name') }}" required maxlength="160" autofocus>
                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="source">Enquiry source</label>
                <select class="form-select" id="source" name="source" required>
                    @foreach (['manual' => 'Manual entry', 'website' => 'Website', 'whatsapp' => 'WhatsApp', 'referral' => 'Referral'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('source', 'manual') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255">
                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone">Phone number</label>
                <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="40">
                @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <div class="form-text">Provide an email or phone number; include country code for WhatsApp.</div>
            </div>
            <div class="col-12">
                <label class="form-label" for="message">Customer enquiry</label>
                <textarea class="form-control" id="message" name="message" rows="5" maxlength="5000">{{ old('message') }}</textarea>
                @error('message')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save lead</button>
                <a class="btn btn-outline-secondary" href="{{ route('app.leads.index') }}">Cancel</a>
            </div>
        </form>
    </section>
@endsection
