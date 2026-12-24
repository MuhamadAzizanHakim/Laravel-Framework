<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poliklinik', function (Blueprint $table) {
            $table->id()->unique();
            $table->string('nama_poliklinik');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poliklinik');
    }
};
