<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 space-y-2 text-center">
        <p class="text-sm font-medium uppercase tracking-[0.24em] text-emerald-600">Admin Toko</p>
        <h1 class="text-2xl font-semibold text-slate-900">Masuk ke panel operasional</h1>
        <p class="text-sm text-slate-500">Gunakan nomor WhatsApp internal toko dan password Anda.</p>
    </div>

    <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="phone" value="Nomor WhatsApp" />
            <x-text-input id="phone" class="mt-1 block w-full" type="text" name="phone" :value="old('phone')" required autofocus autocomplete="username" inputmode="numeric" placeholder="08xxxxxxxxxx" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                <span>Ingat saya</span>
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="flex w-full justify-center bg-emerald-600 py-3 text-sm font-semibold hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-700">
                Masuk Admin
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
