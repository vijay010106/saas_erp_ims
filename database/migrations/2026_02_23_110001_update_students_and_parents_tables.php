<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('religion')->nullable()->after('gender');
            $table->string('category')->nullable()->after('religion'); // GEN, OBC, SC, ST
            $table->string('blood_group')->nullable()->after('category');
            $table->string('adhaar_no')->nullable()->after('blood_group');
            $table->string('emergency_contact')->nullable()->after('phone');
        });

        Schema::table('parents', function (Blueprint $table) {
            $table->string('father_name')->nullable()->after('school_id');
            $table->string('father_phone')->nullable()->after('father_name');
            $table->string('mother_name')->nullable()->after('father_phone');
            $table->string('mother_phone')->nullable()->after('mother_name');
            $table->string('father_occupation')->nullable()->after('mother_phone');
            $table->string('mother_occupation')->nullable()->after('father_occupation');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['religion', 'category', 'blood_group', 'adhaar_no', 'emergency_contact']);
        });

        Schema::table('parents', function (Blueprint $table) {
            $table->dropColumn(['father_name', 'father_phone', 'mother_name', 'mother_phone', 'father_occupation', 'mother_occupation']);
        });
    }
};
