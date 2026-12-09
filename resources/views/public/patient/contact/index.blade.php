<x-layouts.app title="Hubungi Kami — RSUD R.A.A. Tjokronegoro Purworejo" meta-description="Sampaikan pertanyaan Anda seputar layanan dan informasi RSUD R.A.A. Tjokronegoro Purworejo.">

    {{-- Banner Header --}}
    <x-page-header
        title="Hubungi Kami"
        description="Sampaikan pertanyaan Anda seputar layanan dan informasi RSUD R.A.A. Tjokronegoro."
    />

    {{-- Breadcrumb --}}
    <div class="bg-slate-50 border-b border-slate-200/60 dark:bg-slate-900 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">Hubungi Kami</span>
            </nav>
        </div>
    </div>

    {{-- Main Content --}}
    <section class="pt-4 sm:pt-6 pb-12 sm:pb-16 bg-slate-50/70 dark:bg-slate-950 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

                {{-- KOLOM KIRI: Form Hubungi Kami --}}
                <div class="lg:col-span-7 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-8 space-y-6">
                    <div class="space-y-1.5 border-b border-slate-100 dark:border-slate-800 pb-4">
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white">Kirim Pesan</h2>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                            Isi formulir berikut dengan jelas. Balasan akan dikirimkan ke alamat e-mail yang Anda cantumkan.
                        </p>
                    </div>

                    {{-- Alert Sukses --}}
                    @if(session('inquiry_success'))
                        <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-xs sm:text-sm flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">✓</div>
                            <div class="space-y-0.5">
                                <p class="font-bold">Pesan Terkirim!</p>
                                <p class="text-xs leading-relaxed">{{ session('inquiry_success') }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Form Hubungi Kami --}}
                    <form action="{{ route('tanya-admin.store') }}" method="POST" class="space-y-5"
                          x-data="{
                              captchaUrl: '{{ route('tanya-admin.captcha') }}?t=' + Date.now(),
                              refreshCaptcha() {
                                  this.captchaUrl = '{{ route('tanya-admin.captcha') }}?t=' + Date.now();
                              }
                          }">
                        @csrf

                        {{-- Nama --}}
                        <div class="space-y-1.5">
                            <label for="nickname" class="block text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text"
                                   id="nickname"
                                   name="nickname"
                                   value="{{ old('nickname') }}"
                                   placeholder="Masukkan nama Anda"
                                   required
                                   maxlength="120"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/80 border {{ $errors->has('nickname') ? 'border-rose-400 ring-1 ring-rose-400' : 'border-slate-200 dark:border-slate-700' }} text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white dark:focus:bg-slate-800 transition">
                            @error('nickname')
                                <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200">
                                Email <span class="text-rose-500">*</span>
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="contoh@email.com"
                                   required
                                   maxlength="160"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/80 border {{ $errors->has('email') ? 'border-rose-400 ring-1 ring-rose-400' : 'border-slate-200 dark:border-slate-700' }} text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white dark:focus:bg-slate-800 transition">
                            @error('email')
                                <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Pesan --}}
                        <div class="space-y-1.5">
                            <label for="message" class="block text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200">
                                Pesan <span class="text-rose-500">*</span>
                            </label>
                            <textarea id="message"
                                      name="message"
                                      rows="5"
                                      placeholder="Tulis pesan atau pertanyaan Anda di sini..."
                                      required
                                      maxlength="5000"
                                      class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/80 border {{ $errors->has('message') ? 'border-rose-400 ring-1 ring-rose-400' : 'border-slate-200 dark:border-slate-700' }} text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white dark:focus:bg-slate-800 transition resize-y">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kode Keamanan --}}
                        <div class="space-y-1.5">
                            <label for="captcha" class="block text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200">
                                Kode Keamanan <span class="text-rose-500">*</span>
                            </label>
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                                <div class="flex items-center gap-2 shrink-0">
                                    <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 h-12 flex items-center justify-center px-1">
                                        <img :src="captchaUrl" alt="Kode Keamanan" class="h-11 w-[156px] object-contain select-none">
                                    </div>
                                    <button type="button"
                                            @click="refreshCaptcha()"
                                            title="Muat ulang kode"
                                            class="h-12 w-11 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 flex items-center justify-center transition cursor-pointer shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                        </svg>
                                    </button>
                                </div>

                                <input type="text"
                                       id="captcha"
                                       name="captcha"
                                       placeholder="Masukkan kode di sebelah kiri.."
                                       autocomplete="off"
                                       required
                                       maxlength="10"
                                       class="flex-1 px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/80 border {{ $errors->has('captcha') ? 'border-rose-400 ring-1 ring-rose-400' : 'border-slate-200 dark:border-slate-700' }} text-sm uppercase tracking-wider font-mono text-slate-900 dark:text-white placeholder:normal-case placeholder:tracking-normal placeholder:font-sans placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white dark:focus:bg-slate-800 transition">
                            </div>
                            @error('captcha')
                                <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol Kirim --}}
                        <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[11px] text-slate-400">
                                Kolom bertanda <span class="text-rose-500 font-bold">*</span> wajib diisi.
                            </p>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#007b83] hover:bg-[#00656c] text-white text-xs sm:text-sm font-bold shadow-sm hover:shadow transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                <span>Kirim Pesan</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- KOLOM KANAN: Informasi Kontak Resmi RSUD --}}
                <div class="lg:col-span-5 space-y-4">
                    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs space-y-5">
                        <h3 class="text-base font-black text-slate-900 dark:text-white border-b border-slate-100 dark:border-slate-800 pb-3">
                            Informasi Kontak Resmi
                        </h3>

                        <div class="space-y-4 text-xs sm:text-sm">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="font-bold text-slate-900 dark:text-white block">Alamat</span>
                                    <span class="text-slate-600 dark:text-slate-300 leading-relaxed">{{ $siteContact['address'] }}</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="font-bold text-slate-900 dark:text-white block">Telepon (UGD 24 Jam)</span>
                                    <a href="tel:{{ $siteContact['emergency_href'] }}" class="font-bold text-[#007b83] dark:text-teal-400 hover:underline">{{ $siteContact['emergency_phone'] }}</a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="font-bold text-slate-900 dark:text-white block">E-mail</span>
                                    <a href="mailto:{{ $siteContact['email'] }}" class="text-slate-600 dark:text-slate-300 hover:text-[#007b83] transition break-all">{{ $siteContact['email'] }}</a>
                                </div>
                            </div>

                            @if(!empty($siteContact['humas_whatsapp_href']))
                                <div class="flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="font-bold text-slate-900 dark:text-white block">WhatsApp Humas &amp; Pengaduan</span>
                                        <a href="https://wa.me/{{ $siteContact['humas_whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-600 dark:text-emerald-400 hover:underline">{{ $siteContact['humas_whatsapp'] }}</a>
                                    </div>
                                </div>
                            @endif

                            {{-- Kontak & Kanal Tambahan dari Pengaturan Umum CMS --}}
                            @foreach($siteContact['extra_contacts'] ?? [] as $extra)
                                <div class="flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-xl {{ $extra['type'] === 'whatsapp' ? 'bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400' : 'bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400' }} flex items-center justify-center shrink-0">
                                        @if($extra['type'] === 'whatsapp')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                                        @elseif($extra['type'] === 'phone')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        @elseif($extra['type'] === 'email')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <span class="font-bold text-slate-900 dark:text-white block">{{ $extra['label'] }}</span>
                                        <a href="{{ $extra['href'] }}"
                                           @if($extra['is_external']) target="_blank" rel="noopener noreferrer" @endif
                                           class="font-semibold {{ $extra['type'] === 'whatsapp' ? 'text-emerald-600 dark:text-emerald-400' : 'text-[#007b83] dark:text-teal-400' }} hover:underline break-all">
                                            {{ $extra['value'] }}
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Quick Links Card --}}
                    <div class="p-6 rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-[#005b64] text-white space-y-4 shadow-sm">
                        <div class="space-y-1">
                            <h4 class="text-sm sm:text-base font-extrabold">Butuh Respon Lebih Cepat?</h4>
                            <p class="text-xs text-slate-300 leading-relaxed">
                                Hubungi Customer Service via WhatsApp atau sampaikan pengaduan resmi melalui kanal Pengaduan Layanan Pasien.
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            <a href="https://wa.me/{{ $siteContact['humas_whatsapp_href'] }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition">
                                <span>💬 WhatsApp Humas</span>
                            </a>
                            <a href="{{ route('aduan.pengaduan.online.pasien') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold border border-white/15 transition">
                                <span>Form Pengaduan Resmi &rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</x-layouts.app>
