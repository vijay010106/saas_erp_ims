<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Modules\SuperAdmin\Repositories\CouponRepository;
use App\Modules\SuperAdmin\Requests\StoreCouponRequest;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    protected CouponRepository $couponRepo;

    public function __construct(CouponRepository $couponRepo)
    {
        $this->couponRepo = $couponRepo;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'type']);
        $coupons = $this->couponRepo->getAllPaginated($filters, 10);
        
        return view('superadmin.coupons.index', compact('coupons', 'filters'));
    }

    public function create()
    {
        return view('superadmin.coupons.create');
    }

    public function store(StoreCouponRequest $request)
    {
        $this->couponRepo->create($request->validated());
        
        return redirect()->route('superadmin.coupons.index')
                         ->with('success', 'Coupon created successfully.');
    }

    public function edit(Coupon $coupon)
    {
        return view('superadmin.coupons.edit', compact('coupon'));
    }

    public function update(StoreCouponRequest $request, Coupon $coupon)
    {
        $this->couponRepo->update($coupon, $request->validated());
        
        return redirect()->route('superadmin.coupons.index')
                         ->with('success', 'Coupon updated successfully.');
    }

    public function destroy(Coupon $coupon)
    {
        $this->couponRepo->delete($coupon);
        
        return redirect()->route('superadmin.coupons.index')
                         ->with('success', 'Coupon deleted successfully.');
    }
}
