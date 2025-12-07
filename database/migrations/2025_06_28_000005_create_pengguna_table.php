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
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_jabatan')->nullable()->constrained('jabatan')->onDelete('restrict');
            $table->foreignId('id_divisi')->nullable()->constrained('divisi')->onDelete('restrict');
            $table->foreignId('id_komisariat')->nullable()->constrained('komisariat')->onDelete('restrict');
            $table->string('nama', 100);
            $table->string('nim', 12)->unique();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('no_telepon', 14);
            $table->text('alamat');
            $table->enum('peran', ['Administrator', 'Pimpinan', 'Pengelola', 'Pengguna']);
            $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
            $table->string('password');

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
