<x-admin-layout title="Penerimaan Servis — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Penerimaan Servis Baru</h1>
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

    <form method="POST" action="{{ route('admin.servis.store') }}" enctype="multipart/form-data" class="flex flex-col gap-6" x-data="{ pelangganMode: '{{ old('pelanggan_mode', 'existing') }}' }">
        @csrf

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">1. Identitas Perangkat HP (Hanya Merk Aktif)</h2>
            <div>
                <label for="tipe_hp_id" class="block text-xs font-semibold text-on-surface">Platform → Merk → Tipe HP</label>
                <select id="tipe_hp_id" name="tipe_hp_id" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    <option value="">-- Pilih Tipe HP --</option>
                    @foreach ($platforms as $platform)
                        @foreach ($platform->merks as $merk)
                            <optgroup label="{{ $platform->nama }} — {{ $merk->nama }}">
                                @foreach ($merk->tipeHps as $tipe)
                                    <option value="{{ $tipe->id }}" @selected((string) old('tipe_hp_id') === (string) $tipe->id)>
                                        {{ $merk->nama }} {{ $tipe->nama }} ({{ $tipe->spareparts_count > 0 ? "{$tipe->spareparts_count} jenis part tersedia" : 'Belum ada part terdaftar' }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    @endforeach
                </select>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">2. Data Pelanggan & Keluhan</h2>

            <div class="flex gap-4 text-sm">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="pelanggan_mode" value="existing" x-model="pelangganMode">
                    <span>Pilih Pelanggan Terdaftar</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="pelanggan_mode" value="new" x-model="pelangganMode">
                    <span>Tambah Pelanggan Baru (Otomatis Terpilih)</span>
                </label>
            </div>

            <div x-show="pelangganMode === 'existing'">
                <label for="pelanggan_id" class="block text-xs font-semibold text-on-surface">Pilih Pelanggan</label>
                <select id="pelanggan_id" name="pelanggan_id" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach ($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" @selected((string) old('pelanggan_id') === (string) $pelanggan->id)>
                            {{ $pelanggan->name }} ({{ $pelanggan->email }} — {{ $pelanggan->whatsapp }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div x-show="pelangganMode === 'new'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="pelanggan_name" class="block text-xs font-semibold text-on-surface">Nama Lengkap Pelanggan</label>
                    <input id="pelanggan_name" name="pelanggan_name" type="text" value="{{ old('pelanggan_name') }}" placeholder="Contoh: Dewi Lestari" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="pelanggan_email" class="block text-xs font-semibold text-on-surface">Email Pelanggan</label>
                    <input id="pelanggan_email" name="pelanggan_email" type="email" value="{{ old('pelanggan_email') }}" placeholder="pelanggan@contoh.com" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="pelanggan_whatsapp" class="block text-xs font-semibold text-on-surface">No. WhatsApp (Wajib)</label>
                    <input id="pelanggan_whatsapp" name="pelanggan_whatsapp" type="tel" value="{{ old('pelanggan_whatsapp') }}" placeholder="08xxxxxxxxxx" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label for="keluhan" class="block text-xs font-semibold text-on-surface">Keluhan Pelanggan</label>
                <textarea id="keluhan" name="keluhan" rows="2" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('keluhan') }}</textarea>
            </div>
            <div>
                <label for="kondisi_awal" class="block text-xs font-semibold text-on-surface">Deskripsi Kondisi Fisik HP Saat Diterima</label>
                <textarea id="kondisi_awal" name="kondisi_awal" rows="2" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('kondisi_awal') }}</textarea>
            </div>
            <div>
                <label for="foto_awal" class="block text-xs font-semibold text-on-surface">Foto Kondisi Awal (Opsional, Privat)</label>
                <input id="foto_awal" name="foto_awal" type="file" accept="image/*" class="mt-1 block w-full text-sm text-on-surface-variant">
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">3. Penugasan Teknisi & Estimasi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="teknisi_id" class="block text-xs font-semibold text-on-surface">Pilih Teknisi (beserta Jabatan)</label>
                    <select id="teknisi_id" name="teknisi_id" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                        <option value="">-- Pilih Teknisi --</option>
                        @foreach ($teknisis as $teknisi)
                            <option value="{{ $teknisi->id }}" @selected((string) old('teknisi_id') === (string) $teknisi->id)>
                                {{ $teknisi->name }} — {{ $teknisi->jabatan?->label() ?? 'Teknisi' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="kategori" class="block text-xs font-semibold text-on-surface">Kategori Servis</label>
                    <select id="kategori" name="kategori" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->value }}" @selected(old('kategori') === $kategori->value)>{{ $kategori->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="estimasi_diagnosa_at" class="block text-xs font-semibold text-on-surface">Tanggal Estimasi Diagnosa</label>
                    <input id="estimasi_diagnosa_at" name="estimasi_diagnosa_at" type="date" value="{{ old('estimasi_diagnosa_at', now()->addDay()->toDateString()) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="estimasi_perbaikan_at" class="block text-xs font-semibold text-on-surface">Tanggal Estimasi Perbaikan</label>
                    <input id="estimasi_perbaikan_at" name="estimasi_perbaikan_at" type="date" value="{{ old('estimasi_perbaikan_at', now()->addDays(3)->toDateString()) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label for="estimasi_nominal" class="block text-xs font-semibold text-on-surface">Estimasi Nominal (Teks)</label>
                <input id="estimasi_nominal" name="estimasi_nominal" type="text" value="{{ old('estimasi_nominal') }}" placeholder="Contoh: Rp 500.000 - Rp 900.000" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
            </div>
            <div>
                <label for="catatan_admin" class="block text-xs font-semibold text-on-surface">Catatan untuk Teknisi</label>
                <textarea id="catatan_admin" name="catatan_admin" rows="2" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('catatan_admin') }}</textarea>
            </div>
        </article>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.servis.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-variant bg-white text-sm font-semibold text-on-surface hover:bg-surface-low">
                Kembali
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                Simpan Penerimaan & Buka Struk Awal
            </button>
        </div>
    </form>
</x-admin-layout>
