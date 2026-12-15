<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <p class="text-xs font-medium text-muted">Hasil pemeriksaan</p>
            <h3 class="text-base sm:text-lg font-bold text-navy-900 mt-0.5">{{ $preview['label'] }}</h3>
        </div>
        <span class="px-3 py-1 rounded-badge text-xs font-semibold {{ $preview['bisa_diimpor'] ? 'bg-success-bg text-success-text' : 'bg-danger-bg text-danger-text' }}">
            {{ $preview['bisa_diimpor'] ? 'Siap diimpor' : 'Perlu perbaikan' }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="p-3.5 rounded-control bg-bg border border-line">
            <span class="block text-xs text-muted">Baris ditemukan</span>
            <strong class="block mt-1 text-xl font-bold text-navy-900 tabular-nums">{{ number_format($preview['jumlah_baris'], 0, ',', '.') }}</strong>
        </div>
        <div class="p-3.5 rounded-control bg-bg border border-line">
            <span class="block text-xs text-muted">Lolos validasi</span>
            <strong class="block mt-1 text-xl font-bold text-success-text tabular-nums">{{ number_format($preview['jumlah_siapan'], 0, ',', '.') }}</strong>
        </div>
        <div class="p-3.5 rounded-control bg-bg border border-line">
            <span class="block text-xs text-muted">Kolom terdeteksi</span>
            <strong class="block mt-1 text-xl font-bold text-navy-900 tabular-nums">{{ count($preview['kolom']) }}</strong>
        </div>
    </div>

    @if (!empty($preview['warnings']))
        <div class="p-3.5 rounded-control bg-warning-bg border border-warning-text/20 text-warning-text text-xs space-y-1">
            <strong class="block font-semibold">Catatan</strong>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($preview['warnings'] as $warning)
                    <li>{{ $warning }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!empty($preview['errors']))
        <div class="p-3.5 rounded-control bg-danger-bg border border-danger-text/20 text-danger-text text-xs space-y-1" role="alert">
            <strong class="block font-semibold">Kesalahan validasi</strong>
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

    <div class="bg-surface border border-line rounded-card overflow-x-auto">
        <table class="w-full min-w-[640px] text-left border-collapse text-xs">
            <thead class="bg-bg border-b border-line">
                <tr class="font-semibold text-muted">
                    @foreach ($preview['kolom'] as $kolom)
                        <th class="px-3.5 py-2.5 whitespace-nowrap">{{ str_replace('_', ' ', ucfirst($kolom)) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($preview['baris_pratinjau'] as $baris)
                    <tr class="hover:bg-bg transition-colors">
                        @foreach ($preview['kolom'] as $kolom)
                            <td class="px-3.5 py-2.5 text-ink">{{ $baris[$kolom] ?? '' }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-xs text-muted">Menampilkan maksimal 10 baris pratinjau. Password disembunyikan.</p>

    @if ($preview['bisa_diimpor'] && !empty($preview['token']))
        <form method="POST" action="{{ route('import.csv.store') }}" class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-line" data-submit-guard>
            @csrf
            <input type="hidden" name="token" value="{{ $preview['token'] }}">
            <p class="text-xs text-muted">Semua baris lolos pemeriksaan.</p>
            <x-button type="submit" variant="primary" data-submit-button data-processing-text="Mengimpor...">
                Impor {{ number_format($preview['jumlah_siapan'], 0, ',', '.') }} baris
            </x-button>
        </form>
    @else
        <div class="p-3.5 rounded-control bg-danger-bg border border-danger-text/20 text-danger-text text-xs font-medium" role="alert">
            File belum dapat diimpor. Perbaiki data atau nama kolom CSV, lalu unggah kembali.
        </div>
    @endif
</div>
