<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // Drop if exist (re-runnable)
        Schema::dropIfExists('performance_reviews');
        Schema::dropIfExists('staff_leaves');
        Schema::dropIfExists('staff_attendances');
        Schema::dropIfExists('salary_structures');
        Schema::dropIfExists('salary_components');
        Schema::dropIfExists('staff_salaries');
        Schema::dropIfExists('staff');

        // ── STAFF TABLE ───────────────────────────────────────────
        Schema::create('staff', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('employee_id')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->string('designation');
            $table->string('department');
            $table->string('qualification')->nullable();
            $table->string('gender')->nullable();           // male, female, other
            $table->date('date_of_birth')->nullable();
            $table->date('joining_date');
            $table->date('leaving_date')->nullable();
            $table->string('employment_type')->default('permanent'); // permanent, contract, part-time
            $table->decimal('basic_salary', 10, 2)->default(0);
            $table->string('bank_name')->nullable();
            $table->string('bank_account_no')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('pan_no')->nullable();
            $table->string('aadhar_no')->nullable();
            $table->string('address')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('status')->default('active');    // active, inactive, resigned, terminated
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ── SALARY COMPONENTS ─────────────────────────────────────
        Schema::create('salary_components', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->string('name');                         // HRA, DA, PF, TDS...
            $table->string('type');                         // earning, deduction
            $table->boolean('is_percentage')->default(false);
            $table->decimal('value', 8, 2)->default(0);    // amount or % of basic
            $table->boolean('is_fixed')->default(true);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ── SALARY STRUCTURES (per staff) ─────────────────────────
        Schema::create('salary_structures', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('staff_id');
            $table->uuid('component_id');
            $table->decimal('amount', 10, 2);
            $table->timestamps();
            $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
            $table->foreign('component_id')->references('id')->on('salary_components')->onDelete('cascade');
        });

        // ── PAYROLL / STAFF SALARIES ──────────────────────────────
        Schema::create('staff_salaries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('staff_id');
            $table->integer('month');                       // 1-12
            $table->integer('year');
            $table->decimal('basic_salary', 10, 2);
            $table->decimal('total_earnings', 10, 2)->default(0);
            $table->decimal('total_deductions', 10, 2)->default(0);
            $table->decimal('net_salary', 10, 2);
            $table->integer('working_days')->default(0);
            $table->integer('present_days')->default(0);
            $table->integer('absent_days')->default(0);
            $table->integer('leave_days')->default(0);
            $table->string('status')->default('pending');   // pending, paid, hold
            $table->date('payment_date')->nullable();
            $table->string('payment_mode')->nullable();     // cash, bank, upi
            $table->string('transaction_id')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
        });

        // ── STAFF ATTENDANCE ──────────────────────────────────────
        Schema::create('staff_attendances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('staff_id');
            $table->date('date');
            $table->string('status');                       // present, absent, half-day, holiday, on-leave
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->string('in_ip')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->unique(['staff_id', 'date']);
            $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
        });

        // ── STAFF LEAVE REQUESTS ──────────────────────────────────
        Schema::create('staff_leaves', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('staff_id');
            $table->string('leave_type');                   // sick, casual, earn, maternity, paternity
            $table->date('from_date');
            $table->date('to_date');
            $table->integer('days')->default(1);
            $table->string('half_day')->nullable();         // first-half, second-half
            $table->text('reason');
            $table->string('status')->default('pending');   // pending, approved, rejected, cancelled
            $table->uuid('approved_by')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
        });

        // ── PERFORMANCE REVIEWS ───────────────────────────────────
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('staff_id');
            $table->uuid('reviewed_by')->nullable();
            $table->string('review_period');                // Q1 2024, Annual 2024-25
            $table->integer('year');
            $table->decimal('punctuality', 3, 1)->default(0);       // 0-10
            $table->decimal('subject_knowledge', 3, 1)->default(0); // 0-10
            $table->decimal('communication', 3, 1)->default(0);
            $table->decimal('discipline', 3, 1)->default(0);
            $table->decimal('teamwork', 3, 1)->default(0);
            $table->decimal('overall_rating', 3, 1)->default(0);    // auto-calculated avg
            $table->string('rating_grade')->nullable();              // A, B, C, D, F
            $table->text('strengths')->nullable();
            $table->text('areas_of_improvement')->nullable();
            $table->text('comments')->nullable();
            $table->string('status')->default('draft');     // draft, submitted, acknowledged
            $table->timestamps();
            $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('performance_reviews');
        Schema::dropIfExists('staff_leaves');
        Schema::dropIfExists('staff_attendances');
        Schema::dropIfExists('salary_structures');
        Schema::dropIfExists('salary_components');
        Schema::dropIfExists('staff_salaries');
        Schema::dropIfExists('staff');
        Schema::enableForeignKeyConstraints();
    }
};
