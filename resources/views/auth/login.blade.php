@extends('auth.layout')

@section('title', 'Sign in')

@section('content')
    <h1>Welcome back</h1>
    <p>Sign in to manage your leads and follow-ups.</p>
    @if ($errors->any())
        <div class="alert alert-danger admin-alert" role="alert">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Work email</label>
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button>
    </form>
    <div class="auth-footer">New here? <a href="{{ route('register') }}">Create your workspace</a></div>
@endsection
