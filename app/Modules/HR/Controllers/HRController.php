<?php

namespace App\Modules\HR\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\HR\Domain\Models\Staff;
use App\Modules\HR\Domain\Models\StaffAttendance;
use App\Modules\HR\Domain\Models\StaffLeave;
use App\Modules\HR\Domain\Models\StaffSalary;
use App\Modules\HR\Domain\Models\SalaryComponent;
use App\Modules\HR\Domain\Models\SalaryStructure;
use App\Modules\HR\Domain\Models\PerformanceReview;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HRController extends Controller
{
    // ─── STAFF PROFILES ───────────────────────────────────────────────────────

    public function staffIndex(Request $request)
    {
        $staff = Staff::query()
            ->when($request->department, fn($q) => $q->where('department', $request->department))
            ->when($request->status,     fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where(function($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('employee_id', 'like', "%{$request->search}%")
                  ->orWhere('designation', 'like', "%{$request->search}%");
            }))
            ->latest()->get();

        $departments = Staff::distinct()->pluck('department')->filter();

        $stats = [
            'total'      => $staff->count(),
            'active'     => $staff->where('status', 'active')->count(),
            'teaching'   => $staff->where('department', 'Teaching')->count(),
            'non_teaching' => $staff->where('department', '!=', 'Teaching')->count(),
        ];

        return view('modules.hr.staff.index', compact('staff', 'departments', 'stats'));
    }

    public function staffCreate()
    {
        return view('modules.hr.staff.create');
    }

    public function staffStore(Request $request)
    {
        $data = $request->validate([
            'first_name'              => 'required|string|max:100',
            'last_name'               => 'required|string|max:100',
            'email'                   => 'nullable|email|max:150',
            'phone'                   => 'nullable|string|max:20',
            'designation'             => 'required|string|max:100',
            'department'              => 'required|string|max:100',
            'qualification'           => 'nullable|string|max:200',
            'gender'                  => 'nullable|in:male,female,other',
            'date_of_birth'           => 'nullable|date',
            'joining_date'            => 'required|date',
            'employment_type'         => 'required|in:permanent,contract,part-time',
            'basic_salary'            => 'required|numeric|min:0',
            'bank_name'               => 'nullable|string',
            'bank_account_no'         => 'nullable|string',
            'ifsc_code'               => 'nullable|string',
            'pan_no'                  => 'nullable|string',
            'aadhar_no'               => 'nullable|string',
            'address'                 => 'nullable|string',
            'emergency_contact_name'  => 'nullable|string',
            'emergency_contact_phone' => 'nullable|string',
            'blood_group'             => 'nullable|string',
            'status'                  => 'required|in:active,inactive,resigned,terminated',
            'notes'                   => 'nullable|string',
            'photo'                   => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('staff/photos', 'public');
        }

        $data['school_id']  = session('school_id');
        $data['employee_id'] = 'EMP-' . strtoupper(Str::random(6));

        $staff = Staff::create($data);
        return redirect()->route('hr.staff.show', $staff->id)->with('success', 'Staff profile created successfully!');
    }

    public function staffShow($id)
    {
        $staff = Staff::with(['salaries', 'leaves', 'performanceReviews'])->findOrFail($id);

        // Attendance summary for current month
        $currentMonthAtt = StaffAttendance::where('staff_id', $id)
            ->whereMonth('date', now()->month)->whereYear('date', now()->year)->get();

        $attStats = [
            'present'  => $currentMonthAtt->where('status', 'present')->count(),
            'absent'   => $currentMonthAtt->where('status', 'absent')->count(),
            'half_day' => $currentMonthAtt->where('status', 'half-day')->count(),
            'on_leave' => $currentMonthAtt->where('status', 'on-leave')->count(),
        ];

        // Leave balance
        $leaveYear = now()->year;
        $approvedLeaves = StaffLeave::where('staff_id', $id)
            ->where('status', 'approved')
            ->whereYear('from_date', $leaveYear)->get();

        $leaveBalance = [
            'sick'    => 12 - $approvedLeaves->where('leave_type', 'sick')->sum('days'),
            'casual'  => 12 - $approvedLeaves->where('leave_type', 'casual')->sum('days'),
            'earned'  => 15 - $approvedLeaves->where('leave_type', 'earned')->sum('days'),
        ];

        $latestReview = PerformanceReview::where('staff_id', $id)->latest()->first();
        $salaryStructure = SalaryStructure::with('component')->where('staff_id', $id)->get();

        return view('modules.hr.staff.show', compact(
            'staff', 'attStats', 'leaveBalance', 'latestReview', 'salaryStructure'
        ));
    }

    public function staffEdit($id)
    {
        $staff = Staff::findOrFail($id);
        return view('modules.hr.staff.edit', compact('staff'));
    }

    public function staffUpdate(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);
        $data  = $request->validate([
            'first_name'              => 'required|string|max:100',
            'last_name'               => 'required|string|max:100',
            'email'                   => 'nullable|email',
            'phone'                   => 'nullable|string',
            'designation'             => 'required|string',
            'department'              => 'required|string',
            'qualification'           => 'nullable|string',
            'gender'                  => 'nullable|in:male,female,other',
            'date_of_birth'           => 'nullable|date',
            'joining_date'            => 'required|date',
            'employment_type'         => 'required|in:permanent,contract,part-time',
            'basic_salary'            => 'required|numeric',
            'bank_name'               => 'nullable|string',
            'bank_account_no'         => 'nullable|string',
            'ifsc_code'               => 'nullable|string',
            'pan_no'                  => 'nullable|string',
            'aadhar_no'               => 'nullable|string',
            'address'                 => 'nullable|string',
            'emergency_contact_name'  => 'nullable|string',
            'emergency_contact_phone' => 'nullable|string',
            'blood_group'             => 'nullable|string',
            'status'                  => 'required|in:active,inactive,resigned,terminated',
            'notes'                   => 'nullable|string',
            'photo'                   => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('staff/photos', 'public');
        }

        $staff->update($data);
        return redirect()->route('hr.staff.show', $id)->with('success', 'Staff profile updated!');
    }

    public function staffDestroy($id)
    {
        Staff::findOrFail($id)->delete();
        return redirect()->route('hr.staff.index')->with('success', 'Staff removed.');
    }

    // ─── SALARY STRUCTURE / COMPONENTS ───────────────────────────────────────

    public function salaryComponents()
    {
        $components = SalaryComponent::latest()->get();
        return view('modules.hr.salary.components', compact('components'));
    }

    public function storeComponent(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'type'          => 'required|in:earning,deduction',
            'is_percentage' => 'nullable|boolean',
            'value'         => 'required|numeric|min:0',
            'description'   => 'nullable|string',
        ]);
        $data['school_id']     = session('school_id');
        $data['is_percentage'] = $request->boolean('is_percentage');
        SalaryComponent::create($data);
        return back()->with('success', 'Salary component added.');
    }

    public function destroyComponent($id)
    {
        SalaryComponent::findOrFail($id)->delete();
        return back()->with('success', 'Component removed.');
    }

    public function staffSalaryStructure($staffId)
    {
        $staff      = Staff::findOrFail($staffId);
        $components = SalaryComponent::where('is_active', true)->get();
        $structure  = SalaryStructure::with('component')->where('staff_id', $staffId)->get();
        return view('modules.hr.salary.structure', compact('staff', 'components', 'structure'));
    }

    public function saveStructure(Request $request, $staffId)
    {
        $request->validate(['components' => 'required|array']);
        // Clear existing and re-save
        SalaryStructure::where('staff_id', $staffId)->delete();
        foreach ($request->components as $componentId => $amount) {
            if ($amount > 0) {
                SalaryStructure::create([
                    'school_id'    => session('school_id'),
                    'staff_id'     => $staffId,
                    'component_id' => $componentId,
                    'amount'       => $amount,
                ]);
            }
        }
        return back()->with('success', 'Salary structure saved for ' . Staff::find($staffId)->full_name);
    }

    // ─── PAYROLL ──────────────────────────────────────────────────────────────

    public function payroll(Request $request)
    {
        $month  = $request->month  ?? now()->month;
        $year   = $request->year   ?? now()->year;

        $payrolls = StaffSalary::with('staff')
            ->where('month', $month)->where('year', $year)->get();

        $allStaff = Staff::where('status', 'active')->get();
        $processed = $payrolls->pluck('staff_id')->toArray();
        $pending   = $allStaff->filter(fn($s) => !in_array($s->id, $processed));

        $stats = [
            'total_payable' => $payrolls->sum('net_salary'),
            'paid'          => $payrolls->where('status', 'paid')->count(),
            'pending'       => $payrolls->where('status', 'pending')->count(),
            'total_staff'   => $allStaff->count(),
        ];

        return view('modules.hr.salary.payroll', compact('payrolls', 'month', 'year', 'pending', 'stats'));
    }

    public function generatePayroll(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year  ?? now()->year;
        $staff = Staff::where('status', 'active')->get();
        $generated = 0;

        foreach ($staff as $s) {
            if (StaffSalary::where('staff_id', $s->id)->where('month', $month)->where('year', $year)->exists()) {
                continue; // Skip already generated
            }

            // Count attendance
            $attDays = StaffAttendance::where('staff_id', $s->id)
                ->whereMonth('date', $month)->whereYear('date', $year)->count();
            $presentDays = StaffAttendance::where('staff_id', $s->id)
                ->whereMonth('date', $month)->whereYear('date', $year)
                ->whereIn('status', ['present', 'on-leave'])->count();

            // Calculate components
            $structure = SalaryStructure::with('component')->where('staff_id', $s->id)->get();
            $earnings   = $s->basic_salary;
            $deductions = 0;

            foreach ($structure as $str) {
                if ($str->component->type === 'earning') {
                    $earnings += $str->component->is_percentage
                        ? ($s->basic_salary * $str->amount / 100)
                        : $str->amount;
                } else {
                    $deductions += $str->component->is_percentage
                        ? ($s->basic_salary * $str->amount / 100)
                        : $str->amount;
                }
            }

            $leaveDays = StaffLeave::where('staff_id', $s->id)
                ->where('status', 'approved')
                ->whereMonth('from_date', $month)->whereYear('from_date', $year)->sum('days');

            StaffSalary::create([
                'school_id'        => session('school_id'),
                'staff_id'         => $s->id,
                'month'            => $month,
                'year'             => $year,
                'basic_salary'     => $s->basic_salary,
                'total_earnings'   => $earnings,
                'total_deductions' => $deductions,
                'net_salary'       => max(0, $earnings - $deductions),
                'working_days'     => $attDays,
                'present_days'     => $presentDays,
                'absent_days'      => $attDays - $presentDays,
                'leave_days'       => $leaveDays,
                'status'           => 'pending',
            ]);
            $generated++;
        }

        return back()->with('success', "Payroll generated for {$generated} staff members!");
    }

    public function markPaid(Request $request, $payrollId)
    {
        $payroll = StaffSalary::findOrFail($payrollId);
        $payroll->update([
            'status'         => 'paid',
            'payment_date'   => $request->payment_date ?? today(),
            'payment_mode'   => $request->payment_mode ?? 'bank',
            'transaction_id' => $request->transaction_id,
            'remarks'        => $request->remarks,
        ]);
        return back()->with('success', 'Payment recorded for ' . $payroll->staff->full_name);
    }

    public function payslip($payrollId)
    {
        $payroll = StaffSalary::with(['staff.salaryStructures.component'])->findOrFail($payrollId);
        return view('modules.hr.salary.payslip', compact('payroll'));
    }

    // ─── STAFF ATTENDANCE ─────────────────────────────────────────────────────

    public function attendance(Request $request)
    {
        $date   = $request->date ? \Carbon\Carbon::parse($request->date) : now();
        $staff  = Staff::where('status', 'active')->get();

        $existing = StaffAttendance::where('date', $date->format('Y-m-d'))->pluck('status', 'staff_id');

        // Monthly stats
        $monthStats = StaffAttendance::where(function($q) use ($date) {
                $q->whereMonth('date', $date->month)->whereYear('date', $date->year);
            })
            ->selectRaw('staff_id, status, COUNT(*) as count')
            ->groupBy('staff_id', 'status')->get();

        return view('modules.hr.attendance', compact('staff', 'existing', 'date', 'monthStats'));
    }

    public function saveAttendance(Request $request)
    {
        $request->validate([
            'date'       => 'required|date',
            'attendance' => 'required|array',
        ]);

        foreach ($request->attendance as $staffId => $status) {
            StaffAttendance::updateOrCreate(
                ['staff_id' => $staffId, 'date' => $request->date],
                [
                    'school_id' => session('school_id'),
                    'status'    => $status,
                    'check_in'  => $request->check_in[$staffId] ?? null,
                    'check_out' => $request->check_out[$staffId] ?? null,
                ]
            );
        }

        return back()->with('success', 'Attendance saved for ' . $request->date);
    }

    // ─── LEAVE MANAGEMENT ─────────────────────────────────────────────────────

    public function leaves(Request $request)
    {
        $leaves = StaffLeave::with('staff')
            ->when($request->status,     fn($q) => $q->where('status', $request->status))
            ->when($request->leave_type, fn($q) => $q->where('leave_type', $request->leave_type))
            ->latest()->get();

        $stats = [
            'pending'  => $leaves->where('status', 'pending')->count(),
            'approved' => $leaves->where('status', 'approved')->count(),
            'rejected' => $leaves->where('status', 'rejected')->count(),
        ];

        $allStaff = Staff::where('status', 'active')->get();

        return view('modules.hr.leaves', compact('leaves', 'stats', 'allStaff'));
    }

    public function applyLeave(Request $request)
    {
        $data = $request->validate([
            'staff_id'   => 'required|uuid|exists:staff,id',
            'leave_type' => 'required|in:sick,casual,earned,maternity,paternity,other',
            'from_date'  => 'required|date',
            'to_date'    => 'required|date|after_or_equal:from_date',
            'reason'     => 'required|string',
            'half_day'   => 'nullable|in:first-half,second-half',
        ]);

        $from = \Carbon\Carbon::parse($data['from_date']);
        $to   = \Carbon\Carbon::parse($data['to_date']);
        $data['days']      = $from->diffInDays($to) + 1;
        $data['school_id'] = session('school_id');
        $data['status']    = 'pending';

        StaffLeave::create($data);
        return back()->with('success', 'Leave application submitted.');
    }

    public function approveLeave($id)
    {
        $leave = StaffLeave::findOrFail($id);
        $leave->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        return back()->with('success', 'Leave approved for ' . $leave->staff->full_name);
    }

    public function rejectLeave(Request $request, $id)
    {
        $leave = StaffLeave::findOrFail($id);
        $leave->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->reason,
            'approved_by'      => auth()->id(),
        ]);
        return back()->with('success', 'Leave rejected.');
    }

    // ─── PERFORMANCE REVIEWS ──────────────────────────────────────────────────

    public function performance(Request $request)
    {
        $reviews = PerformanceReview::with('staff')
            ->when($request->year, fn($q) => $q->where('year', $request->year))
            ->latest()->get();

        $allStaff = Staff::where('status', 'active')->get();
        $years    = range(date('Y'), date('Y') - 5);

        return view('modules.hr.performance', compact('reviews', 'allStaff', 'years'));
    }

    public function storeReview(Request $request)
    {
        $data = $request->validate([
            'staff_id'            => 'required|uuid|exists:staff,id',
            'review_period'       => 'required|string',
            'year'                => 'required|integer',
            'punctuality'         => 'required|numeric|min:0|max:10',
            'subject_knowledge'   => 'required|numeric|min:0|max:10',
            'communication'       => 'required|numeric|min:0|max:10',
            'discipline'          => 'required|numeric|min:0|max:10',
            'teamwork'            => 'required|numeric|min:0|max:10',
            'strengths'           => 'nullable|string',
            'areas_of_improvement'=> 'nullable|string',
            'comments'            => 'nullable|string',
        ]);

        $avg = ($data['punctuality'] + $data['subject_knowledge'] + $data['communication'] + $data['discipline'] + $data['teamwork']) / 5;
        $data['overall_rating'] = round($avg, 1);
        $data['rating_grade']   = PerformanceReview::calculateGrade($avg);
        $data['school_id']      = session('school_id');
        $data['reviewed_by']    = auth()->id();
        $data['status']         = 'submitted';

        PerformanceReview::create($data);
        return back()->with('success', 'Performance review submitted!');
    }

    public function destroyReview($id)
    {
        PerformanceReview::findOrFail($id)->delete();
        return back()->with('success', 'Review deleted.');
    }
}
