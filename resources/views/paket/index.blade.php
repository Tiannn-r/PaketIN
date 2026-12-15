@extends('layouts.admin')

@section('judul', 'Daftar Paket')
@section('title', 'Daftar Paket')
@section('subtitle', 'Cari resi, filter status, dan pantau pengiriman')

@section('actions')
    @if (request()->user()->role === 'admin')
        <x-button variant="primary" data-open-package-create>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
            <span>Tambah Paket</span>
        </x-button>
    @endif
@endsection

@section('isi')
    @php
        $adaFilterAktif = $q !== '' || $statusAktif !== '';
        $adaPerluVerifikasi = $daftarPaket->contains(fn ($p) => (bool) $p->perlu_verifikasi);
    @endphp

    <div class="space-y-4">
        {{-- Search & Status Filter Bar --}}
        <x-card class="p-4 sm:p-5" :padded="false">
            <div class="p-4 sm:p-5 space-y-4">
                <form method="GET" action="{{ route('paket.index') }}" class="flex flex-col sm:flex-row gap-2.5">
                    @if ($statusAktif !== '')
                        <input type="hidden" name="status" value="{{ $statusAktif }}">
                    @endif
                    <div class="flex-1 min-w-0">
                        <label for="searchPaket" class="sr-only">Cari nomor resi, nama penerima, atau kota tujuan</label>
                        <input
                            type="search"
                            id="searchPaket"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari nomor resi, penerima, atau kota..."
                            class="w-full min-h-[44px] sm:min-h-[40px] px-3.5 text-sm border border-line rounded-control bg-surface text-ink placeholder:text-muted focus:border-navy-900"
                        >
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <x-button type="submit" variant="secondary" class="flex-1 sm:flex-initial">Cari</x-button>
                        @if ($adaFilterAktif)
                            <x-button variant="ghost" :href="route('paket.index')">Reset</x-button>
                        @endif
                    </div>
                </form>

                {{-- Status Chips with Counts --}}
                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter status paket">
                    @php
                        $semuaCount = (int) $jumlahPerStatus->sum();
                    @endphp
                    <a href="{{ route('paket.index', array_filter(['q' => $q])) }}"
                       class="min-h-[44px] sm:min-h-[34px] px-3 py-1.5 inline-flex items-center gap-1.5 rounded-badge text-xs font-semibold border transition-colors {{ $statusAktif === '' ? 'bg-navy-900 text-white border-navy-900' : 'bg-surface text-ink border-line hover:bg-bg' }}">
                        <span>Semua</span>
                        <span class="tabular-nums opacity-80">({{ number_format($semuaCount, 0, ',', '.') }})</span>
                    </a>

                    @foreach ($daftarStatus as $status)
                        @php
                            $count = (int) $jumlahPerStatus->get($status, 0);
                            $isActive = $statusAktif === $status;
                        @endphp
                        <a href="{{ route('paket.index', array_filter(['q' => $q, 'status' => $status])) }}"
                           class="min-h-[44px] sm:min-h-[34px] px-3 py-1.5 inline-flex items-center gap-1.5 rounded-badge text-xs font-semibold border transition-colors {{ $isActive ? 'bg-navy-900 text-white border-navy-900' : 'bg-surface text-ink border-line hover:bg-bg' }}">
                            <span>{{ $status }}</span>
                            <span class="tabular-nums opacity-80">({{ number_format($count, 0, ',', '.') }})</span>
                        </a>
                    @endforeach
                </div>

                @if ($adaPerluVerifikasi)
                    <p class="text-xs text-warning-text bg-warning-bg/70 border border-warning-text/15 rounded-control px-3 py-2">
                        <strong>Perlu verifikasi:</strong> berat atau zona tujuan paket belum lengkap dan perlu diperiksa pada halaman detail paket.
                    </p>
                @endif
            </div>
        </x-card>

        @if ($daftarPaket->isEmpty())
            <x-card>
                @if ($totalSemuaPaket === 0)
                    <x-empty-state
                        title="Belum ada paket"
                        description="Tambahkan paket pertama untuk mulai mencatat pengiriman."
                    >
                        @if (request()->user()->role === 'admin')
                            <x-slot:action>
                                <x-button variant="primary" size="sm" data-open-package-create>Tambah Paket</x-button>
                            </x-slot:action>
                        @endif
                    </x-empty-state>
                @else
                    <x-empty-state
                        title="Paket tidak ditemukan"
                        description="Tidak ada paket yang cocok dengan kata kunci atau filter status yang dipilih."
                    >
                        <x-slot:action>
                            <x-button variant="secondary" size="sm" :href="route('paket.index')">Reset filter</x-button>
                        </x-slot:action>
                    </x-empty-state>
                @endif
            </x-card>
        @else
            {{-- Mobile Cards (< md): Zero Horizontal Scroll --}}
            <div class="space-y-3 md:hidden">
                @foreach ($daftarPaket as $paket)
                    <a href="{{ route('paket.show', $paket) }}" class="block bg-surface border border-line rounded-card p-4 hover:border-navy-900 transition-colors">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="font-mono text-xs font-bold text-navy-900 block">{{ $paket->no_resi }}</span>
                                <span class="text-xs text-muted">{{ $paket->tanggal_masuk?->format('d/m/Y') ?? $paket->created_at?->format('d/m/Y') ?? '-' }}</span>
                            </div>
                            <x-status-badge :status="$paket->status" />
                        </div>

                        <div class="mt-3 space-y-1 text-sm">
                            <p class="font-semibold text-ink truncate">{{ $paket->nama_penerima }}</p>
                            <p class="text-xs text-muted truncate">Dari {{ $paket->pelanggan?->nama ?? '-' }} &middot; {{ $paket->kota_tujuan }}</p>
                        </div>

                        <div class="mt-3 pt-3 border-t border-line flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                            <span>{{ $paket->layanan }} &middot; Zona {{ $paket->zona ?? '-' }}</span>
                            <span class="font-semibold text-ink tabular-nums">
                                {{ $paket->status_pembayaran ? 'COD Rp' . number_format($paket->nilai_cod, 0, ',', '.') : 'Non-COD' }}
                            </span>
                        </div>

                        @if ($paket->perlu_verifikasi)
                            <div class="mt-2.5">
                                <x-status-badge status="Perlu verifikasi" title="Berat atau zona paket belum lengkap." />
                            </div>
                        @endif
                    </a>
                @endforeach

                <x-card :padded="false">
                    {{ $daftarPaket->links('components.pagination') }}
                </x-card>
            </div>

            {{-- Desktop Table (>= md) --}}
            <x-card :padded="false" class="hidden md:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-bg border-b border-line">
                            <tr class="text-xs font-semibold text-muted">
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Resi</th>
                                <th class="px-4 py-3">Pengirim</th>
                                <th class="px-4 py-3">Penerima</th>
                                <th class="px-4 py-3">Kota</th>
                                <th class="px-4 py-3">Zona</th>
                                <th class="px-4 py-3">Layanan</th>
                                <th class="px-4 py-3 text-right">COD</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line text-sm">
                            @foreach ($daftarPaket as $paket)
                                <tr data-row-href="{{ route('paket.show', $paket) }}" class="hover:bg-bg transition-colors cursor-pointer">
                                    <td class="px-4 py-3.5 text-xs text-muted tabular-nums whitespace-nowrap">
                                        {{ $paket->tanggal_masuk?->format('d/m/Y') ?? $paket->created_at?->format('d/m/Y') ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <a href="{{ route('paket.show', $paket) }}" class="font-mono text-xs font-semibold text-navy-900 hover:text-gold-700 hover:underline">
                                            {{ $paket->no_resi }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3.5 font-medium text-ink">{{ $paket->pelanggan?->nama ?? '-' }}</td>
                                    <td class="px-4 py-3.5 text-ink">{{ $paket->nama_penerima }}</td>
                                    <td class="px-4 py-3.5 text-muted">{{ $paket->kota_tujuan }}</td>
                                    <td class="px-4 py-3.5 text-muted whitespace-nowrap">
                                        {{ $paket->zona ?? '-' }}
                                        @if ($paket->status_zona)
                                            <span class="ml-1 px-1.5 py-0.5 text-[11px] font-medium rounded bg-bg border border-line text-muted">manual</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-muted">{{ $paket->layanan }}</td>
                                    <td class="px-4 py-3.5 text-right font-medium tabular-nums text-ink whitespace-nowrap">
                                        {{ $paket->status_pembayaran ? 'Rp' . number_format($paket->nilai_cod, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <x-status-badge :status="$paket->status" />
                                            @if ($paket->perlu_verifikasi)
                                                <x-status-badge status="Perlu verifikasi" title="Berat atau zona paket belum lengkap dan perlu diperiksa." />
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $daftarPaket->links('components.pagination') }}
            </x-card>
        @endif
    </div>

    {{-- MODAL INPUT PAKET --}}
    @if (request()->user()->role === 'admin')
        @php
            $layananTerpilih = old('layanan', 'Reguler');
            $codAktif = (bool) old('status_pembayaran');
            $tampilkanZonaManual = session('perlu_zona_manual') || old('zona_manual');
        @endphp
        <div class="form-modal-backdrop" id="packageCreateModal" data-ui-modal data-open-on-load="{{ ($errors->any() || session('perlu_zona_manual')) ? 'true' : 'false' }}" aria-hidden="true" hidden>
            <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-2xl max-h-[calc(100vh-2rem)] overflow-y-auto bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="packageFormTitle">
                <div class="flex items-center justify-between gap-3 pb-4 mb-5 border-b border-line">
                    <div>
                        <h2 id="packageFormTitle" class="text-lg font-bold text-navy-900">Tambah Paket</h2>
                        <p class="text-xs text-muted mt-0.5">Kolom bertanda * wajib diisi.</p>
                    </div>
                    <button type="button" class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" data-close-package-create aria-label="Tutup">&times;</button>
                </div>

                <form id="packageCreateForm" method="POST" action="{{ route('paket.store') }}" data-estimasi-url="{{ route('paket.estimasi') }}" data-submit-guard class="space-y-6">
                    @csrf

                    {{-- Bagian 1: Pengirim --}}
                    <fieldset class="space-y-3">
                        <legend class="text-sm font-semibold text-navy-900 pb-2 border-b border-line w-full">Pengirim</legend>
                        <x-field name="id_pelanggan" id="idPelanggan" label="Pelanggan pengirim" :required="true">
                            <select
                                name="id_pelanggan"
                                id="idPelanggan"
                                data-selected="{{ old('id_pelanggan') }}"
                                required
                                aria-required="true"
                                @if ($errors->has('id_pelanggan')) aria-invalid="true" aria-describedby="idPelanggan-error" @endif
                                class="w-full min-h-[44px] sm:min-h-[40px] px-3.5 text-sm border rounded-control bg-surface text-ink focus:border-navy-900 {{ $errors->has('id_pelanggan') ? 'border-danger-text' : 'border-line' }}"
                            >
                                <option value="">Pilih pelanggan</option>
                                @foreach ($daftarPelanggan as $pelanggan)
                                    <option value="{{ $pelanggan->id }}" @selected((string) old('id_pelanggan') === (string) $pelanggan->id)>
                                        {{ $pelanggan->nama }} ({{ $pelanggan->telepon }})
                                    </option>
                                @endforeach
                            </select>
                        </x-field>
                    </fieldset>

                    {{-- Bagian 2: Penerima --}}
                    <fieldset class="space-y-4">
                        <legend class="text-sm font-semibold text-navy-900 pb-2 border-b border-line w-full">Penerima</legend>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-field
                                id="namaPenerima"
                                name="nama_penerima"
                                label="Nama penerima"
                                autocomplete="name"
                                :required="true"
                            />

                            <x-field
                                id="teleponPenerima"
                                name="telepon_penerima"
                                type="tel"
                                inputmode="tel"
                                autocomplete="tel"
                                label="Telepon penerima"
                                :required="true"
                            />
                        </div>

                        <x-field
                            id="alamatPenerima"
                            name="alamat_penerima"
                            type="textarea"
                            rows="3"
                            autocomplete="street-address"
                            label="Alamat penerima"
                            :required="true"
                        />

                        <div>
                            <x-field
                                id="kotaTujuan"
                                name="kota_tujuan"
                                autocomplete="address-level2"
                                list="daftarKotaTujuan"
                                label="Kota tujuan"
                                helper="Dipakai untuk menentukan zona tarif pengiriman."
                                :required="true"
                            />
                            <datalist id="daftarKotaTujuan">
                                @foreach ($daftarKotaTujuan as $kota)
                                    <option value="{{ $kota }}"></option>
                                @endforeach
                            </datalist>
                        </div>
                    </fieldset>

                    {{-- Bagian 3: Paket & Layanan --}}
                    <fieldset class="space-y-4">
                        <legend class="text-sm font-semibold text-navy-900 pb-2 border-b border-line w-full">Paket &amp; Layanan</legend>

                        <x-field
                            id="beratPaket"
                            name="berat"
                            type="number"
                            step="0.01"
                            min="0.01"
                            inputmode="decimal"
                            label="Berat (kg)"
                            placeholder="0.00"
                            helper="Berat dibulatkan ke atas per kilogram."
                            :required="true"
                        />

                        <div class="space-y-1.5">
                            <span class="block text-sm font-medium text-ink">
                                Layanan <span class="text-danger-text" aria-hidden="true">*</span>
                            </span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup" aria-label="Pilih layanan pengiriman">
                                <label class="relative block cursor-pointer">
                                    <input
                                        type="radio"
                                        name="layanan"
                                        value="Reguler"
                                        class="peer sr-only"
                                        @checked($layananTerpilih === 'Reguler')
                                        @if ($errors->has('layanan')) aria-invalid="true" @endif
                                    >
                                    <span class="block p-3.5 rounded-control border border-line bg-surface transition-colors peer-checked:border-navy-900 peer-checked:bg-navy-50 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-navy-900">
                                        <strong class="block text-sm font-semibold text-navy-900">Reguler</strong>
                                        <span class="block mt-0.5 text-xs text-muted">Tarif standar sesuai zona tujuan.</span>
                                    </span>
                                </label>

                                <label class="relative block cursor-pointer">
                                    <input
                                        type="radio"
                                        name="layanan"
                                        value="Express"
                                        class="peer sr-only"
                                        @checked($layananTerpilih === 'Express')
                                        @if ($errors->has('layanan')) aria-invalid="true" @endif
                                    >
                                    <span class="block p-3.5 rounded-control border border-line bg-surface transition-colors peer-checked:border-navy-900 peer-checked:bg-navy-50 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-navy-900">
                                        <strong class="block text-sm font-semibold text-navy-900">Express</strong>
                                        <span class="block mt-0.5 text-xs text-muted">Tarif prioritas (+50% dari tarif reguler).</span>
                                    </span>
                                </label>
                            </div>
                            @error('layanan')
                                <p class="text-xs font-medium text-danger-text" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- COD Switch --}}
                        <div class="p-4 rounded-control bg-bg border border-line flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <label for="cekCod" class="block text-sm font-semibold text-navy-900 cursor-pointer">Bayar di tempat (COD)</label>
                                <p class="mt-0.5 text-xs text-muted">Kurir akan menagih nilai COD dari penerima saat paket diantarkan.</p>
                            </div>

                            <label for="cekCod" class="relative inline-flex items-center cursor-pointer shrink-0 min-h-[44px] sm:min-h-[28px]">
                                <input
                                    type="checkbox"
                                    name="status_pembayaran"
                                    value="1"
                                    id="cekCod"
                                    role="switch"
                                    aria-checked="{{ $codAktif ? 'true' : 'false' }}"
                                    class="peer sr-only"
                                    @checked($codAktif)
                                >
                                <span class="w-11 h-6 rounded-full bg-line transition-colors peer-checked:bg-navy-900 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-navy-900"></span>
                                <span class="absolute left-0.5 w-5 h-5 rounded-full bg-surface border border-line transition-transform peer-checked:translate-x-5"></span>
                            </label>
                        </div>

                        <div id="kolomNilaiCod" @if (!$codAktif) hidden @endif>
                            <x-field
                                id="nilaiCod"
                                name="nilai_cod"
                                type="number"
                                min="1"
                                inputmode="numeric"
                                label="Nilai COD (Rp)"
                                helper="Biaya layanan COD 2% dari nilai tagihan (minimal Rp2.000)."
                            />
                        </div>

                        {{-- Zona Manual Fallback --}}
                        <div id="zonaManualBox" class="p-4 rounded-control bg-warning-bg border border-warning-text/20 space-y-2.5" @if (!$tampilkanZonaManual) hidden @endif>
                            <div>
                                <strong class="block text-xs font-bold text-warning-text">Zona manual diperlukan</strong>
                                <p id="zonaManualMessage" class="mt-0.5 text-xs text-warning-text">Layanan wilayah tidak merespons atau kota belum dikenali. Pilih zona secara manual.</p>
                            </div>

                            <x-field name="zona_manual" id="zonaManual" label="Zona tujuan">
                                <select
                                    name="zona_manual"
                                    id="zonaManual"
                                    @if ($errors->has('zona_manual')) aria-invalid="true" aria-describedby="zonaManual-error" @endif
                                    class="w-full min-h-[44px] sm:min-h-[40px] px-3.5 text-sm border rounded-control bg-surface text-ink focus:border-navy-900 {{ $errors->has('zona_manual') ? 'border-danger-text' : 'border-line' }}"
                                >
                                    <option value="">Pilih zona</option>
                                    <option value="1" @selected(old('zona_manual') == 1)>Zona 1 - Bandung Raya</option>
                                    <option value="2" @selected(old('zona_manual') == 2)>Zona 2 - Jawa Barat lainnya</option>
                                    <option value="3" @selected(old('zona_manual') == 3)>Zona 3 - Luar Jawa Barat</option>
                                </select>
                            </x-field>
                        </div>

                        {{-- Estimasi Ongkir Live --}}
                        <div id="paketEstimasiBox" class="p-4 rounded-control bg-navy-50 border border-line space-y-2" aria-live="polite">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-navy-900">Perkiraan biaya pengiriman</span>
                                <span id="estimasiZonaLabel" class="text-xs font-medium text-muted">Menunggu data</span>
                            </div>
                            <p id="estimasiEmptyText" class="text-xs text-muted">
                                Isi kota tujuan dan berat paket untuk melihat perkiraan zona serta ongkir sebelum menyimpan.
                            </p>
                            <div id="estimasiDetail" class="hidden grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 border-t border-line/80 text-xs">
                                <div>
                                    <span class="block text-muted">Berat bulat</span>
                                    <strong id="estimasiBerat" class="block mt-0.5 text-navy-900 tabular-nums">-</strong>
                                </div>
                                <div>
                                    <span class="block text-muted">Ongkir</span>
                                    <strong id="estimasiOngkir" class="block mt-0.5 text-navy-900 tabular-nums">-</strong>
                                </div>
                                <div>
                                    <span class="block text-muted">Biaya COD</span>
                                    <strong id="estimasiBiayaCod" class="block mt-0.5 text-navy-900 tabular-nums">-</strong>
                                </div>
                                <div>
                                    <span class="block text-muted">Total loket</span>
                                    <strong id="estimasiTotal" class="block mt-0.5 text-navy-900 tabular-nums">-</strong>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <div class="flex justify-end gap-2 pt-4 border-t border-line">
                        <x-button variant="secondary" data-close-package-create>Batal</x-button>
                        <x-button type="submit" variant="primary" data-submit-button data-processing-text="Menyimpan...">Simpan paket</x-button>
                    </div>
                </form>
            </section>
        </div>
    @endif
@endsection
