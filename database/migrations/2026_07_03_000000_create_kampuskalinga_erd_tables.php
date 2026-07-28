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
            $table->string('name', 100);
            $table->string('email', 100);
            $table->string('phone', 20)->nullable();
            $table->enum('subscription_status', ['active', 'inactive', 'expired', 'suspended'])->default('active');
            $table->timestamp('subscription_end_at')->nullable();
            $table->timestamps();
        });

        Schema::create('offices', function (Blueprint $table) {
            $table->id('office_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('office_name', 100);
            $table->string('office_head', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('id_number', 20)->nullable();
            $table->enum('role', ['student', 'school_personnel', 'admin', 'superadmin'])->default('student');
            $table->enum('account_status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamp('last_active')->nullable();
            $table->foreignId('office_id')->nullable()->constrained('offices', 'office_id')->onDelete('set null');
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id('location_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('building', 50);
            $table->string('floor', 20);
            $table->string('room', 20);
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('incident_types', function (Blueprint $table) {
            $table->id('type_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('type_name', 50);
            $table->string('description', 255)->nullable();
            $table->foreignId('office_id')->nullable()->constrained('offices', 'office_id')->onDelete('set null');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('incidents', function (Blueprint $table) {
            $table->id('incident_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->string('incident_code', 20)->unique();
            $table->foreignId('reporter_id')->constrained('users', 'user_id')->onDelete('cascade');
            $table->foreignId('type_id')->constrained('incident_types', 'type_id')->onDelete('cascade');
            $table->foreignId('location_id')->constrained('locations', 'location_id')->onDelete('cascade');
            $table->text('location_details')->nullable();
            $table->string('title', 200);
            $table->text('description');
            $table->timestamp('incident_datetime');
            $table->enum('priority', ['High', 'Medium', 'Low']);
            $table->decimal('ai_probability_high', 5, 2)->nullable();
            $table->decimal('ai_probability_medium', 5, 2)->nullable();
            $table->decimal('ai_probability_low', 5, 2)->nullable();
            $table->boolean('is_manually_overridden')->default(false);
            $table->text('manual_override_reason')->nullable();
            $table->enum('status', ['Pending', 'Accepted', 'Ongoing', 'Resolved', 'Rejected'])->default('Pending');
            $table->boolean('is_confidential')->default(false);
            $table->timestamp('reported_at')->useCurrent();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('incident_updates', function (Blueprint $table) {
            $table->id('update_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('incident_id')->constrained('incidents', 'incident_id')->onDelete('cascade');
            $table->enum('previous_status', ['Pending', 'Accepted', 'Ongoing', 'Resolved', 'Rejected'])->nullable();
            $table->enum('new_status', ['Pending', 'Accepted', 'Ongoing', 'Resolved', 'Rejected']);
            $table->text('update_message')->nullable();
            $table->foreignId('updated_by')->constrained('users', 'user_id')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id('attachment_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('incident_id')->constrained('incidents', 'incident_id')->onDelete('cascade');
            $table->string('file_url', 255);
            $table->enum('file_type', ['image', 'video', 'document']);
            $table->string('mime_type', 50);
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notification_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users', 'user_id')->onDelete('cascade');
            $table->foreignId('incident_id')->nullable()->constrained('incidents', 'incident_id')->onDelete('set null');
            $table->string('title', 100);
            $table->text('message');
            $table->enum('type', ['status_update', 'assignment', 'priority_change', 'reminder']);
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->foreignId('user_id')->constrained('users', 'user_id')->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('related_incident_id')->nullable()->constrained('incidents', 'incident_id')->onDelete('set null');
            $table->enum('action', ['login', 'logout', 'submit_report', 'update_status', 'override_priority', 'manage_user', 'export_data']);
            $table->text('description');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('category_keywords', function (Blueprint $table) {
            $table->id('keyword_id');
            $table->foreignId('tenant_id')->constrained('tenants', 'tenant_id')->onDelete('cascade');
            $table->foreignId('type_id')->constrained('incident_types', 'type_id')->onDelete('cascade');
            $table->string('keyword', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_keywords');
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
