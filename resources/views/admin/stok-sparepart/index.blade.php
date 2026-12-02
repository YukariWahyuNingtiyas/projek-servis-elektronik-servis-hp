<x-admin-layout title="Stok Sparepart — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Stok Sparepart</h1>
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

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Tambah Sparepart Baru</h2>
        <form
            method="POST"
            action="{{ route('admin.stok-sparepart.store') }}"
            class="grid grid-cols-1 md:grid-cols-3 gap-4"
            x-data="{ submitting: false }"
            @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
        >
            @csrf
            <input type="hidden" name="_submit_token" value="{{ old('_submit_token', (string) \Illuminate\Support\Str::uuid()) }}">

            <div>
                <label for="nama" class="block text-xs font-semibold text-on-surface">Nama Sparepart</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required placeholder="Contoh: LCD AMOLED Galaxy A54" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
            </div>
            <div>
                <label for="harga_beli" class="block text-xs font-semibold text-on-surface">Harga Beli (Rp)</label>
                <input id="harga_beli" name="harga_beli" type="number" min="0" value="{{ old('harga_beli') }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
            </div>
            <div>
                <label for="harga_jual" class="block text-xs font-semibold text-on-surface">Harga Jual (Rp)</label>
                <input id="harga_jual" name="harga_jual" type="number" min="0" value="{{ old('harga_jual') }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
            </div>
            <div>
                <label for="stok" class="block text-xs font-semibold text-on-surface">Stok Awal</label>
                <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', 0) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
            </div>
            <div>
                <label for="stok_minimum" class="block text-xs font-semibold text-on-surface">Batas Stok Menipis</label>
                <input id="stok_minimum" name="stok_minimum" type="number" min="0" value="{{ old('stok_minimum', 2) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
            </div>
            @php
                $oldTipeHpIds = array_map('intval', (array) old('tipe_hp_ids', []));
                $firstMerkId = $merks->first()?->id;
            @endphp
            <div
                class="md:col-span-3 rounded-lg border border-outline-variant bg-surface-low p-4 flex flex-col gap-3"
                x-data="{
                    activeMerkId: {{ $firstMerkId ?? 'null' }},
                    selectedIds: @json($oldTipeHpIds)
                }"
            >
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-on-surface">Tipe HP Cocok (Pilih Merk lalu centang Tipe HP)</span>
                    <span class="text-xs text-on-surface-variant">
                        Terpilih: <strong x-text="selectedIds.length"></strong> tipe HP
                    </span>
                </div>

                @if ($merks->isEmpty())
                    <p class="text-xs text-on-surface-variant">Belum ada data merk/tipe HP. Tambahkan dulu di menu Kategori HP.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="rounded-lg border border-outline-variant bg-white p-2 max-h-56 overflow-y-auto">
                            <p class="px-2 py-1 text-[11px] font-semibold uppercase text-on-surface-variant">1. Pilih Merk</p>
                            <div class="flex flex-col gap-1">
                                @foreach ($merks as $merk)
                                    <button
                                        type="button"
                                        @click="activeMerkId = {{ $merk->id }}"
                                        :class="activeMerkId === {{ $merk->id }} ? 'bg-primary text-on-primary' : 'text-on-surface hover:bg-surface-low'"
                                        class="w-full text-left px-3 py-1.5 rounded-md text-xs font-semibold flex items-center justify-between transition-colors"
                                    >
                                        <span>{{ $merk->nama }} ({{ $merk->platform?->nama }})</span>
                                        <span class="opacity-75">{{ $merk->tipeHps->count() }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="md:col-span-2 rounded-lg border border-outline-variant bg-white p-3 max-h-56 overflow-y-auto">
                            <p class="pb-2 text-[11px] font-semibold uppercase text-on-surface-variant">2. Pilih Tipe HP</p>
                            @foreach ($merks as $merk)
                                <div x-show="activeMerkId === {{ $merk->id }}" class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @forelse ($merk->tipeHps as $tipe)
                                        <label class="flex items-center gap-2 rounded-md border border-outline-variant px-2.5 py-1.5 text-xs cursor-pointer hover:bg-surface-low">
                                            <input
                                                type="checkbox"
                                                name="tipe_hp_ids[]"
                                                value="{{ $tipe->id }}"
                                                x-model.number="selectedIds"
                                                @checked(in_array($tipe->id, $oldTipeHpIds, true))
                                                class="rounded border-outline-variant text-primary focus:ring-primary"
                                            >
                                            <span>{{ $tipe->nama }}</span>
                                        </label>
                                    @empty
                                        <p class="sm:col-span-2 text-xs text-on-surface-variant py-2">Belum ada tipe HP untuk merk {{ $merk->nama }}.</p>
                                    @endforelse
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <div class="md:col-span-3 flex justify-end">
                <button
                    type="submit"
                    :disabled="submitting"
                    :class="{ 'opacity-60 cursor-not-allowed': submitting }"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container"
                >
                    <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
                    <span x-text="submitting ? 'Menyimpan...' : 'Simpan Sparepart'">Simpan Sparepart</span>
                </button>
            </div>
        </form>
    </section>

    <form method="GET" action="{{ route('admin.stok-sparepart.index') }}" class="flex gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama sparepart atau tipe HP..." class="flex-1 rounded-lg border border-outline-variant bg-white px-3.5 py-2 text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg border border-outline-variant bg-white text-sm font-semibold hover:bg-surface-low">Cari</button>
    </form>

    <section class="rounded-xl bg-white border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-low border-b border-outline-variant text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Nama Sparepart</th>
                        <th class="px-4 py-3">Tipe HP Cocok</th>
                        <th class="px-4 py-3">Harga Beli</th>
                        <th class="px-4 py-3">Harga Jual</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Mutasi Stok</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                @forelse ($spareparts as $sparepart)
                    @php
                        $sparepartTipeIds = $sparepart->tipeHps->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
                        $firstEditMerkId = $merks->first()?->id;
                    @endphp
                    <tbody class="divide-y divide-outline-variant border-t border-outline-variant" x-data="{ editing: false, activeEditMerkId: {{ $firstEditMerkId ?? 'null' }}, editSelectedIds: @json($sparepartTipeIds) }">
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $sparepart->nama }}</td>
                            <td class="px-4 py-3 text-xs">
                                @if ($sparepart->tipeHps->isEmpty())
                                    <span class="text-on-surface-variant">Belum ada tipe HP</span>
                                @else
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($sparepart->tipeHps as $t)
                                            <span class="inline-flex items-center rounded-full bg-surface-low border border-outline-variant px-2 py-0.5 text-[11px] font-medium">
                                                {{ $t->merk->nama }} {{ $t->nama }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 tabular-nums">Rp {{ number_format($sparepart->harga_beli, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 tabular-nums">Rp {{ number_format($sparepart->harga_jual, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 font-semibold tabular-nums {{ $sparepart->stok <= $sparepart->stok_minimum ? 'text-warning' : 'text-success' }}">
                                {{ $sparepart->stok }}
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.stok-sparepart.mutasi.store', $sparepart) }}" class="flex flex-wrap items-center gap-1.5">
                                    @csrf
                                    <select name="jenis" class="rounded border border-outline-variant px-2 py-1 text-xs">
                                        <option value="masuk">Masuk</option>
                                        <option value="koreksi">Koreksi</option>
                                    </select>
                                    <input type="number" name="jumlah" required placeholder="±Qty" class="w-16 rounded border border-outline-variant px-2 py-1 text-xs">
                                    <input type="text" name="catatan" required placeholder="Catatan" class="w-28 rounded border border-outline-variant px-2 py-1 text-xs">
                                    <button type="submit" class="px-2.5 py-1 rounded bg-primary text-on-primary text-xs font-semibold">Simpan</button>
                                </form>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <button type="button" @click="editing = !editing" class="text-xs font-semibold text-primary hover:underline" x-text="editing ? 'Tutup' : 'Edit'">Edit</button>
                                    <form method="POST" action="{{ route('admin.stok-sparepart.destroy', $sparepart) }}" onsubmit="return confirm('Arsipkan sparepart {{ addslashes($sparepart->nama) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-error hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr x-show="editing" x-cloak class="bg-surface-low">
                            <td colspan="7" class="px-4 py-4">
                                <form method="POST" action="{{ route('admin.stok-sparepart.update', $sparepart) }}" class="flex flex-col gap-3">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Nama Sparepart</label>
                                            <input type="text" name="nama" value="{{ $sparepart->nama }}" required class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Harga Beli (Rp)</label>
                                            <input type="number" name="harga_beli" min="0" value="{{ $sparepart->harga_beli }}" required class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs tabular-nums">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Harga Jual (Rp)</label>
                                            <input type="number" name="harga_jual" min="0" value="{{ $sparepart->harga_jual }}" required class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs tabular-nums">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Batas Menipis</label>
                                            <input type="number" name="stok_minimum" min="0" value="{{ $sparepart->stok_minimum }}" required class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs tabular-nums">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Catatan Ubah Harga</label>
                                            <input type="text" name="catatan_harga" placeholder="Opsional" class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs">
                                        </div>
                                    </div>

                                    <div class="rounded-lg border border-outline-variant bg-white p-3 flex flex-col gap-2">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="text-xs font-semibold text-on-surface">Tipe HP Cocok (Tambah / Hapus Centang)</span>
                                            <div class="flex items-center gap-3 text-xs">
                                                <span class="text-on-surface-variant">Terpilih: <strong x-text="editSelectedIds.length"></strong> tipe HP</span>
                                                <a href="{{ route('admin.kategori-hp.index') }}" class="font-semibold text-primary hover:underline">+ Kelola Tipe HP</a>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                            <div class="rounded border border-outline-variant p-2 max-h-44 overflow-y-auto flex flex-col gap-1">
                                                @foreach ($merks as $merk)
                                                    <button
                                                        type="button"
                                                        @click="activeEditMerkId = {{ $merk->id }}"
                                                        :class="activeEditMerkId === {{ $merk->id }} ? 'bg-primary text-on-primary' : 'text-on-surface hover:bg-surface-low'"
                                                        class="w-full text-left px-2.5 py-1 rounded text-xs font-semibold flex items-center justify-between"
                                                    >
                                                        <span>{{ $merk->nama }} ({{ $merk->platform?->nama }})</span>
                                                        <span class="opacity-75">{{ $merk->tipeHps->count() }}</span>
                                                    </button>
                                                @endforeach
                                            </div>
                                            <div class="md:col-span-2 rounded border border-outline-variant p-2.5 max-h-44 overflow-y-auto">
                                                @foreach ($merks as $merk)
                                                    <div x-show="activeEditMerkId === {{ $merk->id }}" class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                                        @forelse ($merk->tipeHps as $tipe)
                                                            <label class="flex items-center gap-2 rounded border border-outline-variant px-2 py-1 text-xs cursor-pointer hover:bg-surface-low">
                                                                <input
                                                                    type="checkbox"
                                                                    name="tipe_hp_ids[]"
                                                                    value="{{ $tipe->id }}"
                                                                    x-model.number="editSelectedIds"
                                                                    @checked(in_array($tipe->id, $sparepartTipeIds, true))
                                                                    class="rounded border-outline-variant text-primary focus:ring-primary"
                                                                >
                                                                <span>{{ $tipe->nama }}</span>
                                                            </label>
                                                        @empty
                                                            <p class="sm:col-span-2 text-xs text-on-surface-variant">Belum ada tipe HP.</p>
                                                        @endforelse
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[11px] text-on-surface-variant">Perubahan harga hanya berlaku untuk servis baru; struk berjalan tetap memakai harga snapshot.</span>
                                        <div class="flex items-center gap-2">
                                            <button type="button" @click="editing = false" class="px-3 py-1.5 rounded border border-outline-variant bg-white text-xs font-semibold text-on-surface-variant">Batal</button>
                                            <button type="submit" class="px-3.5 py-1.5 rounded bg-success text-on-success text-xs font-semibold">Simpan Perubahan</button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-on-surface-variant">Belum ada data sparepart.</td>
                        </tr>
                    </tbody>
                @endforelse
            </table>
        </div>
        @if ($spareparts->hasPages())
            <div class="p-4 border-t border-outline-variant">
                {{ $spareparts->links() }}
            </div>
        @endif
    </section>

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Mutasi Stok Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-outline-variant text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Waktu</th>
                        <th class="py-2 pr-3">Sparepart</th>
                        <th class="py-2 pr-3">Jenis</th>
                        <th class="py-2 pr-3">Jumlah</th>
                        <th class="py-2 pr-3">Sebelum → Sesudah</th>
                        <th class="py-2 pr-3">Oleh</th>
                        <th class="py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($mutasiTerbaru as $mutasi)
                        <tr>
                            <td class="py-2 pr-3">{{ $mutasi->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="py-2 pr-3 font-semibold">{{ $mutasi->sparepart?->nama }}</td>
                            <td class="py-2 pr-3">{{ $mutasi->jenis->label() }}</td>
                            <td class="py-2 pr-3 tabular-nums">{{ $mutasi->jumlah > 0 ? "+{$mutasi->jumlah}" : $mutasi->jumlah }}</td>
                            <td class="py-2 pr-3 tabular-nums">{{ $mutasi->stok_sebelum }} → {{ $mutasi->stok_sesudah }}</td>
                            <td class="py-2 pr-3">{{ $mutasi->user?->name }}</td>
                            <td class="py-2">{{ $mutasi->catatan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-on-surface-variant">Belum ada mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Perubahan Harga Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-outline-variant text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Waktu</th>
                        <th class="py-2 pr-3">Sparepart</th>
                        <th class="py-2 pr-3">Harga Beli (Lama → Baru)</th>
                        <th class="py-2 pr-3">Harga Jual (Lama → Baru)</th>
                        <th class="py-2 pr-3">Oleh</th>
                        <th class="py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($riwayatHargaTerbaru as $riwayat)
                        <tr>
                            <td class="py-2 pr-3">{{ $riwayat->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="py-2 pr-3 font-semibold">{{ $riwayat->sparepart?->nama }}</td>
                            <td class="py-2 pr-3 tabular-nums">
                                Rp {{ number_format($riwayat->harga_beli_lama, 0, ',', '.') }} → Rp {{ number_format($riwayat->harga_beli_baru, 0, ',', '.') }}
                            </td>
                            <td class="py-2 pr-3 tabular-nums">
                                Rp {{ number_format($riwayat->harga_jual_lama, 0, ',', '.') }} → Rp {{ number_format($riwayat->harga_jual_baru, 0, ',', '.') }}
                            </td>
                            <td class="py-2 pr-3">{{ $riwayat->user?->name }}</td>
                            <td class="py-2">{{ $riwayat->catatan ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-on-surface-variant">Belum ada perubahan harga sparepart.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>
