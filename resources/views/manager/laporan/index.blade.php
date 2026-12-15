@extends('layouts.admin')

@section('judul', 'Laporan Pengiriman')
@section('title', 'Laporan Pengiriman')
@section('subtitle', 'Periode ' . $tanggalMulai . ' sampai ' . $tanggalSelesai)

@section('actions')
    <x-button variant="secondary" :href="route('manager.dashboard')">Kembali</x-button>
    <x-button variant="primary" data-open-report-modal>Filter periode</x-button>
@endsection

@section('isi')
    <div class="space-y-6">
        {{-- 1. RINGKASAN PENGIRIMAN --}}
        <x-card title="Ringkasan Pengiriman" :subtitle="'Periode: ' . $tanggalMulai . ' – ' . $tanggalSelesai" :padded="false">
            @if ($laporanPengiriman->isEmpty())
                <x-empty-state
                    title="Belum ada data pengiriman"
                    description="Tidak ada paket masuk pada rentang tanggal ini. Ubah filter periode untuk melihat data lain."
                />
            @else
                {{-- Mobile Cards (< md) --}}
                <div class="divide-y divide-line md:hidden">
                    @foreach ($laporanPengiriman as $item)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                            <x-status-badge :status="$item['status']" />
                            <span class="font-semibold tabular-nums text-navy-900">{{ number_format($item['jumlah'], 0, ',', '.') }} paket</span>
                        </div>
                    @endforeach
                    <div class="px-5 py-3.5 bg-bg flex items-center justify-between gap-3 text-sm font-bold text-navy-900">
                        <span>Total paket</span>
                        <span class="tabular-nums">{{ number_format($laporanPengiriman->sum('jumlah'), 0, ',', '.') }} paket</span>
                    </div>
                </div>

                {{-- Desktop Table (>= md) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-bg border-b border-line">
                            <tr class="text-xs font-semibold text-muted">
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Jumlah paket</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-line text-sm">
                            @foreach ($laporanPengiriman as $item)
                                <tr class="hover:bg-bg transition-colors">
                                    <td class="px-5 py-3">
                                        <x-status-badge :status="$item['status']" />
                                    </td>
                                    <td class="px-5 py-3 text-right font-semibold tabular-nums text-ink">{{ number_format($item['jumlah'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="bg-bg border-t border-line">
                            <tr class="text-sm font-bold text-navy-900">
                                <th class="px-5 py-3">Total paket</th>
                                <th class="px-5 py-3 text-right tabular-nums">{{ number_format($laporanPengiriman->sum('jumlah'), 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </x-card>

        {{-- 2. PENDAPATAN PER ZONA --}}
        <x-card title="Pendapatan per Zona" :subtitle="'Periode: ' . $tanggalMulai . ' – ' . $tanggalSelesai" :padded="false">
            @if ($pendapatanPerZona->isEmpty())
                <x-empty-state
                    title="Belum ada pendapatan pada periode ini"
                    description="Pendapatan ongkir per zona akan tampil setelah ada paket di periode terpilih."
                />
            @else
                {{-- Mobile Cards (< md) --}}
                <div class="divide-y divide-line md:hidden">
                    @foreach ($pendapatanPerZona as $item)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <span class="font-mono text-xs font-semibold text-navy-900 block">Zona {{ $item->zona }}</span>
                                <span class="text-xs text-muted tabular-nums">{{ number_format($item->jumlah_paket, 0, ',', '.') }} paket</span>
                            </div>
                            <strong class="text-sm font-semibold tabular-nums text-navy-900">Rp{{ number_format($item->total_pendapatan, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                    <div class="px-5 py-3.5 bg-bg flex items-center justify-between gap-3 text-sm font-bold text-navy-900">
                        <span>Total ({{ number_format($pendapatanPerZona->sum('jumlah_paket'), 0, ',', '.') }} paket)</span>
                        <span class="tabular-nums">Rp{{ number_format($pendapatanPerZona->sum('total_pendapatan'), 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Desktop Table (>= md) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-bg border-b border-line">
                            <tr class="text-xs font-semibold text-muted">
                                <th class="px-5 py-3">Zona</th>
                                <th class="px-5 py-3 text-right">Jumlah paket</th>
                                <th class="px-5 py-3 text-right">Total pendapatan</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-line text-sm">
                            @foreach ($pendapatanPerZona as $item)
                                <tr class="hover:bg-bg transition-colors">
                                    <td class="px-5 py-3 font-mono text-xs font-semibold text-navy-900">Zona {{ $item->zona }}</td>
                                    <td class="px-5 py-3 text-right tabular-nums text-ink">{{ number_format($item->jumlah_paket, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right font-semibold tabular-nums text-navy-900">Rp{{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="bg-bg border-t border-line">
                            <tr class="text-sm font-bold text-navy-900">
                                <th class="px-5 py-3">Total</th>
                                <th class="px-5 py-3 text-right tabular-nums">{{ number_format($pendapatanPerZona->sum('jumlah_paket'), 0, ',', '.') }}</th>
                                <th class="px-5 py-3 text-right tabular-nums">Rp{{ number_format($pendapatanPerZona->sum('total_pendapatan'), 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </x-card>

        {{-- 3. REKAP COD PER KURIR --}}
        <x-card title="Rekap COD per Kurir" subtitle="Paket COD berstatus Terkirim sampai hari ini." :padded="false">
            @if ($rekapCodPerKurir->isEmpty())
                <x-empty-state
                    title="Belum ada data kurir"
                    description="Rekap setoran COD per kurir akan muncul setelah ada data kurir."
                />
            @else
                {{-- Mobile Cards (< md) --}}
                <div class="divide-y divide-line md:hidden">
                    @foreach ($rekapCodPerKurir as $item)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="font-semibold text-ink">{{ $item->nama }}</span>
                                <span class="font-mono text-xs font-semibold text-navy-900 shrink-0">{{ $item->kode }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div class="p-2.5 rounded-control bg-bg border border-line">
                                    <span class="block text-muted">Belum disetor</span>
                                    <strong class="block mt-0.5 tabular-nums text-warning-text">Rp{{ number_format($item->cod_belum_disetor, 0, ',', '.') }}</strong>
                                </div>
                                <div class="p-2.5 rounded-control bg-bg border border-line">
                                    <span class="block text-muted">Sudah disetor</span>
                                    <strong class="block mt-0.5 tabular-nums text-success-text">Rp{{ number_format($item->cod_sudah_disetor, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Desktop Table (>= md) --}}
                <div class="hidden md:block" data-pagination data-page-size="10">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-bg border-b border-line">
                                <tr class="text-xs font-semibold text-muted">
                                    <th class="px-5 py-3">Kode kurir</th>
                                    <th class="px-5 py-3">Nama kurir</th>
                                    <th class="px-5 py-3 text-right">COD belum disetor</th>
                                    <th class="px-5 py-3 text-right">COD sudah disetor</th>
                                </tr>
                            </thead>

                            <tbody data-page-items class="divide-y divide-line text-sm">
                                @foreach ($rekapCodPerKurir as $item)
                                    <tr data-page-item class="hover:bg-bg transition-colors">
                                        <td class="px-5 py-3 font-mono text-xs font-semibold text-navy-900 whitespace-nowrap">{{ $item->kode }}</td>
                                        <td class="px-5 py-3 font-semibold text-ink">{{ $item->nama }}</td>
                                        <td class="px-5 py-3 text-right font-semibold tabular-nums text-warning-text">Rp{{ number_format($item->cod_belum_disetor, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3 text-right font-semibold tabular-nums text-success-text">Rp{{ number_format($item->cod_sudah_disetor, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="table-pagination" data-pagination-controls></div>
                </div>
            @endif
        </x-card>
    </div>

    {{-- MODAL FILTER PERIODE --}}
    <div
        class="form-modal-backdrop"
        id="reportFilterModal"
        data-ui-modal
        data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
        aria-hidden="true"
        hidden
    >
        <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-md bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="reportModalTitle">
            <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-line">
                <div>
                    <h2 id="reportModalTitle" class="text-lg font-bold text-navy-900">Filter Periode</h2>
                    <p class="text-xs text-muted mt-0.5">Pilih rentang tanggal laporan.</p>
                </div>

                <button type="button" class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" data-close-report-modal aria-label="Tutup dialog">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            <form method="GET" action="{{ route('manager.laporan.index') }}" id="reportFilterForm" class="space-y-4" data-submit-guard>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-field
                        id="tanggalMulai"
                        name="tanggal_mulai"
                        type="date"
                        label="Tanggal mulai"
                        :value="$tanggalMulai"
                        required
                    />

                    <x-field
                        id="tanggalSelesai"
                        name="tanggal_selesai"
                        type="date"
                        label="Tanggal selesai"
                        :value="$tanggalSelesai"
                        required
                    />
                </div>

                <div class="flex flex-wrap justify-end gap-2 pt-4 border-t border-line">
                    <x-button variant="secondary" data-close-report-modal>Batal</x-button>
                    <x-button type="submit" variant="primary" data-submit-button data-processing-text="Menerapkan...">Terapkan</x-button>
                </div>
            </form>
        </section>
    </div>
@endsection
