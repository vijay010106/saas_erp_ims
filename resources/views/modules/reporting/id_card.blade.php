<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student ID Card</title>
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 0; }
        }
        .id-card {
            width: 320px;
            height: 200px;
            border: 2px solid #3366cc;
            border-radius: 10px;
            padding: 10px;
            font-family: Arial, sans-serif;
            position: relative;
            background: #f9f9f9;
            margin: 20px;
        }
        .header {
            text-align: center;
            background: #3366cc;
            color: white;
            padding: 5px;
            border-radius: 5px 5px 0 0;
            margin: -10px -10px 10px -10px;
        }
        .photo {
            width: 80px;
            height: 80px;
            border: 1px solid #ccc;
            float: left;
            margin-right: 15px;
        }
        .details {
            float: left;
            width: 190px;
        }
        .details p {
            margin: 3px 0;
            font-size: 13px;
        }
        .label { font-weight: bold; color: #555; }
        .footer {
            clear: both;
            text-align: center;
            font-size: 10px;
            margin-top: 10px;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;">Print ID Card</button>
    </div>

    <div class="id-card">
        <div class="header">
            <h4 style="margin:0;">{{ session('school_name', 'School ERP') }}</h4>
        </div>
        <div class="photo">
            <img src="{{ $student->user->profile_photo_url ?? 'https://via.placeholder.com/80' }}" width="80" height="80">
        </div>
        <div class="details">
            <p><span class="label">Name:</span> {{ $student->first_name }} {{ $student->last_name }}</p>
            <p><span class="label">Roll No:</span> {{ $student->roll_no }}</p>
            <p><span class="label">Class:</span> {{ $student->schoolClass->name }} - {{ $student->section->name }}</p>
            <p><span class="label">Admission No:</span> {{ $student->admission_no }}</p>
        </div>
        <div class="footer">
            <p>Valid for Academic Year 2024-25</p>
        </div>
    </div>
</body>
</html>
