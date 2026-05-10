<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel', function (Blueprint $table) {
            $table->id('artikel_id');

            $table->unsignedBigInteger('admin_id')->nullable();

            $table->string('judul', 150);

            $table->text('isi');

            $table->string('foto', 255)->nullable();

            $table->string('link_asli', 255)->nullable();

            $table->enum('status', ['aktif', 'nonaktif'])
                  ->default('aktif');

            $table->dateTime('tanggal_dibuat')
                  ->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel');
    }
};