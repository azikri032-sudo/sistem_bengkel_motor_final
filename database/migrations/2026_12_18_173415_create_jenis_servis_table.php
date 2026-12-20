<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_servis', function (Blueprint $table) {
            $table->id('id_jenis_servis');
            $table->string('nama_servis');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_servis', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_servis');
    }
};