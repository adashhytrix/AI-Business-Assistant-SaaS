<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function whatsapp(Request $request): View
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');

        return view('app.settings.whatsapp', [
            'business' => $business,
            'account' => $business->whatsappAccount()->first(),
        ]);
    }

    public function updateWhatsapp(Request $request): RedirectResponse
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');
        $account = $business->whatsappAccount()->first();
        $data = $request->validate([
            'phone_number_id' => ['required', 'string', 'max:120'],
            'business_account_id' => ['nullable', 'string', 'max:120'],
            'access_token' => [Rule::requiredIf(! $account), 'nullable', 'string', 'max:4096'],
        ]);

        $attributes = [
            'phone_number_id' => $data['phone_number_id'],
            'business_account_id' => $data['business_account_id'] ?? null,
        ];

        if (! empty($data['access_token'])) {
            $attributes['access_token'] = $data['access_token'];
        }

        $business->whatsappAccount()->updateOrCreate([], $attributes);

        return back()->with('status', 'WhatsApp Cloud API settings saved.');
    }
}
