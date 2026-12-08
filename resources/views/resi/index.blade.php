<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Resi - PaketIN</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="tracking-page">
    <header class="tracking-header">
        <div class="tracking-header__inner">
            <span class="brand">PaketIN</span>
        </div>
    </header>

    <main class="tracking-main">
        <section class="tracking-hero">
            <h1>Lacak Pengiriman</h1>
            <p>Pantau status paket dengan nomor resi.</p>

            <form method="POST" action="{{ route('resi.cek') }}" class="tracking-form">
                @csrf
                <div class="tracking-form__field">
                    <label for="no_resi">Nomor Resi</label>
                    <input type="text" id="no_resi" name="no_resi" value="{{ old('no_resi') }}" placeholder="PKE-261122-0001" required>
                </div>
                <button type="submit" class="tracking-submit">Cek Resi</button>
            </form>

            @error('no_resi')
                <p class="tracking-error" role="alert">{{ $message }}</p>
            @enderror
        </section>

        @isset($noResi)
            @php
                $badgeClass = match ($statusPaket) {
                    'Terkirim' => 'badge-status--delivered',
                    'Transit', 'Dikirim' => 'badge-status--transit',
                    'Diterima' => 'badge-status--pending',
                    'Gagal Kirim', 'Retur' => 'badge-status--issue',
                    default => '',
                };
            @endphp
            <section class="tracking-card">
                <div class="tracking-card__header">
                    <h2>Hasil Pelacakan</h2>
                    <span class="package-status {{ $badgeClass }}">{{ $statusPaket }}</span>
                </div>

                <div class="tracking-meta-grid">
                    <div class="tracking-meta-item">
                        <span>Nomor Resi</span>
                        <strong>{{ $noResi }}</strong>
                    </div>
                    <div class="tracking-meta-item">
                        <span>Status Terkini</span>
                        <strong>{{ $statusPaket }}</strong>
                    </div>
                    <div class="tracking-meta-item">
                        <span>Telepon Penerima</span>
                        <strong>{{ $teleponDisamarkan }}</strong>
                    </div>
                </div>

                <div class="tracking-card__header">
                    <h3>Riwayat Pengiriman</h3>
                </div>

                @if ($riwayat->isEmpty())
                    <p class="customer-empty">Belum ada riwayat.</p>
                @else
                    <div class="customer-table-wrap">
                        <table class="customer-table">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Dari</th>
                                    <th>Ke</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riwayat as $item)
                                    @php
                                        $itemBadgeClass = match ($item['status_ke']) {
                                            'Terkirim' => 'badge-status--delivered',
                                            'Transit', 'Dikirim' => 'badge-status--transit',
                                            'Diterima' => 'badge-status--pending',
                                            'Gagal Kirim', 'Retur' => 'badge-status--issue',
                                            default => '',
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $item['waktu']?->format('d-m-Y H:i') ?? '-' }}</td>
                                        <td>{{ $item['status_dari'] ?? '-' }}</td>
                                        <td><span class="package-status {{ $itemBadgeClass }}">{{ $item['status_ke'] }}</span></td>
                                        <td>{{ $item['catatan'] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endisset
    </main>
</body>
</html>