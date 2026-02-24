<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('income_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->uuid('account_head_id')->index();
            $table->uuid('academic_year_id')->nullable()->index();
            $table->string('receipt_no', 30)->unique();
            $table->date('date')->index();
            $table->decimal('amount', 15, 2);
            $table->decimal('gst_rate', 5, 2)->default(0);
            $table->decimal('gst_amount', 15, 2)->default(0);
            // total_amount = amount + gst_amount (computed by app layer, stored for querying)
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->enum('payment_mode', ['cash', 'cheque', 'online', 'upi', 'bank_transfer'])->default('cash');
            $table->string('payer_name', 150)->nullable();
            $table->string('reference_number', 100)->nullable();
            $table->text('description')->nullable();
            $table->uuid('created_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['school_id', 'date']);
            $table->index(['school_id', 'account_head_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('income_records');
    }
};
