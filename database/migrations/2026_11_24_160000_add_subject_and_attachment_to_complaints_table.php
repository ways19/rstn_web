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
        Schema::table('complaints', function (Blueprint $table) {
            if (!Schema::hasColumn('complaints', 'ticket_number')) {
                $table->string('ticket_number')->nullable()->after('id');
            }
            if (!Schema::hasColumn('complaints', 'subject')) {
                $table->string('subject')->nullable()->after('category');
            }
            if (!Schema::hasColumn('complaints', 'attachment_path')) {
                $table->string('attachment_path')->nullable()->after('message');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['ticket_number', 'subject', 'attachment_path']);
        });
    }
};
