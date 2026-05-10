<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjual', function (Blueprint $table) {
            $table->id('penjual_id');

            $table->string('nama_lengkap', 100);
            $table->string('nomor_telepon', 15);

            $table->string('email', 100)->unique();
            $table->string('password');

            $table->string('nama_toko', 100);

            $table->string('alamat_toko', 255)->nullable();

            $table->text('deskripsi_toko')->nullable();

            $table->string('jasa_pengiriman', 100)->nullable();

            $table->string('qris_code', 255)->nullable();

            $table->enum('status', ['aktif', 'nonaktif'])
                  ->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjual');
    }
};