<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('states', function (Blueprint $t) { $t->id(); $t->string('name')->unique(); $t->string('code',3)->unique(); $t->boolean('is_fct')->default(false); $t->timestamps(); });
        Schema::create('lgas', function (Blueprint $t) { $t->id(); $t->foreignId('state_id')->constrained()->cascadeOnDelete(); $t->string('name'); $t->string('code')->nullable(); $t->timestamps(); $t->unique(['state_id','name']); });
        Schema::create('wards', function (Blueprint $t) { $t->id(); $t->foreignId('lga_id')->constrained()->cascadeOnDelete(); $t->string('name'); $t->string('source_reference')->nullable(); $t->timestamps(); $t->unique(['lga_id','name']); });
        Schema::create('units', function (Blueprint $t) { $t->id(); $t->foreignId('ward_id')->constrained()->cascadeOnDelete(); $t->enum('label',['A','B','C','D','E','F']); $t->timestamps(); $t->unique(['ward_id','label']); });
        Schema::create('ranks', function (Blueprint $t) { $t->id(); $t->string('name')->unique(); $t->unsignedSmallInteger('level')->unique(); $t->timestamps(); });
        Schema::create('members', function (Blueprint $t) {
            $t->id(); $t->string('service_number',32)->unique(); $t->string('first_name'); $t->string('middle_name')->nullable(); $t->string('last_name');
            $t->string('phone',24)->unique(); $t->string('email')->nullable()->unique(); $t->string('password')->nullable(); $t->foreignId('rank_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('state_id')->constrained(); $t->foreignId('lga_id')->constrained(); $t->foreignId('ward_id')->nullable()->constrained()->nullOnDelete(); $t->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $t->string('photo_path')->nullable(); $t->enum('status',['pending_activation','active','suspended','deactivated'])->default('pending_activation');
            $t->timestamp('phone_verified_at')->nullable(); $t->timestamp('activated_at')->nullable(); $t->rememberToken(); $t->timestamps(); $t->softDeletes(); $t->index(['state_id','lga_id','ward_id','unit_id','status']);
        });
        Schema::create('position_types', function (Blueprint $t) { $t->id(); $t->string('name')->unique(); $t->string('code')->unique(); $t->boolean('is_national')->default(false); $t->timestamps(); });
        Schema::create('member_positions', function (Blueprint $t) {
            $t->id(); $t->foreignId('member_id')->constrained()->cascadeOnDelete(); $t->foreignId('position_type_id')->constrained(); $t->enum('scope_level',['national','state','lga','ward','unit']);
            $t->foreignId('state_id')->nullable()->constrained(); $t->foreignId('lga_id')->nullable()->constrained(); $t->foreignId('ward_id')->nullable()->constrained(); $t->foreignId('unit_id')->nullable()->constrained();
            $t->date('starts_at'); $t->date('ends_at')->nullable(); $t->boolean('is_active')->default(true);
            $t->unsignedBigInteger('active_member_id')->nullable()->storedAs('CASE WHEN is_active = 1 THEN member_id ELSE NULL END');
            $t->foreignId('appointed_by')->nullable()->constrained('members')->nullOnDelete(); $t->text('notes')->nullable(); $t->timestamps(); $t->unique('active_member_id'); $t->index(['scope_level','state_id','lga_id','ward_id','unit_id']);
        });
        Schema::create('permissions', function (Blueprint $t) { $t->id(); $t->string('name')->unique(); $t->string('description')->nullable(); $t->timestamps(); });
        Schema::create('position_permissions', function (Blueprint $t) { $t->id(); $t->foreignId('position_type_id')->constrained()->cascadeOnDelete(); $t->foreignId('permission_id')->constrained()->cascadeOnDelete(); $t->timestamps(); $t->unique(['position_type_id','permission_id']); });
        Schema::create('roles', function (Blueprint $t) { $t->id(); $t->string('name')->unique(); $t->timestamps(); });
        Schema::create('role_permissions', function (Blueprint $t) { $t->id(); $t->foreignId('role_id')->constrained()->cascadeOnDelete(); $t->foreignId('permission_id')->constrained()->cascadeOnDelete(); $t->timestamps(); $t->unique(['role_id','permission_id']); });
        Schema::create('member_roles', function (Blueprint $t) { $t->id(); $t->foreignId('member_id')->constrained()->cascadeOnDelete(); $t->foreignId('role_id')->constrained()->cascadeOnDelete(); $t->timestamps(); $t->unique(['member_id','role_id']); });
        Schema::create('activation_challenges', function (Blueprint $t) { $t->id(); $t->foreignId('member_id')->constrained()->cascadeOnDelete(); $t->string('phone',24); $t->string('code_hash'); $t->timestamp('expires_at'); $t->unsignedTinyInteger('attempts')->default(0); $t->timestamp('consumed_at')->nullable(); $t->string('request_ip',45)->nullable(); $t->timestamps(); $t->index(['phone','expires_at']); });
        Schema::create('member_activation_events', function (Blueprint $t) { $t->id(); $t->foreignId('member_id')->constrained()->cascadeOnDelete(); $t->string('event'); $t->string('channel')->nullable(); $t->json('metadata')->nullable(); $t->timestamps(); });
        Schema::create('admin_two_factor', function (Blueprint $t) { $t->id(); $t->foreignId('member_id')->unique()->constrained()->cascadeOnDelete(); $t->text('secret_encrypted')->nullable(); $t->timestamp('confirmed_at')->nullable(); $t->json('recovery_codes_hashes')->nullable(); $t->timestamps(); });
        Schema::create('member_status_histories', function (Blueprint $t) { $t->id(); $t->foreignId('member_id')->constrained()->cascadeOnDelete(); $t->string('from_status'); $t->string('to_status'); $t->foreignId('changed_by')->nullable()->constrained('members')->nullOnDelete(); $t->text('reason')->nullable(); $t->timestamps(); });
        Schema::create('member_correction_requests', function (Blueprint $t) { $t->id(); $t->foreignId('member_id')->constrained()->cascadeOnDelete(); $t->foreignId('requested_by')->constrained('members'); $t->json('proposed_changes'); $t->enum('status',['pending','approved','rejected'])->default('pending'); $t->foreignId('reviewed_by')->nullable()->constrained('members')->nullOnDelete(); $t->timestamp('reviewed_at')->nullable(); $t->text('review_note')->nullable(); $t->timestamps(); });
        Schema::create('promotion_requests', function (Blueprint $t) { $t->id(); $t->foreignId('member_id')->constrained(); $t->foreignId('from_rank_id')->nullable()->constrained('ranks'); $t->foreignId('to_rank_id')->constrained('ranks'); $t->foreignId('requested_by')->constrained('members'); $t->enum('status',['pending','approved','rejected'])->default('pending'); $t->foreignId('reviewed_by')->nullable()->constrained('members')->nullOnDelete(); $t->timestamp('reviewed_at')->nullable(); $t->text('review_note')->nullable(); $t->timestamps(); });
        Schema::create('transfer_requests', function (Blueprint $t) { $t->id(); $t->foreignId('member_id')->constrained(); $t->foreignId('from_state_id')->constrained('states'); $t->foreignId('to_state_id')->constrained('states'); $t->foreignId('to_lga_id')->nullable()->constrained('lgas'); $t->foreignId('requested_by')->constrained('members'); $t->enum('status',['pending','approved','rejected'])->default('pending'); $t->foreignId('reviewed_by')->nullable()->constrained('members')->nullOnDelete(); $t->timestamp('reviewed_at')->nullable(); $t->text('review_note')->nullable(); $t->timestamps(); });
        Schema::create('member_import_batches', function (Blueprint $t) { $t->id(); $t->foreignId('uploaded_by')->constrained('members'); $t->string('original_filename'); $t->string('stored_path'); $t->enum('status',['uploaded','validating','validated','applied','failed'])->default('uploaded'); $t->unsignedInteger('rows_total')->default(0); $t->unsignedInteger('rows_valid')->default(0); $t->unsignedInteger('rows_failed')->default(0); $t->timestamp('applied_at')->nullable(); $t->timestamps(); });
        Schema::create('member_import_errors', function (Blueprint $t) { $t->id(); $t->foreignId('batch_id')->constrained('member_import_batches')->cascadeOnDelete(); $t->unsignedInteger('row_number'); $t->string('field')->nullable(); $t->text('message'); $t->json('row_data')->nullable(); $t->timestamps(); });
        Schema::create('audit_logs', function (Blueprint $t) { $t->id(); $t->foreignId('actor_member_id')->nullable()->constrained('members')->nullOnDelete(); $t->string('action'); $t->string('subject_type')->nullable(); $t->unsignedBigInteger('subject_id')->nullable(); $t->json('before')->nullable(); $t->json('after')->nullable(); $t->string('ip_address',45)->nullable(); $t->string('user_agent')->nullable(); $t->timestamps(); $t->index(['subject_type','subject_id']); $t->index(['actor_member_id','created_at']); });
    }

    public function down(): void
    {
        foreach (['audit_logs','member_import_errors','member_import_batches','transfer_requests','promotion_requests','member_correction_requests','member_status_histories','admin_two_factor','member_activation_events','activation_challenges','member_roles','role_permissions','roles','position_permissions','permissions','member_positions','position_types','members','ranks','units','wards','lgas','states'] as $table) Schema::dropIfExists($table);
    }
};
