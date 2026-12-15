@extends('layouts.admin')

@section('judul', 'Pengaturan Tarif')
@section('title', 'Pengaturan Tarif')
@section('subtitle', 'Tarif pengiriman per zona')

@section('actions')
    <x-button variant="secondary" :href="route('dashboard')">Kembali</x-button>
@endsection

@section('isi')
    @if ($daftarTarif->isEmpty())
        <x-card>
            <x-empty-state
                title="Belum ada data tarif"
                description="Tarif pengiriman per zona dapat diatur atau diimpor melalui menu Import CSV."
            >
                <x-slot:action>
                    <x-button variant="primary" size="sm" :href="route('import.csv.index')">Import CSV</x-button>
                </x-slot:action>
            </x-empty-state>
        </x-card>
    @else
        {{-- Mobile Cards (< md) --}}
        <div class="space-y-3 md:hidden">
            @foreach ($daftarTarif as $tarif)
                <div class="bg-surface border border-line rounded-card p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-mono text-xs font-bold text-navy-900 block">Zona {{ $tarif->zona }}</span>
                            <p class="font-semibold text-ink mt-0.5">{{ $tarif->nama_zona }}</p>
                        </div>
                        <span class="font-semibold tabular-nums text-navy-900 shrink-0">
                            Rp{{ number_format($tarif->tarif_per_kg, 0, ',', '.') }}/kg
                        </span>
                    </div>

                    <div class="pt-3 border-t border-line flex justify-end">
                        <x-button
                            variant="secondary"
                            size="sm"
                            data-open-tarif-modal
                            data-tarif-zona="{{ $tarif->zona }}"
                            data-nama-zona="{{ $tarif->nama_zona }}"
                            data-tarif="{{ $tarif->tarif_per_kg }}"
                            data-update-url="{{ route('manager.tarif.update', $tarif->zona) }}"
                        >Ubah</x-button>
                    </div>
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
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-line text-sm">
                        @foreach ($daftarTarif as $tarif)
                            <tr class="hover:bg-bg transition-colors">
                                <td class="px-5 py-3.5 font-mono text-xs font-semibold text-navy-900 whitespace-nowrap">Zona {{ $tarif->zona }}</td>
                                <td class="px-5 py-3.5 font-medium text-ink">{{ $tarif->nama_zona }}</td>
                                <td class="px-5 py-3.5 text-right font-semibold tabular-nums text-navy-900 whitespace-nowrap">Rp{{ number_format($tarif->tarif_per_kg, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <x-button
                                        variant="secondary"
                                        size="sm"
                                        data-open-tarif-modal
                                        data-tarif-zona="{{ $tarif->zona }}"
                                        data-nama-zona="{{ $tarif->nama_zona }}"
                                        data-tarif="{{ $tarif->tarif_per_kg }}"
                                        data-update-url="{{ route('manager.tarif.update', $tarif->zona) }}"
                                    >Ubah</x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    @endif

    <div
        class="form-modal-backdrop"
        id="tarifModal"
        data-ui-modal
        data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
        aria-hidden="true"
        hidden
    >
        <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-md bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="tarifModalTitle">
            <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-line">
                <div>
                    <h2 id="tarifModalTitle" class="text-lg font-bold text-navy-900">Ubah Tarif</h2>
                    <p id="tarifModalDescription" class="text-xs text-muted mt-0.5">Perbarui tarif zona pengiriman.</p>
                </div>
                <button type="button" class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" data-close-tarif-modal aria-label="Tutup dialog">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            <form id="tarifForm" method="POST" action="#" class="space-y-4" data-submit-guard>
                @csrf
                @method('PUT')
                <input type="hidden" name="_tarif_zona" id="tarifZona" value="{{ old('_tarif_zona') }}">

                <x-field
                    id="tarifPerKg"
                    name="tarif_per_kg"
                    type="number"
                    label="Tarif per kg (Rp)"
                    helper="Masukkan tarif bulat dalam rupiah (layanan Express +50%)."
                    inputmode="numeric"
                    min="1"
                    step="1"
                    required
                />

                <div class="flex flex-wrap justify-end gap-2 pt-4 border-t border-line">
                    <x-button variant="secondary" data-close-tarif-modal>Batal</x-button>
                    <x-button type="submit" variant="primary" data-submit-button data-processing-text="Menyimpan...">Simpan tarif</x-button>
                </div>
            </form>
        </section>
    </div>
@endsection
