<?php

namespace App\Http\Controllers;

use App\Jobs\AnalyzeLead;
use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:new,interested,converted,lost'],
        ]);

        $leads = $business->leads()
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('app.leads.index', compact('business', 'leads', 'filters'));
    }

    public function create(Request $request): View
    {
        return view('app.leads.create', [
            'business' => $request->attributes->get('business'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:255'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:5000'],
            'source' => ['required', 'in:manual,website,whatsapp,referral'],
        ]);

        $lead = $business->leads()->create([
            ...$data,
            'created_by' => $request->user()->id,
        ]);

        if ($lead->message) {
            $conversation = $lead->conversations()->create([
                'business_id' => $business->id,
                'channel' => $lead->source === 'whatsapp' ? 'whatsapp' : 'website',
                'last_message_at' => now(),
            ]);

            $conversation->messages()->create([
                'business_id' => $business->id,
                'sender' => 'customer',
                'channel' => $conversation->channel,
                'body' => $lead->message,
                'status' => 'received',
            ]);
        }

        if (config('services.openai.key')) {
            $lead->update(['ai_status' => 'queued']);
            AnalyzeLead::dispatch($lead->id, $request->user()->id);
            $message = 'Lead saved. AI categorization is queued.';
        } else {
            $message = 'Lead saved. Add an OpenAI API key to enable automatic AI categorization.';
        }

        return redirect()->route('app.leads.show', $lead)->with('status', $message);
    }

    public function show(Request $request, int $lead): View
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');
        $lead = $business->leads()
            ->with([
                'conversations.messages' => fn ($query) => $query->oldest(),
                'followUps' => fn ($query) => $query->latest('scheduled_at'),
            ])
            ->findOrFail($lead);

        return view('app.leads.show', [
            'business' => $business,
            'lead' => $lead,
            'whatsappConnected' => $business->whatsappAccount()->exists(),
        ]);
    }

    public function update(Request $request, int $lead): RedirectResponse
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');
        $lead = $business->leads()->findOrFail($lead);
        $data = $request->validate([
            'status' => ['required', 'in:new,interested,converted,lost'],
            'priority' => ['required', 'in:hot,warm,cold'],
        ]);

        $lead->update($data);

        return back()->with('status', 'Lead updated.');
    }

    public function analyze(Request $request, int $lead): RedirectResponse
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');
        $lead = $business->leads()->findOrFail($lead);

        if (! config('services.openai.key')) {
            return back()->withErrors(['ai' => 'Add an OpenAI API key in the server environment before running lead analysis.']);
        }

        $lead->update(['ai_status' => 'queued']);
        AnalyzeLead::dispatch($lead->id, $request->user()->id);

        return back()->with('status', 'AI lead analysis is queued.');
    }
}
