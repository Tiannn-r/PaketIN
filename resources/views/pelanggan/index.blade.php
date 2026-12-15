@extends('layouts.admin')

@section('judul', 'Data Pelanggan')
@section('title', 'Data Pelanggan')
@section('subtitle', 'Direktori pengirim PaketIN')

@section('actions')
    @if (request()->user()->role === 'admin')
        <x-button variant="primary" data-open-customer-modal>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
            <span>Tambah</span>
        </x-button>
    @endif
@endsection

@section('isi')
    <div class="space-y-4">
        {{-- Search Bar --}}
        <x-card :padded="false">
            <form method="GET" action="{{ route('pelanggan.index') }}" class="p-4 sm:p-5 flex flex-col sm:flex-row gap-2.5">
                <div class="flex-1 min-w-0">
                    <label for="searchPelanggan" class="sr-only">Cari nama, telepon, alamat, atau kota pelanggan</label>
                    <input
                        type="search"
                        id="searchPelanggan"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari nama, telepon, atau kota..."
                        class="w-full min-h-[44px] sm:min-h-[40px] px-3.5 text-sm border border-line rounded-control bg-surface text-ink placeholder:text-muted focus:border-navy-900"
                    >
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <x-button type="submit" variant="secondary" class="flex-1 sm:flex-initial">Cari</x-button>
                    @if ($q !== '')
                        <x-button variant="ghost" :href="route('pelanggan.index')">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if ($daftar->isEmpty())
            <x-card>
                @if ($totalSemuaPelanggan === 0)
                    <x-empty-state
                        title="Belum ada pelanggan"
                        description="Tambahkan data pelanggan pertama untuk mempercepat pencatatan pengiriman."
                    >
                        @if (request()->user()->role === 'admin')
                            <x-slot:action>
                                <x-button variant="primary" size="sm" data-open-customer-modal>Tambah Pelanggan</x-button>
                            </x-slot:action>
                        @endif
                    </x-empty-state>
                @else
                    <x-empty-state
                        title="Pelanggan tidak ditemukan"
                        description="Tidak ada pelanggan yang cocok dengan pencarian Anda."
                    >
                        <x-slot:action>
                            <x-button variant="secondary" size="sm" :href="route('pelanggan.index')">Reset pencarian</x-button>
                        </x-slot:action>
                    </x-empty-state>
                @endif
            </x-card>
        @else
            {{-- Mobile Cards (< md) --}}
            <div class="space-y-3 md:hidden">
                @foreach ($daftar as $p)
                    <div class="bg-surface border border-line rounded-card p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-semibold text-navy-900 truncate">{{ $p->nama }}</p>
                                <p class="text-xs text-muted mt-0.5">{{ $p->telepon }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-badge bg-bg border border-line text-xs font-medium text-muted shrink-0">{{ $p->kota ?: '-' }}</span>
                        </div>

                        <p class="text-xs text-muted leading-relaxed">{{ $p->alamat ?: '-' }}</p>

                        @if (request()->user()->role === 'admin')
                            <div class="pt-2.5 border-t border-line flex justify-end">
                                <x-button
                                    variant="secondary"
                                    size="sm"
                                    data-open-customer-modal
                                    data-customer-id="{{ $p->getKey() }}"
                                    data-update-url="{{ route('pelanggan.update', $p) }}"
                                    data-name="{{ $p->nama }}"
                                    data-phone="{{ $p->telepon }}"
                                    data-address="{{ $p->alamat }}"
                                    data-city="{{ $p->kota }}"
                                >Ubah</x-button>
                            </div>
                        @endif
                    </div>
                @endforeach

                <x-card :padded="false">
                    {{ $daftar->links('components.pagination') }}
                </x-card>
            </div>

            {{-- Desktop Table (>= md) --}}
            <x-card :padded="false" class="hidden md:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-bg border-b border-line">
                            <tr class="text-xs font-semibold text-muted">
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Telepon</th>
                                <th class="px-4 py-3">Alamat</th>
                                <th class="px-4 py-3">Kota</th>
                                @if (request()->user()->role === 'admin')
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line text-sm">
                            @foreach ($daftar as $p)
                                <tr class="hover:bg-bg transition-colors">
                                    <td class="px-4 py-3.5 font-semibold text-navy-900">{{ $p->nama }}</td>
                                    <td class="px-4 py-3.5 text-ink whitespace-nowrap">{{ $p->telepon }}</td>
                                    <td class="px-4 py-3.5 text-muted">{{ $p->alamat ?: '-' }}</td>
                                    <td class="px-4 py-3.5 text-muted whitespace-nowrap">{{ $p->kota ?: '-' }}</td>
                                    @if (request()->user()->role === 'admin')
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                            <button
                                                type="button"
                                                class="px-3 py-1.5 text-xs font-semibold text-navy-900 border border-line rounded-control bg-surface hover:bg-bg transition-colors cursor-pointer"
                                                data-open-customer-modal
                                                data-customer-id="{{ $p->getKey() }}"
                                                data-update-url="{{ route('pelanggan.update', $p) }}"
                                                data-name="{{ $p->nama }}"
                                                data-phone="{{ $p->telepon }}"
                                                data-address="{{ $p->alamat }}"
                                                data-city="{{ $p->kota }}"
                                            >Ubah</button>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $daftar->links('components.pagination') }}
            </x-card>
        @endif
    </div>

    @if (request()->user()->role === 'admin')
        <div
            class="form-modal-backdrop"
            id="customerModal"
            data-ui-modal
            data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
            aria-hidden="true"
            hidden
        >
            <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-md bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="customerModalTitle">
                <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-line">
                    <div>
                        <h2 id="customerModalTitle" class="text-lg font-bold text-navy-900">Tambah Pelanggan</h2>
                        <p id="customerModalDescription" class="text-xs text-muted mt-0.5">Informasi pelanggan</p>
                    </div>
                    <button type="button" class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" data-close-customer-modal aria-label="Tutup">&times;</button>
                </div>

                <form
                    id="customerForm"
                    method="POST"
                    action="{{ route('pelanggan.store') }}"
                    data-store-url="{{ route('pelanggan.store') }}"
                    data-submit-guard
                    class="space-y-4"
                >
                    @csrf
                    <input type="hidden" name="_method" id="customerMethod" value="PUT" disabled>
                    <input type="hidden" name="_customer_id" id="customerId" value="{{ old('_customer_id') }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-field
                            id="customerName"
                            name="nama"
                            label="Nama"
                            autocomplete="name"
                            :required="true"
                        />

                        <x-field
                            id="customerPhone"
                            name="telepon"
                            type="tel"
                            inputmode="tel"
                            autocomplete="tel"
                            label="Telepon"
                            :required="true"
                        />
                    </div>

                    <x-field
                        id="customerAddress"
                        name="alamat"
                        type="textarea"
                        rows="3"
                        autocomplete="street-address"
                        label="Alamat"
                    />

                    <x-field
                        id="customerCity"
                        name="kota"
                        autocomplete="address-level2"
                        label="Kota"
                    />

                    <div class="flex justify-end gap-2 pt-4 border-t border-line">
                        <x-button variant="secondary" data-close-customer-modal>Batal</x-button>
                        <x-button type="submit" variant="primary" data-submit-button data-processing-text="Menyimpan...">Simpan pelanggan</x-button>
                    </div>
                </form>
            </section>
        </div>
    @endif
@endsection
