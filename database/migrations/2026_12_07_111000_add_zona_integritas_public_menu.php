<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        $informationMenu = DB::table('menus')
            ->where('location', 'public')
            ->whereNull('parent_id')
            ->where('title', 'Informasi')
            ->first();

        if (! $informationMenu) {
            return;
        }

        $exists = DB::table('menus')
            ->where('location', 'public')
            ->where('url', '/zona-integritas')
            ->exists();

        if ($exists) {
            return;
        }

        $now = now();
        $nextOrder = ((int) DB::table('menus')->where('parent_id', $informationMenu->id)->max('order')) + 1;

        DB::table('menus')->insert([
            'location' => 'public',
            'parent_id' => $informationMenu->id,
            'title' => 'Zona Integritas',
            'url' => '/zona-integritas',
            'order' => $nextOrder,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        // Menu entries are also editable in the CMS. Keep the row on rollback
        // so a pre-existing or subsequently edited menu item is never removed.
    }
};
