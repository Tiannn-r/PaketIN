@extends('layouts.admin')

@section('judul', 'Daftar Paket')
@section('title', 'Daftar Paket')
@section('subtitle', 'Pantau resi dan status pengiriman')

@section('actions')
    @if (request()->user()->role === 'admin')
        <button type="button"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer"
                data-open-package-create>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
            <span>Tambah Paket</span>
        </button>
    @endif
@endsection

@section('isi')
    <div data-pagination data-page-size="10" class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] text-left border-collapse">
                <thead class="bg-[#F7F8FA] border-b border-[#DFE4EA]">
                    <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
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
                <tbody data-page-items class="divide-y divide-[#DFE4EA] text-sm">
                    @forelse ($daftarPaket as $paket)
                        @php
                            $badgeClass = match ($paket->status) {
                                'Terkirim' => 'bg-[#E6F4EA] text-[#135D33]',
                                'Dikirim' => 'bg-[#E8F0FE] text-[#1B4B98]',
                                'Diterima', 'Transit' => 'bg-[#FEF3C7] text-[#92400E]',
                                'Gagal Kirim', 'Retur' => 'bg-[#FEE2E2] text-[#991B1B]',
                                default => 'bg-slate-100 text-[#1E293B]',
                            };
                        @endphp
                        <tr data-page-item class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <a href="{{ route('paket.show', $paket) }}" class="font-mono text-xs font-semibold text-[#0F2942] hover:text-[#C88A2E] hover:underline">
                                    {{ $paket->no_resi }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-[#1E293B]">{{ $paket->pelanggan->nama }}</td>
                            <td class="px-4 py-3.5 text-[#1E293B]">{{ $paket->nama_penerima }}</td>
                            <td class="px-4 py-3.5 text-[#52606D]">{{ $paket->kota_tujuan }}</td>
                            <td class="px-4 py-3.5 text-[#52606D] whitespace-nowrap">
                                {{ $paket->zona ?? '-' }}
                                @if ($paket->status_zona)
                                    <span class="ml-1 px-1.5 py-0.5 text-[10px] font-medium rounded bg-[#F7F8FA] border border-[#DFE4EA] text-[#52606D]">manual</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-[#52606D]">{{ $paket->layanan }}</td>
                            <td class="px-4 py-3.5 text-right font-medium tabular-nums text-[#1E293B] whitespace-nowrap">
                                {{ $paket->status_pembayaran ? 'Rp' . number_format($paket->nilai_cod, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $paket->status }}
                                </span>
                                @if ($paket->perlu_verifikasi)
                                    <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-[#FEF3C7] text-[#92400E]">Verifikasi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-sm text-[#52606D]">Belum ada data paket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-pagination" data-pagination-controls></div>
    </div>

    {{-- MODAL INPUT PAKET --}}
    @if (request()->user()->role === 'admin')
        <div class="form-modal-backdrop" id="packageCreateModal" data-form-url="{{ route('paket.create') }}" data-open-on-load="{{ ($errors->any() || session('perlu_zona_manual')) ? 'true' : 'false' }}" aria-hidden="true" hidden>
            <section class="w-full max-w-xl max-h-[calc(100vh-2rem)] overflow-y-auto bg-white border border-[#DFE4EA] rounded-lg p-6" role="dialog" aria-modal="true" aria-labelledby="packageFormTitle">
                <div class="pb-4 mb-5 border-b border-[#DFE4EA]">
                    <h2 id="packageFormTitle" class="text-lg font-bold text-[#0F2942]">Tambah Paket</h2>
                </div>

                @if ($errors->any())
                    <div class="mb-4 px-3.5 py-2.5 rounded-md bg-[#FEE2E2] border border-[#FECACA] text-[#991B1B] text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form id="packageCreateForm" method="POST" action="{{ route('paket.store') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="idPelanggan" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Pengirim</label>
                            <select name="id_pelanggan" id="idPelanggan" data-selected="{{ old('id_pelanggan') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                                <option value="">Memuat pelanggan...</option>
                            </select>
                            @error('id_pelanggan')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div>
                            <label for="namaPenerima" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Nama Penerima</label>
                            <input type="text" id="namaPenerima" name="nama_penerima" value="{{ old('nama_penerima') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('nama_penerima')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div>
                            <label for="teleponPenerima" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Telepon Penerima</label>
                            <input type="text" id="teleponPenerima" name="telepon_penerima" value="{{ old('telepon_penerima') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('telepon_penerima')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="alamatPenerima" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Alamat Penerima</label>
                            <input type="text" id="alamatPenerima" name="alamat_penerima" value="{{ old('alamat_penerima') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('alamat_penerima')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div>
                            <label for="kotaTujuan" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Kota Tujuan</label>
                            <input type="text" id="kotaTujuan" name="kota_tujuan" value="{{ old('kota_tujuan') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('kota_tujuan')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div>
                            <label for="beratPaket" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Berat (kg)</label>
                            <input type="number" id="beratPaket" name="berat" step="0.01" min="0.01" value="{{ old('berat') }}" placeholder="0.00" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                            @error('berat')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="layananPaket" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Layanan</label>
                            <select name="layanan" id="layananPaket" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                                <option value="Reguler" @selected(old('layanan') === 'Reguler')>Reguler</option>
                                <option value="Express" @selected(old('layanan') === 'Express')>Express</option>
                            </select>
                            @error('layanan')
                                <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="p-3 rounded-md bg-[#F7F8FA] border border-[#DFE4EA]">
                        <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-[#1E293B] cursor-pointer">
                            <input type="checkbox" name="status_pembayaran" value="1" id="cekCod" @checked(old('status_pembayaran')) class="w-4 h-4 accent-[#0F2942] rounded">
                            <span>Paket COD</span>
                        </label>
                    </div>

                    <div id="kolomNilaiCod" @if (!old('status_pembayaran')) hidden @endif>
                        <label for="nilaiCod" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Nilai COD (Rp)</label>
                        <input type="number" id="nilaiCod" name="nilai_cod" min="1" value="{{ old('nilai_cod') }}" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                        @error('nilai_cod')
                            <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                        @enderror
                    </div>

                    @if (session('perlu_zona_manual') || old('zona_manual'))
                        <div class="p-3.5 rounded-md bg-[#FEF3C7] border border-[#FDE68A] space-y-2">
                            <strong class="block text-xs font-bold text-[#92400E]">Zona Manual</strong>
                            <p class="text-xs text-[#92400E]">Pilih zona tujuan secara manual.</p>
                            <div>
                                <label for="zonaManual" class="block text-xs font-semibold text-[#1E293B] mb-1">Zona Tujuan</label>
                                <select name="zona_manual" id="zonaManual" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                                    <option value="">Pilih zona</option>
                                    <option value="1" @selected(old('zona_manual') == 1)>Zona 1 - Bandung Raya</option>
                                    <option value="2" @selected(old('zona_manual') == 2)>Zona 2 - Jawa Barat lainnya</option>
                                    <option value="3" @selected(old('zona_manual') == 3)>Zona 3 - Luar Jawa Barat</option>
                                </select>
                                @error('zona_manual')
                                    <small class="block mt-1 text-xs text-[#991B1B]">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    @endif

                    <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                        <button type="button" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F7F8FA] text-sm font-semibold cursor-pointer" data-close-package-create>Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer">Simpan</button>
                    </div>
                </form>
            </section>
        </div>
    @endif
@endsection
