<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pesanan_id')
                  ->unique()
                  ->constrained('pesanan')
                  ->restrictOnDelete();

            $table->foreignId('dibuat_oleh')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('dikonfirmasi_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->string('kode_tagihan', 30)
                  ->unique();

            $table->decimal('subtotal_layanan', 14, 2);

            $table->decimal('biaya_jemput', 12, 2)
                  ->default(0);

            $table->decimal('biaya_antar', 12, 2)
                  ->default(0);

            $table->decimal('total_tagihan', 14, 2);

            $table->string('status', 30)
                  ->default('menunggu_persetujuan');

            $table->timestamp('tanggal_tagihan')
                  ->useCurrent();

            $table->timestamp('tanggal_konfirmasi')
                  ->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
