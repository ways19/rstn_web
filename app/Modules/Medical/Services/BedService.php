<?php

namespace App\Modules\Medical\Services;

use App\Models\Bed;
use App\Modules\Medical\Contracts\BedRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BedService
{
    public const SIMRS_API_URL = 'https://apirstjokro.purworejokab.go.id/gos2_plus/web/rsudapi/publik/infott';

    public const CACHE_KEY = 'simrs_bed_availability_data';

    public const CACHE_TTL_SECONDS = 180; // 3 menit

    public function __construct(
        protected BedRepositoryInterface $bedRepository
    ) {}

    /**
     * Mengambil ketersediaan tempat tidur langsung dari API SIMRS GOS2 RSUD R.A.A. Tjokronegoro
     * Dilengkapi Server-Side Caching (3 menit), fallback snapshot, dan perhitungan statistik.
     */
    public function getSimrsBedAvailability(bool $forceRefresh = false): array
    {
        if ($forceRefresh) {
            Cache::forget(self::CACHE_KEY);
        }

        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL_SECONDS, function () {
            try {
                $response = Http::timeout(12)
                    ->connectTimeout(5)
                    ->acceptJson()
                    ->get(self::SIMRS_API_URL);

                if ($response->successful()) {
                    $json = $response->json();
                    $items = $json['data'] ?? [];

                    if (! empty($items) && is_array($items)) {
                        $processed = $this->processSimrsBedItems($items);
                        // Simpan snapshot cadangan terakhir jika sewaktu-waktu server SIMRS offline
                        Cache::forever('simrs_bed_availability_backup', $processed);

                        return $processed;
                    }
                }

                Log::warning('SIMRS Bed API returned non-success response', [
                    'status' => $response->status(),
                    'body' => substr($response->body(), 0, 300),
                ]);
            } catch (\Throwable $e) {
                Log::error('SIMRS Bed API connection error: '.$e->getMessage());
            }

            // Fallback jika API gagal: gunakan data snapshot cadangan terakhir
            $backup = Cache::get('simrs_bed_availability_backup');
            if (! empty($backup)) {
                $backup['is_fallback'] = true;
                $backup['error_message'] = 'Menampilkan salinan data terakhir karena koneksi ke server SIMRS sedang sibuk.';

                return $backup;
            }

            $localSnapshot = $this->getLocalBedAvailability();
            if ($localSnapshot !== null) {
                return $localSnapshot;
            }

            return $this->getEmptyOrFallbackStructure();
        });
    }

    /**
     * Use CMS-maintained bed figures when SIMRS and its cached snapshot are unavailable.
     *
     * @return array{
     *     beds: list<array{id: int, ruangan: string, kelas: string, kosong: int, available: int, isi: int, occupied: int, dipesan: int, reserved: int, total: int, occupancy_percent: int, is_available: bool, status_label: string, status_badge: string}>,
     *     summary: array{total_kapasitas: int, total_kosong: int, total_isi: int, total_dipesan: int, total_ruangan: int, tingkat_okupansi: int},
     *     classes: list<string>,
     *     last_updated: string,
     *     is_live: bool,
     *     is_fallback: bool,
     *     source: string,
     *     error_message: string
     * }|null
     */
    protected function getLocalBedAvailability(): ?array
    {
        $localBeds = $this->bedRepository->getOrdered();

        if ($localBeds->isEmpty()) {
            return null;
        }

        $rawItems = $localBeds->map(function (Bed $bed): array {
            $total = max(0, (int) $bed->total);
            $available = min($total, max(0, (int) $bed->available));
            $occupied = min($total - $available, max(0, (int) $bed->occupied));

            return [
                'ruangan' => trim((string) $bed->class_name) ?: 'Ruang Perawatan',
                'kelas' => trim((string) $bed->class_name) ?: 'Umum',
                'kosong' => $available,
                'dipesan' => max(0, $total - $available - $occupied),
                'isi' => $occupied,
            ];
        })->all();
        $snapshot = $this->processSimrsBedItems($rawItems);
        $lastUpdated = $localBeds->max('updated_at');

        $snapshot['last_updated'] = $lastUpdated
                ? $lastUpdated->format('d M Y, H:i').' WIB'
                : now()->format('d M Y, H:i').' WIB';
        $snapshot['is_live'] = false;
        $snapshot['is_fallback'] = true;
        $snapshot['source'] = 'Data lokal CMS';
        $snapshot['error_message'] = 'Data SIMRS belum dapat dijangkau; data CMS lokal ditampilkan.';

        return $snapshot;
    }

    /**
     * Memproses data mentah dari API SIMRS menjadi array terstruktur dengan kalkulasi lengkap
     */
    protected function processSimrsBedItems(array $rawItems): array
    {
        $beds = [];
        $totalKapasitas = 0;
        $totalKosong = 0;
        $totalIsi = 0;
        $totalDipesan = 0;
        $classesSet = [];

        foreach ($rawItems as $idx => $item) {
            $ruangan = trim((string) ($item['ruangan'] ?? 'Ruang Perawatan'));
            $kelas = trim((string) ($item['kelas'] ?? 'Umum'));
            $kosong = max(0, (int) ($item['kosong'] ?? 0));
            $dipesan = max(0, (int) ($item['dipesan'] ?? 0));
            $isi = max(0, (int) ($item['isi'] ?? 0));
            $total = $kosong + $isi + $dipesan;

            $totalKapasitas += $total;
            $totalKosong += $kosong;
            $totalIsi += $isi;
            $totalDipesan += $dipesan;

            if ($kelas !== '') {
                $classesSet[$kelas] = true;
            }

            $occupancyPercent = $total > 0 ? round((($isi + $dipesan) / $total) * 100) : 0;

            $beds[] = [
                'id' => $idx + 1,
                'ruangan' => $ruangan,
                'kelas' => $kelas,
                'kosong' => $kosong,
                'available' => $kosong,
                'isi' => $isi,
                'occupied' => $isi,
                'dipesan' => $dipesan,
                'reserved' => $dipesan,
                'total' => $total,
                'occupancy_percent' => $occupancyPercent,
                'is_available' => $kosong > 0,
                'status_label' => $kosong > 0 ? 'Tersedia ('.$kosong.' Bed)' : 'Penuh',
                'status_badge' => $kosong > 0 ? 'emerald' : 'rose',
            ];
        }

        $overallOccupancy = $totalKapasitas > 0
            ? round((($totalIsi + $totalDipesan) / $totalKapasitas) * 100)
            : 0;

        return [
            'beds' => $beds,
            'summary' => [
                'total_kapasitas' => $totalKapasitas,
                'total_kosong' => $totalKosong,
                'total_isi' => $totalIsi,
                'total_dipesan' => $totalDipesan,
                'total_ruangan' => count(array_unique(array_column($beds, 'ruangan'))),
                'tingkat_okupansi' => $overallOccupancy,
            ],
            'classes' => array_keys($classesSet),
            'last_updated' => now()->format('d M Y, H:i').' WIB',
            'is_live' => true,
            'is_fallback' => false,
            'source' => 'SIMRS GOS2 RSUD R.A.A. Tjokronegoro',
        ];
    }

    /**
     * Struktur kosong default jika belum ada data sama sekali
     */
    protected function getEmptyOrFallbackStructure(): array
    {
        return [
            'beds' => [],
            'summary' => [
                'total_kapasitas' => 0,
                'total_kosong' => 0,
                'total_isi' => 0,
                'total_dipesan' => 0,
                'total_ruangan' => 0,
                'tingkat_okupansi' => 0,
            ],
            'classes' => [],
            'last_updated' => now()->format('d M Y, H:i').' WIB',
            'is_live' => false,
            'is_fallback' => true,
            'source' => 'SIMRS GOS2 RSUD R.A.A. Tjokronegoro',
        ];
    }

    public function getAllOrdered(): Collection
    {
        return $this->bedRepository->getOrdered();
    }

    public function getTotalBedsCount(): int
    {
        return $this->bedRepository->getTotalBedsCount();
    }

    public function getAvailableBedsCount(): int
    {
        return $this->bedRepository->getAvailableBedsCount();
    }

    public function updateBeds(array $bedsData): void
    {
        foreach ($bedsData as $id => $data) {
            /** @var Bed|null $bed */
            $bed = $this->bedRepository->findById($id);
            if ($bed) {
                $total = (int) ($data['total'] ?? $bed->total);
                $occupied = (int) ($data['occupied'] ?? $bed->occupied);
                $available = max(0, $total - $occupied);

                $bed->update([
                    'total' => $total,
                    'occupied' => $occupied,
                    'available' => $available,
                ]);
            }
        }
    }
}
