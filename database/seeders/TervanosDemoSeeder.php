<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\CorrectiveAction;
use App\Models\DefectCategory;
use App\Models\DefectObservation;
use App\Models\Facility;
use App\Models\InspectionJob;
use App\Models\InspectionStation;
use App\Models\MediaAsset;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Models\ProductionLine;
use App\Models\QualityReview;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TervanosDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $adminRole = Role::updateOrCreate(['slug' => 'admin'], [
            'name' => 'Administrator',
            'description' => 'Full platform governance, RBAC, facility configuration, and audit oversight.',
            'permissions' => ['*'],
        ]);

        $qaLeadRole = Role::updateOrCreate(['slug' => 'qa_lead'], [
            'name' => 'QA Lead',
            'description' => 'Leads quality reviews, dispositions, defect taxonomy, CAPAs, and reporting.',
            'permissions' => [
                'facilities.view', 'stations.view', 'batches.view',
                'jobs.view', 'jobs.manage', 'evidence.view', 'evidence.manage',
                'defects.view', 'defects.manage', 'reviews.view', 'reviews.manage',
                'reports.view', 'reports.export', 'audit.view',
            ],
        ]);

        $supervisorRole = Role::updateOrCreate(['slug' => 'supervisor'], [
            'name' => 'Production Supervisor',
            'description' => 'Manages facilities, production lines, stations, batches, and inspection scheduling.',
            'permissions' => [
                'facilities.view', 'facilities.manage', 'stations.view', 'stations.manage',
                'batches.view', 'batches.manage', 'jobs.view', 'jobs.manage',
                'evidence.view', 'evidence.manage', 'defects.view', 'reviews.view', 'reports.view',
            ],
        ]);

        $inspectorRole = Role::updateOrCreate(['slug' => 'inspector'], [
            'name' => 'Visual QC Inspector',
            'description' => 'Executes assigned inspection jobs, uploads visual evidence, and logs defects.',
            'permissions' => [
                'stations.view', 'batches.view', 'jobs.view', 'jobs.stage',
                'evidence.view', 'evidence.manage', 'defects.view', 'defects.manage', 'reviews.view',
            ],
        ]);

        // Facilities
        $kandy = Facility::updateOrCreate(['code' => 'FAC-KDY-01'], [
            'name' => 'Kandy Optical Manufacturing Plant',
            'location' => 'No. 53, Peradeniya Road, Kandy',
            'country' => 'Sri Lanka',
            'manager_name' => 'Vithurshan Elankovan',
            'status' => 'active',
            'notes' => 'Primary optical inspection and PCB electronics QA facility.',
        ]);

        $nyc = Facility::updateOrCreate(['code' => 'FAC-NYC-01'], [
            'name' => 'New York Precision Assembly Lab',
            'location' => '150 East 42nd Street, Suite 1200, NY',
            'country' => 'United States',
            'manager_name' => 'Nadeesha Perera',
            'status' => 'active',
            'notes' => 'North American final assembly verification and customer audit lab.',
        ]);

        // Users
        $admin = User::updateOrCreate(['email' => 'admin@tervanos.net'], [
            'name' => 'Vithurshan Elankovan',
            'job_title' => 'Founder & Platform Admin',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'facility_id' => $kandy->id,
            'is_active' => true,
        ]);

        $qaLead = User::updateOrCreate(['email' => 'qa.lead@tervanos.net'], [
            'name' => 'Nadeesha Perera',
            'job_title' => 'Quality Assurance Lead',
            'password' => Hash::make('password'),
            'role_id' => $qaLeadRole->id,
            'facility_id' => $kandy->id,
            'is_active' => true,
        ]);

        $supervisor = User::updateOrCreate(['email' => 'supervisor@tervanos.net'], [
            'name' => 'Kasun Bandara',
            'job_title' => 'Production Supervisor',
            'password' => Hash::make('password'),
            'role_id' => $supervisorRole->id,
            'facility_id' => $kandy->id,
            'is_active' => true,
        ]);

        $inspector = User::updateOrCreate(['email' => 'inspector@tervanos.net'], [
            'name' => 'Dilshan Silva',
            'job_title' => 'Visual QC Inspector',
            'password' => Hash::make('password'),
            'role_id' => $inspectorRole->id,
            'facility_id' => $nyc->id,
            'is_active' => true,
        ]);

        // Production Lines
        $lineA = ProductionLine::updateOrCreate(['facility_id' => $kandy->id, 'code' => 'LINE-A'], [
            'name' => 'Anodized Enclosure Line A',
            'shift_pattern' => '2 Shifts (06:00 – 22:00)',
            'status' => 'active',
        ]);

        $lineB = ProductionLine::updateOrCreate(['facility_id' => $kandy->id, 'code' => 'LINE-B'], [
            'name' => 'PCB Surface-Mount Line B',
            'shift_pattern' => '3 Shifts (24/7)',
            'status' => 'active',
        ]);

        $lineC = ProductionLine::updateOrCreate(['facility_id' => $nyc->id, 'code' => 'LINE-C'], [
            'name' => 'Final Optical Module Line C',
            'shift_pattern' => '1 Shift (08:00 – 17:00)',
            'status' => 'active',
        ]);

        $lineD = ProductionLine::updateOrCreate(['facility_id' => $nyc->id, 'code' => 'LINE-D'], [
            'name' => 'Packaging & Verification Line D',
            'shift_pattern' => '2 Shifts (07:00 – 23:00)',
            'status' => 'active',
        ]);

        // Inspection Stations
        $st1 = InspectionStation::updateOrCreate(['code' => 'ST-01'], [
            'facility_id' => $kandy->id,
            'production_line_id' => $lineA->id,
            'name' => 'Optical Bench — Top Surface',
            'equipment_type' => 'Gantry Optical Rig',
            'camera_model' => 'Basler ace 2 · 12MP',
            'lighting_setup' => 'Diffused white dome light',
            'responsible_user_id' => $inspector->id,
            'status' => 'operational',
            'last_calibrated_at' => now()->subDays(9)->toDateString(),
            'notes' => 'Primary anodized casing surface inspection station.',
        ]);

        $st2 = InspectionStation::updateOrCreate(['code' => 'ST-02'], [
            'facility_id' => $kandy->id,
            'production_line_id' => $lineA->id,
            'name' => 'Machined Edge & Chamfer Fixture',
            'equipment_type' => 'Angled Macro Station',
            'camera_model' => 'FLIR Blackfly S · 8MP',
            'lighting_setup' => 'Dual low-angle bar LEDs',
            'responsible_user_id' => $supervisor->id,
            'status' => 'operational',
            'last_calibrated_at' => now()->subDays(14)->toDateString(),
        ]);

        $st3 = InspectionStation::updateOrCreate(['code' => 'ST-03'], [
            'facility_id' => $kandy->id,
            'production_line_id' => $lineB->id,
            'name' => 'PCB Solder Joint Inspection',
            'equipment_type' => 'Overhead Ring Rig',
            'camera_model' => 'Hikrobot MV-CU · 20MP',
            'lighting_setup' => 'Coaxial RGB ring illumination',
            'responsible_user_id' => $qaLead->id,
            'status' => 'operational',
            'last_calibrated_at' => now()->subDays(4)->toDateString(),
        ]);

        $st4 = InspectionStation::updateOrCreate(['code' => 'ST-04'], [
            'facility_id' => $kandy->id,
            'production_line_id' => $lineB->id,
            'name' => 'Connector Seating Verification',
            'equipment_type' => 'Dual-Axis Optical Arm',
            'camera_model' => 'Basler dart · 5MP',
            'lighting_setup' => 'Backlight + diffused ring',
            'responsible_user_id' => $inspector->id,
            'status' => 'calibration',
            'last_calibrated_at' => now()->subDays(45)->toDateString(),
            'notes' => 'Scheduled for weekly focus plane recalibration.',
        ]);

        $st5 = InspectionStation::updateOrCreate(['code' => 'ST-05'], [
            'facility_id' => $nyc->id,
            'production_line_id' => $lineC->id,
            'name' => 'Optical Housing Final QC',
            'equipment_type' => 'Cleanroom Inspection Booth',
            'camera_model' => 'Sony IMX547 Sensor Rig',
            'lighting_setup' => 'Color-balanced 5500K panel',
            'responsible_user_id' => $qaLead->id,
            'status' => 'operational',
            'last_calibrated_at' => now()->subDays(6)->toDateString(),
        ]);

        $st6 = InspectionStation::updateOrCreate(['code' => 'ST-06'], [
            'facility_id' => $nyc->id,
            'production_line_id' => $lineD->id,
            'name' => 'Label & Seal Packaging Station',
            'equipment_type' => 'Fixed Overhead Camera',
            'camera_model' => 'IDS uEye+ · 6MP',
            'lighting_setup' => 'Linear polarized LED bar',
            'responsible_user_id' => $supervisor->id,
            'status' => 'offline',
            'last_calibrated_at' => now()->subDays(62)->toDateString(),
            'notes' => 'Paused pending lens bracket replacement.',
        ]);

        // Products
        $p1 = Product::updateOrCreate(['sku' => 'TV-ENC-400'], [
            'name' => 'Anodized Sensor Enclosure v4',
            'category' => 'Metal Housing',
            'specification' => '6061-T6 aluminum, matte anodized finish, ±0.05mm tolerance.',
        ]);

        $p2 = Product::updateOrCreate(['sku' => 'TV-PCB-210'], [
            'name' => 'Optical Controller Mainboard Rev C',
            'category' => 'PCB Assembly',
            'specification' => '4-layer lead-free ENIG PCB, IPC-A-610 Class 2 visual standard.',
        ]);

        $p3 = Product::updateOrCreate(['sku' => 'TV-LNS-090'], [
            'name' => 'C-Mount Lens Barrel Assembly',
            'category' => 'Precision Optics',
            'specification' => 'Black hard-coat interior baffle, zero cosmetic scuffing.',
        ]);

        $p4 = Product::updateOrCreate(['sku' => 'TV-PKG-500'], [
            'name' => 'Calibration Kit Protective Case',
            'category' => 'Packaging',
            'specification' => 'Tamper-evident seal, laser-etched serial label alignment.',
        ]);

        // Production Batches
        $b1 = ProductionBatch::updateOrCreate(['batch_number' => 'B-4105'], [
            'product_id' => $p1->id, 'facility_id' => $kandy->id, 'quantity' => 450,
            'manufactured_at' => now()->subDays(12)->toDateString(), 'status' => 'released',
        ]);
        $b2 = ProductionBatch::updateOrCreate(['batch_number' => 'B-4106'], [
            'product_id' => $p2->id, 'facility_id' => $kandy->id, 'quantity' => 300,
            'manufactured_at' => now()->subDays(9)->toDateString(), 'status' => 'released',
        ]);
        $b3 = ProductionBatch::updateOrCreate(['batch_number' => 'B-4107'], [
            'product_id' => $p3->id, 'facility_id' => $nyc->id, 'quantity' => 180,
            'manufactured_at' => now()->subDays(6)->toDateString(), 'status' => 'released',
        ]);
        $b4 = ProductionBatch::updateOrCreate(['batch_number' => 'B-4108'], [
            'product_id' => $p1->id, 'facility_id' => $kandy->id, 'quantity' => 520,
            'manufactured_at' => now()->subDays(3)->toDateString(), 'status' => 'quarantined',
        ]);
        $b5 = ProductionBatch::updateOrCreate(['batch_number' => 'B-4109'], [
            'product_id' => $p2->id, 'facility_id' => $kandy->id, 'quantity' => 400,
            'manufactured_at' => now()->subDays(1)->toDateString(), 'status' => 'in_inspection',
        ]);
        $b6 = ProductionBatch::updateOrCreate(['batch_number' => 'B-4110'], [
            'product_id' => $p4->id, 'facility_id' => $nyc->id, 'quantity' => 600,
            'manufactured_at' => now()->toDateString(), 'status' => 'in_production',
        ]);

        // Defect Categories
        $dScratch = DefectCategory::updateOrCreate(['code' => 'DEF-SCR'], [
            'name' => 'Surface Scratch', 'default_severity' => 'major',
            'description' => 'Visible linear abrasion or handling scuff exceeding cosmetic limit.',
        ]);
        $dAlign = DefectCategory::updateOrCreate(['code' => 'DEF-ALN'], [
            'name' => 'Alignment Offset', 'default_severity' => 'major',
            'description' => 'Component, connector, or label displaced beyond positional tolerance.',
        ]);
        $dFastener = DefectCategory::updateOrCreate(['code' => 'DEF-FST'], [
            'name' => 'Missing Fastener', 'default_severity' => 'critical',
            'description' => 'Absent screw, clip, or retaining washer in structural assembly.',
        ]);
        $dCoating = DefectCategory::updateOrCreate(['code' => 'DEF-CTG'], [
            'name' => 'Coating Variation', 'default_severity' => 'minor',
            'description' => 'Non-uniform anodizing shade or minor matte finish blemish.',
        ]);
        $dSolder = DefectCategory::updateOrCreate(['code' => 'DEF-SLD'], [
            'name' => 'Solder Bridge', 'default_severity' => 'critical',
            'description' => 'Unintended solder connection bridging adjacent PCB pads.',
        ]);
        $dDim = DefectCategory::updateOrCreate(['code' => 'DEF-DIM'], [
            'name' => 'Dimensional Burr', 'default_severity' => 'minor',
            'description' => 'Residual machining edge burr requiring light deburring.',
        ]);

        // Copy sample evidence images to public storage disk
        $sampleSources = [
            'hero-inspection-floor.jpg' => 'evidence/samples/inspection-lab-overview.jpg',
            'architecture-station.jpg' => 'evidence/samples/optical-station-conveyor.jpg',
            'team-qa.jpg' => 'evidence/samples/pcb-visual-check.jpg',
        ];
        foreach ($sampleSources as $srcName => $destRel) {
            $srcPath = public_path('assets/images/tervanos/'.$srcName);
            if (File::exists($srcPath) && ! Storage::disk('public')->exists($destRel)) {
                Storage::disk('public')->put($destRel, File::get($srcPath));
            }
        }

        // Inspection Jobs
        $j1 = InspectionJob::updateOrCreate(['job_code' => 'INS-2026-001'], [
            'facility_id' => $kandy->id, 'station_id' => $st1->id, 'product_id' => $p1->id, 'batch_id' => $b1->id,
            'assigned_inspector_id' => $inspector->id, 'created_by' => $supervisor->id,
            'scheduled_at' => now()->subDays(11), 'started_at' => now()->subDays(11)->addHour(), 'completed_at' => now()->subDays(11)->addHours(3),
            'stage' => 'completed', 'disposition' => 'pass', 'sample_size' => 45,
            'notes' => 'Routine lot release check — zero critical defects.',
        ]);

        $j2 = InspectionJob::updateOrCreate(['job_code' => 'INS-2026-002'], [
            'facility_id' => $kandy->id, 'station_id' => $st3->id, 'product_id' => $p2->id, 'batch_id' => $b2->id,
            'assigned_inspector_id' => $inspector->id, 'created_by' => $qaLead->id,
            'scheduled_at' => now()->subDays(8), 'started_at' => now()->subDays(8)->addMinutes(30), 'completed_at' => now()->subDays(8)->addHours(2),
            'stage' => 'completed', 'disposition' => 'pass', 'sample_size' => 30,
            'notes' => 'IPC-A-610 Class 2 visual check completed cleanly.',
        ]);

        $j3 = InspectionJob::updateOrCreate(['job_code' => 'INS-2026-003'], [
            'facility_id' => $nyc->id, 'station_id' => $st5->id, 'product_id' => $p3->id, 'batch_id' => $b3->id,
            'assigned_inspector_id' => $inspector->id, 'created_by' => $qaLead->id,
            'scheduled_at' => now()->subDays(5), 'started_at' => now()->subDays(5)->addHour(), 'completed_at' => now()->subDays(5)->addHours(4),
            'stage' => 'completed', 'disposition' => 'rework', 'sample_size' => 20,
            'notes' => 'Minor edge burrs noted on 3 units; routed to rework bench.',
        ]);

        $j4 = InspectionJob::updateOrCreate(['job_code' => 'INS-2026-004'], [
            'facility_id' => $kandy->id, 'station_id' => $st1->id, 'product_id' => $p1->id, 'batch_id' => $b4->id,
            'assigned_inspector_id' => $inspector->id, 'created_by' => $supervisor->id,
            'scheduled_at' => now()->subDays(2), 'started_at' => now()->subDays(2)->addHour(), 'completed_at' => now()->subDays(2)->addHours(3),
            'stage' => 'completed', 'disposition' => 'fail', 'sample_size' => 52,
            'notes' => 'Elevated surface scratch count detected on top anodized face.',
        ]);

        $j5 = InspectionJob::updateOrCreate(['job_code' => 'INS-2026-005'], [
            'facility_id' => $kandy->id, 'station_id' => $st3->id, 'product_id' => $p2->id, 'batch_id' => $b5->id,
            'assigned_inspector_id' => $inspector->id, 'created_by' => $supervisor->id,
            'scheduled_at' => now()->subDay(), 'started_at' => now()->subHours(20),
            'stage' => 'under_review', 'disposition' => 'review', 'sample_size' => 40,
            'notes' => 'Escalated to QA Lead for secondary solder bridge verification.',
        ]);

        $j6 = InspectionJob::updateOrCreate(['job_code' => 'INS-2026-006'], [
            'facility_id' => $kandy->id, 'station_id' => $st2->id, 'product_id' => $p1->id, 'batch_id' => $b4->id,
            'assigned_inspector_id' => $inspector->id, 'created_by' => $qaLead->id,
            'scheduled_at' => now()->subHours(10), 'started_at' => now()->subHours(8),
            'stage' => 'evidence_uploaded', 'disposition' => 'pending', 'sample_size' => 25,
            'notes' => 'Follow-up edge inspection on quarantined Batch B-4108.',
        ]);

        $j7 = InspectionJob::updateOrCreate(['job_code' => 'INS-2026-007'], [
            'facility_id' => $nyc->id, 'station_id' => $st5->id, 'product_id' => $p3->id, 'batch_id' => $b3->id,
            'assigned_inspector_id' => $inspector->id, 'created_by' => $supervisor->id,
            'scheduled_at' => now()->subHours(5), 'started_at' => now()->subHours(4),
            'stage' => 'in_progress', 'disposition' => 'pending', 'sample_size' => 15,
            'notes' => 'Re-inspection sample after rework clearance.',
        ]);

        $j8 = InspectionJob::updateOrCreate(['job_code' => 'INS-2026-008'], [
            'facility_id' => $nyc->id, 'station_id' => $st6->id, 'product_id' => $p4->id, 'batch_id' => $b6->id,
            'assigned_inspector_id' => $inspector->id, 'created_by' => $supervisor->id,
            'scheduled_at' => now()->addHours(4),
            'stage' => 'scheduled', 'disposition' => 'pending', 'sample_size' => 60,
            'notes' => 'Scheduled pending ST-06 bracket return to service.',
        ]);

        // Media Assets (using real copied image files)
        $m1 = MediaAsset::updateOrCreate(['inspection_job_id' => $j4->id, 'title' => 'Top Anodized Face — Frame 019'], [
            'station_id' => $st1->id, 'uploaded_by' => $inspector->id, 'media_type' => 'image',
            'file_path' => 'evidence/samples/optical-station-conveyor.jpg',
            'original_filename' => 'frame_b4108_019.jpg', 'mime_type' => 'image/jpeg',
            'file_size' => Storage::disk('public')->exists('evidence/samples/optical-station-conveyor.jpg') ? Storage::disk('public')->size('evidence/samples/optical-station-conveyor.jpg') : 544343,
            'captured_at' => now()->subDays(2)->addMinutes(75),
            'notes' => 'Shows longitudinal scratch near fixture clamp edge.',
        ]);

        $m2 = MediaAsset::updateOrCreate(['inspection_job_id' => $j5->id, 'title' => 'PCB Solder Area — Close Inspection'], [
            'station_id' => $st3->id, 'uploaded_by' => $inspector->id, 'media_type' => 'image',
            'file_path' => 'evidence/samples/pcb-visual-check.jpg',
            'original_filename' => 'pcb_b4109_u14.jpg', 'mime_type' => 'image/jpeg',
            'file_size' => Storage::disk('public')->exists('evidence/samples/pcb-visual-check.jpg') ? Storage::disk('public')->size('evidence/samples/pcb-visual-check.jpg') : 609768,
            'captured_at' => now()->subHours(18),
            'notes' => 'Suspected solder bridge on pins 3–4 of connector J2.',
        ]);

        $m3 = MediaAsset::updateOrCreate(['inspection_job_id' => $j1->id, 'title' => 'Gantry Line Baseline Capture'], [
            'station_id' => $st1->id, 'uploaded_by' => $supervisor->id, 'media_type' => 'image',
            'file_path' => 'evidence/samples/inspection-lab-overview.jpg',
            'original_filename' => 'st01_baseline_b4105.jpg', 'mime_type' => 'image/jpeg',
            'file_size' => Storage::disk('public')->exists('evidence/samples/inspection-lab-overview.jpg') ? Storage::disk('public')->size('evidence/samples/inspection-lab-overview.jpg') : 596027,
            'captured_at' => now()->subDays(11)->addMinutes(90),
            'notes' => 'Reference illumination and setup verification shot.',
        ]);

        $m4 = MediaAsset::updateOrCreate(['inspection_job_id' => $j6->id, 'title' => 'Chamfer Edge Verification Batch B-4108'], [
            'station_id' => $st2->id, 'uploaded_by' => $inspector->id, 'media_type' => 'image',
            'file_path' => 'evidence/samples/optical-station-conveyor.jpg',
            'original_filename' => 'edge_b4108_004.jpg', 'mime_type' => 'image/jpeg',
            'file_size' => Storage::disk('public')->exists('evidence/samples/optical-station-conveyor.jpg') ? Storage::disk('public')->size('evidence/samples/optical-station-conveyor.jpg') : 544343,
            'captured_at' => now()->subHours(7),
            'notes' => 'Side-angle capture verifying chamfer uniformity.',
        ]);

        // Defect Observations
        DefectObservation::firstOrCreate(
            ['inspection_job_id' => $j4->id, 'defect_category_id' => $dScratch->id, 'location_note' => 'Top left quadrant near clamp'],
            ['media_asset_id' => $m1->id, 'reported_by' => $inspector->id, 'severity' => 'major', 'quantity' => 7, 'observation_notes' => 'Repeated 12mm scratch pattern matching conveyor guide contact.', 'status' => 'verified']
        );
        DefectObservation::firstOrCreate(
            ['inspection_job_id' => $j4->id, 'defect_category_id' => $dFastener->id, 'location_note' => 'Lower mounting flange'],
            ['media_asset_id' => $m1->id, 'reported_by' => $inspector->id, 'severity' => 'critical', 'quantity' => 2, 'observation_notes' => 'Retaining screw missing on 2 sampled enclosures.', 'status' => 'open']
        );
        DefectObservation::firstOrCreate(
            ['inspection_job_id' => $j4->id, 'defect_category_id' => $dCoating->id, 'location_note' => 'Inner recess edge'],
            ['reported_by' => $inspector->id, 'severity' => 'minor', 'quantity' => 3, 'observation_notes' => 'Slight matte shade variance under 5500K lighting.', 'status' => 'open']
        );
        DefectObservation::firstOrCreate(
            ['inspection_job_id' => $j5->id, 'defect_category_id' => $dSolder->id, 'location_note' => 'Connector J2 pins 3–4'],
            ['media_asset_id' => $m2->id, 'reported_by' => $inspector->id, 'severity' => 'critical', 'quantity' => 1, 'observation_notes' => 'Possible excess solder bridging adjacent pads; requires QA Lead review.', 'status' => 'open']
        );
        DefectObservation::firstOrCreate(
            ['inspection_job_id' => $j5->id, 'defect_category_id' => $dAlign->id, 'location_note' => 'U14 QFN footprint'],
            ['media_asset_id' => $m2->id, 'reported_by' => $inspector->id, 'severity' => 'major', 'quantity' => 2, 'observation_notes' => '0.35mm rotational offset observed during macro check.', 'status' => 'open']
        );
        DefectObservation::firstOrCreate(
            ['inspection_job_id' => $j3->id, 'defect_category_id' => $dDim->id, 'location_note' => 'Outer lens thread'],
            ['reported_by' => $inspector->id, 'severity' => 'minor', 'quantity' => 3, 'observation_notes' => 'Light machining burr flagged for bench deburring.', 'status' => 'resolved']
        );
        DefectObservation::firstOrCreate(
            ['inspection_job_id' => $j6->id, 'defect_category_id' => $dScratch->id, 'location_note' => 'Side chamfer'],
            ['media_asset_id' => $m4->id, 'reported_by' => $inspector->id, 'severity' => 'major', 'quantity' => 4, 'observation_notes' => 'Confirmed scuffing present along secondary fixture contact line.', 'status' => 'open']
        );

        // Quality Reviews
        $r1 = QualityReview::firstOrCreate(
            ['inspection_job_id' => $j1->id, 'decision' => 'pass'],
            ['reviewer_id' => $qaLead->id, 'comments' => 'Batch B-4105 meets all visual tolerances. Approved for release.', 'reviewed_at' => now()->subDays(11)->addHours(4)]
        );
        QualityReview::firstOrCreate(
            ['inspection_job_id' => $j2->id, 'decision' => 'pass'],
            ['reviewer_id' => $qaLead->id, 'comments' => 'Solder joints and orientation verified against Class 2 standard.', 'reviewed_at' => now()->subDays(8)->addHours(3)]
        );
        $r3 = QualityReview::firstOrCreate(
            ['inspection_job_id' => $j3->id, 'decision' => 'rework'],
            ['reviewer_id' => $qaLead->id, 'comments' => 'Return 3 units to deburring station and schedule re-inspection.', 'reviewed_at' => now()->subDays(5)->addHours(5)]
        );
        $r4 = QualityReview::firstOrCreate(
            ['inspection_job_id' => $j4->id, 'decision' => 'fail'],
            ['reviewer_id' => $qaLead->id, 'comments' => 'Batch B-4108 quarantined due to repeated surface scratches and missing fasteners.', 'reviewed_at' => now()->subDays(2)->addHours(4)]
        );
        QualityReview::firstOrCreate(
            ['inspection_job_id' => $j5->id, 'decision' => 'review'],
            ['reviewer_id' => $admin->id, 'comments' => 'Holding release until microscopy confirmation of J2 solder area.', 'reviewed_at' => now()->subHours(14)]
        );

        // Corrective Actions (CAPA)
        CorrectiveAction::updateOrCreate(['capa_code' => 'CAPA-2026-001'], [
            'inspection_job_id' => $j4->id, 'quality_review_id' => $r4->id, 'assigned_to' => $supervisor->id,
            'title' => 'Replace worn PTFE guide rails on Line A clamp fixture',
            'action_plan' => 'Inspect conveyor rail wear surfaces on ST-01, replace scored PTFE pads, and validate 10 clean pass samples.',
            'priority' => 'high', 'status' => 'in_progress', 'due_date' => now()->addDays(4)->toDateString(),
        ]);

        CorrectiveAction::updateOrCreate(['capa_code' => 'CAPA-2026-002'], [
            'inspection_job_id' => $j4->id, 'quality_review_id' => $r4->id, 'assigned_to' => $qaLead->id,
            'title' => 'Add fastener torque verification checklist before Line A sign-off',
            'action_plan' => 'Update operator SOP to verify retaining screw presence before transferring enclosures to visual inspection.',
            'priority' => 'high', 'status' => 'open', 'due_date' => now()->addDays(7)->toDateString(),
        ]);

        CorrectiveAction::updateOrCreate(['capa_code' => 'CAPA-2026-003'], [
            'inspection_job_id' => $j3->id, 'quality_review_id' => $r3->id, 'assigned_to' => $supervisor->id,
            'title' => 'Deburr lens thread tool bit inspection',
            'action_plan' => 'Inspect CNC threading insert wear interval and log re-verification sample.',
            'priority' => 'medium', 'status' => 'verified', 'due_date' => now()->subDay()->toDateString(),
            'completed_at' => now()->subHours(12),
        ]);

        // Initial Audit Logs
        if (AuditLog::count() === 0) {
            $seedLogs = [
                [$admin->id, 'system.seeded', 'System', null, 'Initialized Tervanos inspection database with demo facilities and stations.', 12],
                [$supervisor->id, 'job.created', 'InspectionJob', $j1->id, 'Scheduled inspection job INS-2026-001 for Batch B-4105.', 11],
                [$qaLead->id, 'review.recorded', 'QualityReview', $r1->id, 'Recorded PASS disposition for INS-2026-001 (Batch B-4105).', 11],
                [$qaLead->id, 'review.recorded', 'QualityReview', $r3->id, 'Recorded REWORK disposition for INS-2026-003 (Batch B-4107).', 5],
                [$inspector->id, 'evidence.uploaded', 'MediaAsset', $m1->id, 'Uploaded frame_b4108_019.jpg to INS-2026-004.', 2],
                [$qaLead->id, 'review.recorded', 'QualityReview', $r4->id, 'Quarantined Batch B-4108 with FAIL disposition on INS-2026-004.', 2],
                [$qaLead->id, 'capa.created', 'CorrectiveAction', null, 'Opened CAPA-2026-001 for Line A guide rail replacement.', 2],
                [$inspector->id, 'evidence.uploaded', 'MediaAsset', $m2->id, 'Uploaded pcb_b4109_u14.jpg to INS-2026-005.', 1],
            ];
            foreach ($seedLogs as [$uid, $action, $type, $eid, $summary, $daysAgo]) {
                AuditLog::create([
                    'user_id' => $uid,
                    'action' => $action,
                    'entity_type' => $type,
                    'entity_id' => $eid,
                    'summary' => $summary,
                    'ip_address' => '127.0.0.1',
                    'created_at' => now()->subDays($daysAgo),
                ]);
            }
        }
    }
}
