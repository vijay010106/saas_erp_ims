<?php

namespace App\Modules\Fees\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Modules\Fees\DTOs\FeePaymentData;
use App\Modules\Fees\Services\PaymentService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    use ApiResponse;

    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Process a fee payment for a student.
     */
    public function store(Request $request): JsonResponse
    {
        // 1. Strict validation via DTO replaces random `$request->all()` array passing
        $data = FeePaymentData::from($request->all());

        try {
            // 2. Complex business logic abstracted entirely to the Service Layer
            // E.g., handling partial payments, calculating fines, generating receipt numbers
            $payment = $this->paymentService->collectFee($data->fee_allocation_id, $data->toArray());

            return $this->successResponse(
                data: $payment, 
                message: 'Fee payment processed successfully.',
                code: 201
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                code: 422,
                errorCode: 'PAYMENT_PROCESSING_FAILED'
            );
        }
    }

    /**
     * Retrieve payment history for a specific student.
     */
    public function getStudentHistory(string $studentId): JsonResponse
    {
        // Ideally this would return a strictly formatted PaymentCollection
        $history = $this->paymentService->getPaymentHistory($studentId);

        return $this->successResponse(
            data: $history,
            message: 'Student payment history retrieved successfully.'
        );
    }
}
