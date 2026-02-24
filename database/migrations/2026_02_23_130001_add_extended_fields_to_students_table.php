<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // UDISE & Category
            $table->string('udise_code')->nullable()->after('adhaar_no');
            $table->string('disability')->nullable()->after('udise_code');

            // Previous School
            $table->string('prev_school_name')->nullable()->after('disability');
            $table->string('prev_school_class')->nullable()->after('prev_school_name');
            $table->string('tc_number')->nullable()->after('prev_school_class');
            $table->date('tc_date')->nullable()->after('tc_number');

            // Medical Info
            $table->string('medical_condition')->nullable()->after('tc_date');
            $table->string('allergies')->nullable()->after('medical_condition');
            $table->string('doctor_name')->nullable()->after('allergies');
            $table->string('doctor_phone')->nullable()->after('doctor_name');

            // Additional
            $table->string('nationality')->default('Indian')->after('doctor_phone');
            $table->string('mother_tongue')->nullable()->after('nationality');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'udise_code', 'disability',
                'prev_school_name', 'prev_school_class', 'tc_number', 'tc_date',
                'medical_condition', 'allergies', 'doctor_name', 'doctor_phone',
                'nationality', 'mother_tongue'
            ]);
        });
    }
};
