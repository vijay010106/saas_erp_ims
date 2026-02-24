<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            if (!Schema::hasColumn('sections', 'teacher_id')) {
                $table->uuid('teacher_id')->nullable()->index()->after('class_id');
            }
            if (!Schema::hasColumn('sections', 'capacity')) {
                $table->integer('capacity')->default(40)->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn(['teacher_id', 'capacity']);
        });
    }
};
