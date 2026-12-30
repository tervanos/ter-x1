<?php

namespace App\Http\Controllers;

use App\Models\BillingCheckout;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class StripeCheckoutController extends Controller
{
    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:starter,professional,enterprise'],
            'email' => ['nullable', 'email', 'max:180'],
        ]);

        $plan = collect(config('tervanos.plans'))->firstWhere('slug', $validated['plan']);
        if (! $plan) {
            return redirect()->route('pricing')->with('error', 'Selected plan could not be found.');
        }

        $secret = (string) config('services.stripe.secret');
        if ($secret === '') {
            return redirect()->route('pricing')->with('error', 'Checkout is currently unavailable. Please contact hello@tervanos.net.');
        }

        $customerEmail = $validated['email'] ?? $request->user()?->email;

        $payload = [
            'mode' => 'subscription',
            'line_items[0][quantity]' => 1,
            'line_items[0][price_data][currency]' => 'usd',
            'line_items[0][price_data][unit_amount]' => (int) $plan['amount_cents'],
            'line_items[0][price_data][recurring][interval]' => 'month',
            'line_items[0][price_data][product_data][name]' => 'Tervanos '.$plan['name'].' Plan',
            'line_items[0][price_data][product_data][description]' => $plan['description'],
            'success_url' => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel').'?session_id={CHECKOUT_SESSION_ID}',
            'metadata[plan_slug]' => $plan['slug'],
        ];

        if ($customerEmail) {
            $payload['customer_email'] = $customerEmail;
        }

        try {
            $response = Http::withBasicAuth($secret, '')
                ->asForm()
                ->timeout(15)
                ->post('https://api.stripe.com/v1/checkout/sessions', $payload);
        } catch (\Throwable $e) {
            Log::error('Stripe checkout creation failed: '.$e->getMessage());

            return redirect()->route('pricing')->with('error', 'Could not start checkout right now. Please try again.');
        }

        if (! $response->successful() || empty($response->json('url')) || empty($response->json('id'))) {
            Log::error('Stripe API error', ['status' => $response->status(), 'body' => $response->body()]);

            return redirect()->route('pricing')->with('error', 'Payment session could not be initialized. Please try again.');
        }

        $session = $response->json();

        BillingCheckout::create([
            'user_id' => $request->user()?->id,
            'stripe_session_id' => $session['id'],
            'plan_slug' => $plan['slug'],
            'plan_name' => $plan['name'],
            'amount_cents' => (int) $plan['amount_cents'],
            'currency' => 'usd',
            'customer_email' => $customerEmail,
            'status' => 'pending',
        ]);

        return redirect()->away($session['url']);
    }

    public function success(Request $request): View
    {
        $sessionId = (string) $request->query('session_id', '');
        $checkout = null;

        if ($sessionId !== '') {
            $checkout = BillingCheckout::where('stripe_session_id', $sessionId)->first();

            $secret = (string) config('services.stripe.secret');
            if ($secret !== '' && $checkout) {
                try {
                    $response = Http::withBasicAuth($secret, '')
                        ->timeout(10)
                        ->get('https://api.stripe.com/v1/checkout/sessions/'.urlencode($sessionId));

                    if ($response->successful()) {
                        $data = $response->json();
                        $isPaid = in_array($data['payment_status'] ?? '', ['paid', 'no_payment_required'], true)
                            || ($data['status'] ?? '') === 'complete';

                        $checkout->update([
                            'status' => $isPaid ? 'paid' : $checkout->status,
                            'customer_email' => $data['customer_details']['email'] ?? $checkout->customer_email,
                            'paid_at' => $isPaid ? ($checkout->paid_at ?? now()) : $checkout->paid_at,
                        ]);

                        if ($isPaid) {
                            AuditLogger::log(
                                'billing.checkout_completed',
                                'BillingCheckout',
                                $checkout->id,
                                "Subscription checkout completed for {$checkout->plan_name} plan."
                            );
                        }
                    }
                } catch (\Throwable $e) {
                    Log::warning('Unable to refresh Stripe session: '.$e->getMessage());
                }
            }
        }

        return view('pages.checkout-success', [
            'brand' => config('tervanos'),
            'checkout' => $checkout,
        ]);
    }

    public function cancel(Request $request): View
    {
        $sessionId = (string) $request->query('session_id', '');
        $checkout = null;

        if ($sessionId !== '') {
            $checkout = BillingCheckout::where('stripe_session_id', $sessionId)->first();
            if ($checkout && $checkout->status === 'pending') {
                $checkout->update(['status' => 'cancelled']);
            }
        }

        return view('pages.checkout-cancel', [
            'brand' => config('tervanos'),
            'checkout' => $checkout,
        ]);
    }
}
