@extends('layouts.admin')

@section('judul', 'Detail Paket ' . $paket->no_resi)
@section('title', 'Detail Paket')
@section('subtitle', 'Informasi pengiriman dan riwayat status')

@section('actions')
    @if (request()->user()->role === 'admin')
        @if ($paket->status === 'Diterima')
            <x-button variant="primary" data-open-package-modal="transitModal">Ke Transit</x-button>
        @elseif ($paket->status === 'Transit' || ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal < 2))
            <x-button variant="primary" data-open-package-modal="tugaskanModal">Tugaskan</x-button>
        @elseif ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2)
            <x-button variant="danger" data-open-package-modal="returModal">Set Retur</x-button>
        @endif
    @endif
@endsection

@section('isi')
    @php
        $langkahSelanjutnya = match (true) {
            $paket->status === 'Diterima' => 'Proses paket ke status Transit sebelum ditugaskan ke kurir.',
            $paket->status === 'Transit' => 'Tugaskan kurir aktif untuk mengantar paket ke penerima.',
            $paket->status === 'Dikirim' => 'Paket sedang diantar kurir. Menunggu pembaruan status pengiriman dari kurir.',
            $paket->status === 'Gagal Kirim' && $paket->jumlah_gagal < 2 => 'Tugaskan kembali ke kurir untuk percobaan pengiriman berikutnya.',
            $paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2 => 'Paket sudah gagal kirim 2 kali. Tetapkan status Retur karena pengiriman ulang tidak lagi diizinkan.',
            $paket->status === 'Terkirim' && $paket->status_pembayaran && !$paket->setoran => 'Catat setoran COD sebesar Rp' . number_format($paket->nilai_cod, 0, ',', '.') . ' setelah kurir menyerahkan dana ke loket.',
            $paket->status === 'Terkirim' => 'Pengiriman selesai. Tidak ada tindakan lanjutan yang diperlukan.',
            $paket->status === 'Retur' => 'Paket berstatus Retur dan proses pengiriman dihentikan.',
            default => 'Pantau status pengiriman pada lini masa di bawah.',
        };

        $isDangerStep = $paket->status === 'Retur' || ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2);
        $daftarRiwayat = $paket->daftarRiwayat->sortByDesc('id')->values();
    @endphp

    <div class="space-y-5">
        {{-- INFORMASI PENGIRIMAN --}}
        <x-card>
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-line">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-control border border-dashed border-navy-900/40 bg-bg font-mono tabular-nums text-sm font-bold tracking-wide text-navy-900"
                        aria-label="Nomor resi {{ $paket->no_resi }}"
                    >
                        <svg class="w-4 h-4 text-gold-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16.5 9.4 7.55 4.24"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/>
                        </svg>
                        <span>{{ $paket->no_resi }}</span>
                    </span>

                    <x-status-badge :status="$paket->status" />

                    @if ($paket->perlu_verifikasi)
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-badge text-xs font-semibold bg-warning-bg text-warning-text"
                            title="Zona dipilih manual atau berat diimpor tanpa desimal; silakan periksa ulang."
                        >
                            Perlu verifikasi
                        </span>
                    @endif
                </div>

                <span class="text-xs text-muted tabular-nums">
                    Masuk: {{ $paket->tanggal_masuk?->format('d-m-Y') ?? '-' }}
                </span>
            </div>

            <div class="mb-5 px-4 py-3 rounded-control border text-sm {{ $isDangerStep ? 'bg-danger-bg/60 border-danger-text/20 text-danger-text' : 'bg-navy-50 border-navy-900/15 text-navy-900' }}">
                <p>
                    <strong class="font-semibold">Langkah selanjutnya:</strong>
                    <span class="{{ $isDangerStep ? 'text-danger-text' : 'text-ink' }}">{{ $langkahSelanjutnya }}</span>
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-4 text-sm">
                <div class="pb-3 border-b border-line/70">
                    <span class="block text-xs text-muted">Pengirim</span>
                    <strong class="block mt-0.5 text-ink">{{ $paket->pelanggan->nama }}</strong>
                </div>
                <div class="pb-3 border-b border-line/70">
                    <span class="block text-xs text-muted">Penerima</span>
                    <strong class="block mt-0.5 text-ink">{{ $paket->nama_penerima }}</strong>
                </div>
                <div class="pb-3 border-b border-line/70">
                    <span class="block text-xs text-muted">Telepon penerima</span>
                    <strong class="block mt-0.5 tabular-nums text-ink">{{ $paket->telepon_penerima }}</strong>
                </div>
                <div class="pb-3 border-b border-line/70 sm:col-span-2 lg:col-span-2">
                    <span class="block text-xs text-muted">Alamat penerima</span>
                    <strong class="block mt-0.5 text-ink font-medium">{{ $paket->alamat_penerima ?: '-' }}</strong>
                </div>
                <div class="pb-3 border-b border-line/70">
                    <span class="block text-xs text-muted">Kota tujuan</span>
                    <strong class="block mt-0.5 text-ink">{{ $paket->kota_tujuan }}</strong>
                </div>
                <div class="pb-3 border-b border-line/70">
                    <span class="block text-xs text-muted">Zona tarif</span>
                    <strong class="block mt-0.5 text-ink">
                        {{ $paket->zona ? 'Zona ' . $paket->zona : '-' }}
                        @if ($paket->status_zona)
                            <span class="font-normal text-xs text-muted">(dipilih manual)</span>
                        @endif
                    </strong>
                </div>
                <div class="pb-3 border-b border-line/70">
                    <span class="block text-xs text-muted">Layanan</span>
                    <strong class="block mt-0.5 text-ink">{{ $paket->layanan }}</strong>
                </div>
                <div class="pb-3 border-b border-line/70">
                    <span class="block text-xs text-muted">Berat asli / dibulatkan</span>
                    <strong class="block mt-0.5 tabular-nums text-ink">
                        {{ $paket->berat_asli !== null ? $paket->berat_asli . ' kg' : '-' }}
                        <span class="text-muted font-normal">/</span>
                        {{ $paket->berat_bulat !== null ? $paket->berat_bulat . ' kg' : '-' }}
                    </strong>
                </div>
                <div class="pb-3 border-b border-line/70">
                    <span class="block text-xs text-muted">Kurir</span>
                    <strong class="block mt-0.5 text-ink">{{ $paket->kurir ? $paket->kurir->kode . ' - ' . $paket->kurir->nama : 'Belum ditugaskan' }}</strong>
                </div>
                <div class="pb-3 border-b border-line/70">
                    <span class="block text-xs text-muted">Jumlah gagal kirim</span>
                    <strong class="block mt-0.5 tabular-nums text-ink">{{ $paket->jumlah_gagal }} kali</strong>
                </div>
            </div>
        </x-card>

        {{-- RINCIAN BIAYA --}}
        <x-card title="Rincian Biaya">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-3.5 rounded-control bg-bg border border-line">
                    <span class="block text-xs text-muted">Ongkir</span>
                    <strong class="block mt-1 tabular-nums text-ink">{{ $paket->ongkir !== null ? 'Rp' . number_format($paket->ongkir, 0, ',', '.') : 'Belum dihitung' }}</strong>
                </div>
                @if ($paket->status_pembayaran)
                    <div class="p-3.5 rounded-control bg-bg border border-line">
                        <span class="block text-xs text-muted">Biaya COD</span>
                        <strong class="block mt-1 tabular-nums text-ink">Rp{{ number_format($paket->biaya_cod, 0, ',', '.') }}</strong>
                    </div>
                @endif
                <div class="p-3.5 rounded-control bg-bg border border-navy-900/20">
                    <span class="block text-xs text-muted">Dibayar pengirim di loket</span>
                    <strong class="block mt-1 tabular-nums text-navy-900">Rp{{ number_format(($paket->ongkir ?? 0) + $paket->biaya_cod, 0, ',', '.') }}</strong>
                </div>
                @if ($paket->status_pembayaran)
                    <div class="p-3.5 rounded-control bg-bg border border-line">
                        <span class="block text-xs text-muted">Nilai COD dari penerima</span>
                        <strong class="block mt-1 tabular-nums text-ink">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</strong>
                    </div>
                @endif
            </div>
        </x-card>

        {{-- SETORAN COD --}}
        @if ($paket->status_pembayaran)
            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 mb-4 border-b border-line">
                    <h2 class="text-sm font-semibold text-navy-900">Setoran COD</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-badge text-xs font-semibold {{ $paket->setoran ? 'bg-success-bg text-success-text' : 'bg-warning-bg text-warning-text' }}">
                        {{ $paket->setoran ? 'Sudah Disetor' : 'Belum Disetor' }}
                    </span>
                </div>

                @if ($paket->setoran)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-3.5 rounded-control bg-bg border border-line">
                            <span class="block text-xs text-muted">Jumlah setoran</span>
                            <strong class="block mt-1 tabular-nums text-ink">Rp{{ number_format($paket->setoran->jumlah, 0, ',', '.') }}</strong>
                        </div>
                        <div class="p-3.5 rounded-control bg-bg border border-line">
                            <span class="block text-xs text-muted">Waktu setoran</span>
                            <strong class="block mt-1 tabular-nums text-ink">{{ $paket->setoran->disetor_pada->format('d-m-Y H:i') }}</strong>
                        </div>
                    </div>
                @else
                    <div class="p-3.5 rounded-control bg-bg border border-line text-sm">
                        <span class="block text-xs text-muted">Jumlah yang harus disetor</span>
                        <strong class="block mt-1 tabular-nums text-ink">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</strong>
                    </div>
                    @if (request()->user()->role === 'admin')
                        @if ($paket->status === 'Terkirim')
                            <div class="mt-4">
                                <x-button variant="primary" data-open-package-modal="setoranModal">Catat Setoran</x-button>
                            </div>
                        @else
                            <p class="mt-3 text-xs text-muted">Setoran dicatat setelah paket berstatus Terkirim.</p>
                        @endif
                    @else
                        <p class="mt-3 text-xs text-muted">Pencatatan setoran dilakukan oleh Admin.</p>
                    @endif
                @endif
            </x-card>
        @endif

        {{-- RIWAYAT STATUS (TIMELINE VERTIKAL) --}}
        <x-card title="Riwayat Status" subtitle="Urutan perubahan status dari terbaru hingga awal">
            @if ($daftarRiwayat->isEmpty())
                <x-empty-state
                    title="Belum ada riwayat status"
                    description="Perubahan status pengiriman akan tercatat otomatis di lini masa ini."
                />
            @else
                <ol class="relative border-l-2 border-dashed border-line ml-2.5 pl-6 space-y-6 my-1" aria-label="Lini masa riwayat status paket">
                    @foreach ($daftarRiwayat as $riwayat)
                        <li class="relative">
                            <span
                                class="absolute -left-[31px] top-1.5 w-3.5 h-3.5 rounded-full {{ $loop->first ? 'bg-gold-500 border-2 border-white ring-4 ring-gold-50' : 'bg-surface border-2 border-navy-900/35' }}"
                                aria-hidden="true"
                            ></span>

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <x-status-badge :status="$riwayat->status_ke" />
                                    @if ($loop->first)
                                        <span class="text-xs font-medium text-gold-700">Status terbaru</span>
                                    @endif
                                </div>
                                <time class="text-xs text-muted tabular-nums">
                                    {{ $riwayat->dibuat_pada?->format('d-m-Y H:i') ?? '-' }}
                                </time>
                            </div>

                            <p class="mt-1.5 text-sm font-medium text-ink">
                                {{ $riwayat->tipe_pelaku }}: {{ $riwayat->nama_pelaku }}
                            </p>

                            @if ($riwayat->catatan)
                                <p class="mt-1 text-xs text-muted leading-relaxed">
                                    {{ $riwayat->catatan }}
                                </p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </x-card>

        {{-- TOMBOL BAGIAN BAWAH --}}
        <div class="flex justify-end">
            <x-button variant="secondary" :href="route('paket.index')">Kembali</x-button>
        </div>
    </div>

    @if (request()->user()->role === 'admin')
        {{-- MODAL SETORAN COD --}}
        @if ($paket->status_pembayaran && !$paket->setoran && $paket->status === 'Terkirim')
            <div class="form-modal-backdrop" id="setoranModal" data-ui-modal data-package-action-modal data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}" aria-hidden="true" hidden>
                <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-md bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="setoranModalTitle">
                    <div class="flex items-start justify-between gap-4 pb-4 mb-4 border-b border-line">
                        <div>
                            <h2 id="setoranModalTitle" class="text-lg font-bold text-navy-900">Catat Setoran COD</h2>
                            <p class="text-xs text-muted mt-0.5">Pastikan dana dari kurir sudah diterima di loket.</p>
                        </div>
                        <button type="button" data-close-package-modal class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" aria-label="Tutup dialog">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('paket.setoran', $paket) }}" class="space-y-4" data-submit-guard>
                        @csrf
                        <p class="p-3 rounded-control bg-bg border border-line text-sm text-ink">
                            Jumlah setoran: <strong class="tabular-nums">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</strong>
                        </p>
                        <div class="flex flex-wrap justify-end gap-2 pt-4 border-t border-line">
                            <x-button variant="secondary" data-close-package-modal>Batal</x-button>
                            <x-button type="submit" variant="primary" data-submit-button data-processing-text="Menyimpan...">Simpan setoran</x-button>
                        </div>
                    </form>
                </section>
            </div>
        @endif

        {{-- MODAL PROSES TRANSIT --}}
        @if ($paket->status === 'Diterima')
            <div class="form-modal-backdrop" id="transitModal" data-ui-modal data-package-action-modal data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}" aria-hidden="true" hidden>
                <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-md bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="transitModalTitle">
                    <div class="flex items-start justify-between gap-4 pb-4 mb-4 border-b border-line">
                        <div>
                            <h2 id="transitModalTitle" class="text-lg font-bold text-navy-900">Proses ke Transit</h2>
                            <p class="text-xs text-muted mt-0.5">Paket siap diteruskan ke bagian penugasan kurir.</p>
                        </div>
                        <button type="button" data-close-package-modal class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" aria-label="Tutup dialog">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('paket.transit', $paket) }}" class="space-y-4" data-submit-guard>
                        @csrf
                        @error('paket')
                            <p class="p-3 rounded-control bg-danger-bg border border-danger-text/20 text-danger-text text-xs" role="alert">{{ $message }}</p>
                        @enderror
                        <x-field name="catatan" label="Catatan (opsional)" id="catatanTransit">
                            <input type="text" id="catatanTransit" name="catatan" value="{{ old('catatan') }}" class="w-full min-h-[44px] sm:min-h-[40px] px-3 text-sm border border-line rounded-control bg-surface text-ink focus:border-navy-900">
                        </x-field>
                        <div class="flex flex-wrap justify-end gap-2 pt-4 border-t border-line">
                            <x-button variant="secondary" data-close-package-modal>Batal</x-button>
                            <x-button type="submit" variant="primary" data-submit-button data-processing-text="Memproses...">Ke Transit</x-button>
                        </div>
                    </form>
                </section>
            </div>
        @endif

        {{-- MODAL PENUGASAN KURIR --}}
        @if ($paket->status === 'Transit' || ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal < 2))
            <div class="form-modal-backdrop" id="tugaskanModal" data-ui-modal data-package-action-modal data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}" aria-hidden="true" hidden>
                <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-md bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="tugaskanModalTitle">
                    <div class="flex items-start justify-between gap-4 pb-4 mb-4 border-b border-line">
                        <div>
                            <h2 id="tugaskanModalTitle" class="text-lg font-bold text-navy-900">Tugaskan Kurir</h2>
                            <p class="text-xs text-muted mt-0.5">Pilih kurir aktif untuk mengantar paket ini.</p>
                        </div>
                        <button type="button" data-close-package-modal class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" aria-label="Tutup dialog">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('paket.tugaskan', $paket) }}" class="space-y-4" data-submit-guard>
                        @csrf
                        @error('paket')
                            <p class="p-3 rounded-control bg-danger-bg border border-danger-text/20 text-danger-text text-xs" role="alert">{{ $message }}</p>
                        @enderror
                        <x-field name="id_kurir" label="Pilih kurir" id="idKurir" required>
                            <select name="id_kurir" id="idKurir" required @if ($errors->has('id_kurir')) aria-invalid="true" @endif class="w-full min-h-[44px] sm:min-h-[40px] px-3 text-sm border rounded-control bg-surface text-ink focus:border-navy-900 {{ $errors->has('id_kurir') ? 'border-danger-text' : 'border-line' }}">
                                <option value="">Pilih kurir</option>
                                @foreach ($daftarKurirAktif as $kurir)
                                    <option value="{{ $kurir->id }}" @selected(old('id_kurir') == $kurir->id)>{{ $kurir->kode }} - {{ $kurir->nama }} ({{ $kurir->jumlah_paket_dikirim }} paket Dikirim)</option>
                                @endforeach
                            </select>
                        </x-field>
                        <x-field name="catatan" label="Catatan (opsional)" id="catatanTugaskan">
                            <input type="text" id="catatanTugaskan" name="catatan" value="{{ old('catatan') }}" class="w-full min-h-[44px] sm:min-h-[40px] px-3 text-sm border border-line rounded-control bg-surface text-ink focus:border-navy-900">
                        </x-field>
                        <div class="flex flex-wrap justify-end gap-2 pt-4 border-t border-line">
                            <x-button variant="secondary" data-close-package-modal>Batal</x-button>
                            <x-button type="submit" variant="primary" data-submit-button data-processing-text="Menugaskan...">Tugaskan kurir</x-button>
                        </div>
                    </form>
                </section>
            </div>
        @endif

        {{-- MODAL RETUR --}}
        @if ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2)
            <div class="form-modal-backdrop" id="returModal" data-ui-modal data-package-action-modal data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}" aria-hidden="true" hidden>
                <section data-ui-modal-dialog tabindex="-1" class="w-full max-w-md bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none" role="dialog" aria-modal="true" aria-labelledby="returModalTitle">
                    <div class="flex items-start justify-between gap-4 pb-4 mb-4 border-b border-line">
                        <div>
                            <h2 id="returModalTitle" class="text-lg font-bold text-danger-text">Set Retur</h2>
                            <p class="text-xs text-muted mt-0.5">Tindakan ini menghentikan pengiriman paket.</p>
                        </div>
                        <button type="button" data-close-package-modal class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 cursor-pointer" aria-label="Tutup dialog">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>
                    <form
                        method="POST"
                        action="{{ route('paket.retur', $paket) }}"
                        class="space-y-4"
                        data-submit-guard
                        data-confirm-title="Tetapkan status Retur?"
                        data-confirm-message="Paket {{ $paket->no_resi }} akan ditandai Retur dan pengiriman dihentikan permanen. Status Retur tidak dapat diubah kembali."
                        data-confirm-label="Ya, set retur"
                    >
                        @csrf
                        <p class="p-3 rounded-control bg-danger-bg border border-danger-text/20 text-xs text-danger-text leading-relaxed">
                            Paket sudah gagal kirim 2 kali. Menetapkan status Retur bersifat final dan paket tidak dapat dikirim ulang.
                        </p>
                        @error('paket')
                            <p class="p-3 rounded-control bg-danger-bg border border-danger-text/20 text-danger-text text-xs" role="alert">{{ $message }}</p>
                        @enderror
                        <x-field name="catatan" label="Alasan / catatan retur (opsional)" id="catatanRetur">
                            <input type="text" id="catatanRetur" name="catatan" value="{{ old('catatan') }}" class="w-full min-h-[44px] sm:min-h-[40px] px-3 text-sm border border-line rounded-control bg-surface text-ink focus:border-navy-900">
                        </x-field>
                        <div class="flex flex-wrap justify-end gap-2 pt-4 border-t border-line">
                            <x-button variant="secondary" data-close-package-modal>Batal</x-button>
                            <x-button type="submit" variant="danger" data-submit-button data-processing-text="Memproses...">Set Retur</x-button>
                        </div>
                    </form>
                </section>
            </div>
        @endif
    @endif
@endsection
