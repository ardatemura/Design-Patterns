<?php
namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Kablosuz Kulaklık', 'Elektronik', 1499.90, 25], ['Akıllı Saat', 'Elektronik', 2899.00, 12],
            ['Bluetooth Hoparlör', 'Elektronik', 799.50, 30], ['Powerbank 20000 mAh', 'Elektronik', 649.00, 40],
            ['Pamuklu Tişört', 'Giyim', 249.90, 60], ['Kot Pantolon', 'Giyim', 699.00, 35],
            ['Spor Ayakkabı', 'Giyim', 1899.00, 18], ['Kışlık Mont', 'Giyim', 2499.00, 8],
            ['Seramik Kupa Seti', 'Ev', 329.00, 50], ['Nevresim Takımı', 'Ev', 899.00, 20],
            ['Masa Lambası', 'Ev', 459.90, 15], ['Roman: Sessiz Ev', 'Kitap', 129.00, 100],
        ];
        foreach ($rows as [$name, $cat, $price, $stock]) {
            Product::create(['name' => $name, 'category' => $cat, 'price' => $price, 'stock' => $stock,
                'description' => "$name – seçili ürünlerde hızlı teslimat."]);
        }
        User::unguarded(function () {
            User::create(['name' => 'Yönetici', 'email' => 'admin@magaza.test', 'password' => Hash::make('password'), 'is_admin' => true]);
            User::create(['name' => 'Örnek Müşteri', 'email' => 'musteri@magaza.test', 'password' => Hash::make('password')]);
        });
        Coupon::create(['code' => 'HOSGELDIN10', 'type' => 'percent', 'value' => 10]);
        Coupon::create(['code' => 'INDIRIM100', 'type' => 'fixed', 'value' => 100, 'min_total' => 500]);
        Coupon::create(['code' => 'KARGOBEDAVA', 'type' => 'free_shipping']);
    }
}
