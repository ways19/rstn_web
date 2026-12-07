<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('upg_documents', function (Blueprint $table) {
            $table->id();
            $table->string('category_slug', 100)->index();
            $table->string('title');
            $table->string('document_number', 120)->nullable();
            $table->unsignedSmallInteger('year')->nullable()->index();
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->string('external_url', 1000)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upg_documents');
    }
};
