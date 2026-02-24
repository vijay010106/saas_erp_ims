@extends('layouts.app')
@section('title', 'Security Dashboard')

@push('styles')
<style>
:root { --sec-danger:#dc3545; --sec-warn:#fd7e14; --sec-ok:#28a745; --sec-blue:#3D5EE1; }
.sec-stat { border-radius: 14px; padding: 18px; color: white; }
.threat-item { border-radius: 8px; padding: 8px 12px; border-left: 4px solid; }
.status-badge { font-size: .68rem; padding: 2px 8px; border-radius: 20px; font-weight: 700; }
.chart-bar { display: flex; align-items: flex-end; gap: 2px; height: 60px; }
.chart-col { display: flex; flex-direction: column; align-items: center; flex: 1; gap: 1px; }
.bar-seg { width: 100%; border-radius: 3px 3px 0 0; min-height: 2px; transition: .3s; }
.bar-seg:hover { opacity: .8; }
.bar-label { font-size: .58rem; color: #aaa; margin-top: 2px; }
.module-pill { font-size: .75rem; background: #f0f3ff; color: #3D5EE1; border-radius: 20px; padding: 2px 10px; }
.donut-wrap { position: relative; width: 100px; height: 100px; }
.donut-pct { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 1rem; font-weight: 800; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">🛡️ Security Dashboard</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Security</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('security.settings') }}"   class="btn btn-outline-secondary btn-sm"><i class="fas fa-cog me-1"></i>Settings</a>
            <a href="{{ route('security.two_factor') }}" class="btn btn-outline-info btn-sm"><i class="fas fa-key me-1"></i>2FA Setup</a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- TOP STAT CARDS --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="sec-stat" style="background:linear-gradient(135deg,#3D5EE1,#6676da)">
            <i class="fas fa-sign-in-alt fa-lg mb-1 d-block"></i>
            <div class="fs-3 fw-bold">{{ $loginStats['today'] }}</div>
            <div class="small opacity-75">Logins Today</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sec-stat" style="background:linear-gradient(135deg,#dc3545,#e0565e)">
            <i class="fas fa-times-circle fa-lg mb-1 d-block"></i>
            <div class="fs-3 fw-bold">{{ $loginStats['failed_today'] }}</div>
            <div class="small opacity-75">Failed Attempts</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sec-stat" style="background:linear-gradient(135deg,#28a745,#43b85c)">
            <i class="fas fa-users fa-lg mb-1 d-block"></i>
            <div class="fs-3 fw-bold">{{ $loginStats['active_now'] }}</div>
            <div class="small opacity-75">Active Sessions</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sec-stat" style="background:linear-gradient(135deg,#fd7e14,#fd9745)">
            <i class="fas fa-ban fa-lg mb-1 d-block"></i>
            <div class="fs-3 fw-bold">{{ $loginStats['blocked'] }}</div>
            <div class="small opacity-75">Blocked Today</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    {{-- LOGIN ACTIVITY CHART --}}
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">📈 Login Activity — Last 7 Days</span>
                <div class="d-flex gap-3 small">
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#3D5EE1;margin-right:4px"></span>Success</span>
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#dc3545;margin-right:4px"></span>Failed</span>
                </div>
            </div>
            <div class="card-body pb-2">
                @php
                    $maxVal = collect($chartData)->max(fn($d) => max($d['success'], $d['failed']));
                    $maxH   = 60;
                @endphp
                <div class="chart-bar">
                    @foreach($chartData as $d)
                    @php
                        $sh = $maxVal > 0 ? round(($d['success'] / $maxVal) * $maxH) : 0;
                        $fh = $maxVal > 0 ? round(($d['failed']  / $maxVal) * $maxH) : 0;
                    @endphp
                    <div class="chart-col" title="{{ $d['date'] }}: {{ $d['success'] }} success, {{ $d['failed'] }} failed">
                        <div class="bar-seg" style="background:#3D5EE1;height:{{ $sh }}px" title="{{ $d['success'] }} logins"></div>
                        <div class="bar-seg" style="background:#dc3545;height:{{ $fh }}px" title="{{ $d['failed'] }} fails"></div>
                        <div class="bar-label">{{ $d['date'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- SECURITY OVERVIEW --}}
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header fw-semibold">🔒 Security Overview</div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <div class="small">Roles Configured</div>
                    <span class="badge bg-primary">{{ $roleStats['total_roles'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <div class="small">Permissions</div>
                    <span class="badge bg-info">{{ $roleStats['total_permissions'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <div class="small">2FA Enabled Users</div>
                    <span class="badge bg-success">{{ $twoFAStats['enabled'] }}/{{ $roleStats['total_users'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <div class="small">IP Restrictions Active</div>
                    <span class="badge {{ $ipRestrictions->count() > 0 ? 'bg-warning text-dark' : 'bg-secondary' }}">{{ $ipRestrictions->count() }}</span>
                </div>
                @if($settings)
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <div class="small">Session Timeout</div>
                    <span class="badge bg-secondary">{{ $settings->session_lifetime_minutes }}m</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="small">Max Login Attempts</div>
                    <span class="badge bg-secondary">{{ $settings->max_login_attempts }}x</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- RECENT LOGINS --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span class="fw-semibold">🕐 Recent Login History</span>
                <a href="{{ route('security.login_history') }}" class="btn btn-outline-primary btn-xs btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:.8rem">
                    <thead style="background:#f8f9ff">
                        <tr><th>User</th><th>IP</th><th>Device</th><th>Time</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentLogins as $login)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ optional($login->user)->name ?? '—' }}</div>
                                <div class="text-muted" style="font-size:.68rem">{{ optional($login->user)->email }}</div>
                            </td>
                            <td class="text-muted font-monospace">{{ $login->ip_address ?? '—' }}</td>
                            <td class="text-muted">{{ $login->device_type ?? $login->browser ?? '—' }}</td>
                            <td class="text-muted">{{ optional($login->login_at)->diffForHumans() ?? '—' }}</td>
                            <td>
                                @php $sc = ['success'=>'bg-success','failed'=>'bg-danger','blocked'=>'bg-warning text-dark']; @endphp
                                <span class="status-badge {{ $sc[$login->status ?? 'success'] ?? 'bg-secondary' }}">
                                    {{ ucfirst($login->status ?? 'success') }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No login history yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TOP MODULES ACTIVITY --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span class="fw-semibold">📋 Top Activity Modules</span>
                <a href="{{ route('security.activity_log') }}" class="btn btn-outline-primary btn-xs btn-sm">Full Log</a>
            </div>
            <div class="card-body">
                @forelse($activityStats as $stat)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="module-pill">{{ $stat->module }}</span>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:80px;height:6px;background:#e9ecef;border-radius:3px">
                            @php $maxAct = $activityStats->max('count'); @endphp
                            <div style="width:{{ $maxAct>0?round(($stat->count/$maxAct)*100):0 }}%;height:100%;background:#3D5EE1;border-radius:3px"></div>
                        </div>
                        <span class="badge bg-primary">{{ number_format($stat->count) }}</span>
                    </div>
                </div>
                @empty
                <div class="text-muted text-center py-3 small">No activity recorded yet</div>
                @endforelse
            </div>
            <div class="card-footer py-2 d-flex gap-2">
                <a href="{{ route('security.roles') }}"        class="btn btn-sm btn-outline-primary flex-fill">Manage Roles</a>
                <a href="{{ route('security.ip_restrictions') }}" class="btn btn-sm btn-outline-warning flex-fill">IP Rules</a>
            </div>
        </div>
    </div>
</div>
@endsection
