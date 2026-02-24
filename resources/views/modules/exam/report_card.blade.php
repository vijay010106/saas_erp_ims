<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Card — {{ $student->first_name }} {{ $student->last_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; background: #f5f5f5; padding: 20px; color: #111; font-size: 13px; }

        .report-card { width: 210mm; min-height: 297mm; background: white; margin: 0 auto; padding: 18mm 14mm; box-shadow: 0 4px 20px rgba(0,0,0,.1); position: relative; }

        /* BORDER DECORATIVE */
        .report-card::before {
            content: '';
            position: absolute; top: 8mm; left: 8mm; right: 8mm; bottom: 8mm;
            border: 2px solid #1a237e;
            pointer-events: none;
        }
        .report-card::after {
            content: '';
            position: absolute; top: 11mm; left: 11mm; right: 11mm; bottom: 11mm;
            border: 1px solid #3D5EE1;
            pointer-events: none;
        }

        /* HEADER */
        .school-header { text-align: center; border-bottom: 2px solid #1a237e; padding-bottom: 10px; margin-bottom: 10px; }
        .school-name { font-size: 20px; font-weight: 700; color: #1a237e; letter-spacing: 1px; text-transform: uppercase; }
        .school-sub { font-size: 12px; color: #555; }
        .report-title { font-size: 15px; font-weight: 700; letter-spacing: 2px; background: #1a237e; color: white; padding: 4px 20px; display: inline-block; margin-top: 8px; border-radius: 3px; }

        /* STUDENT DETAILS */
        .student-section { display: grid; grid-template-columns: 1fr auto; gap: 10px; margin: 12px 0; padding-bottom: 12px; border-bottom: 1px dashed #1a237e; }
        .student-info table { width: 100%; border-collapse: collapse; }
        .student-info td { padding: 3px 6px; font-size: 12.5px; }
        .student-info td:first-child { font-weight: 700; color: #333; width: 38%; }
        .student-photo { width: 90px; height: 110px; border: 2px solid #1a237e; object-fit: cover; }

        /* MARKS TABLE */
        .marks-title { font-size: 13px; font-weight: 700; color: #1a237e; margin-bottom: 6px; text-align: center; border-bottom: 1px solid #1a237e; padding-bottom: 3px; }
        .marks-table { width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 12px; }
        .marks-table th { background: #1a237e; color: white; padding: 5px 8px; text-align: center; font-weight: 600; }
        .marks-table td { padding: 5px 8px; border: 1px solid #ccd4f0; text-align: center; }
        .marks-table tr:nth-child(even) td { background: #f0f3ff; }
        .marks-table td:first-child { text-align: left; }
        .marks-table tr.total-row td { font-weight: 700; background: #e8eeff; border-top: 2px solid #1a237e; }
        .grade-cell { font-weight: 700; color: #1a237e; }
        .pass-cell { color: #155724; font-weight: 700; }
        .fail-cell { color: #721c24; font-weight: 700; }
        .absent-cell { color: #666; font-style: italic; }

        /* RESULT SECTION */
        .result-section { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin: 12px 0; }
        .result-box { border: 2px solid #1a237e; border-radius: 6px; text-align: center; padding: 8px; }
        .result-box .rb-val { font-size: 18px; font-weight: 700; color: #1a237e; }
        .result-box .rb-lbl { font-size: 10px; color: #666; margin-top: 2px; }
        .result-final { border: 3px solid; padding: 6px 16px; font-size: 16px; font-weight: 800; text-align: center; border-radius: 6px; display: inline-block; margin-top: 6px; }
        .result-pass { border-color: #28a745; color: #155724; background: #d4edda; }
        .result-fail { border-color: #dc3545; color: #721c24; background: #f8d7da; }

        /* ATTENDANCE */
        .attendance-section { border: 1px solid #ccd4f0; padding: 8px 12px; border-radius: 4px; margin-bottom: 10px; }
        .attendance-section h6 { font-size: 12px; font-weight: 700; color: #1a237e; margin-bottom: 4px; }
        .att-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
        .att-item { text-align: center; }
        .att-item .av { font-size: 16px; font-weight: 700; }
        .att-item .al { font-size: 9px; color: #666; }

        /* GRADING REFERENCE */
        .grading-ref { border: 1px solid #ccd4f0; padding: 8px 12px; border-radius: 4px; margin-bottom: 10px; }
        .grading-ref h6 { font-size: 12px; font-weight: 700; color: #1a237e; margin-bottom: 4px; }
        .grade-chips { display: flex; flex-wrap: wrap; gap: 4px; }
        .grade-chip { font-size: 9px; padding: 2px 6px; border-radius: 3px; background: #e8eeff; color: #1a237e; }

        /* FOOTER */
        .signatures { display: grid; grid-template-columns: 1fr 1fr 1fr; margin-top: 24px; gap: 20px; }
        .sig-block { text-align: center; }
        .sig-line { border-top: 1px solid #333; margin-bottom: 4px; margin-top: 28px; }
        .sig-label { font-size: 10px; }

        .watermark { position: absolute; bottom: 30mm; left: 50%; transform: translateX(-50%); font-size: 60px; opacity: .04; font-weight: 900; color: #1a237e; white-space: nowrap; pointer-events: none; z-index: 0; }

        /* PRINT CONTROLS */
        .print-controls { text-align: center; margin-bottom: 20px; }
        .btn-print { background: #1a237e; color: white; border: none; padding: 10px 30px; border-radius: 6px; cursor: pointer; font-size: 15px; margin-right: 10px; }
        .btn-back { background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 15px; text-decoration: none; }

        @media print {
            body { background: white; padding: 0; }
            .print-controls { display: none; }
            .report-card { box-shadow: none; padding: 10mm; }
        }
    </style>
</head>
<body>

<div class="print-controls no-print">
    @if(request('exam_id'))
    <a href="{{ route('school.exams.results') }}?exam_id={{ request('exam_id') }}&class_id={{ $student->class_id }}" class="btn-back">← Results</a>
    @endif
    <button onclick="window.print()" class="btn-print ms-2">🖨️ Print Report Card</button>
</div>

{{-- If no exam selected yet, show exam selector --}}
@if(!$selectedExam)
<div class="report-card" style="min-height: auto; padding: 30px;">
    <div class="school-header">
        <div class="school-name">{{ config('app.name', 'School ERP') }}</div>
        <div class="report-title">REPORT CARD</div>
    </div>
    <div class="mt-4">
        <h5 class="text-center mb-3">Select an exam to generate report card for <strong>{{ $student->first_name }} {{ $student->last_name }}</strong></h5>
        <form method="GET" class="d-flex gap-2 justify-content-center">
            <input type="hidden" name="student_id" value="{{ $student->id }}">
            <select name="exam_id" class="form-select" style="max-width:300px" required>
                <option value="">Select Completed Exam</option>
                @foreach($exams as $ex)
                    <option value="{{ $ex->id }}">{{ $ex->name }} · {{ optional($ex->examType)->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Generate →</button>
        </form>
        @if($exams->isEmpty())
            <p class="text-center text-muted mt-3">No completed exams found. <a href="{{ route('school.exams.index') }}">Publish an exam first →</a></p>
        @endif
    </div>
</div>
@else
<div class="report-card">
    <div class="watermark">{{ config('app.name', 'SCHOOL ERP') }}</div>

    {{-- SCHOOL HEADER --}}
    <div class="school-header">
        <div class="school-name">{{ config('app.name', 'School ERP') }}</div>
        <div class="school-sub">CBSE Affiliated · Affiliated No. ________________</div>
        <div class="report-title">PROGRESS REPORT CARD</div>
        <div style="font-size:11px; margin-top:4px; color:#555;">{{ $selectedExam->name }} · {{ optional($selectedExam->examType)->name }} · {{ optional($selectedExam->academicYear)->name ?? date('Y-Y') }}</div>
    </div>

    {{-- STUDENT DETAILS --}}
    <div class="student-section">
        <div class="student-info">
            <table>
                <tr><td>Student Name</td><td>: <strong>{{ strtoupper($student->first_name . ' ' . $student->last_name) }}</strong></td></tr>
                <tr><td>Admission No.</td><td>: {{ $student->admission_number }}</td></tr>
                <tr><td>Roll Number</td><td>: {{ $student->roll_number ?? '—' }}</td></tr>
                <tr><td>Class & Section</td><td>: {{ optional($student->schoolClass)->name }} – {{ optional($student->section)->name }}</td></tr>
                <tr><td>Date of Birth</td><td>: {{ $student->dob ? $student->dob->format('d M Y') : '—' }}</td></tr>
                <tr><td>Father's Name</td><td>: {{ optional($student->parent)->father_name ?? '—' }}</td></tr>
                <tr><td>Academic Year</td><td>: {{ optional($student->academicYear)->name ?? '—' }}</td></tr>
                <tr><td>Category</td><td>: {{ $student->category ?? 'General' }}</td></tr>
            </table>
        </div>
        <div>
            <img src="{{ $student->student_photo ? asset('storage/'.$student->student_photo) : asset('assets/img/profiles/avatar-01.jpg') }}" class="student-photo" alt="Photo">
        </div>
    </div>

    {{-- MARKS TABLE --}}
    <div class="marks-title">ACADEMIC PERFORMANCE</div>
    <table class="marks-table">
        <thead>
            <tr>
                <th style="text-align:left">Subject</th>
                <th>Max. Marks</th>
                <th>Pass Marks</th>
                <th>Marks Obtained</th>
                <th>Percentage</th>
                <th>Grade</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subjectResults as $sr)
            <tr>
                <td>{{ $sr['subject'] }}</td>
                <td>{{ $sr['max_marks'] }}</td>
                <td>{{ $sr['min_marks'] }}</td>
                <td>
                    @if($sr['absent'])
                        <span class="absent-cell">ABSENT</span>
                    @else
                        <span class="{{ $sr['passed'] ? 'pass-cell' : 'fail-cell' }}">{{ $sr['obtained'] }}</span>
                    @endif
                </td>
                <td>{{ $sr['absent'] ? '—' : $sr['percentage'].'%' }}</td>
                <td class="grade-cell">{{ $sr['grade'] }}</td>
                <td>{{ $sr['absent'] ? 'Absent' : ($sr['passed'] ? ($sr['remarks'] ?? 'Pass') : 'Fail') }}</td>
            </tr>
            @endforeach
            @if($subjectResults->count())
            <tr class="total-row">
                <td><strong>TOTAL / GRAND TOTAL</strong></td>
                <td>{{ $totalMaxMarks }}</td>
                <td>—</td>
                <td>{{ $totalMarks }}</td>
                <td>{{ $percentage }}%</td>
                <td class="grade-cell">{{ optional($overallGrade)->grade ?? 'N/A' }}</td>
                <td></td>
            </tr>
            @endif
        </tbody>
    </table>

    {{-- RESULT SUMMARY --}}
    <div class="result-section">
        <div class="result-box">
            <div class="rb-val">{{ $totalMarks }} / {{ $totalMaxMarks }}</div>
            <div class="rb-lbl">Total Marks</div>
        </div>
        <div class="result-box">
            <div class="rb-val">{{ $percentage }}%</div>
            <div class="rb-lbl">Overall Percentage</div>
        </div>
        <div class="result-box">
            <div class="rb-val">{{ optional($overallGrade)->grade ?? 'N/A' }}</div>
            <div class="rb-lbl">Grade ({{ optional($overallGrade)->remark ?? '' }})</div>
        </div>
    </div>
    <div class="text-center mb-3">
        <span class="result-final {{ $overallResult === 'PASS' ? 'result-pass' : 'result-fail' }}">
            {{ $overallResult === 'PASS' ? '✅ RESULT: PASS' : '❌ RESULT: FAIL' }}
        </span>
    </div>

    {{-- ATTENDANCE --}}
    @if($attendance)
    <div class="attendance-section">
        <h6>📅 Attendance Summary</h6>
        <div class="att-grid">
            <div class="att-item"><div class="av">{{ $attendance['total'] }}</div><div class="al">Working Days</div></div>
            <div class="att-item"><div class="av" style="color:#28a745">{{ $attendance['present'] }}</div><div class="al">Present</div></div>
            <div class="att-item"><div class="av" style="color:#dc3545">{{ $attendance['absent'] }}</div><div class="al">Absent</div></div>
            <div class="att-item"><div class="av" style="color:#17a2b8">{{ $attendance['pct'] }}%</div><div class="al">Attendance %</div></div>
        </div>
    </div>
    @endif

    {{-- REMARKS --}}
    <table style="width:100%; border-collapse:collapse; margin-bottom:10px;">
        <tr>
            <td style="border:1px solid #ccd4f0; padding:6px 10px; width:50%">
                <strong style="font-size:11px; display:block; color:#1a237e;">Teacher's Remarks</strong>
                <div style="min-height:24px; margin-top:2px; font-size:11px;">____________________________________</div>
            </td>
            <td style="border:1px solid #ccd4f0; padding:6px 10px;">
                <strong style="font-size:11px; display:block; color:#1a237e;">Principal's Remarks</strong>
                <div style="min-height:24px; margin-top:2px; font-size:11px;">____________________________________</div>
            </td>
        </tr>
    </table>

    {{-- SIGNATURES --}}
    <div class="signatures">
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label">Class Teacher</div>
        </div>
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label">Examination Controller</div>
        </div>
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label">Principal</div>
        </div>
    </div>

    <div style="text-align:center; font-size:10px; color:#888; margin-top:12px; border-top:1px solid #eee; padding-top:6px;">
        This is a computer-generated report card. Seal and signature required for official use. · {{ config('app.name') }}
    </div>
</div>
@endif

</body>
</html>
