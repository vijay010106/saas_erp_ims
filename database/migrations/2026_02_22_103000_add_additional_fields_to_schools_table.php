<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('board')->nullable()->after('name')->comment('CBSE, ICSE, State Board');
            $table->string('gst_number')->nullable()->after('udise_code');
            $table->string('logo')->nullable()->after('gst_number');
            
            // Updating enum values requires a different approach in Laravel depending on DB engine.
            // A safer approach is to modify the column using raw statements or DB::statement 
            // if we need to expand an enum. 
            // For now, if 'status' enum needs modifying across databases, it's safer to use DB facade or change the type.
        });

        // Best effort to safely alter the enum if we are using MySQL
        // If it's a new system we might just assume it's MySQL and use raw queries or Doctrine.
        // Assuming Doctrine is installed:
        // $table->enum('status', ['active', 'suspended', 'trial', 'expired', 'blacklisted'])->default('trial')->change();
        // Since we don't know if doctrine/dbal is installed, we can rely on DB raw statement for MySQL.
        if (config('database.default') === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE schools MODIFY COLUMN status ENUM('trial', 'active', 'inactive', 'suspended', 'expired', 'blacklisted') DEFAULT 'trial'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['board', 'gst_number', 'logo']);
        });

        if (config('database.default') === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE schools MODIFY COLUMN status ENUM('trial', 'active', 'inactive', 'suspended') DEFAULT 'trial'");
        }
    }
};
