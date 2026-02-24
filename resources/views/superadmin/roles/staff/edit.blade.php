@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 col-md-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Modify Internal Staff Profile: {{ $staff->name }}</h6>
                <a href="{{ route('superadmin.staff.index') }}" class="btn btn-sm btn-outline-secondary mb-0">Back to Staff Database</a>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.staff.update', $staff) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-control-label">Full Name</label>
                            <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name" value="{{ old('name', $staff->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-control-label">Email Address (Login ID)</label>
                            <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email', $staff->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row border-top pt-3 mt-2">
                        <div class="col-md-12 mb-3">
                            <label for="role" class="form-control-label">Global System Role</label>
                            <select class="form-control @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="" disabled>Select a Role Mapping...</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ (old('role') ?? $staff->roles->first()?->name) === $role->name ? 'selected' : '' }}>
                                        {{ strtoupper(str_replace('-', ' ', $role->name)) }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Warning: Changing a staff member's role instantly alters their access level across the superadmin ecosystem.</small>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row border-top pt-3 mt-2">
                        <div class="col-12"><h6 class="text-sm">Change Password (Leave blank to keep current)</h6></div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-control-label">New Password</label>
                            <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-control-label">Confirm New Password</label>
                            <input class="form-control" type="password" id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn bg-gradient-primary m-0">Save Profile Updates</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
