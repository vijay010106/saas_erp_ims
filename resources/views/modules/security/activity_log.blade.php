@extends('layouts.app')
@section('title', 'Activity Log')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">📋 Activity Log</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('security.dashboard') }}">Security</a></li>
                <li class="breadcrumb-item active">Activity Log</li>
            </ul>
        </div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="module" class="form-select form-select-sm" style="width:auto">
                <option value="">All Modules</option>
                @foreach($modules as $mod)
                <option value="{{ $mod }}" {{ request('module')===$mod?'selected':'' }}>{{ ucfirst($mod) }}</option>
                @endforeach
            </select>
            <select name="action" class="form-select form-select-sm" style="width:auto">
                <option value="">All Actions</option>
                @foreach(['post'=>'➕ Create','put'=>'✏️ Update','delete'=>'🗑️ Delete','patch'=>'🔧 Patch'] as $k=>$v)
                <option value="{{ $k }}" {{ request('action')===$k?'selected':'' }}>{{ $v }}</option>
                @endforeach
            </select>
            <select name="user_id" class="form-select form-select-sm" style="width:auto">
                <option value="">All Users</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id')===$user->id?'selected':'' }}>{{ $user->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" class="form-control form-control-sm" style="width:auto" value="{{ request('date_from') }}">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['module','action','user_id','date_from']))
            <a href="{{ route('security.activity_log') }}" class="btn btn-outline-secondary btn-sm">✕ Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:.82rem">
                <thead style="background:#f8f9ff">
                    <tr><th>User</th><th>Module</th><th>Action</th><th>Description</th><th>IP</th><th>Time</th></tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    @php
                        $actionColors = ['post'=>'bg-success','put'=>'bg-primary','delete'=>'bg-danger','patch'=>'bg-warning text-dark'];
                        $actionLabels = ['post'=>'CREATE','put'=>'UPDATE','delete'=>'DELETE','patch'=>'PATCH'];
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $log->user_name }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ $log->user_email }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border" style="font-size:.7rem">{{ ucfirst($log->module) }}</span></td>
                        <td><span class="badge {{ $actionColors[$log->action] ?? 'bg-secondary' }}" style="font-size:.68rem">{{ $actionLabels[$log->action] ?? strtoupper($log->action) }}</span></td>
                        <td class="text-muted">{{ Str::limit($log->description, 80) }}</td>
                        <td class="font-monospace text-muted" style="font-size:.72rem">{{ $log->ip_address ?? '—' }}</td>
                        <td>
                            <div style="font-size:.72rem">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, h:i A') }}</div>
                            <div class="text-muted" style="font-size:.65rem">{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No activity records found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer py-2">{{ $logs->withQueryString()->links() }}</div>
</div>
@endsection
