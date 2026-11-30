<?php

namespace App\Services;

use RuntimeException;

class CsvimportService
{
    /**
     * Skema dibedakan dari nama kolom, bukan nama file.
     * Kolom tambahan diperbolehkan agar file CSV tetap fleksibel.
     */
    private const SKEMA = [
        'staf' => [
            'label' => 'Karyawan / Staf',
            'kolom' => ['nama', 'username', 'password', 'role'],
        ],
        'kurir' => [
            'label' => 'Kurir',
            'kolom' => ['kode', 'nama', 'telepon'],
        ],
        'pelanggan' => [
            'label' => 'Pelanggan',
            'kolom' => ['nama', 'telepon', 'alamat', 'kota'],
        ],
        'tarif' => [
            'label' => 'Tarif Zona',
            'kolom' => ['zona', 'nama_zona', 'tarif_per_kg'],
        ],
        'paket_historis' => [
            'label' => 'Riwayat Paket',
            'kolom' => [
                'no_resi', 'tanggal_terima', 'pengirim', 'penerima', 'telepon_penerima',
                'kota_tujuan', 'berat_kg', 'layanan', 'status', 'kode_kurir', 'nilai_cod',
            ],
        ],
    ];

    public function bacaCsv(string $path, array $kolomWajib): array
    {
        $csv = $this->bacaDenganHeader($path);
        $kolomTidakAda = array_diff($kolomWajib, $csv['header']);

        if ($kolomTidakAda !== []) {
            throw new RuntimeException('Kolom CSV tidak lengkap. Kolom yang belum ada: ' . implode(', ', $kolomTidakAda));
        }

        return $csv['baris'];
    }

    /**
     * Membaca CSV sekali dan mengembalikan header serta seluruh baris.
     * Nama kolom dinormalisasi agar deteksi tidak peka huruf besar/kecil.
     */
    public function bacaDenganHeader(string $path): array
    {
        if (!is_file($path)) {
            throw new RuntimeException("File CSV tidak ditemukan: {$path}");
        }

        $file = fopen($path, 'rb');
        if ($file === false) {
            throw new RuntimeException("File CSV tidak dapat dibuka: {$path}");
        }

        try {
            $header = fgetcsv($file, null, ',', '"', '');
            if ($header === false || $header === [null]) {
                throw new RuntimeException('File CSV kosong atau tidak memiliki header.');
            }

            if (isset($header[0])) {
                $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
            }

            $header = array_map(static function ($kolom): string {
                $kolom = mb_strtolower(trim((string) $kolom), 'UTF-8');
                $kolom = preg_replace('/[\s\-]+/u', '_', $kolom);
                return trim($kolom, '_');
            }, $header);

            if (in_array('', $header, true)) {
                throw new RuntimeException('Ada nama kolom kosong pada header CSV.');
            }

            if (count($header) !== count(array_unique($header))) {
                throw new RuntimeException('Ada nama kolom ganda pada header CSV setelah dinormalisasi.');
            }

            $hasil = [];
            $nomorBaris = 1;

            while (($baris = fgetcsv($file, null, ',', '"', '')) !== false) {
                $nomorBaris++;

                if (count($baris) === 1 && trim((string) ($baris[0] ?? '')) === '') {
                    continue;
                }

                if (count($baris) !== count($header)) {
                    throw new RuntimeException("Jumlah kolom tidak sesuai pada baris {$nomorBaris}.");
                }

                $nilai = array_map(static fn ($isi) => trim((string) ($isi ?? '')), $baris);
                $hasil[] = array_combine($header, $nilai);
            }

            if ($hasil === []) {
                throw new RuntimeException('CSV tidak memiliki baris data.');
            }

            return ['header' => $header, 'baris' => $hasil];
        } finally {
            fclose($file);
        }
    }

    public function deteksiJenis(array $header): array
    {
        $header = array_values(array_unique($header));
        $jenisCocok = [];

        foreach (self::SKEMA as $jenis => $skema) {
            if (array_diff($skema['kolom'], $header) === []) {
                $jenisCocok[] = $jenis;
            }
        }

        if ($jenisCocok === []) {
            throw new RuntimeException(
                'Jenis CSV belum dikenali. Periksa nama kolom. Format yang didukung: karyawan/staf, kurir, pelanggan, tarif zona, dan riwayat paket.'
            );
        }

        if (count($jenisCocok) > 1) {
            throw new RuntimeException('Kolom CSV cocok dengan lebih dari satu jenis data. File ditolak karena jenisnya ambigu.');
        }

        $jenis = $jenisCocok[0];

        return [
            'jenis' => $jenis,
            'label' => self::SKEMA[$jenis]['label'],
            'kolom_wajib' => self::SKEMA[$jenis]['kolom'],
        ];
    }

    public function daftarSkema(): array
    {
        return self::SKEMA;
    }
}
