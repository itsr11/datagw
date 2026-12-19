<?php

namespace Tests\Feature;

use App\Mail\EnvelopeActivityMail;
use App\Mail\EnvelopeInvitationMail;
use App\Mail\EnvelopeOtpMail;
use App\Mail\RetentionReminderMail;
use App\Models\ConsentLog;
use App\Models\Document;
use App\Models\DownloadLog;
use App\Models\ShareEnvelope;
use App\Models\User;
use App\Services\DocumentEncryptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Contracts\Provider as SocialiteProvider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class DataGwWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Mail::fake();
    }

    public function test_landing_page_renders_with_zero_third_party_trackers(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Data Gw');
        $response->assertSee('Kendali Gw.');
        $response->assertDontSee('fonts.googleapis.com');
        $response->assertDontSee('fonts.bunny.net');
        $response->assertDontSee('googletagmanager.com');
    }

    public function test_document_encryption_roundtrip_and_password_pdf_rejection(): void
    {
        $user = User::factory()->create();
        $service = app(DocumentEncryptionService::class);

        // Valid PNG image
        $pngFile = UploadedFile::fake()->image('ktp.png', 400, 250);
        $doc = $service->storeUploadedFile($user, $pngFile, 'KTP 2026', true);

        Storage::disk('local')->assertExists($doc->encrypted_path);
        $this->assertNotEquals(
            file_get_contents($pngFile->getRealPath()),
            Storage::disk('local')->get($doc->encrypted_path)
        );

        $decrypted = $service->decryptDocument($doc);
        $this->assertSame($doc->file_sha256, hash('sha256', $decrypted));

        // Password-protected PDF must be rejected
        $encryptedPdf = UploadedFile::fake()->createWithContent(
            'locked.pdf',
            "%PDF-1.7\n1 0 obj << /Type /Catalog >> endobj\n/Encrypt 2 0 R\n%%EOF"
        );

        $this->actingAs($user)
            ->post(route('documents.store'), [
                'label' => 'PDF Terkunci',
                'file' => $encryptedPdf,
                'is_ephemeral' => '1',
            ])
            ->assertSessionHasErrors('file');
    }

    public function test_full_end_to_end_whatsapp_otp_consent_watermark_download_and_audit_snapshot(): void
    {
        $sender = User::factory()->create();
        $service = app(DocumentEncryptionService::class);
        $doc = $service->storeUploadedFile(
            $sender,
            UploadedFile::fake()->image('ktp.png', 500, 300),
            'KTP 2026',
            true
        );

        // 1. Sender creates Share Envelope
        $createResponse = $this->actingAs($sender)->post(route('envelopes.store'), [
            'event_name' => 'Seminar Nasional Pemda',
            'recipient_email' => 'panitia@instansi.go.id',
            'expiry_hours' => 48,
            'max_downloads_per_doc' => 1,
            'document_ids' => [$doc->id],
            'send_email_invite' => '1',
        ]);

        $envelope = ShareEnvelope::firstOrFail();
        $createResponse->assertRedirect(route('envelopes.show', $envelope));
        $shareUrl = session('share_url');
        $this->assertNotEmpty($shareUrl);

        Mail::assertSent(EnvelopeInvitationMail::class, fn ($mail) => $mail->hasTo('panitia@instansi.go.id'));

        $plainToken = basename(parse_url($shareUrl, PHP_URL_PATH));

        // 2. Wrong email is rejected without leaking recipient email
        $this->post(route('recipient.request-otp', ['token' => $plainToken]), [
            'email' => 'penyusup@example.com',
        ])->assertSessionHasErrors('email');

        // 3. Correct email receives 6-digit OTP
        $capturedOtp = null;
        $this->post(route('recipient.request-otp', ['token' => $plainToken]), [
            'email' => 'panitia@instansi.go.id',
        ])->assertRedirect(route('recipient.show', ['token' => $plainToken]));

        Mail::assertSent(EnvelopeOtpMail::class, function (EnvelopeOtpMail $mail) use (&$capturedOtp) {
            $capturedOtp = $mail->otpCode;
            return $mail->hasTo('panitia@instansi.go.id') && strlen($mail->otpCode) === 6;
        });

        // 4. Verify OTP
        $this->post(route('recipient.verify-otp', ['token' => $plainToken]), [
            'otp' => $capturedOtp,
        ])->assertRedirect(route('recipient.show', ['token' => $plainToken]));

        // 5. Submit Explicit Consent UU PDP
        $this->post(route('recipient.consent', ['envelope' => $envelope->id]), [
            'purpose_text' => 'Kelengkapan SPJ Honorarium Narasumber',
            'retention_days' => 7,
            'agree_uupdp' => '1',
        ])->assertRedirect(route('recipient.session', ['envelope' => $envelope->id]));

        $consent = ConsentLog::firstOrFail();
        $this->assertSame(64, strlen($consent->payload_sha256));

        // 6. Download individual watermarked file
        $downloadResponse = $this->get(route('recipient.download', [
            'envelope' => $envelope->id,
            'document' => $doc->id,
        ]));

        $downloadResponse->assertOk();
        $watermarkedBinary = $downloadResponse->streamedContent();
        $this->assertNotEmpty($watermarkedBinary);

        $log = DownloadLog::firstOrFail();
        $this->assertSame('KTP 2026', $log->document_label_snapshot);
        $this->assertSame($doc->file_sha256, $log->original_file_sha256);
        $this->assertSame(hash('sha256', $watermarkedBinary), $log->watermarked_file_sha256);
        $this->assertNotSame($log->original_file_sha256, $log->watermarked_file_sha256);

        // Envelope should now be exhausted because max_downloads_per_doc was 1
        $this->assertSame(ShareEnvelope::STATUS_EXHAUSTED, $envelope->fresh()->status);

        Mail::assertSent(EnvelopeActivityMail::class, fn ($mail) => $mail->hasTo($sender->email));

        // 7. Purge document and verify download_logs snapshot stays intact
        $service->purgeDocument($doc);
        Storage::disk('local')->assertMissing($doc->encrypted_path);
        $this->assertSame('KTP 2026', $log->fresh()->document_label_snapshot);
    }

    public function test_envelope_locks_after_five_failed_otp_attempts(): void
    {
        $sender = User::factory()->create();
        $service = app(DocumentEncryptionService::class);
        $doc = $service->storeUploadedFile($sender, UploadedFile::fake()->image('npwp.png', 300, 200), 'NPWP', true);

        $this->actingAs($sender)->post(route('envelopes.store'), [
            'event_name' => 'Tes Lock',
            'recipient_email' => 'hrd@company.id',
            'expiry_hours' => 24,
            'max_downloads_per_doc' => 2,
            'document_ids' => [$doc->id],
            'send_email_invite' => '0',
        ]);

        $envelope = ShareEnvelope::firstOrFail();
        $plainToken = basename(parse_url(session('share_url'), PHP_URL_PATH));

        $this->post(route('recipient.request-otp', ['token' => $plainToken]), [
            'email' => 'hrd@company.id',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('recipient.verify-otp', ['token' => $plainToken]), [
                'otp' => '000000',
            ]);
        }

        $this->assertSame(ShareEnvelope::STATUS_LOCKED, $envelope->fresh()->status);
    }

    public function test_purge_expired_and_retention_reminder_commands(): void
    {
        $sender = User::factory()->create();
        $service = app(DocumentEncryptionService::class);
        $doc = $service->storeUploadedFile($sender, UploadedFile::fake()->image('sim.png', 300, 200), 'SIM', true);

        $envelope = ShareEnvelope::create([
            'user_id' => $sender->id,
            'token_hash' => hash('sha256', 'expired-token'),
            'recipient_email' => 'panitia@kampus.ac.id',
            'event_name' => 'Kuliah Tamu',
            'expires_at' => now()->subHour(),
            'max_downloads_per_doc' => 2,
            'status' => ShareEnvelope::STATUS_ACTIVE,
        ]);
        $envelope->documents()->attach($doc->id);

        ConsentLog::create([
            'envelope_id' => $envelope->id,
            'recipient_email' => 'panitia@kampus.ac.id',
            'purpose_text' => 'SPJ Kuliah Tamu',
            'retention_days' => 7,
            'consent_version' => '1.0-uu-pdp-2022',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload_sha256' => hash('sha256', 'test'),
            'consented_at' => now()->subDays(8),
        ]);

        $this->artisan('datagw:purge-expired')->assertExitCode(0);
        $this->assertSame(ShareEnvelope::STATUS_EXPIRED, $envelope->fresh()->status);
        $this->assertSoftDeleted('documents', ['id' => $doc->id]);
        Storage::disk('local')->assertMissing($doc->encrypted_path);

        $this->artisan('datagw:send-retention-reminders')->assertExitCode(0);
        Mail::assertSent(RetentionReminderMail::class, fn ($mail) => $mail->hasTo('panitia@kampus.ac.id'));
        $this->assertNotNull(ConsentLog::first()->retention_reminder_sent_at);
    }

    public function test_admin_panel_enforces_role_and_privacy_by_design(): void
    {
        $regularUser = User::factory()->create(['role' => 'user', 'is_unlimited' => false, 'credits_balance' => 5]);
        $admin = User::factory()->create(['role' => 'admin', 'is_unlimited' => true]);

        // Non-admin is forbidden
        $this->actingAs($regularUser)
            ->get(route('admin.index'))
            ->assertForbidden();

        // Admin can view dashboard, toggle unlimited, and update credits
        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('ZERO CONTENT ACCESS');

        $this->actingAs($admin)
            ->patch(route('admin.users.unlimited', $regularUser))
            ->assertRedirect();
        $this->assertTrue($regularUser->fresh()->is_unlimited);

        $this->actingAs($admin)
            ->patch(route('admin.users.credits', $regularUser), ['credits_balance' => 25])
            ->assertRedirect();
        $this->assertSame(25, $regularUser->fresh()->credits_balance);

        // Landing page displays Corporate & HRIS integration section
        $this->get('/')
            ->assertOk()
            ->assertSee('Integrasi Sistem Bisnis &amp; HRIS', false);
    }

    public function test_google_oauth_creates_and_authenticates_user(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'datagw.registration_mode' => 'open',
        ]);

        $socialUser = new SocialiteUser();
        $socialUser->id = 'google-123456';
        $socialUser->name = 'Rina Narasumber';
        $socialUser->email = 'rina@example.com';
        $socialUser->avatar = 'https://example.com/avatar.jpg';

        $provider = Mockery::mock(SocialiteProvider::class);
        $provider->shouldReceive('user')->once()->andReturn($socialUser);

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'rina@example.com',
            'google_id' => 'google-123456',
        ]);
    }
}
