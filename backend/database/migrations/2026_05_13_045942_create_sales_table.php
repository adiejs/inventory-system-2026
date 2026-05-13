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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->comment('Kasir yang bertugas');
            // $table->foreignId('customer_id')->nullable()->constrained(); // Aktifkan jika nanti ada modul pelanggan
            
            $table->string('invoice_no')->unique();
            
            // Kalkulasi Harga (Gunakan Decimal untuk akurasi uang)
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2);
            
            // Pembayaran
            $table->string('payment_method')->default('cash'); // cash, qris, debit
            $table->decimal('paid_amount', 15, 2);
            $table->decimal('change_amount', 15, 2);
            
            $table->enum('status', ['completed', 'hold', 'canceled'])->default('completed');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
