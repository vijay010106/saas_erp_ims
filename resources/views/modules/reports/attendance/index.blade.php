@extends('layouts.app')

@section('title', 'Attendance Report')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="page-title">Attendance Report</h3>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Attendance Status Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('attendanceChart').getContext('2d');
        const data = @json($data);
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(i => i.status.toUpperCase()),
                datasets: [{
                    label: 'Number of Students',
                    data: data.map(i => i.count),
                    backgroundColor: '#18aefa',
                }]
            }
        });
    </script>
    @endpush
@endsection
