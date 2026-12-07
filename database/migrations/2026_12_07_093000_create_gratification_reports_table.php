<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gratification_reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 50)->unique();

            // 1. Identitas Penerima Gratifikasi
            $table->string('recipient_name');
            $table->string('recipient_nik_nip', 100);
            $table->string('recipient_birth_place', 120);
            $table->date('recipient_birth_date');
            $table->text('recipient_address');
            $table->string('recipient_position');

            // 2. Objek Gratifikasi
            $table->string('receipt_location')->nullable();
            $table->date('receipt_date');
            $table->string('gratification_type');
            $table->text('gratification_description');
            $table->string('estimated_value', 120)->nullable();

            // 3. Identitas Pemberi
            $table->string('giver_name');
            $table->text('giver_address');
            $table->string('giver_institution');
            $table->string('relationship');
            $table->text('giving_reason');

            // 4. Kronologi dan Tindak Lanjut
            $table->text('chronology');
            $table->text('follow_up');
            $table->boolean('has_attachment')->default(false);
            $table->string('attachment_note', 255)->nullable();
            $table->string('attachment_path')->nullable();

            // Status & Catatan Admin UPG
            $table->string('status', 30)->default('baru')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gratification_reports');
    }
};
