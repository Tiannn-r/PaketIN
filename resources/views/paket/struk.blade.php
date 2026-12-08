@extends('layouts.admin')

@section('judul', 'Detail Paket')
@section('title', 'Detail Paket')
@section('subtitle', 'Resi: ' . $paket->no_resi)

@section('actions')
    @if (request()->user()->role === 'admin')
        @if ($paket->status === 'Diterima')
            <button type="button" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer" data-open-package-modal="transitModal">Ke Transit</button>
        @elseif ($paket->status === 'Transit' || ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal < 2))
            <button type="button" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer" data-open-package-modal="tugaskanModal">Tugaskan</button>
        @elseif ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2)
            <button type="button" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer" data-open-package-modal="returModal">Set Retur</button>
        @endif
    @endif
@endsection

@section('isi')
    @php
        $detailBadge = match ($paket->status) {
            'Terkirim' => 'bg-[#E6F4EA] text-[#135D33]',
            'Dikirim' => 'bg-[#E8F0FE] text-[#1B4B98]',
            'Diterima', 'Transit' => 'bg-[#FEF3C7] text-[#92400E]',
            'Gagal Kirim', 'Retur' => 'bg-[#FEE2E2] text-[#991B1B]',
            default => 'bg-slate-100 text-[#1E293B]',
        };
    @endphp

    <div class="space-y-5">
        {{-- INFORMASI PENGIRIMAN --}}
        <section class="bg-white border border-[#DFE4EA] rounded-lg p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 mb-4 border-b border-[#DFE4EA]">
                <h2 class="text-sm font-bold text-[#0F2942]">Informasi Pengiriman</h2>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $detailBadge }}">{{ $paket->status }}</span>
                    @if ($paket->perlu_verifikasi)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEF3C7] text-[#92400E]">Perlu verifikasi</span>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-4 text-sm">
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Nomor Resi</span>
                    <strong class="block mt-0.5 font-mono text-[#0F2942]">{{ $paket->no_resi }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Pengirim</span>
                    <strong class="block mt-0.5 text-[#1E293B]">{{ $paket->pelanggan->nama }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Penerima</span>
                    <strong class="block mt-0.5 text-[#1E293B]">{{ $paket->nama_penerima }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Telepon Penerima</span>
                    <strong class="block mt-0.5 text-[#1E293B]">{{ $paket->telepon_penerima }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Alamat Penerima</span>
                    <strong class="block mt-0.5 text-[#1E293B]">{{ $paket->alamat_penerima }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Kota Tujuan</span>
                    <strong class="block mt-0.5 text-[#1E293B]">{{ $paket->kota_tujuan }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Zona</span>
                    <strong class="block mt-0.5 text-[#1E293B]">{{ $paket->zona ?? '-' }} @if ($paket->status_zona)(Manual)@endif</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Layanan</span>
                    <strong class="block mt-0.5 text-[#1E293B]">{{ $paket->layanan }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Berat Asli</span>
                    <strong class="block mt-0.5 tabular-nums text-[#1E293B]">{{ $paket->berat_asli !== null ? $paket->berat_asli . ' kg' : '-' }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Berat Dibulatkan</span>
                    <strong class="block mt-0.5 tabular-nums text-[#1E293B]">{{ $paket->berat_bulat !== null ? $paket->berat_bulat . ' kg' : '-' }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Kurir</span>
                    <strong class="block mt-0.5 text-[#1E293B]">{{ $paket->kurir ? $paket->kurir->kode . ' - ' . $paket->kurir->nama : '-' }}</strong>
                </div>
                <div class="pb-3 border-b border-[#DFE4EA]/60">
                    <span class="block text-xs text-[#52606D]">Jumlah Gagal Kirim</span>
                    <strong class="block mt-0.5 tabular-nums text-[#1E293B]">{{ $paket->jumlah_gagal }}</strong>
                </div>
            </div>
        </section>

        {{-- RINCIAN BIAYA --}}
        <section class="bg-white border border-[#DFE4EA] rounded-lg p-5 sm:p-6">
            <div class="pb-3.5 mb-4 border-b border-[#DFE4EA]">
                <h2 class="text-sm font-bold text-[#0F2942]">Rincian Biaya</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#DFE4EA]">
                    <span class="block text-xs text-[#52606D]">Ongkir</span>
                    <strong class="block mt-1 tabular-nums text-[#1E293B]">{{ $paket->ongkir !== null ? 'Rp' . number_format($paket->ongkir, 0, ',', '.') : 'Belum dihitung' }}</strong>
                </div>
                @if ($paket->status_pembayaran)
                    <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#DFE4EA]">
                        <span class="block text-xs text-[#52606D]">Biaya COD</span>
                        <strong class="block mt-1 tabular-nums text-[#1E293B]">Rp{{ number_format($paket->biaya_cod, 0, ',', '.') }}</strong>
                    </div>
                @endif
                <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#0F2942]/20">
                    <span class="block text-xs text-[#52606D]">Dibayar Pengirim di Loket</span>
                    <strong class="block mt-1 tabular-nums text-[#0F2942]">Rp{{ number_format(($paket->ongkir ?? 0) + $paket->biaya_cod, 0, ',', '.') }}</strong>
                </div>
                @if ($paket->status_pembayaran)
                    <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#DFE4EA]">
                        <span class="block text-xs text-[#52606D]">Nilai COD dari Penerima</span>
                        <strong class="block mt-1 tabular-nums text-[#1E293B]">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</strong>
                    </div>
                @endif
            </div>
        </section>

        {{-- SETORAN COD --}}
        @if ($paket->status_pembayaran)
            <section class="bg-white border border-[#DFE4EA] rounded-lg p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 mb-4 border-b border-[#DFE4EA]">
                    <h2 class="text-sm font-bold text-[#0F2942]">Setoran COD</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $paket->setoran ? 'bg-[#E6F4EA] text-[#135D33]' : 'bg-[#FEF3C7] text-[#92400E]' }}">
                        {{ $paket->setoran ? 'Sudah Disetor' : 'Belum Disetor' }}
                    </span>
                </div>
                @if ($paket->setoran)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#DFE4EA]">
                            <span class="block text-xs text-[#52606D]">Jumlah Setoran</span>
                            <strong class="block mt-1 tabular-nums text-[#1E293B]">Rp{{ number_format($paket->setoran->jumlah, 0, ',', '.') }}</strong>
                        </div>
                        <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#DFE4EA]">
                            <span class="block text-xs text-[#52606D]">Waktu Setoran</span>
                            <strong class="block mt-1 text-[#1E293B]">{{ $paket->setoran->disetor_pada->format('d-m-Y H:i') }}</strong>
                        </div>
                    </div>
                @else
                    <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#DFE4EA] text-sm">
                        <span class="block text-xs text-[#52606D]">Jumlah yang Harus Disetor</span>
                        <strong class="block mt-1 tabular-nums text-[#1E293B]">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</strong>
                    </div>
                    @if (request()->user()->role === 'admin')
                        @if ($paket->status === 'Terkirim')
                            <div class="mt-4">
                                <button type="button" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer" data-open-package-modal="setoranModal">Catat Setoran</button>
                            </div>
                        @else
                            <p class="mt-3 text-xs text-[#52606D]">Setoran dicatat setelah status Terkirim.</p>
                        @endif
                    @else
                        <p class="mt-3 text-xs text-[#52606D]">Pencatatan setoran dilakukan oleh Admin.</p>
                    @endif
                @endif
            </section>
        @endif

        {{-- RIWAYAT STATUS --}}
        <section class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-[#DFE4EA]">
                <h2 class="text-sm font-bold text-[#0F2942]">Riwayat Status</h2>
            </div>
            <div data-pagination data-page-size="10">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left border-collapse">
                        <thead class="bg-[#F7F8FA] border-b border-[#DFE4EA]">
                            <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3">Dari</th>
                                <th class="px-4 py-3">Ke</th>
                                <th class="px-4 py-3">Pelaku</th>
                                <th class="px-4 py-3">Catatan</th>
                            </tr>
                        </thead>
                        <tbody data-page-items class="divide-y divide-[#DFE4EA] text-sm">
                            @forelse ($paket->daftarRiwayat as $riwayat)
                                @php
                                    $riwayatBadge = match ($riwayat->status_ke) {
                                        'Terkirim' => 'bg-[#E6F4EA] text-[#135D33]',
                                        'Dikirim' => 'bg-[#E8F0FE] text-[#1B4B98]',
                                        'Diterima', 'Transit' => 'bg-[#FEF3C7] text-[#92400E]',
                                        'Gagal Kirim', 'Retur' => 'bg-[#FEE2E2] text-[#991B1B]',
                                        default => 'bg-slate-100 text-[#1E293B]',
                                    };
                                @endphp
                                <tr data-page-item class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 text-xs text-[#52606D] whitespace-nowrap">{{ $riwayat->dibuat_pada?->format('d-m-Y H:i') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-[#52606D]">{{ $riwayat->status_dari ?? '-' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $riwayatBadge }}">{{ $riwayat->status_ke }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-[#1E293B]">{{ $riwayat->tipe_pelaku }}: {{ $riwayat->nama_pelaku }}</td>
                                    <td class="px-4 py-3 text-[#52606D]">{{ $riwayat->catatan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-[#52606D]">Belum ada riwayat status.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="table-pagination" data-pagination-controls></div>
            </div>
        </section>

        {{-- TOMBOL BAGIAN BAWAH --}}
        <div class="flex justify-end">
            <a href="{{ route('paket.index') }}" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#1E293B] hover:bg-[#F7F8FA] text-sm font-semibold transition-colors">Kembali</a>
        </div>
    </div>

    @if (request()->user()->role === 'admin')
        {{-- MODAL SETORAN COD --}}
        @if ($paket->status_pembayaran && !$paket->setoran && $paket->status === 'Terkirim')
            <div class="form-modal-backdrop" id="setoranModal" data-package-action-modal data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}" aria-hidden="true" hidden>
                <section class="w-full max-w-md bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="setoranModalTitle">
                    <div class="pb-4 mb-4 border-b border-[#DFE4EA]">
                        <h2 id="setoranModalTitle" class="text-lg font-bold text-[#0F2942]">Catat Setoran COD</h2>
                    </div>
                    <form method="POST" action="{{ route('paket.setoran', $paket) }}" class="space-y-4">
                        @csrf
                        <p class="p-3 rounded-md bg-[#F7F8FA] border border-[#DFE4EA] text-sm text-[#1E293B]">
                            Jumlah setoran: <strong class="tabular-nums">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</strong>
                        </p>
                        <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                            <button type="button" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F7F8FA] text-sm font-semibold cursor-pointer" data-close-package-modal>Batal</button>
                            <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold cursor-pointer">Simpan</button>
                        </div>
                    </form>
                </section>
            </div>
        @endif

        {{-- MODAL PROSES TRANSIT --}}
        @if ($paket->status === 'Diterima')
            <div class="form-modal-backdrop" id="transitModal" data-package-action-modal data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}" aria-hidden="true" hidden>
                <section class="w-full max-w-md bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="transitModalTitle">
                    <div class="pb-4 mb-4 border-b border-[#DFE4EA]">
                        <h2 id="transitModalTitle" class="text-lg font-bold text-[#0F2942]">Ke Transit</h2>
                    </div>
                    <form method="POST" action="{{ route('paket.transit', $paket) }}" class="space-y-4">
                        @csrf
                        @error('paket')
                            <p class="p-3 rounded-md bg-[#FEE2E2] border border-[#FECACA] text-[#991B1B] text-xs">{{ $message }}</p>
                        @enderror
                        <div>
                            <label for="catatanTransit" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Catatan (opsional)</label>
                            <input type="text" id="catatanTransit" name="catatan" value="{{ old('catatan') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                        </div>
                        <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                            <button type="button" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F7F8FA] text-sm font-semibold cursor-pointer" data-close-package-modal>Batal</button>
                            <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold cursor-pointer">Proses</button>
                        </div>
                    </form>
                </section>
            </div>
        @endif

        {{-- MODAL PENUGASAN KURIR --}}
        @if ($paket->status === 'Transit' || ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal < 2))
            <div class="form-modal-backdrop" id="tugaskanModal" data-package-action-modal data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}" aria-hidden="true" hidden>
                <section class="w-full max-w-md bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="tugaskanModalTitle">
                    <div class="pb-4 mb-4 border-b border-[#DFE4EA]">
                        <h2 id="tugaskanModalTitle" class="text-lg font-bold text-[#0F2942]">Tugaskan Kurir</h2>
                    </div>
                    <form method="POST" action="{{ route('paket.tugaskan', $paket) }}" class="space-y-4">
                        @csrf
                        @error('paket')
                            <p class="p-3 rounded-md bg-[#FEE2E2] border border-[#FECACA] text-[#991B1B] text-xs">{{ $message }}</p>
                        @enderror
                        <div>
                            <label for="idKurir" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Pilih Kurir</label>
                            <select name="id_kurir" id="idKurir" required class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                                <option value="">Pilih kurir</option>
                                @foreach ($daftarKurirAktif as $kurir)
                                    <option value="{{ $kurir->id }}" @selected(old('id_kurir') == $kurir->id)>{{ $kurir->kode }} - {{ $kurir->nama }} ({{ $kurir->jumlah_paket_dikirim }} paket Dikirim)</option>
                                @endforeach
                            </select>
                            @error('id_kurir')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>
                        <div>
                            <label for="catatanTugaskan" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Catatan (opsional)</label>
                            <input type="text" id="catatanTugaskan" name="catatan" value="{{ old('catatan') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('catatan')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                            <button type="button" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F7F8FA] text-sm font-semibold cursor-pointer" data-close-package-modal>Batal</button>
                            <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold cursor-pointer">Tugaskan</button>
                        </div>
                    </form>
                </section>
            </div>
        @endif

        {{-- MODAL RETUR --}}
        @if ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2)
            <div class="form-modal-backdrop" id="returModal" data-package-action-modal data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}" aria-hidden="true" hidden>
                <section class="w-full max-w-md bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="returModalTitle">
                    <div class="pb-4 mb-4 border-b border-[#DFE4EA]">
                        <h2 id="returModalTitle" class="text-lg font-bold text-[#0F2942]">Set Retur</h2>
                        <p class="text-xs text-[#52606D] mt-0.5">Gagal kirim 2 kali.</p>
                    </div>
                    <form method="POST" action="{{ route('paket.retur', $paket) }}" class="space-y-4">
                        @csrf
                        @error('paket')
                            <p class="p-3 rounded-md bg-[#FEE2E2] border border-[#FECACA] text-[#991B1B] text-xs">{{ $message }}</p>
                        @enderror
                        <div>
                            <label for="catatanRetur" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Catatan (opsional)</label>
                            <input type="text" id="catatanRetur" name="catatan" value="{{ old('catatan') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                        </div>
                        <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                            <button type="button" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F7F8FA] text-sm font-semibold cursor-pointer" data-close-package-modal>Batal</button>
                            <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold cursor-pointer">Set Retur</button>
                        </div>
                    </form>
                </section>
            </div>
        @endif
    @endif
@endsection
