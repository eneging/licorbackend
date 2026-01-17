<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
   
       
        public function up(): void
{
    Schema::table('order_items', function (Blueprint $table) {

        // NO renombrar nada si ya existe commission_total

        if (!Schema::hasColumn('order_items', 'commission')) {
            $table->decimal('commission', 10, 2)->after('price');
        }

        if (!Schema::hasColumn('order_items', 'subtotal')) {
            $table->decimal('subtotal', 10, 2)->after('quantity');
        }
    });
}
    
};