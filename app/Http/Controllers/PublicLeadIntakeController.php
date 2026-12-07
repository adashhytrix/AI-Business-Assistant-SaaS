<?php

namespace App\Http\Controllers;

use App\Jobs\AnalyzeLead;
use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicLeadIntakeController extends Controller
{
    public function create(Business $business): View
    {
        return view('public.enquiry', compact('business'));
    }

    public function store(Request $request, Business $business): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:255'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:5000'],
            'company_website' => ['prohibited'],
        ]);

        $lead = DB::transaction(function () use ($business, $data) {
            $lead = $business->leads()->create([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'message' => $data['message'],
                'source' => 'website',
            ]);
            $conversation = $lead->conversations()->create([
                'business_id' => $business->id,
                'channel' => 'website',
                'last_message_at' => now(),
            ]);
            $conversation->messages()->create([
                'business_id' => $business->id,
                'sender' => 'customer',
                'channel' => 'website',
                'body' => $lead->message,
                'status' => 'received',
            ]);

            return $lead;
        });

        if (config('services.openai.key')) {
            $userId = $business->users()->orderBy('business_user.created_at')->value('users.id');
            $lead->update(['ai_status' => 'queued']);
            AnalyzeLead::dispatch($lead->id, $userId);
        }

        return redirect()->route('public.inquiry', $business->slug)->with('submitted', true);
    }
}
