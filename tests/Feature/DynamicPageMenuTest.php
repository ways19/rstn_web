<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicPageMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_cms_page_is_accessible_via_dynamic_halaman_route(): void
    {
        Page::create([
            'title' => 'Lowongan Karir RSUD',
            'slug' => 'lowongan-karir',
            'category' => 'Informasi',
            'description' => 'Informasi rekrutmen pegawai RSUD.',
            'content' => '<p>Pendaftaran dibuka mulai bulan depan.</p>',
            'is_active' => true,
        ]);

        $this->get(route('pages.show', 'lowongan-karir'))
            ->assertOk()
            ->assertSee('Lowongan Karir RSUD')
            ->assertSee('Pendaftaran dibuka mulai bulan depan.');
    }

    public function test_inactive_custom_page_returns_not_found(): void
    {
        Page::create([
            'title' => 'Draft Halaman',
            'slug' => 'draft-halaman',
            'category' => 'Informasi',
            'content' => '<p>Belum dipublikasikan.</p>',
            'is_active' => false,
        ]);

        $this->get(route('pages.show', 'draft-halaman'))
            ->assertNotFound();
    }

    public function test_menu_linked_to_page_automatically_resolves_public_url(): void
    {
        $customPage = Page::create([
            'title' => 'Karir RSUD',
            'slug' => 'karir-rsud',
            'category' => 'Informasi',
            'content' => '<p>Konten karir.</p>',
            'is_active' => true,
        ]);

        $builtinPage = Page::create([
            'title' => 'Tarif Rawat Inap',
            'slug' => 'tarif-rawat-inap',
            'category' => 'Informasi',
            'content' => 'Inpatient Tariff Structured Content',
            'is_active' => true,
        ]);

        $customMenu = Menu::create([
            'location' => 'public',
            'title' => 'Karir',
            'page_id' => $customPage->id,
            'target' => '_self',
            'order' => 1,
            'is_active' => true,
        ]);

        $builtinMenu = Menu::create([
            'location' => 'public',
            'title' => 'Tarif Rawat Inap',
            'page_id' => $builtinPage->id,
            'target' => '_self',
            'order' => 2,
            'is_active' => true,
        ]);

        $this->assertSame(route('pages.show', 'karir-rsud'), $customMenu->link);
        $this->assertSame(route('information.inpatient-tariff'), $builtinMenu->link);
    }
}
