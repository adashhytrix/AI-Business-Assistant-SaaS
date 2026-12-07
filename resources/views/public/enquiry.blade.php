<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact {{ $business->name }}</title>
    @vite(['resources/css/admin.css'])
</head>
<body class="admin-app">
    <main class="auth-page">
        <section class="auth-card">
            <div class="admin-brand px-0 pb-0"><span class="admin-brand-mark">✳</span> {{ $business->name }}</div>
            @if (session('submitted'))
                <h1>Thanks for reaching out!</h1>
                <p>Your enquiry has been sent to {{ $business->name }}. The team will follow up with you.</p>
            @else
                <h1>How can we help?</h1>
                <p>Send a message to {{ $business->name }} and the team will get back to you.</p>
                <form method="POST" action="{{ route('public.inquiry.store', $business->slug) }}">
                    @csrf
                    <div class="visually-hidden" aria-hidden="true">
                        <label for="company_website">Leave this field empty</label>
                        <input id="company_website" name="company_website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="name">Your name</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="160" required>
                        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255">
                        @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="phone">Phone</label>
                        <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="40">
                        @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <div class="form-text">Provide an email or phone number.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="message">How can we help?</label>
                        <textarea class="form-control" id="message" name="message" rows="4" maxlength="5000" required>{{ old('message') }}</textarea>
                        @error('message')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-primary w-100 py-2" type="submit">Send enquiry</button>
                </form>
            @endif
            <div class="auth-footer">Powered by Brightdesk</div>
        </section>
    </main>
</body>
</html>
