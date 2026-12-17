<x-layouts.guest title="Kode Pemulihan — RSUD R.A.A. Tjokronegoro">
    <div class="max-w-md w-full space-y-4">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Simpan Kode Pemulihan</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Kode ini ditampilkan sekali. Simpan di tempat aman dan gunakan satu kode jika aplikasi autentikator tidak tersedia.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <ul class="grid grid-cols-2 gap-3 font-mono text-sm">
                @foreach($recoveryCodes as $code)
                    <li class="rounded bg-slate-100 p-2 text-center dark:bg-slate-800">{{ $code }}</li>
                @endforeach
            </ul>
            <form method="POST" action="{{ route('admin.two-factor.recovery-codes.dismiss') }}" class="mt-6">
                @csrf
                <button class="w-full rounded-xl bg-[#3b7ddd] py-3 font-bold text-white" type="submit">Saya sudah menyimpan kode</button>
            </form>
        </div>
    </div>
</x-layouts.guest>
