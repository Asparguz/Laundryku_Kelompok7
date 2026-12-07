<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tagihan_id')
                  ->unique()
                  ->constrained('tagihan')
                  ->restrictOnDelete();

            $table->foreignId('dibuat_oleh')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('dikonfirmasi_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->string('kode_pembayaran', 30)
                  ->unique();

            $table->string('metode_pembayaran', 30);

            $table->decimal('nominal', 14, 2);

            $table->string('bukti_pembayaran')
                  ->nullable();

            $table->string('status', 30)
                  ->default('menunggu_verifikasi');

            $table->timestamp('tanggal_pengajuan')
                  ->useCurrent();

            $table->timestamp('tanggal_pembayaran')
                  ->nullable();

            $table->timestamp('tanggal_konfirmasi')
                  ->nullable();

            $table->text('catatan')
                  ->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('tanggal_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
