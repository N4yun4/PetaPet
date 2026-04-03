<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('pet_id');
            $table->foreign('pet_id')->references('id_pet')->on('pets')->onDelete('cascade');
            $table->string('nama_vaksin');
            $table->date('tanggal_vaksin');
            $table->date('vaksin_berikutnya')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['Sudah', 'Belum', 'Terjadwal'])->default('Terjadwal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};
