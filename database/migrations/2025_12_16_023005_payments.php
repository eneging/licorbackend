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
        Schema::create('payments', function (Blueprint $table) {
    $table->id();

    $table->foreignId('order_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->string('provider'); // izipay
    $table->string('wallet')->nullable(); // yape | plin

    $table->enum('status', [
        'pending',
        'approved',
        'rejected',
    ])->default('pending');

    $table->decimal('amount', 10, 2);

    $table->string('transaction_id')->nullable();
    $table->json('raw_response')->nullable();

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