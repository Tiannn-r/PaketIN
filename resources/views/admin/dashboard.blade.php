@extends('layouts.admin')

@section('judul', 'Dashboard Admin')
@section('title', 'Dashboard Admin')
@section('subtitle', $sapaan . ', ' . request()->user()->nama)

@section('actions')
    <x-button variant="primary" data-open-csv-modal aria-haspopup="dialog" aria-controls="csvImportModal">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
        </svg>
        <span>Import CSV</span>
    </x-button>
@endsection

@section('isi')
    @php
        $csvModalAutoOpen = isset($preview) || $errors->any() || session('csv_modal_open');
        $adaPerhatian = ($paketMenungguTransit + $paketGagalKirim + $codBelumDisetor) > 0;
    @endphp

    <div class="space-y-6">
        {{-- KPI Metric Strip --}}
        <section aria-label="Ringkasan metrik">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <x-stat-card label="Total paket" :value="number_format($totalPaket, 0, ',', '.')" />
                <x-stat-card label="Dalam pengiriman" :value="number_format($dalamPengiriman, 0, ',', '.')" />
                <x-stat-card label="Pelanggan" :value="number_format($totalPelanggan, 0, ',', '.')" />
                <x-stat-card label="Kurir aktif" :value="number_format($kurirAktif, 0, ',', '.')" />
            </div>
        </section>

        {{-- Perlu Perhatian --}}
        <section aria-label="Perlu perhatian">
            <h2 class="text-sm font-semibold text-navy-900 mb-3">Perlu perhatian</h2>

            @if (! $adaPerhatian)
                <x-card>
                    <p class="text-sm text-muted">Semua pengiriman terkendali. Tidak ada paket yang menunggu tindakan.</p>
                </x-card>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('paket.index', ['status' => 'Diterima']) }}" class="block bg-surface border border-line rounded-card p-5 hover:border-navy-900 transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <x-status-badge status="Diterima" />
                            <span class="text-xs font-medium text-muted">Belum ke Transit</span>
                        </div>
                        <p class="mt-3 text-2xl font-bold text-navy-900 tabular-nums">{{ number_format($paketMenungguTransit, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-muted">Paket menunggu diproses ke Transit</p>
                    </a>

                    <a href="{{ route('paket.index', ['status' => 'Gagal Kirim']) }}" class="block bg-surface border border-line rounded-card p-5 hover:border-navy-900 transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <x-status-badge status="Gagal Kirim" />
                            <span class="text-xs font-medium text-muted">Tindak lanjut</span>
                        </div>
                        <p class="mt-3 text-2xl font-bold text-navy-900 tabular-nums">{{ number_format($paketGagalKirim, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-muted">Perlu penugasan ulang atau retur</p>
                    </a>

                    <a href="{{ route('paket.index', ['status' => 'Terkirim']) }}" class="block bg-surface border border-line rounded-card p-5 hover:border-navy-900 transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <x-status-badge status="Belum Disetor" />
                            <span class="text-xs font-medium text-muted">Setoran COD</span>
                        </div>
                        <p class="mt-3 text-2xl font-bold text-navy-900 tabular-nums">{{ number_format($codBelumDisetor, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-muted tabular-nums">Total Rp{{ number_format($codBelumDisetorNominal, 0, ',', '.') }}</p>
                    </a>
                </div>
            @endif
        </section>

        {{-- Alur Status Paket --}}
        <section aria-label="Alur status paket">
            <x-card>
                <x-slot:header>
                    <h2 class="text-sm font-semibold text-navy-900">Alur status paket</h2>
                    <a href="{{ route('paket.index') }}" class="text-xs font-semibold text-navy-900 hover:text-gold-700 hover:underline">Lihat semua</a>
                </x-slot:header>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                    @foreach ($alurStatus as $tahap)
                        <a href="{{ route('paket.index', ['status' => $tahap['status']]) }}"
                           class="group flex flex-col justify-between p-4 rounded-control border border-line bg-bg hover:border-navy-900 hover:bg-surface transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <x-status-badge :status="$tahap['status']" />
                                @if (! $loop->last)
                                    <svg class="hidden lg:block w-4 h-4 text-gold-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                                    </svg>
                                @endif
                            </div>
                            <p class="mt-3 text-2xl font-bold text-navy-900 tabular-nums">{{ number_format($tahap['jumlah'], 0, ',', '.') }}</p>
                        </a>
                    @endforeach
                </div>
            </x-card>
        </section>

        {{-- 5 Paket Terbaru --}}
        <section aria-label="5 paket terbaru">
            <x-card :padded="false">
                <x-slot:header>
                    <h2 class="text-sm font-semibold text-navy-900">5 paket terbaru</h2>
                    <a href="{{ route('paket.index') }}" class="text-xs font-semibold text-navy-900 hover:text-gold-700 hover:underline">Daftar paket</a>
                </x-slot:header>

                @if ($paketTerbaru->isEmpty())
                    <x-empty-state
                        title="Belum ada paket"
                        description="Tambahkan paket pertama atau impor data CSV untuk mulai mencatat pengiriman."
                    >
                        <x-slot:action>
                            <x-button variant="primary" size="sm" :href="route('paket.index')">Buka Daftar Paket</x-button>
                        </x-slot:action>
                    </x-empty-state>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[640px] text-left border-collapse">
                            <thead class="bg-bg border-b border-line">
                                <tr class="text-xs font-semibold text-muted">
                                    <th class="px-4 py-3">Resi</th>
                                    <th class="px-4 py-3">Pengirim</th>
                                    <th class="px-4 py-3">Penerima</th>
                                    <th class="px-4 py-3">Kota tujuan</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line text-sm">
                                @foreach ($paketTerbaru as $paket)
                                    <tr class="hover:bg-bg transition-colors">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <a href="{{ route('paket.show', $paket) }}" class="font-mono text-xs font-semibold text-navy-900 hover:text-gold-700 hover:underline">
                                                {{ $paket->no_resi }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-3 font-medium text-ink">{{ $paket->pelanggan?->nama ?? '-' }}</td>
                                        <td class="px-4 py-3 text-ink">{{ $paket->nama_penerima }}</td>
                                        <td class="px-4 py-3 text-muted">{{ $paket->kota_tujuan }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <x-status-badge :status="$paket->status" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-card>
        </section>
    </div>

    {{-- Modal Import CSV --}}
    <div id="csvImportModal" class="csv-modal-backdrop" data-ui-modal data-csv-modal data-open-on-load="{{ $csvModalAutoOpen ? 'true' : 'false' }}" aria-hidden="true" hidden>
        <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-2xl max-h-[85vh] overflow-y-auto bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="csvImportTitle">
            <div class="flex items-start justify-between gap-4 pb-4 mb-5 border-b border-line">
                <div>
                    <h2 id="csvImportTitle" class="text-lg font-bold text-navy-900">Import CSV</h2>
                    <p class="text-xs text-muted mt-0.5">Unggah file CSV untuk diperiksa sebelum disimpan.</p>
                </div>
                <button type="button" class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" data-close-csv-modal aria-label="Tutup dialog">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            @include('import-csv.partials._upload-form', [
                'fileInputId' => 'csvModalFile',
                'inModal' => true,
            ])

            @isset($preview)
                <div class="mt-6 pt-5 border-t border-line">
                    @include('import-csv.partials._preview', ['preview' => $preview])
                </div>
            @endisset
        </section>
    </div>
@endsection
