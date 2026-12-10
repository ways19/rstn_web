<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use App\Modules\Content\Services\InpatientTariffDataService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class InpatientTariffTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_inpatient_tariff_page_displays_default_tariffs_and_notes(): void
    {
        $response = $this->get(route('information.inpatient-tariff'));

        $response->assertOk();
        $response->assertSee('Tarif Rawat Inap');
        $response->assertSee('KELAS III (KENARI)');
        $response->assertSee('Rp. 126.000');
        $response->assertSee('PRESIDENT SUITE (RAJAWALI)');
        $response->assertSee('Rp. 1.500.000');
        $response->assertSee('Bayi Rawat Gabung (Bayi dan Ibu Satu Kamar)');
        $response->assertSee('50% Tarif Kamar Rawat Inap Ibu');
        $response->assertSee('Visit Dokter dan Pemeriksaan');
        $response->assertSee('Pelayanan Gizi');
    }

    public function test_admin_can_view_and_update_inpatient_tariff_via_pelayanan_menu(): void
    {
        $user = User::factory()->create();
        Gate::define('manage_inpatient_tariff', fn (User $authUser): bool => $authUser->id === $user->id);

        $this->actingAs($user)
            ->get(route('admin.inpatient-tariff.index'))
            ->assertOk()
            ->assertSee('Daftar Tarif Kamar')
            ->assertSee('Tarif Rawat Inap')
            ->assertSee('inpatient_tariff_structured');

        $response = $this->actingAs($user)->put(route('admin.inpatient-tariff.update'), [
            'title' => 'Tarif Rawat Inap',
            'description' => 'Informasi tarif kamar terbaru.',
            'is_active' => '1',
            'inpatient_tariff_structured' => '1',
            'tariff' => [
                'section_label' => 'Tarif Terbaru',
                'section_title' => 'Tarif Kamar Rawat Inap 2026',
                'section_subtitle' => 'Daftar tarif terbaru.',
                'effective_note' => 'Sesuai Perbup terbaru.',
                'rooms' => [
                    [
                        'class_name' => 'KELAS VIP BARU (ANGGREK)',
                        'category' => 'vip',
                        'facilities' => 'Tempat Tidur, AC, TV LED 43"',
                        'capacity' => '1 Kamar, kapasitas 1 orang',
                        'bed_count' => '12 TT',
                        'tariff_display' => 'Rp. 350.000',
                        'tariff_note' => '',
                    ],
                ],
                'notes_title' => 'Belum termasuk:',
                'notes' => [
                    'Visit Dokter Spesialis',
                    'Obat & Alkes',
                ],
                'contact_title' => 'Hubungi Kami',
                'contact_text' => 'Silakan hubungi bagian informasi.',
            ],
        ]);

        $response->assertRedirect(route('admin.inpatient-tariff.index'));

        $saved = InpatientTariffDataService::get();
        $this->assertCount(1, $saved['rooms']);
        $this->assertSame('KELAS VIP BARU (ANGGREK)', $saved['rooms'][0]['class_name']);
        $this->assertSame('Rp. 350.000', $saved['rooms'][0]['tariff_display']);
        $this->assertSame(['Visit Dokter Spesialis', 'Obat & Alkes'], $saved['notes']);

        $this->get(route('information.inpatient-tariff'))
            ->assertOk()
            ->assertSee('KELAS VIP BARU (ANGGREK)')
            ->assertSee('Rp. 350.000')
            ->assertSee('Visit Dokter Spesialis');
    }

    public function test_inpatient_tariff_redirects_from_pages_edit_and_is_excluded_from_pages_index(): void
    {
        $user = User::factory()->create();
        Gate::define('manage_pages', fn (User $authUser): bool => $authUser->id === $user->id);

        $page = Page::create([
            'title' => 'Tarif Rawat Inap',
            'slug' => 'tarif-rawat-inap',
            'description' => 'Informasi tarif kamar rawat inap.',
            'category' => 'Informasi',
            'content' => 'Inpatient Tariff Structured Content',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('admin.pages.edit', $page))
            ->assertRedirect(route('admin.inpatient-tariff.index'));

        $this->actingAs($user)
            ->get(route('admin.pages.index'))
            ->assertOk()
            ->assertDontSee('/tarif-rawat-inap');
    }

    public function test_unauthorized_user_cannot_access_inpatient_tariff_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.inpatient-tariff.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('admin.inpatient-tariff.update'), ['title' => 'Tarif Rawat Inap'])
            ->assertForbidden();
    }
}
