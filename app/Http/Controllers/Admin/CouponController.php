<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CouponDescriptionService;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CouponController extends Controller
{
    /**
     * Kupon listesi
     */
    public function index()
    {
        $coupons = Coupon::latest()->paginate(20);

        return view('admin.coupons.index', compact('coupons'));
    }

    /**
     * Kupon oluşturma formu
     */
    public function create()
    {
        return view('admin.coupons.create');
    }

    /**
     * Kupon kaydet
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'nullable|string|unique:coupons,code',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',

            'currency' => 'nullable|in:TRY,USD,EUR',

            'max_discount_amount' => 'nullable|numeric|min:0',
            'min_cart_amount' => 'nullable|numeric|min:0',

            'usage_limit' => 'nullable|integer|min:1',
            'usage_per_user' => 'nullable|integer|min:1',

            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',

            'is_active' => 'nullable|boolean',
            'description' => 'nullable|string',
        ]);

        /*
    |--------------------------------------------------------------------------
    | NORMALIZATION
    |--------------------------------------------------------------------------
    */

        // Checkbox fix
        $data['is_active'] = $request->has('is_active');

        // Kod yoksa üret
        if (empty($data['code'])) {
            $data['code'] = strtoupper(Str::random(8));
        }

        /*
    |--------------------------------------------------------------------------
    | TYPE BASED RULES
    |--------------------------------------------------------------------------
    */

        // Percent kuponda currency gereksiz
        if ($data['type'] === 'percent') {
            $data['currency'] = null;
        }

        // Fixed kuponda currency zorunlu
        if ($data['type'] === 'fixed' && empty($data['currency'])) {
            return back()
                ->withErrors(['currency' => 'Sabit kupon için para birimi zorunludur.'])
                ->withInput();
        }

    /*
    |--------------------------------------------------------------------------
    | AUTO DESCRIPTION (FORCE)
    |--------------------------------------------------------------------------
    */

    unset($data['description']);

    $data['description'] = CouponDescriptionService::generateAll($data);

        /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

        Coupon::create($data);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Kupon başarıyla oluşturuldu.');
    }

    /**
     * Kupon düzenleme formu
     */
    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    /**
     * Kupon güncelle
     */
    public function update(Request $request, Coupon $coupon)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:coupons,code,' . $coupon->id,
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
            'currency' => 'nullable|in:TRY,USD,EUR',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'min_cart_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'usage_per_user' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $coupon->update($data);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Kupon güncellendi.');
    }

    /**
     * Kupon sil (soft delete)
     */
    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Kupon silindi.');
    }
}
