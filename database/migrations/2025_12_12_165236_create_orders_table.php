<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();

        // Datos del cliente
        $table->string('user_name');
        $table->string('user_phone');
        $table->string('user_address')->nullable();

        // Pago
        $table->string('payment_method'); // yape, plin, tarjeta
        $table->enum('status', ['pending', 'paid', 'delivered', 'cancelled'])
              ->default('pending');

        // Cupon
        $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();

        // Totales
        $table->decimal('subtotal', 10, 2);
        $table->decimal('discount', 10, 2)->default(0);
        $table->decimal('total', 10, 2);
        $table->decimal('commission_total', 10, 2)->default(0);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};