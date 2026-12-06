<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distributor_id')->constrained('distributor')->onDelete('cascade');
            $table->foreignId('panen_id')->constrained('panen')->onDelete('cascade');
            $table->date('tanggal_pesan');
            $table->decimal('jumlah_pesan', 10, 2);
            $table->decimal('total_harga', 14, 2);
            $table->enum('status', ['diproses', 'dikirim', 'selesai', 'batal'])->default('diproses');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};