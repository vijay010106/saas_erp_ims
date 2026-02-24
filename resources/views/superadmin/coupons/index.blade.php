@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Discount Coupons</h4>
            <div class="page-title-right">
                <a href="{{ route('superadmin.coupons.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Add New Coupon
                </a>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<div class="card mt-3">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle table-nowrap table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Usage</th>
                        <th>Limit</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>
                            <td><strong>{{ $coupon->code }}</strong></td>
                            <td><span class="badge bg-secondary">{{ ucfirst($coupon->type) }}</span></td>
                            <td>{{ $coupon->type === 'percentage' ? $coupon->value . '%' : '₹' . $coupon->value }}</td>
                            <td>{{ $coupon->used_count }}</td>
                            <td>{{ $coupon->usage_limit ?? 'Unlimited' }}</td>
                            <td>{{ $coupon->expiry_date ? $coupon->expiry_date->format('M d, Y') : 'Never' }}</td>
                            <td>
                                @if($coupon->isValid())
                                    <span class="badge bg-success">Valid</span>
                                @else
                                    <span class="badge bg-danger">Invalid/Expired</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('superadmin.coupons.edit', $coupon) }}" class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil"></i></a>
                                <form action="{{ route('superadmin.coupons.destroy', $coupon) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-soft-danger" onclick="return confirm('Are you sure you want to delete this coupon?')"><i class="mdi mdi-delete"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No coupons found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $coupons->links() }}
        </div>
    </div>
</div>
@endsection
