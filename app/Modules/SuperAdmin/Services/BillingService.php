<?php

namespace App\Modules\SuperAdmin\Services;

use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\School;
use App\Modules\SuperAdmin\Repositories\CouponRepository;
use App\Modules\SuperAdmin\Repositories\InvoiceRepository;
use Exception;
use Illuminate\Support\Facades\DB;

class BillingService
{
    protected InvoiceRepository $invoiceRepo;
    protected CouponRepository $couponRepo;

    public function __construct(InvoiceRepository $invoiceRepo, CouponRepository $couponRepo)
    {
        $this->invoiceRepo = $invoiceRepo;
        $this->couponRepo = $couponRepo;
    }

    /**
     * Calculate GST amount based on subtotal.
     * Currently hardcoded to 18%, but should be pulled from a global config.
     */
    public function calculateGST(float $amount, float $rate = 18.0): float
    {
        return ($amount * $rate) / 100;
    }

    /**
     * Create an invoice for a school
     */
    public function generateInvoice(School $school, Plan $plan, ?string $couponCode = null, string $paymentGateway = 'manual'): Invoice
    {
        return DB::transaction(function () use ($school, $plan, $couponCode, $paymentGateway) {
            $subtotal = $plan->price;
            $discountAmount = 0.0;
            $couponId = null;

            if ($couponCode) {
                $coupon = $this->couponRepo->findByCode($couponCode);
                
                if ($coupon && $coupon->isValid()) {
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                    $couponId = $coupon->id;
                    
                    // Increment usage
                    $coupon->increment('used_count');
                } else {
                    throw new Exception("Invalid or expired coupon code.");
                }
            }

            $amountAfterDiscount = max(0, $subtotal - $discountAmount);
            $gstAmount = $this->calculateGST($amountAfterDiscount);
            $total = $amountAfterDiscount + $gstAmount;

            $invoiceData = [
                'invoice_number' => $this->invoiceRepo->generateInvoiceNumber(),
                'school_id' => $school->id,
                'coupon_id' => $couponId,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'gst_amount' => $gstAmount,
                'total' => $total,
                'payment_gateway' => $paymentGateway,
                'status' => 'unpaid',
            ];

            return $this->invoiceRepo->create($invoiceData);
        });
    }

    /**
     * Mark invoice as paid and active subscription.
     */
    public function markInvoicePaid(Invoice $invoice, string $transactionId = null): bool
    {
        return DB::transaction(function () use ($invoice, $transactionId) {
            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
                'transaction_id' => $transactionId
            ]);

            // Here we would potentially activate the subscription linked to the invoice
            if ($invoice->subscription_id) {
                $invoice->subscription()->update(['status' => 'active', 'start_date' => now()]);
            }
            
            return true;
        });
    }
}
