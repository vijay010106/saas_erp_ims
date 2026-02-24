@extends('layouts.app')

@section('title', 'Fees Report')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="page-title">Fees Collection Report</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.admin') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Reports</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-sm-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Collection Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="feesChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Financial Summary</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap mb-0">
                            <tbody>
                                <tr>
                                    <th>Total Receivable</th>
                                    <td>{{ number_format($data['total_receivable'], 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Total Collected</th>
                                    <td class="text-success">{{ number_format($data['total_collected'], 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Total Pending</th>
                                    <td class="text-danger">{{ number_format($data['total_pending'], 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('feesChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Collected', 'Pending'],
                datasets: [{
                    data: [{{ $data['total_collected'] }}, {{ $data['total_pending'] }}],
                    backgroundColor: ['#28a745', '#dc3545'],
                }]
            }
        });
    </script>
    @endpush
@endsection
