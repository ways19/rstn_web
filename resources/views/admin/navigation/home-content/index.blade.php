<x-layouts.admin title="Kelola Konten Beranda">
@php
    $servicesMap = $services->mapWithKeys(function($s) {
        return [$s->id => [
            'id' => $s->id,
            'title' => $s->title,
            'category' => ucfirst(str_replace('-', ' ', $s->category ?? 'Layanan')),
            'tag' => $s->tag ?: 'Layanan RS',
            'image' => $s->image_url,
            'excerpt' => $s->excerpt ?: 'Pelayanan medis terpadu dan profesional.'
        ]];
    });

    $offersMap = [];
    foreach ($allServices as $s) {
        $key = 'service:' . $s->id;
        $offersMap[$key] = [
            'id' => $key,
            'title' => $s->title,
            'image' => $s->image_url,
            'slug' => $s->slug,
            'order' => $s->order,
            'type' => 'service',
            'category' => isset($s->category) ? ucfirst(str_replace('-', ' ', $s->category)) : 'Layanan RS',
        ];
    }

    $doctorsMap = $doctors->mapWithKeys(function($d) {
        $photo = $d->photo;
        if (!empty($photo) && !str_starts_with($photo, 'http://') && !str_starts_with($photo, 'https://')) {
            $photo = asset(ltrim($photo, '/'));
        }
        return [$d->id => [
            'id' => $d->id,
            'name' => $d->name,
            'speciality' => $d->speciality ?: 'Dokter Spesialis',
            'poli' => $d->poli ?: 'Poliklinik',
            'photo' => $photo ?: 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=400&q=80',
            'schedule' => $d->schedule ?: 'Senin - Jumat'
        ]];
    });

    $formatPostItem = function($p) {
        $img = $p->image;
        if (!empty($img) && !str_starts_with($img, 'http://') && !str_starts_with($img, 'https://')) {
            $img = asset(ltrim($img, '/'));
        }
        return [
            'id' => $p->id,
            'title' => $p->title,
            'category' => $p->category ?: 'Berita',
            'date' => $p->published_at ? $p->published_at->format('d M Y') : date('d M Y'),
            'image' => $img ?: 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=400&q=80'
        ];
    };

    $postsMap = $beritaPosts->mapWithKeys(fn($p) => [$p->id => $formatPostItem($p)]);
    $edukasiMap = $edukasiPosts->mapWithKeys(fn($p) => [$p->id => $formatPostItem($p)]);

    // Urutkan layanan unggulan sesuai pengaturan tersimpan
    $orderedServicesList = [];
    $seenServiceIds = [];
    foreach ($featuredServices as $fId) {
        if (isset($servicesMap[$fId])) {
            $orderedServicesList[] = $servicesMap[$fId];
            $seenServiceIds[] = (int)$fId;
        }
    }
    foreach ($servicesMap as $sId => $sData) {
        if (!in_array((int)$sId, $seenServiceIds)) {
            $orderedServicesList[] = $sData;
            $seenServiceIds[] = (int)$sId;
        }
    }

    // Urutkan penawaran & brosur sesuai pengaturan tersimpan
    if (!isset($orderedOffersList)) {
        $orderedOffersList = [];
    }
    foreach ($orderedOffersList as $k => &$oItem) {
        if (!isset($oItem['slotId'])) {
            $oItem['slotId'] = 'slot_' . $k . '_' . ($oItem['id'] ?? uniqid());
        }
    }
    unset($oItem);

    // Urutkan dokter rekomendasi sesuai pengaturan tersimpan (4 dokter)
    $orderedDoctorsList = [];
    $seenDoctorIds = [];
    foreach ($featuredDoctors as $fId) {
        if (isset($doctorsMap[$fId]) && count($orderedDoctorsList) < 4) {
            $orderedDoctorsList[] = $doctorsMap[$fId];
            $seenDoctorIds[] = (int)$fId;
        }
    }
    foreach ($doctorsMap as $dId => $dData) {
        if (!in_array((int)$dId, $seenDoctorIds) && count($orderedDoctorsList) < 4) {
            $orderedDoctorsList[] = $dData;
            $seenDoctorIds[] = (int)$dId;
        }
    }

    // Urutkan Berita pilihan sesuai pengaturan tersimpan (4 berita untuk Tab Berita di Beranda)
    $orderedPostsList = [];
    $seenPostIds = [];
    foreach ($featuredPosts as $fId) {
        if (isset($postsMap[$fId]) && count($orderedPostsList) < 4) {
            $item = $postsMap[$fId];
            $item['slotId'] = 'berita_slot_' . count($orderedPostsList);
            $orderedPostsList[] = $item;
            $seenPostIds[] = (int)$fId;
        }
    }
    foreach ($postsMap as $pId => $pData) {
        if (!in_array((int)$pId, $seenPostIds) && count($orderedPostsList) < 4) {
            $item = $pData;
            $item['slotId'] = 'berita_slot_' . count($orderedPostsList);
            $orderedPostsList[] = $item;
            $seenPostIds[] = (int)$pId;
        }
    }

    // Urutkan Edukasi Kesehatan pilihan sesuai pengaturan tersimpan (4 artikel untuk Tab Edukasi Kesehatan di Beranda)
    $orderedEdukasiList = [];
    $seenEdukasiIds = [];
    foreach ($featuredEdukasi as $fId) {
        if (isset($edukasiMap[$fId]) && count($orderedEdukasiList) < 4) {
            $item = $edukasiMap[$fId];
            $item['slotId'] = 'edukasi_slot_' . count($orderedEdukasiList);
            $orderedEdukasiList[] = $item;
            $seenEdukasiIds[] = (int)$fId;
        }
    }
    foreach ($edukasiMap as $eId => $eData) {
        if (!in_array((int)$eId, $seenEdukasiIds) && count($orderedEdukasiList) < 4) {
            $item = $eData;
            $item['slotId'] = 'edukasi_slot_' . count($orderedEdukasiList);
            $orderedEdukasiList[] = $item;
            $seenEdukasiIds[] = (int)$eId;
        }
    }
@endphp

<div class="space-y-6"
     x-data="{
        activeTab: '{{ $activeTab ?? request('tab', 'banners') }}',
        switchTab(tab) {
            this.activeTab = tab;
            const url = new URL(window.location);
            url.searchParams.set('tab', tab);
            window.history.replaceState({}, '', url);
        },
        servicesMap: {{ Js::from($servicesMap) }},
        orderedServices: {{ Js::from($orderedServicesList) }},
        draggedIndex: null,
        dragOverIndex: null,
        
        onDragStart(e, index) {
            this.draggedIndex = index;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', index);
        },
        onDragOver(e, index) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            this.dragOverIndex = index;
        },
        onDragLeave(index) {
            if (this.dragOverIndex === index) {
                this.dragOverIndex = null;
            }
        },
        onDrop(e, targetIndex) {
            e.preventDefault();
            if (this.draggedIndex !== null && this.draggedIndex !== targetIndex) {
                const item = this.orderedServices.splice(this.draggedIndex, 1)[0];
                this.orderedServices.splice(targetIndex, 0, item);
            }
            this.draggedIndex = null;
            this.dragOverIndex = null;
        },
        onDragEnd() {
            this.draggedIndex = null;
            this.dragOverIndex = null;
        },
        move(fromIndex, toIndex) {
            if (toIndex >= 0 && toIndex < this.orderedServices.length) {
                const item = this.orderedServices.splice(fromIndex, 1)[0];
                this.orderedServices.splice(toIndex, 0, item);
            }
        },

        // Penawaran & Brosur
        offersMap: {{ Js::from($offersMap) }},
        orderedOffers: {{ Js::from($orderedOffersList) }},
        draggedOfferIndex: null,
        dragOverOfferIndex: null,
        openOfferDropdownIndex: null,
        offerSearchQuery: '',
        onOfferDragStart(e, index) {
            this.draggedOfferIndex = index;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', index);
        },
        onOfferDragOver(e, index) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            this.dragOverOfferIndex = index;
        },
        onOfferDragLeave(index) {
            if (this.dragOverOfferIndex === index) {
                this.dragOverOfferIndex = null;
            }
        },
        onOfferDrop(e, targetIndex) {
            e.preventDefault();
            if (this.draggedOfferIndex !== null && this.draggedOfferIndex !== targetIndex) {
                const item = this.orderedOffers.splice(this.draggedOfferIndex, 1)[0];
                this.orderedOffers.splice(targetIndex, 0, item);
            }
            this.draggedOfferIndex = null;
            this.dragOverOfferIndex = null;
        },
        onOfferDragEnd() {
            this.draggedOfferIndex = null;
            this.dragOverOfferIndex = null;
        },
        moveOffer(fromIndex, toIndex) {
            if (toIndex >= 0 && toIndex < this.orderedOffers.length) {
                const item = this.orderedOffers.splice(fromIndex, 1)[0];
                this.orderedOffers.splice(toIndex, 0, item);
            }
        },
        replaceOffer(index, newOfferKey) {
            const keyStr = String(newOfferKey);
            if (this.offersMap[keyStr]) {
                const currentSlotId = this.orderedOffers[index]?.slotId || ('slot_' + index);
                this.orderedOffers[index] = { 
                    ...this.offersMap[keyStr],
                    slotId: currentSlotId
                };
            }
        },
        addOfferSlot() {
            const currentKeys = this.orderedOffers.map(o => String(o.id));
            const available = Object.values(this.offersMap).find(o => !currentKeys.includes(String(o.id)));
            const base = available || Object.values(this.offersMap)[0];
            if (base) {
                this.orderedOffers.push({ 
                    ...base,
                    slotId: 'slot_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6)
                });
            }
        },
        removeOfferSlot(index) {
            this.orderedOffers.splice(index, 1);
        },

        // Dokter Rekomendasi
        doctorsMap: {{ Js::from($doctorsMap) }},
        orderedDoctors: {{ Js::from($orderedDoctorsList) }},
        draggedDoctorIndex: null,
        dragOverDoctorIndex: null,
        onDoctorDragStart(e, index) {
            this.draggedDoctorIndex = index;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', index);
        },
        onDoctorDragOver(e, index) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            this.dragOverDoctorIndex = index;
        },
        onDoctorDragLeave(index) {
            if (this.dragOverDoctorIndex === index) {
                this.dragOverDoctorIndex = null;
            }
        },
        onDoctorDrop(e, targetIndex) {
            e.preventDefault();
            if (this.draggedDoctorIndex !== null && this.draggedDoctorIndex !== targetIndex) {
                const item = this.orderedDoctors.splice(this.draggedDoctorIndex, 1)[0];
                this.orderedDoctors.splice(targetIndex, 0, item);
            }
            this.draggedDoctorIndex = null;
            this.dragOverDoctorIndex = null;
        },
        onDoctorDragEnd() {
            this.draggedDoctorIndex = null;
            this.dragOverDoctorIndex = null;
        },
        moveDoctor(fromIndex, toIndex) {
            if (toIndex >= 0 && toIndex < this.orderedDoctors.length) {
                const item = this.orderedDoctors.splice(fromIndex, 1)[0];
                this.orderedDoctors.splice(toIndex, 0, item);
            }
        },
        replaceDoctor(index, newDoctorId) {
            if (this.doctorsMap[newDoctorId]) {
                this.orderedDoctors[index] = this.doctorsMap[newDoctorId];
            }
        },

        // Berita & Edukasi Kesehatan
        postsMap: {{ Js::from($postsMap) }},
        orderedPosts: {{ Js::from($orderedPostsList) }},
        draggedPostIndex: null,
        dragOverPostIndex: null,
        onPostDragStart(e, index) {
            this.draggedPostIndex = index;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', index);
        },
        onPostDragOver(e, index) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            this.dragOverPostIndex = index;
        },
        onPostDragLeave(index) {
            if (this.dragOverPostIndex === index) {
                this.dragOverPostIndex = null;
            }
        },
        onPostDrop(e, targetIndex) {
            e.preventDefault();
            if (this.draggedPostIndex !== null && this.draggedPostIndex !== targetIndex) {
                const item = this.orderedPosts.splice(this.draggedPostIndex, 1)[0];
                this.orderedPosts.splice(targetIndex, 0, item);
            }
            this.draggedPostIndex = null;
            this.dragOverPostIndex = null;
        },
        onPostDragEnd() {
            this.draggedPostIndex = null;
            this.dragOverPostIndex = null;
        },
        movePost(fromIndex, toIndex) {
            if (toIndex >= 0 && toIndex < this.orderedPosts.length) {
                const item = this.orderedPosts.splice(fromIndex, 1)[0];
                this.orderedPosts.splice(toIndex, 0, item);
            }
        },
        replacePost(index, newPostId) {
            if (this.postsMap[newPostId]) {
                const slotId = this.orderedPosts[index]?.slotId || ('berita_slot_' + index);
                this.orderedPosts[index] = { ...this.postsMap[newPostId], slotId };
            }
        },

        // Edukasi Kesehatan Pilihan
        edukasiMap: {{ Js::from($edukasiMap) }},
        orderedEdukasi: {{ Js::from($orderedEdukasiList) }},
        draggedEdukasiIndex: null,
        dragOverEdukasiIndex: null,
        onEdukasiDragStart(e, index) {
            this.draggedEdukasiIndex = index;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', index);
        },
        onEdukasiDragOver(e, index) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            this.dragOverEdukasiIndex = index;
        },
        onEdukasiDragLeave(index) {
            if (this.dragOverEdukasiIndex === index) {
                this.dragOverEdukasiIndex = null;
            }
        },
        onEdukasiDrop(e, targetIndex) {
            e.preventDefault();
            if (this.draggedEdukasiIndex !== null && this.draggedEdukasiIndex !== targetIndex) {
                const item = this.orderedEdukasi.splice(this.draggedEdukasiIndex, 1)[0];
                this.orderedEdukasi.splice(targetIndex, 0, item);
            }
            this.draggedEdukasiIndex = null;
            this.dragOverEdukasiIndex = null;
        },
        onEdukasiDragEnd() {
            this.draggedEdukasiIndex = null;
            this.dragOverEdukasiIndex = null;
        },
        moveEdukasi(fromIndex, toIndex) {
            if (toIndex >= 0 && toIndex < this.orderedEdukasi.length) {
                const item = this.orderedEdukasi.splice(fromIndex, 1)[0];
                this.orderedEdukasi.splice(toIndex, 0, item);
            }
        },
        replaceEdukasi(index, newPostId) {
            if (this.edukasiMap[newPostId]) {
                const slotId = this.orderedEdukasi[index]?.slotId || ('edukasi_slot_' + index);
                this.orderedEdukasi[index] = { ...this.edukasiMap[newPostId], slotId };
            }
        }
     }">

    <!-- Page Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-900 p-4 sm:p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight">
                Kelola Konten Beranda
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Atur slider banner, layanan unggulan, penawaran, dokter, dan berita pilihan yang tampil di halaman depan.
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-xs transition">
                <span>Lihat Beranda Publik</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
            </a>
        </div>
    </div>

    <!-- Tab Navigation Buttons (Selalu 1 Baris di Desktop) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 pb-3 border-b border-slate-200 dark:border-slate-800">
        <button type="button" 
                @click="switchTab('banners')"
                class="w-full min-w-0 inline-flex items-center justify-center gap-1.5 px-2.5 py-2.5 rounded-xl text-[11px] xl:text-xs font-bold transition cursor-pointer"
                :class="activeTab === 'banners' 
                    ? 'bg-[#007b83] text-white shadow-xs' 
                    : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'">
            <span class="truncate">Slider Banner Beranda</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold shrink-0"
                  :class="activeTab === 'banners' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500'">
                {{ $banners->count() }}
            </span>
        </button>

        <button type="button" 
                @click="switchTab('services')"
                class="w-full min-w-0 inline-flex items-center justify-center gap-1.5 px-2.5 py-2.5 rounded-xl text-[11px] xl:text-xs font-bold transition cursor-pointer"
                :class="activeTab === 'services' 
                    ? 'bg-[#007b83] text-white shadow-xs' 
                    : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'">
            <span class="truncate">Layanan Unggulan</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold shrink-0"
                  :class="activeTab === 'services' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500'"
                  x-text="orderedServices.length">
            </span>
        </button>

        <button type="button" 
                @click="switchTab('offers')"
                class="w-full min-w-0 inline-flex items-center justify-center gap-1.5 px-2.5 py-2.5 rounded-xl text-[11px] xl:text-xs font-bold transition cursor-pointer"
                :class="activeTab === 'offers' 
                    ? 'bg-[#007b83] text-white shadow-xs' 
                    : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'">
            <span class="truncate">Penawaran &amp; Brosur</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold shrink-0"
                  :class="activeTab === 'offers' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500'"
                  x-text="orderedOffers.length">
            </span>
        </button>

        <button type="button" 
                @click="switchTab('doctors')"
                class="w-full min-w-0 inline-flex items-center justify-center gap-1.5 px-2.5 py-2.5 rounded-xl text-[11px] xl:text-xs font-bold transition cursor-pointer"
                :class="activeTab === 'doctors' 
                    ? 'bg-[#007b83] text-white shadow-xs' 
                    : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'">
            <span class="truncate">Dokter Rekomendasi</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold shrink-0"
                  :class="activeTab === 'doctors' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500'">
                4
            </span>
        </button>

        <button type="button" 
                @click="switchTab('posts')"
                class="w-full min-w-0 inline-flex items-center justify-center gap-1.5 px-2.5 py-2.5 rounded-xl text-[11px] xl:text-xs font-bold transition cursor-pointer"
                :class="activeTab === 'posts' 
                    ? 'bg-[#007b83] text-white shadow-xs' 
                    : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'">
            <span class="truncate">Berita &amp; Artikel</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold shrink-0"
                  :class="activeTab === 'posts' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500'"
                  x-text="orderedPosts.length + orderedEdukasi.length">
            </span>
        </button>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 0: SLIDER BANNER BERANDA (HERO CAROUSEL PALING ATAS)                  -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'banners'" x-transition class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 sm:px-4 sm:py-3 bg-teal-50/80 dark:bg-teal-950/40 rounded-2xl border border-teal-200/80 dark:border-teal-900/60 text-xs text-teal-900 dark:text-teal-200">
            <div class="space-y-0.5">
                <p class="font-bold flex items-center gap-1.5 text-xs text-[#007b83] dark:text-teal-300">
                    <span>Slider Banner Beranda (Hero Carousel)</span>
                </p>
                <p class="text-slate-600 dark:text-slate-300 text-[11px] leading-relaxed">
                    Banner besar yang tampil berputar (carousel) di bagian paling atas halaman beranda publik.
                </p>
            </div>
            <a href="{{ route('admin.banners.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold rounded-xl shadow-xs transition shrink-0">
                <span>+ Tambah Slide Banner</span>
            </a>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800 text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Slide Banner</th>
                            <th class="px-6 py-4">Subtitle &amp; Tag</th>
                            <th class="px-6 py-4">Tombol CTA</th>
                            <th class="px-6 py-4">Urutan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-800">
                        @forelse($banners as $banner)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4 flex items-center space-x-3">
                                    <img src="{{ $banner->image }}" alt="{{ $banner->title }}" class="w-16 h-10 rounded-lg object-cover border border-slate-200 dark:border-slate-700 shrink-0">
                                    <div>
                                        <span class="font-bold text-slate-900 dark:text-white block">{{ $banner->title }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-500 dark:text-slate-400">{{ $banner->subtitle ?: '—' }}</td>
                                <td class="px-6 py-4 text-teal-800 dark:text-teal-300 font-bold">{{ $banner->cta_text ?: '—' }}</td>
                                <td class="px-6 py-4 font-bold text-slate-700 dark:text-slate-200">{{ $banner->order }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $banner->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-red-100 text-red-700 dark:bg-red-950/60 dark:text-red-300' }}">
                                        {{ $banner->is_active ? 'Aktif' : 'Non-aktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.banners.edit', $banner) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white dark:bg-teal-900/30 dark:text-teal-300 dark:border-teal-800 dark:hover:bg-[#007b83] dark:hover:text-white text-xs font-bold shadow-2xs transition">Edit</a>
                                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus banner ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800 dark:hover:bg-rose-600 dark:hover:text-white text-xs font-bold shadow-2xs transition cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-400 text-xs">
                                    Belum ada slide banner. Klik tombol <strong>+ Tambah Slide Banner</strong> di atas untuk menambahkan banner beranda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MAIN FORM -->
    <form action="{{ route('admin.home-content.update') }}" method="POST" x-show="activeTab !== 'banners'">
        @csrf
        <input type="hidden" name="active_tab" :value="activeTab">

        <!-- ========================================================================= -->
        <!-- TAB 1: LAYANAN UNGGULAN BERANDA (TEKAN & GESER / DRAG & DROP)             -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'services'" x-transition class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 sm:px-4 sm:py-3 bg-teal-50/80 dark:bg-teal-950/40 rounded-2xl border border-teal-200/80 dark:border-teal-900/60 text-xs text-teal-900 dark:text-teal-200">
                <div class="space-y-0.5">
                    <p class="font-bold flex items-center gap-1.5 text-xs text-[#007b83] dark:text-teal-300">
                        <span>✋</span>
                        <span>Urutan Kartu Layanan Unggulan (Kiri &rarr; Kanan)</span>
                    </p>
                    <p class="text-slate-600 dark:text-slate-300 text-[11px] leading-relaxed">
                        Tarik-geser kartu atau gunakan tombol panah (<strong>&larr; / &rarr;</strong>) untuk mengatur posisi kartu di beranda depan.
                    </p>
                </div>
                <a href="{{ route('admin.services.index') }}" target="_blank" class="inline-flex items-center gap-1.5 font-bold text-[#007b83] dark:text-teal-300 hover:underline shrink-0 bg-white dark:bg-slate-900 px-3 py-1.5 rounded-xl border border-teal-300 dark:border-teal-700 shadow-2xs text-[11px]">
                    <span>+ Kelola Layanan</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>

            <!-- Empty State jika belum ada layanan unggulan -->
            <template x-if="orderedServices.length === 0">
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-12 text-center border-2 border-dashed border-slate-200 dark:border-slate-800 space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-teal-50 dark:bg-teal-950/50 flex items-center justify-center text-teal-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 dark:text-white">Belum Ada Layanan Berkategori Unggulan</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Silakan buka menu Kelola Layanan, lalu ubah atau pilih kategori layanan menjadi <strong>"Layanan Unggulan"</strong> agar kartu muncul di sini dan dapat diatur urutannya.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#007b83] text-white font-bold text-xs hover:bg-[#005b64] transition">
                            <span>Buka Kelola Layanan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </template>

            <!-- Grid Kartu Sortable / Draggable Layanan Unggulan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" x-show="orderedServices.length > 0">
                <template x-for="(service, index) in orderedServices" :key="service.id">
                    <div draggable="true"
                         @dragstart="onDragStart($event, index)"
                         @dragover.prevent="onDragOver($event, index)"
                         @dragleave="onDragLeave(index)"
                         @drop.prevent="onDrop($event, index)"
                         @dragend="onDragEnd()"
                         class="bg-white dark:bg-slate-900 rounded-3xl p-4 border transition-all duration-200 select-none flex flex-col justify-between space-y-3 cursor-grab active:cursor-grabbing hover:shadow-md group relative"
                         :class="{
                            'opacity-40 border-teal-500 border-dashed scale-95': draggedIndex === index,
                            'border-teal-500 ring-2 ring-teal-500/40 shadow-lg -translate-y-1': dragOverIndex === index,
                            'border-slate-200 dark:border-slate-800': draggedIndex !== index && dragOverIndex !== index
                         }">
                        
                        <!-- Hidden Form Input dikirim berurutan saat Submit -->
                        <input type="hidden" name="featured_services[]" :value="service.id">

                        <div>
                            <!-- Header Kartu: Posisi Slot & Grip Indicator -->
                            <div class="flex items-center justify-between gap-1.5 pb-2.5 border-b border-slate-100 dark:border-slate-800 mb-3">
                                <div class="flex items-center gap-2 min-w-0 flex-1">
                                    <span class="w-6 h-6 rounded-lg bg-[#007b83] text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs"
                                          x-text="index + 1"></span>
                                    <span class="text-[11px] font-black text-slate-800 dark:text-white uppercase tracking-wide whitespace-nowrap"
                                          :title="index === 0 ? 'Posisi #1 (Paling Kiri)' : (index === orderedServices.length - 1 ? 'Posisi #' + (index + 1) + ' (Paling Kanan)' : 'Posisi #' + (index + 1))"
                                          x-text="'Posisi #' + (index + 1)">
                                    </span>
                                </div>
                                <span title="Tahan & geser kartu untuk mengubah urutan"
                                      class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-300 flex items-center justify-center group-hover:bg-teal-50 group-hover:text-teal-700 transition cursor-grab active:cursor-grabbing shrink-0">
                                    <svg class="w-4 h-4 text-slate-400 group-hover:text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                                    </svg>
                                </span>
                            </div>

                            <!-- Pratinjau Tampilan Kartu Ala Beranda Publik -->
                            <div class="relative h-48 rounded-2xl overflow-hidden shadow-xs bg-slate-900 border border-slate-200/80 dark:border-slate-700/80">
                                <img :src="service.image" 
                                     :alt="service.title"
                                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-105 pointer-events-none">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/35 to-transparent pointer-events-none"></div>

                                <div class="absolute top-2.5 right-2.5 z-10 pointer-events-none">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-extrabold bg-white/95 text-slate-800 shadow-xs backdrop-blur-xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#007b83]"></span>
                                        <span>RSUD Tjokronegoro</span>
                                    </span>
                                </div>

                                <div class="absolute inset-x-0 bottom-0 p-3.5 z-10 text-white pointer-events-none">
                                    <h4 class="text-xs font-bold text-white line-clamp-2 leading-snug drop-shadow-xs" 
                                        x-text="service.title"></h4>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Cepat Geser Kiri / Kanan -->
                        <div class="pt-2 flex items-center gap-2 border-t border-slate-100 dark:border-slate-800">
                            <button type="button" 
                                    @click="moveService(index, index - 1)" 
                                    :disabled="index === 0"
                                    title="Pindahkan satu posisi ke kiri"
                                    class="flex-1 py-1.5 px-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-teal-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-teal-300 text-slate-700 dark:text-slate-200 hover:text-teal-700 font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                <span>&larr; Geser Kiri</span>
                            </button>
                            <button type="button" 
                                    @click="moveService(index, index + 1)" 
                                    :disabled="index === orderedServices.length - 1"
                                    title="Pindahkan satu posisi ke kanan"
                                    class="flex-1 py-1.5 px-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-teal-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-teal-300 text-slate-700 dark:text-slate-200 hover:text-teal-700 font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                <span>Geser Kanan &rarr;</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- TAB 2: PENAWARAN & BROSUR BERANDA (TEKAN & GESER / DRAG & DROP)           -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'offers'" x-transition class="space-y-4" style="display: none;">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 sm:px-4 sm:py-3 bg-teal-50/80 dark:bg-teal-950/40 rounded-2xl border border-teal-200/80 dark:border-teal-900/60 text-xs text-teal-900 dark:text-teal-200">
                <div class="space-y-0.5">
                    <p class="font-bold flex items-center gap-1.5 text-xs text-[#007b83] dark:text-teal-300">
                        <span>✋</span>
                        <span>Urutan Kartu Penawaran &amp; Brosur (Kiri &rarr; Kanan)</span>
                    </p>
                    <p class="text-slate-600 dark:text-slate-300 text-[11px] leading-relaxed">
                        Tarik-geser kartu atau gunakan tombol panah (<strong>&larr; / &rarr;</strong>) untuk mengatur posisi kartu di beranda depan.
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" 
                            @click="addOfferSlot()" 
                            class="inline-flex items-center gap-1.5 font-bold text-white bg-[#007b83] hover:bg-[#005b64] px-3.5 py-1.5 rounded-xl shadow-xs transition text-xs cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>+ Tambah Kartu</span>
                    </button>
                    <a href="{{ route('admin.offers.index') }}" target="_blank" class="inline-flex items-center gap-1.5 font-bold text-[#007b83] dark:text-teal-300 hover:underline bg-white dark:bg-slate-900 px-3 py-1.5 rounded-xl border border-teal-300 dark:border-teal-700 shadow-2xs text-[11px]">
                        <span>Kelola Master Penawaran &rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Empty State jika belum ada penawaran -->
            <template x-if="orderedOffers.length === 0">
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-12 text-center border-2 border-dashed border-slate-200 dark:border-slate-800 space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-teal-50 dark:bg-teal-950/50 flex items-center justify-center text-teal-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 dark:text-white">Belum Ada Kartu Penawaran</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Klik tombol di bawah ini untuk menambahkan slot kartu penawaran yang ingin ditampilkan pada slider beranda depan.
                    </p>
                    <div class="pt-2">
                        <button type="button" @click="addOfferSlot()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#007b83] text-white font-bold text-xs hover:bg-[#005b64] transition cursor-pointer">
                            <span>+ Tambah Kartu Penawaran</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>
            </template>

            <!-- Grid Kartu Sortable / Draggable Penawaran -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" x-show="orderedOffers.length > 0">
                <template x-for="(offer, index) in orderedOffers" :key="offer.slotId || ('slot_' + index + '_' + offer.id)">
                    <div draggable="true"
                         @dragstart="onOfferDragStart($event, index)"
                         @dragover.prevent="onOfferDragOver($event, index)"
                         @dragleave="onOfferDragLeave(index)"
                         @drop.prevent="onOfferDrop($event, index)"
                         @dragend="onOfferDragEnd()"
                         class="bg-white dark:bg-slate-900 rounded-3xl p-4 border transition-all duration-200 select-none flex flex-col justify-between space-y-3 cursor-grab active:cursor-grabbing hover:shadow-md group relative"
                         :class="{
                            'opacity-40 border-teal-500 border-dashed scale-95': draggedOfferIndex === index,
                            'border-teal-500 ring-2 ring-teal-500/40 shadow-lg -translate-y-1': dragOverOfferIndex === index,
                            'border-slate-200 dark:border-slate-800': draggedOfferIndex !== index && dragOverOfferIndex !== index,
                            'z-40': openOfferDropdownIndex === index,
                            'z-0': openOfferDropdownIndex !== index
                         }">
                        
                        <!-- Hidden Form Input ID Penawaran berurutan -->
                        <input type="hidden" name="featured_offers[]" :value="offer.id">

                        <div>
                            <!-- Header Kartu: Posisi Slot, Grip Indicator & Tombol Hapus -->
                            <div class="flex items-center justify-between gap-1.5 pb-2.5 border-b border-slate-100 dark:border-slate-800 mb-3">
                                <div class="flex items-center gap-2 min-w-0 flex-1">
                                    <span class="w-6 h-6 rounded-lg bg-[#007b83] text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs"
                                          x-text="index + 1"></span>
                                    <span class="text-[11px] font-black text-slate-800 dark:text-white uppercase tracking-wide whitespace-nowrap"
                                          :title="index === 0 ? 'Posisi #1 (Paling Kiri)' : (index === orderedOffers.length - 1 ? 'Posisi #' + (index + 1) + ' (Paling Kanan)' : 'Posisi #' + (index + 1))"
                                          x-text="'Posisi #' + (index + 1)">
                                    </span>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <span title="Tahan & geser kartu untuk mengubah urutan"
                                          class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-300 flex items-center justify-center group-hover:bg-teal-50 group-hover:text-teal-700 transition cursor-grab active:cursor-grabbing shrink-0">
                                        <svg class="w-4 h-4 text-slate-400 group-hover:text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" />
                                        </svg>
                                    </span>
                                    <button type="button" 
                                            @click="removeOfferSlot(index)"
                                            title="Hapus slot kartu ini"
                                            class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/60 transition flex items-center justify-center cursor-pointer shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Pratinjau Tampilan Poster Persegi Ala Beranda -->
                            <div class="relative aspect-square rounded-2xl overflow-hidden shadow-2xs bg-slate-100 border border-slate-200/80 dark:border-slate-700/80">
                                <img :src="offer.image" 
                                     :alt="offer.title"
                                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105 pointer-events-none">
                            </div>

                            <!-- Judul Brosur/Penawaran -->
                            <div class="mt-2.5">
                                <h4 class="text-xs font-bold text-slate-900 dark:text-white line-clamp-2 leading-snug min-h-[32px]"
                                    x-text="offer.title"></h4>
                            </div>

                            <!-- Selector Dropdown Memanjang Kesamping (2 Kolom Berdampingan: Brosur & Layanan RS) -->
                            <div class="mt-2 pt-2 border-t border-slate-100 dark:border-slate-800 relative" 
                                 @click.outside="if (openOfferDropdownIndex === index) openOfferDropdownIndex = null">
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
                                    Pilih Penawaran / Layanan:
                                </label>
                                
                                <!-- Trigger Button Dropdown -->
                                <button type="button" 
                                        @click="openOfferDropdownIndex = (openOfferDropdownIndex === index ? null : index); offerSearchQuery = ''"
                                        class="w-full flex items-center justify-between px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-[11px] font-bold text-slate-800 dark:text-slate-100 hover:border-teal-500 hover:bg-white dark:hover:bg-slate-700 transition cursor-pointer text-left shadow-2xs">
                                    <span class="truncate pr-1.5" x-text="offer.title"></span>
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 transform transition-transform duration-200" 
                                         :class="openOfferDropdownIndex === index ? 'rotate-180 text-teal-600' : ''" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                <!-- Panel Dropdown 1 Kolom Murni dari Layanan Rumah Sakit -->
                                <div x-show="openOfferDropdownIndex === index" 
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 translate-y-2 scale-98"
                                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                     x-transition:leave="transition ease-in duration-100"
                                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                     x-transition:leave-end="opacity-0 translate-y-2 scale-98"
                                     class="absolute z-50 mt-1.5 w-[320px] sm:w-[380px] max-w-[92vw] bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 p-3.5 select-none"
                                     :class="(index % 4 >= 2) ? 'right-0' : 'left-0'"
                                     style="display: none;">
                                    
                                    <!-- Bar Pencarian Cepat & Header Slot -->
                                    <div class="pb-2.5 mb-2.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1.5 min-w-0">
                                            <span class="w-5 h-5 rounded-md bg-[#007b83] text-white font-bold text-[10px] flex items-center justify-center shrink-0" x-text="index + 1"></span>
                                            <span class="text-xs font-bold text-slate-800 dark:text-white truncate">Pilih dari Layanan RS</span>
                                        </div>
                                        <div class="relative w-40 shrink-0">
                                            <input type="text" 
                                                   x-model="offerSearchQuery" 
                                                   placeholder="Cari layanan..." 
                                                   class="w-full pl-7 pr-6 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-[11px] border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-1 focus:ring-teal-500">
                                            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                            <button type="button" x-show="offerSearchQuery" @click="offerSearchQuery = ''" class="absolute right-2 top-1.5 text-xs text-slate-400 hover:text-slate-600">✕</button>
                                        </div>
                                    </div>

                                    <!-- 1 Kolom Murni Seluruh Layanan Rumah Sakit -->
                                    <div class="space-y-1.5 max-h-[320px] overflow-y-auto pr-1">
                                        <div class="space-y-1">
                                            @foreach($allServices as $s)
                                                <button type="button" 
                                                        @click="replaceOffer(index, 'service:{{ $s->id }}'); openOfferDropdownIndex = null"
                                                        x-show="!offerSearchQuery || '{{ strtolower(addslashes($s->title)) }}'.includes(offerSearchQuery.toLowerCase()) || '{{ strtolower(addslashes($s->category ?? '')) }}'.includes(offerSearchQuery.toLowerCase())"
                                                        class="w-full text-left px-3 py-2 rounded-xl text-xs transition flex items-center justify-between gap-2 cursor-pointer"
                                                        :class="String(offer.id) === 'service:{{ $s->id }}'
                                                            ? 'bg-teal-50 dark:bg-teal-950/70 text-teal-800 dark:text-teal-200 font-bold border border-teal-300 shadow-2xs' 
                                                            : 'hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 border border-transparent'">
                                                    <div class="min-w-0 flex-1">
                                                        <span class="truncate block text-[11px] font-semibold">{{ $s->title }}</span>
                                                        @if($s->category)
                                                            <span class="text-[9.5px] text-slate-400 dark:text-slate-500 block truncate">{{ ucfirst(str_replace('-', ' ', $s->category)) }}</span>
                                                        @endif
                                                    </div>
                                                    <span x-show="String(offer.id) === 'service:{{ $s->id }}'" class="text-teal-600 font-bold text-xs shrink-0">✓</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Cepat Geser Kiri / Kanan -->
                        <div class="pt-2 flex items-center gap-2 border-t border-slate-100 dark:border-slate-800">
                            <button type="button" 
                                    @click="moveOffer(index, index - 1)" 
                                    :disabled="index === 0"
                                    title="Pindahkan satu posisi ke kiri"
                                    class="flex-1 py-1.5 px-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-teal-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-teal-300 text-slate-700 dark:text-slate-200 hover:text-teal-700 font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                <span>&larr; Geser Kiri</span>
                            </button>
                            <button type="button" 
                                    @click="moveOffer(index, index + 1)" 
                                    :disabled="index === orderedOffers.length - 1"
                                    title="Pindahkan satu posisi ke kanan"
                                    class="flex-1 py-1.5 px-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-teal-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-teal-300 text-slate-700 dark:text-slate-200 hover:text-teal-700 font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                <span>Geser Kanan &rarr;</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </template>

                <!-- Tombol Tambah Kartu Penawaran (Dashed Slot Card) -->
                <button type="button"
                        @click="addOfferSlot()"
                        class="rounded-3xl p-6 border-2 border-dashed border-teal-300/80 dark:border-teal-700/80 bg-teal-50/30 dark:bg-teal-950/20 hover:bg-teal-50 dark:hover:bg-teal-950/50 transition flex flex-col items-center justify-center gap-2.5 text-teal-700 dark:text-teal-300 font-bold text-xs cursor-pointer group min-h-[350px]">
                    <div class="w-12 h-12 rounded-2xl bg-teal-100 dark:bg-teal-900/60 text-[#007b83] dark:text-teal-300 flex items-center justify-center group-hover:scale-110 transition-transform shadow-2xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <span class="text-sm font-extrabold text-[#007b83] dark:text-teal-300">+ Tambah Kartu</span>
                    <span class="text-[11px] font-normal text-slate-500 dark:text-slate-400 text-center max-w-[180px]">Tambah slot penawaran baru untuk tampil di beranda</span>
                </button>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- TAB 3: DOKTER REKOMENDASI BERANDA (TEKAN & GESER / DRAG & DROP)           -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'doctors'" x-transition class="space-y-4" style="display: none;">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 sm:px-4 sm:py-3 bg-teal-50/80 dark:bg-teal-950/40 rounded-2xl border border-teal-200/80 dark:border-teal-900/60 text-xs text-teal-900 dark:text-teal-200">
                <div class="space-y-0.5">
                    <p class="font-bold flex items-center gap-1.5 text-xs text-[#007b83] dark:text-teal-300">
                        <span>✋</span>
                        <span>Urutan Dokter Rekomendasi (Kiri &rarr; Kanan)</span>
                    </p>
                    <p class="text-slate-600 dark:text-slate-300 text-[11px] leading-relaxed">
                        Tarik-geser kartu atau tombol panah untuk mengatur 4 dokter teratas pada pencarian beranda.
                    </p>
                </div>
                <a href="{{ route('admin.doctors.index') }}" target="_blank" class="inline-flex items-center gap-1.5 font-bold text-[#007b83] dark:text-teal-300 hover:underline shrink-0 bg-white dark:bg-slate-900 px-3 py-1.5 rounded-xl border border-teal-300 dark:border-teal-700 shadow-2xs text-[11px]">
                    <span>+ Kelola Dokter</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>

            <!-- Grid Kartu Sortable / Draggable Dokter -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <template x-for="(doctor, index) in orderedDoctors" :key="doctor.id">
                    <div draggable="true"
                         @dragstart="onDoctorDragStart($event, index)"
                         @dragover.prevent="onDoctorDragOver($event, index)"
                         @dragleave="onDoctorDragLeave(index)"
                         @drop.prevent="onDoctorDrop($event, index)"
                         @dragend="onDoctorDragEnd()"
                         class="bg-white dark:bg-slate-900 rounded-3xl p-4 border transition-all duration-200 select-none flex flex-col justify-between space-y-3 cursor-grab active:cursor-grabbing hover:shadow-md group relative"
                         :class="{
                            'opacity-40 border-teal-500 border-dashed scale-95': draggedDoctorIndex === index,
                            'border-teal-500 ring-2 ring-teal-500/40 shadow-lg -translate-y-1': dragOverDoctorIndex === index,
                            'border-slate-200 dark:border-slate-800': draggedDoctorIndex !== index && dragOverDoctorIndex !== index
                         }">
                        
                        <!-- Hidden Form Input dikirim berurutan saat Submit -->
                        <input type="hidden" name="featured_doctors[]" :value="doctor.id">

                        <div>
                            <!-- Header Kartu: Posisi Slot & Grip Indicator (Sederhana & Rapi) -->
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800 mb-2.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-6 h-6 rounded-lg bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-2xs"
                                          x-text="index + 1"></span>
                                    <span class="text-xs font-bold text-slate-800 dark:text-white truncate"
                                          x-text="index === 0 ? 'Slot 1 (Kiri)' : (index === orderedDoctors.length - 1 ? 'Slot ' + (index + 1) + ' (Kanan)' : 'Slot ' + (index + 1))">
                                    </span>
                                </div>
                                <span class="px-2 py-1 text-[10px] font-bold rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center gap-1 group-hover:bg-emerald-50 group-hover:text-emerald-700 transition shrink-0">
                                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 9h.01M8 15h.01M16 9h.01M16 15h.01" />
                                    </svg>
                                    <span>Tahan & Geser</span>
                                </span>
                            </div>

                            <!-- Pratinjau Tampilan Profil Dokter -->
                            <div class="bg-slate-50 dark:bg-slate-800/80 rounded-2xl p-3 border border-slate-200/80 dark:border-slate-700 mb-3">
                                <div class="flex items-start gap-3">
                                    <img :src="doctor.photo" 
                                         :alt="doctor.name"
                                         class="w-14 h-18 rounded-xl object-cover object-top shrink-0 bg-white border border-slate-200 dark:border-slate-600 shadow-2xs pointer-events-none">
                                    <div class="min-w-0 flex-1">
                                        <span class="text-[9px] font-bold text-teal-800 dark:text-teal-300 bg-teal-50 dark:bg-teal-950 px-2 py-0.5 rounded-md inline-block truncate max-w-full"
                                              x-text="doctor.poli"></span>
                                        <h4 class="text-xs font-bold text-slate-900 dark:text-white leading-snug mt-1 line-clamp-2"
                                            x-text="doctor.name"></h4>
                                        <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 truncate"
                                           x-text="doctor.speciality"></p>
                                        <p class="text-[9px] text-slate-400 dark:text-slate-500 mt-1 flex items-center gap-1">
                                            <span>📅</span>
                                            <span x-text="doctor.schedule"></span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Selector Dropdown untuk Mengganti Dokter -->
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
                                    Ganti Dokter:
                                </label>
                                <select @change="replaceDoctor(index, $event.target.value)"
                                        class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-[11px] font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-teal-600 focus:bg-white transition">
                                    @foreach($doctors as $d)
                                        <option value="{{ $d->id }}" :selected="doctor.id === {{ $d->id }}">
                                            {{ $d->name }} ({{ $d->speciality }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Tombol Cepat Geser Kiri / Kanan -->
                        <div class="pt-1 flex items-center gap-2">
                            <button type="button" 
                                    @click="moveDoctor(index, index - 1)" 
                                    :disabled="index === 0"
                                    title="Pindahkan satu posisi ke kiri"
                                    class="flex-1 py-1.5 px-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-emerald-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-emerald-300 text-slate-700 dark:text-slate-200 hover:text-emerald-700 font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                <span>&larr; Geser Kiri</span>
                            </button>
                            <button type="button" 
                                    @click="moveDoctor(index, index + 1)" 
                                    :disabled="index === orderedDoctors.length - 1"
                                    title="Pindahkan satu posisi ke kanan"
                                    class="flex-1 py-1.5 px-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-emerald-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-emerald-300 text-slate-700 dark:text-slate-200 hover:text-emerald-700 font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                <span>Geser Kanan &rarr;</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- TAB 3: BERITA & EDUKASI KESEHATAN (SINKRON DENGAN 2 TAB DI BERANDA)       -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'posts'" x-transition class="space-y-6" style="display: none;">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 sm:px-4 sm:py-3 bg-teal-50/80 dark:bg-teal-950/40 rounded-2xl border border-teal-200/80 dark:border-teal-900/60 text-xs text-teal-900 dark:text-teal-200">
                <div class="space-y-0.5">
                    <p class="font-bold flex items-center gap-1.5 text-xs text-[#007b83] dark:text-teal-300">
                        <span>✋</span>
                        <span>Urutan Berita &amp; Edukasi Kesehatan (Kiri &rarr; Kanan)</span>
                    </p>
                    <p class="text-slate-600 dark:text-slate-300 text-[11px] leading-relaxed">
                        Tarik-geser kartu atau tombol panah untuk mengatur <strong>4 kartu Tab Berita</strong> dan <strong>4 kartu Tab Edukasi Kesehatan</strong> yang tampil di beranda.
                    </p>
                </div>
                <a href="{{ route('admin.posts.index') }}" target="_blank" class="inline-flex items-center gap-1.5 font-bold text-[#007b83] dark:text-teal-300 hover:underline shrink-0 bg-white dark:bg-slate-900 px-3 py-1.5 rounded-xl border border-teal-300 dark:border-teal-700 shadow-2xs text-[11px]">
                    <span>+ Kelola Berita</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>

            <!-- BAGIAN A: TAB BERITA (4 SLOT) -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-white flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#007b83]"></span>
                        <span>Tab Berita di Beranda</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-[#007b83] border border-teal-200" x-text="orderedPosts.length + ' Slot'"></span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <template x-for="(post, index) in orderedPosts" :key="post.slotId">
                        <div draggable="true"
                             @dragstart="onPostDragStart($event, index)"
                             @dragover.prevent="onPostDragOver($event, index)"
                             @dragleave="onPostDragLeave(index)"
                             @drop.prevent="onPostDrop($event, index)"
                             @dragend="onPostDragEnd()"
                             class="bg-white dark:bg-slate-900 rounded-2xl p-3 border transition-all duration-200 select-none flex flex-col justify-between space-y-2.5 cursor-grab active:cursor-grabbing hover:shadow-md group relative"
                             :class="{
                                'opacity-40 border-teal-500 border-dashed scale-95': draggedPostIndex === index,
                                'border-teal-500 ring-2 ring-teal-500/40 shadow-lg -translate-y-1': dragOverPostIndex === index,
                                'border-slate-200 dark:border-slate-800': draggedPostIndex !== index && dragOverPostIndex !== index
                             }">
                            
                            <!-- Hidden Form Input dikirim berurutan saat Submit -->
                            <input type="hidden" name="featured_posts[]" :value="post.id">

                            <div>
                                <!-- Header Kartu -->
                                <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800 mb-2.5">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-6 h-6 rounded-lg bg-[#007b83] text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-2xs"
                                              x-text="index + 1"></span>
                                        <span class="text-xs font-bold text-slate-800 dark:text-white truncate"
                                              x-text="'Slot ' + (index + 1)">
                                        </span>
                                    </div>
                                    <span class="px-2 py-1 text-[10px] font-bold rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center gap-1 group-hover:bg-teal-50 group-hover:text-[#007b83] transition shrink-0">
                                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#007b83]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 9h.01M8 15h.01M16 9h.01M16 15h.01" />
                                        </svg>
                                        <span>Geser</span>
                                    </span>
                                </div>

                                <!-- Pratinjau Tampilan Berita -->
                                <div class="bg-slate-50 dark:bg-slate-800/80 rounded-xl overflow-hidden border border-slate-200/80 dark:border-slate-700 mb-2.5">
                                    <div class="relative h-28 overflow-hidden bg-slate-200 dark:bg-slate-700">
                                        <img :src="post.image" 
                                             :alt="post.title"
                                             class="w-full h-full object-cover pointer-events-none transition-transform duration-300 group-hover:scale-105">
                                        <span class="absolute top-2 left-2 px-2 py-0.5 text-[9px] font-bold rounded-full bg-teal-600 text-white shadow-xs"
                                              x-text="post.category"></span>
                                    </div>
                                    <div class="p-3">
                                        <span class="text-[10px] text-slate-400 block mb-1" x-text="post.date"></span>
                                        <h4 class="text-xs font-bold text-slate-900 dark:text-white line-clamp-2 leading-snug" 
                                            x-text="post.title"></h4>
                                    </div>
                                </div>

                                <!-- Selector Dropdown untuk Mengganti Berita -->
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
                                        Ganti Berita:
                                    </label>
                                    <select @change="replacePost(index, $event.target.value)"
                                            class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-[11px] font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-teal-600 focus:bg-white transition">
                                        @foreach($beritaPosts as $p)
                                            <option value="{{ $p->id }}" :selected="post.id === {{ $p->id }}">
                                                [{{ $p->category }}] {{ Str::limit($p->title, 55) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Tombol Cepat Geser Kiri / Kanan -->
                            <div class="pt-1 flex items-center gap-2">
                                <button type="button" 
                                        @click="movePost(index, index - 1)" 
                                        :disabled="index === 0"
                                        title="Pindahkan satu posisi ke kiri"
                                        class="flex-1 py-1.5 px-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-teal-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-teal-300 text-slate-700 dark:text-slate-200 hover:text-[#007b83] font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                    <span>&larr; Kiri</span>
                                </button>
                                <button type="button" 
                                        @click="movePost(index, index + 1)" 
                                        :disabled="index === orderedPosts.length - 1"
                                        title="Pindahkan satu posisi ke kanan"
                                        class="flex-1 py-1.5 px-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-teal-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-teal-300 text-slate-700 dark:text-slate-200 hover:text-[#007b83] font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                    <span>Kanan &rarr;</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- BAGIAN B: TAB EDUKASI KESEHATAN (4 SLOT) -->
            <div class="space-y-3 pt-4 border-t border-slate-200 dark:border-slate-800">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-white flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                        <span>Tab Edukasi Kesehatan di Beranda</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200" x-text="orderedEdukasi.length + ' Slot'"></span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <template x-for="(edukasi, index) in orderedEdukasi" :key="edukasi.slotId">
                        <div draggable="true"
                             @dragstart="onEdukasiDragStart($event, index)"
                             @dragover.prevent="onEdukasiDragOver($event, index)"
                             @dragleave="onEdukasiDragLeave(index)"
                             @drop.prevent="onEdukasiDrop($event, index)"
                             @dragend="onEdukasiDragEnd()"
                             class="bg-white dark:bg-slate-900 rounded-2xl p-3 border transition-all duration-200 select-none flex flex-col justify-between space-y-2.5 cursor-grab active:cursor-grabbing hover:shadow-md group relative"
                             :class="{
                                'opacity-40 border-indigo-500 border-dashed scale-95': draggedEdukasiIndex === index,
                                'border-indigo-500 ring-2 ring-indigo-500/40 shadow-lg -translate-y-1': dragOverEdukasiIndex === index,
                                'border-slate-200 dark:border-slate-800': draggedEdukasiIndex !== index && dragOverEdukasiIndex !== index
                             }">
                            
                            <!-- Hidden Form Input dikirim berurutan saat Submit -->
                            <input type="hidden" name="featured_edukasi[]" :value="edukasi.id">

                            <div>
                                <!-- Header Kartu -->
                                <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800 mb-2.5">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-2xs"
                                              x-text="index + 1"></span>
                                        <span class="text-xs font-bold text-slate-800 dark:text-white truncate"
                                              x-text="'Slot ' + (index + 1)">
                                        </span>
                                    </div>
                                    <span class="px-2 py-1 text-[10px] font-bold rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center gap-1 group-hover:bg-indigo-50 group-hover:text-indigo-700 transition shrink-0">
                                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 9h.01M8 15h.01M16 9h.01M16 15h.01" />
                                        </svg>
                                        <span>Geser</span>
                                    </span>
                                </div>

                                <!-- Pratinjau Tampilan Edukasi -->
                                <div class="bg-slate-50 dark:bg-slate-800/80 rounded-xl overflow-hidden border border-slate-200/80 dark:border-slate-700 mb-2.5">
                                    <div class="relative h-28 overflow-hidden bg-slate-200 dark:bg-slate-700">
                                        <img :src="edukasi.image" 
                                             :alt="edukasi.title"
                                             class="w-full h-full object-cover pointer-events-none transition-transform duration-300 group-hover:scale-105">
                                        <span class="absolute top-2 left-2 px-2 py-0.5 text-[9px] font-bold rounded-full bg-indigo-600 text-white shadow-xs"
                                              x-text="edukasi.category"></span>
                                    </div>
                                    <div class="p-3">
                                        <span class="text-[10px] text-slate-400 block mb-1" x-text="edukasi.date"></span>
                                        <h4 class="text-xs font-bold text-slate-900 dark:text-white line-clamp-2 leading-snug" 
                                            x-text="edukasi.title"></h4>
                                    </div>
                                </div>

                                <!-- Selector Dropdown untuk Mengganti Edukasi -->
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
                                        Ganti Artikel Edukasi:
                                    </label>
                                    <select @change="replaceEdukasi(index, $event.target.value)"
                                            class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-[11px] font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-600 focus:bg-white transition">
                                        @foreach($edukasiPosts as $ep)
                                            <option value="{{ $ep->id }}" :selected="edukasi.id === {{ $ep->id }}">
                                                [{{ $ep->category }}] {{ Str::limit($ep->title, 55) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Tombol Cepat Geser Kiri / Kanan -->
                            <div class="pt-1 flex items-center gap-2">
                                <button type="button" 
                                        @click="moveEdukasi(index, index - 1)" 
                                        :disabled="index === 0"
                                        title="Pindahkan satu posisi ke kiri"
                                        class="flex-1 py-1.5 px-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-indigo-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-indigo-300 text-slate-700 dark:text-slate-200 hover:text-indigo-700 font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                    <span>&larr; Kiri</span>
                                </button>
                                <button type="button" 
                                        @click="moveEdukasi(index, index + 1)" 
                                        :disabled="index === orderedEdukasi.length - 1"
                                        title="Pindahkan satu posisi ke kanan"
                                        class="flex-1 py-1.5 px-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-indigo-50 dark:bg-slate-800 dark:hover:bg-slate-700 hover:border-indigo-300 text-slate-700 dark:text-slate-200 hover:text-indigo-700 font-bold text-[11px] flex items-center justify-center gap-1 transition disabled:opacity-30 disabled:pointer-events-none cursor-pointer">
                                    <span>Kanan &rarr;</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Sticky Save Action Bar at the Bottom -->
        <div class="mt-6 bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
            <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Perubahan langsung diterapkan di beranda publik.</span>
            </div>
            
            <button type="submit" 
                    class="px-5 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-xs shadow-xs transition cursor-pointer flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>Simpan Perubahan</span>
            </button>
        </div>

    </form>
</div>
</x-layouts.admin>
