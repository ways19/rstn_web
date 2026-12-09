<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->date('event_date')->nullable();
            $table->dateTime('published_at')->nullable()->change();
        });

        DB::table('posts')
            ->where('slug', 'pegawai-rsud-raa-tjokronegoro-ikuti-upacara-hut-ke-55-korpri-di-alun-alun-purworejo')
            ->update(['event_date' => '2026-11-30']);

        DB::table('posts')
            ->where('slug', 'anggota-dwp-rsud-raa-tjokronegoro-ikuti-senam-sehat-hut-ke-27-dwp')
            ->update(['event_date' => '2026-12-04']);
    }

    /**
     * Reverse the migration without discarding stored publication times.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->dropColumn('event_date');
        });
    }
};
