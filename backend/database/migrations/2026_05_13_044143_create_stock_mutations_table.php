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
        Schema::create('stock_mutations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('product_id')->constrained()->restrictOnDelete();
        $table->foreignId('user_id')->constrained()->restrictOnDelete(); // Siapa yang ubah stok
        
        $table->enum('type', ['in', 'out'])->comment('in = masuk, out = keluar');
        $table->integer('qty');
        
        // Polymorphic relation untuk mencatat transaksi sumber (misal dari POS atau Pembelian)
        $table->string('reference_type')->nullable();
        $table->unsignedBigInteger('reference_id')->nullable();
        
        $table->string('description'); // Contoh: "Restock bahan baku sarapan pagi", "Barang rusak"
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};
