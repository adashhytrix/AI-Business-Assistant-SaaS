<?php

namespace App\Http\Controllers;

use App\Jobs\SendWhatsAppMessage;
use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WhatsAppMessageController extends Controller
{
    public function store(Request $request, int $lead): RedirectResponse
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');
        $lead = $business->leads()->findOrFail($lead);

        if (! $business->whatsappAccount()->exists()) {
            return back()->withErrors(['whatsapp' => 'Connect a WhatsApp Cloud API account in settings before sending a message.']);
        }

        if (! $lead->phone) {
            return back()->withErrors(['whatsapp' => 'Add the lead’s phone number before sending a WhatsApp message.']);
        }

        $data = $request->validate([
            'message' => ['required', 'string', 'max:4096'],
        ]);

        $conversation = $lead->conversations()->firstOrCreate(
            ['channel' => 'whatsapp', 'status' => 'open'],
            ['business_id' => $business->id],
        );
        $message = $conversation->messages()->create([
            'business_id' => $business->id,
            'sent_by_user_id' => $request->user()->id,
            'sender' => 'business',
            'channel' => 'whatsapp',
            'body' => $data['message'],
            'status' => 'queued',
        ]);
        $conversation->update(['last_message_at' => now()]);

        SendWhatsAppMessage::dispatch($message->id);

        return back()->with('status', 'WhatsApp message queued for delivery.');
    }
}
