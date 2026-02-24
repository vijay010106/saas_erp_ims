@extends('layouts.app')

@section('title', 'Fee Types')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Fee Types</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fees.structures.index') }}">Fees</a></li>
                <li class="breadcrumb-item active">Fee Types</li>
            </ul>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newTypeModal"><i class="fas fa-plus me-1"></i> New Type</button>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="card card-table">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead class="student-thread">
                    <tr><th>Name</th><th>Description</th><th>GST Applicable?</th><th>GST %</th><th class="text-end">Action</th></tr>
                </thead>
                <tbody>
                    @forelse($types as $type)
                    <tr>
                        <td class="fw-bold">{{ $type->name }}</td>
                        <td>{{ $type->description ?? '—' }}</td>
                        <td>
                            @if($type->is_gst_applicable)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td>{{ $type->is_gst_applicable ? $type->gst_percentage.'%' : '—' }}</td>
                        <td class="text-end">
                            <form action="{{ route('fees.types.destroy', $type->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm bg-danger-light" onclick="return confirm('Delete this fee type?')"><i class="feather-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No fee types. Create one below.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="newTypeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white"><h5 class="modal-title">New Fee Type</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form action="{{ route('fees.types.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Tuition Fee, Transport, Lab" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_gst_applicable" id="gstCheck" value="1" onchange="document.getElementById('gstPct').classList.toggle('d-none', !this.checked)">
                        <label class="form-check-label" for="gstCheck">GST Applicable?</label>
                    </div>
                    <div class="mb-3 d-none" id="gstPct">
                        <label class="form-label">GST Percentage (%)</label>
                        <input type="number" name="gst_percentage" class="form-control" value="18" step="0.01" min="0" max="100">
                    </div>
                    <div class="text-end"><button class="btn btn-primary">Create</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
