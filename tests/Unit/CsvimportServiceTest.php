<?php

namespace Tests\Unit;

use App\Services\CsvimportService;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class CsvimportServiceTest extends TestCase
{
    private string $filePath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->filePath = tempnam(sys_get_temp_dir(), 'paketin-csv-');
    }

    protected function tearDown(): void
    {
        if (isset($this->filePath) && is_file($this->filePath)) {
            unlink($this->filePath);
        }

        parent::tearDown();
    }

    public function test_it_detects_supported_csv_types_from_headers(): void
    {
        $cases = [
            ['nama,username,password,role' . PHP_EOL . 'Budi,budi,secret123,admin', 'staf'],
            ['kode,nama,telepon' . PHP_EOL . 'KUR-01,Budi,081234567890', 'kurir'],
            ['nama,telepon,alamat,kota' . PHP_EOL . 'Budi,081234567890,Jalan A,Bandung', 'pelanggan'],
            ['zona,nama_zona,tarif_per_kg' . PHP_EOL . '1,Bandung Raya,8000', 'tarif'],
            [
                'no_resi,tanggal_terima,pengirim,penerima,telepon_penerima,kota_tujuan,berat_kg,layanan,status,kode_kurir,nilai_cod' . PHP_EOL .
                'PKE-261130-0001,2026-11-30,Budi,Sari,081234567890,Bandung,1,Reguler,Diterima,,0',
                'paket_historis',
            ],
        ];

        $service = new CsvimportService();

        foreach ($cases as [$csv, $expectedType]) {
            file_put_contents($this->filePath, $csv);
            $parsed = $service->bacaDenganHeader($this->filePath);

            $this->assertSame($expectedType, $service->deteksiJenis($parsed['header'])['jenis']);
        }
    }

    public function test_it_rejects_unknown_csv_headers(): void
    {
        file_put_contents($this->filePath, 'nama_barang,harga' . PHP_EOL . 'Paket,10000');
        $service = new CsvimportService();
        $parsed = $service->bacaDenganHeader($this->filePath);

        $this->expectException(RuntimeException::class);
        $service->deteksiJenis($parsed['header']);
    }

    public function test_it_rejects_ambiguous_csv_headers(): void
    {
        $header = [
            'nama', 'username', 'password', 'role', 'kode', 'telepon', 'alamat', 'kota',
            'zona', 'nama_zona', 'tarif_per_kg', 'no_resi', 'tanggal_terima', 'pengirim',
            'penerima', 'telepon_penerima', 'kota_tujuan', 'berat_kg', 'layanan', 'status',
            'kode_kurir', 'nilai_cod',
        ];

        $service = new CsvimportService();
        $this->expectException(RuntimeException::class);
        $service->deteksiJenis($header);
    }
}
