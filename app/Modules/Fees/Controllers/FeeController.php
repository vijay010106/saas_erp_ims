<?php

namespace App\Modules\Fees\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FeeAllocation;
use App\Models\FeeMaster;
use App\Models\FeeGroup;
use App\Models\FeeType;
use App\Models\FeePayment;
use App\Models\Scholarship;
use App\Models\Student;
use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Modules\Academics\Domain\Models\SchoolClass;
use App\Modules\Academics\Domain\Models\Section;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FeeController extends Controller
{
    use ApiResponse;

    // ─────────────────────────────────────────────────────────────
    //  FEE STRUCTURE (Masters)
    // ─────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $feeMasters = FeeMaster::with(['feeGroup', 'feeType', 'academicYear'])
            ->latest()->get();
        $feeGroups   = FeeGroup::all();
        $feeTypes    = FeeType::all();
        $academicYears = AcademicYear::orderByDesc('is_active')->get();
        return view('modules.fees.master.index', compact('feeMasters', 'feeGroups', 'feeTypes', 'academicYears'));
    }

    public function storeMaster(Request $request)
    {
        $data = $request->validate([
            'fee_group_id'     => 'required|uuid|exists:fee_groups,id',
            'fee_type_id'      => 'required|uuid|exists:fee_types,id',
            'academic_year_id' => 'required|uuid|exists:academic_years,id',
            'amount'           => 'required|numeric|min:0',
            'due_date'         => 'nullable|date',
            'fine_type'        => 'required|in:none,fixed,percentage',
            'fine_amount'      => 'nullable|numeric|min:0',
            'fine_grace_period' => 'nullable|integer|min:0',
        ]);
        $data['school_id'] = session('school_id');
        FeeMaster::create($data);
        return back()->with('success', 'Fee structure created successfully.');
    }

    public function updateMaster(Request $request, string $id)
    {
        $master = FeeMaster::findOrFail($id);
        $data = $request->validate([
            'amount'           => 'required|numeric|min:0',
            'due_date'         => 'nullable|date',
            'fine_type'        => 'required|in:none,fixed,percentage',
            'fine_amount'      => 'nullable|numeric|min:0',
            'fine_grace_period' => 'nullable|integer|min:0',
        ]);
        $master->update($data);
        return back()->with('success', 'Fee structure updated.');
    }

    public function destroyMaster(string $id)
    {
        FeeMaster::findOrFail($id)->delete();
        return back()->with('success', 'Fee structure deleted.');
    }

    // ── FEE TYPES ────────────────────────────────────────────────
    public function feeTypes()
    {
        $types = FeeType::all();
        return view('modules.fees.types.index', compact('types'));
    }

    public function storeFeeType(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:100',
            'description'       => 'nullable|string',
            'is_gst_applicable' => 'boolean',
            'gst_percentage'    => 'nullable|numeric|min:0|max:100',
        ]);
        $data['school_id']        = session('school_id');
        $data['is_gst_applicable'] = $request->boolean('is_gst_applicable');
        FeeType::create($data);
        return back()->with('success', 'Fee type created.');
    }

    public function destroyFeeType(string $id)
    {
        FeeType::findOrFail($id)->delete();
        return back()->with('success', 'Fee type deleted.');
    }

    // ─────────────────────────────────────────────────────────────
    //  SCHOLARSHIP
    // ─────────────────────────────────────────────────────────────

    public function scholarships()
    {
        $scholarships = Scholarship::all();
        return view('modules.fees.scholarships.index', compact('scholarships'));
    }

    public function storeScholarship(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'type'        => 'required|in:fixed,percentage',
            'value'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);
        $data['school_id'] = session('school_id');
        Scholarship::create($data);
        return back()->with('success', 'Scholarship created.');
    }

    public function destroyScholarship(string $id)
    {
        Scholarship::findOrFail($id)->delete();
        return back()->with('success', 'Scholarship deleted.');
    }

    // ─────────────────────────────────────────────────────────────
    //  FEE ALLOCATION (Assign Fees to Students/Classes)
    // ─────────────────────────────────────────────────────────────

    public function createAllocation()
    {
        $feeMasters   = FeeMaster::with(['feeType','feeGroup'])->get();
        $classes      = SchoolClass::with('sections')->get();
        $students     = Student::where('status', 'active')->orderBy('first_name')->get();
        $scholarships = Scholarship::where('is_active', true)->get();
        return view('modules.fees.allocation.create', compact('feeMasters', 'classes', 'students', 'scholarships'));
    }

    public function storeAllocation(Request $request)
    {
        $request->validate([
            'fee_master_id'  => 'required|uuid|exists:fee_masters,id',
            'student_ids'    => 'required|array|min:1',
            'student_ids.*'  => 'uuid|exists:students,id',
            'scholarship_id' => 'nullable|uuid|exists:scholarships,id',
        ]);

        $master = FeeMaster::findOrFail($request->fee_master_id);
        $scholarship = $request->scholarship_id ? Scholarship::find($request->scholarship_id) : null;
        $count = 0;

        DB::transaction(function () use ($request, $master, $scholarship, &$count) {
            foreach ($request->student_ids as $studentId) {
                $discount = $scholarship ? $scholarship->calculateDiscount((float)$master->amount) : 0;
                FeeAllocation::updateOrCreate(
                    ['student_id' => $studentId, 'fee_master_id' => $master->id],
                    [
                        'school_id'        => session('school_id'),
                        'amount'           => $master->amount,
                        'discount_amount'  => $discount,
                        'paid_amount'      => 0,
                        'scholarship_id'   => $request->scholarship_id,
                        'class_id'         => Student::find($studentId)?->class_id,
                        'section_id'       => Student::find($studentId)?->section_id,
                        'installment_label' => $request->installment_label,
                        'status'           => 'pending',
                    ]
                );
                $count++;
            }
        });

        return redirect()->route('fees.structures.index')->with('success', "Fees assigned to {$count} student(s).");
    }

    // ─────────────────────────────────────────────────────────────
    //  COLLECTION (Payments)
    // ─────────────────────────────────────────────────────────────

    public function collection(Request $request)
    {
        $classes  = SchoolClass::with('sections')->get();
        $classId  = $request->class_id;
        $sectionId = $request->section_id;
        $search   = $request->search;

        $allocations = FeeAllocation::with(['student.schoolClass','student.section','feeMaster.feeType','feeMaster.feeGroup','payments'])
            ->when($classId,  fn($q) => $q->where('class_id', $classId))
            ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
            ->when($search, fn($q) => $q->whereHas('student', fn($sq) =>
                $sq->where('first_name', 'like', "%{$search}%")
                   ->orWhere('last_name', 'like', "%{$search}%")
                   ->orWhere('admission_number', 'like', "%{$search}%")))
            ->where('status', '!=', 'paid')
            ->latest()
            ->get();

        return view('modules.fees.collection.index', compact('allocations', 'classes', 'classId', 'sectionId', 'search'));
    }

    public function collectPayment(Request $request)
    {
        $data = $request->validate([
            'fee_allocation_id'   => 'required|uuid|exists:fee_allocations,id',
            'amount'              => 'required|numeric|min:1',
            'payment_mode'        => 'required|in:cash,cheque,online,upi,bank_transfer',
            'payment_date'        => 'required|date',
            'cheque_number'       => 'nullable|string',
            'bank_name'           => 'nullable|string',
            'transaction_reference' => 'nullable|string',
            'note'                => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {
            $allocation = FeeAllocation::findOrFail($data['fee_allocation_id']);
            $master     = $allocation->feeMaster;

            // Calculate late fine
            $fineAmount = 0;
            if ($master && $master->fine_type !== 'none' && $master->due_date) {
                $daysLate = max(0, now()->diffInDays(Carbon::parse($master->due_date), false) * -1 - (int)$master->fine_grace_period);
                if ($daysLate > 0) {
                    $fineAmount = $master->fine_type === 'fixed'
                        ? $master->fine_amount
                        : round($allocation->amount * $master->fine_amount / 100, 2);
                }
            }

            // GST calculation
            $gstAmount = 0;
            if ($master?->feeType?->is_gst_applicable) {
                $gstAmount = round($data['amount'] * $master->feeType->gst_percentage / 100, 2);
            }

            $receiptNumber = 'RCP-' . strtoupper(str_pad(rand(1, 99999), 6, '0', STR_PAD_LEFT));

            FeePayment::create([
                'school_id'             => session('school_id'),
                'fee_allocation_id'     => $data['fee_allocation_id'],
                'receipt_number'        => $receiptNumber,
                'amount'                => $data['amount'],
                'fine_amount'           => $fineAmount,
                'gst_amount'            => $gstAmount,
                'payment_mode'          => $data['payment_mode'],
                'payment_date'          => $data['payment_date'],
                'cheque_number'         => $data['cheque_number'],
                'bank_name'             => $data['bank_name'],
                'transaction_reference' => $data['transaction_reference'],
                'note'                  => $data['note'],
                'collected_by'          => auth()->id(),
            ]);

            $allocation->increment('paid_amount', $data['amount']);
            $netDue = $allocation->amount - $allocation->paid_amount - $allocation->discount_amount;
            if ($netDue <= 0) {
                $allocation->update(['status' => 'paid']);
            } else {
                $allocation->update(['status' => 'partial']);
            }
        });

        return back()->with('success', 'Payment collected and receipt generated.');
    }

    // Receipt view
    public function receipt(string $id)
    {
        $payment = FeePayment::with(['feeAllocation.student.schoolClass','feeAllocation.feeMaster.feeType'])->findOrFail($id);
        return view('modules.fees.collection.receipt', compact('payment'));
    }

    // ─────────────────────────────────────────────────────────────
    //  REPORTS
    // ─────────────────────────────────────────────────────────────

    public function pendingFees(Request $request)
    {
        $classes   = SchoolClass::with('sections')->get();
        $classId   = $request->class_id;
        $sectionId = $request->section_id;

        $allocations = FeeAllocation::with(['student.schoolClass','student.section','feeMaster.feeType'])
            ->whereIn('status', ['pending', 'partial'])
            ->when($classId,   fn($q) => $q->where('class_id', $classId))
            ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
            ->get();

        $totalPending = $allocations->sum(fn($a) => $a->amount - $a->paid_amount - $a->discount_amount);
        return view('modules.fees.reports.pending', compact('allocations', 'classes', 'classId', 'sectionId', 'totalPending'));
    }

    public function dailyCollection(Request $request)
    {
        $date     = $request->date ?? today()->format('Y-m-d');
        $payments = FeePayment::with(['feeAllocation.student.schoolClass','feeAllocation.feeMaster.feeType'])
            ->whereDate('payment_date', $date)
            ->latest()
            ->get();

        $summary = [
            'cash'          => $payments->where('payment_mode', 'cash')->sum('amount'),
            'cheque'        => $payments->where('payment_mode', 'cheque')->sum('amount'),
            'online'        => $payments->whereIn('payment_mode', ['online','upi','bank_transfer'])->sum('amount'),
            'total'         => $payments->sum('amount'),
            'total_fine'    => $payments->sum('fine_amount'),
            'total_gst'     => $payments->sum('gst_amount'),
        ];

        return view('modules.fees.reports.daily_collection', compact('payments', 'date', 'summary'));
    }

    public function defaultersList(Request $request)
    {
        $classes   = SchoolClass::with('sections')->get();
        $classId   = $request->class_id;
        $sectionId = $request->section_id;
        $minDays   = $request->min_days ?? 1;

        $allocations = FeeAllocation::with(['student.schoolClass','student.section','feeMaster'])
            ->whereIn('status', ['pending','partial'])
            ->whereHas('feeMaster', fn($q) => $q->whereNotNull('due_date')
                ->whereDate('due_date', '<', now()->subDays((int)$minDays - 1)))
            ->when($classId,   fn($q) => $q->where('class_id', $classId))
            ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
            ->get();

        return view('modules.fees.reports.defaulters', compact('allocations', 'classes', 'classId', 'sectionId', 'minDays'));
    }
}
