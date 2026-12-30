<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_setorans', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel setoran
            $table->foreignId('setoran_id')
                  ->constrained('setorans')
                  ->cascadeOnDelete();

            // Relasi ke tabel jenis sampah
            $table->foreignId('jenis_sampah_id')
                  ->constrained('jenis_sampahs')
                  ->restrictOnDelete();

            $table->decimal('berat_kg', 10, 2);
            $table->decimal('harga_per_kg', 12, 2);
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_setorans');
    }
};