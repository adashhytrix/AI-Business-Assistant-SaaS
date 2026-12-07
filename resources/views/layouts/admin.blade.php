<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workspace') · AI Business Assistant</title>
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="admin-app">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('app.dashboard') }}"><span class="admin-brand-mark">✳</span> Brightdesk</a>
            <div class="admin-nav-label">Workspace</div>
            <nav class="admin-nav" aria-label="Workspace navigation">
                <a href="{{ route('app.dashboard') }}" @class(['active' => request()->routeIs('app.dashboard')])><span class="nav-icon">⌂</span> Overview</a>
                <a href="{{ route('app.leads.index') }}" @class(['active' => request()->routeIs('app.leads.*')])><span class="nav-icon">◎</span> Leads</a>
                <a href="{{ route('app.reports.index') }}" @class(['active' => request()->routeIs('app.reports.*')])><span class="nav-icon">▤</span> AI reports</a>
            </nav>
            <div class="admin-nav-label">Account</div>
            <nav class="admin-nav" aria-label="Account navigation">
                <a href="{{ route('app.settings.whatsapp') }}" @class(['active' => request()->routeIs('app.settings.*')])><span class="nav-icon">◉</span> WhatsApp</a>
                <a href="{{ route('plans') }}"><span class="nav-icon">◇</span> Plans &amp; billing</a>
            </nav>
            <div class="admin-sidebar-bottom">
                <div class="admin-nav-label">Signed in as</div>
                <div class="px-2 small fw-semibold">{{ auth()->user()->name }}</div>
                <div class="px-2 mt-1 text-secondary small text-truncate">{{ $business->name }}</div>
            </div>
        </aside>
        <div class="admin-main">
            <header class="admin-topbar">
                <span class="user-label">{{ $business->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Sign out</button>
                </form>
            </header>
            <main class="admin-content">
                @if (session('status'))
                    <div class="alert alert-success admin-alert" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger admin-alert" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
