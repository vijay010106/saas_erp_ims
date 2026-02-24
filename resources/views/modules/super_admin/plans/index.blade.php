@extends('layouts.app')

@section('title', 'Plans Management')

@section('content')
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="page-title">Subscription Plans</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.admin') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Plans</li>
                </ul>
            </div>
            <div class="col-auto text-end float-end ms-auto">
                <a href="{{ route('super-admin.plans.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card card-table">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                            <thead class="student-thread">
                                <tr>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Duration</th>
                                    <th>Limits (Std/Tch)</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($plans as $plan)
                                    <tr>
                                        <td>{{ $plan->name }}</td>
                                        <td>${{ number_format($plan->price, 2) }}</td>
                                        <td>{{ ucfirst($plan->duration_type) }}</td>
                                        <td>{{ $plan->student_limit }}/{{ $plan->teacher_limit }}</td>
                                        <td>
                                            <span class="badge {{ $plan->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($plan->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="actions">
                                                <a href="{{ route('super-admin.plans.edit', $plan->id) }}" class="btn btn-sm bg-success-light me-2">
                                                    <i class="feather-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
