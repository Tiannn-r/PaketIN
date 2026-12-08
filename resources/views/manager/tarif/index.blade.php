@extends('layouts.admin')

@section('judul', 'Pengaturan Tarif')
@section('title', 'Pengaturan Tarif')
@section('subtitle', 'Tarif pengiriman per zona')

@section('actions')
    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#1E293B] hover:bg-[#F7F8FA] text-sm font-semibold transition-colors">
        Kembali
    </a>
@endsection

@section('isi')
    <div data-pagination data-page-size="10" class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[540px] text-left border-collapse">
                <thead class="bg-[#F7F8FA] border-b border-[#DFE4EA]">
                    <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
                        <th class="px-4 py-3">Zona</th>
                        <th class="px-4 py-3">Nama Zona</th>
                        <th class="px-4 py-3 text-right">Tarif per Kg</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody data-page-items class="divide-y divide-[#DFE4EA] text-sm">
                    @forelse ($daftarTarif as $tarif)
                        <tr data-page-item class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3.5 font-mono text-xs font-semibold text-[#0F2942]">Zona {{ $tarif->zona }}</td>
                            <td class="px-4 py-3.5 font-medium text-[#1E293B]">{{ $tarif->nama_zona }}</td>
                            <td class="px-4 py-3.5 text-right font-semibold tabular-nums text-[#0F2942]">Rp{{ number_format($tarif->tarif_per_kg, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-right">
                                <button
                                    type="button"
                                    class="px-3 py-1.5 text-xs font-semibold text-[#0F2942] border border-[#DFE4EA] rounded-md bg-white hover:bg-[#F7F8FA] transition-colors cursor-pointer"
                                    data-open-tarif-modal
                                    data-tarif-zona="{{ $tarif->zona }}"
                                    data-nama-zona="{{ $tarif->nama_zona }}"
                                    data-tarif="{{ $tarif->tarif_per_kg }}"
                                    data-update-url="{{ route('manager.tarif.update', $tarif->zona) }}"
                                >Ubah</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-sm text-[#52606D]">
                                Belum ada data tarif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-pagination" data-pagination-controls></div>
    </div>

    <div
        class="form-modal-backdrop"
        id="tarifModal"
        data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
        aria-hidden="true"
        hidden
    >
        <section class="w-full max-w-md bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="tarifModalTitle">
            <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-[#DFE4EA]">
                <div>
                    <h2 id="tarifModalTitle" class="text-lg font-bold text-[#0F2942]">Ubah Tarif</h2>
                    <p id="tarifModalDescription" class="text-xs text-[#52606D] mt-0.5">Perbarui tarif zona.</p>
                </div>
                <button type="button" class="w-8 h-8 flex items-center justify-center rounded-md border border-[#DFE4EA] text-[#52606D] hover:bg-[#F7F8FA] cursor-pointer" data-close-tarif-modal aria-label="Tutup">&times;</button>
            </div>

            <form id="tarifForm" method="POST" action="#" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_tarif_zona" id="tarifZona" value="{{ old('_tarif_zona') }}">

                <div>
                    <label for="tarifPerKg" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Tarif per Kg (Rp)</label>
                    <input type="number" id="tarifPerKg" name="tarif_per_kg" value="{{ old('tarif_per_kg') }}" min="1" step="1" required class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                    @error('tarif_per_kg')
                        <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                    @enderror
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                    <button type="button" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F7F8FA] text-sm font-semibold cursor-pointer" data-close-tarif-modal>Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer">Simpan</button>
                </div>
            </form>
        </section>
    </div>
@endsection
