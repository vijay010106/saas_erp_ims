<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('school_id')->index();
            $table->date('entry_date')->index();
            $table->string('journal_no', 30);
            $table->uuid('account_head_id')->index();
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->string('narration', 500)->nullable();
            // Polymorphic reference — can link to income_records or expense_records
            $table->string('reference_type', 60)->nullable()->index();
            $table->uuid('reference_id')->nullable()->index();
            $table->timestamps();

            $table->index(['school_id', 'entry_date']);
            $table->index(['school_id', 'account_head_id']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ledger_entries');
    }
};
