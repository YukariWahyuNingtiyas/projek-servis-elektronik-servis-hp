<x-admin-layout title="Manajemen Akun — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Manajemen Akun</h1>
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

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4" x-data="{ role: '{{ old('role', 'teknisi') }}' }">
        <h2 class="text-base font-semibold text-on-surface">Tambah Akun Baru</h2>
        <form method="POST" action="{{ route('admin.akun.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf

            <div>
                <label for="role" class="block text-xs font-semibold text-on-surface">Peran Pengguna</label>
                <select id="role" name="role" x-model="role" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    <option value="teknisi">Teknisi</option>
                    <option value="pelanggan">Pelanggan</option>
                </select>
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold text-on-surface">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: Dimas Pratama" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-on-surface">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="nama@contoh.com" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
            </div>

            <div x-show="role === 'teknisi'">
                <label for="jabatan" class="block text-xs font-semibold text-on-surface">Jabatan Teknisi</label>
                <select id="jabatan" name="jabatan" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    @foreach ($jabatans as $jabatan)
                        <option value="{{ $jabatan->value }}" @selected(old('jabatan') === $jabatan->value)>{{ $jabatan->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="whatsapp" class="block text-xs font-semibold text-on-surface">
                    No. WhatsApp <span x-show="role === 'pelanggan'" class="text-error">(Wajib)</span>
                </label>
                <input id="whatsapp" name="whatsapp" type="tel" value="{{ old('whatsapp') }}" placeholder="08xxxxxxxxxx" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-on-surface">Password Sementara</label>
                <input id="password" name="password" type="password" required placeholder="Minimal 8 karakter" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
            </div>

            <div class="md:col-span-3 flex justify-end">
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">person_add</span>
                    <span>Simpan Akun</span>
                </button>
            </div>
        </form>
    </section>

    <section class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.akun.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $roleFilter === '' ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface border-outline-variant' }}">Semua</a>
        <a href="{{ route('admin.akun.index', ['role' => 'teknisi']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $roleFilter === 'teknisi' ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface border-outline-variant' }}">Teknisi</a>
        <a href="{{ route('admin.akun.index', ['role' => 'pelanggan']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $roleFilter === 'pelanggan' ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface border-outline-variant' }}">Pelanggan</a>
    </section>

    <section class="rounded-xl bg-white border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-low border-b border-outline-variant text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Jabatan Teknisi</th>
                        <th class="px-4 py-3">No. WhatsApp</th>
                        <th class="px-4 py-3">Status Akun</th>
                        <th class="px-4 py-3">Status Password</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($akuns as $akun)
                        <tr>
                            <td class="px-4 py-3 font-semibold {{ ! $akun->is_active ? 'text-on-surface-variant line-through' : '' }}">{{ $akun->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $akun->email }}</td>
                            <td class="px-4 py-3 capitalize">{{ $akun->roles->first()?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $akun->jabatan?->label() ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $akun->whatsapp ?? '—' }}</td>
                            <td class="px-4 py-3 text-xs">
                                @if ($akun->is_active)
                                    <x-status-badge variant="success" icon="check_circle" label="Aktif" />
                                @else
                                    <x-status-badge variant="error" icon="block" label="Nonaktif" />
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if ($akun->must_change_password)
                                    <span class="text-warning font-semibold">Wajib Ganti</span>
                                @else
                                    <span class="text-success font-semibold">Aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.akun.toggle-status', $akun) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold {{ $akun->is_active ? 'text-error hover:underline' : 'text-primary hover:underline' }}">
                                        {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-sm text-on-surface-variant">Belum ada akun teknisi atau pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($akuns->hasPages())
            <div class="p-4 border-t border-outline-variant">
                {{ $akuns->links() }}
            </div>
        @endif
    </section>
</x-admin-layout>
