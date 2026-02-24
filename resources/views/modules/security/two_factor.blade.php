@extends('layouts.app')
@section('title', 'Two-Factor Authentication')

@push('styles')
<style>
.twofa-card { border-radius: 14px; overflow: hidden; }
.twofa-hero { background: linear-gradient(135deg,#1a1f3d,#3D5EE1); color: white; padding: 28px; }
.backup-code { font-family:monospace; font-size:.9rem; letter-spacing:2px; background:#f8f9ff; border:1px dashed #dee2e6; border-radius:6px; padding: 4px 10px; }
.backup-code.used { text-decoration: line-through; opacity:.4; }
.method-card { border-radius: 10px; border: 2px solid #dee2e6; padding: 14px; cursor: pointer; transition:.15s; }
.method-card:hover { border-color: #3D5EE1; }
.method-card.selected { border-color: #3D5EE1; background: #f0f3ff; }
.step-badge { width: 28px; height: 28px; border-radius: 50%; background: #3D5EE1; color: white; font-size: .75rem; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">🔐 Two-Factor Authentication</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('security.dashboard') }}">Security</a></li>
                <li class="breadcrumb-item active">2FA Setup</li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="row g-3">
    {{-- MY 2FA STATUS --}}
    <div class="col-md-7">
        <div class="card twofa-card shadow">
            <div class="twofa-hero">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <i class="fas fa-shield-check fa-2x mb-2"></i>
                        <h5 class="fw-bold mb-1">Your 2FA Status</h5>
                        <div class="opacity-75 small">Logged in as: {{ $user->name }}</div>
                    </div>
                    @if($twofa && $twofa->is_enabled)
                    <span class="badge bg-success fs-6"><i class="fas fa-check-circle me-1"></i>Enabled</span>
                    @else
                    <span class="badge bg-warning text-dark fs-6"><i class="fas fa-exclamation-circle me-1"></i>Not Enabled</span>
                    @endif
                </div>
            </div>

            <div class="card-body">
                @if($twofa && $twofa->is_enabled)
                {{-- 2FA IS ACTIVE --}}
                <div class="alert alert-success d-flex align-items-center gap-3 py-2">
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                    <div>
                        <div class="fw-bold">Two-factor authentication is active</div>
                        <div class="small text-muted">Enabled: {{ \Carbon\Carbon::parse($twofa->enabled_at)->format('d M Y, h:i A') }}</div>
                        @if($twofa->last_used_at)
                        <div class="small text-muted">Last used: {{ \Carbon\Carbon::parse($twofa->last_used_at)->diffForHumans() }}</div>
                        @endif
                    </div>
                </div>

                {{-- BACKUP CODES --}}
                <div class="mb-3">
                    <div class="fw-semibold mb-2">🔑 Backup Codes</div>
                    <div class="small text-muted mb-2">Store these codes safely. Each can be used once if you lose access to your authenticator.</div>
                    <div class="d-flex flex-wrap gap-2">
                        @php $backupCodes = json_decode($twofa->backup_codes ?? '[]', true); @endphp
                        @foreach($backupCodes as $code)
                        <span class="backup-code">{{ $code }}</span>
                        @endforeach
                    </div>
                </div>

                <form action="{{ route('security.2fa.disable') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Disable 2FA? This will reduce account security.')">
                        <i class="fas fa-unlock me-1"></i>Disable 2FA
                    </button>
                </form>

                @else
                {{-- SET UP 2FA --}}
                <h6 class="fw-bold mb-3">Set Up Two-Factor Authentication</h6>

                <div class="mb-4">
                    <div class="fw-semibold mb-2">Choose Method:</div>
                    <div class="d-flex gap-3 flex-wrap">
                        <div class="method-card selected flex-fill text-center" onclick="selectMethod('totp', this)">
                            <i class="fas fa-mobile-alt fa-2x text-primary mb-1 d-block"></i>
                            <div class="fw-bold small">Authenticator App</div>
                            <div class="text-muted" style="font-size:.7rem">Google Authenticator, Authy</div>
                        </div>
                        <div class="method-card flex-fill text-center" onclick="selectMethod('email', this)">
                            <i class="fas fa-envelope fa-2x text-info mb-1 d-block"></i>
                            <div class="fw-bold small">Email OTP</div>
                            <div class="text-muted" style="font-size:.7rem">Code sent to your email</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="fw-semibold mb-2">How It Works:</div>
                    @foreach([
                        ['Install Google Authenticator or Authy on your phone'],
                        ['Click Enable 2FA below — a secret key will be generated'],
                        ['In your app, choose «Scan QR» or enter the key manually'],
                        ['Each login, you\'ll need to enter the 6-digit code from the app'],
                    ] as $i => [$step])
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <div class="step-badge">{{ $i + 1 }}</div>
                        <div class="small pt-1">{{ $step }}</div>
                    </div>
                    @endforeach
                </div>

                <form action="{{ route('security.2fa.enable') }}" method="POST">
                    @csrf
                    <button class="btn btn-primary">
                        <i class="fas fa-lock me-1"></i>Enable Two-Factor Authentication
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    {{-- SCHOOL-WIDE 2FA STATS --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header fw-semibold">📊 School 2FA Adoption</div>
            <div class="card-body text-center py-4">
                @php $pct = $stats['total_users'] > 0 ? round(($stats['enabled'] / $stats['total_users']) * 100) : 0; @endphp
                <div style="font-size:3rem;font-weight:800;color:#3D5EE1">{{ $pct }}%</div>
                <div class="text-muted small mb-3">of users have 2FA enabled</div>
                <div class="d-flex justify-content-center gap-4 mb-3">
                    <div class="text-center">
                        <div class="fs-4 fw-bold text-success">{{ $stats['enabled'] }}</div>
                        <div class="small text-muted">Enabled</div>
                    </div>
                    <div class="text-center">
                        <div class="fs-4 fw-bold text-danger">{{ $stats['total_users'] - $stats['enabled'] }}</div>
                        <div class="small text-muted">Not Enabled</div>
                    </div>
                </div>
                <div style="height:10px;border-radius:5px;background:#e9ecef;overflow:hidden">
                    <div style="width:{{ $pct }}%;height:100%;background:linear-gradient(90deg,#28a745,#43c464);border-radius:5px;transition:.5s"></div>
                </div>

                @if($pct < 50)
                <div class="alert alert-warning mt-3 py-2 small">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Less than 50% adoption. Consider making 2FA mandatory in Security Settings.
                </div>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header fw-semibold">🧭 Quick Actions</div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('security.settings') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-sliders-h me-1"></i>Security Settings
                </a>
                <a href="{{ route('security.login_history') }}" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-history me-1"></i>Login History
                </a>
                <a href="{{ route('security.users') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-users me-1"></i>Manage User Permissions
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectMethod(type, el) {
    document.querySelectorAll('.method-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
}
</script>
@endpush
