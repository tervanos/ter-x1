<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_get_routes_return_ok_without_template_leftovers(): void
    {
        $routes = [
            '/',
            '/platform',
            '/technology',
            '/ter-x1',
            '/pricing',
            '/about',
            '/faq',
            '/contact',
            '/privacy',
            '/terms',
            '/login',
        ];

        $forbidden = [
            'Vocalis',
            'Halcyon',
            'Northwind',
            'wprealizer',
            'Berlin',
            'San Francisco',
            'support@example.com',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertOk();

            foreach ($forbidden as $term) {
                $response->assertDontSee($term, false);
            }
        }
    }

    public function test_mandatory_business_analytics_details_are_present(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Tervanos (PVT) LTD')
            ->assertSee('Tervanos LLC')
            ->assertSee('NVIDIA Metropolis')
            ->assertSee('NVIDIA DeepStream')
            ->assertSee('NVIDIA TAO Toolkit')
            ->assertSee('TensorRT')
            ->assertSee('NVIDIA Triton')
            ->assertSee('NVIDIA Jetson');

        $this->get('/about')
            ->assertOk()
            ->assertSee('Vithurshan Elankovan')
            ->assertSee('11 December 2023')
            ->assertSee('Tervanos (PVT) LTD')
            ->assertSee('Tervanos LLC')
            ->assertSee('Peradeniya Road')
            ->assertSee('150 East 42nd Street')
            ->assertSee('+94 81 223 5916')
            ->assertSee('+1 212-555-0183');

        $this->get('/technology')
            ->assertOk()
            ->assertSee('NVIDIA Metropolis')
            ->assertSee('NVIDIA DeepStream')
            ->assertSee('NVIDIA TAO Toolkit')
            ->assertSee('TensorRT')
            ->assertSee('NVIDIA Triton')
            ->assertSee('NVIDIA Jetson');

        $this->get('/ter-x1')
            ->assertOk()
            ->assertSee('Ter X.1')
            ->assertSee('DeepStream')
            ->assertSee('CV-CUDA')
            ->assertSee('TAO Toolkit')
            ->assertSee('TensorRT')
            ->assertSee('Triton')
            ->assertSee('Metropolis')
            ->assertSee('JetPack')
            ->assertDontSee('sandbox', false)
            ->assertDontSee('Sandbox', false);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->from('/contact')->post('/contact', []);

        $response->assertRedirect('/contact');
        $response->assertSessionHasErrors(['name', 'email', 'company', 'team_size', 'topic', 'consent']);
        $this->assertDatabaseCount('contact_inquiries', 0);
    }

    public function test_contact_form_persists_inquiry_to_database(): void
    {
        $payload = [
            'name' => 'Amaya Fernando',
            'email' => 'amaya@precisionmfg.com',
            'company' => 'Precision Manufacturing Co',
            'phone' => '+94 81 200 1122',
            'team_size' => '51-200',
            'topic' => 'demo',
            'preferred_date' => '2027-01-12',
            'preferred_time' => '10:00',
            'message' => 'Looking to manage 12 inspection stations across 2 lines.',
            'consent' => '1',
        ];

        $response = $this->post('/contact', $payload);

        $response->assertRedirect(route('contact').'#demo');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'Amaya Fernando',
            'email' => 'amaya@precisionmfg.com',
            'company' => 'Precision Manufacturing Co',
            'team_size' => '51-200',
            'topic' => 'demo',
            'consent' => 1,
        ]);
    }
}
