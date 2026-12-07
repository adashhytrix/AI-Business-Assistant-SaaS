<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · AI Business Assistant</title>
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="admin-app">
    <main class="auth-page">
        <section class="auth-card">
            <a class="admin-brand px-0 pb-0" href="{{ url('/') }}"><span class="admin-brand-mark">✳</span> Brightdesk</a>
            @yield('content')
        </section>
    </main>
</body>
</html>
