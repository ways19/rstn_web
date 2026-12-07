<section class="bg-slate-50 dark:bg-slate-950 pt-5 pb-2 sm:pt-6 sm:pb-3">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl min-h-[160px] sm:min-h-[190px] lg:min-h-[210px] flex items-center px-6 py-7 sm:px-9 sm:py-8 shadow-sm"
             style="background: linear-gradient(90deg, #00666e 0%, #007780 28%, #128e97 44%, #4fb2b9 58%, #9cd6da 72%, #dcf0f2 85%, #f6fbfb 100%);">
            {{-- Foto Gedung Full di Sisi Kanan, Melebur Panjang ke Gradasi Teal-Putih --}}
            <div class="pointer-events-none absolute inset-y-0 right-0 h-full overflow-hidden flex justify-end">
                <img
                    src="{{ asset('images/rsud-building.png') }}"
                    alt="Gedung RSUD R.A.A. Tjokronegoro"
                    class="h-full w-auto max-w-none block opacity-25 md:opacity-100"
                    style="-webkit-mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,1) 42%, rgba(0,0,0,0.90) 54%, rgba(0,0,0,0.68) 66%, rgba(0,0,0,0.38) 78%, rgba(0,0,0,0.14) 88%, rgba(0,0,0,0) 99%, rgba(0,0,0,0) 100%); mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,1) 42%, rgba(0,0,0,0.90) 54%, rgba(0,0,0,0.68) 66%, rgba(0,0,0,0.38) 78%, rgba(0,0,0,0.14) 88%, rgba(0,0,0,0) 99%, rgba(0,0,0,0) 100%);"
                >
            </div>

            <div class="relative z-10 max-w-xl lg:max-w-2xl">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight text-white drop-shadow-xs">
                    {{ html_entity_decode($title, ENT_QUOTES, 'UTF-8') }}
                </h1>

                @if($description)
                    <p class="text-teal-50/90 text-sm sm:text-[15px] mt-2 leading-relaxed max-w-xl">
                        {{ html_entity_decode($description, ENT_QUOTES, 'UTF-8') }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>
