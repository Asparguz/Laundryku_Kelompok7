<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_status', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pesanan_id')
                  ->constrained('pesanan')
                  ->restrictOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->string('status_sebelumnya', 50)
                  ->nullable();

            $table->string('status_baru', 50);

            $table->text('catatan')
                  ->nullable();

            $table->timestamp('waktu_perubahan')
                  ->useCurrent();

            $table->timestamps();

            $table->index([
                'pesanan_id',
                'waktu_perubahan'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status');
    }
};
