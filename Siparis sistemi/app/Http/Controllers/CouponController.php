<?php
namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Patterns\Strategy\DiscountService;
use Illuminate\Http\Request;

/** Yönetim: kupon tanımlama. Türler DiscountService (Strategy) üzerinden gelir. */
class CouponController extends Controller
{
    public function index(DiscountService $discounts)
    {
        return view('admin.coupons.index', ['coupons' => Coupon::latest()->get(), 'types' => $discounts->types()]);
    }

    public function store(Request $request, DiscountService $discounts)
    {
        $request->merge(['code' => strtoupper(trim((string) $request->code))]);
        $data = $request->validate([
            'code' => 'required|alpha_num|max:30|unique:coupons,code',
            'type' => 'required|in:' . implode(',', array_keys($discounts->types())),
            'value' => 'nullable|numeric|min:0', 'min_total' => 'nullable|numeric|min:0',
        ]);
        $data['value'] = $data['value'] ?? 0;
        $data['min_total'] = $data['min_total'] ?? 0;

        if ($data['type'] === 'percent' && ($data['value'] <= 0 || $data['value'] > 100)) {
            return back()->withErrors('Yüzde indirim 1 ile 100 arasında olmalı.')->withInput();
        }
        if ($data['type'] === 'fixed' && $data['value'] <= 0) {
            return back()->withErrors('Sabit indirim tutarı 0\'dan büyük olmalı.')->withInput();
        }
        Coupon::create($data);
        return back()->with('ok', 'Kupon eklendi.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('ok', 'Kupon silindi.');
    }
}
