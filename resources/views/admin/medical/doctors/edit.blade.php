<x-layouts.admin title="Edit Dokter">
@php
    $rawPhoto = $doctor->getRawOriginal('photo');
    $isExternalUrl = $rawPhoto && (str_starts_with($rawPhoto, 'http://') || str_starts_with($rawPhoto, 'https://'));
    $hasPhoto = !empty($rawPhoto);
    $initialSource = old('photo_source', $isExternalUrl ? 'url' : 'upload');
@endphp

<div class="w-full max-w-5xl xl:max-w-6xl space-y-3">
    <!-- Navigasi Kembali ke Daftar Dokter (Atas Card) -->
    <div>
        <a href="{{ route('admin.doctors.index') }}" 
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-[#007b83] transition group select-none">
            <span class="w-7 h-7 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 group-hover:border-teal-300 group-hover:bg-teal-50 group-hover:text-[#007b83] shadow-2xs transition">
                <svg class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </span>
            <span>Kembali ke Daftar Dokter</span>
        </a>
    </div>

    <!-- Card Formulir Utama -->
    <div class="bg-white px-5 sm:px-7 lg:px-8 pt-4 sm:pt-5 pb-6 sm:pb-8 rounded-3xl border border-slate-200 shadow-sm space-y-5">
        <div class="pb-3 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Perbarui Profil Dokter</h2>
            <p class="text-xs text-slate-500 mt-0.5">Ubah informasi dokter, jadwal praktik, poliklinik, atau perbarui foto profil dokter.</p>
        </div>

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <p class="font-bold mb-1">Terdapat beberapa kesalahan pengisian formulir:</p>
            <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.doctors.update', $doctor) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        {{-- KELOMPOK 1: INFORMASI UTAMA (WAJIB DIISI) --}}
        <div class="space-y-4">
            <!-- Bagian Foto Profil Dokter Saat Ini & Opsi Penggantian (Layout Ringkas & Rapat) -->
            <div class="rounded-2xl border border-slate-200 p-3.5 sm:p-4 bg-slate-50/70"
                 x-data="{
                    photoSource: '{{ $initialSource }}',
                    previewUrl: null,
                    inputUrl: '{{ old('photo_url', $isExternalUrl ? $rawPhoto : '') }}',
                    formatUrl(url) {
                        if (!url) return '';
                        const match = url.match(/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i);
                        if (match && match[1]) {
                            return 'https://drive.google.com/thumbnail?id=' + match[1] + '&sz=w1000';
                        }
                        return url;
                    },
                    isGoogleDrive(url) {
                        return /(?:drive\.google\.com|docs\.google\.com)/i.test(url);
                    },
                    handleFile(e) {
                        const file = e.target.files[0];
                        if (file) {
                            this.previewUrl = URL.createObjectURL(file);
                        } else {
                            this.previewUrl = null;
                        }
                    }
                 }">
                <div class="flex flex-col sm:flex-row gap-4 items-start">
                    <!-- KOLOM KIRI: Foto Tersimpan / Pratinjau Baru (Ukuran Kompak) -->
                    <div class="w-28 sm:w-32 md:w-36 shrink-0 flex flex-col items-center">
                        <div class="relative w-full aspect-[3/4] bg-white rounded-xl overflow-hidden border border-slate-200 shadow-xs flex items-center justify-center group">
                            <!-- Foto Tersimpan / Pratinjau Baru -->
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="Pratinjau Foto Baru" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!previewUrl && photoSource === 'url' && inputUrl && inputUrl.length > 8">
                                <img :src="formatUrl(inputUrl)" referrerpolicy="no-referrer" x-on:error="$el.src = 'https://placehold.co/300x400?text=Invalid+Image'" alt="Pratinjau URL" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!previewUrl && !(photoSource === 'url' && inputUrl && inputUrl.length > 8)">
                                @if ($hasPhoto)
                                    <img src="{{ $doctor->photo }}" alt="{{ $doctor->name }}" referrerpolicy="no-referrer" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($doctor->name) }}&background=f0fdfa&color=007b83&size=300&bold=true&font-size=0.38'" class="w-full h-full object-cover">
                                @else
                                    <div class="flex flex-col items-center justify-center p-3 text-center text-slate-400">
                                        <svg class="w-8 h-8 mb-1 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span class="text-[10px] font-semibold">Belum Ada</span>
                                    </div>
                                @endif
                            </template>

                            <!-- Status Badge di atas foto -->
                            <div class="absolute top-1.5 left-1.5 right-1.5 flex items-center justify-between pointer-events-none">
                                <template x-if="previewUrl">
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-[#007b83] text-white shadow-xs">
                                        ★ Baru
                                    </span>
                                </template>
                                <template x-if="!previewUrl && photoSource === 'url' && inputUrl && inputUrl.length > 8">
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-emerald-600 text-white shadow-xs">
                                        ★ URL
                                    </span>
                                </template>
                            </div>
                        </div>

                        @if ($hasPhoto)
                            <a href="{{ $doctor->photo }}" target="_blank" rel="noopener noreferrer" class="mt-1.5 inline-flex items-center gap-1 text-[10px] text-teal-700 hover:text-teal-900 font-semibold hover:underline">
                                Cek Foto Saat Ini ↗
                            </a>
                        @endif
                    </div>

                    <!-- KOLOM KANAN: Judul, Opsi Perubahan, dan Form Input (Rapat & Kompak) -->
                    <div class="flex-1 min-w-0 space-y-2">
                        <div>
                            <label class="block font-bold text-slate-800 uppercase tracking-wider text-xs">Foto Profil Dokter</label>
                            <p class="text-[11px] text-slate-500 mt-0.5">Pilih berkas dari folder komputer atau gunakan URL gambar.</p>
                        </div>

                        <!-- Pilihan Metode Ganti Foto -->
                        <div class="flex items-center gap-2 pt-0.5">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider shrink-0">Opsi:</span>
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-semibold cursor-pointer transition select-none"
                                       :class="photoSource === 'upload' ? 'bg-teal-50 border-teal-500 text-teal-800 shadow-2xs ring-1 ring-teal-500/20' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                                    <input type="radio" name="photo_source" value="upload" x-model="photoSource" class="text-teal-600 focus:ring-teal-500 w-3 h-3">
                                    <span>📁 Upload File</span>
                                </label>

                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-semibold cursor-pointer transition select-none"
                                       :class="photoSource === 'url' ? 'bg-teal-50 border-teal-500 text-teal-800 shadow-2xs ring-1 ring-teal-500/20' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                                    <input type="radio" name="photo_source" value="url" x-model="photoSource" class="text-teal-600 focus:ring-teal-500 w-3 h-3">
                                    <span>🔗 Gunakan URL</span>
                                </label>
                            </div>
                        </div>

                        <!-- Panel 1: Unggah Berkas Baru -->
                        <div x-show="photoSource === 'upload'" x-transition class="space-y-1">
                            <label class="block text-[11px] font-semibold text-slate-700">Pilih Berkas Foto Baru</label>
                            <input type="file" name="photo_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                                   @change="handleFile($event)"
                                   :disabled="photoSource !== 'upload'"
                                   class="block w-full text-[11px] text-slate-600 file:mr-2.5 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 border border-slate-200 rounded-xl bg-white p-1 cursor-pointer">
                            <p class="text-[10px] text-slate-400">
                                Kosongkan jika tetap ingin menggunakan foto yang tersimpan saat ini. Format: JPG, JPEG, PNG, WEBP (maks. 1 MB).
                            </p>
                            @error('photo_file')
                                <p class="text-[10px] text-red-600 font-semibold mt-0.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Panel 2: Input URL Gambar -->
                        <div x-show="photoSource === 'url'" x-transition class="space-y-1" style="display: none;">
                            <label class="block text-[11px] font-semibold text-slate-700">Masukkan URL Gambar Baru</label>
                            <input type="url" name="photo_url" x-model="inputUrl" placeholder="https://drive.google.com/... atau tautan gambar langsung"
                                   :disabled="photoSource !== 'url'"
                                   class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                            <p class="text-[10px] text-slate-400">
                                Mendukung link langsung gambar (HTTPS) serta link berbagi dari <strong>Google Drive</strong>.
                            </p>
                            <template x-if="isGoogleDrive(inputUrl)">
                                <p class="text-[10px] text-emerald-700 font-semibold">✓ Link Google Drive terdeteksi dan otomatis dikonversi.</p>
                            </template>
                            @error('photo_url')
                                <p class="text-[10px] text-red-600 font-semibold mt-0.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Nama Lengkap & Gelar <span class="text-rose-600">*</span>
                </label>
                <input type="text" name="name" required value="{{ old('name', $doctor->name) }}" placeholder="Contoh: dr. Tolkha Amaruddin, Sp.THT-KL., M.Kes" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                @error('name') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4"
                 x-data="{
                    poli: '{{ old('poli', $doctor->poli) }}',
                    roomLocation: '{{ old('room_location', $doctor->room_location) }}',
                    isCustom: {{ old('room_location') || $doctor->getRawOriginal('room_location') ? 'true' : 'false' }},
                    updateLocation(val) {
                        this.poli = val;
                        if (!this.isCustom) {
                            if (val.trim()) {
                                const clean = val.trim().replace(/^poli\s+/i, '');
                                const lower = val.toLowerCase();
                                const isLt2 = lower.includes('saraf') || lower.includes('neurologi') ||
                                              lower.includes('psikolog') ||
                                              lower.includes('tht') ||
                                              lower.includes('hemodial');
                                const floor = isLt2 ? 'Lantai 2' : 'Lantai 1';
                                const prefix = lower.includes('hemodial') ? 'Unit ' : 'Poli ';
                                this.roomLocation = prefix + clean + ' (' + floor + ')';
                            } else {
                                this.roomLocation = '';
                            }
                        }
                    }
                 }">
                @include('admin.medical.doctors.partials.speciality-select', ['value' => $doctor->speciality, 'specialities' => $specialities ?? []])
                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Poliklinik <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" name="poli" required x-model="poli" @input="updateLocation($event.target.value)" placeholder="Contoh: Penyakit Dalam" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                    @error('poli') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Lokasi Pelayanan <span class="text-[10px] font-normal text-slate-400 lowercase">(opsional)</span>
                    </label>
                    <input type="text" name="room_location" x-model="roomLocation" @input="isCustom = true" placeholder="Contoh: Poli Penyakit Dalam (Lantai 1)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                    <p class="text-[10px] text-slate-400 mt-1">Terisi otomatis, dapat disesuaikan jika perlu.</p>
                    @error('room_location') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- PROFIL & KEAHLIAN MEDIS DOKTER --}}
            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-4">
                <div class="border-b border-slate-200/60 pb-2.5 flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-teal-50 text-[#007b83] flex items-center justify-center font-bold text-sm shrink-0">
                        🩺
                    </div>
                    <div>
                        <span class="block font-bold text-slate-800 text-xs sm:text-sm">
                            Profil & Keahlian Medis Dokter
                        </span>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Deskripsi keahlian dan fokus penanganan klinis yang ditampilkan pada profil dokter di website publik.
                        </p>
                    </div>
                </div>

                {{-- Deskripsi Profil & Keahlian --}}
                <div>
                    <label class="block font-bold text-slate-700 text-xs uppercase tracking-wider mb-1">
                        Deskripsi Profil Medis
                    </label>
                    <textarea 
                        name="clinical_profile" 
                        rows="3" 
                        placeholder="Masukkan ringkasan keahlian medis dan pelayanan dokter..." 
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white leading-relaxed"
                    >{{ old('clinical_profile', $doctor->clinical_profile ?? '') }}</textarea>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Ditampilkan di bawah judul "Profil & Keahlian Medis" pada halaman detail dokter.
                    </p>
                    @error('clinical_profile') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Fokus Penanganan & Kompetensi Klinis --}}
                <div class="space-y-2 pt-2 border-t border-slate-200/60">
                    <div class="flex items-center justify-between">
                        <div>
                            <label class="block font-bold text-slate-700 text-xs uppercase tracking-wider">
                                Fokus Penanganan &amp; Kompetensi Klinis
                            </label>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Tuliskan poin-poin tindakan medis atau diagnosis penyakit (1 poin per baris, tekan <strong>Enter</strong> untuk poin baru). Otomatis tampil sebagai ceklis di profil dokter.
                            </p>
                        </div>
                    </div>
                    @php
                        $focusValue = old('clinical_focus');
                        if (is_null($focusValue)) {
                            $rawFocus = $doctor->getRawOriginal('clinical_focus');
                            if (!empty($rawFocus)) {
                                $decoded = is_string($rawFocus) ? json_decode($rawFocus, true) : $rawFocus;
                                $focusValue = is_array($decoded) ? implode("\n", $decoded) : (string) $rawFocus;
                            } else {
                                $focusValue = implode("\n", $doctor->clinical_focus ?? []);
                            }
                        } elseif (is_array($focusValue)) {
                            $focusValue = implode("\n", $focusValue);
                        }
                    @endphp
                    <textarea 
                        name="clinical_focus" 
                        rows="6"
                        placeholder="Contoh:&#10;Pemeriksaan Visus & Koreksi Gangguan Refraksi&#10;Diagnosis & Manajemen Katarak&#10;Deteksi Dini Glaukoma & Pengukuran Tekanan Bola Mata&#10;Penanganan Konjungtivitis, Keratitis & Infeksi Mata&#10;Pemeriksaan Retinopati Diabetik & Penyakit Retina&#10;Penanganan Trauma Mata & Benda Asing pada Mata"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white leading-relaxed font-normal"
                    >{{ $focusValue }}</textarea>
                    @error('clinical_focus') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            @php
                $timeSlots = [];
                for ($h = 6; $h <= 22; $h++) {
                    foreach ([0, 15, 30, 45] as $m) {
                        $timeSlots[] = sprintf('%02d:%02d', $h, $m);
                    }
                }
            @endphp

            {{-- PENGATURAN JADWAL PRAKTIK: MODEL TABEL RINGKAS DENGAN STATUS MASUK/LIBUR & AKSI --}}
            <div 
                x-data="{
                    isExpanded: true,
                    allDays: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                    weekLower: ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'],
                    scheduleItems: [],
                    scheduleText: '{{ addslashes(old('schedule', $doctor->schedule ?? '')) }}',
                    isCustomText: false,

                    init() {
                        const rawText = (this.scheduleText || '').trim();
                        if (rawText && rawText.includes(':') && (/\d/.test(rawText) || /libur/i.test(rawText))) {
                            this.parseSchedule(rawText);
                            this.isCustomText = false;
                        } else if (rawText) {
                            this.isCustomText = true;
                        } else {
                            this.applyPreset('senin-jumat');
                            this.isCustomText = false;
                        }
                    },

                    parseSchedule(raw) {
                        this.scheduleItems = [];
                        if (!raw) return;

                        const segments = raw.split(';');
                        for (let seg of segments) {
                            seg = seg.trim();
                            if (!seg || !seg.includes(':')) continue;
                            const colonIdx = seg.indexOf(':');
                            const dayPart = seg.substring(0, colonIdx).trim();
                            const timePart = seg.substring(colonIdx + 1).trim();

                            const isLibur = /libur|tutup|cuti|tidak\s+praktik/i.test(timePart) || /libur|tutup/i.test(seg);

                            let start = '08:00';
                            let end = '12:00';
                            const cleanTime = timePart.replace(/WIB/gi, '').trim();
                            const timeMatches = cleanTime.match(/(\d{1,2})[:.](\d{2})/g);

                            if (timeMatches && timeMatches.length >= 1) {
                                start = timeMatches[0].replace('.', ':').padStart(5, '0');
                                if (timeMatches.length >= 2) {
                                    end = timeMatches[1].replace('.', ':').padStart(5, '0');
                                } else if (/selesai/i.test(cleanTime)) {
                                    end = 'Selesai';
                                }
                            } else if (isLibur && this.scheduleItems.length > 0) {
                                const prev = this.scheduleItems[this.scheduleItems.length - 1];
                                start = prev.start;
                                end = prev.end;
                            }

                            const matchedDays = this.parseDaysFromText(dayPart);

                            matchedDays.forEach(d => {
                                const existingIdx = this.scheduleItems.findIndex(item => item.day === d);
                                if (existingIdx !== -1) {
                                    this.scheduleItems[existingIdx] = {
                                        day: d,
                                        start: start,
                                        end: end,
                                        status: isLibur ? 'libur' : 'masuk',
                                        isEditing: false
                                    };
                                } else {
                                    this.scheduleItems.push({
                                        day: d,
                                        start: start,
                                        end: end,
                                        status: isLibur ? 'libur' : 'masuk',
                                        isEditing: false
                                    });
                                }
                            });
                        }

                        if (this.scheduleItems.length === 0) {
                            this.applyPreset('senin-jumat');
                        } else {
                            this.updateSchedule();
                        }
                    },

                    parseDaysFromText(dayPart) {
                        if (!dayPart) return [];
                        const matched = [];
                        const weekLower = this.weekLower;
                        const dayIdx = (word) => {
                            const w = (word || '').toLowerCase().replace(/[^a-z]/g, '');
                            if (w.length < 3) return -1;
                            if ('ahad'.startsWith(w)) return 6;
                            return weekLower.findIndex(d => d.startsWith(w));
                        };

                        // Normalisasi huruf kecil, hapus apostrof (Jum'at), lalu pisah per koma / titik koma / & / + / dan
                        const normalized = dayPart.toLowerCase().replace(/[\u0027\u2019`]/g, '');
                        const tokens = normalized.split(/[,;&+]|\bdan\b/).map(t => t.trim()).filter(Boolean);

                        for (const token of tokens) {
                            // Rentang hari: Senin-Rabu, SENIN - RABU, Sen-Rab, Senin s/d Rabu, Senin sampai Rabu
                            const m = token.match(/([a-z]+)\s*(?:[-\u2013\u2014]|\bs\.?\/?d\.?\b|\bsampai\b|\bhingga\b)\s*([a-z]+)/);
                            if (m) {
                                const startIdx = dayIdx(m[1]);
                                const endIdx = dayIdx(m[2]);
                                if (startIdx !== -1 && endIdx !== -1) {
                                    let i = startIdx;
                                    while (true) {
                                        matched.push(this.allDays[i]);
                                        if (i === endIdx) break;
                                        i = (i + 1) % 7;
                                    }
                                    continue;
                                }
                            }

                            // Hari tunggal (nama lengkap maupun singkatan)
                            token.split(/[^a-z]+/).forEach(word => {
                                const i = dayIdx(word);
                                if (i !== -1) matched.push(this.allDays[i]);
                            });
                        }

                        return [...new Set(matched)].sort((a, b) => 
                            weekLower.indexOf(a.toLowerCase()) - weekLower.indexOf(b.toLowerCase())
                        );
                    },

                    applyPreset(type) {
                        let daysToSet = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
                        if (type === 'senin-sabtu') {
                            daysToSet = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                        }

                        this.scheduleItems = daysToSet.map(d => ({
                            day: d,
                            start: '08:00',
                            end: '12:00',
                            status: 'masuk',
                            isEditing: false
                        }));
                        this.updateSchedule();
                    },

                    addItem() {
                        const existingDays = this.scheduleItems.map(i => i.day);
                        const nextDay = this.allDays.find(d => !existingDays.includes(d)) || 'Senin';
                        this.scheduleItems.push({
                            day: nextDay,
                            start: '08:00',
                            end: '12:00',
                            status: 'masuk',
                            isEditing: true
                        });
                        this.updateSchedule();
                    },

                    removeItem(index) {
                        this.scheduleItems.splice(index, 1);
                        this.updateSchedule();
                    },

                    toggleEdit(index) {
                        this.scheduleItems[index].isEditing = !this.scheduleItems[index].isEditing;
                    },

                    setDayStatus(index, status) {
                        this.scheduleItems[index].status = status;
                        this.updateSchedule();
                    },

                    getActiveDays() {
                        return this.scheduleItems
                            .filter(i => i.status === 'masuk')
                            .map(i => i.day);
                    },

                    updateSchedule() {
                        if (this.scheduleItems.length === 0) {
                            this.scheduleText = 'Tidak Praktik / Libur';
                            return;
                        }

                        // Urutkan berdasarkan urutan hari Senin s/d Minggu
                        const sorted = [...this.scheduleItems].sort((a, b) => 
                            this.weekLower.indexOf(a.day.toLowerCase()) - this.weekLower.indexOf(b.day.toLowerCase())
                        );

                        // Hapus duplikat hari jika ada
                        const uniqueDays = [];
                        sorted.forEach(item => {
                            const existingIdx = uniqueDays.findIndex(x => x.day === item.day);
                            if (existingIdx !== -1) {
                                uniqueDays[existingIdx] = item;
                            } else {
                                uniqueDays.push(item);
                            }
                        });

                        const active = uniqueDays.filter(i => i.status === 'masuk');
                        const libur = uniqueDays.filter(i => i.status === 'libur');

                        if (active.length === 0 && libur.length === 0) {
                            this.scheduleText = 'Tidak Praktik / Libur';
                            return;
                        }

                        const finalSegments = [];

                        // 1. Rangkai hari aktif (Masuk)
                        if (active.length > 0) {
                            const groups = [];
                            let currentGroup = null;

                            for (let i = 0; i < active.length; i++) {
                                const item = active[i];
                                const dayIdx = this.weekLower.indexOf(item.day.toLowerCase());
                                const timeKey = item.start + ' - ' + item.end;

                                if (!currentGroup) {
                                    currentGroup = {
                                        days: [item.day],
                                        dayIndices: [dayIdx],
                                        start: item.start,
                                        end: item.end
                                    };
                                } else {
                                    const lastTimeKey = currentGroup.start + ' - ' + currentGroup.end;
                                    const lastDayIdx = currentGroup.dayIndices[currentGroup.dayIndices.length - 1];
                                    if (timeKey === lastTimeKey && dayIdx === lastDayIdx + 1) {
                                        currentGroup.days.push(item.day);
                                        currentGroup.dayIndices.push(dayIdx);
                                    } else {
                                        groups.push(currentGroup);
                                        currentGroup = {
                                            days: [item.day],
                                            dayIndices: [dayIdx],
                                            start: item.start,
                                            end: item.end
                                        };
                                    }
                                }
                            }
                            if (currentGroup) groups.push(currentGroup);

                            const formatTime = (t) => {
                                if (t.toLowerCase() === 'selesai') return 'Selesai';
                                return t.replace(':', '.');
                            };

                            const activeSegments = groups.map(g => {
                                let dayStr = '';
                                if (g.days.length === 1) {
                                    dayStr = g.days[0];
                                } else {
                                    dayStr = g.days[0] + ' - ' + g.days[g.days.length - 1];
                                }
                                return `${dayStr}: ${formatTime(g.start)} - ${formatTime(g.end)}`;
                            });

                            if (activeSegments.length > 0) {
                                finalSegments.push(activeSegments.join('; ') + ' WIB');
                            }
                        }

                        // 2. Rangkai hari libur (simpan jam aslinya dalam kurung agar tidak ter-reset ke 12:00)
                        if (libur.length > 0) {
                            const formatTime = (t) => {
                                if (!t || t.toLowerCase() === 'selesai') return 'Selesai';
                                return t.replace(':', '.');
                            };
                            libur.forEach(item => {
                                finalSegments.push(`${item.day}: Libur (${formatTime(item.start)} - ${formatTime(item.end)})`);
                            });
                        }

                        this.scheduleText = finalSegments.join('; ');
                    }
                }"
                class="rounded-2xl border border-slate-200/80 bg-white shadow-xs overflow-hidden transition-all duration-200"
            >
                {{-- HEADER ACCORDION --}}
                <div 
                    @click="isExpanded = !isExpanded" 
                    class="p-4 sm:p-5 bg-gradient-to-r from-teal-50/50 via-slate-50/40 to-transparent border-b border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3 cursor-pointer select-none hover:bg-teal-50/70 transition"
                >
                    <div class="flex items-start sm:items-center gap-3">
                        <div class="p-2.5 rounded-xl bg-teal-600 text-white shadow-xs shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm">Jadwal Praktik Dokter</h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Atur hari, jam pelayanan, dan status praktik dokter.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
                        <span 
                            class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-slate-200 text-slate-700 shadow-2xs inline-flex items-center gap-1.5"
                        >
                            <span x-text="isExpanded ? 'Tutup Rincian' : 'Buka Tabel Jadwal'"></span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 text-slate-500" :class="isExpanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </div>
                </div>

                {{-- KONTEN UTAMA: TABEL JADWAL PRAKTIK --}}
                <div x-show="isExpanded" x-transition class="p-4 sm:p-5 space-y-4">
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-600 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider select-none cursor-default">
                                    <th class="py-2.5 px-4 sm:px-5 w-36 sm:w-40 text-left">Hari</th>
                                    <th class="py-2.5 px-3.5 text-center">Waktu Pelayanan (Jam)</th>
                                    <th class="py-2.5 px-3.5 w-44 sm:w-48 text-center">Status Praktik</th>
                                    <th class="py-2.5 px-3.5 w-36 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="(item, index) in scheduleItems" :key="'schedule-item-' + index">
                                    <tr 
                                        class="transition-colors"
                                        :class="item.status === 'masuk' ? 'bg-white hover:bg-teal-50/30' : 'bg-slate-50/60 text-slate-400'"
                                    >
                                        {{-- KOLOM 1: NAMA HARI --}}
                                        <td class="py-2.5 px-4 sm:px-5 align-middle text-left">
                                            <div class="flex items-center gap-2.5">
                                                <span 
                                                    class="w-2.5 h-2.5 rounded-full shrink-0"
                                                    :class="item.status === 'masuk' ? 'bg-emerald-500' : 'bg-slate-300'"
                                                ></span>
                                                <template x-if="item.isEditing">
                                                    <select 
                                                        x-model="item.day" 
                                                        @change="updateSchedule()"
                                                        class="px-2 py-1 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 bg-white focus:ring-2 focus:ring-teal-600 focus:border-teal-600 shadow-2xs"
                                                    >
                                                        <template x-for="d in allDays" :key="d">
                                                            <option :value="d" x-text="d" :selected="d === item.day"></option>
                                                        </template>
                                                    </select>
                                                </template>
                                                <template x-if="!item.isEditing">
                                                    <span 
                                                        class="font-bold text-xs" 
                                                        :class="item.status === 'masuk' ? 'text-slate-800' : 'text-slate-500'" 
                                                        x-text="item.day"
                                                    ></span>
                                                </template>
                                            </div>
                                        </td>

                                        {{-- KOLOM 2: WAKTU PELAYANAN (JAM) --}}
                                        <td class="py-2.5 px-3.5 align-middle text-center">
                                            <!-- JIKA STATUS MASUK -->
                                            <div x-show="item.status === 'masuk'">
                                                <!-- MODE EDIT WAKTU -->
                                                <div x-show="item.isEditing" class="flex items-center justify-center gap-2 flex-wrap">
                                                    <select 
                                                        x-model="item.start" 
                                                        @change="updateSchedule()" 
                                                        class="px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 bg-white focus:ring-2 focus:ring-teal-600 focus:border-teal-600 shadow-2xs"
                                                    >
                                                        @foreach ($timeSlots as $slot)
                                                            <option value="{{ $slot }}">{{ $slot }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-xs text-slate-400 font-medium">s/d</span>
                                                    <select 
                                                        x-model="item.end" 
                                                        @change="updateSchedule()" 
                                                        class="px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 bg-white focus:ring-2 focus:ring-teal-600 focus:border-teal-600 shadow-2xs"
                                                    >
                                                        @foreach ($timeSlots as $slot)
                                                            <option value="{{ $slot }}">{{ $slot }}</option>
                                                        @endforeach
                                                        <option value="Selesai">Selesai</option>
                                                    </select>
                                                    <span class="text-xs text-slate-600 font-bold">WIB</span>
                                                </div>

                                                <!-- MODE TAMPILAN PILL (SESUAI PREVIEW) -->
                                                <div x-show="!item.isEditing" class="flex items-center justify-center gap-2">
                                                    <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-800 font-bold text-xs tracking-wider border border-slate-200/60 shadow-2xs" x-text="item.start"></span>
                                                    <span class="text-xs text-slate-400 font-medium">s/d</span>
                                                    <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-800 font-bold text-xs tracking-wider border border-slate-200/60 shadow-2xs" x-text="item.end"></span>
                                                    <span class="text-xs text-slate-700 font-bold">WIB</span>
                                                </div>
                                            </div>

                                            <!-- JIKA STATUS LIBUR -->
                                            <div x-show="item.status === 'libur'">
                                                <!-- MODE EDIT WAKTU SAAT LIBUR -->
                                                <div x-show="item.isEditing" class="flex items-center justify-center gap-2 flex-wrap">
                                                    <select 
                                                        x-model="item.start" 
                                                        @change="updateSchedule()" 
                                                        class="px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 bg-white focus:ring-2 focus:ring-teal-600 focus:border-teal-600 shadow-2xs"
                                                    >
                                                        @foreach ($timeSlots as $slot)
                                                            <option value="{{ $slot }}">{{ $slot }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-xs text-slate-400 font-medium">s/d</span>
                                                    <select 
                                                        x-model="item.end" 
                                                        @change="updateSchedule()" 
                                                        class="px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 bg-white focus:ring-2 focus:ring-teal-600 focus:border-teal-600 shadow-2xs"
                                                    >
                                                        @foreach ($timeSlots as $slot)
                                                            <option value="{{ $slot }}">{{ $slot }}</option>
                                                        @endforeach
                                                        <option value="Selesai">Selesai</option>
                                                    </select>
                                                    <span class="text-xs text-slate-600 font-bold">WIB</span>
                                                </div>
                                                <div x-show="!item.isEditing" class="flex items-center justify-center gap-1.5 text-slate-400 italic text-[11px]">
                                                    <span>—</span>
                                                    <span>Tidak Praktik (Libur)</span>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- KOLOM 3: STATUS (MASUK / LIBUR) --}}
                                        <td class="py-2.5 px-3.5 align-middle text-center">
                                            <div class="inline-flex p-0.5 bg-slate-100 rounded-lg border border-slate-200 shadow-2xs">
                                                <button
                                                    type="button"
                                                    @click="setDayStatus(index, 'masuk')"
                                                    :class="item.status === 'masuk'
                                                        ? 'bg-emerald-600 text-white font-bold shadow-2xs'
                                                        : 'text-slate-600 hover:text-slate-900 font-medium'"
                                                    class="px-2.5 py-1 text-[11px] rounded-md transition cursor-pointer flex items-center gap-1"
                                                >
                                                    <span>✓</span>
                                                    <span>Masuk</span>
                                                </button>
                                                <button
                                                    type="button"
                                                    @click="setDayStatus(index, 'libur')"
                                                    :class="item.status === 'libur'
                                                        ? 'bg-rose-600 text-white font-bold shadow-2xs'
                                                        : 'text-slate-600 hover:text-slate-900 font-medium'"
                                                    class="px-2.5 py-1 text-[11px] rounded-md transition cursor-pointer flex items-center gap-1"
                                                >
                                                    <span>✕</span>
                                                    <span>Libur</span>
                                                </button>
                                            </div>
                                        </td>

                                        {{-- KOLOM 4: AKSI (EDIT & HAPUS) --}}
                                        <td class="py-2.5 px-3.5 align-middle text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button
                                                    type="button"
                                                    @click="toggleEdit(index)"
                                                    :class="item.isEditing
                                                        ? 'border-teal-500 bg-teal-50 hover:bg-teal-100 text-teal-700 font-bold ring-1 ring-teal-500/20'
                                                        : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold'"
                                                    class="px-2.5 py-1 rounded-lg border text-xs inline-flex items-center gap-1 shadow-2xs transition cursor-pointer"
                                                >
                                                    <svg x-show="item.isEditing" class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                    <svg x-show="!item.isEditing" class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                    <span x-text="item.isEditing ? 'Selesai' : 'Edit'"></span>
                                                </button>
                                                <button
                                                    type="button"
                                                    @click="removeItem(index)"
                                                    class="px-2.5 py-1 rounded-lg border border-rose-200 bg-rose-50/50 hover:bg-rose-100 text-rose-600 font-semibold text-xs inline-flex items-center gap-1 shadow-2xs transition cursor-pointer"
                                                >
                                                    <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="scheduleItems.length === 0">
                                    <td colspan="4" class="py-4 text-center text-slate-400 italic text-xs">
                                        Belum ada jadwal hari ditambahkan. Klik tombol di bawah untuk menambah hari praktik.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- TOMBOL TAMBAH HARI --}}
                    <div class="pt-1">
                        <button 
                            type="button" 
                            @click="addItem()" 
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-teal-200 bg-teal-50/70 hover:bg-teal-100 text-teal-800 text-xs font-bold transition shadow-2xs cursor-pointer"
                        >
                            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Tambah Hari Praktik Lain</span>
                        </button>
                    </div>

                    {{-- Hidden inputs days[] otomatis mengikuti semua hari yang berstatus masuk --}}
                    <template x-for="day in getActiveDays()" :key="'hidden-day-' + day">
                        <input type="hidden" name="days[]" :value="day">
                    </template>

                    {{-- Teks jadwal otomatis dirangkai dari builder di atas (tersembunyi, tetap tersimpan ke database) --}}
                    <input type="hidden" name="schedule" :value="scheduleText">
                    @error('schedule') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- KELOMPOK 2: INFORMASI KREDENSIAL & TAMBAHAN (OPSIONAL) --}}
        @php
            $rawEdu = old('education', $doctor->education ?? []);
            if (!is_array($rawEdu)) { $rawEdu = $doctor->education ?? []; }
            $rawEdu = array_values(array_filter($rawEdu));

            $rawExp = old('experience', $doctor->experience ?? []);
            if (!is_array($rawExp)) { $rawExp = $doctor->experience ?? []; }
            $rawExp = array_values(array_filter($rawExp));

            $rawTra = old('training', $doctor->training ?? []);
            if (!is_array($rawTra)) { $rawTra = $doctor->training ?? []; }
            $rawTra = array_values(array_filter($rawTra));
        @endphp

        <div class="pt-4 border-t border-slate-100"
             x-data="{
                activeTab: '{{ !empty($rawEdu) ? 'education' : (!empty($rawExp) ? 'experience' : (!empty($rawTra) ? 'training' : 'education')) }}',
                toggleTab(tab) {
                    this.activeTab = (this.activeTab === tab) ? null : tab;
                },
                items: {
                    education: {{ Js::from(!empty($rawEdu) ? $rawEdu : ['']) }},
                    experience: {{ Js::from(!empty($rawExp) ? $rawExp : ['']) }},
                    training: {{ Js::from(!empty($rawTra) ? $rawTra : ['']) }}
                },
                addItem(tab, index) {
                    this.items[tab].splice(index + 1, 0, '');
                    this.$nextTick(() => {
                        const container = this.$refs[tab + 'Container'];
                        if (container) {
                            const inputs = container.querySelectorAll('input[type=text]');
                            if (inputs[index + 1]) {
                                inputs[index + 1].focus();
                            }
                        }
                    });
                },
                removeItem(tab, index) {
                    if (this.items[tab].length > 1) {
                        this.items[tab].splice(index, 1);
                    } else {
                        this.items[tab] = [''];
                    }
                },
                handleKeydown(tab, index, e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        this.addItem(tab, index);
                    } else if (e.key === 'Backspace' && this.items[tab][index] === '' && this.items[tab].length > 1) {
                        e.preventDefault();
                        this.removeItem(tab, index);
                        this.$nextTick(() => {
                            const container = this.$refs[tab + 'Container'];
                            if (container) {
                                const inputs = container.querySelectorAll('input[type=text]');
                                const prev = Math.max(0, index - 1);
                                if (inputs[prev]) inputs[prev].focus();
                            }
                        });
                    }
                }
             }">
            <div class="mb-4">
                <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block">Informasi Tambahan & Kredensial (Opsional)</span>
                <p class="text-[11px] text-slate-400 mt-0.5">Boleh dikosongkan. Klik untuk mengisi dan tekan <strong class="text-slate-600">Enter</strong> untuk menambah baris baru.</p>
            </div>

            <!-- Accordion Kredensial: Pendidikan, Pengalaman, Pelatihan -->
            <div class="space-y-3">
                <!-- ACCORDION 1: PENDIDIKAN -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all bg-white"
                     :class="activeTab === 'education' ? 'ring-2 ring-teal-600/30 border-teal-500 shadow-sm' : 'hover:border-slate-300'">
                    <button type="button" 
                            @click="toggleTab('education')" 
                            class="w-full flex items-center justify-between px-4 py-3 text-left font-bold transition select-none cursor-pointer"
                            :class="activeTab === 'education' ? 'bg-teal-50/70 text-teal-950' : 'bg-slate-50/70 hover:bg-slate-100/80 text-slate-700'">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-black transition"
                                  :class="activeTab === 'education' ? 'bg-teal-600 text-white' : 'bg-slate-200 text-slate-600'"
                                  x-text="activeTab === 'education' ? '−' : '+'"></span>
                            <span class="text-sm">Pendidikan</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500"
                                  x-text="items.education.filter(i => i.trim() !== '').length + ' Poin'"></span>
                        </div>
                    </button>

                    <div x-show="activeTab === 'education'" x-cloak class="p-4 sm:p-5 bg-[#f8fafc] border-t border-slate-100 space-y-3" x-ref="educationContainer">
                        <p class="text-[11px] text-slate-500 mb-2">
                            Ketik riwayat pendidikan / almamater dokter. Tekan <kbd class="px-1.5 py-0.5 bg-white border border-slate-300 rounded text-[10px] font-mono shadow-2xs">Enter</kbd> untuk membuat poin baru.
                        </p>
                        <div class="space-y-2">
                            <template x-for="(item, idx) in items.education" :key="'edu-' + idx">
                                <div class="flex items-center gap-2 group">
                                    <span class="text-teal-600 font-bold text-sm select-none w-5 text-center">•</span>
                                    <input type="text" 
                                           name="education[]" 
                                           x-model="items.education[idx]" 
                                           @keydown="handleKeydown('education', idx, $event)"
                                           placeholder="Contoh: Spesialis Mata - Fakultas Kedokteran Universitas Gadjah Mada" 
                                           class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-600 focus:border-teal-600 bg-white shadow-2xs">
                                    <button type="button" 
                                            @click="removeItem('education', idx)" 
                                            title="Hapus baris ini"
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition shrink-0 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                        <div class="pt-1">
                            <button type="button" 
                                    @click="addItem('education', items.education.length - 1)" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-[#007b83] bg-teal-50 hover:bg-teal-100/80 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                + Tambah Poin Pendidikan (Enter)
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ACCORDION 2: PENGALAMAN -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all bg-white"
                     :class="activeTab === 'experience' ? 'ring-2 ring-teal-600/30 border-teal-500 shadow-sm' : 'hover:border-slate-300'">
                    <button type="button" 
                            @click="toggleTab('experience')" 
                            class="w-full flex items-center justify-between px-4 py-3 text-left font-bold transition select-none cursor-pointer"
                            :class="activeTab === 'experience' ? 'bg-teal-50/70 text-teal-950' : 'bg-slate-50/70 hover:bg-slate-100/80 text-slate-700'">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-black transition"
                                  :class="activeTab === 'experience' ? 'bg-teal-600 text-white' : 'bg-slate-200 text-slate-600'"
                                  x-text="activeTab === 'experience' ? '−' : '+'"></span>
                            <span class="text-sm">Pengalaman</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500"
                                  x-text="items.experience.filter(i => i.trim() !== '').length + ' Poin'"></span>
                        </div>
                    </button>

                    <div x-show="activeTab === 'experience'" x-cloak class="p-4 sm:p-5 bg-[#f8fafc] border-t border-slate-100 space-y-3" x-ref="experienceContainer">
                        <p class="text-[11px] text-slate-500 mb-2">
                            Ketik riwayat pengalaman klinis, karier, atau organisasi profesi. Tekan <kbd class="px-1.5 py-0.5 bg-white border border-slate-300 rounded text-[10px] font-mono shadow-2xs">Enter</kbd> untuk membuat poin baru.
                        </p>
                        <div class="space-y-2">
                            <template x-for="(item, idx) in items.experience" :key="'exp-' + idx">
                                <div class="flex items-center gap-2 group">
                                    <span class="text-teal-600 font-bold text-sm select-none w-5 text-center">•</span>
                                    <input type="text" 
                                           name="experience[]" 
                                           x-model="items.experience[idx]" 
                                           @keydown="handleKeydown('experience', idx, $event)"
                                           placeholder="Contoh: Member, Indonesian Medical Association (IDI)" 
                                           class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-600 focus:border-teal-600 bg-white shadow-2xs">
                                    <button type="button" 
                                            @click="removeItem('experience', idx)" 
                                            title="Hapus baris ini"
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition shrink-0 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                        <div class="pt-1">
                            <button type="button" 
                                    @click="addItem('experience', items.experience.length - 1)" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-[#007b83] bg-teal-50 hover:bg-teal-100/80 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                + Tambah Poin Pengalaman (Enter)
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ACCORDION 3: PELATIHAN -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all bg-white"
                     :class="activeTab === 'training' ? 'ring-2 ring-teal-600/30 border-teal-500 shadow-sm' : 'hover:border-slate-300'">
                    <button type="button" 
                            @click="toggleTab('training')" 
                            class="w-full flex items-center justify-between px-4 py-3 text-left font-bold transition select-none cursor-pointer"
                            :class="activeTab === 'training' ? 'bg-teal-50/70 text-teal-950' : 'bg-slate-50/70 hover:bg-slate-100/80 text-slate-700'">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-black transition"
                                  :class="activeTab === 'training' ? 'bg-teal-600 text-white' : 'bg-slate-200 text-slate-600'"
                                  x-text="activeTab === 'training' ? '−' : '+'"></span>
                            <span class="text-sm">Pelatihan</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500"
                                  x-text="items.training.filter(i => i.trim() !== '').length + ' Poin'"></span>
                        </div>
                    </button>

                    <div x-show="activeTab === 'training'" x-cloak class="p-4 sm:p-5 bg-[#f8fafc] border-t border-slate-100 space-y-3" x-ref="trainingContainer">
                        <p class="text-[11px] text-slate-500 mb-2">
                            Ketik riwayat pelatihan khusus, workshop, atau sertifikasi keahlian dokter. Tekan <kbd class="px-1.5 py-0.5 bg-white border border-slate-300 rounded text-[10px] font-mono shadow-2xs">Enter</kbd> untuk membuat poin baru.
                        </p>
                        <div class="space-y-2">
                            <template x-for="(item, idx) in items.training" :key="'tra-' + idx">
                                <div class="flex items-center gap-2 group">
                                    <span class="text-teal-600 font-bold text-sm select-none w-5 text-center">•</span>
                                    <input type="text" 
                                           name="training[]" 
                                           x-model="items.training[idx]" 
                                           @keydown="handleKeydown('training', idx, $event)"
                                           placeholder="Contoh: Comprehensive Cataract & Refractive Surgery Training (2023)" 
                                           class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-600 focus:border-teal-600 bg-white shadow-2xs">
                                    <button type="button" 
                                            @click="removeItem('training', idx)" 
                                            title="Hapus baris ini"
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition shrink-0 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                        <div class="pt-1">
                            <button type="button" 
                                    @click="addItem('training', items.training.length - 1)" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-[#007b83] bg-teal-50 hover:bg-teal-100/80 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                + Tambah Poin Pelatihan (Enter)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center space-x-2 pt-2">
            <input type="checkbox" name="is_active" value="1" {{ $doctor->is_active ? 'checked' : '' }} id="active" class="rounded text-teal-600 focus:ring-teal-500">
            <label for="active" class="font-bold text-slate-700 cursor-pointer text-sm">Status Dokter</label>
        </div>

        <div class="pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <button type="submit" form="delete-doctor-form" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-600 hover:border-rose-600 text-rose-600 hover:text-white text-xs font-bold transition cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                <span>Hapus Dokter</span>
            </button>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.doctors.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow transition cursor-pointer">Perbarui Data Dokter</button>
            </div>
        </div>
    </form>

    <form id="delete-doctor-form" action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST" class="hidden" onsubmit="return confirm('Hapus dokter {{ addslashes($doctor->name) }} dari direktori secara permanen?')">
        @csrf
        @method('DELETE')
    </form>
    </div>
</div>
</x-layouts.admin>
