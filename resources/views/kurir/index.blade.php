@extends('layouts.admin')

@section('judul', 'Data Kurir')
@section('title', 'Data Kurir')
@section('subtitle', 'Armada dan status kurir')

@section('actions')
    @if (request()->user()->role === 'admin')
        <x-button variant="primary" data-open-courier-modal>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
            <span>Tambah</span>
        </x-button>
    @endif
@endsection

@section('isi')
    @php
        $adaFilterAktif = $q !== '' || $statusFilter !== '';
    @endphp

    <div class="space-y-4">
        @if (session('akun_baru'))
            <div class="p-4 rounded-card bg-info-bg border border-info-text/20 text-info-text text-sm space-y-1">
                <p class="font-semibold">Akun kurir siap dipakai. Catat password sementara ini.</p>
                <p>Kode kurir: <strong class="font-mono">{{ session('akun_baru')['kode'] }}</strong></p>
                <p>Password sementara: <strong class="font-mono">{{ session('akun_baru')['password'] }}</strong></p>
            </div>
        @endif

        {{-- Search & Status Filter --}}
        <x-card :padded="false">
            <div class="p-4 sm:p-5 space-y-4">
                <form method="GET" action="{{ route('kurir.index') }}" class="flex flex-col sm:flex-row gap-2.5">
                    @if ($statusFilter !== '')
                        <input type="hidden" name="status" value="{{ $statusFilter }}">
                    @endif
                    <div class="flex-1 min-w-0">
                        <label for="searchKurir" class="sr-only">Cari kode, nama, atau telepon kurir</label>
                        <input
                            type="search"
                            id="searchKurir"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari kode, nama, atau telepon..."
                            class="w-full min-h-[44px] sm:min-h-[40px] px-3.5 text-sm border border-line rounded-control bg-surface text-ink placeholder:text-muted focus:border-navy-900"
                        >
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <x-button type="submit" variant="secondary" class="flex-1 sm:flex-initial">Cari</x-button>
                        @if ($adaFilterAktif)
                            <x-button variant="ghost" :href="route('kurir.index')">Reset</x-button>
                        @endif
                    </div>
                </form>

                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter status kurir">
                    <a href="{{ route('kurir.index', array_filter(['q' => $q])) }}"
                       class="min-h-[44px] sm:min-h-[34px] px-3 py-1.5 inline-flex items-center gap-1.5 rounded-badge text-xs font-semibold border transition-colors {{ $statusFilter === '' ? 'bg-navy-900 text-white border-navy-900' : 'bg-surface text-ink border-line hover:bg-bg' }}">
                        <span>Semua</span>
                        <span class="tabular-nums opacity-80">({{ number_format($jumlahAktif + $jumlahNonaktif, 0, ',', '.') }})</span>
                    </a>
                    <a href="{{ route('kurir.index', array_filter(['q' => $q, 'status' => 'aktif'])) }}"
                       class="min-h-[44px] sm:min-h-[34px] px-3 py-1.5 inline-flex items-center gap-1.5 rounded-badge text-xs font-semibold border transition-colors {{ $statusFilter === 'aktif' ? 'bg-navy-900 text-white border-navy-900' : 'bg-surface text-ink border-line hover:bg-bg' }}">
                        <span>Aktif</span>
                        <span class="tabular-nums opacity-80">({{ number_format($jumlahAktif, 0, ',', '.') }})</span>
                    </a>
                    <a href="{{ route('kurir.index', array_filter(['q' => $q, 'status' => 'nonaktif'])) }}"
                       class="min-h-[44px] sm:min-h-[34px] px-3 py-1.5 inline-flex items-center gap-1.5 rounded-badge text-xs font-semibold border transition-colors {{ $statusFilter === 'nonaktif' ? 'bg-navy-900 text-white border-navy-900' : 'bg-surface text-ink border-line hover:bg-bg' }}">
                        <span>Nonaktif</span>
                        <span class="tabular-nums opacity-80">({{ number_format($jumlahNonaktif, 0, ',', '.') }})</span>
                    </a>
                </div>
            </div>
        </x-card>

        @if ($daftarKurir->isEmpty())
            <x-card>
                @if ($totalSemuaKurir === 0)
                    <x-empty-state
                        title="Belum ada kurir"
                        description="Tambahkan kurir pertama untuk mulai menugaskan pengiriman."
                    >
                        @if (request()->user()->role === 'admin')
                            <x-slot:action>
                                <x-button variant="primary" size="sm" data-open-courier-modal>Tambah Kurir</x-button>
                            </x-slot:action>
                        @endif
                    </x-empty-state>
                @else
                    <x-empty-state
                        title="Kurir tidak ditemukan"
                        description="Tidak ada kurir yang cocok dengan kata kunci atau filter status."
                    >
                        <x-slot:action>
                            <x-button variant="secondary" size="sm" :href="route('kurir.index')">Reset filter</x-button>
                        </x-slot:action>
                    </x-empty-state>
                @endif
            </x-card>
        @else
            {{-- Mobile Cards (< md) --}}
            <div class="space-y-3 md:hidden">
                @foreach ($daftarKurir as $kurir)
                    <div class="bg-surface border border-line rounded-card p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="font-mono text-xs font-bold text-navy-900 block">{{ $kurir->kode }}</span>
                                <p class="font-semibold text-ink truncate mt-0.5">{{ $kurir->nama }}</p>
                            </div>
                            <x-status-badge :status="$kurir->status ? 'Aktif' : 'Nonaktif'" />
                        </div>

                        <div class="flex items-center justify-between text-xs text-muted">
                            <span>{{ $kurir->telepon }}</span>
                            <span class="tabular-nums font-medium text-ink">{{ $kurir->jumlah_paket_dikirim }} paket dikirim</span>
                        </div>

                        @if (request()->user()->role === 'admin')
                            <div class="pt-3 border-t border-line flex flex-wrap items-center justify-end gap-2">
                                <x-button
                                    variant="secondary"
                                    size="sm"
                                    data-open-courier-modal
                                    data-kurir-id="{{ $kurir->getKey() }}"
                                    data-update-url="{{ route('kurir.update', $kurir) }}"
                                    data-name="{{ $kurir->nama }}"
                                    data-phone="{{ $kurir->telepon }}"
                                >Ubah</x-button>

                                @if ($kurir->status)
                                    <form
                                        method="POST"
                                        action="{{ route('kurir.nonaktifkan', $kurir) }}"
                                        class="m-0"
                                        data-confirm-title="Nonaktifkan kurir {{ $kurir->kode }}?"
                                        data-confirm-message="Kurir {{ $kurir->nama }} ({{ $kurir->kode }}) tidak dapat login atau menerima penugasan paket baru selama nonaktif. Anda dapat mengaktifkannya kembali kapan saja."
                                        data-confirm-label="Ya, nonaktifkan"
                                    >
                                        @csrf
                                        <x-button type="submit" variant="danger" size="sm">Nonaktifkan</x-button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('kurir.aktifkan', $kurir) }}" class="m-0">
                                        @csrf
                                        <x-button type="submit" variant="secondary" size="sm">Aktifkan</x-button>
                                    </form>
                                @endif

                                <form
                                    method="POST"
                                    action="{{ route('kurir.reset', $kurir) }}"
                                    class="m-0"
                                    data-confirm-title="Reset password {{ $kurir->kode }}?"
                                    data-confirm-message="Password lama milik {{ $kurir->nama }} akan langsung diganti dengan password sementara baru. Sampaikan password baru tersebut agar kurir bisa masuk kembali."
                                    data-confirm-label="Ya, reset password"
                                >
                                    @csrf
                                    <x-button type="submit" variant="danger" size="sm">Reset password</x-button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach

                <x-card :padded="false">
                    {{ $daftarKurir->links('components.pagination') }}
                </x-card>
            </div>

            {{-- Desktop Table (>= md) --}}
            <x-card :padded="false" class="hidden md:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-bg border-b border-line">
                            <tr class="text-xs font-semibold text-muted">
                                <th class="px-4 py-3">Kode</th>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Telepon</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Paket Dikirim</th>
                                @if (request()->user()->role === 'admin')
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-line text-sm">
                            @foreach ($daftarKurir as $kurir)
                                <tr class="hover:bg-bg transition-colors">
                                    <td class="px-4 py-3.5 font-mono text-xs font-semibold text-navy-900 whitespace-nowrap">{{ $kurir->kode }}</td>
                                    <td class="px-4 py-3.5 font-semibold text-ink">{{ $kurir->nama }}</td>
                                    <td class="px-4 py-3.5 text-muted whitespace-nowrap">{{ $kurir->telepon }}</td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <x-status-badge :status="$kurir->status ? 'Aktif' : 'Nonaktif'" />
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-medium tabular-nums text-ink">{{ $kurir->jumlah_paket_dikirim }}</td>

                                    @if (request()->user()->role === 'admin')
                                        <td class="px-4 py-3.5 whitespace-nowrap">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <x-button
                                                    variant="secondary"
                                                    size="sm"
                                                    data-open-courier-modal
                                                    data-kurir-id="{{ $kurir->getKey() }}"
                                                    data-update-url="{{ route('kurir.update', $kurir) }}"
                                                    data-name="{{ $kurir->nama }}"
                                                    data-phone="{{ $kurir->telepon }}"
                                                >Ubah</x-button>

                                                @if ($kurir->status)
                                                    <form
                                                        method="POST"
                                                        action="{{ route('kurir.nonaktifkan', $kurir) }}"
                                                        class="m-0"
                                                        data-confirm-title="Nonaktifkan kurir {{ $kurir->kode }}?"
                                                        data-confirm-message="Kurir {{ $kurir->nama }} ({{ $kurir->kode }}) tidak dapat login atau menerima penugasan paket baru selama nonaktif. Anda dapat mengaktifkannya kembali kapan saja."
                                                        data-confirm-label="Ya, nonaktifkan"
                                                    >
                                                        @csrf
                                                        <x-button type="submit" variant="danger" size="sm">Nonaktifkan</x-button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('kurir.aktifkan', $kurir) }}" class="m-0">
                                                        @csrf
                                                        <x-button type="submit" variant="secondary" size="sm">Aktifkan</x-button>
                                                    </form>
                                                @endif

                                                <form
                                                    method="POST"
                                                    action="{{ route('kurir.reset', $kurir) }}"
                                                    class="m-0"
                                                    data-confirm-title="Reset password {{ $kurir->kode }}?"
                                                    data-confirm-message="Password lama milik {{ $kurir->nama }} akan langsung diganti dengan password sementara baru. Sampaikan password baru tersebut agar kurir bisa masuk kembali."
                                                    data-confirm-label="Ya, reset password"
                                                >
                                                    @csrf
                                                    <x-button type="submit" variant="danger" size="sm">Reset password</x-button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $daftarKurir->links('components.pagination') }}
            </x-card>
        @endif
    </div>

    @if (request()->user()->role === 'admin')
        <div
            class="form-modal-backdrop"
            id="courierModal"
            data-ui-modal
            data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
            aria-hidden="true"
            hidden
        >
            <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-md bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="courierModalTitle">
                <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-line">
                    <div>
                        <h2 id="courierModalTitle" class="text-lg font-bold text-navy-900">Tambah Kurir</h2>
                        <p id="courierModalDescription" class="text-xs text-muted mt-0.5">Informasi kurir</p>
                    </div>
                    <button type="button" class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" data-close-courier-modal aria-label="Tutup">&times;</button>
                </div>

                <form
                    id="courierForm"
                    method="POST"
                    action="{{ route('kurir.store') }}"
                    data-store-url="{{ route('kurir.store') }}"
                    data-submit-guard
                    class="space-y-4"
                >
                    @csrf
                    <input type="hidden" name="_method" id="courierMethod" value="PUT" disabled>
                    <input type="hidden" name="_courier_id" id="courierId" value="{{ old('_courier_id') }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-field
                            id="courierName"
                            name="nama"
                            label="Nama"
                            autocomplete="name"
                            :required="true"
                        />

                        <x-field
                            id="courierPhone"
                            name="telepon"
                            type="tel"
                            inputmode="tel"
                            autocomplete="tel"
                            label="Telepon"
                            :required="true"
                        />
                    </div>

                    <p id="courierModalNote" class="text-xs text-muted">
                        Kode dan password sementara dibuat otomatis setelah disimpan.
                    </p>

                    <div class="flex justify-end gap-2 pt-4 border-t border-line">
                        <x-button variant="secondary" data-close-courier-modal>Batal</x-button>
                        <x-button type="submit" variant="primary" data-submit-button data-processing-text="Menyimpan...">Simpan kurir</x-button>
                    </div>
                </form>
            </section>
        </div>
    @endif
@endsection
