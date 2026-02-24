<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->foreignUuid('parent_id')->nullable()->constrained('parents')->onDelete('set null');
            $table->foreignUuid('class_id')->constrained('classes')->onDelete('restrict');
            $table->foreignUuid('section_id')->constrained('sections')->onDelete('restrict');
            $table->foreignUuid('academic_year_id')->constrained('academic_years')->onDelete('restrict');
            
            $table->string('admission_number')->unique();
            $table->string('roll_number')->nullable();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('dob');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->date('admission_date');
            $table->string('student_photo')->nullable();
            
            $table->enum('status', ['active', 'inactive', 'graduated', 'left'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
