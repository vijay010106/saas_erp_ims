<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add missing columns to attendances
        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignUuid('class_id')->nullable()->after('student_id')->constrained('classes')->onDelete('set null');
            $table->foreignUuid('section_id')->nullable()->after('class_id')->constrained('sections')->onDelete('set null');
            $table->string('marked_by')->nullable()->after('note');       // user/device
            $table->string('source')->default('manual')->after('marked_by'); // manual|qr|biometric
            $table->string('qr_token')->nullable()->after('source');
            $table->time('check_in_time')->nullable()->after('qr_token');
            $table->time('check_out_time')->nullable()->after('check_in_time');
        });

        // Leave Applications
        Schema::create('leave_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->foreignUuid('student_id')->constrained('students')->onDelete('cascade');
            $table->date('from_date');
            $table->date('to_date');
            $table->string('reason');
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('approved_by')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        // Biometric / QR Logs (raw entries from device/QR before marking attendance)
        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->string('student_id')->nullable();   // UUID or raw scan value
            $table->string('device_id')->nullable();
            $table->string('source')->default('manual'); // qr|biometric|manual
            $table->string('raw_data')->nullable();
            $table->timestamp('scanned_at')->nullable();
            $table->boolean('processed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_logs');
        Schema::dropIfExists('leave_applications');
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['class_id','section_id','marked_by','source','qr_token','check_in_time','check_out_time']);
        });
    }
};
