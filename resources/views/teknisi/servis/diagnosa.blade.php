<x-teknisi-layout title="Diagnosa Teknisi — HidayahService">
    <x-slot name="header">
        <div>
            <span class="font-mono text-xs font-semibold text-on-surface-variant">{{ $servis->kode_service }}</span>
            <h1 class="text-xl font-bold text-on-surface">
                Diagnosa Unit — {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }}
            </h1>
        </div>
        <x-status-badge variant="info" icon="troubleshoot" :label="$servis->tahap->label()" />
    </x-slot>

    @if ($errors->any())
        <div class="rounded-lg border border-error/30 bg-error-container px-4 py-3 text-sm text-on-error-container">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3 text-sm">
        <h2 class="text-base font-semibold text-on-surface">Informasi Penerimaan Unit</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Keluhan Pelanggan</span>
                <p class="mt-1 text-on-surface">{{ $servis->keluhan }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Kondisi Fisik Unit</span>
                <p class="mt-1 text-on-surface">{{ $servis->kondisi_awal }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Catatan Admin</span>
                <p class="mt-1 text-on-surface">{{ $servis->catatan_admin ?: '—' }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Foto Kondisi Awal</span>
                @if ($servis->foto_awal_path)
                    <p class="mt-1">
                        <a href="{{ route('servis.foto-awal', $servis) }}" target="_blank" class="text-xs font-semibold text-primary hover:underline">
                            Lihat Foto Kondisi Awal (Privat)
                        </a>
                    </p>
                @else
                    <p class="mt-1 text-xs text-on-surface-variant">Tidak ada foto awal</p>
                @endif
            </div>
        </div>
    </article>

    <form
        method="POST"
        action="{{ route('teknisi.servis.diagnosa.store', $servis) }}"
        enctype="multipart/form-data"
        class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-5"
        x-data="{
            rows: [{ sparepart_id: '', jumlah: 1 }],
            wajibDp: '{{ old('wajib_dp', '0') }}',
            adaBiayaDiagnosa: '{{ old('ada_biaya_diagnosa', '0') }}'
        }"
    >
        @csrf

        @if ($servis->sedang_part_tambahan)
            <div class="rounded-lg border border-warning/30 bg-warning-container px-4 py-3 text-xs text-on-warning-container">
                <strong>Mode Diagnosa Part Tambahan:</strong> Isi hanya sparepart tambahan yang diperlukan. Persetujuan awal, DP, biaya diagnosa awal, dan garansi awal tetap dipertahankan.
            </div>
        @endif

        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-on-surface">
                {{ $servis->sedang_part_tambahan ? 'Form Diagnosa Part Tambahan (Wajib Minimal 1 Sparepart)' : 'Form Hasil Diagnosa (Wajib Minimal 1 Sparepart)' }}
            </h2>
            <button
                type="button"
                @click="rows.push({ sparepart_id: '', jumlah: 1 })"
                class="px-3 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-primary hover:bg-surface-low"
            >
                + Tambah Sparepart
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(row, idx) in rows" :key="idx">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-on-surface">Sparepart (Harga Jual)</label>
                        <select :name="`parts[${idx}][sparepart_id]`" x-model="row.sparepart_id" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                            <option value="">-- Pilih Sparepart --</option>
                            @foreach ($spareparts as $part)
                                <option value="{{ $part->id }}">
                                    {{ $part->nama }} — Rp {{ number_format($part->harga_jual, 0, ',', '.') }} (Stok: {{ $part->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-on-surface">Jumlah</label>
                        <input :name="`parts[${idx}][jumlah]`" x-model="row.jumlah" type="number" min="1" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    </div>
                    <div>
                        <button
                            type="button"
                            x-show="rows.length > 1"
                            @click="rows.splice(idx, 1)"
                            class="px-3 py-2 rounded-lg border border-error/30 text-xs font-semibold text-error hover:bg-error-container"
                        >
                            Hapus Baris
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <div>
            <label for="deskripsi_diagnosa" class="block text-xs font-semibold text-on-surface">Deskripsi Jujur & Kebutuhan Penggantian</label>
            <textarea id="deskripsi_diagnosa" name="deskripsi_diagnosa" rows="3" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('deskripsi_diagnosa') }}</textarea>
        </div>

        <div>
            <label for="fotos" class="block text-xs font-semibold text-on-surface">Foto Hasil Diagnosa (Boleh Lebih dari 1, Opsional)</label>
            <input id="fotos" name="fotos[]" type="file" multiple accept="image/*" class="mt-1 block w-full text-sm text-on-surface-variant">
        </div>

        @unless ($servis->sedang_part_tambahan)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-on-surface">DP Wajib?</label>
                    <div class="flex gap-4 text-sm">
                        <label class="inline-flex items-center gap-2"><input type="radio" name="wajib_dp" value="1" x-model="wajibDp"> Ya</label>
                        <label class="inline-flex items-center gap-2"><input type="radio" name="wajib_dp" value="0" x-model="wajibDp"> Tidak</label>
                    </div>
                    <div x-show="wajibDp === '1'">
                        <label for="nominal_dp" class="block text-xs font-semibold text-on-surface">Nominal DP (Rp)</label>
                        <input id="nominal_dp" name="nominal_dp" type="number" min="1" value="{{ old('nominal_dp') }}" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-on-surface">Ada Biaya Diagnosa (jika batal)?</label>
                    <div class="flex gap-4 text-sm">
                        <label class="inline-flex items-center gap-2"><input type="radio" name="ada_biaya_diagnosa" value="1" x-model="adaBiayaDiagnosa"> Ya</label>
                        <label class="inline-flex items-center gap-2"><input type="radio" name="ada_biaya_diagnosa" value="0" x-model="adaBiayaDiagnosa"> Tidak</label>
                    </div>
                    <div x-show="adaBiayaDiagnosa === '1'">
                        <label for="biaya_diagnosa" class="block text-xs font-semibold text-on-surface">Nominal Biaya Diagnosa (Rp)</label>
                        <input id="biaya_diagnosa" name="biaya_diagnosa" type="number" min="1" value="{{ old('biaya_diagnosa') }}" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="garansi_nilai" class="block text-xs font-semibold text-on-surface">Masa Garansi</label>
                    <input id="garansi_nilai" name="garansi_nilai" type="number" min="0" value="{{ old('garansi_nilai', 30) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="garansi_satuan" class="block text-xs font-semibold text-on-surface">Satuan Garansi</label>
                    <select id="garansi_satuan" name="garansi_satuan" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                        <option value="hari" @selected(old('garansi_satuan') === 'hari')>Hari</option>
                        <option value="bulan" @selected(old('garansi_satuan') === 'bulan')>Bulan</option>
                    </select>
                </div>
            </div>
        @endunless

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                Konfirmasi Diagnosa
            </button>
        </div>
    </form>
</x-teknisi-layout>
