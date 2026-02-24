<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Report Card</title>
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0.5in; }
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .school-header { text-align: center; border-bottom: 2px solid #3366cc; padding-bottom: 10px; margin-bottom: 20px; }
        .report-title { text-align: center; font-size: 24px; font-weight: bold; margin-bottom: 20px; color: #3366cc; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 30px; }
        .info-item { display: flex; border-bottom: 1px dotted #ccc; padding: 5px 0; }
        .label { font-weight: bold; width: 150px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 10px; text-align: center; }
        th { background: #f2f2f2; }
        .total-row { font-weight: bold; background: #f9f9f9; }
        .signature-section { margin-top: 50px; display: flex; justify-content: space-between; }
        .signature { border-top: 1px solid #333; width: 200px; text-align: center; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 30px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Print Report Card</button>
    </div>

    <div class="school-header">
        <h1 style="margin: 0;">{{ session('school_name', 'EXEMPLAR INTERNATIONAL SCHOOL') }}</h1>
        <p style="margin: 5px 0;">Affiliated to CBSE, New Delhi | UDISE: 09123456789</p>
    </div>

    <div class="report-title">Academic Performance Report ({{ $exam->name }})</div>

    <div class="info-grid">
        <div class="info-item"><span class="label">Student Name:</span> {{ $student->first_name }} {{ $student->last_name }}</div>
        <div class="info-item"><span class="label">Roll Number:</span> {{ $student->roll_no }}</div>
        <div class="info-item"><span class="label">Class/Section:</span> {{ $student->schoolClass->name }} / {{ $student->section->name }}</div>
        <div class="info-item"><span class="label">Admission No:</span> {{ $student->admission_no }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Maximum Marks</th>
                <th>Minimum Marks</th>
                <th>Marks Obtained</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @php $totalMax = 0; $totalObtained = 0; @endphp
            @foreach($marks as $mark)
            <tr>
                <td style="text-align: left;">{{ $mark->schedule->subject->name }}</td>
                <td>{{ $mark->schedule->max_marks }}</td>
                <td>{{ $mark->schedule->min_marks }}</td>
                <td style="{{ $mark->marks_obtained < $mark->schedule->min_marks ? 'color: red; font-weight: bold;' : '' }}">
                    {{ $mark->marks_obtained }}
                </td>
                <td>{{ $mark->remarks ?? '-' }}</td>
            </tr>
            @php 
                $totalMax += $mark->schedule->max_marks;
                $totalObtained += $mark->marks_obtained;
            @endphp
            @endforeach
            <tr class="total-row">
                <td style="text-align: right;">GRAND TOTAL</td>
                <td>{{ $totalMax }}</td>
                <td>-</td>
                <td>{{ $totalObtained }}</td>
                <td>
                    @if($totalMax > 0)
                        {{ round(($totalObtained / $totalMax) * 100, 2) }}%
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="signature-section">
        <div class="signature">Class Teacher</div>
        <div class="signature">Examination In-charge</div>
        <div class="signature">Principal</div>
    </div>
</body>
</html>
