<x-layouts.app title="Kontak & Lokasi — {{ $settings['site_name'] ?? 'RSUD R.A.A. Tjokronegoro Purworejo' }}"
    meta-description="Alamat, nomor telepon darurat IGD, WhatsApp center, lokasi Google Maps, dan saluran pengaduan resmi {{ $settings['site_name'] ?? 'RSUD R.A.A. Tjokronegoro Purworejo' }}.">
    @php
        $rawEmergency = $settings['emergency_phone'] ?? ($settings['phone'] ?? '(0275) 2973040');
        $telEmergency = preg_replace('/[^0-9+]/', '', $rawEmergency);

        $rawPhone = $settings['phone'] ?? '(0275) 2973040';
        $telPhone = preg_replace('/[^0-9+]/', '', $rawPhone);

        $rawWa = $settings['whatsapp'] ?? '08112521118';
        $waClean = preg_replace('/[^0-9]/', '', $rawWa);
        if (str_starts_with($waClean, '0')) {
            $waClean = '62' . substr($waClean, 1);
        }
    @endphp

    <!-- Header Banner -->
    <section class="bg-gradient-to-r from-slate-900 to-[#005b64] text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span
                    class="text-xs font-bold text-teal-300 uppercase tracking-widest bg-teal-500/20 px-3 py-1 rounded-full border border-teal-400/30">Hubungi
                    Kami</span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mt-3 leading-tight">Kontak & Layanan Pengaduan
                </h1>
                <p class="text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                    Kami siap mendengarkan pertanyaan, masukan, kritik, dan saran untuk kemajuan kualitas pelayanan
                    {{ $settings['site_name'] ?? 'rumah sakit' }}.
                </p>
            </div>
        </div>

        <!-- Contact Info & Form -->
        <section class="py-16 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    <!-- Left Info Cards -->
                    <div class="lg:col-span-5 space-y-6">
                        <!-- Emergency Card -->
                        <div
                            class="bg-gradient-to-br from-red-600 to-rose-700 text-white p-6 rounded-3xl shadow-md space-y-3">
                            <span
                                class="text-xs font-bold uppercase tracking-wider bg-white/20 px-3 py-1 rounded-full">Layanan
                                Gawat Darurat</span>
                            <h3 class="text-xl font-bold">IGD & Ambulans 24 Jam</h3>
                            <p class="text-xs text-red-100">
                                {{ $settings['hours_emergency'] ?? 'Siaga melayani kegawatdaruratan medis non-stop 24 jam setiap hari.' }}
                            </p>
                            <div class="pt-2">
                                <a href="tel:{{ $telEmergency }}"
                                    class="inline-flex items-center space-x-2 text-xl font-black bg-white text-red-700 px-4 py-2 rounded-xl shadow hover:bg-red-50 transition">
                                    <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                        </path>
                                    </svg>
                                    <span>{{ $rawEmergency }}</span>
                                </a>
                            </div>

                            <!-- Info Cards -->
                            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                                <h3 class="text-base font-bold text-slate-900 border-b pb-3">Informasi Kontak Resmi</h3>

                                <div class="space-y-4 text-xs text-slate-600">
                                    <!-- Alamat Rumah Sakit -->
                                    <div class="flex items-start space-x-3">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-teal-50 text-[#007b83] flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block">Alamat Rumah Sakit:</span>
                                            <span>{{ $settings['address'] ?? 'Jalan Soekarno Hatta, Borokulon, Banyuurip, Kabupaten Purworejo, Jawa Tengah 54171' }}</span>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Nomor Telepon Utama -->
                                    <div class="flex items-start space-x-3">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block">Telepon Kantor /
                                                Informasi:</span>
                                            <a href="tel:{{ $telPhone }}"
                                                class="text-sky-700 font-bold hover:underline">{{ $rawPhone }}</a>
                                        </div>
                                    </div>

                                    <!-- WhatsApp Center -->
                                    <div class="flex items-start space-x-3">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block">WhatsApp Informasi &
                                                Pengaduan:</span>
                                            <a href="https://wa.me/{{ $waClean }}" target="_blank" rel="noopener"
                                                class="text-emerald-700 font-bold hover:underline">{{ $rawWa }}</a>
                                        </div>
                                    </div>

                                    <!-- Email Resmi -->
                                    <div class="flex items-start space-x-3">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block">Email Resmi:</span>
                                            <a href="mailto:{{ $settings['email'] ?? 'rsutjokronegoro@purworejokab.go.id' }}"
                                                class="text-blue-700 hover:underline">{{ $settings['email'] ?? 'rsutjokronegoro@purworejokab.go.id' }}</a>
                                        </div>
                                    </div>

                                    @if (!empty($settings['hours_clinic']))
                                        <!-- Jam Pelayanan Poliklinik -->
                                        <div class="flex items-start space-x-3 pt-1 border-t border-slate-100">
                                            <div
                                                class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <span class="font-bold text-slate-800 block">Jam Pelayanan
                                                    Poliklinik:</span>
                                                <span>{{ $settings['hours_clinic'] }}</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Right: Feedback / Complaint Form -->
                        <div class="lg:col-span-7 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-sm">
                            @if (session('complaint_success'))
                                <!-- Submission Success State -->
                                <div class="text-center py-12 space-y-4">
                                    <div
                                        class="w-16 h-16 bg-teal-100 text-[#007b83] rounded-full flex items-center justify-center mx-auto">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-2xl font-bold text-slate-900">Terima Kasih Atas Masukan Anda</h3>
                                    <p class="text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
                                        Pesan Anda telah berhasil kami terima dan tersimpan di database sistem. Tim
                                        Manajemen Pengaduan {{ $settings['site_name'] ?? 'RSUD R.A.A. Tjokronegoro' }}
                                        akan segera menindaklanjuti.
                                    </p>
                                    <a href="{{ route('contact') }}"
                                        class="inline-block px-6 py-2.5 rounded-xl font-bold text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        Kirim Pesan Lain
                                    </a>
                                </div>
                            @else
                                <span
                                    class="text-xs font-bold text-[#007b83] uppercase tracking-wider bg-teal-50 px-3 py-1 rounded-full border border-teal-200">Suara
                                    Pasien</span>
                                <h2 class="text-2xl font-bold text-slate-900 mt-2">Formulir Saran & Pengaduan</h2>
                                <p class="text-xs text-slate-500 mt-1 mb-6">Kami menghargai setiap masukan Anda untuk
                                    peningkatan pelayanan prima
                                    {{ $settings['site_name'] ?? 'RSUD R.A.A. Tjokronegoro' }}.</p>

                                @if ($errors->any())
                                    <div
                                        class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                                        <span class="font-bold block">Mohon periksa isian formulir:</span>
                                        @foreach ($errors->all() as $err)
                                            <div>• {{ $err }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                <form action="{{ route('complaint.store') }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label
                                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama
                                                Lengkap *</label>
                                            <input type="text" name="name" value="{{ old('name') }}"
                                                required placeholder="Nama Anda"
                                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor
                                                Telepon / WhatsApp</label>
                                            <input type="tel" name="phone" value="{{ old('phone') }}"
                                                placeholder="08xxxxxxxxxx"
                                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">
                                        </div>
                                        @error('captcha')
                                            <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email</label>
                                        <input type="email" name="email" value="{{ old('email') }}"
                                            placeholder="email@contoh.com"
                                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori
                                            Masukan *</label>
                                        <select name="category" required
                                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600 bg-white">
                                            <option value="Saran" {{ old('category') == 'Saran' ? 'selected' : '' }}>
                                                Saran & Apresiasi</option>
                                            <option value="Pengaduan Pelayanan"
                                                {{ old('category') == 'Pengaduan Pelayanan' ? 'selected' : '' }}>
                                                Pengaduan Layanan Medis / Keperawatan</option>
                                            <option value="Fasilitas"
                                                {{ old('category') == 'Fasilitas' ? 'selected' : '' }}>Pengaduan
                                                Fasilitas & Kebersihan</option>
                                            <option value="Administrasi"
                                                {{ old('category') == 'Administrasi' ? 'selected' : '' }}>Pengaduan
                                                Antrean / Administrasi</option>
                                            <option value="Lainnya"
                                                {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Isi
                                            Pesan / Pengaduan *</label>
                                        <textarea name="message" rows="4" required
                                            placeholder="Tuliskan saran atau kronologi pengaduan Anda secara jelas..."
                                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">{{ old('message') }}</textarea>
                                    </div>

                                    <button type="submit"
                                        class="w-full py-3.5 rounded-xl font-bold text-sm text-white bg-[#007b83] hover:bg-[#005b64] shadow-md transition cursor-pointer">
                                        Kirim Masukan Anda &rarr;
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- Google Maps Embed Section -->
                    <div class="mt-16 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-900 mb-4">Peta Lokasi
                            {{ $settings['site_name'] ?? 'RSUD R.A.A. Tjokronegoro' }}</h3>
                        <div class="w-full h-96 rounded-2xl overflow-hidden border border-slate-200">
                            <iframe
                                src="{{ $settings['maps_embed'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.6931589178357!2d110.0141463!3d-7.718872!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7aebd84620f4f9%3A0xe54d92ea4c944ea5!2sRSUD%20R.A.A.%20Tjokronegoro!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid' }}"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi RSUD RAA Tjokronegoro">
                            </iframe>
                        </div>
                    </div>
        </section>

</x-layouts.app>
