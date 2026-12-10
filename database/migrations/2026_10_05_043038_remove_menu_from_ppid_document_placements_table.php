<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppid_document_placements', function (Blueprint $table) {
            // 1. Buat unique index baru DULU (untuk menopang foreign key)
            $table->unique([
                'ppid_document_id',
                'page_section_id',
            ]);

            // 2. Baru hapus unique index dengan nama custom dari migration sebelumnya
            $table->dropUnique('ppid_doc_placements_doc_menu_section_unique');

            // 3. Hapus kolom menu
            $table->dropColumn('menu');
        });
    }

    public function down(): void
    {
        Schema::table('ppid_document_placements', function (Blueprint $table) {
            $table->string('menu')->after('ppid_document_id');

            // 1. Buat unique index dengan nama custom DULU
            $table->unique(
                ['ppid_document_id', 'menu', 'page_section_id'],
                'ppid_doc_placements_doc_menu_section_unique'
            );

            // 2. Baru hapus unique index lama
            $table->dropUnique([
                'ppid_document_id',
                'page_section_id',
            ]);
        });
    }
};
