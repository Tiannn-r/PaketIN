@extends('layouts.admin')

@section('judul', 'Daftar Tarif')
@section('title', 'Daftar Tarif')
@section('subtitle', 'Tarif per kg (Express +50%)')

@section('isi')
    <div class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left border-collapse">
                <thead class="bg-[#F7F8FA] border-b border-[#DFE4EA]">
                    <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
                        <th class="px-4 py-3">Zona</th>
                        <th class="px-4 py-3">Nama Zona</th>
                        <th class="px-4 py-3 text-right">Tarif per Kg</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DFE4EA] text-sm">
                    @forelse ($daftarTarif as $tarif)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3.5 font-mono text-xs font-semibold text-[#0F2942]">Zona {{ $tarif->zona }}</td>
                            <td class="px-4 py-3.5 font-medium text-[#1E293B]">{{ $tarif->nama_zona }}</td>
                            <td class="px-4 py-3.5 text-right font-semibold tabular-nums text-[#0F2942]">Rp{{ number_format($tarif->tarif_per_kg, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-10 text-center text-sm text-[#52606D]">Belum ada data tarif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
