<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Plans · AI Business Assistant</title>
    @vite(['resources/css/admin.css'])
</head>
<body class="admin-app">
    <header class="d-flex justify-content-between align-items-center px-4 py-3 bg-white border-bottom">
        <a class="admin-brand p-0" href="{{ url('/') }}"><span class="admin-brand-mark">✳</span> Brightdesk</a>
        <div class="d-flex gap-2"><a class="btn btn-outline-secondary" href="{{ route('login') }}">Sign in</a><a class="btn btn-primary" href="{{ route('register') }}">Create workspace</a></div>
    </header>
    <main class="container py-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold" style="letter-spacing:-.05em">Simple plans for growing teams</h1>
            <p class="text-secondary">All prices are monthly subscription prices in Indian rupees.</p>
        </div>
        <div class="row g-3 justify-content-center">
            @forelse ($plans as $plan)
                <div class="col-md-4">
                    <section class="plan-card h-100 p-4">
                        <h2 class="h5 fw-bold">{{ $plan->name }}</h2>
                        <div class="plan-price my-3">₹{{ number_format((float) $plan->monthly_price) }} <small>/ month</small></div>
                        <div class="text-secondary small mb-4">Monthly SaaS subscription</div>
                        <a class="btn btn-primary w-100" href="{{ route('register') }}">Create workspace</a>
                    </section>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">Run <code>php artisan db:seed</code> to load subscription plans.</div></div>
            @endforelse
        </div>
        <p class="small text-secondary text-center mt-4">Illustrative gross subscription revenue; API, hosting, support, taxes and other expenses are additional. Plan checkout and billing are not connected yet.</p>
    </main>
</body>
</html>
