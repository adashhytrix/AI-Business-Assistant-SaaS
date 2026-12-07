<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');

        $leads = $business->leads();

        return view('app.dashboard', [
            'business' => $business,
            'leadCount' => (clone $leads)->count(),
            'newLeads' => (clone $leads)->where('status', 'new')->count(),
            'interestedLeads' => (clone $leads)->where('status', 'interested')->count(),
            'convertedLeads' => (clone $leads)->where('status', 'converted')->count(),
            'followUps' => $business->followUps()
                ->with('lead:id,name')
                ->whereNull('completed_at')
                ->orderBy('scheduled_at')
                ->limit(8)
                ->get(),
            'recentLeads' => $business->leads()->latest()->limit(6)->get(),
            'subscription' => $business->subscriptions()->with('plan')->where('status', 'active')->latest()->first(),
        ]);
    }
}
