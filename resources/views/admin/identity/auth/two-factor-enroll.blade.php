<x-layouts.guest title="Siapkan Autentikasi Dua Faktor — RSUD R.A.A. Tjokronegoro">
    <div class="max-w-lg w-full space-y-4">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Siapkan Autentikasi Dua Faktor</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Tambahkan akun ini ke aplikasi autentikator menggunakan kunci berikut.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="mb-2 text-sm font-semibold">Akun</p>
            <p class="mb-5 break-all text-sm">{{ $user->email }}</p>
            <p class="mb-2 text-sm font-semibold">Kunci rahasia</p>
            <code class="mb-5 block break-all rounded-lg bg-slate-100 p-3 font-mono text-sm dark:bg-slate-800">{{ $user->totp_secret }}</code>
            <p class="mb-5 text-xs text-slate-500">Atau masukkan URI berikut secara manual di aplikasi autentikator. Jangan bagikan kunci ini.</p>
            <textarea readonly rows="3" class="mb-6 w-full break-all rounded-lg border border-slate-300 bg-slate-50 p-3 text-xs dark:border-slate-700 dark:bg-slate-800">{{ $provisioningUri }}</textarea>

            @if($errors->any())
                <div class="mb-4 rounded-md bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:bg-rose-950/40 dark:text-rose-200">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('admin.two-factor.confirm') }}" class="space-y-4">
                @csrf
                <label for="code" class="block text-sm font-semibold">Masukkan kode 6 digit untuk mengonfirmasi</label>
                <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 font-mono text-lg tracking-widest dark:border-slate-700 dark:bg-slate-800">
                <button class="w-full rounded-xl bg-[#3b7ddd] py-3 font-bold text-white" type="submit">Aktifkan dan lanjutkan</button>
            </form>
            <form method="POST" action="{{ route('admin.two-factor.cancel') }}" class="mt-4 text-center">
                @csrf
                <button type="submit" class="text-sm text-slate-500 hover:underline">Batalkan dan kembali ke login</button>
            </form>
        </div>
    </div>
</x-layouts.guest>
