<?php

namespace App\Modules\Medical\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Medical\Requests\UpdateBedRequest;
use App\Modules\Medical\Services\BedService;
use Illuminate\Http\Request;

class AdminBedController extends Controller
{
    public function __construct(
        protected BedService $bedService
    ) {}

    public function index(Request $request)
    {
        $forceRefresh = $request->boolean('refresh');
        $simrsData = $this->bedService->getSimrsBedAvailability($forceRefresh);

        $beds = $simrsData['beds'] ?? [];
        $summary = $simrsData['summary'] ?? [];
        $lastUpdated = $simrsData['last_updated'] ?? now()->format('d M Y, H:i') . ' WIB';
        $isLive = $simrsData['is_live'] ?? false;
        $isFallback = $simrsData['is_fallback'] ?? false;

        return view('admin.medical.beds.index', compact('beds', 'summary', 'lastUpdated', 'isLive', 'isFallback'));
    }

    public function update(UpdateBedRequest $request)
    {
        $this->bedService->updateBeds($request->input('beds', []));
        return redirect()->route('admin.beds.index')->with('success', 'Ketersediaan tempat tidur berhasil diperbarui.');
    }
}
