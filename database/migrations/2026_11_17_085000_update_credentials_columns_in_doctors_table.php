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
        Schema::table('doctors', function (Blueprint $table) {
            $table->text('education')->nullable()->change();
            $table->text('experience')->nullable()->change();
            if (!Schema::hasColumn('doctors', 'training')) {
                $table->text('training')->nullable()->after('education');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            if (Schema::hasColumn('doctors', 'training')) {
                $table->dropColumn('training');
            }
        });
    }
};
