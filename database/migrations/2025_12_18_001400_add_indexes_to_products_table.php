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
        Schema::table('products', function (Blueprint $table) {
            // Agregamos los índices para acelerar las búsquedas
            $table->index('name');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Eliminamos los índices si revertimos la migración
            // Laravel buscará índices llamados 'products_name_index' y 'products_is_active_index'
            $table->dropIndex(['name']);
            $table->dropIndex(['is_active']);
        });
    }
};