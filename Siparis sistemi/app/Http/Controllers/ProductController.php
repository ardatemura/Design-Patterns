<?php
namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

/** Yönetim: ürün ekleme, düzenleme, silme. */
class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:150', 'category' => 'required|string|max:60',
            'description' => 'nullable|string|max:1000', 'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ];
    }

    public function index()
    {
        return view('admin.products.index', ['products' => Product::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product(), 'categories' => Product::distinct()->pluck('category')]);
    }

    public function store(Request $request)
    {
        Product::create($request->validate($this->rules()));
        return redirect('/admin/products')->with('ok', 'Ürün eklendi.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Product::distinct()->pluck('category')]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->validate($this->rules()));
        return redirect('/admin/products')->with('ok', 'Ürün güncellendi.');
    }

    public function destroy(Product $product)
    {
        if (OrderItem::where('product_id', $product->id)->exists()) {
            return back()->withErrors('Bu ürün siparişlerde kullanıldığı için silinemez. Stoğu 0 yapabilirsin.');
        }
        $product->delete();
        return back()->with('ok', 'Ürün silindi.');
    }
}
