@extends('layouts.app')

@section('title', 'Subscriptions Tracking')

@section('content')
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="page-title">Subscriptions</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.admin') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Subscriptions</li>
                </ul>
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
                                    <th>School</th>
                                    <th>Plan</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subscriptions as $sub)
                                    <tr>
                                        <td>{{ $sub->school->name }}</td>
                                        <td>{{ $sub->plan->name }}</td>
                                        <td>{{ $sub->start_date->format('d M Y') }}</td>
                                        <td>{{ $sub->end_date ? $sub->end_date->format('d M Y') : 'Ongoing' }}</td>
                                        <td>${{ number_format($sub->amount, 2) }}</td>
                                        <td>
                                            <span class="badge {{ $sub->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($sub->status) }}
                                            </span>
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
