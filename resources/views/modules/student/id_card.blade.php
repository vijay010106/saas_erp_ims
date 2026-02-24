<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student ID Card — {{ $student->first_name }} {{ $student->last_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f3ff; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; min-height: 100vh; padding: 30px 20px; }

        .id-card {
            width: 340px;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(61,94,225,.2);
            border: 1px solid #e0e7ff;
            page-break-inside: avoid;
        }

        /* FRONT FACE - TOP HEADER */
        .card-header {
            background: linear-gradient(135deg, #3D5EE1 0%, #6f42c1 100%);
            padding: 14px 16px;
            text-align: center;
            color: white;
            position: relative;
        }
        .card-header .school-logo {
            width: 48px; height: 48px; background: rgba(255,255,255,.25);
            border-radius: 50%; margin: 0 auto 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }
        .card-header .school-name { font-size: 13px; font-weight: 700; line-height: 1.3; }
        .card-header .school-sub  { font-size: 9px; opacity: .85; margin-top: 2px; }
        .card-header .id-tag {
            position: absolute; top: 12px; right: 12px;
            background: rgba(255,255,255,.2); border-radius: 6px;
            padding: 3px 8px; font-size: 9px; font-weight: 700; letter-spacing: 1px;
        }

        /* STUDENT PHOTO & INFO */
        .card-body { padding: 16px; }
        .student-section { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
        .stu-photo {
            width: 72px; height: 72px; border-radius: 10px;
            object-fit: cover; border: 3px solid #3D5EE1;
            flex-shrink: 0;
        }
        .stu-info .stu-name { font-size: 15px; font-weight: 700; color: #1a237e; line-height: 1.2; }
        .stu-info .stu-class { font-size: 11px; color: #555; margin-top: 3px; }
        .stu-info .stu-adm  { font-size: 10px; background: #f0f3ff; color: #3D5EE1; border-radius: 20px; padding: 2px 8px; display:inline-block; margin-top: 5px; font-weight: 600; }
        .stu-info .stu-status { font-size: 9px; }

        /* DETAILS TABLE */
        .details-table { width: 100%; border-collapse: collapse; font-size: 10.5px; }
        .details-table tr td { padding: 4px 6px; vertical-align: top; }
        .details-table tr td:first-child { color: #777; font-weight: 600; width: 38%; white-space: nowrap; }
        .details-table tr:nth-child(even) { background: #f8f9ff; }

        /* VALIDITY STRIP */
        .validity-strip {
            background: linear-gradient(135deg,#e8eeff,#f0f3ff);
            border-top: 1px solid #e0e7ff;
            padding: 8px 14px;
            display: flex; justify-content: space-between; align-items: center;
            font-size: 9px; color: #555;
        }
        .validity-strip .valid-yr { font-weight: 700; color: #3D5EE1; }

        /* BARCODE PLACEHOLDER */
        .barcode-strip {
            background: #fff;
            text-align: center;
            padding: 8px 14px;
            border-top: 1px dashed #e0e7ff;
        }
        .barcode-text { font-family: 'Courier New', monospace; font-size: 10px; letter-spacing: 2px; color: #333; }
        .barcode-bars { display: flex; justify-content: center; gap: 1px; margin: 4px auto; }
        .barcode-bars span { display: inline-block; height: 28px; width: 2px; background: #333; }
        .barcode-bars span:nth-child(3n) { width: 3px; }
        .barcode-bars span:nth-child(5n) { width: 1px; background: #666; height: 22px; }

        /* SIGNATURE AREA */
        .sig-area { display: flex; justify-content: space-between; padding: 8px 14px 12px; font-size: 9px; color: #666; border-top: 1px solid #f0f0f0; }
        .sig-block { text-align: center; min-width: 80px; }
        .sig-block .sig-line { border-top: 1px solid #333; margin-bottom: 3px; margin-top: 18px; }

        /* BACK CARD */
        .id-card-back {
            width: 340px;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(61,94,225,.2);
            border: 1px solid #e0e7ff;
            margin-top: 20px;
        }
        .back-header {
            background: linear-gradient(135deg, #6f42c1 0%, #3D5EE1 100%);
            padding: 10px 16px;
            color: white; font-size: 11px; font-weight: 700;
            text-align: center; letter-spacing: .5px;
        }
        .back-body { padding: 14px; font-size: 10px; color: #444; }
        .back-body p { margin-bottom: 6px; line-height: 1.5; }
        .back-row { display: flex; gap: 8px; margin-bottom: 6px; }
        .back-label { font-weight: 700; color: #666; min-width: 80px; }
        .emergency-box { background: #fff0f0; border: 1px solid #f5c6cb; border-radius: 8px; padding: 8px 10px; margin-top: 8px; }
        .emergency-box .e-title { font-size: 9px; font-weight: 700; color: #dc3545; margin-bottom: 4px; }
        .back-footer { background: linear-gradient(135deg,#3D5EE1,#6f42c1); color:rgba(255,255,255,.85); font-size:8px; text-align:center; padding:6px; }

        /* PRINT CONTROLS */
        .print-controls { margin-bottom: 24px; display: flex; gap: 10px; }
        .btn-print { background: #3D5EE1; color: white; border: none; padding: 10px 24px; border-radius: 8px; cursor: pointer; font-size: 14px; }
        .btn-back  { background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-size: 14px; text-decoration:none; }
        .label { font-size: 11px; font-weight: 700; color: #3D5EE1; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }

        @media print {
            body { background: white; padding: 0; }
            .print-controls, .id-label { display: none !important; }
            .id-card, .id-card-back { box-shadow: none; margin: 0; border: 1px solid #ccc; }
        }
    </style>
</head>
<body>

<div class="print-controls no-print">
    <a href="{{ route('students.show', $student->id) }}" class="btn-back">← Back</a>
    <button onclick="window.print()" class="btn-print">🖨️ Print ID Card</button>
    <a href="{{ route('students.index') }}" class="btn-back">All Students</a>
</div>

{{-- FRONT CARD --}}
<div class="label">FRONT SIDE</div>
<div class="id-card">
    <div class="card-header">
        <span class="id-tag">STUDENT ID</span>
        <div class="school-logo">🏫</div>
        <div class="school-name">{{ config('app.name', 'School ERP') }}</div>
        <div class="school-sub">Affiliated · ISO 9001:2015 Certified</div>
    </div>

    <div class="card-body">
        <div class="student-section">
            <img src="{{ $student->student_photo ? asset('storage/'.$student->student_photo) : asset('assets/img/profiles/avatar-01.jpg') }}"
                 class="stu-photo" alt="Student Photo">
            <div class="stu-info">
                <div class="stu-name">{{ strtoupper($student->first_name . ' ' . $student->last_name) }}</div>
                <div class="stu-class">{{ optional($student->schoolClass)->name }} — {{ optional($student->section)->name }}</div>
                <div class="stu-adm">{{ $student->admission_number }}</div>
                <div class="stu-status">
                    @if($student->roll_number) Roll No: <strong>{{ $student->roll_number }}</strong>@endif
                </div>
            </div>
        </div>

        <table class="details-table">
            <tr><td>Father</td><td><strong>{{ optional($student->parent)->father_name ?? 'N/A' }}</strong></td></tr>
            <tr><td>DOB</td><td>{{ $student->dob ? $student->dob->format('d M Y') : 'N/A' }}</td></tr>
            <tr><td>Blood Group</td><td><strong>{{ $student->blood_group ?? 'Unknown' }}</strong></td></tr>
            <tr><td>Category</td><td>{{ $student->category ?? 'GEN' }}</td></tr>
            <tr><td>Session</td><td>{{ optional($student->academicYear)->name ?? 'N/A' }}</td></tr>
            @if($student->phone)
            <tr><td>Phone</td><td>{{ $student->phone }}</td></tr>
            @endif
        </table>
    </div>

    {{-- BARCODE --}}
    <div class="barcode-strip">
        <div class="barcode-bars">
            @for($i = 0; $i < 38; $i++)<span></span>@endfor
        </div>
        <div class="barcode-text">{{ $student->admission_number }}</div>
    </div>

    {{-- VALIDITY --}}
    <div class="validity-strip">
        <div>Valid: <span class="valid-yr">{{ optional($student->academicYear)->name ?? date('Y') }}</span></div>
        <div>Issue: {{ $student->admission_date ? $student->admission_date->format('M Y') : now()->format('M Y') }}</div>
        <div class="{{ $student->status=='active' ? 'text-success' : 'text-danger' }}">● {{ ucfirst($student->status) }}</div>
    </div>

    {{-- SIGNATURES --}}
    <div class="sig-area">
        <div class="sig-block">
            <div class="sig-line"></div>
            Student Signature
        </div>
        <div class="sig-block">
            <div class="sig-line"></div>
            Principal
        </div>
    </div>
</div>

{{-- BACK CARD --}}
<div class="label mt-4">BACK SIDE</div>
<div class="id-card-back">
    <div class="back-header">IMPORTANT INFORMATION</div>
    <div class="back-body">
        <p><strong>This card is the property of {{ config('app.name', 'School ERP') }} and must be carried at all times during school hours. If found, please return to the school office.</strong></p>
        <div class="back-row"><span class="back-label">School Phone:</span> ____________________</div>
        <div class="back-row"><span class="back-label">School Email:</span> ____________________</div>
        <div class="back-row"><span class="back-label">Address:</span> ____________________</div>

        <div class="emergency-box">
            <div class="e-title">🚨 EMERGENCY CONTACT</div>
            <div class="back-row"><span class="back-label">Name:</span> {{ optional($student->parent)->father_name ?? 'N/A' }}</div>
            <div class="back-row"><span class="back-label">Phone:</span> {{ optional($student->parent)->father_phone ?? 'N/A' }}</div>
            @if($student->blood_group)
            <div class="back-row"><span class="back-label">Blood Type:</span> <strong style="color:#dc3545">{{ $student->blood_group }}</strong></div>
            @endif
            @if($student->allergies)
            <div class="back-row"><span class="back-label">Allergies:</span> {{ $student->allergies }}</div>
            @endif
            @if($student->medical_condition && $student->medical_condition !== 'None')
            <div class="back-row"><span class="back-label">Medical:</span> {{ $student->medical_condition }}</div>
            @endif
        </div>
    </div>
    <div class="back-footer">This card is non-transferable · विद्यार्थी पहचान पत्र</div>
</div>

</body>
</html>
