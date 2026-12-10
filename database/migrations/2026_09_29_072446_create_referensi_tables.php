<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_referensi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('referensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_referensi_id')->constrained('jenis_referensi')->cascadeOnDelete();
            $table->string('nama');
            $table->string('slug');
            $table->string('icon')->nullable();
            $table->text('ringkasan')->nullable();
            $table->longText('konten')->nullable();
            $table->json('metadata')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['jenis_referensi_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referensi');
        Schema::dropIfExists('jenis_referensi');
    }
};
