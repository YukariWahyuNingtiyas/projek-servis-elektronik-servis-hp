<x-teknisi-layout title="Quality Control & Penyerahan — Teknisi HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('teknisi.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Daftar Tugas</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">
                Quality Control — {{ $servis->kode_service }}
            </h1>
        </div>
        <x-status-badge variant="info" icon="verified" :label="$servis->tahap->label()" />
    </x-slot>

    @if (session('status'))
        <div class="rounded-lg border border-success/30 bg-success-container px-4 py-3 text-sm text-on-success-container">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-error/30 bg-error-container px-4 py-3 text-sm text-on-error-container">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">
            {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} ({{ $servis->tipeHp?->merk?->platform?->nama }})
        </h2>
        <p class="text-xs text-on-surface-variant">Pelanggan: {{ $servis->pelanggan?->name }} • Keluhan: {{ $servis->keluhan }}</p>

        <h3 class="text-sm font-semibold text-on-surface mt-2">Sparepart Terpasang</h3>
        <ul class="list-disc pl-5 text-sm space-y-1">
            @foreach ($servis->parts as $part)
                <li>{{ $part->nama_part_snapshot }} ({{ $part->jumlah }}x)</li>
            @endforeach
        </ul>
    </article>

    @if ($servis->tahap === \App\Enums\TahapServis::Qc)
        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">Pemeriksaan Fungsi (QC)</h2>
            <form method="POST" action="{{ route('teknisi.servis.qc.store', $servis) }}" class="flex flex-col gap-4">
                @csrf
                <div class="flex flex-wrap gap-6 text-sm">
                    <label class="inline-flex items-center gap-2 font-semibold text-success">
                        <input type="radio" name="hasil" value="lolos" @checked(old('hasil', 'lolos') === 'lolos')>
                        Lolos QC (Lanjut Penyerahan Unit)
                    </label>
                    <label class="inline-flex items-center gap-2 font-semibold text-error">
                        <input type="radio" name="hasil" value="gagal" @checked(old('hasil') === 'gagal')>
                        Gagal QC (Kembali ke Proses Perbaikan)
                    </label>
                </div>

                <div>
                    <label for="catatan" class="block text-xs font-semibold text-on-surface">Catatan Pemeriksaan (Wajib diisi jika Gagal QC)</label>
                    <textarea id="catatan" name="catatan" rows="3" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('catatan') }}</textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold">
                        Simpan Hasil QC
                    </button>
                </div>
            </form>
        </article>
    @else
        <div class="rounded-xl bg-surface-low border border-outline-variant p-5 text-sm text-on-surface-variant">
            Servis saat ini berada pada tahap <strong>{{ $servis->tahap->label() }}</strong>. Teknisi hanya dapat melihat dan tidak dapat mengubah tahap.
        </div>
    @endif

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Pemeriksaan QC</h2>
        @if ($servis->qcRiwayats->isEmpty())
            <p class="text-sm text-on-surface-variant">Belum ada riwayat pemeriksaan QC.</p>
        @else
            <div class="divide-y divide-outline-variant text-sm">
                @foreach ($servis->qcRiwayats as $riwayat)
                    <div class="py-2 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-semibold">{{ $riwayat->hasil->label() }}</span>
                            <span class="text-xs text-on-surface-variant">oleh {{ $riwayat->teknisi?->name }}</span>
                            @if ($riwayat->catatan)
                                <p class="text-xs text-on-surface-variant mt-0.5">{{ $riwayat->catatan }}</p>
                            @endif
                        </div>
                        <span class="text-xs text-on-surface-variant">{{ $riwayat->diperiksa_at?->format('d M Y H:i') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </article>
</x-teknisi-layout>
