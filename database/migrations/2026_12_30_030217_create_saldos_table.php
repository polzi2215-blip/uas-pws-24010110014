<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saldos', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tabel nasabah
            $table->foreignId('nasabah_id')
                  ->unique()
                  ->constrained('nasabahs')
                  ->cascadeOnDelete();

            // Jumlah saldo nasabah
            $table->decimal('saldo', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saldos');
    }
};