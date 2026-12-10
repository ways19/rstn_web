<x-layouts.admin title="Pengelolaan Menu Navigasi">
    <div class="space-y-6" x-data="{
        showCreateModal: {{ $errors->any() && !old('_method') ? 'true' : 'false' }},
        showEditModal: {{ $errors->any() && old('_method') === 'PUT' ? 'true' : 'false' }},
        currentLocation: '{{ $location }}',
        createForm: {
            location: '{{ old('location', $location) }}',
            parent_id: '{{ old('parent_id', '') }}',
            title: '{{ addslashes(old('title', '')) }}',
            route_name: '{{ addslashes(old('route_name', '')) }}',
            url: '{{ addslashes(old('url', '')) }}',
            icon: '{{ addslashes(old('icon', '')) }}',
            target: '{{ old('target', '_self') }}',
            permission_name: '{{ old('permission_name', '') }}',
            order: {{ (int) old('order', 1) }},
            is_active: '{{ old('is_active', '1') }}'
        },
        editForm: {
            id: {{ (int) old('id', 0) }},
            location: '{{ old('location', $location) }}',
            parent_id: '{{ old('parent_id', '') }}',
            title: '{{ addslashes(old('title', '')) }}',
            route_name: '{{ addslashes(old('route_name', '')) }}',
            url: '{{ addslashes(old('url', '')) }}',
            icon: '{{ addslashes(old('icon', '')) }}',
            target: '{{ old('target', '_self') }}',
            permission_name: '{{ old('permission_name', '') }}',
            order: {{ (int) old('order', 1) }},
            is_active: '{{ old('is_active', '1') }}',
            action: '{{ old('id') ? route('admin.menus.update', old('id')) : '' }}'
        },
        parentsData: {
            public: @js($publicParentsList),
            admin: @js($adminParentsList)
        },
        openCreateModal(loc) {
            const activeLoc = loc || this.currentLocation;
            this.createForm.location = activeLoc;
            this.createForm.parent_id = '';
            this.createForm.title = '';
            this.createForm.route_name = '';
            this.createForm.url = '';
            this.createForm.icon = '';
            this.createForm.target = '_self';
            this.createForm.permission_name = '';
            this.createForm.order = 1;
            this.createForm.is_active = '1';
            this.showCreateModal = true;
        },
        openEditModal(menu) {
            this.editForm = {
                id: menu.id,
                location: menu.location,
                parent_id: menu.parent_id !== null ? menu.parent_id : '',
                title: menu.title,
                route_name: menu.route_name || '',
                url: menu.url || '',
                icon: menu.icon || '',
                target: menu.target || '_self',
                permission_name: menu.permission_name || '',
                order: menu.order,
                is_active: menu.is_active ? '1' : '0',
                action: '{{ url('admin/menus') }}/' + menu.id
            };
            this.showEditModal = true;
        }
    }">

        <!-- Header & Location Switch Tabs -->
        <div
            class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <div class="flex items-center space-x-2 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl">
                <a href="{{ route('admin.menus.index', ['location' => 'public', 'search' => $search, 'per_page' => $perPage]) }}"
                    class="px-5 py-2.5 rounded-lg text-sm font-bold transition flex items-center space-x-2 {{ $location === 'public' ? 'bg-white dark:bg-slate-900 text-[#3b7ddd] shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
                        </path>
                    </svg>
                    <span>Menu Web Publik</span>
                    <span
                        class="px-2 py-0.5 rounded-full text-xs font-bold {{ $location === 'public' ? 'bg-blue-50 dark:bg-blue-950 text-[#3b7ddd]' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300' }}">
                        {{ $stats['total_public'] }}
                    </span>
                </a>

                <a href="{{ route('admin.menus.index', ['location' => 'admin', 'search' => $search, 'per_page' => $perPage]) }}"
                    class="px-5 py-2.5 rounded-lg text-sm font-bold transition flex items-center space-x-2 {{ $location === 'admin' ? 'bg-white dark:bg-slate-900 text-[#3b7ddd] shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h7"></path>
                    </svg>
                    <span>Menu Sidebar Admin</span>
                    <span
                        class="px-2 py-0.5 rounded-full text-xs font-bold {{ $location === 'admin' ? 'bg-blue-50 dark:bg-blue-950 text-[#3b7ddd]' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300' }}">
                        {{ $stats['total_admin'] }}
                    </span>
                </a>
            </div>

            <!-- Tombol Tambah Menu (Modal Trigger) -->
            <button type="button" @click="openCreateModal('{{ $location }}')"
                class="inline-flex items-center space-x-2 px-5 py-2.5 bg-[#3b7ddd] hover:bg-[#2b65b6] text-white text-sm font-bold rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Menu {{ ucfirst($location) }}</span>
            </button>
        </div>

        <!-- Search, Rows Per Page, and Active Filters Bar -->
        <div
            class="bg-white dark:bg-slate-900 p-4 sm:p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">

            <!-- Search Input Form -->
            <form action="{{ route('admin.menus.index') }}" method="GET"
                class="flex flex-1 items-center gap-2 max-w-lg">
                <input type="hidden" name="location" value="{{ $location }}">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari judul menu, route, url, permission..."
                        class="w-full pl-10 pr-9 py-2 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                    @if ($search)
                        <a href="{{ route('admin.menus.index', ['location' => $location, 'per_page' => $perPage]) }}"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-rose-500"
                            title="Hapus pencarian">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </a>
                    @endif
                </div>
                <button type="submit"
                    class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs sm:text-sm font-semibold rounded-xl transition">
                    Cari
                </button>
            </form>

            <!-- Rows Per Page Selector Form -->
            <div class="flex items-center space-x-3 shrink-0 self-end md:self-auto">
                <form action="{{ route('admin.menus.index') }}" method="GET" class="flex items-center space-x-2">
                    <input type="hidden" name="location" value="{{ $location }}">
                    @if ($search)
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif
                    <label for="per_page_select"
                        class="text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Tampilkan:</label>
                    <select id="per_page_select" name="per_page" onchange="this.form.submit()"
                        class="px-3 py-1.5 text-xs font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                        <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5 baris</option>
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 baris</option>
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 baris</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 baris</option>
                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 baris</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Table of Menus -->
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800 text-left text-sm">
                    <thead
                        class="bg-slate-50 dark:bg-slate-800/60 font-bold uppercase text-xs text-slate-500 dark:text-slate-400 tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Hierarki & Label Menu</th>
                            <th class="px-6 py-4">Induk Menu</th>
                            <th class="px-6 py-4">Tujuan Tautan / Route</th>
                            @if ($location === 'admin')
                                <th class="px-6 py-4">Wewenang / Hak Akses</th>
                            @else
                                <th class="px-6 py-4">Target Tab</th>
                            @endif
                            <th class="px-6 py-4 text-center">Urutan</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($menus as $menu)
                            <tr
                                class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition {{ $menu->parent_id ? 'bg-slate-50/20 dark:bg-slate-900' : 'bg-slate-50/50 dark:bg-slate-800/20 font-semibold' }}">
                                <!-- Hierarki & Label Menu -->
                                <td class="px-6 py-4 {{ $menu->parent_id ? 'pl-10' : '' }}">
                                    <div class="flex items-center space-x-2.5">
                                        @if ($menu->parent_id)
                                            <span class="text-slate-400 font-mono text-xs">└─</span>
                                            <span class="w-2 h-2 rounded-full bg-teal-500 shrink-0"></span>
                                            <span
                                                class="text-slate-800 dark:text-slate-200 font-semibold text-xs sm:text-sm">{{ $menu->title }}</span>
                                        @else
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#3b7ddd] shrink-0"></span>
                                            <span
                                                class="text-slate-900 dark:text-white font-extrabold text-sm sm:text-base">{{ $menu->title }}</span>
                                            @if ($menu->children && $menu->children->count() > 0)
                                                <span
                                                    class="text-[11px] px-2 py-0.5 rounded-full bg-blue-50 dark:bg-blue-950 text-[#3b7ddd] font-bold">
                                                    {{ $menu->children->count() }} submenu
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </td>

                                <!-- Induk Menu Column -->
                                <td class="px-6 py-4">
                                    @if ($menu->parent_id && $menu->parent)
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700">
                                            <span class="text-slate-400 mr-1 text-[11px]">Induk:</span>
                                            <strong
                                                class="font-bold text-slate-800 dark:text-white truncate max-w-[150px]"
                                                title="{{ $menu->parent->title }}">{{ $menu->parent->title }}</strong>
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 dark:bg-blue-950 text-[#3b7ddd] border border-blue-100 dark:border-blue-900">
                                            Menu Utama (Root)
                                        </span>
                                    @endif
                                </td>

                                <!-- Route / URL -->
                                <td class="px-6 py-4 font-mono text-xs text-slate-600 dark:text-slate-300">
                                    @if ($menu->route_name)
                                        <span
                                            class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-[#3b7ddd] font-bold font-mono">
                                            {{ $menu->route_name }}
                                        </span>
                                    @elseif($menu->url)
                                        <span class="text-slate-500 dark:text-slate-400">
                                            {{ $menu->url }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 italic"># (Tanpa Link)</span>
                                    @endif
                                </td>

                                <!-- Target / Permission -->
                                @if ($location === 'admin')
                                    <td class="px-6 py-4">
                                        @if ($menu->permission_name)
                                            <span
                                                class="px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-50 dark:bg-purple-950 text-purple-700 dark:text-purple-300 border border-purple-100 dark:border-purple-900 font-mono">
                                                {{ $menu->permission_name }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Bebas Akses (Semua Staf)</span>
                                        @endif
                                    </td>
                                @else
                                    <td class="px-6 py-4 text-xs font-mono text-slate-500 dark:text-slate-400">
                                        <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-medium">
                                            {{ $menu->target }}
                                        </span>
                                    </td>
                                @endif

                                <!-- Urutan -->
                                <td class="px-6 py-4 text-center font-bold text-slate-700 dark:text-slate-300">
                                    <span
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-xs font-bold">
                                        {{ $menu->order }}
                                    </span>
                                </td>

                                <!-- Status Toggle -->
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('admin.menus.toggle', $menu) }}" method="POST"
                                        class="inline-block">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase transition {{ $menu->is_active ? 'bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-200' : 'bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 hover:bg-rose-200' }}"
                                            title="Klik untuk ubah status aktif/non-aktif">
                                            @if ($menu->is_active)
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                <span>Aktif</span>
                                            @else
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                                <span>Non-Aktif</span>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <<<<<<< HEAD <!-- Aksi (Modal Edit & Delete dengan Icon) -->
                                    <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                                        <button type="button" @click="openEditModal(@js($menu))"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-blue-50 hover:bg-blue-100 dark:bg-slate-800 dark:hover:bg-blue-950/60 text-[#3b7ddd] hover:text-[#2b65b6] transition shadow-xs"
                                            title="Ubah Menu: {{ $menu->title }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST"
                                            class="inline-block"
                                            onsubmit="return confirm('Hapus menu {{ $menu->title }} beserta seluruh sub-menunya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-rose-50 hover:bg-rose-100 dark:bg-slate-800 dark:hover:bg-rose-950/60 text-rose-500 hover:text-rose-700 transition shadow-xs"
                                                title="Hapus Menu: {{ $menu->title }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                            </tr>
                            =======
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.menus.edit', $m1) }}"
                                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition">Edit</a>
                                    <form action="{{ route('admin.menus.destroy', $m1) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Hapus menu {{ $m1->title }} beserta seluruh sub-menunya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white text-xs font-bold shadow-2xs transition cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                            </tr>

                            <!-- LEVEL 2 CHILDREN -->
                            @foreach ($m1->children as $m2)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-6 py-3.5 pl-12">
                                        <div class="flex items-center space-x-2.5">
                                            <span class="text-slate-400 font-mono text-xs">└─</span>
                                            <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                            <span
                                                class="text-slate-800 font-semibold text-sm">{{ $m2->title }}</span>
                                            @if ($m2->children->count() > 0)
                                                <span
                                                    class="text-[11px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 font-bold">
                                                    {{ $m2->children->count() }} sub
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5 font-mono text-xs text-slate-500">
                                        {{ $m2->route_name ?? ($m2->url ?? '#') }}
                                    </td>
                                    @if ($location === 'admin')
                                        <td class="px-6 py-3.5">
                                            @if ($m2->permission_name)
                                                <span
                                                    class="px-2 py-0.5 rounded text-[11px] font-semibold bg-purple-50 text-purple-700 border border-purple-100 font-mono">
                                                    {{ $m2->permission_name }}
                                                </span>
                                            @else
                                                <span class="text-xs text-slate-400 italic">—</span>
                                            @endif
                                        </td>
                                    @else
                                        <td class="px-6 py-3.5 text-xs font-mono text-slate-500">
                                            {{ $m2->target }}
                                        </td>
                                    @endif
                                    <td class="px-6 py-3.5 text-center text-xs text-slate-600">
                                        {{ $m2->order }}
                                    </td>
                                    <td class="px-6 py-3.5 text-center">
                                        <form action="{{ route('admin.menus.toggle', $m2) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            <button type="submit"
                                                class="px-2 py-0.5 rounded-full text-[11px] font-bold uppercase transition {{ $m2->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                                                {{ $m2->is_active ? 'Aktif' : 'Mati' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-3.5 text-right whitespace-nowrap text-xs">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.menus.edit', $m2) }}"
                                                class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition">Edit</a>
                                            <form action="{{ route('admin.menus.destroy', $m2) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Hapus submenu {{ $m2->title }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white text-xs font-bold shadow-2xs transition cursor-pointer">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- LEVEL 3 CHILDREN -->
                                @foreach ($m2->children as $m3)
                                    <tr class="hover:bg-slate-50/70 transition bg-slate-50/20">
                                        <td class="px-6 py-3 pl-20">
                                            <div class="flex items-center space-x-2">
                                                <span class="text-slate-400 font-mono text-xs">├──</span>
                                                <span
                                                    class="text-slate-600 text-xs md:text-sm font-medium">{{ $m3->title }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-3 font-mono text-[11px] text-slate-400">
                                            {{ $m3->route_name ?? ($m3->url ?? '#') }}
                                        </td>
                                        @if ($location === 'admin')
                                            <td class="px-6 py-3">
                                                @if ($m3->permission_name)
                                                    <span
                                                        class="px-2 py-0.5 rounded text-[10px] font-semibold bg-purple-50 text-purple-700 border border-purple-100 font-mono">
                                                        {{ $m3->permission_name }}
                                                    </span>
                                                @else
                                                    <span class="text-xs text-slate-400 italic">—</span>
                                                @endif
                                            </td>
                                        @else
                                            <td class="px-6 py-3 text-xs font-mono text-slate-400">
                                                {{ $m3->target }}
                                            </td>
                                        @endif
                                        <td class="px-6 py-3 text-center text-xs text-slate-500">
                                            {{ $m3->order }}
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <form action="{{ route('admin.menus.toggle', $m3) }}" method="POST"
                                                class="inline-block">
                                                @csrf
                                                <button type="submit"
                                                    class="px-2 py-0.5 rounded text-[10px] font-bold uppercase transition {{ $m3->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                                                    {{ $m3->is_active ? 'Aktif' : 'Mati' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="px-6 py-3 text-right whitespace-nowrap text-xs">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                <a href="{{ route('admin.menus.edit', $m3) }}"
                                                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition">Edit</a>
                                                <form action="{{ route('admin.menus.destroy', $m3) }}" method="POST"
                                                    class="inline-block"
                                                    onsubmit="return confirm('Hapus menu {{ $m3->title }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white text-xs font-bold shadow-2xs transition cursor-pointer">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                            >>>>>>> ddf58804377bb5de7a5973c331dc6ca1479658ec
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    <div class="max-w-xs mx-auto space-y-2">
                                        <svg class="w-10 h-10 mx-auto text-slate-300 dark:text-slate-600"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 6h16M4 12h16M4 18h7"></path>
                                        </svg>
                                        <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">Tidak ada
                                            menu ditemukan</p>
                                        <p class="text-xs text-slate-400">
                                            @if ($search)
                                                Tidak ditemukan menu dengan kata kunci "{{ $search }}". Coba
                                                reset pencarian Anda.
                                            @else
                                                Belum ada menu yang terdaftar untuk lokasi {{ ucfirst($location) }}.
                                            @endif
                                        </p>
                                        @if ($search)
                                            <a href="{{ route('admin.menus.index', ['location' => $location, 'per_page' => $perPage]) }}"
                                                class="inline-block mt-2 px-3 py-1.5 text-xs font-bold text-[#3b7ddd] bg-blue-50 dark:bg-blue-950 rounded-xl hover:bg-blue-100 transition">
                                                Reset Pencarian
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination & Summary Footer -->
            <div
                class="px-6 py-4 bg-slate-50/70 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-slate-500 dark:text-slate-400">
                    Menampilkan <span
                        class="font-bold text-slate-700 dark:text-slate-200">{{ $menus->firstItem() ?? 0 }}</span>
                    sampai <span
                        class="font-bold text-slate-700 dark:text-slate-200">{{ $menus->lastItem() ?? 0 }}</span> dari
                    <span class="font-bold text-slate-700 dark:text-slate-200">{{ $menus->total() }}</span> menu
                </div>
                <div>
                    {{ $menus->links() }}
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MODAL 1: TAMBAH MENU BARU                  -->
        <!-- ========================================== -->
        <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title-create" role="dialog" aria-modal="true"
            @keydown.escape.window="showCreateModal = false">

            <!-- Backdrop with Blur -->
            <div x-show="showCreateModal" x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"
                @click="showCreateModal = false"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="showCreateModal" x-transition:enter="ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-2xl">

                    <!-- Modal Header -->
                    <div
                        class="px-6 py-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/40">
                        <div class="flex items-center space-x-3">
                            <div
                                class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-950/50 text-[#3b7ddd] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-800 dark:text-white"
                                    id="modal-title-create">Tambah Menu Navigasi Baru</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Atur lokasi, hierarki induk,
                                    route tujuan, dan hak akses menu.</p>
                            </div>
                        </div>
                        <button type="button" @click="showCreateModal = false"
                            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Body Form -->
                    <form action="{{ route('admin.menus.store') }}" method="POST"
                        class="p-6 sm:p-7 space-y-4 max-h-[calc(100vh-14rem)] overflow-y-auto">
                        @csrf

                        <!-- Lokasi Menu -->
                        <div>
                            <label
                                class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Lokasi
                                Menu <span class="text-rose-500">*</span></label>
                            <select name="location" x-model="createForm.location" required
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                <option value="public">Web Publik (Header / Navbar Pengunjung)</option>
                                <option value="admin">Sidebar Admin (Panel Petugas SIMRS)</option>
                            </select>
                        </div>

                        <!-- Parent Menu (Hierarki) -->
                        <div>
                            <label
                                class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Induk
                                Menu (Parent)</label>
                            <select name="parent_id" x-model="createForm.parent_id"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                <option value="">— Menu Utama (Level 1 / Tanpa Induk) —</option>
                                <template
                                    x-for="p in (createForm.location === 'admin' ? parentsData.admin : parentsData.public)"
                                    :key="p.id">
                                    <option :value="p.id" x-text="p.title"></option>
                                </template>
                            </select>
                            <span class="text-[11px] text-slate-400 mt-1 block">Biarkan kosong jika ingin dijadikan
                                menu utama teratas.</span>
                        </div>

                        <!-- Judul Menu -->
                        <div>
                            <label
                                class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Judul
                                / Label Menu <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" x-model="createForm.title" required
                                placeholder="Contoh: Jadwal Praktik Dokter"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                        </div>

                        <!-- Route Name or URL -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Nama
                                    Route Internal</label>
                                <input type="text" name="route_name" x-model="createForm.route_name"
                                    placeholder="Contoh: admin.doctors.index"
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition font-mono">
                                <span class="text-[11px] text-slate-400 mt-1 block">Prioritas utama jika diisi.</span>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Custom
                                    URL / Path</label>
                                <input type="text" name="url" x-model="createForm.url"
                                    placeholder="Contoh: /tentang-kami atau https://..."
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                <span class="text-[11px] text-slate-400 mt-1 block">Digunakan jika route internal
                                    kosong.</span>
                            </div>
                        </div>

                        <!-- Target Tab & Permission -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Target
                                    Buka Halaman <span class="text-rose-500">*</span></label>
                                <select name="target" x-model="createForm.target" required
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                    <option value="_self">Tab Yang Sama (_self)</option>
                                    <option value="_blank">Tab Baru (_blank - Link Luar/File)</option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Hak
                                    Akses Wajib (Admin)</label>
                                <select name="permission_name" x-model="createForm.permission_name"
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition font-mono">
                                    <option value="">— Bebas Akses (Semua Staf) —</option>
                                    @foreach ($permissions as $perm)
                                        <option value="{{ $perm->name }}">{{ $perm->name }}
                                            ({{ $perm->label }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Urutan & Status -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Urutan
                                    Tampil (Order) <span class="text-rose-500">*</span></label>
                                <input type="number" name="order" x-model="createForm.order" required
                                    min="1"
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Status
                                    Menu <span class="text-rose-500">*</span></label>
                                <select name="is_active" x-model="createForm.is_active" required
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                    <option value="1">Aktif (Ditampilkan)</option>
                                    <option value="0">Non-Aktif (Disembunyikan)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Footer Buttons -->
                        <div
                            class="pt-5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end space-x-3">
                            <button type="button" @click="showCreateModal = false"
                                class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs sm:text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-2.5 rounded-xl bg-[#3b7ddd] hover:bg-[#2b65b6] text-xs sm:text-sm font-semibold text-white shadow-sm transition">
                                Simpan Menu Baru
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MODAL 2: UBAH MENU (EDIT)                  -->
        <!-- ========================================== -->
        <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title-edit" role="dialog" aria-modal="true"
            @keydown.escape.window="showEditModal = false">

            <!-- Backdrop with Blur -->
            <div x-show="showEditModal" x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"
                @click="showEditModal = false"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="showEditModal" x-transition:enter="ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-2xl">

                    <!-- Modal Header -->
                    <div
                        class="px-6 py-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/40">
                        <div class="flex items-center space-x-3">
                            <div
                                class="w-10 h-10 rounded-2xl bg-teal-50 dark:bg-teal-950/50 text-teal-600 dark:text-teal-400 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-800 dark:text-white" id="modal-title-edit">
                                    Ubah Menu: <span class="text-[#3b7ddd]" x-text="editForm.title"></span>
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Sesuaikan properti menu dan
                                    simpan perubahan.</p>
                            </div>
                        </div>
                        <button type="button" @click="showEditModal = false"
                            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Body Form -->
                    <form :action="editForm.action" method="POST"
                        class="p-6 sm:p-7 space-y-4 max-h-[calc(100vh-14rem)] overflow-y-auto">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" :value="editForm.id">

                        <!-- Lokasi Menu -->
                        <div>
                            <label
                                class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Lokasi
                                Menu <span class="text-rose-500">*</span></label>
                            <select name="location" x-model="editForm.location" required
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                <option value="public">Web Publik (Header / Navbar Pengunjung)</option>
                                <option value="admin">Sidebar Admin (Panel Petugas SIMRS)</option>
                            </select>
                        </div>

                        <!-- Parent Menu (Hierarki) -->
                        <div>
                            <label
                                class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Induk
                                Menu (Parent)</label>
                            <select name="parent_id" x-model="editForm.parent_id"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                <option value="">— Menu Utama (Level 1 / Tanpa Induk) —</option>
                                <template
                                    x-for="p in (editForm.location === 'admin' ? parentsData.admin : parentsData.public).filter(item => item.id !== editForm.id && item.parent_id !== editForm.id)"
                                    :key="p.id">
                                    <option :value="p.id" x-text="p.title"></option>
                                </template>
                            </select>
                        </div>

                        <!-- Judul Menu -->
                        <div>
                            <label
                                class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Judul
                                / Label Menu <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" x-model="editForm.title" required
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                        </div>

                        <!-- Route Name or URL -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Nama
                                    Route Internal</label>
                                <input type="text" name="route_name" x-model="editForm.route_name"
                                    placeholder="Contoh: admin.doctors.index"
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition font-mono">
                                <span class="text-[11px] text-slate-400 mt-1 block">Prioritas utama jika diisi.</span>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Custom
                                    URL / Path</label>
                                <input type="text" name="url" x-model="editForm.url"
                                    placeholder="Contoh: /tentang-kami atau https://..."
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                <span class="text-[11px] text-slate-400 mt-1 block">Digunakan jika route internal
                                    kosong.</span>
                            </div>
                        </div>

                        <!-- Target Tab & Permission -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Target
                                    Buka Halaman <span class="text-rose-500">*</span></label>
                                <select name="target" x-model="editForm.target" required
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                    <option value="_self">Tab Yang Sama (_self)</option>
                                    <option value="_blank">Tab Baru (_blank - Link Luar/File)</option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Hak
                                    Akses Wajib (Admin)</label>
                                <select name="permission_name" x-model="editForm.permission_name"
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition font-mono">
                                    <option value="">— Bebas Akses (Semua Staf) —</option>
                                    @foreach ($permissions as $perm)
                                        <option value="{{ $perm->name }}">{{ $perm->name }}
                                            ({{ $perm->label }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Urutan & Status -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Urutan
                                    Tampil (Order) <span class="text-rose-500">*</span></label>
                                <input type="number" name="order" x-model="editForm.order" required
                                    min="1"
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Status
                                    Menu <span class="text-rose-500">*</span></label>
                                <select name="is_active" x-model="editForm.is_active" required
                                    class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#3b7ddd]/20 focus:border-[#3b7ddd] transition">
                                    <option value="1">Aktif (Ditampilkan)</option>
                                    <option value="0">Non-Aktif (Disembunyikan)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Footer Buttons -->
                        <div
                            class="pt-5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end space-x-3">
                            <button type="button" @click="showEditModal = false"
                                class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs sm:text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-2.5 rounded-xl bg-[#3b7ddd] hover:bg-[#2b65b6] text-xs sm:text-sm font-semibold text-white shadow-sm transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-layouts.admin>
