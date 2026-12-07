<x-layouts.app
    title="Survei & Penilaian SI PUTRI — RSUD R.A.A. Tjokronegoro"
    metaDescription="Beri penilaian bintang dan isi survei kepuasan layanan arsip digital SI PUTRI RSUD R.A.A. Tjokronegoro Purworejo."
>
    <section class="py-8 sm:py-10 bg-slate-50/70 dark:bg-slate-950 min-h-[65vh]">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Tombol Kembali -->
            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('siputri.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 hover:border-[#007b83] hover:text-[#007b83] shadow-2xs transition">
                    <span>&larr;</span>
                    <span>Kembali ke SI PUTRI</span>
                </a>

                @if($surveyCount > 0)
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 shadow-2xs">
                        <span class="text-amber-500">★</span>
                        <span class="font-bold text-slate-900 dark:text-white">{{ number_format($surveyAvg, 1) }}</span>
                        <span class="text-slate-400">({{ number_format($surveyCount) }} penilaian)</span>
                    </div>
                @endif
            </div>

            @if(session('survey_success'))
                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-emerald-200 dark:border-emerald-900/50 p-8 text-center shadow-xs space-y-4">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">Terima Kasih atas Penilaian Anda!</h1>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1.5 max-w-md mx-auto">
                            {{ session('survey_success') }}
                        </p>
                    </div>
                    <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('siputri.index') }}"
                           class="px-5 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs sm:text-sm font-bold shadow-xs transition">
                            Kembali ke SI PUTRI
                        </a>
                        <a href="{{ route('siputri.survey.index') }}"
                           class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs sm:text-sm font-semibold transition">
                            Isi Penilaian Lagi
                        </a>
                    </div>
                </div>
            @else
                <!-- Kartu Form Survei & Penilaian -->
                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800" style="background: linear-gradient(125deg, #00555e 0%, #007b83 100%);">
                        <h1 class="text-lg sm:text-xl font-extrabold text-white">Survei &amp; Penilaian SI PUTRI</h1>
                        <p class="text-xs sm:text-sm text-white/85 mt-1">
                            Bantu kami meningkatkan kualitas layanan arsip digital RSUD R.A.A. Tjokronegoro dengan memberikan penilaian singkat.
                        </p>
                    </div>

                    @if($errors->any())
                        <div class="mx-6 mt-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                            <p class="font-bold">Mohon lengkapi penilaian berikut:</p>
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('siputri.survey.store') }}" method="POST" class="p-6 space-y-6"
                          x-data="{
                              rating: {{ (int) old('rating', 5) }},
                              hoverRating: 0,
                              ratingLabels: {
                                  1: 'Sangat Kurang',
                                  2: 'Kurang',
                                  3: 'Cukup Baik',
                                  4: 'Baik',
                                  5: 'Sangat Baik'
                              }
                          }">
                        @csrf

                        <!-- 1. Penilaian Bintang Keseluruhan -->
                        <div class="p-5 rounded-2xl bg-slate-50/90 dark:bg-slate-800/50 border border-slate-200/70 dark:border-slate-700/80 text-center space-y-2.5">
                            <label class="block text-xs sm:text-sm font-bold text-slate-800 dark:text-white">
                                Penilaian Keseluruhan Layanan SI PUTRI <span class="text-rose-500">*</span>
                            </label>
                            <input type="hidden" name="rating" :value="rating">

                            <div class="flex items-center justify-center gap-2 py-1" @mouseleave="hoverRating = 0">
                                @for($star = 1; $star <= 5; $star++)
                                    <button type="button"
                                            @click="rating = {{ $star }}"
                                            @mouseenter="hoverRating = {{ $star }}"
                                            class="p-1 transition-transform hover:scale-110 focus:outline-none cursor-pointer"
                                            aria-label="Bintang {{ $star }}">
                                        <svg class="w-9 h-9 sm:w-10 sm:h-10 transition-colors"
                                             :class="(hoverRating || rating) >= {{ $star }} ? 'text-amber-400' : 'text-slate-300 dark:text-slate-600'"
                                             fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </button>
                                @endfor
                            </div>

                            <div class="text-xs font-bold text-[#007b83]" x-text="ratingLabels[hoverRating || rating] + ' (' + (hoverRating || rating) + '/5)'"></div>
                        </div>

                        <!-- 2. 4 Indikator Kepuasan Singkat -->
                        @php
                            $indicators = [
                                [
                                    'name' => 'ease_of_access',
                                    'label' => 'Kemudahan Akses & Pencarian Dokumen',
                                    'desc' => 'Seberapa mudah Anda menemukan jenis arsip dan dokumen yang dicari?',
                                ],
                                [
                                    'name' => 'completeness',
                                    'label' => 'Kelengkapan & Kesesuaian Arsip',
                                    'desc' => 'Apakah dokumen SPO, Peraturan, dan SK yang tersedia sesuai kebutuhan?',
                                ],
                                [
                                    'name' => 'speed',
                                    'label' => 'Kecepatan Baca & Unduh Dokumen',
                                    'desc' => 'Bagaimana kecepatan membuka pratinjau PDF dan mengunduh file?',
                                ],
                                [
                                    'name' => 'clarity',
                                    'label' => 'Tampilan & Kejelasan Informasi',
                                    'desc' => 'Apakah tampilan portal SI PUTRI rapi, nyaman dilihat, dan informatif?',
                                ],
                            ];
                            $scaleLabels = [
                                1 => 'Sangat Kurang',
                                2 => 'Kurang',
                                3 => 'Cukup',
                                4 => 'Baik',
                                5 => 'Sangat Baik',
                            ];
                        @endphp

                        <div class="space-y-4">
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Penilaian Per Indikator
                            </h2>

                            @foreach($indicators as $ind)
                                @php $oldVal = (int) old($ind['name'], 5); @endphp
                                <div class="p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-3"
                                     x-data="{ val: {{ $oldVal }} }">
                                    <div>
                                        <div class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">{{ $ind['label'] }}</div>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ $ind['desc'] }}</p>
                                    </div>
                                    <input type="hidden" name="{{ $ind['name'] }}" :value="val">
                                    <div class="grid grid-cols-5 gap-1.5 sm:gap-2">
                                        @foreach($scaleLabels as $score => $lbl)
                                            <button type="button"
                                                    @click="val = {{ $score }}"
                                                    :class="val === {{ $score }}
                                                        ? 'bg-[#007b83] text-white border-[#007b83] shadow-2xs'
                                                        : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-[#007b83]'"
                                                    class="py-2 px-1 rounded-xl border text-center transition cursor-pointer">
                                                <div class="text-xs sm:text-sm font-extrabold">{{ $score }}</div>
                                                <div class="text-[9px] sm:text-[10px] leading-tight mt-0.5 opacity-90 hidden sm:block">{{ $lbl }}</div>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- 3. Identitas Opsional & Saran -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Nama <span class="text-slate-400 font-normal">(opsional)</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                       placeholder="Boleh dikosongkan (Anonim)"
                                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Unit / Instansi / Masyarakat <span class="text-slate-400 font-normal">(opsional)</span>
                                </label>
                                <input type="text" name="unit" value="{{ old('unit') }}"
                                       placeholder="Contoh: Ruang Rawat Inap / Umum"
                                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                Saran &amp; Masukan untuk SI PUTRI <span class="text-slate-400 font-normal">(opsional)</span>
                            </label>
                            <textarea name="feedback" rows="3"
                                      placeholder="Tulis saran, masukan, atau dokumen arsip yang Anda harapkan tersedia..."
                                      class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">{{ old('feedback') }}</textarea>
                        </div>

                        <div class="pt-2 flex items-center justify-end gap-3">
                            <a href="{{ route('siputri.index') }}"
                               class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs sm:text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                                Kirim Penilaian
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
