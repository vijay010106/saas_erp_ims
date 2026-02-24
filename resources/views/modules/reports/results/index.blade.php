@extends('layouts.app')

@section('title', 'Result Report')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="page-title">Exam Result Report</h3>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-sm-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Pass vs Fail Ratio</h5>
                </div>
                <div class="card-body">
                    <canvas id="resultChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('resultChart').getContext('2d');
        const data = @json($data);
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: data.map(i => i.result),
                datasets: [{
                    data: data.map(i => i.count),
                    backgroundColor: ['#28a745', '#dc3545'],
                }]
            }
        });
    </script>
    @endpush
@endsection
