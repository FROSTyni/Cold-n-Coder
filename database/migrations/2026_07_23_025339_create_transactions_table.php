<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            // Menyambungkan dengan tabel items
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            // Menandai apakah ini barang masuk atau keluar
            $table->enum('type', ['masuk', 'keluar']);
            // Jumlah barang
            $table->integer('quantity');
            // Catatan (misal: "Dari supplier A" atau "Terjual ke B")
            $table->string('notes')->nullable();
            // Menyimpan siapa yang mencatat transaksi
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};