<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->q, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->when($request->category, fn ($q, $v) => $q->where('category', $v))
            ->orderBy('name')->get();

        return view('shop.index', [
            'products'   => $products,
            'categories' => Product::distinct()->orderBy('category')->pluck('category'),
        ]);
    }
}
