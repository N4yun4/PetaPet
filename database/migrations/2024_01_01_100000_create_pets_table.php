<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->bigIncrements('id_pet');
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->string('nama_hewan');
            $table->string('jenis');
            $table->integer('umur')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['Jantan', 'Betina']);
            $table->string('warna')->nullable();
            $table->decimal('berat', 5, 2)->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
