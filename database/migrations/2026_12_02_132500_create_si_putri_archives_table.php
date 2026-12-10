<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('si_putri_archives', function (Blueprint $table) {
            $table->id();
            $table->string('document_number')->nullable();
            $table->string('title');
            $table->string('category')->index();
            $table->string('unit')->nullable();
            $table->unsignedSmallInteger('year')->nullable()->index();
            $table->date('published_date')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->string('external_url', 1000)->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('downloads')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('si_putri_archives');
    }
};
