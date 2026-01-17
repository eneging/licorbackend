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
    Schema::create('order_items', function (Blueprint $table) {
        $table->id();

        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->foreignId('product_id')->constrained()->cascadeOnDelete();

        $table->string('product_name');      // Copia del nombre
        $table->decimal('price', 10, 2);     // Copia del precio
        $table->decimal('commission', 10, 2); // Copia de la comisión

        $table->integer('quantity');
        $table->decimal('subtotal', 10, 2);
        $table->decimal('commission_subtotal', 10, 2);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};