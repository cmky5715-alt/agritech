<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->string('nama_kurir', 100);
            $table->string('plat_kendaraan', 15)->nullable();
            $table->date('tanggal_kirim');
            $table->date('tanggal_tiba')->nullable();
            $table->enum('status_kirim', ['dalam_perjalanan', 'tiba', 'tertunda'])->default('dalam_perjalanan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
    }
};