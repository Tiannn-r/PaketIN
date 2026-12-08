@extends('layouts.admin')

@section('judul', 'Data Pelanggan')
@section('title', 'Data Pelanggan')
@section('subtitle', 'Direktori pengirim PaketIN')

@section('actions')
    @if (request()->user()->role === 'admin')
        <button type="button"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer"
                data-open-customer-modal>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
            <span>Tambah</span>
        </button>
    @endif
@endsection

@section('isi')
    <div data-pagination data-page-size="10" class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left border-collapse">
                <thead class="bg-[#F7F8FA] border-b border-[#DFE4EA]">
                    <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Telepon</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3">Kota</th>
                        @if (request()->user()->role === 'admin')
                            <th class="px-4 py-3 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody data-page-items class="divide-y divide-[#DFE4EA] text-sm">
                    @forelse ($daftar as $p)
                        <tr data-page-item class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3.5 font-semibold text-[#0F2942]">{{ $p->nama }}</td>
                            <td class="px-4 py-3.5 text-[#1E293B] whitespace-nowrap">{{ $p->telepon }}</td>
                            <td class="px-4 py-3.5 text-[#52606D]">{{ $p->alamat }}</td>
                            <td class="px-4 py-3.5 text-[#52606D] whitespace-nowrap">{{ $p->kota }}</td>
                            @if (request()->user()->role === 'admin')
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <button
                                        type="button"
                                        class="px-3 py-1.5 text-xs font-semibold text-[#0F2942] border border-[#DFE4EA] rounded-md bg-white hover:bg-[#F7F8FA] transition-colors cursor-pointer"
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
                    @empty
                        <tr>
                            <td colspan="{{ request()->user()->role === 'admin' ? 5 : 4 }}" class="px-4 py-10 text-center text-sm text-[#52606D]">
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-pagination" data-pagination-controls></div>
    </div>

    @if (request()->user()->role === 'admin')
        <div
            class="form-modal-backdrop"
            id="customerModal"
            data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
            aria-hidden="true"
            hidden
        >
            <section class="w-full max-w-md bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="customerModalTitle">
                <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-[#DFE4EA]">
                    <div>
                        <h2 id="customerModalTitle" class="text-lg font-bold text-[#0F2942]">Tambah Pelanggan</h2>
                        <p id="customerModalDescription" class="text-xs text-[#52606D] mt-0.5">Informasi pelanggan</p>
                    </div>
                    <button type="button" class="w-8 h-8 flex items-center justify-center rounded-md border border-[#DFE4EA] text-[#52606D] hover:bg-[#F7F8FA] cursor-pointer" data-close-customer-modal aria-label="Tutup">&times;</button>
                </div>

                <form
                    id="customerForm"
                    method="POST"
                    action="{{ route('pelanggan.store') }}"
                    data-store-url="{{ route('pelanggan.store') }}"
                    class="space-y-4"
                >
                    @csrf
                    <input type="hidden" name="_method" id="customerMethod" value="PUT" disabled>
                    <input type="hidden" name="_customer_id" id="customerId" value="{{ old('_customer_id') }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customerName" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Nama</label>
                            <input type="text" id="customerName" name="nama" value="{{ old('nama') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('nama')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div>
                            <label for="customerPhone" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Telepon</label>
                            <input type="text" id="customerPhone" name="telepon" value="{{ old('telepon') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('telepon')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div>
                            <label for="customerAddress" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Alamat</label>
                            <input type="text" id="customerAddress" name="alamat" value="{{ old('alamat') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('alamat')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div>
                            <label for="customerCity" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Kota</label>
                            <input type="text" id="customerCity" name="kota" value="{{ old('kota') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('kota')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                        <button type="button" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F7F8FA] text-sm font-semibold cursor-pointer" data-close-customer-modal>Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer">Simpan</button>
                    </div>
                </form>
            </section>
        </div>
    @endif
@endsection
