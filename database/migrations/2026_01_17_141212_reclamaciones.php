<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reclamaciones', function (Blueprint $table) {
    $table->id();
    $table->string('codigo')->unique();

    // Consumidor
    $table->string('nombres');
    $table->string('documento_tipo');
    $table->string('documento_numero');
    $table->string('direccion');
    $table->string('telefono')->nullable();
    $table->string('email');

    // Reclamo
    $table->enum('tipo', ['queja', 'reclamo']);
    $table->string('producto_servicio');
    $table->decimal('monto', 10, 2)->nullable();
    $table->text('descripcion');
    $table->text('pedido');

    // Proveedor
    $table->string('razon_social');
    $table->string('ruc');
    $table->string('direccion_local');

    // Gestión
    $table->text('respuesta')->nullable();
    $table->enum('estado', ['pendiente', 'respondido'])->default('pendiente');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};