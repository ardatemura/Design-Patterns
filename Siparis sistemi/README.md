# Mağaza – Strategy, State, Observer (Laravel)

Küçük bir alışveriş sitesi: ürün listesi/arama/kategori, sepet, ödeme sayfası, stok yönetimi ve sipariş yönetim paneli.

## Hızlı kurulum (Windows)
Laravel projesi `C:\Users\adrie\magaza` içinde hazırsa zip'i ayıkla ve `kur.bat` dosyasına çift tıkla. Dosyaları kopyalar, Observer kaydı dahil her şeyi hazırlar, veritabanını kurar ve siteyi açar.

## Elle kurulum
1. `composer create-project laravel/laravel magaza`
2. Zip içindeki `app/`, `database/`, `resources/`, `routes/`, `tests/` klasörlerini projeye kopyala (varsa üzerine yaz).
3. `app/Providers/AppServiceProvider.php` içindeki `boot()` metnine şunu ekle (**bir kez**):
   `Order::observe(OrderObserver::class);` (use satırları: `App\Models\Order`, `App\Observers\OrderObserver`)
4. `.env`: `DB_CONNECTION=sqlite`, `MAIL_MAILER=log`
5. `php artisan migrate:fresh --seed` → `php artisan serve`
   - Mağaza: http://127.0.0.1:8000  · Yönetim: http://127.0.0.1:8000/orders
6. `php artisan test`

E-postalar `storage/logs/laravel.log` dosyasına yazılır.

## Giriş bilgileri (seeder ile gelir)
- Yönetici: `admin@magaza.test` / `password` (panel: `/admin`)
- Müşteri: `musteri@magaza.test` / `password` (Siparişlerim: `/account/orders`)
Müşteriler kayıt olabilir. Ödeme, ödeme sayfasında Strategy ile hemen alınır; kart reddedilirse sipariş `pending` kalır ve müşteri "Siparişlerim"den tekrar dener.

## Veri girişi (yönetim)
- Ürünler: `/admin/products` (ekle, düzenle, sil, stok güncelle)
- Kuponlar: `/admin/coupons` (yüzde, sabit tutar, ücretsiz kargo)
- Siparişler: `/orders`
Örnek kuponlar: `HOSGELDIN10`, `INDIRIM100` (en az 500 TL), `KARGOBEDAVA`.

## Akış
Ürün → sepet → ödeme sayfası (adres, **kargo**, **ödeme** seçimi) → sipariş (`pending`, stok düşer) → yönetim panelinde
Öde → Kargola → Teslim et. Pending/Paid durumunda iptal edilebilir (stok iade edilir).

## Desenler
- **Strategy (üç ayrı yerde)**
  - Ödeme: `CreditCardPayment`, `BankTransferPayment`, `CashOnDeliveryPayment` → `PaymentService`. Kart için 50.000 TL limiti vardır.
  - Kargo: `StandardShipping` (500 TL üzeri ücretsiz), `ExpressShipping`, `StorePickupShipping` → `ShippingService`. Ücret kuralı her yöntemde farklıdır; yeni yöntem eklemek yeni bir sınıf eklemektir.
  - İndirim (kupon): `PercentDiscount`, `FixedDiscount`, `FreeShippingDiscount` → `DiscountService`.
- **State** (`app/Patterns/State`): `Pending → Paid → Shipped → Delivered` ve `Cancelled`. Geçiş kuralları durum sınıflarındadır, geçersiz geçiş `DomainException` fırlatır.
- **Observer** (`app/Observers/OrderObserver.php`): sipariş oluşunca/durumu değişince e-posta, durum geçmişi kaydı ve iptalde stok iadesi.

## Sınıf ilişkisi
```mermaid
classDiagram
  PaymentStrategy <|.. CreditCardPayment
  PaymentStrategy <|.. BankTransferPayment
  PaymentStrategy <|.. CashOnDeliveryPayment
  PaymentService o-- PaymentStrategy
  ShippingStrategy <|.. StandardShipping
  ShippingStrategy <|.. ExpressShipping
  ShippingStrategy <|.. StorePickupShipping
  ShippingService o-- ShippingStrategy
  OrderState <|-- PendingState
  OrderState <|-- PaidState
  OrderState <|-- ShippedState
  OrderState <|-- DeliveredState
  OrderState <|-- CancelledState
  Order --> OrderState : state()
  PendingState ..> PaymentService : pay()
  CheckoutController ..> ShippingService
  CheckoutController ..> CartService
  OrderObserver ..> Order : created / updated
  Order "1" --> "*" OrderItem
  Order "1" --> "*" OrderHistory
```
