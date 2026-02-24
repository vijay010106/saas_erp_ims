@extends('layouts.app')
@section('title', 'Roles & Permissions')

@push('styles')
<style>
.role-card { border-radius: 12px; border: 2px solid #e8eeff; transition: .2s; }
.role-card:hover { border-color: #3D5EE1; }
.role-card.selected { border-color: #3D5EE1; background: #f0f3ff; }
.perm-group { border-radius: 8px; background: #f8f9ff; padding: 10px 12px; margin-bottom: 8px; }
.perm-group-title { font-size: .7rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; color: #555; margin-bottom: 6px; }
.perm-badge { display: inline-flex; align-items: center; gap: 4px; border-radius: 6px; background: white; border: 1.5px solid #dee2e6; padding: 3px 8px; font-size: .75rem; margin: 2px; cursor: pointer; }
.perm-badge.granted { border-color: #3D5EE1; background: #eef0ff; color: #3D5EE1; }
.perm-badge.granted::before { content: '✓ '; }
.role-tag { font-size: .7rem; border-radius: 20px; padding: 2px 8px; }
.role-default-badge { font-size: .65rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">👤 Roles & Permissions</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('security.dashboard') }}">Security</a></li>
                <li class="breadcrumb-item active">Roles</li>
            </ul>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                <i class="fas fa-plus me-1"></i>New Role
            </button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="row g-3">
    {{-- ROLES LIST --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header fw-semibold">🏷️ Available Roles</div>
            <div class="card-body p-2">
                @foreach($roles as $role)
                <div class="role-card p-3 mb-2 cursor-pointer" onclick="selectRole('{{ $role->id }}', this)">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold">{{ $role->name }}</div>
                            <div class="d-flex gap-1 mt-1 flex-wrap">
                                <span class="role-tag bg-primary text-white">{{ $role->users_count }} user{{ $role->users_count!=1?'s':'' }}</span>
                                <span class="role-tag bg-info text-white">{{ $role->permissions->count() }} perm{{ $role->permissions->count()!=1?'s':'' }}</span>
                            </div>
                        </div>
                        @if(!in_array($role->name, ['school_admin','super_admin']))
                        <div class="d-flex gap-1">
                            <form action="{{ route('security.roles.delete', $role->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Delete role {{ $role->name }}?')">
                                    <i class="feather-trash" style="font-size:.75rem"></i>
                                </button>
                            </form>
                        </div>
                        @else
                        <span class="role-default-badge badge bg-secondary">System</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- PERMISSIONS EDITOR --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header fw-semibold" id="selectedRoleName">
                🔒 Select a role to manage permissions
            </div>
            @foreach($roles as $role)
            <div id="perm-panel-{{ $role->id }}" class="perm-panel" style="display:none">
                <form action="{{ route('security.roles.update', $role->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="card-body">
                        @php $grantedIds = $role->permissions->pluck('name')->toArray(); @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <div class="small text-muted">{{ $role->permissions->count() }} permissions currently granted</div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary btn-xs btn-sm" onclick="checkAll('{{ $role->id }}')">Check All</button>
                                <button type="button" class="btn btn-outline-secondary btn-xs btn-sm" onclick="uncheckAll('{{ $role->id }}')">Clear All</button>
                            </div>
                        </div>

                        @foreach($permissions as $group => $perms)
                        <div class="perm-group">
                            <div class="perm-group-title d-flex justify-content-between">
                                {{ ucwords(str_replace(['.','_','-'], ' ', $group)) }}
                                <button type="button" class="btn btn-xs" onclick="toggleGroup('{{ $role->id }}','{{ $group }}')" style="font-size:.6rem;padding:0 4px;background:none;border:1px solid #dee2e6;border-radius:4px">Toggle All</button>
                            </div>
                            <div class="d-flex flex-wrap" data-role="{{ $role->id }}" data-group="{{ $group }}">
                                @foreach($perms as $perm)
                                <label class="perm-badge {{ in_array($perm->name, $grantedIds) ? 'granted' : '' }}">
                                    <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                                           {{ in_array($perm->name, $grantedIds) ? 'checked' : '' }}
                                           onchange="this.closest('.perm-badge').classList.toggle('granted', this.checked)"
                                           style="display:none">
                                    {{ last(explode('.', $perm->name)) }}
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <div class="small text-muted">Guard: {{ $role->guard_name }}</div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-save me-1"></i>Save {{ $role->name }} Permissions
                        </button>
                    </div>
                </form>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- CREATE ROLE MODAL --}}
<div class="modal fade" id="createRoleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title"><i class="fas fa-plus me-2"></i>Create New Role</h6>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('security.roles.create') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. teacher, accountant, librarian, clerk">
                        <div class="form-text">Use lowercase with underscores: teacher, fee_accountant, data_entry_clerk</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Initial Permissions (optional — can set later)</label>
                        <div class="row g-2">
                            @foreach($permissions as $group => $perms)
                            <div class="col-md-6">
                                <div class="perm-group">
                                    <div class="perm-group-title">{{ ucwords(str_replace(['.','_','-'], ' ', $group)) }}</div>
                                    @foreach($perms as $perm)
                                    <label class="perm-badge">
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" style="display:none"
                                               onchange="this.closest('.perm-badge').classList.toggle('granted', this.checked)">
                                        {{ last(explode('.', $perm->name)) }}
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Create Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectRole(id, el) {
    document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    document.querySelectorAll('.perm-panel').forEach(p => p.style.display = 'none');
    const panel = document.getElementById('perm-panel-' + id);
    if (panel) panel.style.display = 'block';
    document.getElementById('selectedRoleName').textContent = '🔒 Permissions for: ' + el.querySelector('.fw-bold').textContent;
}

function checkAll(roleId) {
    const panel = document.getElementById('perm-panel-' + roleId);
    panel.querySelectorAll('input[type=checkbox]').forEach(cb => {
        cb.checked = true;
        cb.closest('.perm-badge').classList.add('granted');
    });
}

function uncheckAll(roleId) {
    const panel = document.getElementById('perm-panel-' + roleId);
    panel.querySelectorAll('input[type=checkbox]').forEach(cb => {
        cb.checked = false;
        cb.closest('.perm-badge').classList.remove('granted');
    });
}

function toggleGroup(roleId, group) {
    const container = document.querySelector(`[data-role="${roleId}"][data-group="${group}"]`);
    if (!container) return;
    const allChecked = [...container.querySelectorAll('input')].every(cb => cb.checked);
    container.querySelectorAll('input[type=checkbox]').forEach(cb => {
        cb.checked = !allChecked;
        cb.closest('.perm-badge').classList.toggle('granted', !allChecked);
    });
}
</script>
@endpush
