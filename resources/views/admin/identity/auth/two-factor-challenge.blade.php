<x-layouts.guest title="Verifikasi Dua Faktor — RSUD R.A.A. Tjokronegoro">
    <div class="max-w-md w-full space-y-4">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Verifikasi Dua Faktor</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Masukkan kode dari aplikasi autentikator atau salah satu kode pemulihan.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            @if($errors->any())
                <div class="mb-4 rounded-md bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:bg-rose-950/40 dark:text-rose-200">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('admin.two-factor.verify') }}" class="space-y-4">
                @csrf
                <label for="code" class="block text-sm font-semibold">Kode autentikasi</label>
                <input id="code" name="code" type="text" inputmode="text" autocomplete="one-time-code" required autofocus
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 font-mono text-lg tracking-widest dark:border-slate-700 dark:bg-slate-800"
                       aria-describedby="code-help">
                <p id="code-help" class="text-xs text-slate-500">Kode pemulihan hanya dapat digunakan satu kali.</p>
                <button class="w-full rounded-xl bg-[#3b7ddd] py-3 font-bold text-white" type="submit">Verifikasi</button>
            </form>
            <form method="POST" action="{{ route('admin.two-factor.cancel') }}" class="mt-4 text-center">
                @csrf
                <button type="submit" class="text-sm text-slate-500 hover:underline">Batalkan dan kembali ke login</button>
            </form>
        </div>
    </div>
</x-layouts.guest>
