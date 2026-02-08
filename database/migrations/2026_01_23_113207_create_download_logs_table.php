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
        Schema::create('download_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Siapa yang download
            $table->foreignId('document_id')->constrained('documents')->onDelete('cascade');
            $table->string('ip_address');
            $table->string('user_agent'); // Browser apa yang dipakai
            $table->timestamp('downloaded_at'); // Waktu ini dicetak di Watermark
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('download_logs');
    }
};
