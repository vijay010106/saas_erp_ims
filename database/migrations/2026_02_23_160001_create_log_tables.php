<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('communication_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('user_id'); // Sender
            $table->string('recipient_phone')->nullable();
            $table->string('recipient_email')->nullable();
            $table->enum('type', ['sms', 'email', 'whatsapp', 'push']);
            $table->text('message');
            $table->string('status')->default('sent'); // sent, failed, delivered
            $table->string('provider')->nullable();
            $table->string('provider_id')->nullable();
            $table->timestamps();
        });

        Schema::create('school_activity_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('user_id')->nullable();
            $table->string('module');
            $table->string('action'); // created, updated, deleted, login, logout
            $table->string('description');
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('properties')->nullable(); // changed values
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_activity_logs');
        Schema::dropIfExists('communication_logs');
    }
};
