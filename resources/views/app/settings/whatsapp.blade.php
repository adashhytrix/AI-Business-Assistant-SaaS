@extends('layouts.admin')

@section('title', 'WhatsApp settings')

@section('content')
    <div class="page-heading">
        <div><h1>WhatsApp Cloud API</h1><p>Connect a Meta WhatsApp Business phone number to send customer messages.</p></div>
    </div>
    <div class="row g-3">
        <div class="col-lg-7">
            <section class="admin-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title mb-0">Business account credentials</h2>
                    @if ($account)<span class="integration-status">● Configured</span>@endif
                </div>
                <form method="POST" action="{{ route('app.settings.whatsapp.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="phone_number_id">Phone number ID</label>
                        <input class="form-control" id="phone_number_id" name="phone_number_id" value="{{ old('phone_number_id', $account?->phone_number_id) }}" autocomplete="off" required>
                        @error('phone_number_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="business_account_id">WhatsApp Business Account ID</label>
                        <input class="form-control" id="business_account_id" name="business_account_id" value="{{ old('business_account_id', $account?->business_account_id) }}" autocomplete="off">
                        @error('business_account_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="access_token">Permanent access token</label>
                        <input class="form-control" id="access_token" name="access_token" type="password" autocomplete="new-password" placeholder="{{ $account ? 'Leave blank to keep the current token' : 'Paste the token from Meta' }}" @required(! $account)>
                        <div class="form-text">Stored encrypted. It is never shown again after saving.</div>
                        @error('access_token')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-primary" type="submit">Save WhatsApp settings</button>
                </form>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="admin-card">
                <h2 class="section-title">Before going live</h2>
                <ul class="small text-secondary ps-3 mb-0">
                    <li class="mb-2">Create and verify your WhatsApp Business Platform app in Meta.</li>
                    <li class="mb-2">Use a permanent access token with permission to send WhatsApp messages.</li>
                    <li class="mb-2">Collect customer consent and follow Meta’s messaging and template rules.</li>
                    <li>Messages are queued and need a running Laravel queue worker.</li>
                </ul>
            </section>
        </div>
    </div>
@endsection
