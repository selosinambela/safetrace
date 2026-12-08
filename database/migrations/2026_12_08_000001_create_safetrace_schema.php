<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Requires the default Laravel users migration.
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 24)->nullable(); // null = no access
            $t->boolean('is_active')->default(false);
        });
        Schema::create('cases', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->char('tracking_digest', 64)->unique();
            $t->string('passphrase_hash');
            $t->longText('report_ciphertext');
            $t->string('category', 64);
            $t->string('area_code', 64)->nullable();
            $t->string('status', 32)->default('received');
            $t->string('priority', 24)->default('normal');
            $t->boolean('recurring_pattern')->default(false);
            $t->foreignId('assigned_to')->nullable()->constrained('users')->restrictOnDelete();
            $t->unsignedInteger('state_version')->default(0);
            $t->dateTime('status_entered_at', 6);
            $t->dateTime('sla_due_at', 6)->nullable();
            $t->unsignedTinyInteger('escalation_level')->default(0);
            $t->timestamps(6);
            $t->index(['status', 'sla_due_at']);
        });
        Schema::create('case_contacts', function (Blueprint $t) {
            $t->foreignUlid('case_id')->primary()->constrained('cases')->restrictOnDelete();
            $t->longText('ciphertext');
            $t->text('wrapped_key');
            $t->string('key_version', 64);
            $t->string('nonce', 64);
            $t->string('auth_tag', 64);
            $t->dateTime('consented_at', 6)->nullable();
            $t->dateTime('revoked_at', 6)->nullable();
            $t->timestamps(6);
        });
        Schema::create('case_messages', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('case_id')->constrained('cases')->restrictOnDelete();
            $t->string('sender_kind', 16);
            $t->foreignId('staff_id')->nullable()->constrained('users')->restrictOnDelete();
            $t->longText('body_ciphertext');
            $t->dateTime('created_at', 6);
            $t->index(['case_id', 'created_at']);
        });
        Schema::create('case_transitions', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('case_id')->constrained('cases')->restrictOnDelete();
            $t->foreignId('staff_id')->constrained('users')->restrictOnDelete();
            $t->string('from_status', 32);
            $t->string('to_status', 32);
            $t->unsignedInteger('state_version');
            $t->longText('reason_ciphertext')->nullable();
            $t->dateTime('created_at', 6);
            $t->unique(['case_id', 'state_version']);
        });
        Schema::create('evidence_files', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('case_id')->constrained('cases')->restrictOnDelete();
            $t->string('storage_key')->unique();
            $t->text('filename_ciphertext');
            $t->string('mime_type', 128);
            $t->unsignedBigInteger('size_bytes');
            $t->char('sha256', 64);
            $t->dateTime('created_at', 6);
        });
        Schema::create('evidence_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('case_id')->constrained('cases')->restrictOnDelete();
            $t->foreignUlid('evidence_id')->constrained('evidence_files')->restrictOnDelete();
            $t->unsignedBigInteger('sequence');
            $t->string('event', 32);
            $t->longText('canonical_payload');
            $t->char('previous_hash', 64);
            $t->char('entry_hash', 64);
            $t->dateTime('created_at', 6);
            $t->unique(['case_id', 'sequence']);
        });
        Schema::create('case_identifiers', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('case_id')->constrained('cases')->restrictOnDelete();
            $t->string('kind', 32);
            $t->string('key_version', 64);
            $t->char('digest', 64);
            $t->unique(['case_id', 'kind', 'key_version', 'digest'], 'case_identifier_unique');
            $t->index(['kind', 'key_version', 'digest']);
        });
        Schema::create('sla_rules', function (Blueprint $t) {
            $t->string('status', 32)->primary();
            $t->unsignedInteger('duration_minutes');
            $t->unsignedInteger('next_escalation_minutes');
            $t->timestamps(6);
        });
        Schema::create('case_escalations', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('case_id')->constrained('cases')->restrictOnDelete();
            $t->unsignedInteger('state_version');
            $t->unsignedTinyInteger('level');
            $t->dateTime('due_at', 6);
            $t->dateTime('created_at', 6);
            $t->dateTime('notified_at', 6)->nullable();
            $t->unique(['case_id', 'state_version', 'level']);
        });
        Schema::create('system_settings', function (Blueprint $t) {
            $t->string('key', 100)->primary();
            $t->json('value');
            $t->timestamps(6);
        });
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('case_id')->nullable()->constrained('cases')->restrictOnDelete();
            $t->foreignId('staff_id')->nullable()->constrained('users')->restrictOnDelete();
            $t->string('actor_kind', 24);
            $t->string('action', 64);
            $t->json('safe_context')->nullable();
            $t->dateTime('created_at', 6);
        });
    }
    public function down(): void
    {
        foreach (['audit_logs','system_settings','case_escalations','sla_rules','case_identifiers','evidence_logs','evidence_files','case_transitions','case_messages','case_contacts','cases'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role','is_active']));
    }
};
