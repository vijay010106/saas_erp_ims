<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_promotions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignUuid('from_class_id')->constrained('classes');
            $table->foreignUuid('to_class_id')->constrained('classes');
            $table->foreignUuid('from_section_id')->constrained('sections');
            $table->foreignUuid('to_section_id')->constrained('sections');
            $table->foreignUuid('academic_year_id')->constrained('academic_years');
            $table->date('promotion_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_promotions');
    }
};
