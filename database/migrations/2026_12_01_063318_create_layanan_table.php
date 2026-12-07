<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_layanan_id')
                  ->constrained('kategori_layanan')
                  ->restrictOnDelete();

            $table->string('nama', 100);
            $table->text('deskripsi')->nullable();
            $table->decimal('tarif', 12, 2);
            $table->string('satuan', 10)->default('kg');
            $table->integer('estimasi_jam');
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->unique([
                'kategori_layanan_id',
                'nama'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
