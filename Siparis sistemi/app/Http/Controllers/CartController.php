<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(CartService $cart)
    {
        return view('cart.index', ['items' => $cart->items(), 'subtotal' => $cart->subtotal()]);
    }

    public function add(Product $product, CartService $cart)
    {
        $cart->add($product);
        return back()->with('ok', "{$product->name} sepete eklendi.");
    }

    public function update(Request $request, Product $product, CartService $cart)
    {
        $cart->set($product, (int) $request->input('qty', 0));
        return back();
    }
}
