<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('ppid_document_placements', 'menu')) {
            Schema::table('ppid_document_placements', function (Blueprint $table) {
                $table->string('menu')->after('ppid_document_id');
            });
        }

        Schema::table('ppid_document_placements', function (Blueprint $table) {
            // Tambahkan nama index custom yang lebih pendek (<= 64 karakter)
            $table->unique(
                ['ppid_document_id', 'menu', 'page_section_id'],
                'ppid_doc_placements_doc_menu_section_unique'
            );

            $table->dropUnique([
                'ppid_document_id',
                'page_section_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('ppid_document_placements', function (Blueprint $table) {
            $table->unique([
                'ppid_document_id',
                'page_section_id',
            ]);

            // Gunakan nama index custom yang sama untuk menghapusnya
            $table->dropUnique('ppid_doc_placements_doc_menu_section_unique');

            $table->dropColumn('menu');
        });
    }
};
