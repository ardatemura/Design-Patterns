<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Patterns\State\OrderStateFactory;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'revenue'    => Order::whereIn('status', ['paid', 'shipped', 'delivered'])->sum('amount'),
            'orderCount' => Order::count(),
            'pending'    => Order::where('status', 'pending')->count(),
            'customers'  => User::where('is_admin', false)->count(),
            'lowStock'   => Product::where('stock', '<=', 5)->orderBy('stock')->get(),
            'recent'     => Order::latest()->take(5)->get(),
            'top'        => OrderItem::selectRaw('name, sum(quantity) as total')->groupBy('name')->orderByDesc('total')->take(5)->get(),
            'labels'     => OrderStateFactory::labels(),
        ]);
    }
}
