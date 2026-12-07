<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveBusiness
{
    public function handle(Request $request, Closure $next): Response
    {
        $business = $request->user()
            ->businesses()
            ->orderBy('business_user.created_at')
            ->first();

        abort_if(! $business, 403, 'Your account is not associated with a business.');
        $request->attributes->set('business', $business);

        return $next($request);
    }
}
