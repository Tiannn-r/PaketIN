<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\CsvimportService;
use App\Services\PaketHistorisImportService;
use Illuminate\Database\Seeder;
use RuntimeException;

class PaketHistorisSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/paket_historis.csv');
        $barisCsv = app(CsvimportService::class)->bacaCsv($path, [
            'no_resi', 'tanggal_terima', 'pengirim', 'penerima', 'telepon_penerima',
            'kota_tujuan', 'berat_kg', 'layanan', 'status', 'kode_kurir', 'nilai_cod',
        ]);

        $adminId = User::where('role', 'admin')->value('id');
        if (!$adminId) {
            throw new RuntimeException('Akun Admin belum tersedia. Jalankan StafSeeder sebelum PaketHistorisSeeder.');
        }

        $importer = app(PaketHistorisImportService::class);
        $persiapan = $importer->siapkan($barisCsv, (int) $adminId);

        foreach ($persiapan['errors'] as $pesan) {
            $this->command?->warn('Baris dilewati: ' . $pesan);
        }

        $hasil = $importer->simpan($persiapan['data'], (int) $adminId);
        $jumlahUnik = count($persiapan['data']);
        $jumlahDuplikat = $persiapan['jumlah_resi_duplikat'];
        $perluVerifikasi = $persiapan['jumlah_perlu_verifikasi'];

        $this->command?->info(
            "Paket historis unik: {$jumlahUnik}; dibuat: {$hasil['dibuat']}; " .
            "diperbarui zona: {$hasil['diperbarui_zona']}; dilewati karena sudah ada: {$hasil['dilewati']}; " .
            "resi ganda digabung: {$jumlahDuplikat}; perlu verifikasi: {$perluVerifikasi}."
        );
    }
}
