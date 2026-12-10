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
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('jumlah');
            $table->enum('status_pembayaran', [
                'belum_dibayar',
                'menunggu_verifikasi',
                'lunas',
                'ditolak',
            ])->default('belum_dibayar');
            $table->string('bukti_pembayaran')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->unsignedBigInteger('diverifikasi_oleh')->nullable();
            $table->timestamp('diverifikasi_at')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();

            $table->unique('booking_id', 'uq_pembayaran_booking');
            $table->foreign('booking_id', 'fk_pembayaran_booking')
                ->references('booking_id')->on('booking')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('diverifikasi_oleh', 'fk_pembayaran_psikolog')
                ->references('psikolog_id')->on('psikolog')
                ->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
