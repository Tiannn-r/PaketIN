@extends('layouts.guest')

@section('judul', 'Cek Resi - PaketIN')

@section('isi')
    @php
        $penjelasanStatus = isset($statusPaket) ? match ($statusPaket) {
            'Diterima' => 'Paket sudah diterima di loket PaketIN dan sedang disiapkan untuk pengiriman.',
            'Transit' => 'Paket berada di pusat sortir dan sedang diteruskan ke rute pengiriman.',
            'Dikirim' => 'Paket sedang dalam perjalanan bersama kurir menuju alamat penerima.',
            'Gagal Kirim' => 'Percobaan pengantaran belum berhasil. Tim kami sedang menjadwalkan tindak lanjut.',
            'Terkirim' => 'Paket sudah diterima di tujuan.',
            'Retur' => 'Pengiriman dihentikan dan paket diproses kembali kepada pengirim.',
            default => 'Status pengiriman sedang diperbarui.',
        } : null;

        $nadaStatus = isset($statusPaket) ? match ($statusPaket) {
            'Terkirim' => 'bg-success-bg/60 border-success-text/20 text-success-text',
            'Gagal Kirim', 'Retur' => 'bg-danger-bg/60 border-danger-text/20 text-danger-text',
            default => 'bg-navy-50 border-navy-900/15 text-navy-900',
        } : null;
    @endphp

    <div class="min-h-screen flex flex-col">
        <header class="bg-navy-900 border-b border-[#0A1829]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
                <a href="{{ route('resi.index') }}" class="inline-flex items-center" aria-label="Beranda Cek Resi PaketIN">
                    <x-brand-logo variant="dark" size="sm" />
                </a>
                <span class="text-xs font-medium text-white/75">Pelacakan Pengiriman</span>
            </div>
        </header>

        <main class="flex-1 w-full max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
            {{-- Hero Pencarian Resi --}}
            <x-card>
                <div class="grid grid-cols-1 md:grid-cols-[1fr_220px] gap-6 items-center">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-navy-900 tracking-tight">Lacak pengiriman Anda</h1>
                        <p class="mt-1.5 text-sm text-muted leading-relaxed">
                            Masukkan nomor resi untuk melihat posisi dan perjalanan paket terkini.
                        </p>

                        <form method="POST" action="{{ route('resi.cek') }}" class="mt-5 flex flex-col sm:flex-row sm:items-end gap-3" data-submit-guard>
                            @csrf
                            <div class="flex-1 min-w-0">
                                <label for="no_resi" class="block text-sm font-medium text-ink mb-1.5">Nomor resi</label>
                                <input
                                    type="text"
                                    id="no_resi"
                                    name="no_resi"
                                    value="{{ old('no_resi', $noResi ?? '') }}"
                                    placeholder="Contoh: PKE-261122-0001"
                                    autocomplete="off"
                                    required
                                    @if ($errors->has('no_resi')) aria-invalid="true" aria-describedby="no_resi-error" @endif
                                    class="w-full min-h-[44px] sm:min-h-[42px] px-3.5 text-sm font-mono border rounded-control bg-surface text-ink placeholder:text-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-900 {{ $errors->has('no_resi') ? 'border-danger-text focus:border-danger-text' : 'border-line focus:border-navy-900' }}"
                                >
                            </div>
                            <x-button type="submit" variant="primary" class="sm:min-w-[128px]" data-submit-button data-processing-text="Mencari...">
                                Cek Resi
                            </x-button>
                        </form>

                        @error('no_resi')
                            <p id="no_resi-error" class="mt-3 px-3.5 py-2.5 rounded-control bg-danger-bg border border-danger-text/20 text-danger-text text-sm leading-relaxed" role="alert">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Custom Two-Tone SVG Illustration (Motif Khas #1) --}}
                    <div class="hidden md:flex items-center justify-center p-4 rounded-card bg-bg border border-line" aria-hidden="true">
                        <svg class="w-full max-w-[190px] h-auto" viewBox="0 0 220 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <line x1="16" y1="126" x2="204" y2="126" stroke="#DFE4EA" stroke-width="1.5" stroke-dasharray="4 5" />

                            {{-- Origin dot --}}
                            <circle cx="32" cy="112" r="8" fill="#EEF3F8" stroke="#0F2137" stroke-width="1.75" />
                            <circle cx="32" cy="112" r="3" fill="#0F2137" />

                            {{-- Dotted route --}}
                            <path d="M40 107 C 72 62, 102 58, 128 74" stroke="#D48D2A" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="5 5" />

                            {{-- Parcel Box --}}
                            <g transform="translate(122, 30)">
                                <polygon points="40,4 76,22 40,40 4,22" fill="#EEF3F8" stroke="#0F2137" stroke-width="2" stroke-linejoin="round" />
                                <polygon points="4,22 40,40 40,82 4,64" fill="#FFFFFF" stroke="#0F2137" stroke-width="2" stroke-linejoin="round" />
                                <polygon points="76,22 76,64 40,82 40,40" fill="#DFE4EA" stroke="#0F2137" stroke-width="2" stroke-linejoin="round" />
                                <polygon points="24,12 34,7 66,24 56,29" fill="#D48D2A" />
                                <polygon points="56,29 66,24 66,40 56,45" fill="#B8761E" />
                            </g>

                            {{-- Gold destination dot --}}
                            <circle cx="192" cy="30" r="8" fill="#FBF3E4" />
                            <circle cx="192" cy="30" r="4" fill="#D48D2A" />
                        </svg>
                    </div>
                </div>
            </x-card>

            {{-- Kartu Hasil Pelacakan --}}
            @isset($noResi)
                @php
                    $daftarRiwayat = $riwayat->reverse()->values();
                @endphp

                <x-card>
                    <x-slot:header>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="text-base font-bold text-navy-900">Hasil Pelacakan</h2>
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-control border border-dashed border-navy-900/40 bg-bg font-mono tabular-nums text-xs sm:text-sm font-bold tracking-wide text-navy-900"
                                aria-label="Nomor resi {{ $noResi }}"
                            >
                                {{ $noResi }}
                            </span>
                        </div>
                        <x-status-badge :status="$statusPaket" />
                    </x-slot:header>

                    <div class="mb-5 px-4 py-3.5 rounded-control border text-sm leading-relaxed {{ $nadaStatus }}">
                        <p class="font-medium">{{ $penjelasanStatus }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div class="p-3.5 rounded-control bg-bg border border-line">
                            <span class="block text-xs text-muted">Status terkini</span>
                            <strong class="block mt-1 text-sm text-navy-900">{{ $statusPaket }}</strong>
                        </div>
                        <div class="p-3.5 rounded-control bg-bg border border-line">
                            <span class="block text-xs text-muted">Telepon penerima</span>
                            <strong class="block mt-1 font-mono tabular-nums text-sm text-navy-900">{{ $teleponDisamarkan }}</strong>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-line">
                        <h3 class="text-sm font-semibold text-navy-900 mb-4">Riwayat pengiriman</h3>

                        @if ($daftarRiwayat->isEmpty())
                            <x-empty-state title="Belum ada riwayat" description="Riwayat perjalanan paket akan muncul di sini." />
                        @else
                            <ol class="relative border-l-2 border-dashed border-line ml-2.5 pl-6 space-y-5" aria-label="Lini masa perjalanan paket">
                                @foreach ($daftarRiwayat as $item)
                                    <li class="relative">
                                        <span
                                            class="absolute -left-[31px] top-1.5 w-3.5 h-3.5 rounded-full {{ $loop->first ? 'bg-gold-500 border-2 border-white ring-4 ring-gold-50' : 'bg-surface border-2 border-navy-900/35' }}"
                                            aria-hidden="true"
                                        ></span>

                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex items-center gap-2">
                                                <x-status-badge :status="$item['status_ke']" />
                                                @if ($loop->first)
                                                    <span class="text-xs font-medium text-gold-700">Status terbaru</span>
                                                @endif
                                            </div>
                                            <time class="text-xs text-muted tabular-nums">
                                                {{ $item['waktu']?->format('d-m-Y H:i') ?? '-' }}
                                            </time>
                                        </div>

                                        @if (!empty($item['catatan']))
                                            <p class="mt-1.5 text-sm text-ink leading-relaxed">
                                                {{ $item['catatan'] }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </x-card>
            @endisset
        </main>

        <footer class="bg-surface border-t border-line mt-auto">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                <span>PaketIN — Ekspedisi &amp; Logistik</span>
                <a href="{{ route('login') }}" class="min-h-[44px] sm:min-h-[36px] px-2 inline-flex items-center font-medium text-muted hover:text-navy-900 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-900 rounded-control">
                    Login Staf
                </a>
            </div>
        </footer>
    </div>
@endsection
