@extends('layouts.app')
@section('title', 'Security Settings')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">⚙️ Security Settings</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('security.dashboard') }}">Security</a></li>
                <li class="breadcrumb-item active">Settings</li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<form action="{{ route('security.settings.update') }}" method="POST">
    @csrf
    <div class="row g-3">
        {{-- SESSION & LOCKOUT --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header fw-semibold">🔒 Session & Lockout Policy</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Session Timeout (minutes)</label>
                        <input type="number" name="session_lifetime_minutes" class="form-control"
                               value="{{ $settings->session_lifetime_minutes ?? 120 }}" min="15" max="1440">
                        <div class="form-text">Auto-logout after inactivity. Min: 15, Max: 1440 (24h)</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Login Attempts</label>
                        <input type="number" name="max_login_attempts" class="form-control"
                               value="{{ $settings->max_login_attempts ?? 5 }}" min="1" max="20">
                        <div class="form-text">Failed attempts before account lockout triggeres</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lockout Duration (minutes)</label>
                        <input type="number" name="lockout_duration_minutes" class="form-control"
                               value="{{ $settings->lockout_duration_minutes ?? 15 }}" min="1">
                        <div class="form-text">How long IP is blocked after exceeding max attempts</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PASSWORD POLICY --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header fw-semibold">🔑 Password Policy</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Password Strength Requirement</label>
                        <div class="d-flex gap-3">
                            @foreach(['low'=>['🟡 Low','Min 6 chars'],'medium'=>['🟠 Medium','8+ chars, mixed'],'strong'=>['🔴 Strong','12+, symbols required']] as $k=>[$label,$desc])
                            <label class="border rounded p-2 flex-fill text-center" style="cursor:pointer">
                                <input type="radio" name="password_policy" value="{{ $k }}" {{ ($settings->password_policy ?? 'medium') === $k ? 'checked' : '' }} class="d-none">
                                <div class="fw-bold small">{{ $label }}</div>
                                <div style="font-size:.65rem" class="text-muted">{{ $desc }}</div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-2 border rounded p-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="force_password_change" id="forcePassChange" value="1"
                                   {{ ($settings->force_password_change ?? false) ? 'checked' : '' }} onchange="toggleField('passChangeDays', this.checked)">
                            <label class="form-check-label" for="forcePassChange">Force Periodic Password Change</label>
                        </div>
                        <div id="passChangeDays" {{ ($settings->force_password_change ?? false) ? '' : 'style=display:none' }}>
                            <div class="mt-2">
                                <label class="form-label small">Change required every (days)</label>
                                <input type="number" name="password_change_days" class="form-control form-control-sm"
                                       value="{{ $settings->password_change_days ?? 90 }}" min="30">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2FA & IP --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header fw-semibold">🔐 Two-Factor & IP Control</div>
                <div class="card-body">
                    <div class="border rounded p-3 mb-3">
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" name="enable_2fa_mandatory" id="2faMandatory" value="1"
                                   {{ ($settings->enable_2fa_mandatory ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="2faMandatory">Mandatory 2FA for All Users</label>
                        </div>
                        <div class="text-muted small">Users without 2FA will be redirected to set it up on login.</div>
                    </div>
                    <div class="border rounded p-3">
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" name="enable_ip_restriction" id="ipRestrict" value="1"
                                   {{ ($settings->enable_ip_restriction ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="ipRestrict">Enable IP Restriction</label>
                        </div>
                        <div class="text-muted small">Enforce IP whitelist/blacklist rules defined in <a href="{{ route('security.ip_restrictions') }}">IP Rules</a>.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- NOTIFICATIONS --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header fw-semibold">🔔 Security Notifications</div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="notify_on_new_login" id="notifyLogin" value="1"
                               {{ ($settings->notify_on_new_login ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="notifyLogin">
                            <span class="fw-semibold">Notify on New Login</span><br>
                            <span class="text-muted small">Email admin when a new login occurs from a new IP</span>
                        </label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="notify_on_failed_login" id="notifyFailed" value="1"
                               {{ ($settings->notify_on_failed_login ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="notifyFailed">
                            <span class="fw-semibold">Notify on Failed Login</span><br>
                            <span class="text-muted small">Email admin when login attempts fail more than 3 times</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-1"></i>Save Security Settings
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
function toggleField(id, show) {
    document.getElementById(id).style.display = show ? '' : 'none';
}
// Password policy card visual feedback
document.querySelectorAll('[name=password_policy]').forEach(rb => {
    rb.addEventListener('change', () => {
        document.querySelectorAll('[name=password_policy]').forEach(r => {
            r.closest('label').style.borderColor = '';
            r.closest('label').style.background  = '';
        });
        if (rb.checked) {
            rb.closest('label').style.borderColor = '#3D5EE1';
            rb.closest('label').style.background  = '#f0f3ff';
        }
    });
    // Init
    if (rb.checked) {
        rb.closest('label').style.borderColor = '#3D5EE1';
        rb.closest('label').style.background  = '#f0f3ff';
    }
});
</script>
@endpush
