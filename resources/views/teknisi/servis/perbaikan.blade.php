<x-teknisi-layout title="Perbaikan & Kerusakan — Teknisi HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('teknisi.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Daftar Tugas</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">
                Perbaikan — {{ $servis->kode_service }} ({{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }})
            </h1>
        </div>
        <x-status-badge variant="info" icon="build" :label="$servis->tahap->label()" />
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
        <h2 class="text-base font-semibold text-on-surface">Sparepart yang Disetujui & Digunakan</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-2 pr-3">Sparepart</th>
                        <th class="py-2 pr-3">Jenis</th>
                        <th class="py-2 pr-3">Jumlah</th>
                        <th class="py-2">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($servis->parts as $part)
                        <tr>
                            <td class="py-2 pr-3 font-medium">{{ $part->nama_part_snapshot }}</td>
                            <td class="py-2 pr-3">
                                @if ($part->is_tambahan)
                                    <span class="text-xs font-semibold text-primary">Part Tambahan</span>
                                @else
                                    <span class="text-xs text-on-surface-variant">Diagnosa Awal</span>
                                @endif
                            </td>
                            <td class="py-2 pr-3 tabular-nums">{{ $part->jumlah }}</td>
                            <td class="py-2 text-xs">{{ $part->status_stok->label() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Laporan Kerusakan Saya</h2>
        @if ($servis->laporanKerusakans->isEmpty())
            <p class="text-sm text-on-surface-variant">Belum ada laporan kerusakan yang Anda buat pada servis ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                        <tr>
                            <th class="py-2 pr-3">Sparepart</th>
                            <th class="py-2 pr-3">Jumlah</th>
                            <th class="py-2 pr-3">Harga Beli</th>
                            <th class="py-2 pr-3">Total Modal</th>
                            <th class="py-2 pr-3">Label</th>
                            <th class="py-2 pr-3">Stok Pengganti</th>
                            <th class="py-2">Bukti Foto</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($servis->laporanKerusakans as $laporan)
                            <tr>
                                <td class="py-2 pr-3">
                                    <p class="font-medium">{{ $laporan->sparepart?->nama }}</p>
                                    <p class="text-xs text-on-surface-variant">{{ $laporan->kronologi }}</p>
                                </td>
                                <td class="py-2 pr-3 tabular-nums">{{ $laporan->jumlah }}</td>
                                <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($laporan->harga_beli_snapshot, 0, ',', '.') }}</td>
                                <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($laporan->total_kerugian_modal, 0, ',', '.') }}</td>
                                <td class="py-2 pr-3">
                                    @if ($laporan->label)
                                        <x-status-badge variant="warning" icon="label" :label="$laporan->label->value" />
                                    @else
                                        <span class="text-xs text-on-surface-variant">Belum Berlabel</span>
                                    @endif
                                </td>
                                <td class="py-2 pr-3 text-xs">{{ $laporan->status_penggantian->label() }}</td>
                                <td class="py-2">
                                    <a href="{{ route('servis.foto-kerusakan', [$servis, $laporan]) }}" target="_blank" class="text-xs font-semibold text-primary hover:underline">Lihat Foto</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($servis->tahap === \App\Enums\TahapServis::Perbaikan)
            <form method="POST" action="{{ route('teknisi.servis.perbaikan.kerusakan.store', $servis) }}" enctype="multipart/form-data" class="border-t border-outline-variant pt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div class="md:col-span-2">
                    <h3 class="text-sm font-semibold text-on-surface">Buat Laporan Kerusakan Baru (1 Jenis Sparepart per Laporan)</h3>
                </div>
                <div>
                    <label for="sparepart_id" class="block text-xs font-semibold text-on-surface">Sparepart Rusak</label>
                    <select id="sparepart_id" name="sparepart_id" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                        <option value="">-- Pilih Sparepart --</option>
                        @foreach ($spareparts as $part)
                            <option value="{{ $part->id }}" @selected(old('sparepart_id') == $part->id)>
                                {{ $part->nama }} (Stok: {{ $part->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="jumlah" class="block text-xs font-semibold text-on-surface">Jumlah (Minimal 1)</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', 1) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label for="kronologi" class="block text-xs font-semibold text-on-surface">Kronologi Kerusakan (Wajib)</label>
                    <textarea id="kronologi" name="kronologi" rows="3" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('kronologi') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label for="foto" class="block text-xs font-semibold text-on-surface">Foto Bukti Kerusakan (Wajib, Privat)</label>
                    <input id="foto" name="foto" type="file" accept="image/*" required class="mt-1 block w-full text-sm text-on-surface-variant">
                </div>
                <div class="md:col-span-2 flex justify-end">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-warning text-on-warning text-xs font-semibold">
                        Kirim Laporan Kerusakan
                    </button>
                </div>
            </form>
        @endif
    </article>

    @if ($servis->tahap === \App\Enums\TahapServis::Perbaikan)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
                <h2 class="text-base font-semibold text-on-surface">Ajukan Part Tambahan</h2>
                <p class="text-xs text-on-surface-variant">
                    Jika ditemukan kebutuhan sparepart tambahan saat perbaikan, ajukan dengan alasan jelas. Persetujuan awal tetap tersimpan.
                </p>
                <form method="POST" action="{{ route('teknisi.servis.perbaikan.part-tambahan.store', $servis) }}" class="flex flex-col gap-3">
                    @csrf
                    <div>
                        <label for="alasan" class="block text-xs font-semibold text-on-surface">Alasan Kebutuhan Part Tambahan (Wajib)</label>
                        <textarea id="alasan" name="alasan" rows="2" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('alasan') }}</textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 rounded-lg border border-primary text-primary text-xs font-semibold hover:bg-surface-low">
                            Ajukan Part Tambahan → Kembali ke Diagnosa
                        </button>
                    </div>
                </form>
            </article>

            <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-on-surface">Selesai Perbaikan → Kirim ke QC</h2>
                    <p class="mt-1 text-xs text-on-surface-variant">
                        Syarat kirim ke QC: semua laporan kerusakan pada servis ini sudah diberi label oleh Admin dan semua stok pengganti sudah dikeluarkan.
                    </p>
                </div>
                <form method="POST" action="{{ route('teknisi.servis.perbaikan.kirim-qc', $servis) }}" class="flex justify-end">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-success text-on-success text-sm font-semibold">
                        Kirim ke Tahap QC
                    </button>
                </form>
            </article>
        </div>
    @endif
</x-teknisi-layout>
