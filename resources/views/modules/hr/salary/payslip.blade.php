<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip — {{ $payroll->staff->full_name }} — {{ date('F', mktime(0,0,0,$payroll->month,1)) }} {{ $payroll->year }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; color: #111; font-size: 13px; }
        .payslip { width: 210mm; margin: 0 auto; background: white; padding: 15mm 12mm; box-shadow: 0 4px 20px rgba(0,0,0,.1); border: 1px solid #ddd; }
        .header { text-align: center; border-bottom: 3px solid #3D5EE1; padding-bottom: 10px; margin-bottom: 10px; }
        .company { font-size: 18px; font-weight: 800; color: #3D5EE1; }
        .payslip-title { font-size: 14px; font-weight: 700; letter-spacing: 2px; background: #3D5EE1; color: white; display: inline-block; padding: 3px 18px; margin-top: 6px; border-radius: 3px; }
        .emp-info { display: grid; grid-template-columns: 1fr 1fr; gap: 4px 20px; border: 1px solid #ddd; padding: 10px 12px; margin: 10px 0; border-radius: 4px; font-size: 12px; }
        .emp-info .row-item { padding: 3px 0; border-bottom: 1px dotted #eee; }
        .emp-info .row-item span:first-child { color: #666; font-weight: 600; width: 130px; display: inline-block; }
        table.earn-ded { width: 100%; border-collapse: collapse; margin: 10px 0; }
        table.earn-ded th { background: #3D5EE1; color: white; padding: 5px 8px; font-size: 12px; }
        table.earn-ded td { padding: 5px 8px; border: 1px solid #ddd; font-size: 12px; }
        table.earn-ded tfoot td { font-weight: 700; background: #eef0ff; }
        .net-box { background: linear-gradient(135deg,#3D5EE1,#6f42c1); color: white; text-align: center; padding: 12px; border-radius: 6px; margin: 10px 0; }
        .net-box .amount { font-size: 22px; font-weight: 800; }
        .footer { display: grid; grid-template-columns: 1fr 1fr; margin-top: 24px; gap: 20px; }
        .sig-line { border-top: 1px solid #333; margin-top: 30px; margin-bottom: 4px; }
        .sig-label { font-size: 11px; text-align: center; }
        .print-btn { text-align:center; margin-bottom:16px; }
        .print-btn button { background:#3D5EE1; color:white; border:none; padding:10px 28px; border-radius:6px; font-size:14px; cursor:pointer; }
        @media print {
            body { background: white; padding: 0; }
            .print-btn { display: none; }
            .payslip { box-shadow: none; }
        }
    </style>
</head>
<body>
<div class="print-btn"><button onclick="window.print()">🖨 Print Payslip</button></div>

<div class="payslip">
    <div class="header">
        <div class="company">{{ config('app.name', 'School ERP') }}</div>
        <div style="font-size:11px; color:#666">PAYSLIP for the month of {{ date('F Y', mktime(0,0,0,$payroll->month,1,$payroll->year)) }}</div>
        <div class="payslip-title">SALARY SLIP</div>
    </div>

    <div class="emp-info">
        <div class="row-item"><span>Employee Name</span>{{ $payroll->staff->full_name }}</div>
        <div class="row-item"><span>Employee ID</span>{{ $payroll->staff->employee_id }}</div>
        <div class="row-item"><span>Designation</span>{{ $payroll->staff->designation }}</div>
        <div class="row-item"><span>Department</span>{{ $payroll->staff->department }}</div>
        <div class="row-item"><span>Joining Date</span>{{ $payroll->staff->joining_date->format('d M Y') }}</div>
        <div class="row-item"><span>PAN No.</span>{{ $payroll->staff->pan_no ?? '—' }}</div>
        <div class="row-item"><span>Bank</span>{{ $payroll->staff->bank_name ?? '—' }}</div>
        <div class="row-item"><span>Account No.</span>{{ $payroll->staff->bank_account_no ?? '—' }}</div>
        <div class="row-item"><span>Pay Period</span>{{ date('F Y', mktime(0,0,0,$payroll->month,1,$payroll->year)) }}</div>
        <div class="row-item"><span>Payment Mode</span>{{ ucfirst($payroll->payment_mode ?? '—') }}</div>
    </div>

    {{-- ATTENDANCE SUMMARY --}}
    <table style="width:100%; border-collapse:collapse; margin-bottom:10px; font-size:12px;">
        <tr style="background:#f8f9fa">
            <th style="border:1px solid #ddd; padding:5px 8px; text-align:center">Working Days</th>
            <th style="border:1px solid #ddd; padding:5px 8px; text-align:center">Present</th>
            <th style="border:1px solid #ddd; padding:5px 8px; text-align:center">Absent</th>
            <th style="border:1px solid #ddd; padding:5px 8px; text-align:center">Leave</th>
        </tr>
        <tr>
            <td style="border:1px solid #ddd; padding:5px 8px; text-align:center; font-weight:700">{{ $payroll->working_days }}</td>
            <td style="border:1px solid #ddd; padding:5px 8px; text-align:center; color:#28a745; font-weight:700">{{ $payroll->present_days }}</td>
            <td style="border:1px solid #ddd; padding:5px 8px; text-align:center; color:#dc3545; font-weight:700">{{ $payroll->absent_days }}</td>
            <td style="border:1px solid #ddd; padding:5px 8px; text-align:center; color:#6f42c1; font-weight:700">{{ $payroll->leave_days }}</td>
        </tr>
    </table>

    {{-- EARNINGS & DEDUCTIONS --}}
    <table class="earn-ded">
        <thead>
            <tr>
                <th style="width:50%">Earnings</th>
                <th style="width:10%; text-align:right">Amount</th>
                <th style="width:40%">Deductions</th>
                <th style="text-align:right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @php
                $earnings   = collect();
                $deductions = collect();
                $earnings->push(['name'=>'Basic Salary','amount'=>$payroll->basic_salary]);
                foreach ($payroll->staff->salaryStructures as $ss) {
                    if (optional($ss->component)->type === 'earning') {
                        $earnings->push(['name'=>optional($ss->component)->name,'amount'=>$ss->amount]);
                    } else {
                        $deductions->push(['name'=>optional($ss->component)->name,'amount'=>$ss->amount]);
                    }
                }
                $maxRows = max($earnings->count(), $deductions->count());
            @endphp
            @for($i = 0; $i < $maxRows; $i++)
            <tr>
                <td>{{ optional($earnings->get($i))['name'] ?? '' }}</td>
                <td style="text-align:right">{{ isset($earnings[$i]) ? '₹'.number_format($earnings[$i]['amount'],0) : '' }}</td>
                <td>{{ optional($deductions->get($i))['name'] ?? '' }}</td>
                <td style="text-align:right; color:#dc3545">{{ isset($deductions[$i]) ? '₹'.number_format($deductions[$i]['amount'],0) : '' }}</td>
            </tr>
            @endfor
        </tbody>
        <tfoot>
            <tr>
                <td>Total Earnings</td>
                <td style="text-align:right; color:#28a745">₹{{ number_format($payroll->total_earnings, 0) }}</td>
                <td>Total Deductions</td>
                <td style="text-align:right; color:#dc3545">₹{{ number_format($payroll->total_deductions, 0) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="net-box">
        <div style="font-size:12px; opacity:.8; margin-bottom:2px">NET SALARY PAYABLE</div>
        <div class="amount">₹{{ number_format($payroll->net_salary, 0) }}</div>
        <div style="font-size:10px; opacity:.7; margin-top:2px">{{ $payroll->status === 'paid' ? '✅ PAID on '.$payroll->payment_date->format('d M Y') : '⏳ PENDING' }}</div>
    </div>

    <div style="font-size:10px; color:#888; border-top:1px solid #eee; padding-top:6px; text-align:center;">
        This is a computer-generated payslip and does not require a physical signature.
    </div>

    <div class="footer">
        <div>
            <div class="sig-line"></div>
            <div class="sig-label">Employee Signature</div>
        </div>
        <div>
            <div class="sig-line"></div>
            <div class="sig-label">Authorized Signatory</div>
        </div>
    </div>
</div>
</body>
</html>
