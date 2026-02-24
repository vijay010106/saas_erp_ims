<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // ── ENHANCE LOGIN ACTIVITIES (add missing columns) ─────────────────
        Schema::table('login_activities', function (Blueprint $table) {
            if (!Schema::hasColumn('login_activities', 'school_id')) {
                $table->uuid('school_id')->nullable()->after('user_id')->index();
            }
            if (!Schema::hasColumn('login_activities', 'status')) {
                $table->string('status')->default('success')->after('login_at'); // success, failed, blocked
            }
            if (!Schema::hasColumn('login_activities', 'logout_at')) {
                $table->timestamp('logout_at')->nullable()->after('login_at');
            }
            if (!Schema::hasColumn('login_activities', 'location')) {
                $table->string('location')->nullable()->after('ip_address'); // City, Country
            }
            if (!Schema::hasColumn('login_activities', 'device_type')) {
                $table->string('device_type')->nullable()->after('user_agent'); // desktop, mobile, tablet
            }
            if (!Schema::hasColumn('login_activities', 'browser')) {
                $table->string('browser')->nullable()->after('device_type');
            }
            if (!Schema::hasColumn('login_activities', 'os')) {
                $table->string('os')->nullable()->after('browser');
            }
            if (!Schema::hasColumn('login_activities', 'failure_reason')) {
                $table->string('failure_reason')->nullable()->after('status');
            }
        });

        // ── TWO-FACTOR AUTH ────────────────────────────────────────────────
        Schema::create('two_factor_auth', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->unique()->index();
            $table->boolean('is_enabled')->default(false);
            $table->string('secret')->nullable();                  // TOTP secret (base32)
            $table->text('backup_codes')->nullable();              // JSON array of backup codes
            $table->timestamp('enabled_at')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->string('method')->default('totp');             // totp, email, sms
            $table->timestamps();
        });

        // ── IP RESTRICTIONS ────────────────────────────────────────────────
        Schema::create('ip_restrictions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->string('ip_address', 45);                     // IPv4 or IPv6
            $table->string('cidr', 50)->nullable();               // e.g. 192.168.1.0/24
            $table->string('rule_type')->default('whitelist');    // whitelist, blacklist
            $table->string('label')->nullable();                  // e.g. "Office Network"
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->unique(['school_id', 'ip_address', 'rule_type'], 'uniq_school_ip_rule');
        });

        // ── SECURITY SETTINGS PER SCHOOL ──────────────────────────────────
        Schema::create('school_security_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->unique()->index();
            $table->boolean('enable_2fa_mandatory')->default(false);
            $table->boolean('enable_ip_restriction')->default(false);
            $table->boolean('log_all_requests')->default(true);
            $table->integer('session_lifetime_minutes')->default(120);
            $table->integer('max_login_attempts')->default(5);
            $table->integer('lockout_duration_minutes')->default(15);
            $table->boolean('notify_on_new_login')->default(true);
            $table->boolean('notify_on_failed_login')->default(true);
            $table->string('password_policy')->default('medium'); // low, medium, strong
            $table->boolean('force_password_change')->default(false);
            $table->integer('password_change_days')->default(90);
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('school_security_settings');
        Schema::dropIfExists('ip_restrictions');
        Schema::dropIfExists('two_factor_auth');
        Schema::enableForeignKeyConstraints();
    }
};
