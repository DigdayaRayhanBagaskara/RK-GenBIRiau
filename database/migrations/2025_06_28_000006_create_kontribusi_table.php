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
        Schema::create('kontribusi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kontribusi', 50)->unique();
            $table->string('deskripsi', 50)->unique();
            $table->decimal('point_kontribusi', 4, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontribusi');
    }
};
