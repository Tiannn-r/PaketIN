@extends('layouts.admin')

@section('judul', 'Data Kurir')
@section('title', 'Data Kurir')
@section('subtitle', 'Armada dan status kurir')

@section('actions')
    @if (request()->user()->role === 'admin')
        <button type="button"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer"
                data-open-courier-modal>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
            <span>Tambah</span>
        </button>
    @endif
@endsection

@section('isi')
    @if (session('akun_baru'))
        <div class="mb-5 p-4 rounded-lg bg-[#E8F0FE] border border-[#BFDBFE] text-[#1B4B98] text-sm space-y-1">
            <p class="font-semibold">Akun kurir siap dipakai. Catat password sementara ini.</p>
            <p>Kode kurir: <strong class="font-mono">{{ session('akun_baru')['kode'] }}</strong></p>
            <p>Password sementara: <strong class="font-mono">{{ session('akun_baru')['password'] }}</strong></p>
        </div>
    @endif

    <div data-pagination data-page-size="10" class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left border-collapse">
                <thead class="bg-[#F7F8FA] border-b border-[#DFE4EA]">
                    <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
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

                <tbody data-page-items class="divide-y divide-[#DFE4EA] text-sm">
                    @forelse ($daftarKurir as $kurir)
                        <tr data-page-item class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3.5 font-mono text-xs font-semibold text-[#0F2942] whitespace-nowrap">{{ $kurir->kode }}</td>
                            <td class="px-4 py-3.5 font-semibold text-[#1E293B]">{{ $kurir->nama }}</td>
                            <td class="px-4 py-3.5 text-[#52606D] whitespace-nowrap">{{ $kurir->telepon }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $kurir->status ? 'bg-[#E6F4EA] text-[#135D33]' : 'bg-[#FEE2E2] text-[#991B1B]' }}">
                                    {{ $kurir->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right font-medium tabular-nums text-[#1E293B]">{{ $kurir->jumlah_paket_dikirim }}</td>

                            @if (request()->user()->role === 'admin')
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                class="px-2.5 py-1.5 text-xs font-semibold text-[#0F2942] border border-[#DFE4EA] rounded-md bg-white hover:bg-[#F7F8FA] transition-colors cursor-pointer"
                                                data-open-courier-modal
                                                data-kurir-id="{{ $kurir->getKey() }}"
                                                data-update-url="{{ route('kurir.update', $kurir) }}"
                                                data-name="{{ $kurir->nama }}"
                                                data-phone="{{ $kurir->telepon }}">Ubah</button>

                                        @if ($kurir->status)
                                            <form method="POST" action="{{ route('kurir.nonaktifkan', $kurir) }}" class="m-0">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1.5 text-xs font-semibold text-[#991B1B] border border-[#DFE4EA] rounded-md bg-white hover:bg-[#FEE2E2] transition-colors cursor-pointer">Nonaktifkan</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('kurir.aktifkan', $kurir) }}" class="m-0">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1.5 text-xs font-semibold text-[#135D33] border border-[#DFE4EA] rounded-md bg-white hover:bg-[#E6F4EA] transition-colors cursor-pointer">Aktifkan</button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('kurir.reset', $kurir) }}" onsubmit="return confirm('Reset password kurir ini?')" class="m-0">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1.5 text-xs font-semibold text-[#52606D] border border-[#DFE4EA] rounded-md bg-white hover:bg-[#F7F8FA] transition-colors cursor-pointer">Reset</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ request()->user()->role === 'admin' ? 6 : 5 }}" class="px-4 py-10 text-center text-sm text-[#52606D]">
                                Belum ada data kurir.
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
            id="courierModal"
            data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
            aria-hidden="true"
            hidden
        >
            <section class="w-full max-w-md bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="courierModalTitle">
                <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-[#DFE4EA]">
                    <div>
                        <h2 id="courierModalTitle" class="text-lg font-bold text-[#0F2942]">Tambah Kurir</h2>
                        <p id="courierModalDescription" class="text-xs text-[#52606D] mt-0.5">Informasi kurir</p>
                    </div>
                    <button type="button" class="w-8 h-8 flex items-center justify-center rounded-md border border-[#DFE4EA] text-[#52606D] hover:bg-[#F7F8FA] cursor-pointer" data-close-courier-modal aria-label="Tutup">&times;</button>
                </div>

                <form
                    id="courierForm"
                    method="POST"
                    action="{{ route('kurir.store') }}"
                    data-store-url="{{ route('kurir.store') }}"
                    class="space-y-4"
                >
                    @csrf
                    <input type="hidden" name="_method" id="courierMethod" value="PUT" disabled>
                    <input type="hidden" name="_courier_id" id="courierId" value="{{ old('_courier_id') }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="courierName" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Nama</label>
                            <input type="text" id="courierName" name="nama" value="{{ old('nama') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('nama')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div>
                            <label for="courierPhone" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Telepon</label>
                            <input type="text" id="courierPhone" name="telepon" value="{{ old('telepon') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('telepon')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <p id="courierModalNote" class="text-xs text-[#52606D]">
                        Kode dan password sementara dibuat otomatis.
                    </p>

                    <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                        <button type="button" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F7F8FA] text-sm font-semibold cursor-pointer" data-close-courier-modal>Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer">Simpan</button>
                    </div>
                </form>
            </section>
        </div>
    @endif
@endsection
