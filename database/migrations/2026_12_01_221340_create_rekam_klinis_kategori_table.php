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
        Schema::create('rekam_klinis_kategori', function (Blueprint $table) {
            $table->unsignedBigInteger('rekam_klinis_id');
            $table->unsignedBigInteger('kategori_id');
            $table->primary(['rekam_klinis_id', 'kategori_id'], 'pk_rekam_klinis_kategori');
            $table->index('kategori_id', 'idx_rekam_klinis_kategori_kategori');
            $table->foreign('rekam_klinis_id', 'fk_rkk_rekam_klinis')->references('rekam_klinis_id')->on('rekam_klinis')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('kategori_id', 'fk_rkk_kategori_masalah')->references('kategori_id')->on('kategori_masalah')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_klinis_kategori');
    }
};
