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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('customer_name')->nullable();

            $table->decimal('subtotal', 15, 2)->default(0);   // total jual
            $table->decimal('total_cost', 15, 2)->default(0); // total modal
            $table->decimal('expense', 15, 2)->default(0);    // bensin / kirim
            $table->decimal('profit', 15, 2)->default(0);     // keuntungan

            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
