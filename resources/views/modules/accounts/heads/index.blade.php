@extends('layouts.app')
@section('title', 'Chart of Accounts')
@section('content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="page-header d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-sitemap text-info me-2"></i>Chart of Accounts</h4>
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('accounts.dashboard') }}">Accounts</a></li>
                    <li class="breadcrumb-item active">Account Heads</li>
                </ol></nav>
            </div>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addHeadModal">
                <i class="fas fa-plus me-1"></i>New Account Head
            </button>
        </div>

        @include('layouts.partials._alerts')

        {{-- Grouped by type --}}
        @foreach(['income' => ['Income Heads','success'], 'expense' => ['Expense Heads','danger'], 'asset' => ['Assets','primary'], 'liability' => ['Liabilities','warning'], 'equity' => ['Equity','info']] as $type => [$label, $color])
        @php $group = $headsByType->get($type, collect()); @endphp
        @if($group->count())
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white d-flex align-items-center justify-content-between border-0">
                <h6 class="fw-semibold mb-0">
                    <span class="badge bg-{{ $color }} me-2">{{ $group->count() }}</span>{{ $label }}
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="120">Code</th>
                                <th>Account Name</th>
                                <th>Parent</th>
                                <th>Description</th>
                                <th width="80">Status</th>
                                <th width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($group as $head)
                            <tr>
                                <td><code>{{ $head->code }}</code></td>
                                <td class="fw-medium">{{ $head->name }}</td>
                                <td class="text-muted small">{{ $head->parent?->name ?? '—' }}</td>
                                <td class="text-muted small">{{ Str::limit($head->description, 60) }}</td>
                                <td>
                                    <span class="badge bg-{{ $head->is_active ? 'success' : 'secondary' }}">
                                        {{ $head->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-secondary" title="Edit"
                                        onclick="editHead('{{ $head->id }}','{{ addslashes($head->code) }}','{{ addslashes($head->name) }}','{{ $head->type }}','{{ $head->parent_id }}','{{ addslashes($head->description) }}','{{ $head->is_active }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('accounts.heads.destroy', $head->id) }}" class="d-inline"
                                          onsubmit="return confirm('Delete account head \'{{ $head->name }}\'?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
        @endforeach

        @if($heads->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-sitemap fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No account heads yet</h5>
                <p class="text-muted">Create income, expense, asset, liability, and equity heads to start tracking.</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addHeadModal">
                    <i class="fas fa-plus me-1"></i>Add First Account Head
                </button>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addHeadModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('accounts.heads.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-sitemap me-2"></i>Add Account Head</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Code <span class="text-danger">*</span></label>
                            <input name="code" class="form-control" placeholder="e.g. I001" required maxlength="20">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-medium">Account Name <span class="text-danger">*</span></label>
                            <input name="name" class="form-control" placeholder="e.g. Tuition Fee Income" required maxlength="150">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="">-- Select Type --</option>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                                <option value="asset">Asset</option>
                                <option value="liability">Liability</option>
                                <option value="equity">Equity</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Parent Head</label>
                            <select name="parent_id" class="form-select">
                                <option value="">None (Top Level)</option>
                                @foreach($heads as $h)
                                <option value="{{ $h->id }}">[{{ $h->code }}] {{ $h->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" class="form-control" rows="2" maxlength="500"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" checked id="activeCheck">
                                <label class="form-check-label" for="activeCheck">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editHeadModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="editHeadForm">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Account Head</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Code <span class="text-danger">*</span></label>
                            <input name="code" id="edit_code" class="form-control" required maxlength="20">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-medium">Account Name <span class="text-danger">*</span></label>
                            <input name="name" id="edit_name" class="form-control" required maxlength="150">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Type <span class="text-danger">*</span></label>
                            <select name="type" id="edit_type" class="form-select" required>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                                <option value="asset">Asset</option>
                                <option value="liability">Liability</option>
                                <option value="equity">Equity</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Parent Head</label>
                            <select name="parent_id" id="edit_parent" class="form-select">
                                <option value="">None</option>
                                @foreach($heads as $h)
                                <option value="{{ $h->id }}">[{{ $h->code }}] {{ $h->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" id="edit_desc" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActiveCheck">
                                <label class="form-check-label" for="editActiveCheck">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark"><i class="fas fa-save me-1"></i>Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editHead(id, code, name, type, parentId, desc, isActive) {
    document.getElementById('editHeadForm').action = `/accounts/heads/${id}`;
    document.getElementById('edit_code').value  = code;
    document.getElementById('edit_name').value  = name;
    document.getElementById('edit_type').value  = type;
    document.getElementById('edit_parent').value = parentId || '';
    document.getElementById('edit_desc').value  = desc;
    document.getElementById('editActiveCheck').checked = isActive == '1';
    new bootstrap.Modal(document.getElementById('editHeadModal')).show();
}
</script>
@endpush
