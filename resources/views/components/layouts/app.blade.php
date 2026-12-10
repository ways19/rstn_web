@props([
    'title' => 'RSUD R.A.A. Tjokronegoro Purworejo — Melayani dengan Sepenuh Hati',
    'metaDescription' => 'Website Resmi RSUD R.A.A. Tjokronegoro Kabupaten Purworejo. Pusat pelayanan kesehatan paripurna dengan IGD 24 Jam, dokter spesialis lengkap, pendaftaran online mandiri, dan fasilitas modern.',
    'metaKeywords' => 'RSUD RAA Tjokronegoro, RSUD Purworejo, Rumah Sakit Purworejo, Jadwal Dokter RSUD Tjokronegoro, Pendaftaran Online RSUD Tjokronegoro, IGD 24 Jam Purworejo, SAPA RSTN',
    'ogImage' => null,
    'ogType' => 'website',
    'canonical' => null,
    'robots' => 'index, follow',
])
@php
    $resolvedCanonical = $canonical ?: url()->current();
    $resolvedOgImage = $ogImage
        ? (preg_match('#^https?://#i', (string) $ogImage) ? $ogImage : asset(ltrim((string) $ogImage, '/')))
        : asset('logo.png');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta Tags -->
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $metaKeywords }}">
    <meta name="author" content="RSUD R.A.A. Tjokronegoro Purworejo">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $resolvedCanonical }}">

    <!-- Favicon & Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    <!-- Open Graph Protocol -->
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ $resolvedCanonical }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $resolvedOgImage }}">
    <meta property="og:site_name" content="RSUD R.A.A. Tjokronegoro Purworejo">
    <meta property="og:locale" content="id_ID">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $resolvedCanonical }}">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $resolvedOgImage }}">

    <!-- Google Fonts & Preconnect (Poppins as used by RSCM & Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- JSON-LD Structured Data Schema: Hospital & WebSite -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "Hospital",
      "name": "RSUD R.A.A. Tjokronegoro Purworejo",
      "alternateName": "RSUD Tjokronegoro",
      "image": "{{ asset('logo.png') }}",
      "logo": "{{ asset('logo.png') }}",
      "@id": "{{ url('/') }}/#hospital",
      "url": "{{ url('/') }}",
      "telephone": "{{ $siteContact['phone'] }}",
      "email": "{{ $siteContact['email'] ?? 'rsud.tjokronegoro@purworejokab.go.id' }}",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "{{ $siteContact['address'] }}",
        "addressLocality": "Purworejo",
        "postalCode": "54171",
        "addressCountry": "ID",
        "addressRegion": "Jawa Tengah"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": -7.7403,
        "longitude": 109.9958
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"
        ],
        "opens": "00:00",
        "closes": "23:59"
      }
    }
    </script>
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "WebSite",
      "@id": "{{ url('/') }}/#website",
      "url": "{{ url('/') }}",
      "name": "RSUD R.A.A. Tjokronegoro Purworejo",
      "inLanguage": "id-ID",
      "publisher": {
        "@id": "{{ url('/') }}/#hospital"
      }
    }
    </script>
    @stack('head')

    <!-- Dark Theme Initialization Script (Anti-FOUC) -->
    <script>
        if (localStorage.getItem('rstn_theme') === 'dark' || (!('rstn_theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        /* Hilangkan kursor garis sembarangan pada elemen non-input */
        *:not(input):not(textarea):not([contenteditable="true"]) {
            caret-color: transparent !important;
        }
        input, textarea, [contenteditable="true"] {
            caret-color: auto !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
    {{ $styles ?? '' }}
    @stack('styles')
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased flex flex-col min-h-screen selection:bg-teal-700 selection:text-white transition-colors duration-200" x-data="{ mobileMenuOpen: false }">

    <!-- Public Top Utility Bar Component -->
    <x-public.top-bar />

    <!-- Public Main Navigation Navbar Component -->
    <x-public.navbar />

    <!-- Main Content Slot -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Public Footer Component -->
    <x-public.footer />

    @if(request()->routeIs('home'))
        <!-- Accessibility Widget (Menu Aksesibilitas Disabilitas — Sisi Kiri, khusus Beranda) -->
        <x-public.accessibility-widget />
    @endif

    <!-- Accessibility Voice Reader (Disabilitas Suara) -->
    <x-public.voice-reader />

    {{ $scripts ?? '' }}
    @stack('scripts')

    <!-- Global Indonesian Date Format (DD/MM/YYYY) untuk semua input tanggal -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/id.js"></script>
    <script>
        (function () {
            function initPublicDatePickers(container) {
                if (typeof flatpickr === 'undefined' || !container) return;
                const selector = 'input[type="date"], input.datetime-picker-id';
                const targets = [];
                if (container.nodeType === 1) {
                    if (container.matches && container.matches(selector)) targets.push(container);
                    if (container.querySelectorAll) targets.push(...container.querySelectorAll(selector));
                } else {
                    targets.push(...document.querySelectorAll(selector));
                }

                targets.forEach(function (input) {
                    if (input.dataset.fpInitialized === '1' || input._flatpickr || input.classList.contains('flatpickr-input')) {
                        return;
                    }
                    input.dataset.fpInitialized = '1';
                    if (input.type === 'date') {
                        input.type = 'text';
                    }

                    const fp = flatpickr(input, {
                        locale: (typeof flatpickr.l10ns !== 'undefined' && flatpickr.l10ns.id) ? flatpickr.l10ns.id : 'default',
                        dateFormat: 'Y-m-d',
                        altInput: true,
                        altFormat: 'd/m/Y',
                        allowInput: false,
                        disableMobile: true,
                        onOpen: function (selectedDates, dateStr, instance) {
                            if (instance.calendarContainer) {
                                instance.calendarContainer.style.zIndex = '99999';
                            }
                        },
                        onChange: function (selectedDates, dateStr, instance) {
                            if (instance.input) {
                                instance.input.value = dateStr;
                                instance.input.dispatchEvent(new Event('input', { bubbles: true }));
                                instance.input.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        }
                    });

                    if (fp && fp.altInput) {
                        fp.altInput.dataset.fpInitialized = '1';
                        if (!fp.altInput.placeholder) {
                            fp.altInput.placeholder = 'dd/mm/yyyy';
                        }
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function () {
                initPublicDatePickers(document.body);
            });

            // Smooth In-Place Submenu Switcher (tanpa reload dari atas & posisi scroll tetap)
            let submenuController = null;
            async function swapSubmenuPage(url, pushHistory) {
                const main = document.querySelector('main');
                if (!main) {
                    window.location.href = url;
                    return;
                }

                if (submenuController) submenuController.abort();
                submenuController = new AbortController();

                const savedScrollY = window.scrollY;
                main.style.transition = 'opacity 140ms ease';
                main.style.opacity = '0.6';

                try {
                    const res = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: submenuController.signal
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);

                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newMain = doc.querySelector('main');
                    if (!newMain) throw new Error('No main element');

                    // Jika halaman baru membawa script eksternal khusus di luar <main> (misal Chart.js), fallback aman
                    const hasExtraHeadScripts = Array.from(doc.querySelectorAll('script[src]')).some(function (s) {
                        const src = s.getAttribute('src');
                        return src && !document.querySelector('script[src="' + src.replace(/"/g, '\\"') + '"]');
                    });
                    if (hasExtraHeadScripts) {
                        window.location.href = url + '#submenu-section';
                        return;
                    }

                    main.innerHTML = newMain.innerHTML;
                    if (doc.title) document.title = doc.title;

                    // Jalankan inline script di dalam <main> jika ada,
                    // sekaligus jalankan listener DOMContentLoaded yang didaftarkan script baru tersebut
                    const pendingReadyCallbacks = [];
                    const originalDocAddEventListener = document.addEventListener.bind(document);
                    document.addEventListener = function (type, listener, options) {
                        if (type === 'DOMContentLoaded' && typeof listener === 'function') {
                            pendingReadyCallbacks.push(listener);
                            return;
                        }
                        return originalDocAddEventListener(type, listener, options);
                    };

                    try {
                        main.querySelectorAll('script').forEach(function (oldScript) {
                            const newScript = document.createElement('script');
                            Array.from(oldScript.attributes).forEach(function (attr) {
                                newScript.setAttribute(attr.name, attr.value);
                            });
                            newScript.textContent = oldScript.textContent;
                            oldScript.parentNode.replaceChild(newScript, oldScript);
                        });
                    } finally {
                        document.addEventListener = originalDocAddEventListener;
                    }

                    pendingReadyCallbacks.forEach(function (callback) {
                        try {
                            callback(new Event('DOMContentLoaded'));
                        } catch (cbErr) {
                            console.error('Smooth submenu init error:', cbErr);
                        }
                    });

                    if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                        window.Alpine.initTree(main);
                    }
                    initPublicDatePickers(main);

                    if (pushHistory) {
                        window.history.pushState({ smoothSubmenu: true }, '', url);
                    }

                    // Pertahankan posisi scroll saat ini agar tidak meloncat ke banner atas
                    window.scrollTo({ top: savedScrollY, behavior: 'instant' });
                } catch (err) {
                    if (err && err.name === 'AbortError') return;
                    window.location.href = url + '#submenu-section';
                    return;
                } finally {
                    main.style.opacity = '1';
                }
            }

            document.addEventListener('click', function (e) {
                const link = e.target.closest('nav[data-smooth-submenu] a[href]');
                if (!link) return;
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
                if (link.target && link.target !== '_self') return;

                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

                const targetUrl = new URL(href, window.location.origin);
                if (targetUrl.origin !== window.location.origin) return;
                if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) {
                    e.preventDefault();
                    return;
                }

                e.preventDefault();
                swapSubmenuPage(targetUrl.href, true);
            });

            window.addEventListener('popstate', function () {
                if (document.querySelector('nav[data-smooth-submenu]')) {
                    swapSubmenuPage(window.location.href, false);
                }
            });
        })();
    </script>
</body>
</html>
