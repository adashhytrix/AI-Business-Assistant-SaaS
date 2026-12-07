@extends('auth.layout')

@section('title', 'Create your workspace')

@section('content')
    <h1>Create your workspace</h1>
    <p>Keep customer enquiries and follow-ups in one place.</p>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="name">Your name</label>
            <input class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="business_name">Business name</label>
            <input class="form-control" id="business_name" name="business_name" value="{{ old('business_name') }}" required>
            @error('business_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="industry">Industry</label>
            <select class="form-select" id="industry" name="industry" required>
                <option value="">Choose an industry</option>
                <option value="coaching" @selected(old('industry') === 'coaching')>Coaching &amp; education</option>
                <option value="real_estate" @selected(old('industry') === 'real_estate')>Real estate</option>
                <option value="travel" @selected(old('industry') === 'travel')>Travel</option>
                <option value="restaurant" @selected(old('industry') === 'restaurant')>Restaurant</option>
                <option value="shop" @selected(old('industry') === 'shop')>Shop &amp; retail</option>
                <option value="other" @selected(old('industry') === 'other')>Other small business</option>
            </select>
            @error('industry')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Work email</label>
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required>
                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="password_confirmation">Confirm password</label>
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit">Create workspace</button>
    </form>
    <div class="auth-footer">Already have an account? <a href="{{ route('login') }}">Sign in</a></div>
@endsection
