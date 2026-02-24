@extends('layouts.app')

@section('title', 'QR Attendance Scanner')

@push('styles')
<style>
#qr-reader { width: 100%; max-width: 400px; margin: 0 auto; border-radius: 12px; overflow: hidden; }
.scan-result { animation: fadeIn 0.4s ease; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
.method-card { border-radius: 12px; cursor: pointer; transition: all 0.2s; border: 2px solid transparent; }
.method-card:hover, .method-card.active { border-color: #3D5EE1; background: #f0f4ff; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">QR Code Attendance</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('attendance.index') }}">Attendance</a></li>
                <li class="breadcrumb-item active">QR Scanner</li>
            </ul>
        </div>
    </div>
</div>

<div class="row">
    {{-- QR SCANNER --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold"><i class="fas fa-qrcode me-2 text-success"></i> Camera QR Scanner</div>
            <div class="card-body text-center">
                <div id="qr-reader"></div>
                <div id="qr-reader-results" class="mt-3"></div>
                <button class="btn btn-outline-secondary btn-sm mt-2" id="stopScanBtn" style="display:none" onclick="stopScanner()">
                    <i class="fas fa-stop me-1"></i> Stop Camera
                </button>
                <button class="btn btn-success mt-2" id="startScanBtn" onclick="startScanner()">
                    <i class="fas fa-camera me-1"></i> Start Camera Scan
                </button>
            </div>
        </div>
    </div>

    {{-- MANUAL TOKEN ENTRY --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold"><i class="fas fa-keyboard me-2 text-primary"></i> Manual/Barcode Entry</div>
            <div class="card-body">
                <p class="text-muted small">Enter the student's Admission Number manually or via a barcode scanner connected to the keyboard.</p>
                <div class="input-group mb-3">
                    <input type="text" id="manualToken" class="form-control form-control-lg" placeholder="Admission No. / QR Token" autofocus>
                    <button class="btn btn-primary" onclick="submitToken(document.getElementById('manualToken').value)">
                        <i class="fas fa-check"></i> Mark
                    </button>
                </div>
                <div id="scan-result-panel"></div>
            </div>
        </div>

        {{-- TODAY'S LOG --}}
        <div class="card mt-3">
            <div class="card-header fw-bold d-flex justify-content-between">
                <span><i class="fas fa-list me-2"></i> Today's QR Scan Log</span>
                <span class="badge bg-success" id="scan-count">0 scanned</span>
            </div>
            <div class="card-body p-0">
                <div id="scan-log" style="max-height:280px; overflow-y:auto;">
                    <div class="text-center text-muted py-3 small">No scans yet today.</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- HOW IT WORKS --}}
<div class="card mt-3">
    <div class="card-header fw-bold"><i class="fas fa-info-circle me-2 text-info"></i> How QR Attendance Works</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3 text-center">
                <div class="fs-1 mb-2">🪪</div>
                <h6>1. Student ID Card</h6>
                <small class="text-muted">Each student's ID card has their Admission Number as a QR code.</small>
            </div>
            <div class="col-md-3 text-center">
                <div class="fs-1 mb-2">📷</div>
                <h6>2. Scan QR</h6>
                <small class="text-muted">Use the camera scanner or a USB barcode reader to scan the card.</small>
            </div>
            <div class="col-md-3 text-center">
                <div class="fs-1 mb-2">✅</div>
                <h6>3. Auto-Marked</h6>
                <small class="text-muted">Attendance is instantly marked as "present" with the current time.</small>
            </div>
            <div class="col-md-3 text-center">
                <div class="fs-1 mb-2">📱</div>
                <h6>4. SMS Alert</h6>
                <small class="text-muted">Parents receive an SMS confirming their child's arrival.</small>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let html5QrCode = null;
let scanCount = 0;

function startScanner() {
    document.getElementById('startScanBtn').style.display = 'none';
    document.getElementById('stopScanBtn').style.display = 'inline-block';

    html5QrCode = new Html5Qrcode("qr-reader");
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 250, height: 250 } },
        (decodedText) => {
            submitToken(decodedText);
            stopScanner();
        },
        (err) => {}
    ).catch(err => {
        showResult('error', 'Camera error: ' + err);
        stopScanner();
    });
}

function stopScanner() {
    if (html5QrCode) {
        html5QrCode.stop().then(() => {
            html5QrCode = null;
            document.getElementById('startScanBtn').style.display = 'inline-block';
            document.getElementById('stopScanBtn').style.display = 'none';
        });
    }
}

function submitToken(token) {
    if (!token || token.trim() === '') return;
    fetch('{{ route("attendance.qr.scan") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ token: token.trim() })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showResult('success', `✅ ${data.message}`);
            addToLog(data.student, token);
        } else {
            showResult('error', `❌ ${data.message}`);
        }
        document.getElementById('manualToken').value = '';
    })
    .catch(() => showResult('error', 'Network error. Please try again.'));
}

function showResult(type, msg) {
    const el = document.getElementById('scan-result-panel');
    el.innerHTML = `<div class="alert alert-${type === 'success' ? 'success' : 'danger'} scan-result">${msg}</div>`;
    setTimeout(() => { el.innerHTML = ''; }, 4000);
}

function addToLog(student, token) {
    scanCount++;
    document.getElementById('scan-count').textContent = scanCount + ' scanned';
    const log = document.getElementById('scan-log');
    const now = new Date().toLocaleTimeString();
    const row = `<div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
        <div><strong>${student ? (student.first_name + ' ' + student.last_name) : token}</strong><br><small class="text-muted">${token}</small></div>
        <span class="badge bg-success">${now}</span>
    </div>`;
    if (log.querySelector('.text-muted')) log.innerHTML = '';
    log.insertAdjacentHTML('afterbegin', row);
}

// Allow Enter key in manual input
document.getElementById('manualToken').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') submitToken(this.value);
});
</script>
@endpush
