@extends('layout.app')

@section('judul', 'Dashboard Admin')

@section('isi')
    @php
        $csvModalAutoOpen = isset($preview) || $errors->any() || session('csv_modal_open');
    @endphp

    <section class="dashboard-page">
        <div class="dashboard-heading dashboard-heading--with-action">
            <div class="dashboard-heading-copy">
                <span class="dashboard-eyebrow">ADMIN PANEL</span>
                <h1>Dashboard Admin</h1>
                <p>Halo, {{ request()->user()->nama }}. Pilih fitur yang ingin kamu kelola.</p>
            </div>

            <button type="button" class="dashboard-import-trigger" data-open-csv-modal aria-haspopup="dialog" aria-controls="csvImportModal">
                <span aria-hidden="true">⇧</span> Import CSV
            </button>
        </div>

        <div class="dashboard-grid">
            <a href="{{ route('pelanggan.index') }}" class="dashboard-card">
                <span class="dashboard-card-icon" aria-hidden="true">PL</span>
                <span class="dashboard-card-content"><strong>Pelanggan</strong><small>Kelola data pelanggan.</small></span>
                <span class="dashboard-card-arrow" aria-hidden="true">↗</span>
            </a>

            <a href="{{ route('kurir.index') }}" class="dashboard-card">
                <span class="dashboard-card-icon" aria-hidden="true">KR</span>
                <span class="dashboard-card-content"><strong>Kurir</strong><small>Kelola data dan akun kurir.</small></span>
                <span class="dashboard-card-arrow" aria-hidden="true">↗</span>
            </a>

            <a href="{{ route('staf.index') }}" class="dashboard-card">
                <span class="dashboard-card-icon" aria-hidden="true">ST</span>
                <span class="dashboard-card-content"><strong>Karyawan</strong><small>Lihat akun Admin dan Manager.</small></span>
                <span class="dashboard-card-arrow" aria-hidden="true">↗</span>
            </a>

            <a href="{{ route('paket.index') }}" class="dashboard-card">
                <span class="dashboard-card-icon" aria-hidden="true">PK</span>
                <span class="dashboard-card-content"><strong>Paket</strong><small>Kelola data dan pengiriman paket.</small></span>
                <span class="dashboard-card-arrow" aria-hidden="true">↗</span>
            </a>

            <a href="{{ route('tarif.lihat') }}" class="dashboard-card">
                <span class="dashboard-card-icon" aria-hidden="true">TR</span>
                <span class="dashboard-card-content"><strong>Tarif</strong><small>Lihat tarif pengiriman per zona.</small></span>
                <span class="dashboard-card-arrow" aria-hidden="true">↗</span>
            </a>

            <a href="{{ route('password.ganti') }}" class="dashboard-card">
                <span class="dashboard-card-icon" aria-hidden="true">GP</span>
                <span class="dashboard-card-content"><strong>Ganti Password</strong><small>Ubah password akun Admin.</small></span>
                <span class="dashboard-card-arrow" aria-hidden="true">↗</span>
            </a>
        </div>
    </section>

    <div id="csvImportModal" class="csv-modal-backdrop" data-csv-modal data-open-on-load="{{ $csvModalAutoOpen ? 'true' : 'false' }}" hidden>
        <section class="csv-modal-card" role="dialog" aria-modal="true" aria-labelledby="csvImportTitle">
            <div class="csv-modal-header">
                <h2 id="csvImportTitle">Import CSV</h2>
                <button type="button" class="csv-modal-close" data-close-csv-modal aria-label="Tutup">&times;</button>
            </div>

            <form method="POST" action="{{ route('import.csv.preview') }}" enctype="multipart/form-data" class="csv-modal-upload-form">
                @csrf
                <label for="csvImportFile">Pilih file CSV</label>
                <input type="file" id="csvImportFile" name="file" accept=".csv,text/csv" required>
                <p>Jenis data dikenali otomatis dari nama kolom CSV.</p>
                <button type="submit" class="csv-modal-primary">Periksa CSV</button>
            </form>

            @if ($errors->any())
                <div class="csv-modal-errors" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @isset($preview)
                <div class="csv-modal-preview">
                    <div class="csv-modal-summary">
                        <span>{{ $preview['label'] }}</span>
                        <strong>{{ number_format($preview['jumlah_siapan'], 0, ',', '.') }} / {{ number_format($preview['jumlah_baris'], 0, ',', '.') }} baris siap diimpor</strong>
                    </div>

                    @if (!empty($preview['warnings']))
                        <div class="csv-modal-message is-warning">
                            @foreach ($preview['warnings'] as $warning)
                                <p>{{ $warning }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if (!empty($preview['errors']))
                        <div class="csv-modal-message is-error">
                            @foreach (array_slice($preview['errors'], 0, 10) as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                            @if (count($preview['errors']) > 10)
                                <p>Dan {{ count($preview['errors']) - 10 }} kesalahan lainnya.</p>
                            @endif
                        </div>
                    @endif

                    <div class="csv-modal-table-wrap">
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

                    @if ($preview['bisa_diimpor'] && !empty($preview['token']))
                        <form method="POST" action="{{ route('import.csv.store') }}" class="csv-modal-confirm-form">
                            @csrf
                            <input type="hidden" name="token" value="{{ $preview['token'] }}">
                            <button type="submit" class="csv-modal-primary">Impor Data</button>
                        </form>
                    @endif
                </div>
            @endisset
        </section>
    </div>
@endsection
