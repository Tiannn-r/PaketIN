@php
    $fileInputId = $fileInputId ?? 'csvFile';
    $inModal = $inModal ?? false;
    $daftarJenis = $jenisDiizinkan ?? match (request()->user()->role) {
        'admin' => ['staf', 'kurir', 'pelanggan', 'paket_historis'],
        'manager' => ['tarif'],
        default => [],
    };
    $labelJenis = fn (string $jenis): string => match ($jenis) {
        'staf' => 'Karyawan / Staf',
        'kurir' => 'Kurir',
        'pelanggan' => 'Pelanggan',
        'tarif' => 'Tarif Zona',
        'paket_historis' => 'Riwayat Paket',
        default => $jenis,
    };
    $kolomJenis = fn (string $jenis): string => match ($jenis) {
        'staf' => 'nama,username,password,role',
        'kurir' => 'kode,nama,telepon',
        'pelanggan' => 'nama,telepon,alamat,kota',
        'tarif' => 'zona,nama_zona,tarif_per_kg',
        'paket_historis' => 'no_resi,tanggal_terima,pengirim,penerima,telepon_penerima,kota_tujuan,berat_kg,layanan,status,kode_kurir,nilai_cod',
        default => '',
    };
@endphp

<div class="space-y-5">
    <form method="POST" action="{{ route('import.csv.preview') }}" enctype="multipart/form-data" class="space-y-4" data-submit-guard>
        @csrf

        @error('import')
            <p class="p-3 rounded-control bg-danger-bg border border-danger-text/20 text-xs text-danger-text" role="alert">
                {{ $message }}
            </p>
        @enderror

        <x-field
            :id="$fileInputId"
            name="file"
            label="File CSV"
            helper="Maksimal 10 MB. Baris pertama wajib berisi nama kolom."
            required
        >
            <input
                type="file"
                id="{{ $fileInputId }}"
                name="file"
                accept=".csv,text/csv"
                required
                @if ($errors->has('file')) aria-invalid="true" aria-describedby="{{ $fileInputId }}-helper {{ $fileInputId }}-error" @else aria-describedby="{{ $fileInputId }}-helper" @endif
                class="w-full min-h-[44px] px-3 py-2 text-sm border rounded-control bg-bg text-ink file:mr-3 file:py-1.5 file:px-3 file:rounded-control file:border file:border-line file:bg-surface file:text-xs file:font-semibold file:text-navy-900 hover:file:bg-navy-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-900 {{ $errors->has('file') ? 'border-danger-text' : 'border-line focus:border-navy-900' }}"
            >
        </x-field>

        <div class="flex flex-wrap justify-end gap-2">
            @if ($inModal)
                <x-button variant="secondary" data-close-csv-modal>Batal</x-button>
            @endif
            <x-button type="submit" variant="primary" data-submit-button data-processing-text="Memeriksa...">
                Periksa
            </x-button>
        </div>
    </form>

    <div class="pt-4 border-t border-line space-y-3">
        <div>
            <p class="text-xs font-semibold text-muted mb-2">Jenis data yang didukung</p>
            <div class="flex flex-wrap gap-2">
                @forelse ($daftarJenis as $jenis)
                    <span class="px-2.5 py-1 rounded-badge bg-bg border border-line text-xs font-medium text-ink">
                        {{ $labelJenis($jenis) }}
                    </span>
                @empty
                    <span class="text-xs text-muted">Tidak ada jenis CSV yang diizinkan.</span>
                @endforelse
            </div>
        </div>

        <details class="pt-3 border-t border-line">
            <summary class="text-xs font-semibold text-navy-900 cursor-pointer hover:text-gold-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-900 rounded-control">
                Lihat format kolom CSV
            </summary>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
                @foreach ($daftarJenis as $jenis)
                    <div class="p-3 rounded-control bg-bg border border-line space-y-1">
                        <strong class="block text-xs font-semibold text-navy-900">{{ $labelJenis($jenis) }}</strong>
                        <code class="block text-[11px] font-mono text-muted break-all">{{ $kolomJenis($jenis) }}</code>
                    </div>
                @endforeach
            </div>
            <div class="mt-3 space-y-1 text-xs text-muted leading-relaxed">
                <p>Baris pertama wajib berisi nama kolom. Urutan kolom bebas.</p>
                @if (request()->user()->role === 'admin')
                    <p>Role staf harus <code>admin</code> atau <code>manager</code>. Password akun baru minimal 8 karakter.</p>
                    <p>Riwayat paket membutuhkan pengirim dan kode kurir yang sudah terdaftar.</p>
                @else
                    <p>CSV Tarif memperbarui tarif zona yang sedang berlaku.</p>
                @endif
            </div>
        </details>
    </div>
</div>
