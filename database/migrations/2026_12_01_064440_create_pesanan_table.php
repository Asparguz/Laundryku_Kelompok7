<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();

            $table->string('kode_pesanan', 30)->unique();

            $table->foreignId('pelanggan_id')
                  ->constrained('pelanggan')
                  ->restrictOnDelete();

            $table->foreignId('dibuat_oleh')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->timestamp('tanggal_pesanan')
                  ->useCurrent();

            $table->string('metode_penerimaan', 30)
                  ->default('datang_langsung');

            $table->string('metode_pengembalian', 30)
                  ->default('ambil_sendiri');

            $table->string('status', 50)
                  ->default('menunggu_konfirmasi');

            $table->timestamp('estimasi_selesai')
                  ->nullable();

            $table->timestamp('tanggal_selesai')
                  ->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('tanggal_pesanan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
