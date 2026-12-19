<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('user')->after('password');
            $table->unsignedInteger('credits_balance')->default(5)->after('role');
            $table->boolean('is_unlimited')->default(false)->after('credits_balance');
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label', 120);
            $table->string('original_filename', 255);
            $table->string('encrypted_path', 255);
            $table->text('encryption_key_encrypted');
            $table->string('iv_nonce', 64);
            $table->string('auth_tag', 64);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->unsignedSmallInteger('page_count')->nullable();
            $table->string('file_sha256', 64);
            $table->boolean('is_ephemeral')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'is_ephemeral']);
        });

        Schema::create('share_envelopes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->string('magic_token_hash', 64)->nullable()->unique();
            $table->timestamp('magic_token_expires_at')->nullable();
            $table->timestamp('magic_token_used_at')->nullable();
            $table->string('recipient_email', 255);
            $table->string('event_name', 160);
            $table->timestamp('expires_at');
            $table->unsignedSmallInteger('max_downloads_per_doc')->default(2);
            $table->string('status', 24)->default('active'); // active, revoked, expired, exhausted, locked
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'expires_at']);
        });

        Schema::create('envelope_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('envelope_id')->constrained('share_envelopes')->cascadeOnDelete();
            $table->foreignUuid('document_id')->constrained('documents')->cascadeOnDelete();
            $table->unsignedSmallInteger('download_count')->default(0);
            $table->timestamps();

            $table->unique(['envelope_id', 'document_id']);
        });

        Schema::create('otp_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('envelope_id')->constrained('share_envelopes')->cascadeOnDelete();
            $table->string('otp_hash', 255);
            $table->timestamp('expires_at');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['envelope_id', 'expires_at']);
        });

        Schema::create('consent_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('envelope_id')->constrained('share_envelopes')->cascadeOnDelete();
            $table->string('recipient_email', 255);
            $table->string('purpose_text', 255);
            $table->unsignedSmallInteger('retention_days')->default(7); // 0 = arsip keuangan instansi
            $table->string('consent_version', 40);
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('payload_sha256', 64);
            $table->timestamp('retention_reminder_sent_at')->nullable();
            $table->timestamp('consented_at');

            $table->index(['envelope_id', 'consented_at']);
        });

        Schema::create('download_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('envelope_id')->constrained('share_envelopes')->cascadeOnDelete();
            $table->foreignId('consent_log_id')->constrained('consent_logs')->cascadeOnDelete();
            $table->foreignUuid('document_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->string('document_label_snapshot', 120);
            $table->string('original_file_sha256', 64);
            $table->string('watermarked_file_sha256', 64);
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('downloaded_at');

            $table->index(['envelope_id', 'downloaded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('download_logs');
        Schema::dropIfExists('consent_logs');
        Schema::dropIfExists('otp_verifications');
        Schema::dropIfExists('envelope_documents');
        Schema::dropIfExists('share_envelopes');
        Schema::dropIfExists('documents');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'credits_balance', 'is_unlimited']);
        });
    }
};
