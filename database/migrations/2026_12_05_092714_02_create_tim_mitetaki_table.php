<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tim_mitetaki', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('peran')->default('Tim');
            $table->string('jabatan')->nullable();
            $table->string('kutipan')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tim_mitetaki');
    }
};