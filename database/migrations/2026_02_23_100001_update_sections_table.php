<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->uuid('teacher_id')->nullable()->after('class_id')->index(); // Class Teacher
            $table->integer('capacity')->default(0)->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn(['teacher_id', 'capacity']);
        });
    }
};
