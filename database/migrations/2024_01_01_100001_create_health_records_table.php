<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_records', function (Blueprint $table) {
            $table->bigIncrements('id_healthrecord');
            $table->unsignedBigInteger('id_pet');
            $table->foreign('id_pet')->references('id_pet')->on('pets')->onDelete('cascade');
            $table->date('tanggal_pemeriksaan');
            $table->text('keluhan');
            $table->text('diagnosis')->nullable();
            $table->text('tindakan_medis')->nullable();
            $table->string('obat')->nullable();
            $table->text('catatan_dokter')->nullable();
            $table->enum('status_kesehatan', ['Sehat', 'Sakit', 'Dalam Perawatan']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
