<?php

namespace App\Modules\Navigation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Navigation\Services\SettingService;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    public function index()
    {
        $settings = $this->settingService->getAllSettings();
        return view('admin.navigation.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $inputs = $request->except(['_token', 'extra_contacts']);

        $rawExtras = $request->input('extra_contacts', []);
        $cleanExtras = [];
        if (is_array($rawExtras)) {
            $allowedTypes = ['whatsapp', 'phone', 'email', 'link'];
            $allowedPlacements = ['footer_contact', 'igd', 'pendaftaran', 'aduan', 'ppid', 'diklat', 'siputri'];
            foreach ($rawExtras as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $label = trim((string) ($item['label'] ?? ''));
                $type = trim((string) ($item['type'] ?? 'whatsapp'));
                $value = trim((string) ($item['value'] ?? ''));
                $placement = trim((string) ($item['placement'] ?? 'footer_contact'));
                if ($label === '' || $value === '') {
                    continue;
                }
                if (!in_array($type, $allowedTypes, true)) {
                    $type = 'whatsapp';
                }
                if (!in_array($placement, $allowedPlacements, true)) {
                    $placement = 'footer_contact';
                }
                $cleanExtras[] = [
                    'label' => $label,
                    'type' => $type,
                    'value' => $value,
                    'placement' => $placement,
                ];
            }
        }
        $inputs['extra_contacts'] = json_encode($cleanExtras, JSON_UNESCAPED_UNICODE);

        $this->settingService->updateSettings($inputs);

        return back()->with('success', 'Pengaturan situs rumah sakit berhasil disimpan.');
    }
}
