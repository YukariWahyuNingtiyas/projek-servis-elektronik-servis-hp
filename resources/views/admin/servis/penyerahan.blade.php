<x-admin-layout title="Penyerahan Unit & Pelunasan — Admin HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('admin.servis.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Daftar Servis</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">
                Penyerahan Unit — {{ $servis->kode_service }}
            </h1>
        </div>
        <x-status-badge variant="secondary" icon="inventory_2" :label="$servis->tahap->label()" />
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

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">
                    {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} • {{ $servis->pelanggan?->name }}
                </h2>
                <p class="text-xs text-on-surface-variant">Teknisi: {{ $servis->teknisi?->name }}</p>
            </div>
            <x-status-badge
                :variant="$servis->status_pembayaran === \App\Enums\StatusPembayaran::Lunas ? 'success' : 'warning'"
                icon="payments"
                :label="$servis->status_pembayaran->label()"
            />
        </div>

        <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-outline-variant pt-4">
            @foreach ($servis->parts as $part)
                <dt class="text-on-surface-variant">{{ $part->nama_part_snapshot }} ({{ $part->jumlah }}x)</dt>
                <dd class="text-right font-semibold tabular-nums">Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}</dd>
            @endforeach

            <dt class="text-on-surface-variant border-t border-outline-variant pt-2">Total Harga Jual Part</dt>
            <dd class="text-right font-semibold border-t border-outline-variant pt-2 tabular-nums">Rp {{ number_format($ringkasan['total_part_jual'], 0, ',', '.') }}</dd>

            <dt class="text-on-surface-variant">Biaya Jasa ({{ $servis->persentase_jasa_snapshot }}%)</dt>
            <dd class="text-right font-semibold tabular-nums">Rp {{ number_format($ringkasan['biaya_jasa'], 0, ',', '.') }}</dd>

            <dt class="font-semibold text-on-surface border-t border-outline-variant pt-2">Total Tagihan</dt>
            <dd class="text-right font-bold text-on-surface border-t border-outline-variant pt-2 tabular-nums">Rp {{ number_format($ringkasan['total_tagihan'], 0, ',', '.') }}</dd>

            <dt class="text-on-surface-variant">DP Dibayar</dt>
            <dd class="text-right font-semibold tabular-nums">- Rp {{ number_format($ringkasan['total_dp'], 0, ',', '.') }}</dd>

            <dt class="font-bold text-primary border-t border-outline-variant pt-2">Sisa Bayar</dt>
            <dd class="text-right font-bold text-primary border-t border-outline-variant pt-2 tabular-nums">Rp {{ number_format($ringkasan['sisa_bayar'], 0, ',', '.') }}</dd>
        </dl>

        <div class="border-t border-outline-variant pt-4 text-xs text-on-surface-variant">
            Garansi: <strong>{{ $servis->garansi_nilai }} {{ ucfirst($servis->garansi_satuan ?? 'hari') }}</strong>
            @if ($servis->garansi_mulai_at)
                (Dimulai sejak {{ $servis->garansi_mulai_at->format('d M Y H:i') }})
            @else
                (Mulai dihitung saat unit diserahkan &amp; selesai)
            @endif
        </div>
    </article>

    @if ($servis->tahap === \App\Enums\TahapServis::Penyerahan)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if ($servis->status_pembayaran !== \App\Enums\StatusPembayaran::Lunas)
                <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
                    <h2 class="text-base font-semibold text-on-surface">Catat Pembayaran Pelunasan</h2>
                    <form method="POST" action="{{ route('admin.servis.penyerahan.pelunasan', $servis) }}" class="flex flex-col gap-3">
                        @csrf
                        <div>
                            <label for="nominal" class="block text-xs font-semibold text-on-surface">Nominal Pelunasan (Rp)</label>
                            <input id="nominal" name="nominal" type="number" min="0" value="{{ old('nominal', $ringkasan['sisa_bayar']) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm tabular-nums">
                        </div>
                        <div>
                            <label for="metode" class="block text-xs font-semibold text-on-surface">Metode Pembayaran</label>
                            <select id="metode" name="metode" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                                @foreach ($metodes as $metode)
                                    <option value="{{ $metode->value }}" @selected(old('metode') === $metode->value)>{{ $metode->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="catatan" class="block text-xs font-semibold text-on-surface">Catatan (Opsional)</label>
                            <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold">
                                Catat Pelunasan &amp; Tandai Lunas
                            </button>
                        </div>
                    </form>
                </article>
            @endif

            <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-on-surface">Selesaikan Servis</h2>
                    <p class="mt-1 text-xs text-on-surface-variant">
                        Servis hanya dapat dipindahkan ke tahap <strong>Selesai</strong> setelah status pembayaran <strong>Lunas</strong>. Masa garansi dimulai dan data keuangan dikunci setelah selesai.
                    </p>
                </div>
                <form method="POST" action="{{ route('admin.servis.penyerahan.selesai', $servis) }}" class="flex justify-end">
                    @csrf
                    <button
                        type="submit"
                        @disabled($servis->status_pembayaran !== \App\Enums\StatusPembayaran::Lunas)
                        class="px-5 py-2.5 rounded-lg bg-success text-on-success text-sm font-semibold disabled:opacity-50"
                    >
                        Serahkan Unit &amp; Selesaikan Servis
                    </button>
                </form>
            </article>
        </div>
    @endif

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Pembayaran</h2>
        @if ($servis->pembayarans->isEmpty())
            <p class="text-sm text-on-surface-variant">Belum ada pembayaran tercatat.</p>
        @else
            <div class="divide-y divide-outline-variant text-sm">
                @foreach ($servis->pembayarans as $bayar)
                    <div class="py-2 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-semibold">{{ $bayar->jenis->label() }}</span>
                            <span class="text-xs text-on-surface-variant">({{ $bayar->metode->label() }}) • dicatat oleh {{ $bayar->dicatatOleh?->name }}</span>
                        </div>
                        <span class="font-semibold tabular-nums">Rp {{ number_format($bayar->nominal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </article>
</x-admin-layout>
