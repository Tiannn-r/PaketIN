@extends('layouts.admin')

@section('judul', 'Dashboard Admin')
@section('title', 'Dashboard Admin')
@section('subtitle', 'Halo, ' . request()->user()->nama)

@section('actions')
    <button type="button"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#D48D2A] hover:bg-[#B8761F] text-white text-sm font-semibold transition-colors cursor-pointer"
            data-open-csv-modal
            aria-haspopup="dialog"
            aria-controls="csvImportModal">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
        </svg>
        <span>Import CSV</span>
    </button>
@endsection

@section('isi')
    @php
        $csvModalAutoOpen = isset($preview) || $errors->any() || session('csv_modal_open');
    @endphp

    <div class="space-y-8">
        {{-- KPI Metric Strip --}}
        <section aria-label="Ringkasan metrik">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-[#DFE4EA] rounded-lg p-4">
                    <p class="text-xs font-medium text-[#52606D]">Total Paket</p>
                    <p class="mt-1.5 text-2xl font-bold text-[#0F2137] tabular-nums">{{ $totalPaket ?? 'â€”' }}</p>
                </div>
                <div class="bg-white border border-[#DFE4EA] rounded-lg p-4">
                    <p class="text-xs font-medium text-[#52606D]">Dalam Pengiriman</p>
                    <p class="mt-1.5 text-2xl font-bold text-[#0F2137] tabular-nums">{{ $dalamPengiriman ?? 'â€”' }}</p>
                </div>
                <div class="bg-white border border-[#DFE4EA] rounded-lg p-4">
                    <p class="text-xs font-medium text-[#52606D]">Pelanggan</p>
                    <p class="mt-1.5 text-2xl font-bold text-[#0F2137] tabular-nums">{{ $totalPelanggan ?? 'â€”' }}</p>
                </div>
                <div class="bg-white border border-[#DFE4EA] rounded-lg p-4">
                    <p class="text-xs font-medium text-[#52606D]">Kurir Aktif</p>
                    <p class="mt-1.5 text-2xl font-bold text-[#0F2137] tabular-nums">{{ $kurirAktif ?? 'â€”' }}</p>
                </div>
            </div>
        </section>

        {{-- Operasional Utama --}}
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-wider text-[#52606D] mb-3">Operasional Utama</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="{{ route('paket.index') }}" class="group flex items-center gap-4 p-5 bg-white border border-[#DFE4EA] rounded-lg hover:border-[#0F2137] transition-colors">
                    <span class="w-10 h-10 rounded-lg bg-[#F8FAFC] border border-[#DFE4EA] text-[#0F2137] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16.5 9.4 7.55 4.24"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-[#1E293B]">Paket</strong>
                        <small class="block text-xs text-[#52606D] mt-0.5">Kelola pengiriman &amp; resi</small>
                    </span>
                    <svg class="w-4 h-4 text-[#52606D] group-hover:text-[#D48D2A] shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                    </svg>
                </a>

                <a href="{{ route('pelanggan.index') }}" class="group flex items-center gap-4 p-5 bg-white border border-[#DFE4EA] rounded-lg hover:border-[#0F2137] transition-colors">
                    <span class="w-10 h-10 rounded-lg bg-[#F8FAFC] border border-[#DFE4EA] text-[#0F2137] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-[#1E293B]">Pelanggan</strong>
                        <small class="block text-xs text-[#52606D] mt-0.5">Direktori pengirim paket</small>
                    </span>
                    <svg class="w-4 h-4 text-[#52606D] group-hover:text-[#D48D2A] shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                    </svg>
                </a>

                <a href="{{ route('kurir.index') }}" class="group flex items-center gap-4 p-5 bg-white border border-[#DFE4EA] rounded-lg hover:border-[#0F2137] transition-colors">
                    <span class="w-10 h-10 rounded-lg bg-[#F8FAFC] border border-[#DFE4EA] text-[#0F2137] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-[#1E293B]">Kurir</strong>
                        <small class="block text-xs text-[#52606D] mt-0.5">Armada &amp; akun kurir</small>
                    </span>
                    <svg class="w-4 h-4 text-[#52606D] group-hover:text-[#D48D2A] shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                    </svg>
                </a>
            </div>
        </section>

        {{-- Konfigurasi & Akun --}}
        <section>
            <h2 class="text-xs font-semibold uppercase tracking-wider text-[#52606D] mb-3">Konfigurasi &amp; Akun</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="{{ route('tarif.lihat') }}" class="group flex items-center gap-4 p-5 bg-white border border-[#DFE4EA] rounded-lg hover:border-[#0F2137] transition-colors">
                    <span class="w-10 h-10 rounded-lg bg-[#F8FAFC] border border-[#DFE4EA] text-[#0F2137] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-[#1E293B]">Tarif</strong>
                        <small class="block text-xs text-[#52606D] mt-0.5">Tarif pengiriman per zona</small>
                    </span>
                    <svg class="w-4 h-4 text-[#52606D] group-hover:text-[#D48D2A] shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                    </svg>
                </a>

                <a href="{{ route('staf.index') }}" class="group flex items-center gap-4 p-5 bg-white border border-[#DFE4EA] rounded-lg hover:border-[#0F2137] transition-colors">
                    <span class="w-10 h-10 rounded-lg bg-[#F8FAFC] border border-[#DFE4EA] text-[#0F2137] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-4"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-[#1E293B]">Karyawan</strong>
                        <small class="block text-xs text-[#52606D] mt-0.5">Akun Admin &amp; Manager</small>
                    </span>
                    <svg class="w-4 h-4 text-[#52606D] group-hover:text-[#D48D2A] shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                    </svg>
                </a>

                <a href="{{ route('password.ganti') }}" class="group flex items-center gap-4 p-5 bg-white border border-[#DFE4EA] rounded-lg hover:border-[#0F2137] transition-colors">
                    <span class="w-10 h-10 rounded-lg bg-[#F8FAFC] border border-[#DFE4EA] text-[#0F2137] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-[#1E293B]">Ganti Password</strong>
                        <small class="block text-xs text-[#52606D] mt-0.5">Keamanan akun Admin</small>
                    </span>
                    <svg class="w-4 h-4 text-[#52606D] group-hover:text-[#D48D2A] shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                    </svg>
                </a>
            </div>
        </section>
    </div>

    {{-- Modal Import CSV --}}
    <div id="csvImportModal" class="csv-modal-backdrop" data-csv-modal data-open-on-load="{{ $csvModalAutoOpen ? 'true' : 'false' }}" hidden>
        <section class="w-full max-w-2xl max-h-[85vh] overflow-y-auto bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="csvImportTitle">
            <div class="flex items-center justify-between pb-4 mb-5 border-b border-[#DFE4EA]">
                <h2 id="csvImportTitle" class="text-base font-bold text-[#0F2137]">Import CSV</h2>
                <button type="button" class="w-8 h-8 flex items-center justify-center rounded-md border border-[#DFE4EA] text-[#52606D] hover:bg-[#F8FAFC] cursor-pointer" data-close-csv-modal aria-label="Tutup">&times;</button>
            </div>

            <form method="POST" action="{{ route('import.csv.preview') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="csvImportFile" class="block text-xs font-semibold text-[#1E293B] mb-1.5">File CSV</label>
                    <input type="file" id="csvImportFile" name="file" accept=".csv,text/csv" required class="w-full px-3 py-2 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2137] focus:ring-1 focus:ring-[#0F2137]">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 rounded-md bg-[#D48D2A] hover:bg-[#B8761F] text-white text-sm font-semibold transition-colors cursor-pointer">Periksa</button>
                </div>
            </form>

            @if ($errors->any())
                <div class="mt-4 p-3 rounded-md bg-[#FEE2E2] border border-[#FECACA] text-[#991B1B] text-xs space-y-1" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @isset($preview)
                <div class="mt-5 pt-5 border-t border-[#DFE4EA] space-y-4">
                    <div class="flex items-center justify-between gap-2 text-sm">
                        <span class="font-medium text-[#52606D]">{{ $preview['label'] }}</span>
                        <strong class="text-[#0F2137]">{{ number_format($preview['jumlah_siapan'], 0, ',', '.') }} / {{ number_format($preview['jumlah_baris'], 0, ',', '.') }} baris siap diimpor</strong>
                    </div>

                    @if (!empty($preview['warnings']))
                        <div class="p-3 rounded-md bg-[#FEF3C7] border border-[#FDE68A] text-[#92400E] text-xs space-y-1">
                            @foreach ($preview['warnings'] as $warning)
                                <p>{{ $warning }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if (!empty($preview['errors']))
                        <div class="p-3 rounded-md bg-[#FEE2E2] border border-[#FECACA] text-[#991B1B] text-xs space-y-1">
                            @foreach (array_slice($preview['errors'], 0, 10) as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                            @if (count($preview['errors']) > 10)
                                <p>Dan {{ count($preview['errors']) - 10 }} kesalahan lainnya.</p>
                            @endif
                        </div>
                    @endif

                    <div class="bg-white border border-[#DFE4EA] rounded-lg overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead class="bg-[#F8FAFC] border-b border-[#DFE4EA] text-[#52606D] uppercase tracking-wider">
                                <tr>
                                    @foreach ($preview['kolom'] as $kolom)
                                        <th class="px-3 py-2.5 font-semibold whitespace-nowrap">{{ str_replace('_', ' ', ucfirst($kolom)) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#DFE4EA]">
                                @foreach ($preview['baris_pratinjau'] as $baris)
                                    <tr class="hover:bg-slate-50">
                                        @foreach ($preview['kolom'] as $kolom)
                                            <td class="px-3 py-2.5 text-[#1E293B]">{{ $baris[$kolom] ?? '' }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($preview['bisa_diimpor'] && !empty($preview['token']))
                        <form method="POST" action="{{ route('import.csv.store') }}" class="flex justify-end">
                            @csrf
                            <input type="hidden" name="token" value="{{ $preview['token'] }}">
                            <button type="submit" class="px-4 py-2 rounded-md bg-[#D48D2A] hover:bg-[#B8761F] text-white text-sm font-semibold transition-colors cursor-pointer">Impor</button>
                        </form>
                    @endif
                </div>
            @endisset
        </section>
    </div>
@endsection
