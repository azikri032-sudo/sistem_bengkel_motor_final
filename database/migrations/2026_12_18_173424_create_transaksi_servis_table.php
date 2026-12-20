<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_servis', function (Blueprint $table) {
            $table->id('id_transaksi');

            $table->unsignedBigInteger('id_kendaraan');
            $table->unsignedBigInteger('id_mekanik');
            $table->unsignedBigInteger('id_jenis_servis');

            $table->date('tanggal_servis');
            $table->text('keluhan')->nullable();
            $table->decimal('total_biaya', 12, 2);

            $table->enum('status', [
                'menunggu',
                'dikerjakan',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->enum('status_pembayaran', [
                'sudah_dibayar'
            ])->default('sudah_dibayar');

            $table->dateTime('tanggal_pembayaran');

            $table->timestamps();

            $table->foreign('id_kendaraan')
                  ->references('id_kendaraan')
                  ->on('kendaraan')
                  ->onDelete('cascade');

            $table->foreign('id_mekanik')
                  ->references('id_mekanik')
                  ->on('mekanik')
                  ->onDelete('cascade');

            $table->foreign('id_jenis_servis')
                  ->references('id_jenis_servis')
                  ->on('jenis_servis')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_servis');
    }
};