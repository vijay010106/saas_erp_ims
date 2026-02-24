@extends('layouts.app')
@section('title', 'Login History')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">🕐 Login History</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('security.dashboard') }}">Security</a></li>
                <li class="breadcrumb-item active">Login History</li>
            </ul>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Total',    $stats['total'],   '#3D5EE1','fas fa-sign-in-alt'],
        ['Success',  $stats['success'], '#28a745','fas fa-check-circle'],
        ['Failed',   $stats['failed'],  '#dc3545','fas fa-times-circle'],
        ['Blocked',  $stats['blocked'], '#fd7e14','fas fa-ban'],
    ] as [$lbl,$val,$clr,$ico])
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-left:4px solid {{ $clr }} !important;border-radius:10px">
            <div class="card-body py-2 d-flex align-items-center gap-3">
                <div style="width:36px;height:36px;border-radius:9px;background:{{ $clr }}20;display:flex;align-items:center;justify-content:center">
                    <i class="{{ $ico }}" style="color:{{ $clr }}"></i>
                </div>
                <div><div class="fw-bold fs-5">{{ number_format($val) }}</div><div class="small text-muted">{{ $lbl }}</div></div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select form-select-sm" style="width:auto">
                <option value="">All Status</option>
                <option value="success" {{ request('status')==='success'?'selected':'' }}>✅ Success</option>
                <option value="failed"  {{ request('status')==='failed'?'selected':'' }}>❌ Failed</option>
                <option value="blocked" {{ request('status')==='blocked'?'selected':'' }}>🚫 Blocked</option>
            </select>
            <select name="user_id" class="form-select form-select-sm" style="width:auto">
                <option value="">All Users</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id')===$user->id?'selected':'' }}>{{ $user->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" class="form-control form-control-sm" style="width:auto" value="{{ request('date_from') }}" placeholder="From">
            <input type="date" name="date_to"   class="form-control form-control-sm" style="width:auto" value="{{ request('date_to') }}"   placeholder="To">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['status','user_id','date_from','date_to']))
            <a href="{{ route('security.login_history') }}" class="btn btn-outline-secondary btn-sm">✕ Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:.82rem">
                <thead style="background:#f8f9ff">
                    <tr>
                        <th>User</th><th>IP Address</th><th>Device / Browser / OS</th>
                        <th>Login Time</th><th>Duration</th><th>Status</th><th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($query as $log)
                    @php
                        $statusMap = ['success'=>['bg-success','✅ Success'],
                                      'failed' =>['bg-danger','❌ Failed'],
                                      'blocked'=>['bg-warning text-dark','🚫 Blocked']];
                        [$sBadge, $sLabel] = $statusMap[$log->status ?? 'success'] ?? ['bg-secondary','—'];
                        $duration = null;
                        if ($log->logout_at && $log->login_at) {
                            $diff = \Carbon\Carbon::parse($log->login_at)->diffForHumans(\Carbon\Carbon::parse($log->logout_at), true);
                            $duration = $diff;
                        }
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ optional($log->user)->name ?? '—' }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ optional($log->user)->email }}</div>
                        </td>
                        <td class="font-monospace text-muted">{{ $log->ip_address ?? '—' }}</td>
                        <td>
                            @if($log->device_type)<span class="badge bg-light text-dark border me-1" style="font-size:.65rem">{{ $log->device_type }}</span>@endif
                            @if($log->browser)<span class="text-muted" style="font-size:.72rem">{{ $log->browser }}</span>@endif
                            @if($log->os)<div class="text-muted" style="font-size:.68rem">{{ $log->os }}</div>@endif
                        </td>
                        <td>
                            <div>{{ \Carbon\Carbon::parse($log->login_at)->format('d M Y, h:i A') }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ \Carbon\Carbon::parse($log->login_at)->diffForHumans() }}</div>
                        </td>
                        <td class="text-muted">{{ $duration ?? ($log->logout_at ? '—' : '<span class="badge bg-success" style="font-size:.65rem">Active</span>') }}</td>
                        <td><span class="badge {{ $sBadge }}" style="font-size:.7rem">{{ $sLabel }}</span></td>
                        <td class="text-muted small">{{ $log->failure_reason ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No login records found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer py-2">{{ $query->withQueryString()->links() }}</div>
</div>
@endsection
