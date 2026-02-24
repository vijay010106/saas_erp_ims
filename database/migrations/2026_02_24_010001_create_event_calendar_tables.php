<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // ── EVENTS & HOLIDAYS ────────────────────────────────────────
        Schema::create('school_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('event_type')->default('event');
            // Types: event, holiday, exam, meeting, sports, cultural, competition, trip, other
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('location')->nullable();
            $table->string('color', 20)->default('#3D5EE1');  // calendar display color
            $table->boolean('is_holiday')->default(false);     // appears in holiday list
            $table->boolean('is_public')->default(true);       // visible on notice board
            $table->boolean('whole_day')->default(false);
            $table->string('recurring')->default('none');      // none, weekly, monthly, yearly
            $table->integer('academic_year')->nullable();      // e.g. 2025
            $table->string('target_audience')->default('all'); // all, students, staff, parents
            $table->string('status')->default('upcoming');     // upcoming, ongoing, completed, cancelled
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ── EVENT PHOTO GALLERY ──────────────────────────────────────
        Schema::create('event_photos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('event_id')->nullable();
            $table->string('album_name')->nullable();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type')->nullable();
            $table->integer('file_size')->default(0);
            $table->string('caption')->nullable();
            $table->boolean('is_cover')->default(false);
            $table->integer('sort_order')->default(0);
            $table->uuid('uploaded_by')->nullable();
            $table->timestamps();
            $table->foreign('event_id')->references('id')->on('school_events')->onDelete('set null');
        });

        // ── PUBLIC NOTICE BOARD ──────────────────────────────────────
        Schema::create('notices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->string('title');
            $table->text('content');
            $table->string('category')->default('general');
            // Categories: general, academic, exam, fee, holiday, urgent, circular
            $table->string('priority')->default('normal');    // normal, high, urgent
            $table->date('published_at');
            $table->date('expires_at')->nullable();
            $table->string('target_audience')->default('all');
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_public')->default(true);
            $table->string('attachment_path')->nullable();
            $table->string('attachment_name')->nullable();
            $table->integer('views')->default(0);
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('notices');
        Schema::dropIfExists('event_photos');
        Schema::dropIfExists('school_events');
        Schema::enableForeignKeyConstraints();
    }
};
