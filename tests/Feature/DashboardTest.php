<?php

namespace Tests\Feature;

use App\Models\DefectCategory;
use App\Models\Facility;
use App\Models\InspectionJob;
use App\Models\InspectionStation;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Models\User;
use Database\Seeders\TervanosDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TervanosDemoSeeder::class);
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/dashboard/jobs')->assertRedirect('/login');
    }

    public function test_login_and_logout_flow(): void
    {
        $this->post('/login', [
            'email' => 'admin@tervanos.net',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin@tervanos.net',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_access_all_dashboard_pages(): void
    {
        $admin = User::where('email', 'admin@tervanos.net')->firstOrFail();
        $job = InspectionJob::firstOrFail();

        $uris = [
            '/dashboard',
            '/dashboard/facilities',
            '/dashboard/stations',
            '/dashboard/batches',
            '/dashboard/jobs',
            '/dashboard/jobs/'.$job->id,
            '/dashboard/evidence',
            '/dashboard/defects',
            '/dashboard/reviews',
            '/dashboard/reports',
            '/dashboard/inquiries',
            '/dashboard/users',
            '/dashboard/audit-logs',
        ];

        foreach ($uris as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
    }

    public function test_rbac_blocks_inspector_from_admin_and_facility_management(): void
    {
        $inspector = User::where('email', 'inspector@tervanos.net')->firstOrFail();

        $this->actingAs($inspector)->get('/dashboard/users')->assertForbidden();
        $this->actingAs($inspector)->post('/dashboard/facilities', [
            'code' => 'FAC-UNAUTH',
            'name' => 'Unauthorized Plant',
            'location' => 'Nowhere',
            'country' => 'N/A',
            'status' => 'active',
        ])->assertForbidden();

        // Inspector can still view jobs & upload evidence
        $this->actingAs($inspector)->get('/dashboard/jobs')->assertOk();
    }

    public function test_end_to_end_inspection_evidence_defect_review_and_csv_export(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@tervanos.net')->firstOrFail();
        $this->actingAs($admin);

        // Create facility & line
        $this->post('/dashboard/facilities', [
            'code' => 'FAC-TST-01',
            'name' => 'Test Vision Facility',
            'location' => 'Kandy Tech Zone',
            'country' => 'Sri Lanka',
            'status' => 'active',
        ])->assertRedirect();

        $facility = Facility::where('code', 'FAC-TST-01')->firstOrFail();

        $this->post("/dashboard/facilities/{$facility->id}/lines", [
            'code' => 'LINE-T1',
            'name' => 'Test Optical Line',
            'status' => 'active',
        ])->assertRedirect();

        // Create station
        $this->post('/dashboard/stations', [
            'code' => 'ST-TST',
            'facility_id' => $facility->id,
            'name' => 'Test Gantry Station',
            'equipment_type' => 'Optical Rig',
            'status' => 'operational',
        ])->assertRedirect();

        $station = InspectionStation::where('code', 'ST-TST')->firstOrFail();

        // Create product & batch
        $this->post('/dashboard/products', [
            'sku' => 'TV-TST-999',
            'name' => 'Test Optical Housing',
        ])->assertRedirect();

        $product = Product::where('sku', 'TV-TST-999')->firstOrFail();

        $this->post('/dashboard/batches', [
            'product_id' => $product->id,
            'facility_id' => $facility->id,
            'batch_number' => 'B-TEST-01',
            'quantity' => 50,
            'status' => 'in_inspection',
        ])->assertRedirect();

        $batch = ProductionBatch::where('batch_number', 'B-TEST-01')->firstOrFail();

        // Create inspection job
        $this->post('/dashboard/jobs', [
            'facility_id' => $facility->id,
            'station_id' => $station->id,
            'product_id' => $product->id,
            'batch_id' => $batch->id,
            'sample_size' => 10,
        ])->assertRedirect();

        $job = InspectionJob::where('batch_id', $batch->id)->firstOrFail();

        // Upload real fake image evidence
        $file = UploadedFile::fake()->image('evidence_test.jpg', 800, 600);
        $this->post('/dashboard/evidence', [
            'inspection_job_id' => $job->id,
            'title' => 'Test Capture Frame',
            'media_file' => $file,
        ])->assertRedirect();

        $this->assertDatabaseHas('media_assets', [
            'inspection_job_id' => $job->id,
            'title' => 'Test Capture Frame',
            'media_type' => 'image',
        ]);

        // Log defect observation
        $cat = DefectCategory::firstOrFail();
        $this->post('/dashboard/defects', [
            'inspection_job_id' => $job->id,
            'defect_category_id' => $cat->id,
            'severity' => 'critical',
            'quantity' => 2,
            'observation_notes' => 'Unit test scratch found.',
        ])->assertRedirect();

        $this->assertDatabaseHas('defect_observations', [
            'inspection_job_id' => $job->id,
            'severity' => 'critical',
            'quantity' => 2,
        ]);

        // Record fail disposition -> updates job & batch
        $this->post("/dashboard/jobs/{$job->id}/reviews", [
            'decision' => 'fail',
            'comments' => 'Quarantined due to critical defects.',
        ])->assertRedirect();

        $this->assertDatabaseHas('inspection_jobs', [
            'id' => $job->id,
            'disposition' => 'fail',
            'stage' => 'completed',
        ]);

        $this->assertDatabaseHas('production_batches', [
            'id' => $batch->id,
            'status' => 'quarantined',
        ]);

        // Create CAPA
        $this->post('/dashboard/capas', [
            'inspection_job_id' => $job->id,
            'title' => 'Recalibrate test rig fixture',
            'action_plan' => 'Inspect and replace alignment pin.',
            'priority' => 'high',
        ])->assertRedirect();

        $this->assertDatabaseHas('corrective_actions', [
            'inspection_job_id' => $job->id,
            'priority' => 'high',
        ]);

        // Export CSV report
        $csv = $this->get('/dashboard/reports/export');
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));
        $this->assertStringContainsString($job->job_code, $csv->streamedContent());

        // Audit logs recorded key actions
        $this->assertDatabaseHas('audit_logs', ['action' => 'facility.created']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'evidence.uploaded']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'review.recorded']);
    }
}
