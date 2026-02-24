@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 col-md-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Edit Global Add-on: {{ $module->name }}</h6>
                <a href="{{ route('superadmin.modules.index') }}" class="btn btn-sm btn-outline-secondary mb-0">Back to Modules</a>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.modules.update', $module) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-control-label">Module Name (Read-only)</label>
                                <input class="form-control" type="text" id="name" value="{{ $module->name }}" readonly disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="slug" class="form-control-label">Identifier Slug (Read-only)</label>
                                <input class="form-control" type="text" id="slug" value="{{ $module->slug }}" readonly disabled>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-control-label">Description (Read-only)</label>
                        <textarea class="form-control" id="description" rows="3" readonly disabled>{{ $module->description }}</textarea>
                    </div>

                    <hr class="horizontal dark mt-4 mb-4">
                    <h6 class="mb-3">Configuration & Rollout</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="version" class="form-control-label">Version String</label>
                                <input class="form-control @error('version') is-invalid @enderror" type="text" id="version" name="version" value="{{ old('version', $module->version) }}" placeholder="e.g. 1.0.0">
                                @error('version')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status" class="form-control-label">Global Availability Status</label>
                                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="active" {{ old('status', $module->status) === 'active' ? 'selected' : '' }}>Active (Available to Schools)</option>
                                    <option value="inactive" {{ old('status', $module->status) === 'inactive' ? 'selected' : '' }}>Inactive (Hidden Globally)</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="form-check form-switch ps-0">
                                <input class="form-check-input ms-auto" type="checkbox" id="is_beta" name="is_beta" value="1" {{ old('is_beta', $module->is_beta) ? 'checked' : '' }}>
                                <label class="form-check-label text-body ms-3 text-truncate w-80 mb-0" for="is_beta">
                                    <strong>Flag as Beta Module</strong>
                                    <br>
                                    <small class="text-xs">If enabled, this module will show a Beta badge visually, warning users of potential instability.</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn bg-gradient-dark m-0">Save Module Configuration</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
