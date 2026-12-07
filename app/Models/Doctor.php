<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Doctor extends Model
{
    protected $fillable = [
        'name', 'slug', 'speciality', 'sub_speciality', 'poli', 'room_location',
        'clinical_profile', 'clinical_focus',
        'schedule', 'days', 'experience', 'education', 'training',
        'photo', 'order', 'is_active'
    ];

    protected static function booted(): void
    {
        static::saving(function (Doctor $doctor) {
            if (empty($doctor->slug) || ($doctor->isDirty('name') && ! $doctor->isDirty('slug'))) {
                $baseSlug = Str::slug($doctor->name);
                $slug = $baseSlug;
                $count = 1;
                while (static::where('slug', $slug)->where('id', '!=', $doctor->id)->exists()) {
                    $slug = $baseSlug . '-' . (++$count);
                }
                $doctor->slug = $slug;
            }
        });
    }

    public function getProfileUrlAttribute(): string
    {
        return route('doctors.detail', $this->slug ?: $this->id);
    }

    protected $casts = [
        'days' => 'array',
        'clinical_focus' => 'array',
        'is_active' => 'boolean',
    ];

    public function getEducationAttribute($value): array
    {
        return $this->castToArray($value);
    }

    public function getExperienceAttribute($value): array
    {
        return $this->castToArray($value);
    }

    public function getTrainingAttribute($value): array
    {
        return $this->castToArray($value);
    }

    protected function castToArray($value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value)));
        }
        if (empty($value)) {
            return [];
        }
        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            return array_values(array_filter(array_map('trim', $decoded)));
        }

        $lines = preg_split('/[\r\n;]+/', (string) $value);
        $clean = [];
        foreach ($lines as $line) {
            $line = trim(preg_replace('/^[\s*•\-\–\—\d+\.]+/u', '', trim($line)));
            if (!empty($line)) {
                $clean[] = $line;
            }
        }
        return $clean;
    }

    protected $appends = [
        'jam_pelayanan',
        'schedule_items',
    ];

    public function getScheduleItemsAttribute(): array
    {
        if (empty($this->schedule)) {
            return [
                ['days' => 'Senin - Jumat', 'time' => '08:00 - 12:00 WIB']
            ];
        }

        $items = [];
        $segments = explode(';', $this->schedule);
        foreach ($segments as $segment) {
            $segment = trim($segment);
            if (empty($segment)) continue;

            if (str_contains($segment, ':')) {
                $parts = explode(':', $segment, 2);
                $days = trim($parts[0]);
                $time = trim($parts[1]);

                $days = preg_replace('/[–\x{2013}\x{2014}]/u', ' - ', $days);
                $days = preg_replace('/\s*-\s*/', ' - ', $days);

                // Normalisasi rentang hari bersambung agar ringkas dan rapi (misal: Senin - Kamis & Jumat - Sabtu => Senin - Sabtu)
                $days = preg_replace('/\bSenin\s*-\s*Kamis\s*(&|dan|\+)\s*Jumat\s*-\s*Sabtu\b/ui', 'Senin - Sabtu', $days);
                $days = preg_replace('/\bSenin\s*-\s*Jumat\s*(&|dan|\+)\s*Sabtu\b/ui', 'Senin - Sabtu', $days);

                $time = preg_replace('/[–\x{2013}\x{2014}]/u', ' - ', $time);
                $time = preg_replace('/\s*-\s*/', ' - ', $time);

                if (preg_match('/libur|tutup|cuti|tidak\s+praktik/i', $time)) {
                    $time = 'Libur';
                } elseif (!str_contains(strtolower($time), 'wib') && !empty($time) && preg_match('/\d/', $time)) {
                    $time .= ' WIB';
                }
                $items[] = [
                    'days' => $days,
                    'time' => $time,
                ];
            } else {
                $items[] = [
                    'days' => $segment,
                    'time' => '',
                ];
            }
        }

        return $items;
    }

    public function getJamPelayananAttribute(): string
    {
        if ($this->schedule && preg_match('/(\d{1,2}[.:]\d{2})\s*[–\x{2013}\x{2014}-]\s*(\d{1,2}[.:]\d{2})/u', $this->schedule, $m)) {
            $start = str_replace('.', ':', trim($m[1]));
            $end = str_replace('.', ':', trim($m[2]));
            if (strlen($start) === 4) $start = '0' . $start;
            if (strlen($end) === 4) $end = '0' . $end;
            return "{$start}-{$end}";
        }
        return '08:00-12:00';
    }

    public static function formatPhotoUrl(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        // Konversi otomatis link Google Drive ke direct thumbnail/image URL
        if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $value, $matches)) {
            return "https://drive.google.com/thumbnail?id={$matches[1]}&sz=w1000";
        }

        return $value;
    }

    public function getPhotoAttribute($value): ?string
    {
        if (!$value) {
            return null;
        }

        // Jika link Google Drive, ubah otomatis ke direct image URL
        if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $value, $matches)) {
            return "https://drive.google.com/thumbnail?id={$matches[1]}&sz=w1000";
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '//')) {
            return $value;
        }

        $cleanPath = ltrim($value, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        }

        return asset('storage/' . $cleanPath);
    }

    /**
     * Menentukan lokasi lantai dan ruangan poliklinik secara akurat di RSUD R.A.A. Tjokronegoro.
     * Berdasarkan tata ruang RSUD R.A.A. Tjokronegoro:
     * - Lantai 1: Pelayanan Rawat Jalan umum, IGD, Penunjang Medis, dll.
     * - Lantai 2: Poli Saraf, Poli Psikologi, Poli THT-KL, Unit Hemodialisa, serta Rawat Inap Reguler (Gelatik/Kenari).
     * - Lantai 3: Rawat Inap VIP/VVIP (Paviliun) & Aula.
     * - Lantai 4: Manajemen / Kantor Direksi.
     */
    public function getRoomLocationAttribute($value = null): string
    {
        if (!empty($value)) {
            return $value;
        }

        $poli = strtolower($this->poli ?? '');

        if (str_contains($poli, 'mata')) {
            return 'Poli Mata (Lantai 1)';
        }
        if (str_contains($poli, 'tht')) {
            return 'Poli THT-KL (Lantai 2)';
        }
        if (str_contains($poli, 'gigi') || str_contains($poli, 'mulut') || str_contains($poli, 'orthodonti')) {
            return 'Poli Gigi & Mulut (Lantai 1)';
        }
        if (str_contains($poli, 'kulit') || str_contains($poli, 'kelamin') || str_contains($poli, 'dermatologi')) {
            return 'Poli Kulit & Kelamin (Lantai 1)';
        }
        if (str_contains($poli, 'jiwa') || str_contains($poli, 'psikiatri')) {
            return 'Poli Jiwa (Lantai 1)';
        }
        if (str_contains($poli, 'psikolog')) {
            return 'Poli Psikologi (Lantai 2)';
        }

        // Rawat Jalan Lainnya
        if (str_contains($poli, 'penyakit dalam') || str_contains($poli, 'dalam')) {
            return 'Poli Penyakit Dalam (Lantai 1)';
        }
        if (str_contains($poli, 'anak')) {
            return 'Poli Anak (Lantai 1)';
        }
        if (str_contains($poli, 'obgyn') || str_contains($poli, 'kandungan') || str_contains($poli, 'kebidanan')) {
            return 'Poli Kebidanan & Kandungan (Lantai 1)';
        }
        if (str_contains($poli, 'saraf') || str_contains($poli, 'neurologi')) {
            return 'Poli Saraf (Lantai 2)';
        }
        if (str_contains($poli, 'orthopedi') || str_contains($poli, 'ortopedi')) {
            return 'Poli Orthopedi (Lantai 1)';
        }
        if (str_contains($poli, 'bedah')) {
            return 'Poli Bedah (Lantai 1)';
        }
        if (str_contains($poli, 'jantung')) {
            return 'Poli Jantung & Pembuluh Darah (Lantai 1)';
        }
        if (str_contains($poli, 'paru')) {
            return 'Poli Paru (Lantai 1)';
        }
        if (str_contains($poli, 'rehab') || str_contains($poli, 'fisioterapi')) {
            return 'Instalasi Rehabilitasi Medik (Lantai 1)';
        }
        if (str_contains($poli, 'hemodialisa') || str_contains($poli, 'hemodial') || str_contains($poli, 'cuci darah')) {
            return 'Unit Hemodialisa (Lantai 2)';
        }

        return 'Poliklinik ' . ($this->poli ?: 'Rawat Jalan') . ' (Lantai 1)';
    }

    public const DAYS_OF_WEEK = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    /**
     * Mem-parsing string teks hari (tunggal, majemuk, maupun rentang dengan tanda '-', '–', 's/d', 'sampai')
     * menjadi daftar hari lengkap (contoh: "Senin - Rabu" => ["Senin", "Selasa", "Rabu"]).
     *
     * @param string|array|null $text
     * @return array
     */
    public static function parseDayRange($text): array
    {
        if (empty($text)) {
            return [];
        }

        if (is_array($text)) {
            $all = [];
            foreach ($text as $t) {
                foreach (static::parseDayRange($t) as $d) {
                    $all[] = $d;
                }
            }
            $orderMap = array_flip(self::DAYS_OF_WEEK);
            $unique = array_unique($all);
            usort($unique, fn($a, $b) => ($orderMap[$a] ?? 99) <=> ($orderMap[$b] ?? 99));
            return array_values($unique);
        }

        $result = [];

        // Normalisasi: huruf kecil, hapus apostrof (Jum'at => jumat)
        $normalized = strtolower(str_replace(["'", '’', '`'], '', (string) $text));

        // Pisahkan token berdasarkan koma, titik koma, slash tunggal, simbol &, plus, atau kata 'dan'
        $tokens = preg_split('/[,;&+]|\bdan\b/ui', $normalized);

        foreach ($tokens as $token) {
            $token = trim($token);
            if ($token === '') {
                continue;
            }

            // Rentang hari: "Senin - Rabu", "SENIN-RABU", "Sen-Rab", "Senin s/d Rabu", "Senin sampai Rabu"
            if (preg_match('/([a-z]+)\s*(?:[-–—\x{2013}\x{2014}]|\bs\.?\/?d\.?\b|\bsampai\b|\bhingga\b)\s*([a-z]+)/u', $token, $m)) {
                $startIdx = static::dayIndexFromWord($m[1]);
                $endIdx = static::dayIndexFromWord($m[2]);

                if ($startIdx !== null && $endIdx !== null) {
                    // Dukung juga rentang melewati akhir pekan (misal Sabtu - Senin)
                    $i = $startIdx;
                    while (true) {
                        $result[] = self::DAYS_OF_WEEK[$i];
                        if ($i === $endIdx) break;
                        $i = ($i + 1) % 7;
                    }
                    continue;
                }
            }

            // Hari tunggal / daftar dipisah spasi (nama lengkap maupun singkatan)
            foreach (preg_split('/[^a-z]+/', $token) as $word) {
                $idx = static::dayIndexFromWord($word);
                if ($idx !== null) {
                    $result[] = self::DAYS_OF_WEEK[$idx];
                }
            }
        }

        $orderMap = array_flip(self::DAYS_OF_WEEK);
        $unique = array_unique($result);
        usort($unique, fn($a, $b) => ($orderMap[$a] ?? 99) <=> ($orderMap[$b] ?? 99));

        return array_values($unique);
    }

    /**
     * Mengubah kata hari (lengkap / singkatan, mis. "senin", "sen", "jumat", "jum", "ahad") menjadi indeks 0-6.
     */
    protected static function dayIndexFromWord(string $word): ?int
    {
        $w = preg_replace('/[^a-z]/', '', strtolower($word));
        if (strlen($w) < 3) {
            return null;
        }
        $map = ['sen' => 0, 'sel' => 1, 'rab' => 2, 'kam' => 3, 'jum' => 4, 'sab' => 5, 'min' => 6, 'aha' => 6];
        $prefix = substr($w, 0, 3);
        if (!isset($map[$prefix])) {
            return null;
        }
        $full = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'][$map[$prefix]];
        // Pastikan kata memang awalan nama hari (hindari kata lain seperti "selesai", "minimal")
        if ($prefix === 'aha') {
            return str_starts_with('ahad', $w) ? 6 : null;
        }
        return str_starts_with($full, $w) ? $map[$prefix] : null;
    }

    public function getDaysAttribute($value): array
    {
        $raw = $this->castToArray($value);
        $expanded = [];
        foreach ($raw as $item) {
            foreach (static::parseDayRange((string)$item) as $d) {
                $expanded[] = $d;
            }
        }

        // Jika field days di database kosong atau ada rentang di schedule aktif, satukan hari aktif dari schedule
        if (!empty($this->schedule)) {
            $segments = explode(';', $this->schedule);
            foreach ($segments as $segment) {
                if (str_contains($segment, ':')) {
                    [$dPart, $tPart] = explode(':', $segment, 2);
                    if (!preg_match('/libur|tutup|cuti|tidak\s+praktik/i', $tPart)) {
                        foreach (static::parseDayRange($dPart) as $d) {
                            $expanded[] = $d;
                        }
                    }
                }
            }
        }

        $orderMap = array_flip(self::DAYS_OF_WEEK);
        $unique = array_unique($expanded);
        usort($unique, fn($a, $b) => ($orderMap[$a] ?? 99) <=> ($orderMap[$b] ?? 99));

        return array_values($unique);
    }

    public function setDaysAttribute($value): void
    {
        $raw = is_array($value) ? $value : (is_string($value) ? explode(',', $value) : []);
        $expanded = [];
        foreach ($raw as $item) {
            foreach (static::parseDayRange((string)$item) as $d) {
                $expanded[] = $d;
            }
        }

        $orderMap = array_flip(self::DAYS_OF_WEEK);
        $unique = array_unique($expanded);
        usort($unique, fn($a, $b) => ($orderMap[$a] ?? 99) <=> ($orderMap[$b] ?? 99));

        $this->attributes['days'] = json_encode(array_values($unique));
    }

    /**
     * Mengecek apakah hari tertentu secara eksplisit berstatus Libur / Tutup / Tidak Praktik.
     */
    public function isDayLibur(string $day): bool
    {
        $dayNorm = ucfirst(strtolower(trim($day)));

        if ($this->schedule) {
            $segments = explode(';', $this->schedule);
            foreach ($segments as $segment) {
                $segment = trim($segment);
                if (empty($segment) || !str_contains($segment, ':')) continue;

                [$dPart, $tPart] = explode(':', $segment, 2);
                if (preg_match('/libur|tutup|cuti|tidak\s+praktik/i', $tPart)) {
                    $matchedDays = static::parseDayRange($dPart);
                    if (in_array($dayNorm, $matchedDays, true)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    /**
     * Mengecek apakah hari tersebut tercantum dalam jadwal dokter (baik aktif maupun libur).
     */
    public function hasDayInSchedule(string $day): bool
    {
        return $this->isDayActive($day) || $this->isDayLibur($day);
    }

    /**
     * Mengecek apakah dokter aktif/masuk pada hari tertentu (Senin - Sabtu / Minggu).
     */
    public function isDayActive(string $day): bool
    {
        $dayNorm = ucfirst(strtolower(trim($day)));

        // 1. Cek apakah ada segmen jadwal yang menyatakan hari ini Libur / Tidak Praktik
        if ($this->isDayLibur($day)) {
            return false;
        }

        // 2. Cek apakah ada dalam daftar hari aktif (yang sudah terexpand dari days dan schedule)
        $activeDays = $this->days;
        if (!empty($activeDays)) {
            return in_array($dayNorm, $activeDays, true);
        }

        // 3. Fallback periksa langsung dari teks string schedule
        if ($this->schedule) {
            $segments = explode(';', $this->schedule);
            foreach ($segments as $segment) {
                $segment = trim($segment);
                if (empty($segment) || !str_contains($segment, ':')) continue;

                [$dPart, $tPart] = explode(':', $segment, 2);
                if (preg_match('/libur|tutup|cuti|tidak\s+praktik/i', $tPart)) {
                    continue;
                }

                $matched = static::parseDayRange($dPart);
                if (in_array($dayNorm, $matched, true)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Mendapatkan jam pelayanan spesifik untuk hari tertentu dari ringkasan jadwal.
     */
    public function getTimeForDay(string $day): string
    {
        if (!$this->isDayActive($day)) {
            return '-';
        }

        if (empty($this->schedule)) {
            return '08.00 - 12.00 WIB';
        }

        $dayNorm = ucfirst(strtolower(trim($day)));
        $segments = explode(';', $this->schedule);

        foreach ($segments as $segment) {
            $segment = trim($segment);
            if (empty($segment) || !str_contains($segment, ':')) continue;

            [$daysPart, $timePart] = explode(':', $segment, 2);
            $matchedDays = static::parseDayRange($daysPart);

            if (in_array($dayNorm, $matchedDays, true)) {
                $timePart = trim($timePart);
                if (preg_match('/libur|tutup|cuti|tidak\s+praktik/i', $timePart)) {
                    return 'Libur';
                }
                $timePart = preg_replace('/[–\x{2013}\x{2014}]/u', ' - ', $timePart);
                $timePart = preg_replace('/\s*-\s*/', ' - ', $timePart);
                if (!str_contains(strtolower($timePart), 'wib') && !empty($timePart) && preg_match('/\d/', $timePart)) {
                    $timePart .= ' WIB';
                }
                return $timePart;
            }
        }

        if ($this->jam_pelayanan) {
            return str_replace('-', ' - ', $this->jam_pelayanan) . ' WIB';
        }

        return '08.00 - 12.00 WIB';
    }

    /**
     * Deskripsi profil klinis dan keahlian dokter berdasarkan spesialisasi.
     */
    public function getClinicalProfileAttribute($value = null): string
    {
        if (!empty($value)) {
            return $value;
        }

        $spec = strtolower($this->speciality . ' ' . ($this->sub_speciality ?? '') . ' ' . $this->poli);

        if (str_contains($spec, 'penyakit dalam') || str_contains($spec, 'internis') || str_contains($spec, 'hemodialisa')) {
            return "Dokter Spesialis Penyakit Dalam di RSUD R.A.A. Tjokronegoro Purworejo yang berdedikasi memberikan pelayanan medis komprehensif untuk pencegahan, diagnosis dini, serta penatalaksanaan penyakit organ dalam pada pasien dewasa dan lansia. Berkompeten dalam penanganan gangguan metabolik, kardiovaskular, sistem pencernaan, ginjal, serta penyakit degeneratif dan infeksi secara menyeluruh dengan pendekatan berpusat pada pasien (patient-centered care).";
        }

        if (str_contains($spec, 'anak') || str_contains($spec, 'pediatri')) {
            return "Dokter Spesialis Anak di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada pemantauan tumbuh kembang optimal anak sejak bayi hingga remaja. Berkompeten dalam pemberian imunisasi berkala, deteksi dini gangguan pertumbuhan, tata laksana infeksi pediatrik, gizi anak, serta penanganan penyakit kronis pada anak dengan pendekatan yang ramah, nyaman, dan edukatif bagi keluarga.";
        }

        if (str_contains($spec, 'obgyn') || str_contains($spec, 'kandungan') || str_contains($spec, 'obstetri') || str_contains($spec, 'ginekologi')) {
            return "Dokter Spesialis Obstetri dan Ginekologi (Kebidanan & Kandungan) di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada kesehatan reproduksi wanita di setiap fase kehidupan. Berkompeten dalam pemeriksaan kehamilan terpadu (antenatal care), skrining ultrasonografi (USG) kehamilan, persalinan aman, penanganan gangguan menstruasi, kista, miom, serta program keluarga berencana dan kesehatan reproduksi wanita secara holistik.";
        }

        if (str_contains($spec, 'orthopedi') || str_contains($spec, 'ortopedi') || str_contains($spec, 'traumatologi')) {
            return "Dokter Spesialis Orthopedi dan Traumatologi di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada pemulihan kesehatan sistem muskuloskeletal (tulang, sendi, ligamen, tendon, dan otot). Berkompeten dalam penanganan cedera trauma dan patah tulang (fraktur), rekonstruksi sendi, osteoartritis, kelainan bentuk tulang belakang dan anggota gerak, serta pemulihan fungsional pasca cedera fisik.";
        }

        if (str_contains($spec, 'saraf') || str_contains($spec, 'neurologi')) {
            return "Dokter Spesialis Neurologi (Saraf) di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada pencegahan, diagnosis akurat, dan penatalaksanaan gangguan sistem saraf pusat dan saraf tepi. Berkompeten dalam penanganan darurat dan pemulihan stroke, migrain, nyeri kepala, vertigo, epilepsi, neuropati perifer, nyeri saraf pinggang (HNP), serta gangguan motorik dan kognitif.";
        }

        if (str_contains($spec, 'bedah')) {
            return "Dokter Spesialis Bedah di RSUD R.A.A. Tjokronegoro Purworejo yang berdedikasi dalam penanganan tindakan operatif terencana (elektif) maupun darurat (emergensi). Berkompeten dalam prosedur bedah saluran cerna, appendektomi, herniotomi, penanganan tumor jaringan lunak, penanganan luka trauma, serta perawatan luka lanjut dengan standar keselamatan bedah terakreditasi.";
        }

        if (str_contains($spec, 'mata') || str_contains($spec, 'oftalmologi')) {
            return "Dokter Spesialis Mata di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada pemeliharaan penglihatan prima dan penanganan penyakit mata menyeluruh. Berkompeten dalam pemeriksaan kelainan refraksi, diagnosis katarak, glaukoma, retinopati diabetik, infeksi mata, mata kering, serta pencegahan gangguan penglihatan dengan peralatan diagnostik oftalmologi modern.";
        }

        if (str_contains($spec, 'jantung') || str_contains($spec, 'kardiologi')) {
            return "Dokter Spesialis Jantung dan Pembuluh Darah (Kardiologi) di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada deteksi dini, diagnosis, dan terapi komprehensif penyakit kardiovaskular. Berkompeten dalam tata laksana penyakit jantung koroner, gagal jantung kongestif, hipertensi berat, aritmia (gangguan irama jantung), serta evaluasi elektrokardiografi (EKG) dan ekokardiografi.";
        }

        if (str_contains($spec, 'tht') || str_contains($spec, 'telinga')) {
            return "Dokter Spesialis Telinga, Hidung, Tenggorok & Bedah Kepala Leher (THT-KL) di RSUD R.A.A. Tjokronegoro Purworejo yang berkompeten dalam penanganan gangguan pendengaran, sinusitis, rhinitis alergi, infeksi telinga kronik, tonsilitis, polip hidung, gangguan menelan/suara, serta kelainan struktural area kepala dan leher.";
        }

        if (str_contains($spec, 'paru') || str_contains($spec, 'pulmonologi')) {
            return "Dokter Spesialis Paru dan Pernapasan di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada diagnosis dan terapi penyakit sistem respirasi. Berkompeten dalam tata laksana asma bronkial, Penyakit Paru Obstruktif Kronik (PPOK), tuberkulosis (TBC), pneumonia, batuk kronik, infeksi saluran napas, serta evaluasi faal paru (spirometri).";
        }

        if (str_contains($spec, 'kulit') || str_contains($spec, 'kelamin') || str_contains($spec, 'dermatologi') || str_contains($spec, 'd.v.e')) {
            return "Dokter Spesialis Dermatologi, Venereologi, dan Estetika (D.V.E.) di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada kesehatan kulit, rambut, kuku, serta penyakit menular seksual. Berkompeten dalam penanganan dermatitis (eksim), psoriasis, infeksi kulit jamur/bakteri/virus, jerawat, serta tindakan dermatologis terapeutik teruji.";
        }

        if (str_contains($spec, 'jiwa') || str_contains($spec, 'psikiatri')) {
            return "Dokter Spesialis Kedokteran Jiwa (Psikiatri) di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada pemulihan kesehatan mental secara menyeluruh. Berkompeten dalam asesmen medis psikiatrik, psikofarmakoterapi, dan konseling untuk gangguan kecemasan, depresi, gangguan tidur (insomnia), stres adaptif, bipolar, serta psikoterapi suportif terpadu.";
        }

        if (str_contains($spec, 'psikolog')) {
            return "Psikolog Klinis di RSUD R.A.A. Tjokronegoro Purworejo yang berdedikasi memberikan pendampingan psikologis profesional. Berkompeten dalam asesmen psikologis klinis, psikotes, konseling individual, keluarga, dan remaja, manajemen stres, kecemasan emosional, serta pendampingan pemulihan trauma dengan suasana konseling yang aman dan suportif.";
        }

        if (str_contains($spec, 'gigi') || str_contains($spec, 'mulut') || str_contains($spec, 'orthodonti') || str_contains($spec, 'bmm')) {
            return "Dokter Gigi Spesialis di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada perawatan gigi spesialistik, tindakan bedah mulut minor (seperti impaksi gigi bungsu), perawatan maloklusi (kawat gigi/ortodonti), rekonstruksi sendi rahang, serta pemulihan fungsi pengunyahan dan estetika senyum.";
        }

        if (str_contains($spec, 'rehabilitasi') || str_contains($spec, 'k.f.r') || str_contains($spec, 'fisioterapi')) {
            return "Dokter Spesialis Kedokteran Fisik dan Rehabilitasi (KFR) di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada pemulihan fungsi fisik, mobilitas, dan kemandirian pasien pasca stroke, cedera tulang/saraf, nyeri muskuloskeletal kronis, serta rehabilitasi medik komprehensif bagi dewasa maupun anak.";
        }

        if (str_contains($spec, 'radiologi')) {
            return "Dokter Spesialis Radiologi di RSUD R.A.A. Tjokronegoro Purworejo yang bertanggung jawab dalam interpretasi citra diagnostik medis berstandar tinggi. Berkompeten dalam pembacaan foto Rontgen (X-Ray), Ultrasonografi (USG), dan CT-Scan guna menunjang ketepatan diagnosis bagi dokter penanggung jawab pelayanan.";
        }

        if (str_contains($spec, 'patologi')) {
            return "Dokter Spesialis Patologi Klinik di RSUD R.A.A. Tjokronegoro Purworejo yang bertanggung jawab pada akurasi dan kendali mutu pengujian laboratorium klinik darah, urin, cairan tubuh, serta analisis biomarker diagnostik guna membantu penetapan diagnosis dan evaluasi terapi pasien.";
        }

        if (str_contains($spec, 'anestesi')) {
            return "Dokter Spesialis Anestesiologi dan Terapi Intensif di RSUD R.A.A. Tjokronegoro Purworejo yang berfokus pada manajemen anestesi yang aman selama prosedur bedah, penanganan nyeri pasca operasi, resusitasi darurat, serta penatalaksanaan pasien kritis di Unit Perawatan Intensif (ICU).";
        }

        return "Dokter Spesialis di RSUD R.A.A. Tjokronegoro Purworejo yang berdedikasi memberikan pelayanan medis profesional, berstandar tinggi, dan berorientasi pada keselamatan pasien serta mutu pelayanan kesehatan terpadu.";
    }

    /**
     * Fokus kompetensi dan lingkup penanganan klinis dokter.
     */
    public function setClinicalFocusAttribute($value): void
    {
        if (is_string($value)) {
            $lines = preg_split('/\r\n|\r|\n/', $value);
            $clean = array_values(array_filter(array_map('trim', $lines), fn($item) => $item !== ''));
            $this->attributes['clinical_focus'] = !empty($clean) ? json_encode($clean) : null;
        } elseif (is_array($value)) {
            $clean = array_values(array_filter(array_map('trim', $value), fn($item) => $item !== ''));
            $this->attributes['clinical_focus'] = !empty($clean) ? json_encode($clean) : null;
        } else {
            $this->attributes['clinical_focus'] = null;
        }
    }

    public function getClinicalFocusAttribute($value = null): array
    {
        if (is_array($value) && count($value) > 0) {
            $filtered = array_values(array_filter(array_map('trim', $value)));
            if (!empty($filtered)) {
                return $filtered;
            }
        } elseif (is_string($value) && !empty($value)) {
            $decoded = json_decode($value, true);
            if (is_array($decoded) && count($decoded) > 0) {
                $filtered = array_values(array_filter(array_map('trim', $decoded)));
                if (!empty($filtered)) {
                    return $filtered;
                }
            }
        }

        $spec = strtolower($this->speciality . ' ' . ($this->sub_speciality ?? '') . ' ' . $this->poli);

        if (str_contains($spec, 'penyakit dalam') || str_contains($spec, 'internis') || str_contains($spec, 'hemodialisa')) {
            return [
                'Diabetes Melitus & Gangguan Metabolik',
                'Hipertensi & Penyakit Kardiovaskular Dewasa',
                'Gangguan Saluran Cerna (GERD, Maag Kronis, Diare)',
                'Kesehatan Hati & Saluran Empedu (Hepatologi)',
                'Gagal Ginjal Akut & Kronis (Hemodialisis)',
                'Infeksi Tropis (Demam Berdarah, Tifoid, dsb.)',
            ];
        }

        if (str_contains($spec, 'anak') || str_contains($spec, 'pediatri')) {
            return [
                'Pemantauan Tumbuh Kembang & Nutrisi Anak',
                'Imunisasi Dasar & Imunisasi Lanjutan',
                'Penanganan Infeksi Akut Saluran Pernapasan & Cerna',
                'Kejang Demam & Masalah Saraf Pediatrik',
                'Alergi & Asma pada Bayi dan Anak',
                'Konsultasi Perawatan Bayi Baru Lahir (Neonatal)',
            ];
        }

        if (str_contains($spec, 'obgyn') || str_contains($spec, 'kandungan') || str_contains($spec, 'obstetri')) {
            return [
                'Pemeriksaan Kehamilan Terpadu & USG Kandungan',
                'Persalinan Normal & Operasi Sesar (SC)',
                'Tata Laksana Gangguan Menstruasi & Hormonal',
                'Deteksi Dini Kista Ovarium & Mioma Uteri',
                'Skrining Kanker Serviks (Pap Smear)',
                'Program Keluarga Berencana (KB) & Kontrasepsi',
            ];
        }

        if (str_contains($spec, 'orthopedi') || str_contains($spec, 'traumatologi')) {
            return [
                'Penanganan Cedera Trauma & Patah Tulang (Fraktur)',
                'Nyeri Sendi, Radang Sendi & Osteoartritis',
                'Kelainan Tulang Belakang & Nyeri Punggung Bawah',
                'Cedera Ligamen, Tendon & Cedera Olahraga',
                'Rekonstruksi & Pemasangan Implan Tulang',
                'Pemulihan Mobilitas & Fungsi Anggota Gerak',
            ];
        }

        if (str_contains($spec, 'saraf') || str_contains($spec, 'neurologi')) {
            return [
                'Pencegahan, Terapi & Rehabilitasi Stroke',
                'Nyeri Kepala Akut/Kronis, Migrain & Vertigo',
                'Epilepsi & Gangguan Kesadaran',
                'Nyeri Saraf Pinggang (HNP) & Saraf Kejepit',
                'Neuropati Perifer & Gangguan Sensibilitas',
                'Gangguan Gerak (Tremor, Parkinson) & Memori',
            ];
        }

        if (str_contains($spec, 'bedah')) {
            return [
                'Bedah Saluran Cerna & Appendektomi (Usus Buntu)',
                'Operasi Hernia (Herniotomi / Herniorafi)',
                'Eksisi Tumor Jinak Jaringan Lunak & Lipoma',
                'Perawatan & Rekonstruksi Luka Trauma Bedah',
                'Penanganan Infeksi Bedah & Abses Lanjut',
                'Pembedahan Terencana & Kegawatdaruratan Bedah',
            ];
        }

        if (str_contains($spec, 'mata') || str_contains($spec, 'oftalmologi')) {
            return [
                'Pemeriksaan Visus & Koreksi Gangguan Refraksi',
                'Diagnosis & Manajemen Katarak',
                'Deteksi Dini Glaukoma & Pengukuran Tekanan Bola Mata',
                'Penanganan Konjungtivitis, Keratitis & Infeksi Mata',
                'Pemeriksaan Retinopati Diabetik & Penyakit Retina',
                'Penanganan Trauma Mata & Benda Asing pada Mata',
            ];
        }

        if (str_contains($spec, 'jantung') || str_contains($spec, 'kardiologi')) {
            return [
                'Diagnosis & Terapi Penyakit Jantung Koroner',
                'Pengelolaan Gagal Jantung & Sesak Kardiovaskular',
                'Penanganan Aritmia (Gangguan Irama Jantung)',
                'Hipertensi Berat & Resisten Pengobatan',
                'Pemeriksaan Rekam Jantung (Elektrokardiogram / EKG)',
                'Evaluasi USG Jantung (Ekokardiografi)',
            ];
        }

        if (str_contains($spec, 'tht')) {
            return [
                'Pemeriksaan Gangguan Pendengaran & Telinga Berdengung',
                'Penanganan Sinusitis Akut & Rhinitis Alergi',
                'Terapi Radang Amandel (Tonsilitis) & Faringitis',
                'Ekstraksi Benda Asing Telinga, Hidung & Tenggorok',
                'Diagnosis Polip Hidung & Sumbatan Jalan Napas',
                'Penanganan Benjolan Leher & Kelainan Kepala-Leher',
            ];
        }

        if (str_contains($spec, 'paru')) {
            return [
                'Pengendalian Asma Bronkial Akut & Kronik',
                'Penanganan Penyakit Paru Obstruktif Kronik (PPOK)',
                'Diagnosis & Pengobatan Tuberkulosis (TBC)',
                'Terapi Pneumonia & Infeksi Paru',
                'Evaluasi Batuk Kronis & Sesak Napas',
                'Pemeriksaan Faal Paru (Spirometri)',
            ];
        }

        if (str_contains($spec, 'kulit') || str_contains($spec, 'dermatologi') || str_contains($spec, 'd.v.e')) {
            return [
                'Penanganan Dermatitis, Alergi & Eksim Kulit',
                'Diagnosis & Terapi Infeksi Jamur, Bakteri & Virus Kulit',
                'Pengelolaan Psoriasis & Penyakit Kulit Autoimun',
                'Tata Laksana Jerawat Meradang & Bekas Jerawat',
                'Pemeriksaan & Pengobatan Infeksi Menular Seksual',
                'Biopsi Kulit & Tindakan Bedah Minor Dermatologis',
            ];
        }

        if (str_contains($spec, 'jiwa') || str_contains($spec, 'psikiatri')) {
            return [
                'Tata Laksana Gangguan Kecemasan & Serangan Panik',
                'Penanganan Depresi & Gangguan Mood (Bipolar)',
                'Diagnosis & Terapi Insomnia (Gangguan Tidur)',
                'Manajemen Stres Kerja & Gangguan Somatoform',
                'Psikofarmakoterapi Terarah & Rasional',
                'Konseling Psikiatri & Psikoterapi Suportif',
            ];
        }

        if (str_contains($spec, 'psikolog')) {
            return [
                'Konseling Individual, Pasangan & Keluarga',
                'Asesmen Psikologis Klinis & Psikotes',
                'Manajemen Stres, Burnout & Kecemasan',
                'Pendampingan Trauma & Pemulihan Emosional',
                'Konseling Masalah Perilaku & Belajar Anak/Remaja',
                'Psikoedukasi Kesehatan Mental & Self-Care',
            ];
        }

        if (str_contains($spec, 'gigi') || str_contains($spec, 'orthodonti') || str_contains($spec, 'bmm')) {
            return [
                'Bedah Impaksi Gigi Bungsu (Odontektomi)',
                'Pemasangan Kawat Gigi / Behel (Ortodonti)',
                'Koreksi Susunan Gigi & Hubungan Rahang',
                'Penanganan Infeksi Rongga Mulut & Kista Rahang',
                'Penanganan Trauma Dentoalveolar / Patah Tulang Rahang',
                'Rekonstruksi Fungsi Estetika Senyum & Pengunyahan',
            ];
        }

        if (str_contains($spec, 'rehabilitasi') || str_contains($spec, 'k.f.r')) {
            return [
                'Rehabilitasi Medik Pasca Serangan Stroke',
                'Fisioterapi & Pemulihan Nyeri Tulang/Sendi',
                'Rehabilitasi Gangguan Berjalan & Keseimbangan',
                'Terapi Okupasi & Kemandirian Aktivitas Harian',
                'Rehabilitasi Gangguan Muskuloskeletal Pasca Operasi',
                'Peresepan Alat Bantu Gerak (Kruk, Kursi Roda, Korset)',
            ];
        }

        return [
            'Konsultasi Spesialistik & Tata Laksana Medis',
            'Pemeriksaan Diagnostik Sesuai Standar Klinis',
            'Penanganan Penyakit Akut dan Kronis',
            'Edukasi Pencegahan & Manajemen Pola Hidup Pasien',
        ];
    }
}
