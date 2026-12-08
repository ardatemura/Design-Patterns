<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('type');                          // percent | fixed | free_shipping
            $t->decimal('value', 10, 2)->default(0);
            $t->decimal('min_total', 10, 2)->default(0); // en az sepet tutarı
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('coupons'); }
};
