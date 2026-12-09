<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Sinkronisasi Daftar Permission (selaras 1-to-1 dengan menu CMS)
        $permissions = [
            // Pelayanan RS
            ['name' => 'manage_services', 'label' => 'Kelola Layanan & Poliklinik', 'group' => 'Pelayanan RS'],
            ['name' => 'manage_doctors', 'label' => 'Kelola Dokter & Jadwal Praktik', 'group' => 'Pelayanan RS'],
            ['name' => 'manage_beds', 'label' => 'Pantau Kamar (SIMRS) & Kelola Tarif Rawat Inap', 'group' => 'Pelayanan RS'],

            // Aduan & Pengawasan (SPI)
            ['name' => 'manage_complaints', 'label' => 'Kelola Pengaduan Layanan Umum & Hubungi Kami', 'group' => 'Aduan & Pengawasan (SPI)'],
            ['name' => 'manage_conflict_of_interest', 'label' => 'Kelola Laporan SPI (Benturan Kepentingan, WBS & UPG)', 'group' => 'Aduan & Pengawasan (SPI)'],

            // Informasi & Konten
            ['name' => 'manage_pages', 'label' => 'Kelola Daftar Halaman & Media (Edukasi, Galeri, Perpustakaan)', 'group' => 'Informasi & Konten'],
            ['name' => 'manage_banners', 'label' => 'Kelola Konten Beranda, Banner & Penawaran', 'group' => 'Informasi & Konten'],
            ['name' => 'manage_posts', 'label' => 'Kelola Berita Rumah Sakit & Edukasi PKRS', 'group' => 'Informasi & Konten'],
            ['name' => 'manage_ppid', 'label' => 'Kelola Layanan PPID (Informasi Publik, Dokumen, Permohonan & Keberatan)', 'group' => 'Informasi & Konten'],
            ['name' => 'manage_diklat', 'label' => 'Kelola Pendidikan & Pelatihan (Pendaftaran & Absensi Diklat)', 'group' => 'Informasi & Konten'],
            ['name' => 'manage_siputri', 'label' => 'Kelola SI PUTRI (Arsip Digital & Survei)', 'group' => 'Informasi & Konten'],

            // Master & Sistem
            ['name' => 'manage_settings', 'label' => 'Kelola Pengaturan Sistem, Profil RS & Zona Integritas', 'group' => 'Master & Sistem'],
            ['name' => 'manage_menus', 'label' => 'Kelola Modul & Navigasi Website', 'group' => 'Master & Sistem'],
            ['name' => 'manage_users', 'label' => 'Kelola Manajemen Petugas & Hak Akses (RBAC)', 'group' => 'Master & Sistem'],
        ];

        $activePermissionNames = [];
        foreach ($permissions as $permissionData) {
            Permission::updateOrCreate(['name' => $permissionData['name']], $permissionData);
            $activePermissionNames[] = $permissionData['name'];
        }

        // Bersihkan permission lama yang sudah tidak dipakai di CMS
        $obsoletePermissions = Permission::whereNotIn('name', $activePermissionNames)->get();
        foreach ($obsoletePermissions as $obsolete) {
            $obsolete->roles()->detach();
            $obsolete->delete();
        }

        // 2. Sinkronisasi Role Default per Bidang / Unit
        $superadmin = Role::updateOrCreate(
            ['name' => 'superadmin'],
            ['label' => 'Super Administrator', 'description' => 'Akses penuh ke seluruh modul, konten, sistem, dan manajemen petugas.']
        );
        $superadmin->permissions()->sync(Permission::pluck('id'));

        $petugasPelayanan = Role::updateOrCreate(
            ['name' => 'petugas_pelayanan'],
            ['label' => 'Bidang Pelayanan Medis', 'description' => 'Mengelola layanan & poliklinik, dokter & jadwal praktik, monitoring kamar (SIMRS), serta tarif rawat inap.']
        );
        $petugasPelayanan->permissions()->sync(
            Permission::whereIn('name', ['manage_services', 'manage_doctors', 'manage_beds'])->pluck('id')
        );

        $petugasHumas = Role::updateOrCreate(
            ['name' => 'petugas_humas'],
            ['label' => 'Humas & PKRS', 'description' => 'Mengelola berita rumah sakit, konten beranda, daftar halaman, dan pengaduan layanan umum.']
        );
        $petugasHumas->permissions()->sync(
            Permission::whereIn('name', [
                'manage_posts',
                'manage_banners',
                'manage_pages',
                'manage_complaints',
            ])->pluck('id')
        );

        $petugasSpi = Role::updateOrCreate(
            ['name' => 'petugas_spi'],
            ['label' => 'Satuan Pengawas Internal (SPI / UPG)', 'description' => 'Mengelola laporan benturan kepentingan, Whistle Blowing System (WBS), dan laporan gratifikasi (UPG).']
        );
        $petugasSpi->permissions()->sync(
            Permission::whereIn('name', ['manage_conflict_of_interest'])->pluck('id')
        );

        $petugasPpid = Role::updateOrCreate(
            ['name' => 'petugas_ppid'],
            ['label' => 'Admin Layanan PPID', 'description' => 'Mengelola informasi publik, dokumen PPID, permohonan informasi, dan pengajuan keberatan.']
        );
        $petugasPpid->permissions()->sync(
            Permission::whereIn('name', ['manage_ppid'])->pluck('id')
        );

        $petugasDiklat = Role::updateOrCreate(
            ['name' => 'petugas_diklat'],
            ['label' => 'Admin Pendidikan & Pelatihan (Diklat)', 'description' => 'Mengelola pendaftaran pendidikan, pendaftaran pelatihan, dan rekap absensi pelatihan.']
        );
        $petugasDiklat->permissions()->sync(
            Permission::whereIn('name', ['manage_diklat'])->pluck('id')
        );

        $petugasSiputri = Role::updateOrCreate(
            ['name' => 'petugas_siputri'],
            ['label' => 'Admin SI PUTRI (Arsip Digital)', 'description' => 'Mengelola arsip digital dan survei layanan SI PUTRI.']
        );
        $petugasSiputri->permissions()->sync(
            Permission::whereIn('name', ['manage_siputri'])->pluck('id')
        );

        // Bersihkan akun demo & role lama yang sudah tidak relevan
        User::whereIn('email', ['antrean@rstjokronegoro.id', 'admisi@rstjokronegoro.id', 'test@example.com'])
            ->get()
            ->each(function (User $obsoleteUser): void {
                $obsoleteUser->roles()->detach();
                $obsoleteUser->delete();
            });

        Role::whereIn('name', ['petugas_antrean', 'petugas_admisi'])
            ->get()
            ->each(function (Role $obsoleteRole): void {
                $obsoleteRole->users()->detach();
                $obsoleteRole->permissions()->detach();
                $obsoleteRole->delete();
            });

        // 3. Pastikan akun admin utama memiliki role superadmin
        $admin = User::where('email', 'admin@rstjokronegoro.id')->first();
        if ($admin) {
            $admin->assignRole('superadmin');
        }

        // Demo User: Tim Humas (tidak menimpa password jika sudah ada)
        $uHumas = User::firstOrCreate(
            ['email' => 'humas@rstjokronegoro.id'],
            ['name' => 'Tim Humas PKRS', 'password' => Hash::make('password')]
        );
        if ($uHumas->roles()->count() === 0) {
            $uHumas->roles()->sync([$petugasHumas->id]);
        }
    }
}
