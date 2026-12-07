<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    public function store(Request $request, int $lead): RedirectResponse
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');
        $lead = $business->leads()->findOrFail($lead);
        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:2000'],
            'scheduled_at' => ['required', 'date', 'after:now'],
        ]);

        $lead->followUps()->create([
            ...$data,
            'business_id' => $business->id,
            'created_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Follow-up reminder scheduled.');
    }

    public function complete(Request $request, int $lead, int $followUp): RedirectResponse
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');
        $lead = $business->leads()->findOrFail($lead);
        $followUp = $lead->followUps()->findOrFail($followUp);
        $followUp->update(['completed_at' => now()]);

        return back()->with('status', 'Follow-up marked complete.');
    }
}
