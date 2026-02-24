<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->string('employee_id')->unique();
            $table->string('designation');
            $table->string('department');
            $table->date('joining_date');
            $table->decimal('basic_salary', 15, 2);
            $table->string('pan_no')->nullable();
            $table->string('bank_account_no')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->enum('status', ['active', 'inactive', 'resigned', 'terminated'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('salary_components', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->string('name'); // Basic, HRA, DA, PF, TDS
            $table->enum('type', ['earning', 'deduction']);
            $table->boolean('is_fixed')->default(true);
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->timestamps();
        });

        Schema::create('staff_salaries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->foreignUuid('staff_id')->constrained('staff')->onDelete('cascade');
            $table->integer('month');
            $table->integer('year');
            $table->decimal('basic_salary', 15, 2);
            $table->decimal('total_earnings', 15, 2);
            $table->decimal('total_deductions', 15, 2);
            $table->decimal('net_salary', 15, 2);
            $table->enum('status', ['draft', 'generated', 'paid'])->default('draft');
            $table->date('payment_date')->nullable();
            $table->string('payment_mode')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_salaries');
        Schema::dropIfExists('salary_components');
        Schema::dropIfExists('staff');
    }
};
