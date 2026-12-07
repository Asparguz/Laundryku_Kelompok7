<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pesanan_id')
                  ->constrained('pesanan')
                  ->cascadeOnDelete();

            $table->foreignId('layanan_id')
                  ->constrained('layanan')
                  ->restrictOnDelete();

            $table->string('nama_layanan', 100);

            $table->decimal('tarif', 12, 2);

            $table->string('satuan', 10);

            $table->decimal('jumlah', 10, 2)
                  ->nullable();

            $table->decimal('subtotal', 14, 2)
                  ->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
