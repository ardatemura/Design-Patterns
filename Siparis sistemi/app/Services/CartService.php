<?php
namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/** Oturum (session) tabanlı sepet: [ürün_id => adet] */
class CartService
{
    private const KEY = 'cart';

    public function raw(): array { return session(self::KEY, []); }

    public function add(Product $p, int $qty = 1): void
    {
        $cart = $this->raw();
        $n = min(($cart[$p->id] ?? 0) + $qty, $p->stock);
        if ($n > 0) { $cart[$p->id] = $n; session([self::KEY => $cart]); }
    }

    public function set(Product $p, int $qty): void
    {
        $cart = $this->raw();
        if ($qty <= 0) { unset($cart[$p->id]); } else { $cart[$p->id] = min($qty, $p->stock); }
        session([self::KEY => $cart]);
    }

    public function items(): Collection
    {
        $cart = $this->raw();
        return Product::whereIn('id', array_keys($cart))->get()->map(fn ($p) => (object) [
            'product' => $p, 'qty' => $cart[$p->id], 'line' => $p->price * $cart[$p->id],
        ]);
    }

    public function subtotal(): float { return (float) $this->items()->sum('line'); }
    public function count(): int      { return array_sum($this->raw()); }
    public function clear(): void     { session()->forget(self::KEY); }
}
