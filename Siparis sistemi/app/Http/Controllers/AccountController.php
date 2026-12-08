<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Patterns\State\OrderStateFactory;
use App\Patterns\Strategy\PaymentService;
use DomainException;

/** Müşterinin kendi siparişlerini görmesi, ödemesi ve iptal etmesi. */
class AccountController extends Controller
{
    public function orders()
    {
        return view('account.orders', [
            'orders' => Order::where('user_id', auth()->id())->with(['items', 'histories'])->latest()->get(),
            'labels' => OrderStateFactory::labels(),
        ]);
    }

    public function pay(Order $order, PaymentService $payments)
    {
        return $this->run($order, fn () => $order->state()->pay($payments), 'Ödeme alındı.');
    }

    public function cancel(Order $order)
    {
        return $this->run($order, fn () => $order->state()->cancel(), 'Sipariş iptal edildi.');
    }

    private function run(Order $order, callable $action, string $okMessage)
    {
        abort_unless($order->user_id === auth()->id(), 404);   // başkasının siparişine erişilemez
        try {
            $action();
        } catch (DomainException $e) {
            return back()->withErrors($e->getMessage());
        }
        return back()->with('ok', $okMessage);
    }
}
