<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Modules\SuperAdmin\Repositories\InvoiceRepository;
use App\Modules\SuperAdmin\Services\BillingService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    protected InvoiceRepository $invoiceRepo;
    protected BillingService $billingService;

    public function __construct(InvoiceRepository $invoiceRepo, BillingService $billingService)
    {
        $this->invoiceRepo = $invoiceRepo;
        $this->billingService = $billingService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);
        $invoices = $this->invoiceRepo->getAllPaginated($filters, 15);
        
        return view('superadmin.invoices.index', compact('invoices', 'filters'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['school', 'subscription.plan', 'coupon']);
        return view('superadmin.invoices.show', compact('invoice'));
    }

    /**
     * Mark a manual invoice as paid.
     */
    public function markAsPaid(Request $request, Invoice $invoice)
    {
        $request->validate(['transaction_id' => 'nullable|string']);
        
        if ($invoice->isPaid()) {
            return redirect()->back()->with('error', 'Invoice is already paid.');
        }

        $this->billingService->markInvoicePaid($invoice, $request->transaction_id);

        return redirect()->route('superadmin.invoices.show', $invoice->id)
                         ->with('success', 'Invoice marked as paid successfully.');
    }
    
    /**
     * Download Invoice PDF (Placeholder for future PDF library like dompdf)
     */
    public function download(Invoice $invoice)
    {
        $invoice->load(['school', 'subscription.plan', 'coupon']);
        
        // return PDF::loadView('superadmin.invoices.pdf', compact('invoice'))->download("invoice-{$invoice->invoice_number}.pdf");
        return redirect()->back()->with('success', 'PDF Download functionality will be implemented here.');
    }
}
