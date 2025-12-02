<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aires_acondicionados', function (Blueprint $table) {
            $table->id();
            $table->string('estado');
            $table->string('marcaModelo');
            $table->string('mantenimiento');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aires_acondicionados');
    }
};