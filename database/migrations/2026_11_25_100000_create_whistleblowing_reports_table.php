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
        Schema::create('whistleblowing_reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique()->index();
            $table->boolean('is_anonymous')->default(false);
            $table->string('reporter_name')->nullable();
            $table->string('reporter_contact'); // No WhatsApp / Email untuk konfirmasi tindak lanjut
            $table->string('category')->index(); // Kategori Pelanggaran
            $table->date('incident_date'); // Perkiraan Tanggal Kejadian
            $table->string('reported_party'); // Nama / Jabatan Terlapor
            $table->string('incident_location'); // Gedung / Ruangan / Unit Kerja
            $table->text('chronology'); // Uraian Kronologi Kejadian (4W + 1H)
            $table->string('attachment_path')->nullable(); // File Bukti (Foto / Dokumen)
            $table->enum('status', ['baru', 'verifikasi', 'ditindaklanjuti', 'selesai', 'ditolak'])->default('baru')->index();
            $table->text('spi_notes')->nullable(); // Catatan telaah investigasi SPI
            $table->string('handled_by')->nullable(); // Ditangani oleh petugas SPI
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whistleblowing_reports');
    }
};
