<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('career_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('jabatan'); // Nama jabatan/posisi
            $table->string('golongan')->nullable(); // Golongan saat itu
            $table->string('unit_kerja')->nullable(); // Unit kerja/sekolah
            $table->date('tanggal_mulai'); // Tanggal mulai jabatan
            $table->date('tanggal_selesai')->nullable(); // Null jika masih aktif
            $table->string('sk_nomor')->nullable(); // Nomor SK
            $table->date('sk_tanggal')->nullable(); // Tanggal SK
            $table->text('keterangan')->nullable(); // Keterangan tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_histories');
    }
};
