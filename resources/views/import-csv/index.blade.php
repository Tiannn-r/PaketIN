@extends('layouts.admin')

@section('judul', 'Import CSV')
@section('title', 'Import CSV')
@section('subtitle', 'Deteksi otomatis dari nama kolom')

@section('isi')
    <div class="space-y-6">
        <section class="bg-white border border-[#DFE4EA] rounded-lg p-6">
            <div class="mb-5">
                <h2 class="text-base font-bold text-[#0F2942]">Unggah Data</h2>
                <p class="text-xs text-[#52606D] mt-1">
                    @if (request()->user()->role === 'manager')
                        Manager hanya dapat mengimpor tarif.
                    @else
                        Admin dapat mengimpor staf, kurir, pelanggan, dan paket.
                    @endif
                </p>
            </div>

            <form method="POST" action="{{ route('import.csv.preview') }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row sm:items-end gap-4">
                @csrf
                <div class="flex-1 min-w-0">
                    <label for="csvFile" class="block text-xs font-semibold text-[#1E293B] mb-1.5">File CSV</label>
                    <input type="file" id="csvFile" name="file" accept=".csv,text/csv" required class="w-full px-3 py-2 text-sm border border-[#DFE4EA] rounded-md bg-[#F7F8FA] text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                    <small class="block mt-1.5 text-xs text-[#52606D]">Maksimal 10 MB. Baris pertama wajib nama kolom.</small>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors shrink-0 cursor-pointer">Periksa</button>
            </form>

            <div class="mt-6 pt-5 border-t border-[#DFE4EA]">
                <strong class="block text-xs font-semibold text-[#52606D] uppercase tracking-wider mb-2.5">Jenis data didukung</strong>
                <div class="flex flex-wrap gap-2">
                    @forelse ($jenisDiizinkan as $jenis)
                        <span class="px-2.5 py-1 rounded-md bg-[#F7F8FA] border border-[#DFE4EA] text-xs font-medium text-[#1E293B]">{{ match ($jenis) {
                            'staf' => 'Karyawan / Staf',
                            'kurir' => 'Kurir',
                            'pelanggan' => 'Pelanggan',
                            'tarif' => 'Tarif Zona',
                            'paket_historis' => 'Riwayat Paket',
                            default => $jenis,
                        } }}</span>
                    @empty
                        <span class="text-xs text-[#52606D]">Tidak ada jenis CSV yang diizinkan.</span>
                    @endforelse
                </div>

                <details class="mt-4 pt-4 border-t border-[#DFE4EA]">
                    <summary class="text-xs font-semibold text-[#0F2942] cursor-pointer hover:text-[#C88A2E]">Lihat format kolom CSV</summary>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
                        @foreach ($jenisDiizinkan as $jenis)
                            <div class="p-3 rounded-md bg-[#F7F8FA] border border-[#DFE4EA] space-y-1">
                                <strong class="block text-xs font-semibold text-[#0F2942]">{{ match ($jenis) {
                                    'staf' => 'Karyawan / Staf',
                                    'kurir' => 'Kurir',
                                    'pelanggan' => 'Pelanggan',
                                    'tarif' => 'Tarif Zona',
                                    'paket_historis' => 'Riwayat Paket',
                                    default => $jenis,
                                } }}</strong>
                                <code class="block text-[11px] font-mono text-[#52606D] break-all">{{ match ($jenis) {
                                    'staf' => 'nama,username,password,role',
                                    'kurir' => 'kode,nama,telepon',
                                    'pelanggan' => 'nama,telepon,alamat,kota',
                                    'tarif' => 'zona,nama_zona,tarif_per_kg',
                                    'paket_historis' => 'no_resi,tanggal_terima,pengirim,penerima,telepon_penerima,kota_tujuan,berat_kg,layanan,status,kode_kurir,nilai_cod',
                                    default => '',
                                } }}</code>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3 space-y-1 text-xs text-[#52606D]">
                        <p>Baris pertama wajib berisi nama kolom. Urutan kolom bebas.</p>
                        @if (request()->user()->role === 'admin')
                            <p>Role staf harus <code>admin</code> atau <code>manager</code>. Password akun baru minimal 8 karakter.</p>
                            <p>Riwayat paket membutuhkan pengirim dan kode kurir yang valid.</p>
                        @else
                            <p>CSV Tarif hanya mengubah tarif zona saat ini.</p>
                        @endif
                    </div>
                </details>
            </div>
        </section>

        @isset($preview)
            <section class="bg-white border border-[#DFE4EA] rounded-lg p-6 space-y-5">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#52606D]">Hasil Pemeriksaan</span>
                    <h2 class="text-lg font-bold text-[#0F2942] mt-0.5">{{ $preview['label'] }}</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#DFE4EA]">
                        <span class="block text-xs text-[#52606D]">Baris ditemukan</span>
                        <strong class="block mt-1 text-xl font-bold text-[#0F2942] tabular-nums">{{ number_format($preview['jumlah_baris'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#DFE4EA]">
                        <span class="block text-xs text-[#52606D]">Lolos validasi</span>
                        <strong class="block mt-1 text-xl font-bold text-[#135D33] tabular-nums">{{ number_format($preview['jumlah_siapan'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="p-3.5 rounded-md bg-[#F7F8FA] border border-[#DFE4EA]">
                        <span class="block text-xs text-[#52606D]">Kolom terdeteksi</span>
                        <strong class="block mt-1 text-xl font-bold text-[#0F2942] tabular-nums">{{ count($preview['kolom']) }}</strong>
                    </div>
                </div>

                @if ($preview['warnings'] !== [])
                    <div class="p-3.5 rounded-md bg-[#FEF3C7] border border-[#FDE68A] text-[#92400E] text-xs space-y-1">
                        <strong class="block font-bold">Catatan</strong>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($preview['warnings'] as $warning)
                                <li>{{ $warning }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($preview['errors'] !== [])
                    <div class="p-3.5 rounded-md bg-[#FEE2E2] border border-[#FECACA] text-[#991B1B] text-xs space-y-1">
                        <strong class="block font-bold">Kesalahan validasi</strong>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach (array_slice($preview['errors'], 0, 20) as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        @if (count($preview['errors']) > 20)
                            <p>Masih ada {{ count($preview['errors']) - 20 }} kesalahan lain.</p>
                        @endif
                    </div>
                @endif

                <div class="bg-white border border-[#DFE4EA] rounded-lg overflow-x-auto">
                    <table class="w-full min-w-[680px] text-left border-collapse text-xs">
                        <thead class="bg-[#F7F8FA] border-b border-[#DFE4EA]">
                            <tr class="font-semibold uppercase tracking-wider text-[#52606D]">
                                @foreach ($preview['kolom'] as $kolom)
                                    <th class="px-3.5 py-2.5 whitespace-nowrap">{{ str_replace('_', ' ', ucfirst($kolom)) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DFE4EA]">
                            @foreach ($preview['baris_pratinjau'] as $baris)
                                <tr class="hover:bg-slate-50">
                                    @foreach ($preview['kolom'] as $kolom)
                                        <td class="px-3.5 py-2.5 text-[#1E293B]">{{ $baris[$kolom] ?? '' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-xs text-[#52606D]">Maksimal 10 baris pratinjau. Password disembunyikan.</p>

                @if ($preview['bisa_diimpor'] && !empty($preview['token']))
                    <form method="POST" action="{{ route('import.csv.store') }}" class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-[#DFE4EA]">
                        @csrf
                        <input type="hidden" name="token" value="{{ $preview['token'] }}">
                        <p class="text-xs text-[#52606D]">Semua baris valid.</p>
                        <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer">Impor {{ number_format($preview['jumlah_siapan'], 0, ',', '.') }}</button>
                    </form>
                @else
                    <div class="p-3.5 rounded-md bg-[#FEE2E2] border border-[#FECACA] text-[#991B1B] text-xs font-medium">
                        File belum dapat diimpor. Perbaiki data atau header CSV, lalu unggah kembali.
                    </div>
                @endif
            </section>
        @endisset
    </div>
@endsection
