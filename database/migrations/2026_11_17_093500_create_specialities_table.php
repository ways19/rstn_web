<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specialities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Isi otomatis dari spesialisasi dokter yang sudah ada
        $names = DB::table('doctors')
            ->whereNotNull('speciality')
            ->where('speciality', '!=', '')
            ->distinct()
            ->pluck('speciality')
            ->map(fn ($n) => trim($n))
            ->unique()
            ->sort()
            ->values();

        $now = now();
        foreach ($names as $name) {
            DB::table('specialities')->insert([
                'name' => $name,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('specialities');
    }
};
