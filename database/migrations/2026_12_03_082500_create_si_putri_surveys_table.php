<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('si_putri_surveys', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->nullable();
            $table->string('unit', 150)->nullable();
            $table->unsignedTinyInteger('rating');
            $table->unsignedTinyInteger('ease_of_access');
            $table->unsignedTinyInteger('completeness');
            $table->unsignedTinyInteger('speed');
            $table->unsignedTinyInteger('clarity');
            $table->text('feedback')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('si_putri_surveys');
    }
};
