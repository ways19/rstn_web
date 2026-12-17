<x-layouts.guest title="Buat Kata Sandi Baru — RSUD R.A.A. Tjokronegoro">
    <div class="max-w-md w-full space-y-4">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Buat Kata Sandi Baru</h1>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            @if($errors->any())
                <p class="mb-4 rounded-md bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:bg-rose-950/40 dark:text-rose-200">{{ $errors->first() }}</p>
            @endif
            <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <label for="email" class="block text-sm font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 dark:border-slate-700 dark:bg-slate-800">
                <label for="password" class="block text-sm font-semibold">Kata sandi baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 dark:border-slate-700 dark:bg-slate-800">
                <label for="password_confirmation" class="block text-sm font-semibold">Ulangi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 dark:border-slate-700 dark:bg-slate-800">
                <button class="w-full rounded-xl bg-[#3b7ddd] py-3 font-bold text-white" type="submit">Simpan kata sandi</button>
            </form>
        </div>
    </div>
</x-layouts.guest>
