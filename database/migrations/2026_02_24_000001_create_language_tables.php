<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add preferred_language column to users table
        if (!Schema::hasColumn('users', 'preferred_language')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('preferred_language', 10)->default('en')->after('remember_token');
            });
        }

        // Custom UI label translations (per-school override table)
        Schema::create('language_translations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->nullable()->index();
            $table->string('locale', 10)->index();         // e.g. 'hi', 'mr'
            $table->string('key');                          // Laravel trans key, e.g. "Students"
            $table->text('value');                          // Translated value
            $table->boolean('is_custom')->default(true);    // true = school override
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->unique(['school_id', 'locale', 'key'], 'uniq_school_locale_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('language_translations');
        if (Schema::hasColumn('users', 'preferred_language')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('preferred_language');
            });
        }
    }
};
