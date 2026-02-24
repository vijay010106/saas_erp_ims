@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 col-md-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Invite Internal Staff Member</h6>
                <a href="{{ route('superadmin.staff.index') }}" class="btn btn-sm btn-outline-secondary mb-0">Back to Staff Database</a>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.staff.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-control-label">Full Name</label>
                            <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-control-label">Email Address (Login ID)</label>
                            <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row border-top pt-3 mt-2">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-control-label">Temporary Password</label>
                            <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-control-label">Confirm Password</label>
                            <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required>
                        </div>
                    </div>

                    <div class="row border-top pt-3 mt-2">
                        <div class="col-md-12 mb-3">
                            <label for="role" class="form-control-label">Assign Global System Role</label>
                            <select class="form-control @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="" disabled selected>Select a Role Mapping...</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>
                                        {{ strtoupper(str_replace('-', ' ', $role->name)) }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">This strictly dictates which parts of the admin portal this user can view and edit.</small>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn bg-gradient-primary m-0">Create Staff Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
