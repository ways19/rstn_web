<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Page;
use App\Models\Setting;
use App\Modules\Content\Services\InpatientTariffDataService;
use Illuminate\Database\Seeder;

class InpatientTariffSeeder extends Seeder
{
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'tarif-rawat-inap'],
            [
                'title' => 'Tarif Rawat Inap',
                'description' => 'Informasi tarif kamar per hari, kapasitas, jumlah tempat tidur, serta fasilitas masing-masing kelas perawatan rawat inap di RSUD R.A.A. Tjokronegoro.',
                'category' => 'Informasi',
                'content' => 'Inpatient Tariff Structured Content',
                'is_active' => true,
            ]
        );

        if (! Setting::get(InpatientTariffDataService::SETTING_KEY)) {
            Setting::set(
                InpatientTariffDataService::SETTING_KEY,
                json_encode(InpatientTariffDataService::defaults(), JSON_UNESCAPED_UNICODE)
            );
        }

        $infoMenu = Menu::where('location', 'public')
            ->whereNull('parent_id')
            ->where('title', 'Informasi')
            ->first();

        if ($infoMenu) {
            $exists = Menu::where('location', 'public')
                ->where('parent_id', $infoMenu->id)
                ->where('url', '/tarif-rawat-inap')
                ->exists();

            if (! $exists) {
                Menu::create([
                    'location' => 'public',
                    'parent_id' => $infoMenu->id,
                    'title' => 'Tarif Rawat Inap',
                    'url' => '/tarif-rawat-inap',
                    'order' => 4,
                    'is_active' => true,
                ]);
            }
        }
    }
}
