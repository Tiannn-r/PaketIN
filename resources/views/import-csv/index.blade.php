@extends('layout.app')

@section('judul', 'Import CSV')

@section('isi')
    <section class="csv-import-page">
        <div class="customer-heading">
            <div>
                <h1>Import CSV</h1>
                <p>Unggah satu file. PaketIN mengenali jenis data dari nama kolom di dalam CSV, bukan dari nama file.</p>
            </div>
        </div>

        <section class="csv-import-card">
            <div class="csv-import-card__heading">
                <h2>Unggah Data</h2>
                <p>
                    @if (request()->user()->role === 'manager')
                        Akun Manager dapat mengimpor data tarif. Data operasional lainnya hanya dapat dilihat.
                    @else
                        Akun Admin dapat mengimpor karyawan/staf, kurir, pelanggan, dan riwayat paket.
                    @endif
                </p>
            </div>

            <form method="POST" action="{{ route('import.csv.preview') }}" enctype="multipart/form-data" class="csv-import-form">
                @csrf
                <div class="csv-import-file-field">
                    <label for="csvFile">Pilih file CSV</label>
                    <input type="file" id="csvFile" name="file" accept=".csv,text/csv" required>
                    <small>Format .csv, ukuran maksimal 10 MB. Pastikan baris pertama berisi nama kolom.</small>
                </div>
                <button type="submit" class="customer-add">Periksa dan Pratinjau</button>
            </form>

            <div class="csv-import-supported">
                <strong>Jenis data yang dapat dikenali untuk akun ini</strong>
                <div class="csv-import-type-list">
                    @forelse ($jenisDiizinkan as $jenis)
                        <span>{{ match ($jenis) {
                            'staf' => 'Karyawan / Staf',
                            'kurir' => 'Kurir',
                            'pelanggan' => 'Pelanggan',
                            'tarif' => 'Tarif Zona',
                            'paket_historis' => 'Riwayat Paket',
                            default => $jenis,
                        } }}</span>
                    @empty
                        <span>Tidak ada jenis CSV yang diizinkan.</span>
                    @endforelse
                </div>

                <details class="csv-import-format-guide">
                    <summary>Lihat format kolom CSV yang didukung</summary>
                    <div class="csv-import-format-list">
                        @foreach ($jenisDiizinkan as $jenis)
                            <div>
                                <strong>{{ match ($jenis) {
                                    'staf' => 'Karyawan / Staf',
                                    'kurir' => 'Kurir',
                                    'pelanggan' => 'Pelanggan',
                                    'tarif' => 'Tarif Zona',
                                    'paket_historis' => 'Riwayat Paket',
                                    default => $jenis,
                                } }}</strong>
                                <code>{{ match ($jenis) {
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
                    <p>Baris pertama harus berisi nama kolom. Urutan kolom bebas. Nama file tidak menentukan tujuan impor.</p>
                    @if (request()->user()->role === 'admin')
                        <p>Untuk akun staf, role harus <code>admin</code> atau <code>manager</code>. Password akun baru minimal 8 karakter; untuk akun yang sudah ada, kolom password boleh dikosongkan agar password tidak berubah. Password tidak ditampilkan pada pratinjau.</p>
                        <p>Untuk riwayat paket, nama pengirim harus cocok dengan tepat satu pelanggan yang sudah tersimpan. Paket yang membutuhkan kurir harus memiliki kode kurir yang valid.</p>
                    @else
                        <p>CSV Tarif hanya mengubah tarif zona. Nilai ongkir dan tarif yang sudah tersimpan pada paket lama tidak ikut berubah.</p>
                    @endif
                </details>
            </div>
        </section>

        @isset($preview)
            <section class="csv-import-card csv-import-preview">
                <div class="csv-import-card__heading">
                    <span class="csv-import-eyebrow">HASIL PEMERIKSAAN</span>
                    <h2>{{ $preview['label'] }}</h2>
                    <p>Jenis data dikenali berdasarkan susunan kolom CSV.</p>
                </div>

                <div class="csv-import-summary">
                    <div><span>Baris ditemukan</span><strong>{{ number_format($preview['jumlah_baris'], 0, ',', '.') }}</strong></div>
                    <div><span>Baris lolos validasi</span><strong>{{ number_format($preview['jumlah_siapan'], 0, ',', '.') }}</strong></div>
                    <div><span>Kolom terdeteksi</span><strong>{{ count($preview['kolom']) }}</strong></div>
                </div>

                @if ($preview['warnings'] !== [])
                    <div class="csv-import-message is-warning">
                        <strong>Catatan sebelum impor</strong>
                        <ul>
                            @foreach ($preview['warnings'] as $warning)
                                <li>{{ $warning }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($preview['errors'] !== [])
                    <div class="csv-import-message is-error">
                        <strong>Perbaiki baris berikut sebelum mengimpor</strong>
                        <ul>
                            @foreach (array_slice($preview['errors'], 0, 20) as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        @if (count($preview['errors']) > 20)
                            <p>Masih ada {{ count($preview['errors']) - 20 }} kesalahan lain yang tidak ditampilkan.</p>
                        @endif
                    </div>
                @endif

                <div class="csv-import-table-wrap">
                    <table class="customer-table">
                        <thead>
                            <tr>
                                @foreach ($preview['kolom'] as $kolom)
                                    <th>{{ str_replace('_', ' ', ucfirst($kolom)) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($preview['baris_pratinjau'] as $baris)
                                <tr>
                                    @foreach ($preview['kolom'] as $kolom)
                                        <td>{{ $baris[$kolom] ?? '' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="csv-import-footnote">Pratinjau menampilkan maksimal 10 baris pertama. Kolom password tidak ditampilkan.</p>

                @if ($preview['bisa_diimpor'] && !empty($preview['token']))
                    <form method="POST" action="{{ route('import.csv.store') }}" class="csv-import-confirm-form">
                        @csrf
                        <input type="hidden" name="token" value="{{ $preview['token'] }}">
                        <p>Semua baris lolos pemeriksaan. Konfirmasi untuk menyimpan data ke tabel yang sesuai.</p>
                        <button type="submit" class="form-modal-submit">Impor {{ number_format($preview['jumlah_siapan'], 0, ',', '.') }} Baris</button>
                    </form>
                @else
                    <div class="csv-import-message is-error">
                        File belum dapat diimpor. Perbaiki data atau header CSV, lalu unggah kembali.
                    </div>
                @endif
            </section>
        @endisset
    </section>
@endsection
