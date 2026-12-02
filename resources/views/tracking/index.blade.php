<x-public-layout title="Tracking Cepat — HidayahService">
    <x-slot name="topRight">
        @auth
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-white text-primary border border-outline-variant hover:bg-surface-low text-sm font-semibold transition-colors duration-120">
                <span class="material-symbols-outlined text-base" aria-hidden="true">dashboard</span>
                <span>Dashboard</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-white text-primary border border-outline-variant hover:bg-surface-low text-sm font-semibold transition-colors duration-120">
                <span class="material-symbols-outlined text-base" aria-hidden="true">login</span>
                <span>Masuk</span>
            </a>
        @endauth
    </x-slot>

    <section class="flex flex-col gap-1.5">
        <h1 class="text-2xl font-bold text-on-surface tracking-tight">Tracking Cepat</h1>
        <p class="text-sm text-on-surface-variant">
            Masukkan kode service dari struk Anda untuk melihat tahap perbaikan terbaru tanpa perlu masuk akun.
        </p>
    </section>

    <article class="w-full rounded-xl bg-white border border-outline-variant p-6 shadow-sm flex flex-col gap-4">
        <form method="GET" action="{{ route('tracking.index') }}" class="flex flex-col gap-4">
            <label for="kode_service" class="flex flex-col gap-1.5 w-full">
                <span class="text-xs font-semibold text-on-surface">Kode Service</span>
                <input
                    id="kode_service"
                    name="kode_service"
                    type="text"
                    value="{{ $kodeService }}"
                    required
                    placeholder="Contoh: SRV-8K4M9P2X"
                    aria-describedby="kode-service-hint"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-white text-on-surface font-mono text-sm uppercase placeholder:font-sans placeholder:normal-case placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                >
                <span id="kode-service-hint" class="text-xs text-on-surface-variant">
                    Gunakan huruf kapital dan tanda hubung sesuai struk.
                </span>
            </label>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container text-sm font-semibold transition-colors duration-120"
            >
                <span class="material-symbols-outlined text-base" aria-hidden="true">search</span>
                <span>Cek Status</span>
            </button>
        </form>
    </article>

    @if ($searched && $kodeService === '')
        <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-error-container text-on-error-container border border-error/20">
            <span class="material-symbols-outlined text-xl shrink-0 mt-0.5" aria-hidden="true">error</span>
            <span class="text-sm font-semibold">Kode service wajib diisi terlebih dahulu.</span>
        </div>
    @elseif ($searched && $hasil !== null)
        @php
            $tahap = $hasil['tahap'];
            $badgeVariant = match ($tahap) {
                \App\Enums\TahapServis::Selesai => 'success',
                \App\Enums\TahapServis::Batal => 'error',
                \App\Enums\TahapServis::Persetujuan => 'warning',
                \App\Enums\TahapServis::Qc, \App\Enums\TahapServis::Penyerahan => 'secondary',
                default => 'info',
            };
        @endphp
        <section aria-live="polite">
            <article class="w-full rounded-xl bg-white border border-outline-variant p-6 shadow-sm flex flex-col gap-4">
                <header class="flex items-center justify-between gap-3 border-b border-outline-variant pb-3">
                    <span class="text-base font-semibold text-on-surface">Hasil Pencarian</span>
                    <span class="text-xs text-on-surface-variant">Data ditemukan</span>
                </header>

                <div class="grid grid-cols-1 gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-semibold text-on-surface-variant">Kode Service</span>
                        <span class="font-mono text-lg font-semibold text-on-surface tabular-nums">{{ $hasil['kode_service'] }}</span>
                    </div>

                    <div class="flex flex-col gap-1.5 items-start">
                        <span class="text-xs font-semibold text-on-surface-variant">Tahap Perbaikan</span>
                        <x-status-badge :variant="$badgeVariant" icon="info" :label="$tahap->label()" />
                    </div>
                </div>
            </article>
        </section>
    @elseif ($searched)
        <section aria-live="polite">
            <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-error-container text-on-error-container border border-error/20">
                <span class="material-symbols-outlined text-xl shrink-0 mt-0.5" aria-hidden="true">search_off</span>
                <div class="flex-1 flex flex-col gap-1">
                    <span class="text-sm font-semibold">Kode service tidak ditemukan</span>
                    <span class="text-xs">
                        Pastikan kode yang Anda masukkan sesuai dengan struk penerimaan unit, lalu coba periksa kembali.
                    </span>
                </div>
            </div>
        </section>
    @endif

    <article class="w-full rounded-xl bg-surface-low border border-outline-variant p-5 flex flex-col gap-3">
        <header class="flex flex-col gap-1">
            <h2 class="text-base font-semibold text-on-surface">Sudah memiliki akun?</h2>
            <p class="text-xs text-on-surface-variant">
                Pelanggan, Teknisi, dan Admin dapat masuk untuk melihat rincian diagnosa, biaya, dan riwayat lengkap.
            </p>
        </header>
        <footer>
            <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-white text-primary border border-outline-variant hover:bg-surface-container text-sm font-semibold transition-colors duration-120">
                <span class="material-symbols-outlined text-base" aria-hidden="true">login</span>
                <span>Masuk ke Akun</span>
            </a>
        </footer>
    </article>
</x-public-layout>
