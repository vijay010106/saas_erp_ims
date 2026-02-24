<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // ── HOMEWORKS ─────────────────────────────────────────────
        Schema::create('homeworks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('class_id');           // FK to classes
            $table->uuid('section_id')->nullable();
            $table->uuid('subject_id');         // FK to subjects
            $table->uuid('assigned_by');        // FK to users (teacher)
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('assigned_date');
            $table->date('due_date');
            $table->time('due_time')->default('23:59:00');
            $table->boolean('allow_late_submission')->default(false);
            $table->integer('late_penalty_per_day')->default(0); // % deducted per late day
            $table->integer('max_late_days')->default(0);        // 0 = no limit
            $table->integer('max_marks')->default(100);
            $table->string('submission_type')->default('file');  // file, text, both
            $table->json('allowed_file_types')->nullable();      // ['pdf','docx','jpg']
            $table->integer('max_file_size_mb')->default(10);
            $table->string('status')->default('active');         // active, closed, draft
            $table->timestamps();
            $table->softDeletes();
        });

        // ── HOMEWORK ATTACHMENTS (files uploaded by teacher) ──────
        Schema::create('homework_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('homework_id');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type')->nullable();
            $table->integer('file_size')->default(0); // bytes
            $table->timestamps();
            $table->foreign('homework_id')->references('id')->on('homeworks')->onDelete('cascade');
        });

        // ── HOMEWORK SUBMISSIONS ──────────────────────────────────
        Schema::create('homework_submissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('homework_id');
            $table->uuid('student_id');         // FK to students
            $table->text('submission_text')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_type')->nullable();
            $table->integer('file_size')->default(0);
            $table->timestamp('submitted_at')->nullable();
            $table->boolean('is_late')->default(false);
            $table->integer('late_days')->default(0);
            $table->decimal('marks_obtained', 5, 2)->nullable();
            $table->decimal('final_marks', 5, 2)->nullable();    // after late penalty
            $table->decimal('late_penalty_applied', 5, 2)->default(0); // % deducted
            $table->string('grade')->nullable();
            $table->text('teacher_remarks')->nullable();
            $table->string('status')->default('submitted');       // submitted, graded, returned, resubmit
            $table->timestamp('graded_at')->nullable();
            $table->uuid('graded_by')->nullable();
            $table->timestamps();
            $table->unique(['homework_id', 'student_id']);
            $table->foreign('homework_id')->references('id')->on('homeworks')->onDelete('cascade');
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('homework_submissions');
        Schema::dropIfExists('homework_attachments');
        Schema::dropIfExists('homeworks');
        Schema::enableForeignKeyConstraints();
    }
};
