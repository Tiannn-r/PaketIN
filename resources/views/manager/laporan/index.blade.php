@extends('layouts.admin')

@section('judul', 'Laporan Pengiriman')
@section('title', 'Laporan Pengiriman')
@section('subtitle', $tanggalMulai . ' â€“ ' . $tanggalSelesai)

@section('actions')
    <a href="{{ route('manager.dashboard') }}" class="px-3.5 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#1E293B] hover:bg-[#F8FAFC] text-sm font-semibold transition-colors">
        Kembali
    </a>
    <button type="button"
            class="px-4 py-2 rounded-md bg-[#D48D2A] hover:bg-[#B8761F] text-white text-sm font-semibold transition-colors cursor-pointer"
            data-open-report-modal>
        Filter
    </button>
@endsection

@section('isi')
    <div class="space-y-6">
        {{-- 1. LAPORAN PENGIRIMAN --}}
        <section class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-[#DFE4EA]">
                <h2 class="text-sm font-bold text-[#0F2137]">1. Ringkasan Pengiriman</h2>
                <p class="text-xs text-[#52606D] mt-0.5">Periode: {{ $tanggalMulai }} â€“ {{ $tanggalSelesai }}</p>
            </div>

            <div data-pagination data-page-size="10">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[420px] text-left border-collapse">
                        <thead class="bg-[#F8FAFC] border-b border-[#DFE4EA]">
                            <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Jumlah Paket</th>
                            </tr>
                        </thead>

                        <tbody data-page-items class="divide-y divide-[#DFE4EA] text-sm">
                            @forelse ($laporanPengiriman as $item)
                                @php
                                    $badgeClass = match ($item['status']) {
                                        'Terkirim' => 'bg-[#E6F4EA] text-[#135D33]',
                                        'Dikirim' => 'bg-[#E8F0FE] text-[#1B4B98]',
                                        'Diterima', 'Transit' => 'bg-[#FEF3C7] text-[#92400E]',
                                        'Gagal Kirim', 'Retur' => 'bg-[#FEE2E2] text-[#991B1B]',
                                        default => 'bg-slate-100 text-[#1E293B]',
                                    };
                                @endphp
                                <tr data-page-item class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">{{ $item['status'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold tabular-nums text-[#1E293B]">{{ $item['jumlah'] }}</td>
                                </tr>
                            @empty
                                <tr data-page-item>
                                    <td colspan="2" class="px-4 py-8 text-center text-sm text-[#52606D]">
                                        Tidak ada data pengiriman pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot class="bg-[#F8FAFC] border-t border-[#DFE4EA]">
                            <tr class="text-sm font-bold text-[#0F2137]">
                                <th class="px-4 py-3">Total Paket</th>
                                <th class="px-4 py-3 text-right tabular-nums">{{ $laporanPengiriman->sum('jumlah') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="table-pagination" data-pagination-controls></div>
            </div>
        </section>

        {{-- 2. PENDAPATAN PER ZONA --}}
        <section class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-[#DFE4EA]">
                <h2 class="text-sm font-bold text-[#0F2137]">2. Pendapatan per Zona</h2>
                <p class="text-xs text-[#52606D] mt-0.5">Periode: {{ $tanggalMulai }} â€“ {{ $tanggalSelesai }}</p>
            </div>

            <div data-pagination data-page-size="10">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[480px] text-left border-collapse">
                        <thead class="bg-[#F8FAFC] border-b border-[#DFE4EA]">
                            <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
                                <th class="px-4 py-3">Zona</th>
                                <th class="px-4 py-3 text-right">Jumlah Paket</th>
                                <th class="px-4 py-3 text-right">Total Pendapatan</th>
                            </tr>
                        </thead>

                        <tbody data-page-items class="divide-y divide-[#DFE4EA] text-sm">
                            @forelse ($pendapatanPerZona as $item)
                                <tr data-page-item class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 font-mono text-xs font-semibold text-[#0F2137]">Zona {{ $item->zona }}</td>
                                    <td class="px-4 py-3 text-right tabular-nums text-[#1E293B]">{{ $item->jumlah_paket }}</td>
                                    <td class="px-4 py-3 text-right font-semibold tabular-nums text-[#0F2137]">Rp{{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr data-page-item>
                                    <td colspan="3" class="px-4 py-8 text-center text-sm text-[#52606D]">
                                        Tidak ada paket pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot class="bg-[#F8FAFC] border-t border-[#DFE4EA]">
                            <tr class="text-sm font-bold text-[#0F2137]">
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3 text-right tabular-nums">{{ $pendapatanPerZona->sum('jumlah_paket') }}</th>
                                <th class="px-4 py-3 text-right tabular-nums">Rp{{ number_format($pendapatanPerZona->sum('total_pendapatan'), 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="table-pagination" data-pagination-controls></div>
            </div>
        </section>

        {{-- 3. REKAP COD --}}
        <section class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-[#DFE4EA]">
                <h2 class="text-sm font-bold text-[#0F2137]">3. Rekap COD per Kurir</h2>
                <p class="text-xs text-[#52606D] mt-0.5">Paket COD berstatus Terkirim sampai hari ini.</p>
            </div>

            <div data-pagination data-page-size="10">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[580px] text-left border-collapse">
                        <thead class="bg-[#F8FAFC] border-b border-[#DFE4EA]">
                            <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
                                <th class="px-4 py-3">Kode Kurir</th>
                                <th class="px-4 py-3">Nama Kurir</th>
                                <th class="px-4 py-3 text-right">COD Belum Disetor</th>
                                <th class="px-4 py-3 text-right">COD Sudah Disetor</th>
                            </tr>
                        </thead>

                        <tbody data-page-items class="divide-y divide-[#DFE4EA] text-sm">
                            @forelse ($rekapCodPerKurir as $item)
                                <tr data-page-item class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 font-mono text-xs font-semibold text-[#0F2137]">{{ $item->kode }}</td>
                                    <td class="px-4 py-3 font-semibold text-[#1E293B]">{{ $item->nama }}</td>
                                    <td class="px-4 py-3 text-right font-semibold tabular-nums text-[#92400E]">Rp{{ number_format($item->cod_belum_disetor, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right font-semibold tabular-nums text-[#135D33]">Rp{{ number_format($item->cod_sudah_disetor, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr data-page-item>
                                    <td colspan="4" class="px-4 py-8 text-center text-sm text-[#52606D]">
                                        Belum ada data kurir.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-pagination" data-pagination-controls></div>
            </div>
        </section>
    </div>

    {{-- MODAL FILTER PERIODE --}}
    <div
        class="form-modal-backdrop"
        id="reportFilterModal"
        data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
        aria-hidden="true"
        hidden
    >
        <section class="w-full max-w-md bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="reportModalTitle">
            <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-[#DFE4EA]">
                <div>
                    <h2 id="reportModalTitle" class="text-lg font-bold text-[#0F2137]">Filter Periode</h2>
                    <p class="text-xs text-[#52606D] mt-0.5">Pilih rentang tanggal.</p>
                </div>

                <button type="button" class="w-8 h-8 flex items-center justify-center rounded-md border border-[#DFE4EA] text-[#52606D] hover:bg-[#F8FAFC] cursor-pointer" data-close-report-modal aria-label="Tutup">&times;</button>
            </div>

            <form method="GET" action="{{ route('manager.laporan.index') }}" id="reportFilterForm" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggalMulai" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Tanggal Mulai</label>
                        <input
                            type="date"
                            id="tanggalMulai"
                            name="tanggal_mulai"
                            value="{{ old('tanggal_mulai', $tanggalMulai) }}"
                            required
                            class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2137] focus:ring-1 focus:ring-[#0F2137]"
                        >
                        @error('tanggal_mulai')
                            <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggalSelesai" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Tanggal Selesai</label>
                        <input
                            type="date"
                            id="tanggalSelesai"
                            name="tanggal_selesai"
                            value="{{ old('tanggal_selesai', $tanggalSelesai) }}"
                            required
                            class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2137] focus:ring-1 focus:ring-[#0F2137]"
                        >
                        @error('tanggal_selesai')
                            <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                    <button type="button" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F8FAFC] text-sm font-semibold cursor-pointer" data-close-report-modal>
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-md bg-[#D48D2A] hover:bg-[#B8761F] text-white text-sm font-semibold transition-colors cursor-pointer">
                        Terapkan
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
