# Design-Patterns
<div align="center">

# 📦 Laravel Sipariş ve Ödeme Yönetimi (Design Patterns)

**PHP & Laravel üzerinde State, Strategy, Factory ve Observer tasarım desenlerinin gerçek dünya senaryosu ile uygulanması.**

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![SQLite/MySQL](https://img.shields.io/badge/Database-SQLite%20%7C%20MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tests](https://img.shields.io/badge/Feature_Tests-Passing-2ea44f?style=for-the-badge)

</div>

---

## 🎯 Proje Hakkında

Bu proje, klasik e-ticaret sipariş yaşam döngüsündeki karmaşık `if-else` ve `switch-case` bloklarını ortadan kaldırmak amacıyla **Nesne Yönelimli Tasarım Desenleri (Design Patterns)** kullanılarak geliştirilmiştir.

Uygulama üzerinden yeni sipariş oluşturulabilir, farklı ödeme yöntemleri dinamik olarak seçilebilir, sipariş durumu kurallı bir şekilde ilerletilebilir ve her durum değişikliği otomatik olarak tarihçe tablosuna kaydedilir.

---

## 🧩 Kullanılan Tasarım Desenleri

| Tasarım Deseni | Proje Dizini | Çözülen Problem ve Kullanım Amacı |
| :--- | :--- | :--- |
| **Strategy Pattern** | `app/Patterns/Strategy/` | Kredi Kartı, Havale/EFT ve Kapıda Ödeme algoritmalarını birbirinden ayırır ve çalışma zamanında (`PaymentService`) dinamik seçim sağlar. |
| **State Pattern** | `app/Patterns/State/` | Siparişin `Beklemede ➔ Ödendi ➔ Kargoda ➔ Teslim Edildi / İptal` durum geçişlerini ve her duruma özel iş kurallarını izole eder. |
| **Factory Pattern** | `app/Patterns/State/OrderStateFactory.php` | Siparişin mevcut durum metnine göre ilgili State sınıfının (`PendingState`, `PaidState` vb.) nesnesini merkezi olarak üretir. |
| **Observer Pattern** | `app/Observers/OrderObserver.php` | `Order` modeli üzerinde gerçekleşen oluşturulma ve durum güncelleme olaylarını dinleyerek `order_histories` tablosuna otomatik log kaydı düşer. |
| **MVC & DI** | `app/Http/Controllers/OrderController.php` | Veri katmanı (`Order`, `OrderHistory`), arayüz (`Blade`) ve iş akışını ayırır; servis bağımlılıklarını kurucu metot üzerinden enjekte eder. |

---

## 📂 Proje Dizin Yapısı

```text
├── app/
│   ├── Http/Controllers/
│   │   └── OrderController.php          # Sipariş listeleme, ödeme ve durum yönetimi
│   ├── Models/
│   │   ├── Order.php                    # Sipariş modeli
│   │   └── OrderHistory.php             # Sipariş durum geçmişi modeli
│   ├── Observers/
│   │   └── OrderObserver.php            # Durum değişikliklerini otomatik loglayan gözlemci
│   ├── Patterns/
│   │   ├── State/                       # Sipariş durum sınıfları ve OrderStateFactory
│   │   └── Strategy/                    # Ödeme stratejileri ve PaymentService
│   └── Providers/
│       └── AppServiceProvider.php       # OrderObserver kayıt noktası
├── database/migrations/                 # orders ve order_histories tabloları
├── resources/views/orders/              # Blade arayüz şablonları (index & show)
├── routes/web.php                       # Uygulama rotaları
└── tests/Feature/OrderPatternsTest.php  # Tasarım desenleri doğrulama testleri
