@extends('layouts.app')
@section('title', 'Performance Reviews')

@push('styles')
<style>
.rating-bar { height: 8px; border-radius: 4px; background: #e9ecef; overflow: hidden; }
.rating-fill { height: 100%; border-radius: 4px; }
.grade-circle { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; font-weight: 800; color: white; }
.star-input { display: none; }
.star-label { font-size: 1.4rem; cursor: pointer; color: #dee2e6; transition:.1s; }
.star-label:hover, .star-label:hover ~ .star-label { color: #ffc107; }
.star-input:checked ~ .star-label { color: #ffc107; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Performance Reviews</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('hr.staff.index') }}">HR</a></li>
                <li class="breadcrumb-item active">Performance</li>
            </ul>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#reviewModal"><i class="fas fa-plus me-1"></i> New Review</button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- FILTER --}}
<div class="card mb-3"><div class="card-body py-2">
    <form method="GET" class="row g-2">
        <div class="col-md-3">
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Years</option>
                @foreach($years as $yr)
                <option value="{{ $yr }}" {{ request('year')==$yr?'selected':'' }}>{{ $yr }}</option>
                @endforeach
            </select>
        </div>
        @if(request('year'))<div class="col-md-2"><a href="{{ route('hr.performance') }}" class="btn btn-outline-secondary btn-sm">Clear ✕</a></div>@endif
    </form>
</div></div>

{{-- REVIEWS TABLE --}}
<div class="card">
    <div class="card-header fw-semibold">⭐ Performance Review Records</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover border-0 mb-0">
                <thead class="student-thread">
                    <tr>
                        <th>Staff</th>
                        <th>Period</th>
                        <th>Punctuality</th>
                        <th>Knowledge</th>
                        <th>Communication</th>
                        <th>Discipline</th>
                        <th>Teamwork</th>
                        <th class="text-center">Overall</th>
                        <th class="text-center">Grade</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $r)
                    @php
                        $gradeColors = ['A+'=>'#28a745','A'=>'#5cb85c','B+'=>'#17a2b8','B'=>'#4bc8e0','C'=>'#ffc107','D'=>'#fd7e14','F'=>'#dc3545'];
                        $gc = $gradeColors[$r->rating_grade] ?? '#6c757d';
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold small">{{ $r->staff->full_name }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ $r->staff->designation }}</div>
                        </td>
                        <td class="small">{{ $r->review_period }}</td>
                        @foreach(['punctuality','subject_knowledge','communication','discipline','teamwork'] as $cr)
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <span class="small fw-bold">{{ $r->$cr }}</span>
                                <div class="rating-bar flex-grow-1" style="width:60px">
                                    <div class="rating-fill" style="width:{{ ($r->$cr/10)*100 }}%; background:{{ $r->$cr>=7?'#28a745':($r->$cr>=5?'#ffc107':'#dc3545') }};"></div>
                                </div>
                            </div>
                        </td>
                        @endforeach
                        <td class="text-center">
                            <span class="fw-bold fs-6">{{ $r->overall_rating }}/10</span>
                        </td>
                        <td class="text-center">
                            <div class="grade-circle mx-auto" style="background: {{ $gc }}">{{ $r->rating_grade }}</div>
                        </td>
                        <td>
                            <form action="{{ route('hr.performance.destroy', $r->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Delete review?')"><i class="feather-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-5">
                        <i class="fas fa-star fa-2x mb-2 d-block opacity-25"></i>No reviews yet.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- REVIEW MODAL --}}
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">🌟 Performance Review</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('hr.performance.store') }}" method="POST" id="reviewForm">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Staff Member <span class="text-danger">*</span></label>
                            <select name="staff_id" class="form-select" required>
                                <option value="">Select Staff</option>
                                @foreach($allStaff as $s)
                                    <option value="{{ $s->id }}">{{ $s->full_name }} — {{ $s->designation }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Review Period <span class="text-danger">*</span></label>
                            <input type="text" name="review_period" class="form-control" required placeholder="e.g. Q1 2025, Annual 2024-25">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Year <span class="text-danger">*</span></label>
                            <input type="number" name="year" class="form-control" required value="{{ date('Y') }}">
                        </div>
                    </div>

                    {{-- RATING SLIDERS --}}
                    <div class="mt-3">
                        <h6 class="fw-bold mb-3">📊 Rate Each Category (0–10)</h6>
                        @foreach([
                            ['punctuality',         'Punctuality & Time Management'],
                            ['subject_knowledge',   'Subject Knowledge & Skills'],
                            ['communication',       'Communication & Reporting'],
                            ['discipline',          'Discipline & Professionalism'],
                            ['teamwork',            'Teamwork & Collaboration'],
                        ] as [$field, $label])
                        <div class="row align-items-center mb-2">
                            <div class="col-md-4 small fw-semibold">{{ $label }}</div>
                            <div class="col-md-6">
                                <input type="range" name="{{ $field }}" min="0" max="10" step="0.5"
                                       class="form-range rating-range" id="r-{{ $field }}" value="7"
                                       oninput="updateRating('{{ $field }}')">
                            </div>
                            <div class="col-md-2">
                                <span id="lbl-{{ $field }}" class="badge bg-primary">7.0</span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="row g-2 mt-2">
                        <div class="col-md-4">
                            <label class="form-label small">Strengths</label>
                            <textarea name="strengths" class="form-control form-control-sm" rows="2" placeholder="Key strengths..."></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Areas of Improvement</label>
                            <textarea name="areas_of_improvement" class="form-control form-control-sm" rows="2" placeholder="What to improve..."></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Reviewer Comments</label>
                            <textarea name="comments" class="form-control form-control-sm" rows="2" placeholder="General comments..."></textarea>
                        </div>
                    </div>

                    <div class="mt-3 p-3 bg-light rounded d-flex align-items-center gap-3">
                        <span class="fw-semibold">Estimated Overall:</span>
                        <span id="estimated-rating" class="fs-4 fw-bold text-primary">7.0 / 10</span>
                        <span id="estimated-grade" class="badge bg-primary fs-6">B+</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateRating(field) {
    const val = parseFloat(document.getElementById('r-' + field).value);
    document.getElementById('lbl-' + field).textContent = val.toFixed(1);
    recalcOverall();
}

function recalcOverall() {
    const fields = ['punctuality','subject_knowledge','communication','discipline','teamwork'];
    let sum = 0;
    fields.forEach(f => sum += parseFloat(document.getElementById('r-' + f).value));
    const avg = sum / fields.length;
    document.getElementById('estimated-rating').textContent = avg.toFixed(1) + ' / 10';
    // Grade
    let grade = 'F';
    if (avg >= 9) grade = 'A+'; else if (avg >= 8) grade = 'A'; else if (avg >= 7) grade = 'B+';
    else if (avg >= 6) grade = 'B'; else if (avg >= 5) grade = 'C'; else if (avg >= 4) grade = 'D';
    document.getElementById('estimated-grade').textContent = grade;
}
recalcOverall();
</script>
@endpush
