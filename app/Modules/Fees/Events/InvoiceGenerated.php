<?php

namespace App\Modules\Fees\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InvoiceGenerated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $student;
    public $invoiceId;
    public $amount;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(User $student, string $invoiceId, float $amount)
    {
        $this->student = $student;
        $this->invoiceId = $invoiceId;
        $this->amount = $amount;
    }
}
