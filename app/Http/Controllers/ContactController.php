<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryReceived;
use App\Models\ContactInquiry;
use App\Rules\TurnstileRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('pages.contact', [
            'brand' => config('tervanos'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'company' => ['required', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'team_size' => ['required', 'string', 'in:1-10,11-50,51-200,201-1000,1000+'],
            'topic' => ['required', 'string', 'in:demo,pricing,architecture,pilot,enterprise,other'],
            'preferred_date' => ['nullable', 'string', 'max:40'],
            'preferred_time' => ['nullable', 'string', 'max:20'],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ];

        if (config('services.turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new TurnstileRule()];
        }

        $validated = $request->validate($rules, [
            'consent.accepted' => 'Please confirm permission for Tervanos to store these details and respond to your inquiry.',
            'cf-turnstile-response.required' => 'Please complete the security verification check.',
        ]);

        $inquiry = ContactInquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'],
            'phone' => $validated['phone'] ?? null,
            'team_size' => $validated['team_size'],
            'topic' => $validated['topic'],
            'preferred_date' => $validated['preferred_date'] ?? null,
            'preferred_time' => $validated['preferred_time'] ?? null,
            'message' => $validated['message'] ?? null,
            'consent' => true,
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to(config('tervanos.email', 'hello@tervanos.net'))
                ->send(new ContactInquiryReceived($inquiry));
        } catch (\Throwable $e) {
            Log::warning('SMTP contact notification failed: '.$e->getMessage());
        }

        return redirect()
            ->to(route('contact').'#demo')
            ->with('success', 'Thank you, '.$validated['name'].'. Your request has been recorded and our team will reply to '.$validated['email'].' shortly.');
    }
}
