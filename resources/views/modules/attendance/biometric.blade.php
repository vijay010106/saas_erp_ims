@extends('layouts.app')

@section('title', 'Biometric Integration')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Biometric Integration</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('attendance.index') }}">Attendance</a></li>
                <li class="breadcrumb-item active">Biometric API</li>
            </ul>
        </div>
    </div>
</div>

{{-- API Endpoint Info --}}
<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fas fa-fingerprint me-2"></i> API Endpoint (Push from Device)
            </div>
            <div class="card-body">
                <p class="text-muted small">Configure your biometric device to send attendance data to this webhook URL.</p>
                <div class="bg-light rounded p-3 mb-3 font-monospace small">
                    <div class="text-success fw-bold">POST</div>
                    <div class="text-break">{{ url('/api/attendance/biometric') }}</div>
                </div>

                <h6 class="fw-bold mt-3">Request Body (JSON):</h6>
                <pre class="bg-dark text-light rounded p-3 small"><code>{
  "device_id": "DEVICE-001",
  "student_id": "ADM-2024-001",  // Admission Number
  "scanned_at": "2026-02-23 09:05:00",
  "raw_data": "optional raw string"
}</code></pre>

                <h6 class="fw-bold mt-3">Response:</h6>
                <pre class="bg-dark text-light rounded p-3 small"><code>{ "received": true }</code></pre>

                <div class="alert alert-info small mt-3">
                    <i class="fas fa-info-circle me-1"></i>
                    The system will automatically match <code>student_id</code> (Admission Number) to a student and mark attendance as <strong>Present</strong> with the scanned time as check-in.
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header fw-bold">
                <i class="fas fa-cogs me-2 text-primary"></i> Device Configuration Guide
            </div>
            <div class="card-body">
                <ol class="small">
                    <li class="mb-2">Enroll student fingerprints/face in the biometric device using their <strong>Admission Number</strong> as the user ID.</li>
                    <li class="mb-2">Configure the device's "Push URL" or "Web API" setting to the POST endpoint above.</li>
                    <li class="mb-2">Set the device to send data in JSON format. Most ZKTeco / Hikvision devices support this.</li>
                    <li class="mb-2">Set the school header: <code>X-School-Id: {{ session('school_id') }}</code></li>
                    <li class="mb-2">The system will automatically create attendance records when the device sends data.</li>
                </ol>

                <h6 class="fw-bold mt-3">Supported Devices:</h6>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @foreach(['ZKTeco', 'eSSL', 'Hikvision', 'Suprema', 'ANVIZ', 'Matrix'] as $device)
                    <span class="badge bg-secondary">{{ $device }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header fw-bold">
                <i class="fas fa-test-tube me-2 text-warning"></i> Test API Manually
            </div>
            <div class="card-body">
                <p class="text-muted small">Simulate a biometric scan for testing.</p>
                <form id="biometricTestForm">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Device ID</label>
                        <input type="text" id="test_device" class="form-control form-control-sm" value="TEST-DEVICE-001">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Student Admission Number</label>
                        <input type="text" id="test_student" class="form-control form-control-sm" placeholder="e.g. ADM-2024-001">
                    </div>
                    <button type="button" class="btn btn-warning btn-sm" onclick="testBiometric()">
                        <i class="fas fa-fingerprint me-1"></i> Simulate Scan
                    </button>
                    <div id="test-result" class="mt-2"></div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Flow Diagram --}}
<div class="card mt-3">
    <div class="card-header fw-bold"><i class="fas fa-sitemap me-2 text-info"></i> Integration Flow</div>
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-center flex-wrap gap-2 py-2">
            @foreach([
                ['🖐️', 'Student Scans', 'Fingerprint / Face'],
                ['→', '', ''],
                ['📡', 'Device Sends', 'HTTP POST to API'],
                ['→', '', ''],
                ['⚙️', 'System Processes', 'Match Admission No.'],
                ['→', '', ''],
                ['✅', 'Attendance Marked', 'Present + Time'],
                ['→', '', ''],
                ['📱', 'SMS to Parent', 'Optional Alert'],
            ] as [$icon, $title, $sub])
                @if($icon === '→')
                    <div class="fs-4 text-muted">→</div>
                @else
                    <div class="text-center p-2 rounded bg-light" style="min-width:100px">
                        <div class="fs-2">{{ $icon }}</div>
                        <div class="fw-semibold small">{{ $title }}</div>
                        <div class="text-muted" style="font-size:0.7rem">{{ $sub }}</div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function testBiometric() {
    const deviceId  = document.getElementById('test_device').value;
    const studentId = document.getElementById('test_student').value;
    if (!studentId) { alert('Enter a student admission number'); return; }

    fetch('{{ url('/api/attendance/biometric') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ device_id: deviceId, student_id: studentId, scanned_at: new Date().toISOString().slice(0,19).replace('T',' ') })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('test-result').innerHTML =
            `<div class="alert alert-success small">✅ API received the scan. Check Daily Attendance to verify.</div>`;
    })
    .catch(err => {
        document.getElementById('test-result').innerHTML =
            `<div class="alert alert-danger small">❌ Error: ${err}</div>`;
    });
}
</script>
@endpush
