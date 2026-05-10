<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('produk_id');

            $table->unsignedBigInteger('penjual_id');

            $table->string('nama_produk', 150);

            $table->text('deskripsi_produk')->nullable();

            $table->decimal('harga', 12, 2);

            $table->integer('stok');

            $table->decimal('rating_rata2', 3, 2)
                  ->default(0);

            $table->timestamp('tanggal_dibuat')
                  ->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};