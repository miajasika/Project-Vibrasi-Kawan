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
        Schema::create('rekam_klinis', function (Blueprint $table) {
            $table->id('rekam_klinis_id');
            $table->unsignedBigInteger('booking_id');
            $table->string('file')->nullable();
            $table->text('catatan_teks')->nullable();
            $table->boolean('is_berisiko')->default(false);
            $table->enum('status_rekam', ['draft', 'final'])->default('draft');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->unique('booking_id', 'uq_rekam_klinis_booking');
            $table->foreign('booking_id', 'fk_rekam_klinis_booking')->references('booking_id')->on('booking')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_klinis');
    }
};
