<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('pembayaran_id');
            $table->foreignId('booking_id')
                  ->unique()
                  ->constrained('booking', 'booking_id')
                  ->cascadeOnDelete();
            $table->foreignId('psikolog_id')
                  ->constrained('psikolog', 'psikolog_id')
                  ->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status_pembayaran', [
                'belum_dibayar',
                'menunggu_verifikasi',
                'lunas',
                'ditolak',
            ])->default('belum_dibayar');
            $table->text('alasan_penolakan')->nullable();
            $table->foreignId('diverifikasi_oleh')
                  ->nullable()
                  ->constrained('psikolog', 'psikolog_id')
                  ->nullOnDelete();
            $table->timestamp('diverifikasi_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
