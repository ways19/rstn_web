<?php

namespace App\Modules\Medical\Services;

use App\Models\Doctor;
use App\Modules\Medical\Contracts\DoctorRepositoryInterface;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class DoctorService
{
    public function __construct(
        protected DoctorRepositoryInterface $doctorRepository
    ) {}

    public function getAllOrdered(): EloquentCollection
    {
        return $this->doctorRepository->getOrdered();
    }

    public function getActiveOrdered(): EloquentCollection
    {
        return $this->doctorRepository->getActiveOrdered();
    }

    public function getSpecialities(): Collection
    {
        return $this->doctorRepository->getSpecialities();
    }

    public function getDoctorDetail(int|string $identifier): Doctor
    {
        /** @var Doctor|null $doctor */
        $doctor = null;

        if (is_numeric($identifier)) {
            $doctor = $this->doctorRepository->findById((int) $identifier);
        }

        if (! $doctor) {
            $doctor = $this->doctorRepository->findBySlug((string) $identifier);
        }

        if (! $doctor) {
            abort(404);
        }

        return $doctor;
    }

    public function countActive(): int
    {
        return $this->doctorRepository->countActive();
    }

    public function createDoctor(array $data): Doctor
    {
        /** @var Doctor $doctor */
        $parsedFocus = $this->parseMultiLineItems($data['clinical_focus'] ?? null);
        $parsedEducation = $this->parseMultiLineItems($data['education'] ?? null);
        $parsedExperience = $this->parseMultiLineItems($data['experience'] ?? null);
        $parsedTraining = $this->parseMultiLineItems($data['training'] ?? null);

        $doctor = $this->doctorRepository->create([
            'name' => $data['name'],
            'speciality' => $data['speciality'],
            'sub_speciality' => $data['sub_speciality'] ?? null,
            'poli' => $data['poli'],
            'room_location' => !empty($data['room_location']) ? trim($data['room_location']) : null,
            'clinical_profile' => !empty($data['clinical_profile']) ? trim($data['clinical_profile']) : null,
            'clinical_focus' => $parsedFocus,
            'schedule' => $data['schedule'],
            'days' => !empty($data['days']) ? Doctor::parseDayRange($data['days']) : Doctor::parseDayRange($data['schedule'] ?? ''),
            'experience' => $parsedExperience,
            'education' => $parsedEducation,
            'training' => $parsedTraining,
            'photo' => $data['photo'] ?: 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=600&q=80',
            'order' => $data['order'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ]);

        return $doctor;
    }

    public function updateDoctor(Doctor $doctor, array $data): Doctor
    {
        $parsedFocus = array_key_exists('clinical_focus', $data)
            ? $this->parseMultiLineItems($data['clinical_focus'])
            : $doctor->getRawOriginal('clinical_focus');

        $parsedEducation = array_key_exists('education', $data)
            ? $this->parseMultiLineItems($data['education'])
            : $doctor->getRawOriginal('education');

        $parsedExperience = array_key_exists('experience', $data)
            ? $this->parseMultiLineItems($data['experience'])
            : $doctor->getRawOriginal('experience');

        $parsedTraining = array_key_exists('training', $data)
            ? $this->parseMultiLineItems($data['training'])
            : $doctor->getRawOriginal('training');

        $doctor->update([
            'name' => $data['name'],
            'speciality' => $data['speciality'],
            'sub_speciality' => $data['sub_speciality'] ?? null,
            'poli' => $data['poli'],
            'room_location' => array_key_exists('room_location', $data) ? (!empty($data['room_location']) ? trim($data['room_location']) : null) : $doctor->getRawOriginal('room_location'),
            'clinical_profile' => array_key_exists('clinical_profile', $data) ? (!empty($data['clinical_profile']) ? trim($data['clinical_profile']) : null) : $doctor->getRawOriginal('clinical_profile'),
            'clinical_focus' => $parsedFocus,
            'schedule' => $data['schedule'],
            'days' => array_key_exists('days', $data)
                ? (!empty($data['days']) ? Doctor::parseDayRange($data['days']) : Doctor::parseDayRange($data['schedule'] ?? ''))
                : ($doctor->days ?? []),
            'experience' => $parsedExperience,
            'education' => $parsedEducation,
            'training' => $parsedTraining,
            'photo' => array_key_exists('photo', $data) && $data['photo'] !== null ? $data['photo'] : $doctor->getRawOriginal('photo'),
            'order' => $data['order'] ?? 0,
            'is_active' => $data['is_active'] ?? false,
        ]);

        return $doctor;
    }

    private function parseMultiLineItems(mixed $input): ?array
    {
        if (empty($input)) {
            return null;
        }

        $rawItems = is_string($input)
            ? preg_split('/\r\n|\r|\n/', $input)
            : (array) $input;

        $clean = array_values(array_filter(array_map('trim', $rawItems), fn($i) => $i !== ''));
        return !empty($clean) ? $clean : null;
    }

    public function deleteDoctor(Doctor $doctor): bool
    {
        return $this->doctorRepository->delete($doctor->id);
    }

    public const SIMRS_POLI_MAP = [
        'PENYAKIT DALAM' => [
            'poli' => 'Penyakit Dalam',
            'speciality' => 'Spesialis Penyakit Dalam',
        ],
        'ANAK' => [
            'poli' => 'Anak',
            'speciality' => 'Spesialis Anak',
        ],
        'OBGYN' => [
            'poli' => 'Obgyn',
            'speciality' => 'Spesialis Obstetri & Ginekologi (Kebidanan & Kandungan)',
        ],
        'SARAF' => [
            'poli' => 'Saraf',
            'speciality' => 'Spesialis Saraf (Neurologi)',
        ],
        'ORTHOPEDI' => [
            'poli' => 'Orthopedi',
            'speciality' => 'Spesialis Orthopedi & Traumatologi',
        ],
        'REHABILITASI MEDIK' => [
            'poli' => 'Rehabilitasi Medik',
            'speciality' => 'Spesialis Kedokteran Fisik & Rehabilitasi',
        ],
        'BEDAH' => [
            'poli' => 'Bedah',
            'speciality' => 'Spesialis Bedah Umum',
        ],
        'MATA' => [
            'poli' => 'Mata',
            'speciality' => 'Spesialis Mata',
        ],
        'JANTUNG DAN PEMBULUH DARAH' => [
            'poli' => 'Jantung dan Pembuluh Darah',
            'speciality' => 'Spesialis Jantung & Pembuluh Darah',
        ],
        'PSIKOLOGI' => [
            'poli' => 'Psikologi',
            'speciality' => 'Psikolog Klinis',
        ],
        'THT-KL' => [
            'poli' => 'THT-KL',
            'speciality' => 'Spesialis Telinga, Hidung, Tenggorok & Bedah Kepala Leher (THT-KL)',
        ],
        'THT-BKL' => [
            'poli' => 'THT-KL',
            'speciality' => 'Spesialis Telinga, Hidung, Tenggorok & Bedah Kepala Leher (THT-KL)',
        ],
        'KULIT KELAMIN' => [
            'poli' => 'Kulit Kelamin',
            'speciality' => 'Spesialis Kulit & Kelamin (Dermatologi & Venereologi)',
        ],
        'JIWA' => [
            'poli' => 'Jiwa',
            'speciality' => 'Spesialis Kedokteran Jiwa (Psikiatri)',
        ],
        'GIGI BEDAH MULUT' => [
            'poli' => 'Gigi Bedah Mulut',
            'speciality' => 'Spesialis Gigi Bedah Mulut & Maksilofasial',
        ],
        'GIGI ORTHODONTI' => [
            'poli' => 'Gigi Orthodonti',
            'speciality' => 'Spesialis Orthodonti',
        ],
        'PARU' => [
            'poli' => 'Paru',
            'speciality' => 'Spesialis Paru (Pulmonologi)',
        ],
        'HEMODIALISA' => [
            'poli' => 'Hemodialisa',
            'speciality' => 'Spesialis Penyakit Dalam',
        ],
        'RADIOLOGI' => [
            'poli' => 'Radiologi',
            'speciality' => 'Spesialis Radiologi',
        ],
        'PATOLOGI KLINIK' => [
            'poli' => 'Patologi Klinik',
            'speciality' => 'Spesialis Patologi Klinik',
        ],
        'ANESTESI' => [
            'poli' => 'Anestesi',
            'speciality' => 'Spesialis Anestesiologi & Terapi Intensif',
        ],
        'UMUM' => [
            'poli' => 'Umum',
            'speciality' => 'Dokter Umum',
        ],
    ];

    /**
     * Memformat susunan hari menjadi rentang ringkas jika berurutan (misal: "Senin - Rabu", "Senin - Jumat", dll.)
     */
    public static function formatDaysRange(array $days): string
    {
        $allOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $indices = [];
        foreach ($days as $d) {
            $idx = array_search(ucfirst(strtolower(trim($d))), $allOrder, true);
            if ($idx !== false) {
                $indices[] = $idx;
            }
        }
        sort($indices);
        $indices = array_values(array_unique($indices));

        if (count($indices) >= 3) {
            $isConsecutive = true;
            for ($k = 1; $k < count($indices); $k++) {
                if ($indices[$k] !== $indices[$k - 1] + 1) {
                    $isConsecutive = false;
                    break;
                }
            }
            if ($isConsecutive) {
                return $allOrder[$indices[0]] . ' - ' . $allOrder[$indices[count($indices) - 1]];
            }
        }

        return implode(', ', $days);
    }

    /**
     * Format nama poliklinik standar SIMRS yang rapi untuk tampilan web & direktori.
     */
    public function formatPoliName(string $poli): string
    {
        $key = strtoupper(trim(preg_replace('/^(poliklinik|poli)\s+/i', '', trim($poli))));
        return self::SIMRS_POLI_MAP[$key]['poli'] ?? ucwords(strtolower($key));
    }

    /**
     * Mendapatkan nama bidang spesialisasi resmi berdasarkan nama poliklinik SIMRS.
     */
    public function getSpecialityFromPoli(string $poli): string
    {
        $key = strtoupper(trim(preg_replace('/^(poliklinik|poli)\s+/i', '', trim($poli))));
        return self::SIMRS_POLI_MAP[$key]['speciality'] ?? ('Spesialis ' . ucwords(strtolower($key)));
    }

    /**
     * Mengambil jadwal dokter & sisa kuota dari API SIMRS untuk tanggal tertentu.
     * Dilengkapi auto-cache 5 menit agar cepat dan hemat bandwidth.
     *
     * @param string|null $date Format YYYY-MM-DD (default: hari ini)
     * @return array
     */
    public function getSimrsSchedules(?string $date = null): array
    {
        $date = $date ?: now()->format('Y-m-d');
        $cacheKey = "simrs_jadwal_dokter_{$date}";

        return \Illuminate\Support\Facades\Cache::remember($cacheKey, now()->addMinutes(5), function () use ($date) {
            $apiUrl = config('services.simrs.jadwal_url');

            try {
                $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->timeout(10)
                    ->acceptJson()
                    ->get($apiUrl, ['tgl' => $date]);

                if (! $response->successful()) {
                    return [
                        'status' => 'error',
                        'message' => 'Gagal terhubung ke SIMRS (Status: ' . $response->status() . ')',
                        'date' => $date,
                        'data' => [],
                    ];
                }

                $json = $response->json();
                $rawItems = $json['data'] ?? [];

                // Jika respon berupa XML string
                if (empty($rawItems) && is_string($response->body())) {
                    $xml = @simplexml_load_string($response->body());
                    if ($xml && isset($xml->data->item)) {
                        foreach ($xml->data->item as $item) {
                            $rawItems[] = [
                                'idJadwal' => (string) $item->idJadwal,
                                'namaDokter' => (string) $item->namaDokter,
                                'jamPelayanan' => (string) $item->jamPelayanan,
                                'sisaKuota' => (int) $item->sisaKuota,
                            ];
                        }
                    }
                }

                $items = [];
                foreach ($rawItems as $item) {
                    $rawName = trim($item['namaDokter'] ?? '');
                    // Pisahkan berdasarkan ' - ' (spasi strip spasi) agar nama poli seperti 'THT-KL' tidak terpotong
                    $parts = preg_split('/\s+-\s+/', $rawName, 2);
                    $rawPoli = trim($parts[0] ?? 'Umum');
                    $doctorName = trim($parts[1] ?? $rawName);

                    $cleanPoli = $this->formatPoliName($rawPoli);
                    $cleanDoctorName = $this->formatDoctorName($doctorName, $rawPoli);

                    // Saring dokter umum/jaga: website hanya menampilkan dokter spesialis sesuai permintaan
                    if (
                        strcasecmp($rawPoli, 'UMUM') === 0 ||
                        strcasecmp($cleanPoli, 'Umum') === 0 ||
                        strcasecmp($doctorName, 'DOKTER UMUM') === 0 ||
                        strcasecmp($doctorName, 'DOKTER UMUM JAGA') === 0 ||
                        strcasecmp($doctorName, 'DOKTER JAGA') === 0 ||
                        stripos($doctorName, 'dokter umum') !== false ||
                        stripos($cleanDoctorName, 'dokter umum') !== false
                    ) {
                        continue;
                    }

                    $matchedDoctor = $this->findLocalDoctor($doctorName);

                    $finalDoctorName = $matchedDoctor?->name ?: $cleanDoctorName;
                    $speciality = $matchedDoctor?->speciality ?: $this->getSpecialityFromPoli($rawPoli);
                    $photo = $matchedDoctor?->photo ?: 'https://ui-avatars.com/api/?name=' . urlencode($cleanDoctorName) . '&background=f0fdfa&color=007b83&size=200&bold=true&font-size=0.38';

                    $schedule = $matchedDoctor?->schedule;
                    $scheduleLines = [];
                    if ($schedule) {
                        $parts = array_map('trim', explode(';', $schedule));
                        foreach ($parts as $p) {
                            if ($p !== '') {
                                $scheduleLines[] = $p;
                            }
                        }
                    }
                    if (empty($scheduleLines) && !empty($item['jamPelayanan']) && $item['jamPelayanan'] !== '-') {
                        $scheduleLines = ['Pelayanan: ' . $item['jamPelayanan'] . ' WIB'];
                    }

                    $items[] = [
                        'id_jadwal' => $item['idJadwal'] ?? null,
                        'raw_name' => $rawName,
                        'raw_poli' => $rawPoli,
                        'poli' => $cleanPoli,
                        'speciality' => $speciality,
                        'doctor_name' => $finalDoctorName,
                        'jam_pelayanan' => $item['jamPelayanan'] ?? '-',
                        'photo' => $photo,
                        'local_id' => $matchedDoctor?->id,
                        'slug' => $matchedDoctor?->slug,
                        'schedule' => $schedule,
                        'schedule_lines' => $scheduleLines,
                    ];
                }

                return [
                    'status' => 'success',
                    'message' => $json['message'] ?? 'Jadwal berhasil dimuat',
                    'date' => $date,
                    'is_holiday' => empty($items),
                    'total' => count($items),
                    'data' => $items,
                ];
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('SIMRS Schedule Fetch Error: ' . $e->getMessage());

                return [
                    'status' => 'error',
                    'message' => 'Layanan jadwal SIMRS sedang tidak dapat dijangkau.',
                    'date' => $date,
                    'data' => [],
                ];
            }
        });
    }

    /**
     * Merapikan nama dokter agar seragam dan gelar profesi sesuai.
     */
    protected function formatDoctorName(string $name, string $poli = ''): string
    {
        $name = trim($name);
        $upper = strtoupper($name);

        if ($upper === 'DOKTER UMUM') {
            return 'Dokter Umum Jaga';
        }

        // Cek apakah tenaga psikolog (bukan dokter medis umum)
        $isPsychologist = stripos($name, 'M.Psi') !== false || stripos($name, 'S.Psi') !== false || stripos($poli, 'PSIKOLOGI') !== false;

        // Pisahkan gelar di belakang jika ada koma (misal: "FAIRUZATUL HAKIMAH ALAMSYAH,M.Psi")
        $titleSuffix = '';
        if (str_contains($name, ',')) {
            $nameParts = explode(',', $name, 2);
            $candidateSuffix = trim($nameParts[1]);
            // Jika akhiran koma berupa ", DR." atau ", dr." (seperti pada SIMRS: "MUHAMMAD YUSUF, DR.")
            if (preg_match('/^dr\.?$/i', $candidateSuffix)) {
                $name = trim($nameParts[0]);
            } else {
                $name = trim($nameParts[0]);
                $titleSuffix = ', ' . $candidateSuffix;
            }
        }

        // Jika format UPPERCASE semua, ubah nama utama menjadi Title Case
        if (ctype_upper(str_replace([' ', '.', '-'], '', $name))) {
            $name = ucwords(strtolower($name));
        }

        $fullName = $name . $titleSuffix;

        if ($isPsychologist) {
            return $fullName;
        }

        // Jika sudah diawali dokter/dokter gigi
        if (preg_match('/^(dr\.|drg\.|dr |drg )/i', $fullName)) {
            return $fullName;
        }

        return 'dr. ' . $fullName;
    }

    /**
     * Mencocokkan dokter SIMRS dengan database lokal menggunakan token kata.
     */
    protected function findLocalDoctor(string $name): ?Doctor
    {
        static $localDoctors = null;
        if ($localDoctors === null) {
            $localDoctors = Doctor::where('is_active', true)->get();
        }

        $normalizeWords = function ($str) {
            $str = strtolower(preg_replace('/[^a-zA-Z\s]/', ' ', $str));
            $words = array_filter(explode(' ', $str));
            return array_values(array_filter($words, fn($w) => !in_array($w, ['dr', 'drg', 'sp', 'm', 'og', 'ot', 'kj', 'tht', 'thtbkl', 'mmr', 'mpsi', 'spsi', 'i', 'w', 'k'])));
        };

        $searchWords = $normalizeWords($name);
        if (empty($searchWords)) {
            return null;
        }

        $bestDoc = null;
        $maxMatchCount = 0;

        foreach ($localDoctors as $doc) {
            $docWords = $normalizeWords($doc->name);
            $intersect = array_intersect($searchWords, $docWords);
            $matchCount = count($intersect);

            if ($matchCount > 0 && $matchCount > $maxMatchCount) {
                $maxMatchCount = $matchCount;
                $bestDoc = $doc;
            }
        }

        return $maxMatchCount >= 1 ? $bestDoc : null;
    }

    /**
     * Menyinkronkan daftar dokter dan jadwal praktik dari API SIMRS ke database CMS lokal.
     * Mengambil jadwal per hari selama $daysAhead hari ke depan dan merangkumnya menjadi jadwal mingguan.
     */
    public function syncDoctorsFromSimrs(int $daysAhead = 7, bool $forceUpdateSchedule = true): array
    {
        $added = [];
        $existing = [];

        $scannedDoctors = [];
        $daysIndo = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $orderDays = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        for ($i = 0; $i < $daysAhead; $i++) {
            $time = strtotime("+$i days");
            $date = date('Y-m-d', $time);
            $dayName = $daysIndo[date('l', $time)];
            if ($dayName === 'Minggu') continue;

            $res = $this->getSimrsSchedules($date);
            if (!empty($res['data'])) {
                foreach ($res['data'] as $item) {
                    $rawName = $item['raw_name'] ?? '';
                    $parts = preg_split('/\s+-\s+/', $rawName, 2);
                    $poli = trim($parts[0] ?? 'Umum');
                    $doctorName = trim($parts[1] ?? $rawName);
                    $jam = $item['jam_pelayanan'] ?? null;

                    // Lewati placeholder dokter jaga umum jika ada (khusus dokter spesialis)
                    if (
                        strcasecmp($poli, 'UMUM') === 0 ||
                        strcasecmp($doctorName, 'DOKTER UMUM') === 0 ||
                        strcasecmp($doctorName, 'DOKTER UMUM JAGA') === 0 ||
                        strcasecmp($doctorName, 'DOKTER JAGA') === 0 ||
                        stripos($doctorName, 'dokter umum') !== false
                    ) {
                        continue;
                    }

                    $cleanName = $this->formatDoctorName($doctorName, $poli);
                    $key = strtolower(preg_replace('/[^a-zA-Z]/', '', $cleanName));

                    if (!isset($scannedDoctors[$key])) {
                        $scannedDoctors[$key] = [
                            'clean_name' => $cleanName,
                            'raw_name' => $doctorName,
                            'poli' => $poli,
                            'day_map' => [],
                            'active_days' => [],
                        ];
                    }

                    if ($jam && $jam !== '-') {
                        if (!isset($scannedDoctors[$key]['day_map'][$dayName])) {
                            $scannedDoctors[$key]['day_map'][$dayName] = [];
                        }
                        if (!in_array($jam, $scannedDoctors[$key]['day_map'][$dayName])) {
                            $scannedDoctors[$key]['day_map'][$dayName][] = $jam;
                        }
                        if (!in_array($dayName, $scannedDoctors[$key]['active_days'])) {
                            $scannedDoctors[$key]['active_days'][] = $dayName;
                        }
                    }
                }
            }
        }

        $currentMaxOrder = (int) Doctor::max('order');

        foreach ($scannedDoctors as $doc) {
            // Susun teks jadwal rapi berdasarkan jam pelayanan per hari
            $dayMap = $doc['day_map'];
            $hourGroup = [];
            foreach ($orderDays as $d) {
                if (isset($dayMap[$d])) {
                    $hStr = implode(', ', $dayMap[$d]);
                    $hourGroup[$hStr][] = $d;
                }
            }

            $scheduleStrings = [];
            foreach ($hourGroup as $hStr => $days) {
                $daysStr = self::formatDaysRange($days);
                $scheduleStrings[] = "$daysStr: $hStr WIB";
            }
            $finalSchedule = !empty($scheduleStrings) ? implode('; ', $scheduleStrings) : 'Sesuai Jadwal Poliklinik SIMRS';
            $activeDays = !empty($doc['active_days']) ? array_values(array_intersect($orderDays, $doc['active_days'])) : ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

            $cleanPoli = $this->formatPoliName($doc['poli']);
            $speciality = $this->getSpecialityFromPoli($doc['poli']);

            $local = $this->findLocalDoctor($doc['raw_name']);
            if ($local) {
                // Perbarui dan samakan Spesialisasi & Poliklinik sesuai data SIMRS
                $local->poli = $cleanPoli;
                $local->speciality = $speciality;

                // Sinkronkan jadwal & hari praktik dari SIMRS
                if ($forceUpdateSchedule && !empty($scheduleStrings)) {
                    $local->schedule = $finalSchedule;
                    $local->days = $activeDays;
                } elseif (empty($local->schedule) || $local->schedule === 'Sesuai Jadwal Poliklinik SIMRS' || str_contains($local->schedule, 'SIMRS')) {
                    $local->schedule = $finalSchedule;
                    $local->days = $activeDays;
                }
                $local->save();

                $existing[] = [
                    'simrs_name' => $doc['clean_name'],
                    'local_name' => $local->name,
                    'schedule' => $local->schedule,
                ];
                continue;
            }

            $currentMaxOrder++;
            $newDoc = Doctor::create([
                'name' => $doc['clean_name'],
                'speciality' => $speciality,
                'sub_speciality' => null,
                'poli' => $cleanPoli,
                'schedule' => $finalSchedule,
                'days' => $activeDays,
                'photo' => 'https://ui-avatars.com/api/?name=' . urlencode($doc['clean_name']) . '&background=f0fdfa&color=007b83&size=400&bold=true&font-size=0.38',
                'order' => $currentMaxOrder,
                'is_active' => true,
            ]);

            $added[] = $newDoc->name;
        }

        return [
            'total_scanned' => count($scannedDoctors),
            'added_count' => count($added),
            'added' => $added,
            'existing_count' => count($existing),
            'existing' => $existing,
        ];
    }
}
