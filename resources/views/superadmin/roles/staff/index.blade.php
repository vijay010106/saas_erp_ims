@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>SuperAdmin Internal Staff</h6>
                <a href="{{ route('superadmin.staff.create') }}" class="btn btn-sm btn-primary mb-0">Invite New Staff</a>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Staff Member</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email & Registered</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Global Role</th>
                                <th class="text-secondary opacity-7"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staff as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex px-3 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $user->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column justify-content-center">
                                            <p class="text-sm font-weight-bold mb-0">{{ $user->email }}</p>
                                            <p class="text-xs text-secondary mb-0">Joined: {{ $user->created_at->format('d M Y') }}</p>
                                        </div>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        @foreach($user->roles as $role)
                                            @php
                                                $badgeClass = 'bg-gradient-secondary';
                                                if ($role->name === 'super-admin') $badgeClass = 'bg-gradient-danger';
                                                elseif ($role->name === 'developer') $badgeClass = 'bg-gradient-dark';
                                                elseif ($role->name === 'sales-team') $badgeClass = 'bg-gradient-success';
                                                elseif ($role->name === 'accountant') $badgeClass = 'bg-gradient-info';
                                                elseif ($role->name === 'support-staff') $badgeClass = 'bg-gradient-warning';
                                            @endphp
                                            <span class="badge badge-sm {{ $badgeClass }}">{{ strtoupper(str_replace('-', ' ', $role->name)) }}</span>
                                        @endforeach
                                    </td>
                                    <td class="align-middle">
                                        <a href="{{ route('superadmin.staff.edit', $user) }}" class="text-secondary font-weight-bold text-xs me-3" data-toggle="tooltip" data-original-title="Edit user">
                                            Edit Role
                                        </a>
                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('superadmin.staff.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to revoke access and delete this staff member?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-danger font-weight-bold text-xs border-0 bg-transparent p-0">
                                                    Revoke Access
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <p class="text-secondary text-sm mb-0">No internal staff found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer px-4 pb-0 pt-0">
                {{ $staff->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
