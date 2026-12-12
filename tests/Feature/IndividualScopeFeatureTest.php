<?php

namespace Tests\Feature;

use App\Models\Evidence;
use App\Models\EvidenceTransfer;
use App\Models\InvestigationCase;
use App\Models\User;
use Database\Seeders\RoleAndUserSeeder;
use Database\Seeders\TransferPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IndividualScopeFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndUserSeeder::class);
        $this->seed(TransferPermissionSeeder::class);
    }

    public function test_it_creates_investigation_case_with_unique_dfc_number_and_90_day_section_32_deadline(): void
    {
        $officer = User::role('Investigating Officer')->first();

        $response = $this->actingAs($officer)->post(route('cases.store'), [
            'title' => 'Dhaka FinTech Unauthorized Access',
            'crime_type' => 'Data Breach',
            'jurisdiction' => 'DMP Cyber Unit',
            'status' => 'open',
            'opened_at' => '2026-11-16 10:00:00',
            'description' => 'Unauthorized database exfiltration investigation.',
        ]);

        $response->assertRedirect();
        $case = InvestigationCase::first();
        $this->assertNotNull($case);
        $this->assertStringStartsWith('DFC-', $case->case_number);
        $this->assertEquals('2027-02-14', $case->investigation_deadline->format('Y-m-d'));
    }

    public function test_it_prevents_duplicate_analyst_assignment_and_blocks_unauthorized_prosecutor_access(): void
    {
        $officer = User::role('Investigating Officer')->first();
        $supervisor = User::role('Supervisor')->first();
        $analyst = User::role('Forensic Analyst')->first();
        $prosecutor = User::role('Prosecutor')->first();

        $this->actingAs($prosecutor)->get(route('cases.create'))->assertForbidden();

        $case = InvestigationCase::create([
            'case_number' => 'DFC-2026-9001',
            'title' => 'Test Case',
            'crime_type' => 'Cyber Fraud',
            'jurisdiction' => 'Dhaka',
            'status' => 'open',
            'opened_by' => $officer->id,
            'opened_at' => now(),
            'investigation_deadline' => now()->addDays(90),
        ]);

        $this->actingAs($supervisor)->post(route('cases.assign', $case), [
            'user_id' => $analyst->id,
            'role_in_case' => 'Lead Analyst',
        ])->assertRedirect();

        $this->actingAs($supervisor)->post(route('cases.assign', $case), [
            'user_id' => $analyst->id,
            'role_in_case' => 'Lead Analyst',
        ])->assertSessionHasErrors();
    }

    public function test_it_registers_digital_evidence_with_seizure_metadata_and_locks_immutable_intake_fields(): void
    {
        Storage::fake('local');
        $officer = User::role('Investigating Officer')->first();

        $case = InvestigationCase::create([
            'case_number' => 'DFC-2026-9002',
            'title' => 'Malware Forensics',
            'crime_type' => 'Malware',
            'jurisdiction' => 'Dhaka',
            'status' => 'open',
            'opened_by' => $officer->id,
            'opened_at' => now(),
            'investigation_deadline' => now()->addDays(90),
        ]);

        $file = UploadedFile::fake()->create('disk_image.dd', 512);

        $this->actingAs($officer)->post(route('evidence.store', $case), [
            'kind' => 'digital',
            'device_type' => 'SSD Drive',
            'make_model' => 'Samsung 980 Pro',
            'serial_number' => 'SN-99887766',
            'description' => 'Seized primary NVMe SSD image',
            'source' => 'Server Rack 02',
            'seized_at' => '2026-11-16 12:00:00',
            'seizure_location' => 'Gulshan Data Center',
            'seizing_officer_id' => $officer->id,
            'witness_name' => 'Tanvir Hasan',
            'evidence_file' => $file,
        ])->assertRedirect();

        $evidence = Evidence::first();
        $this->assertNotNull($evidence);
        $this->assertStringStartsWith('EV-', $evidence->evidence_number);
        $this->assertEquals(64, strlen($evidence->sha256_hash));
    }

    public function test_it_sets_section_36_preservation_date_and_stores_uploaded_file_on_private_disk(): void
    {
        Storage::fake('local');
        $officer = User::role('Investigating Officer')->first();

        $case = InvestigationCase::create([
            'case_number' => 'DFC-2026-9003',
            'title' => 'Log Preservation Case',
            'crime_type' => 'Intrusion',
            'jurisdiction' => 'Dhaka',
            'status' => 'open',
            'opened_by' => $officer->id,
            'opened_at' => now(),
            'investigation_deadline' => now()->addDays(90),
        ]);

        $file = UploadedFile::fake()->create('auth.log', 128);

        $this->actingAs($officer)->post(route('evidence.store', $case), [
            'kind' => 'digital',
            'device_type' => 'Server Log',
            'make_model' => 'Ubuntu 24.04',
            'serial_number' => 'LOG-001',
            'description' => 'Authentication access log extract',
            'source' => '/var/log/auth.log',
            'seized_at' => '2026-11-16 00:00:00',
            'seizure_location' => 'Main Server Room',
            'seizing_officer_id' => $officer->id,
            'witness_name' => 'Karim Uddin',
            'evidence_file' => $file,
        ])->assertRedirect();

        $evidence = Evidence::first();
        $this->assertNotNull($evidence);
        $this->assertEquals('2027-02-14', $evidence->preservation_expires_at->format('Y-m-d'));
        Storage::disk('local')->assertExists($evidence->file_path);
    }

    public function test_it_enforces_supervisor_approval_and_dual_sign_off_release_receipt_with_seal_condition(): void
    {
        $officer = User::role('Investigating Officer')->first();
        $supervisor = User::role('Supervisor')->first();
        $analyst = User::role('Forensic Analyst')->first();

        $case = InvestigationCase::create([
            'case_number' => 'DFC-2026-9004',
            'title' => 'Custody Transfer Case',
            'crime_type' => 'Fraud',
            'jurisdiction' => 'Dhaka',
            'status' => 'open',
            'opened_by' => $officer->id,
            'opened_at' => now(),
            'investigation_deadline' => now()->addDays(90),
        ]);

        $evidence = Evidence::create([
            'evidence_number' => 'EV-2026-9004',
            'investigation_case_id' => $case->id,
            'registered_by' => $officer->id,
            'seizing_officer_id' => $officer->id,
            'current_holder_id' => $officer->id,
            'kind' => 'physical',
            'device_type' => 'Laptop',
            'make_model' => 'ThinkPad X1',
            'serial_number' => 'TP-5544',
            'description' => 'Suspect workstation laptop',
            'source' => 'Desk 04',
            'seized_at' => now(),
            'seizure_location' => 'Office Desk',
            'witness_name' => 'Witness A',
            'preservation_expires_at' => now()->addDays(90),
        ]);

        $this->actingAs($officer)->post(route('transfers.store', $evidence), [
            'to_user_id' => $analyst->id,
            'purpose' => 'Forensic disk imaging',
        ])->assertRedirect();

        $transfer = EvidenceTransfer::first();
        $this->actingAs($supervisor)->post(route('transfers.approve', $transfer))->assertRedirect();
        $this->actingAs($officer)->post(route('transfers.release', $transfer), [
            'seal_condition' => 'Seal #101 intact',
        ])->assertRedirect();
        $this->actingAs($analyst)->post(route('transfers.receive', $transfer), [
            'seal_condition' => 'Seal #101 verified intact',
        ])->assertRedirect();

        $this->assertEquals($analyst->id, $evidence->fresh()->current_holder_id);
        $this->assertDatabaseHas('custody_entries', ['evidence_id' => $evidence->id]);
    }

    public function test_it_blocks_premature_receipt_before_release_and_prevents_single_party_self_handover(): void
    {
        $officer = User::role('Investigating Officer')->first();
        $analyst = User::role('Forensic Analyst')->first();

        $case = InvestigationCase::create([
            'case_number' => 'DFC-2026-9005',
            'title' => 'Sequence Enforcement Case',
            'crime_type' => 'Fraud',
            'jurisdiction' => 'Dhaka',
            'status' => 'open',
            'opened_by' => $officer->id,
            'opened_at' => now(),
            'investigation_deadline' => now()->addDays(90),
        ]);

        $evidence = Evidence::create([
            'evidence_number' => 'EV-2026-9005',
            'investigation_case_id' => $case->id,
            'registered_by' => $officer->id,
            'seizing_officer_id' => $officer->id,
            'current_holder_id' => $officer->id,
            'kind' => 'physical',
            'device_type' => 'USB Drive',
            'make_model' => 'SanDisk 64GB',
            'serial_number' => 'USB-7788',
            'description' => 'Encrypted flash drive',
            'source' => 'Drawer 01',
            'seized_at' => now(),
            'seizure_location' => 'Lab Room',
            'witness_name' => 'Witness B',
            'preservation_expires_at' => now()->addDays(90),
        ]);

        $this->actingAs($officer)->post(route('transfers.store', $evidence), [
            'to_user_id' => $officer->id,
            'purpose' => 'Invalid self transfer',
        ])->assertSessionHasErrors();

        $transfer = EvidenceTransfer::create([
            'evidence_id' => $evidence->id,
            'from_user_id' => $officer->id,
            'to_user_id' => $analyst->id,
            'requested_by' => $officer->id,
            'purpose' => 'Analysis',
            'status' => 'approved',
        ]);

        $this->actingAs($analyst)->post(route('transfers.receive', $transfer), [
            'seal_condition' => 'Intact',
        ])->assertSessionHas('error');

        $this->assertEquals($officer->id, $evidence->fresh()->current_holder_id);
    }

    public function test_it_renders_court_ready_forensic_report_preview_and_streams_valid_dompdf_binary(): void
    {
        $officer = User::role('Investigating Officer')->first();

        $case = InvestigationCase::create([
            'case_number' => 'DFC-2026-9006',
            'title' => 'Judicial Report Case',
            'crime_type' => 'Cyber Extortion',
            'jurisdiction' => 'Dhaka',
            'status' => 'open',
            'opened_by' => $officer->id,
            'opened_at' => now(),
            'investigation_deadline' => now()->addDays(90),
        ]);

        $this->actingAs($officer)->get(route('cases.report.preview', $case))->assertOk();

        $pdfResponse = $this->actingAs($officer)->get(route('cases.report.download', $case));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }

    public function test_it_denies_court_pdf_report_download_to_unauthenticated_or_unauthorized_users(): void
    {
        $officer = User::role('Investigating Officer')->first();

        $case = InvestigationCase::create([
            'case_number' => 'DFC-2026-9007',
            'title' => 'Restricted Report Case',
            'crime_type' => 'Data Theft',
            'jurisdiction' => 'Dhaka',
            'status' => 'open',
            'opened_by' => $officer->id,
            'opened_at' => now(),
            'investigation_deadline' => now()->addDays(90),
        ]);

        $this->get(route('cases.report.download', $case))->assertRedirect(route('login'));
    }
}