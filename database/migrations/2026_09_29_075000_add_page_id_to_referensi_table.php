<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('referensi', function (Blueprint $table) {
            $table->foreignId('page_id')->nullable()->after('jenis_referensi_id')->constrained('pages')->nullOnDelete();
            $table->string('link_url')->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('referensi', function (Blueprint $table) {
            $table->dropForeign(['page_id']);
            $table->dropColumn(['page_id', 'link_url']);
        });
    }
};
