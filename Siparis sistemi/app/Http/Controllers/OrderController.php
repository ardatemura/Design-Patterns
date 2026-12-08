<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Patterns\State\OrderStateFactory;
use App\Patterns\Strategy\PaymentService;
use DomainException;

/** Yönetim paneli: sipariş listesi ve durum geçişleri. */
class OrderController extends Controller
{
    public function index(PaymentService $payments)
    {
        return view('orders.index', [
            'orders'  => Order::with('items')->latest()->get(),
            'methods' => $payments->methods(),
            'labels'  => OrderStateFactory::labels(),
            'counts'  => Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Order $order, PaymentService $payments)
    {
        return view('orders.show', [
            'order'   => $order->load(['histories', 'items']),
            'methods' => $payments->methods(),
            'labels'  => OrderStateFactory::labels(),
        ]);
    }

    public function transition(Order $order, string $action, PaymentService $payments)
    {
        try {
            $state = $order->state();
            match ($action) {
                'pay'     => $state->pay($payments),
                'ship'    => $state->ship(),
                'deliver' => $state->deliver(),
                'cancel'  => $state->cancel(),
            };
        } catch (DomainException $e) {
            return back()->withErrors($e->getMessage());
        }
        return back()->with('ok', "Sipariş #{$order->id} güncellendi.");
    }
}
