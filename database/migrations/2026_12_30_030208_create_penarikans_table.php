<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penarikans', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tabel nasabah
            $table->foreignId('nasabah_id')
                  ->constrained('nasabahs')
                  ->cascadeOnDelete();

            $table->string('kode_penarikan')->unique();

            $table->date('tanggal_penarikan');

            $table->decimal('jumlah', 15, 2);

            $table->enum('status', [
                'menunggu',
                'berhasil',
                'ditolak'
            ])->default('menunggu');

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penarikans');
    }
};