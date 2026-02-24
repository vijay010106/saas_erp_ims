<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fee_types', function (Blueprint $table) {
            $table->boolean('is_gst_applicable')->default(false)->after('description');
            $table->decimal('gst_percentage', 5, 2)->default(0.00)->after('is_gst_applicable');
        });

        Schema::table('fee_masters', function (Blueprint $table) {
            $table->enum('fine_type', ['none', 'fixed', 'percentage'])->default('none')->after('due_date');
            $table->decimal('fine_amount', 10, 2)->default(0.00)->after('fine_type');
            $table->integer('fine_grace_period')->default(0)->after('fine_amount'); // in days
        });
    }

    public function down(): void
    {
        Schema::table('fee_types', function (Blueprint $table) {
            $table->dropColumn(['is_gst_applicable', 'gst_percentage']);
        });

        Schema::table('fee_masters', function (Blueprint $table) {
            $table->dropColumn(['fine_type', 'fine_amount', 'fine_grace_period']);
        });
    }
};
