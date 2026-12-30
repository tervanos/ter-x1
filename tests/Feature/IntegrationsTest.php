<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryReceived;
use App\Models\BillingCheckout;
use App\Models\User;
use Database\Seeders\TervanosDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class IntegrationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TervanosDemoSeeder::class);
    }

    public function test_contact_form_sends_smtp_mailable(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Ruwan Jayasuriya',
            'email' => 'ruwan@factory.lk',
            'company' => 'Lanka Precision Works',
            'team_size' => '11-50',
            'topic' => 'demo',
            'consent' => '1',
        ])->assertRedirect(route('contact').'#demo');

        Mail::assertSent(ContactInquiryReceived::class, function (ContactInquiryReceived $mail) {
            return $mail->inquiry->email === 'ruwan@factory.lk';
        });
    }

    public function test_turnstile_blocks_missing_or_failed_token_and_allows_valid_token(): void
    {
        config([
            'services.turnstile.enabled' => true,
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);

        // Missing token fails validation
        $this->from('/login')->post('/login', [
            'email' => 'admin@tervanos.net',
            'password' => 'password',
        ])->assertSessionHasErrors('cf-turnstile-response');

        Http::fake(function ($request) {
            $token = $request->data()['response'] ?? '';

            return Http::response(['success' => $token === 'good-token'], 200);
        });

        // Failed Cloudflare verification rejected
        $this->from('/login')->post('/login', [
            'email' => 'admin@tervanos.net',
            'password' => 'password',
            'cf-turnstile-response' => 'bad-token',
        ])->assertSessionHasErrors('cf-turnstile-response');

        // Successful Cloudflare verification allows login
        $this->post('/login', [
            'email' => 'admin@tervanos.net',
            'password' => 'password',
            'cf-turnstile-response' => 'good-token',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_stripe_checkout_redirects_and_contains_no_sandbox_label(): void
    {
        config(['services.stripe.secret' => 'sk_test_fake_key']);

        Http::fake([
            'api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_123456',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_123456',
            ], 200),
            'api.stripe.com/v1/checkout/sessions/cs_test_123456' => Http::response([
                'id' => 'cs_test_123456',
                'status' => 'complete',
                'payment_status' => 'paid',
                'customer_details' => ['email' => 'buyer@plant.com'],
            ], 200),
        ]);

        $this->get('/')->assertOk()->assertDontSee('sandbox', false)->assertDontSee('Sandbox', false);
        $this->get('/pricing')->assertOk()->assertDontSee('sandbox', false)->assertDontSee('Sandbox', false);

        $response = $this->post('/checkout/stripe', ['plan' => 'professional']);
        $response->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_123456');

        $this->assertDatabaseHas('billing_checkouts', [
            'stripe_session_id' => 'cs_test_123456',
            'plan_slug' => 'professional',
            'status' => 'pending',
        ]);

        $this->get('/checkout/success?session_id=cs_test_123456')
            ->assertOk()
            ->assertSee('Professional')
            ->assertDontSee('sandbox', false);

        $this->assertDatabaseHas('billing_checkouts', [
            'stripe_session_id' => 'cs_test_123456',
            'status' => 'paid',
            'customer_email' => 'buyer@plant.com',
        ]);

        $checkout2 = BillingCheckout::create([
            'stripe_session_id' => 'cs_test_cancel_1',
            'plan_slug' => 'starter',
            'plan_name' => 'Starter',
            'amount_cents' => 14900,
            'currency' => 'usd',
            'status' => 'pending',
        ]);

        $this->get('/checkout/cancel?session_id='.$checkout2->stripe_session_id)
            ->assertOk()
            ->assertDontSee('sandbox', false);

        $this->assertDatabaseHas('billing_checkouts', [
            'id' => $checkout2->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_firebase_google_login_verifies_token_and_provisions_user(): void
    {
        config(['services.firebase.api_key' => 'fake-firebase-key']);

        Http::fake([
            'identitytoolkit.googleapis.com/v1/accounts:lookup*' => Http::response([
                'users' => [[
                    'localId' => 'firebase-uid-789',
                    'email' => 'new.google@tervanos.net',
                    'displayName' => 'Google Inspector',
                    'photoUrl' => 'https://example.com/avatar.png',
                ]],
            ], 200),
        ]);

        $this->postJson('/auth/firebase/google', [
            'id_token' => 'valid-firebase-id-token',
        ])->assertOk()->assertJson([
            'redirect' => route('dashboard'),
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'new.google@tervanos.net',
            'firebase_uid' => 'firebase-uid-789',
        ]);
    }

    public function test_tawk_script_present_on_landing_and_dashboard(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('https://embed.tawk.to/6b34d0b65c87bf431867eeb5/1kb34uis8', false);

        $admin = User::where('email', 'admin@tervanos.net')->firstOrFail();
        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('https://embed.tawk.to/6b34d0b65c87bf431867eeb5/1kb34uis8', false);
    }

    public function test_deploy_webhook_enforces_token_security(): void
    {
        config(['services.deploy.token' => 'secret-deploy-token-123']);

        $unauthorized = $this->postJson('/_deploy/run');
        $unauthorized->assertForbidden();
        // Stateless route outside web middleware: no session cookie should be set
        $this->assertEmpty($unauthorized->headers->getCookies());

        $this->postJson('/_deploy/run', [], ['X-Deploy-Token' => 'wrong'])->assertForbidden();

        // Confirm route has no 'web' middleware attached
        $route = app('router')->getRoutes()->getByName('deploy.run');
        $this->assertNotNull($route);
        $this->assertNotContains('web', $route->gatherMiddleware());
    }
}
