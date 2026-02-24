<?php

namespace App\Modules\Fees\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Modules\Fees\Events\InvoiceGenerated;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class ProcessMonthlyInvoices implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $schoolId;
    public $month;

    /**
     * Create a new job instance.
     */
    public function __construct(int $schoolId, string $month)
    {
        $this->schoolId = $schoolId;
        $this->month = $month;
    }

    /**
     * Execute the job.
     * Generates massive amounts of invoices in the background without blocking the HTTP request.
     */
    public function handle(): void
    {
        Log::info("Starting batch invoice generation for School ID: {$this->schoolId} for {$this->month}");

        // Simulate fetching 5000 students for a school
        $students = User::where('school_id', $this->schoolId)->role('student')->cursor();

        foreach ($students as $student) {
            // Generate invoice logic here...
            $invoiceId = 'INV-' . strtoupper(uniqid());
            $amount = 1500.00; // Simulated fee derived from Fee Allocation Service

            // Fire an event that Listeners (like SendSmsBroadcast) can pick up
            event(new InvoiceGenerated($student, $invoiceId, $amount));
        }

        Log::info("Successfully finished generating invoices for School ID: {$this->schoolId}");
    }
}
