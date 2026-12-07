<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antar_jemput', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pelanggan_id')
                  ->constrained('pelanggan')
                  ->restrictOnDelete();

            $table->foreignId('pesanan_id')
                  ->constrained('pesanan')
                  ->restrictOnDelete();

            $table->foreignId('dibuat_oleh')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('diproses_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->string('jenis', 20);

            $table->text('alamat');

            $table->string('no_hp', 20);

            $table->timestamp('jadwal');

            $table->decimal('biaya', 12, 2)
                  ->default(5000);

            $table->string('status', 30)
                  ->default('menunggu_konfirmasi');

            $table->text('catatan')->nullable();

            $table->timestamp('waktu_konfirmasi')
                  ->nullable();

            $table->timestamp('waktu_selesai')
                  ->nullable();

            $table->timestamps();

            $table->unique(['pesanan_id', 'jenis']);

            $table->index('status');
            $table->index('jadwal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antar_jemput');
    }
};
