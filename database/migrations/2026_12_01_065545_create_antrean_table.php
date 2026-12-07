<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antrean', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pesanan_id')
                  ->unique()
                  ->constrained('pesanan')
                  ->restrictOnDelete();

            $table->foreignId('dibuat_oleh')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('diproses_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->string('nomor_antrean', 30)
                  ->unique();

            $table->integer('urutan');

            $table->date('tanggal_antrean');

            $table->string('status', 30)
                  ->default('menunggu');

            $table->timestamp('waktu_masuk')
                  ->useCurrent();

            $table->timestamp('waktu_mulai')
                  ->nullable();

            $table->timestamp('waktu_selesai')
                  ->nullable();

            $table->timestamps();

            $table->unique([
                'tanggal_antrean',
                'urutan'
            ]);

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrean');
    }
};
