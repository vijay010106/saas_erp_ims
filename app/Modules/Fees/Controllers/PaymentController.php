<?php

namespace App\Modules\Fees\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Fees\Services\PaymentService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    use ApiResponse;

    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function index(Request $request)
    {
        $payments = $this->paymentService->getAll();

        if ($request->expectsJson()) {
            return $this->successResponse($payments, 'Payments fetched successfully');
        }

        return view('modules.fees.collection.index', compact('payments'));
    }

    public function collect(Request $request)
    {
        $request->validate([
            'fee_allocation_id' => 'required|exists:fee_allocations,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_mode' => 'required|string',
            'payment_date' => 'required|date',
        ]);

        $payment = $this->paymentService->collectFee($request->fee_allocation_id, $request->all());

        if ($request->expectsJson()) {
            return $this->successResponse($payment, 'Payment recorded successfully');
        }

        return redirect()->back()->with('success', 'Payment recorded successfully');
    }
}
