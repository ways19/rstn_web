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
        Schema::table('conflict_of_interests', function (Blueprint $table) {
            if (!Schema::hasColumn('conflict_of_interests', 'proposed_handling')) {
                $table->text('proposed_handling')->nullable()->after('chronology');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conflict_of_interests', function (Blueprint $table) {
            if (Schema::hasColumn('conflict_of_interests', 'proposed_handling')) {
                $table->dropColumn('proposed_handling');
            }
        });
    }
};
