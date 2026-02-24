@extends('layouts.app')
@section('title', 'IP Restrictions')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">🌐 IP Restriction Rules</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('security.dashboard') }}">Security</a></li>
                <li class="breadcrumb-item active">IP Restrictions</li>
            </ul>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addIpModal">
                <i class="fas fa-plus me-1"></i>Add IP Rule
            </button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="alert alert-info d-flex align-items-center gap-2 py-2">
    <i class="fas fa-info-circle fa-lg"></i>
    <div class="small">
        <strong>Your current IP:</strong> <code>{{ request()->ip() }}</code> &nbsp;|&nbsp;
        <strong>Whitelist:</strong> only listed IPs are allowed &nbsp;|&nbsp;
        <strong>Blacklist:</strong> listed IPs are blocked
    </div>
</div>

{{-- WHITELIST --}}
<div class="row g-3">
    @foreach(['whitelist'=>['✅ Whitelisted IPs','#28a745','text-success'], 'blacklist'=>['🚫 Blacklisted IPs','#dc3545','text-danger']] as $type=>[$title,$clr,$cls])
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center" style="border-left:4px solid {{ $clr }}">
                <span class="fw-semibold {{ $cls }}">{{ $title }}</span>
                <span class="badge" style="background:{{ $clr }}">{{ $restrictions->where('rule_type', $type)->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:.82rem">
                    <thead style="background:#f8f9ff">
                        <tr><th>IP Address</th><th>Label</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($restrictions->where('rule_type', $type) as $rule)
                        <tr class="{{ !$rule->is_active ? 'opacity-50' : '' }}">
                            <td class="font-monospace fw-semibold">{{ $rule->ip_address }}</td>
                            <td class="text-muted">{{ $rule->label ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $rule->is_active ? 'bg-success' : 'bg-secondary' }}" style="font-size:.65rem">
                                    {{ $rule->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('security.ip.toggle', $rule->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-xs btn-sm {{ $rule->is_active ? 'bg-warning-light' : 'bg-success-light' }}" title="{{ $rule->is_active ? 'Disable' : 'Enable' }}">
                                        <i class="fas {{ $rule->is_active ? 'fa-pause' : 'fa-play' }}" style="font-size:.7rem"></i>
                                    </button>
                                </form>
                                <form action="{{ route('security.ip.delete', $rule->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Remove IP rule?')">
                                        <i class="feather-trash" style="font-size:.75rem"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3 small">No {{ $type }} rules defined</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ADD IP MODAL --}}
<div class="modal fade" id="addIpModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title"><i class="fas fa-shield-alt me-2"></i>Add IP Rule</h6>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('security.ip.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">IP Address <span class="text-danger">*</span></label>
                        <input type="text" name="ip_address" class="form-control" required placeholder="e.g. 192.168.1.100 or 10.0.0.0/24">
                        <div class="form-text">IPv4, IPv6, or CIDR range (e.g. 192.168.1.0/24)</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rule Type <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <label class="d-flex align-items-center gap-2 border rounded p-2 flex-fill cursor-pointer" style="cursor:pointer">
                                <input type="radio" name="rule_type" value="whitelist" required checked>
                                <span><b class="text-success">✅ Whitelist</b><br><small class="text-muted">Allow only this IP</small></span>
                            </label>
                            <label class="d-flex align-items-center gap-2 border rounded p-2 flex-fill" style="cursor:pointer">
                                <input type="radio" name="rule_type" value="blacklist">
                                <span><b class="text-danger">🚫 Blacklist</b><br><small class="text-muted">Block this IP</small></span>
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Label</label>
                        <input type="text" name="label" class="form-control" placeholder="e.g. Office Network, Home, VPN">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Reason for this rule..."></textarea>
                    </div>
                    <div class="alert alert-warning py-1 small">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Enabling IP whitelist means ONLY the listed IPs can log in. Make sure to add your own IP first!
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Rule</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
