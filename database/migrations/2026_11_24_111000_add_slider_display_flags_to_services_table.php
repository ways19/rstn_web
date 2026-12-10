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
        Schema::table('services', function (Blueprint $table) {
            $table->boolean('show_in_slider_unggulan')->default(true)->after('category');
            $table->boolean('show_in_slider_penawaran')->default(false)->after('show_in_slider_unggulan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['show_in_slider_unggulan', 'show_in_slider_penawaran']);
        });
    }
};
