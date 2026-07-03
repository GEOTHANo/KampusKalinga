<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id('tenant_id');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subscription_status')->default('active');
            $table->timestamp('subscription_end_at')->nullable();
            $table->timestamps();
        });

        Schema::create('offices', function (Blueprint $table) {
            $table->id('office_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('office_name');
            $table->string('office_head')->nullable();
            $table->string('email')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('id_number')->nullable();
            $table->string('role')->default('user');
            $table->string('account_status')->default('active');
            $table->timestamp('last_active')->nullable();
            $table->foreignId('office_id')->nullable()->constrained('offices', 'office_id')->onDelete('set null');
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id('location_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('building');
            $table->string('floor')->nullable();
            $table->string('room')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('incident_types', function (Blueprint $table) {
            $table->id('type_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('type_name');
            $table->text('description')->nullable();
            $table->string('default_priority')->default('low');
            $table->foreignId('office_id')->nullable()->constrained('offices', 'office_id')->onDelete('set null');
            $table->boolean('is_active')->default(true);
            $table->string('building')->nullable();
            $table->timestamps();
        });

        Schema::create('incidents', function (Blueprint $table) {
            $table->id('incident_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('incident_code')->unique();
            $table->foreignId('reporter_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('type_id')->nullable()->constrained('incident_types', 'type_id')->onDelete('set null');
            $table->foreignId('location_id')->nullable()->constrained('locations', 'location_id')->onDelete('set null');
            $table->string('location_details')->nullable();
            $table->string('title');
            $table->text('description');
            $table->dateTime('incident_datetime');
            $table->string('priority');
            $table->decimal('ai_confidence_score', 5, 2)->nullable();
            $table->decimal('ai_probability_high', 5, 2)->nullable();
            $table->decimal('ai_probability_medium', 5, 2)->nullable();
            $table->decimal('ai_probability_low', 5, 2)->nullable();
            $table->boolean('is_manually_overridden')->default(false);
            $table->text('manual_override_reason')->nullable();
            $table->string('status')->default('open');
            $table->timestamp('reported_at')->useCurrent();
            $table->timestamp('resolved_at')->nullable();
            $table->string('classification_method')->nullable();
            $table->boolean('is_confidential')->default(false);
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // Assigned to

            // Priority Override additions
            $table->string('proposed_priority')->nullable();
            $table->string('override_status')->nullable(); // pending_approval, approved, rejected

            $table->timestamps();
        });

        Schema::create('incident_updates', function (Blueprint $table) {
            $table->id('update_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('incident_id')->constrained('incidents', 'incident_id')->onDelete('cascade');
            $table->string('previous_status');
            $table->string('new_status');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id('attachment_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('incident_id')->constrained('incidents', 'incident_id')->onDelete('cascade');
            $table->string('file_url');
            $table->string('file_type');
            $table->string('file_name');
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notification_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('incident_id')->nullable()->constrained('incidents', 'incident_id')->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('action');
            $table->text('description')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->foreignId('related_incident_id')->nullable()->constrained('incidents', 'incident_id')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('incident_updates');
        Schema::dropIfExists('incidents');
        Schema::dropIfExists('incident_types');
        Schema::dropIfExists('locations');

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['office_id']);
            $table->dropColumn(['tenant_id', 'id_number', 'role', 'account_status', 'last_active', 'office_id']);
        });

        Schema::dropIfExists('offices');
        Schema::dropIfExists('tenants');
    }
};
