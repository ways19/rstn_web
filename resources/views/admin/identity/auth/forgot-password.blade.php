<x-layouts.guest title="Atur Ulang Kata Sandi — RSUD R.A.A. Tjokronegoro">
    <div class="max-w-md w-full space-y-4">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Atur Ulang Kata Sandi</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Masukkan email akun administrator untuk menerima tautan pengaturan ulang.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            @if(session('status'))
                <p class="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-200">{{ session('status') }}</p>
            @endif
            @if($errors->any())
                <p class="mb-4 rounded-md bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:bg-rose-950/40 dark:text-rose-200">{{ $errors->first() }}</p>
            @endif
            <form method="POST" action="{{ route('admin.password.email') }}" class="space-y-4">
                @csrf
                <label for="email" class="block text-sm font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 dark:border-slate-700 dark:bg-slate-800">
                <button class="w-full rounded-xl bg-[#3b7ddd] py-3 font-bold text-white" type="submit">Kirim tautan</button>
            </form>
            <p class="mt-4 text-center"><a href="{{ route('admin.login') }}" class="text-sm text-[#3b7ddd] hover:underline">Kembali ke login</a></p>
        </div>
    </div>
</x-layouts.guest>
