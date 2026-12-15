@extends('layouts.admin')

@section('judul', 'Dashboard Manager')
@section('title', 'Dashboard Manager')
@section('subtitle', $sapaan . ', ' . request()->user()->nama)

@section('actions')
    <x-button variant="primary" :href="route('manager.laporan.index')">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>
        </svg>
        <span>Buka Laporan</span>
    </x-button>
@endsection

@section('isi')
    @php
        $adaPerhatian = ($paketMenungguTransit + $paketGagalKirim + $codBelumDisetor) > 0;
        $maksTujuhHari = max(1, (int) ($grafikTujuhHari->max('jumlah') ?? 0));
        $totalTujuhHari = (int) ($grafikTujuhHari->sum('jumlah') ?? 0);
    @endphp

    <div class="space-y-6">
        {{-- KPI Metric Strip (Read-Only) --}}
        <section aria-label="Ringkasan metrik">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <x-stat-card label="Total paket" :value="number_format($totalPaket, 0, ',', '.')" />
                <x-stat-card label="Dalam pengiriman" :value="number_format($dalamPengiriman, 0, ',', '.')" />
                <x-stat-card label="Pelanggan" :value="number_format($totalPelanggan, 0, ',', '.')" />
                <x-stat-card label="Kurir aktif" :value="number_format($kurirAktif, 0, ',', '.')" />
            </div>
        </section>

        {{-- Grafik Paket 7 Hari Terakhir (CSS/SVG tanpa library chart) --}}
        <section aria-label="Paket masuk 7 hari terakhir">
            <x-card>
                <x-slot:header>
                    <div>
                        <h2 class="text-sm font-semibold text-navy-900">Paket masuk 7 hari terakhir</h2>
                        <p class="text-xs text-muted mt-0.5 tabular-nums">Total {{ number_format($totalTujuhHari, 0, ',', '.') }} paket masuk</p>
                    </div>
                    <a href="{{ route('manager.laporan.index') }}" class="text-xs font-semibold text-navy-900 hover:text-gold-700 hover:underline">Lihat laporan</a>
                </x-slot:header>

                @if ($totalTujuhHari === 0)
                    <x-empty-state
                        title="Belum ada paket masuk 7 hari terakhir"
                        description="Grafik akan tampil otomatis setelah ada pengiriman yang tercatat dalam seminggu terakhir."
                    />
                @else
                    <div class="grid grid-cols-7 gap-2 sm:gap-4 items-end pt-4" role="img" aria-label="Grafik batang jumlah paket masuk 7 hari terakhir">
                        @foreach ($grafikTujuhHari as $hari)
                            @php
                                $persen = $hari['jumlah'] > 0 ? max(12, (int) round(($hari['jumlah'] / $maksTujuhHari) * 100)) : 4;
                            @endphp
                            <div class="flex flex-col items-center gap-2 min-w-0">
                                <span class="text-xs font-semibold text-navy-900 tabular-nums">{{ $hari['jumlah'] }}</span>
                                <div class="w-full max-w-[44px] h-32 flex items-end justify-center bg-bg rounded-control border border-line/60 p-1">
                                    <div
                                        class="w-full rounded-[6px] transition-all {{ $hari['jumlah'] > 0 ? 'bg-navy-900' : 'bg-line' }}"
                                        style="height: {{ $persen }}%;"
                                        title="{{ $hari['tanggal'] }}: {{ $hari['jumlah'] }} paket"
                                    ></div>
                                </div>
                                <span class="text-[11px] font-medium text-muted tabular-nums">{{ $hari['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </section>

        {{-- Perlu Perhatian (Read-Only Summary) --}}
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
                        <p class="mt-1 text-xs text-muted">Paket menunggu diproses Admin</p>
                    </a>

                    <a href="{{ route('paket.index', ['status' => 'Gagal Kirim']) }}" class="block bg-surface border border-line rounded-card p-5 hover:border-navy-900 transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <x-status-badge status="Gagal Kirim" />
                            <span class="text-xs font-medium text-muted">Kendala kirim</span>
                        </div>
                        <p class="mt-3 text-2xl font-bold text-navy-900 tabular-nums">{{ number_format($paketGagalKirim, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-muted">Menunggu penugasan ulang atau retur</p>
                    </a>

                    <a href="{{ route('manager.laporan.index') }}" class="block bg-surface border border-line rounded-card p-5 hover:border-navy-900 transition-colors">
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
                        description="Data paket akan muncul di sini setelah pengiriman dicatat oleh Admin."
                    />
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
@endsection
