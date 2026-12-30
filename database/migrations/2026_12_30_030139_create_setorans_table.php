<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setorans', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tabel nasabah
            $table->foreignId('nasabah_id')
                  ->constrained('nasabahs')
                  ->cascadeOnDelete();

            $table->string('kode_setoran')->unique();
            $table->date('tanggal_setoran');

            $table->decimal('total_berat', 10, 2)->default(0);
            $table->decimal('total_nilai', 15, 2)->default(0);

            $table->enum('status', [
                'menunggu',
                'diterima',
                'ditolak'
            ])->default('menunggu');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setorans');
    }
};