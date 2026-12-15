@extends('layouts.admin')

@section('judul', 'Daftar Tarif')
@section('title', 'Daftar Tarif')
@section('subtitle', 'Tarif per kg (layanan Express +50% dari tarif Reguler)')

@section('isi')
    @if ($daftarTarif->isEmpty())
        <x-card>
            <x-empty-state
                title="Belum ada data tarif"
                description="Tarif zona pengiriman belum tersedia. Hubungi Manager untuk menambahkan tarif."
            />
        </x-card>
    @else
        {{-- Mobile Cards (< md) --}}
        <div class="space-y-3 md:hidden">
            @foreach ($daftarTarif as $tarif)
                <div class="bg-surface border border-line rounded-card p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <span class="font-mono text-xs font-bold text-navy-900 block">Zona {{ $tarif->zona }}</span>
                        <p class="font-semibold text-ink mt-0.5">{{ $tarif->nama_zona }}</p>
                    </div>
                    <strong class="font-semibold tabular-nums text-navy-900 shrink-0">
                        Rp{{ number_format($tarif->tarif_per_kg, 0, ',', '.') }}/kg
                    </strong>
                </div>
            @endforeach
        </div>

        {{-- Desktop Table (>= md) --}}
        <x-card :padded="false" class="hidden md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-bg border-b border-line">
                        <tr class="text-xs font-semibold text-muted">
                            <th class="px-5 py-3">Zona</th>
                            <th class="px-5 py-3">Nama zona</th>
                            <th class="px-5 py-3 text-right">Tarif per kg</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line text-sm">
                        @foreach ($daftarTarif as $tarif)
                            <tr class="hover:bg-bg transition-colors">
                                <td class="px-5 py-3.5 font-mono text-xs font-semibold text-navy-900 whitespace-nowrap">Zona {{ $tarif->zona }}</td>
                                <td class="px-5 py-3.5 font-medium text-ink">{{ $tarif->nama_zona }}</td>
                                <td class="px-5 py-3.5 text-right font-semibold tabular-nums text-navy-900 whitespace-nowrap">Rp{{ number_format($tarif->tarif_per_kg, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    @endif
@endsection
