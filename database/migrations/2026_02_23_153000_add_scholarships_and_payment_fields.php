<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Scholarships / Discounts
        Schema::create('scholarships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->string('name');
            $table->enum('type', ['fixed', 'percentage'])->default('percentage');
            $table->decimal('value', 10, 2);  // amount or %
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Scholarship applied to a student's fee allocation
        Schema::table('fee_allocations', function (Blueprint $table) {
            $table->foreignUuid('scholarship_id')->nullable()->after('discount_amount')->constrained('scholarships')->nullOnDelete();
            $table->uuid('class_id')->nullable()->after('scholarship_id');
            $table->uuid('section_id')->nullable()->after('class_id');
            $table->string('installment_label')->nullable()->after('section_id'); // e.g. "Term 1"
        });

        // Add extra fields to fee_payments
        Schema::table('fee_payments', function (Blueprint $table) {
            $table->string('payment_mode')->default('cash')->change();
            $table->string('cheque_number')->nullable()->after('payment_mode');
            $table->string('bank_name')->nullable()->after('cheque_number');
            $table->string('transaction_reference')->nullable()->after('bank_name');
            $table->decimal('fine_amount', 10, 2)->default(0)->after('amount');
            $table->decimal('gst_amount', 10, 2)->default(0)->after('fine_amount');
            $table->decimal('total_amount', 10, 2)->storedAs('amount + fine_amount + gst_amount')->after('gst_amount');
            $table->uuid('collected_by')->nullable()->after('note');
        });
    }

    public function down(): void
    {
        Schema::table('fee_payments', function (Blueprint $table) {
            $table->dropColumn(['cheque_number','bank_name','transaction_reference','fine_amount','gst_amount','total_amount','collected_by']);
        });
        Schema::table('fee_allocations', function (Blueprint $table) {
            $table->dropForeign(['scholarship_id']);
            $table->dropColumn(['scholarship_id','class_id','section_id','installment_label']);
        });
        Schema::dropIfExists('scholarships');
    }
};
