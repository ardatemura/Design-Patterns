<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('customer_name');
            $t->string('customer_email');
            $t->text('address');
            $t->string('shipping_method');
            $t->decimal('shipping_cost', 10, 2)->default(0);
            $t->string('coupon_code')->nullable();
            $t->decimal('discount', 10, 2)->default(0);
            $t->decimal('amount', 10, 2);              // ödenecek toplam
            $t->string('payment_method');
            $t->string('payment_reference')->nullable();
            $t->string('status')->default('pending');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};
