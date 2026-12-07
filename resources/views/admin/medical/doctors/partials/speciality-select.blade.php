@php
    $currentValue = old('speciality', $value ?? '');
    $optionList = collect($specialities ?? []);
    if ($currentValue !== '' && ! $optionList->contains(fn ($o) => mb_strtolower($o) === mb_strtolower($currentValue))) {
        $optionList = $optionList->push($currentValue)->values();
    }
@endphp
<div x-data="{
        options: @js($optionList->values()),
        value: @js($currentValue),
        last: @js($currentValue),
        adding: false,
        newName: '',
        error: '',
        saving: false,
        onChange() {
            if (this.value === '__new__') {
                this.value = this.last;
                this.adding = true;
                this.$nextTick(() => this.$refs.newInput.focus());
            } else {
                this.last = this.value;
            }
        },
        async saveNew() {
            const name = this.newName.trim();
            if (!name) { this.error = 'Nama spesialisasi wajib diisi.'; return; }
            this.saving = true; this.error = '';
            try {
                const res = await fetch('{{ route('admin.specialities.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ name })
                });
                if (!res.ok) throw new Error();
                const data = await res.json();
                if (!this.options.some(o => o.toLowerCase() === data.name.toLowerCase())) {
                    this.options.push(data.name);
                    this.options.sort((a, b) => a.localeCompare(b));
                }
                this.value = this.options.find(o => o.toLowerCase() === data.name.toLowerCase());
                this.last = this.value;
                this.adding = false; this.newName = '';
            } catch (e) {
                this.error = 'Gagal menyimpan, coba lagi.';
            } finally {
                this.saving = false;
            }
        }
    }">
    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
        Spesialisasi <span class="text-rose-600">*</span>
    </label>
    <select name="speciality" required x-model="value" @change="onChange()" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
        <option value="">Pilih spesialisasi</option>
        <template x-for="opt in options" :key="opt">
            <option :value="opt" x-text="opt" :selected="opt === value"></option>
        </template>
        <option value="__new__">+ Tambah spesialisasi baru</option>
    </select>

    <div x-show="adding" x-cloak class="mt-2 flex items-center gap-2">
        <input type="text" x-ref="newInput" x-model="newName" @keydown.enter.prevent="saveNew()" @keydown.escape="adding = false" placeholder="Nama spesialisasi baru" class="flex-1 min-w-0 px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
        <button type="button" @click="saveNew()" :disabled="saving" class="px-3 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold disabled:opacity-60">Simpan</button>
        <button type="button" @click="adding = false; error = ''" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">Batal</button>
    </div>
    <p x-show="error" x-cloak x-text="error" class="text-[11px] text-red-600 mt-1"></p>
    @error('speciality') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
</div>
