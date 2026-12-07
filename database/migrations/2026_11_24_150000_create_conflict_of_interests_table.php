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
        Schema::create('conflict_of_interests', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique();
            $table->string('report_type')->default('laporan'); // 'deklarasi' (Internal Pegawai) atau 'laporan' (Publik/Masyarakat)
            $table->boolean('is_anonymous')->default(false);
            $table->string('reporter_name');
            $table->string('reporter_type')->default('Masyarakat Umum'); // Pegawai RSUD, Masyarakat Umum, Pasien/Keluarga, Rekanan/Mitra, dll
            $table->string('reporter_nip_nik')->nullable();
            $table->string('reporter_unit')->nullable(); // Unit kerja pegawai atau instansi rekanan
            $table->string('reporter_phone');
            $table->string('reporter_email')->nullable();
            
            // Pihak yang Terkait / Dilaporkan
            $table->string('reported_party_name')->nullable();
            $table->string('reported_party_position')->nullable();
            
            // Detail Benturan Kepentingan
            $table->string('category')->default('Pengadaan Barang & Jasa');
            $table->date('incident_date')->nullable();
            $table->string('incident_location')->nullable();
            $table->text('chronology');
            $table->string('attachment_path')->nullable();
            
            // Penanganan oleh Satuan Pengawas Internal (SPI) & Direksi
            $table->string('status')->default('baru'); // baru, verifikasi, ditindaklanjuti, selesai, ditolak
            $table->text('spi_notes')->nullable();
            $table->string('handled_by')->nullable();
            $table->timestamp('handled_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conflict_of_interests');
    }
};
