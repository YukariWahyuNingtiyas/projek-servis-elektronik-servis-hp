<x-guest-layout title="Daftar Akun Pelanggan — HidayahService">
    <div class="mb-5 flex flex-col gap-1">
        <h1 class="text-xl font-bold text-on-surface">Daftar Akun Pelanggan</h1>
        <p class="text-sm text-on-surface-variant">Lengkapi data diri untuk memantau progres servis HP Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold text-on-surface">Nama Lengkap</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">person</span>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Contoh: Dewi Lestari"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-on-surface">Email</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">mail</span>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="Masukkan email Anda"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="whatsapp" class="block text-xs font-semibold text-on-surface">Nomor WhatsApp</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">call</span>
                <input
                    id="whatsapp"
                    name="whatsapp"
                    type="tel"
                    value="{{ old('whatsapp') }}"
                    required
                    autocomplete="tel"
                    placeholder="08xxxxxxxxxx"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <x-input-error :messages="$errors->get('whatsapp')" class="mt-1.5" />
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="block text-xs font-semibold text-on-surface">Password</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">lock</span>
                <input
                    id="password"
                    name="password"
                    :type="show ? 'text' : 'password'"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-11 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
                <button
                    type="button"
                    @click="show = !show"
                    aria-label="Tampilkan atau sembunyikan password"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-on-surface-variant hover:text-primary"
                >
                    <span class="material-symbols-outlined text-lg" x-text="show ? 'visibility_off' : 'visibility'">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-on-surface">Konfirmasi Password</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">lock_reset</span>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition duration-120 hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            <span class="material-symbols-outlined text-base" aria-hidden="true">person_add</span>
            <span>Daftar</span>
        </button>

        <p class="pt-1 text-center text-sm text-on-surface-variant">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
