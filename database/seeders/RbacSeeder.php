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
        // 1. Sinkronisasi Daftar Permission (1 menu = 1 hak akses agar bebas dipilih satu per satu)
        $permissions = [
            // Pelayanan RS
            ['name' => 'manage_services', 'label' => 'Layanan & Poliklinik', 'group' => 'Pelayanan RS'],
            ['name' => 'manage_doctors', 'label' => 'Dokter & Jadwal Praktik', 'group' => 'Pelayanan RS'],
            ['name' => 'manage_beds', 'label' => 'Kamar & Tempat Tidur (Live SIMRS)', 'group' => 'Pelayanan RS'],
            ['name' => 'manage_inpatient_tariff', 'label' => 'Tarif Rawat Inap', 'group' => 'Pelayanan RS'],

            // Aduan & Pengawasan
            ['name' => 'manage_complaints', 'label' => 'Pengaduan Layanan Umum', 'group' => 'Aduan & Pengawasan'],
            ['name' => 'manage_inquiries', 'label' => 'Hubungi Kami (Tanya Admin)', 'group' => 'Aduan & Pengawasan'],
            ['name' => 'manage_conflict_of_interest', 'label' => 'Lapor Benturan Kepentingan', 'group' => 'Aduan & Pengawasan'],
            ['name' => 'manage_wbs', 'label' => 'Whistle Blowing System (WBS)', 'group' => 'Aduan & Pengawasan'],
            ['name' => 'manage_gratification', 'label' => 'Laporan Gratifikasi (UPG)', 'group' => 'Aduan & Pengawasan'],

            // Informasi & Konten
            ['name' => 'manage_banners', 'label' => 'Konten Beranda (Slider Banner & Penawaran)', 'group' => 'Informasi & Konten'],
            ['name' => 'manage_posts', 'label' => 'Berita Rumah Sakit & Edukasi PKRS', 'group' => 'Informasi & Konten'],
            ['name' => 'manage_about', 'label' => 'Profil RS (Tentang Kami)', 'group' => 'Informasi & Konten'],
            ['name' => 'manage_pages', 'label' => 'Daftar Halaman & Media (Edukasi, Galeri, Perpustakaan)', 'group' => 'Informasi & Konten'],
            ['name' => 'manage_siputri', 'label' => 'SI PUTRI (Arsip Digital & Survei)', 'group' => 'Informasi & Konten'],

            // Layanan PPID
            ['name' => 'manage_ppid_public_info', 'label' => 'PPID: Kelola Informasi Publik & Dokumen', 'group' => 'Layanan PPID'],
            ['name' => 'manage_ppid_requests', 'label' => 'PPID: Permohonan Informasi', 'group' => 'Layanan PPID'],
            ['name' => 'manage_ppid_objections', 'label' => 'PPID: Pengajuan Keberatan', 'group' => 'Layanan PPID'],

            // Pendidikan & Pelatihan (Diklat)
            ['name' => 'manage_diklat_education', 'label' => 'Diklat: Pendaftaran Pendidikan', 'group' => 'Pendidikan & Pelatihan (Diklat)'],
            ['name' => 'manage_diklat_training', 'label' => 'Diklat: Pendaftaran Pelatihan', 'group' => 'Pendidikan & Pelatihan (Diklat)'],
            ['name' => 'manage_diklat_attendance', 'label' => 'Diklat: Rekap Absensi Pelatihan', 'group' => 'Pendidikan & Pelatihan (Diklat)'],

            // Master & Pengaturan
            ['name' => 'manage_settings', 'label' => 'Identitas & Kontak Website (dan Zona Integritas)', 'group' => 'Master & Pengaturan'],
            ['name' => 'manage_menus', 'label' => 'Navigasi Website Publik', 'group' => 'Master & Pengaturan'],
            ['name' => 'manage_users', 'label' => 'Manajemen Petugas & Admin', 'group' => 'Master & Pengaturan'],
            ['name' => 'manage_roles', 'label' => 'Peran & Hak Akses (RBAC)', 'group' => 'Master & Pengaturan'],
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
            Permission::whereIn('name', [
                'manage_services',
                'manage_doctors',
                'manage_beds',
                'manage_inpatient_tariff',
            ])->pluck('id')
        );

        $petugasHumas = Role::updateOrCreate(
            ['name' => 'petugas_humas'],
            ['label' => 'Humas & PKRS', 'description' => 'Mengelola berita rumah sakit, konten beranda, daftar halaman, pengaduan layanan umum, dan hubungi kami.']
        );
        $petugasHumas->permissions()->sync(
            Permission::whereIn('name', [
                'manage_posts',
                'manage_banners',
                'manage_pages',
                'manage_complaints',
                'manage_inquiries',
            ])->pluck('id')
        );

        $petugasSpi = Role::updateOrCreate(
            ['name' => 'petugas_spi'],
            ['label' => 'Satuan Pengawas Internal (SPI / UPG)', 'description' => 'Mengelola laporan benturan kepentingan, Whistle Blowing System (WBS), dan laporan gratifikasi (UPG).']
        );
        $petugasSpi->permissions()->sync(
            Permission::whereIn('name', [
                'manage_conflict_of_interest',
                'manage_wbs',
                'manage_gratification',
            ])->pluck('id')
        );

        $petugasPpid = Role::updateOrCreate(
            ['name' => 'petugas_ppid'],
            ['label' => 'Admin Layanan PPID', 'description' => 'Mengelola informasi publik, dokumen PPID, permohonan informasi, dan pengajuan keberatan.']
        );
        $petugasPpid->permissions()->sync(
            Permission::whereIn('name', [
                'manage_ppid_public_info',
                'manage_ppid_requests',
                'manage_ppid_objections',
            ])->pluck('id')
        );

        $petugasDiklat = Role::updateOrCreate(
            ['name' => 'petugas_diklat'],
            ['label' => 'Admin Pendidikan & Pelatihan (Diklat)', 'description' => 'Mengelola pendaftaran pendidikan, pendaftaran pelatihan, dan rekap absensi pelatihan.']
        );
        $petugasDiklat->permissions()->sync(
            Permission::whereIn('name', [
                'manage_diklat_education',
                'manage_diklat_training',
                'manage_diklat_attendance',
            ])->pluck('id')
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
