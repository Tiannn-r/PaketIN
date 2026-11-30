<?php

namespace App\Services;

use App\Models\Kurir;
use App\Models\Pelanggan;
use App\Models\Tarif;
use App\Models\User;
use App\Support\Telepon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UniversalCsvImportService
{
    public function __construct(
        private readonly CsvimportService $csvService,
        private readonly PaketHistorisImportService $paketHistorisService,
    ) {
    }

    public function jenisYangDiizinkan(string $role): array
    {
        return match ($role) {
            'admin' => ['staf', 'kurir', 'pelanggan', 'paket_historis'],
            'manager' => ['tarif'],
            default => [],
        };
    }

    /**
     * Membaca CSV, mengenali jenis dari header, dan memvalidasi seluruh baris
     * tanpa menyimpan perubahan ke database.
     */
    public function periksaFile(string $path, User $pelaku): array
    {
        $csv = $this->csvService->bacaDenganHeader($path);
        $skema = $this->csvService->deteksiJenis($csv['header']);
        $jenis = $skema['jenis'];

        if (!in_array($jenis, $this->jenisYangDiizinkan($pelaku->role), true)) {
            throw new AuthorizationException(
                $pelaku->role === 'manager'
                    ? 'Manager hanya dapat mengimpor CSV Tarif. Data lainnya hanya dapat dilihat.'
                    : 'Akun ini tidak memiliki izin untuk mengimpor jenis data tersebut.'
            );
        }

        $persiapan = match ($jenis) {
            'staf' => $this->siapkanStaf($csv['baris'], $pelaku),
            'kurir' => $this->siapkanKurir($csv['baris']),
            'pelanggan' => $this->siapkanPelanggan($csv['baris']),
            'tarif' => $this->siapkanTarif($csv['baris']),
            'paket_historis' => $this->paketHistorisService->siapkan($csv['baris'], (int) $pelaku->id),
            default => throw new RuntimeException('Jenis CSV belum memiliki proses impor.'),
        };

        $kolomPratinjau = array_values(array_filter($csv['header'], static fn ($kolom) => $kolom !== 'password'));
        $barisPratinjau = array_slice($csv['baris'], 0, 10);
        $barisPratinjau = array_map(static function (array $baris): array {
            unset($baris['password']);
            return $baris;
        }, $barisPratinjau);

        $dataSiap = $persiapan['data'] ?? [];
        $errors = $persiapan['errors'] ?? [];
        $warnings = [];

        if ($jenis === 'paket_historis') {
            if (($persiapan['jumlah_resi_duplikat'] ?? 0) > 0) {
                $warnings[] = $persiapan['jumlah_resi_duplikat'] . ' baris resi ganda akan digabung; baris pertama yang dipakai.';
            }
            if (($persiapan['jumlah_perlu_verifikasi'] ?? 0) > 0) {
                $warnings[] = $persiapan['jumlah_perlu_verifikasi'] . ' paket akan diberi tanda Perlu Verifikasi karena berat atau zona belum tersedia.';
            }
        }

        return [
            'jenis' => $jenis,
            'label' => $skema['label'],
            'jumlah_baris' => count($csv['baris']),
            'jumlah_siapan' => count($dataSiap),
            'kolom' => $kolomPratinjau,
            'baris_pratinjau' => $barisPratinjau,
            'errors' => $errors,
            'warnings' => $warnings,
            'bisa_diimpor' => $errors === [] && $dataSiap !== [],
            // Data siap hanya dipakai di controller/service, tidak ditampilkan di Blade.
            '_data_siap' => $dataSiap,
            '_persiapan' => $persiapan,
        ];
    }

    public function imporFile(string $path, User $pelaku): array
    {
        $hasilPeriksa = $this->periksaFile($path, $pelaku);

        if ($hasilPeriksa['errors'] !== []) {
            throw new RuntimeException(implode(' ', array_slice($hasilPeriksa['errors'], 0, 5)));
        }

        if (!$hasilPeriksa['bisa_diimpor']) {
            throw new RuntimeException('Tidak ada baris valid yang dapat diimpor.');
        }

        $data = $hasilPeriksa['_data_siap'];
        $jenis = $hasilPeriksa['jenis'];

        $ringkasan = match ($jenis) {
            'staf' => $this->simpanStaf($data),
            'kurir' => $this->simpanKurir($data),
            'pelanggan' => $this->simpanPelanggan($data),
            'tarif' => $this->simpanTarif($data, (int) $pelaku->id),
            'paket_historis' => $this->simpanPaketHistoris($data, (int) $pelaku->id),
            default => throw new RuntimeException('Jenis CSV belum memiliki proses impor.'),
        };

        return [
            'jenis' => $hasilPeriksa['label'],
            'jumlah_baris' => $hasilPeriksa['jumlah_baris'],
            'ringkasan' => $ringkasan,
        ];
    }

    private function siapkanStaf(array $barisCsv, User $pelaku): array
    {
        $data = [];
        $errors = [];
        $usernameTerbaca = [];

        foreach ($barisCsv as $index => $baris) {
            $nomorBaris = $index + 2;
            $nama = trim((string) $baris['nama']);
            $username = mb_strtolower(trim((string) $baris['username']), 'UTF-8');
            $password = (string) $baris['password'];
            $role = mb_strtolower(trim((string) $baris['role']), 'UTF-8');

            if ($nama === '' || $username === '') {
                $errors[] = "Nama dan username wajib diisi pada baris {$nomorBaris}.";
                continue;
            }
            if (mb_strlen($nama) > 100 || mb_strlen($username) > 50) {
                $errors[] = "Nama maksimal 100 karakter dan username maksimal 50 karakter pada baris {$nomorBaris}.";
                continue;
            }
            if (isset($usernameTerbaca[$username])) {
                $errors[] = "Username '{$username}' muncul lebih dari sekali pada file CSV.";
                continue;
            }
            if (!in_array($role, ['admin', 'manager'], true)) {
                $errors[] = "Role pada baris {$nomorBaris} harus admin atau manager.";
                continue;
            }

            $stafLama = User::where('username', $username)->first();
            if (!$stafLama && mb_strlen($password) < 8) {
                $errors[] = "Password staf baru minimal 8 karakter pada baris {$nomorBaris}.";
                continue;
            }
            if ($stafLama && $password !== '' && mb_strlen($password) < 8) {
                $errors[] = "Password baru minimal 8 karakter pada baris {$nomorBaris}. Kosongkan kolom password bila tidak ingin menggantinya.";
                continue;
            }
            if ($stafLama && $stafLama->id === $pelaku->id && $role !== $pelaku->role) {
                $errors[] = "Role akun yang sedang digunakan tidak boleh diubah melalui impor pada baris {$nomorBaris}.";
                continue;
            }

            $usernameTerbaca[$username] = true;
            $data[] = [
                'nama' => mb_convert_case($nama, MB_CASE_TITLE, 'UTF-8'),
                'username' => $username,
                'password' => $password,
                'role' => $role,
            ];
        }

        return ['data' => $data, 'errors' => $errors];
    }

    private function siapkanKurir(array $barisCsv): array
    {
        $data = [];
        $errors = [];
        $kodeTerbaca = [];
        $passwordSementara = (string) config('services.kurir.password_sementara', 'Kurir12345');

        foreach ($barisCsv as $index => $baris) {
            $nomorBaris = $index + 2;
            $kode = mb_strtoupper(trim((string) $baris['kode']), 'UTF-8');
            $nama = trim((string) $baris['nama']);
            $teleponAsli = trim((string) $baris['telepon']);
            $telepon = Telepon::rapikan($teleponAsli);

            if ($kode === '' || $nama === '' || $telepon === '') {
                $errors[] = "Kode, nama, dan telepon wajib diisi pada baris {$nomorBaris}.";
                continue;
            }
            if (mb_strlen($kode) > 20 || mb_strlen($nama) > 100) {
                $errors[] = "Kode kurir maksimal 20 karakter dan nama maksimal 100 karakter pada baris {$nomorBaris}.";
                continue;
            }
            if (isset($kodeTerbaca[$kode])) {
                $errors[] = "Kode kurir duplikat pada baris {$nomorBaris}: {$kode}.";
                continue;
            }
            if (!Telepon::valid($telepon)) {
                $errors[] = "Nomor telepon tidak valid pada baris {$nomorBaris}: {$teleponAsli}.";
                continue;
            }

            $kurirLama = Kurir::where('kode', $kode)->first();
            if ((!$kurirLama || $kurirLama->gantipassword) && mb_strlen($passwordSementara) < 8) {
                $errors[] = 'KURIR_PASSWORD_SEMENTARA harus berisi minimal 8 karakter di file .env.';
                continue;
            }

            $kodeTerbaca[$kode] = true;
            $data[] = [
                'kode' => $kode,
                'nama' => mb_convert_case($nama, MB_CASE_TITLE, 'UTF-8'),
                'telepon' => $telepon,
            ];
        }

        return ['data' => $data, 'errors' => $errors];
    }

    private function siapkanPelanggan(array $barisCsv): array
    {
        $data = [];
        $errors = [];
        $teleponTerbaca = [];

        foreach ($barisCsv as $index => $baris) {
            $nomorBaris = $index + 2;
            $nama = trim((string) $baris['nama']);
            $teleponAsli = trim((string) $baris['telepon']);
            $telepon = Telepon::rapikan($teleponAsli);

            if ($nama === '' || $telepon === '') {
                $errors[] = "Nama dan telepon wajib diisi pada baris {$nomorBaris}.";
                continue;
            }
            if (mb_strlen($nama) > 100) {
                $errors[] = "Nama pelanggan maksimal 100 karakter pada baris {$nomorBaris}.";
                continue;
            }
            if (!Telepon::valid($telepon)) {
                $errors[] = "Nomor telepon tidak valid pada baris {$nomorBaris}: {$teleponAsli}.";
                continue;
            }
            if (isset($teleponTerbaca[$telepon])) {
                $errors[] = "Nomor telepon duplikat setelah dirapikan pada baris {$nomorBaris}: {$telepon}.";
                continue;
            }

            $teleponTerbaca[$telepon] = true;
            $data[] = [
                'nama' => mb_convert_case($nama, MB_CASE_TITLE, 'UTF-8'),
                'telepon' => $telepon,
                'alamat' => trim((string) $baris['alamat']) !== '' ? trim((string) $baris['alamat']) : null,
                'kota' => trim((string) $baris['kota']) !== '' ? trim((string) $baris['kota']) : null,
            ];
        }

        return ['data' => $data, 'errors' => $errors];
    }

    private function siapkanTarif(array $barisCsv): array
    {
        $data = [];
        $errors = [];
        $zonaTerbaca = [];

        foreach ($barisCsv as $index => $baris) {
            $nomorBaris = $index + 2;
            $zonaCsv = trim((string) $baris['zona']);
            $namaZona = trim((string) $baris['nama_zona']);
            $tarifCsv = trim((string) $baris['tarif_per_kg']);

            if (!preg_match('/^[1-3]$/', $zonaCsv)) {
                $errors[] = "Zona harus bernilai 1, 2, atau 3 pada baris {$nomorBaris}.";
                continue;
            }
            $zona = (int) $zonaCsv;
            if (isset($zonaTerbaca[$zona])) {
                $errors[] = "Zona {$zona} muncul lebih dari sekali pada file CSV.";
                continue;
            }
            if ($namaZona === '' || mb_strlen($namaZona) > 100) {
                $errors[] = "Nama zona wajib diisi dan maksimal 100 karakter pada baris {$nomorBaris}.";
                continue;
            }
            if (!preg_match('/^\d+$/', $tarifCsv) || (int) $tarifCsv < 1) {
                $errors[] = "Tarif per kg harus bilangan bulat lebih dari 0 pada baris {$nomorBaris}.";
                continue;
            }

            $zonaTerbaca[$zona] = true;
            $data[] = ['zona' => $zona, 'nama_zona' => $namaZona, 'tarif_per_kg' => (int) $tarifCsv];
        }

        return ['data' => $data, 'errors' => $errors];
    }

    private function simpanStaf(array $data): string
    {
        $dibuat = 0;
        $diperbarui = 0;

        DB::transaction(function () use ($data, &$dibuat, &$diperbarui) {
            foreach ($data as $baris) {
                $staf = User::where('username', $baris['username'])->first();
                if ($staf) {
                    $staf->nama = $baris['nama'];
                    $staf->role = $baris['role'];
                    if ($baris['password'] !== '') {
                        $staf->password = Hash::make($baris['password']);
                    }
                    $staf->save();
                    $diperbarui++;
                } else {
                    User::create([
                        'nama' => $baris['nama'],
                        'username' => $baris['username'],
                        'password' => Hash::make($baris['password']),
                        'role' => $baris['role'],
                    ]);
                    $dibuat++;
                }
            }
        });

        return "Karyawan/staf: {$dibuat} akun ditambahkan, {$diperbarui} akun diperbarui.";
    }

    private function simpanKurir(array $data): string
    {
        $dibuat = 0;
        $diperbarui = 0;
        $passwordSementara = (string) config('services.kurir.password_sementara', 'Kurir12345');

        DB::transaction(function () use ($data, $passwordSementara, &$dibuat, &$diperbarui) {
            foreach ($data as $baris) {
                $kurir = Kurir::firstOrNew(['kode' => $baris['kode']]);
                $kurirBaru = !$kurir->exists;

                if ($kurirBaru || $kurir->gantipassword) {
                    $kurir->password = Hash::make($passwordSementara);
                    $kurir->gantipassword = true;
                    if ($kurirBaru) {
                        $kurir->status = true;
                    }
                }

                $kurir->nama = $baris['nama'];
                $kurir->telepon = $baris['telepon'];
                $kurir->save();

                $kurirBaru ? $dibuat++ : $diperbarui++;
            }
        });

        return "Kurir: {$dibuat} data ditambahkan, {$diperbarui} data diperbarui.";
    }

    private function simpanPelanggan(array $data): string
    {
        $dibuat = 0;
        $diperbarui = 0;

        DB::transaction(function () use ($data, &$dibuat, &$diperbarui) {
            foreach ($data as $baris) {
                $pelangganLama = Pelanggan::where('telepon', $baris['telepon'])->exists();
                Pelanggan::updateOrCreate(
                    ['telepon' => $baris['telepon']],
                    ['nama' => $baris['nama'], 'alamat' => $baris['alamat'], 'kota' => $baris['kota']]
                );
                $pelangganLama ? $diperbarui++ : $dibuat++;
            }
        });

        return "Pelanggan: {$dibuat} data ditambahkan, {$diperbarui} data diperbarui.";
    }

    private function simpanTarif(array $data, int $managerId): string
    {
        $dibuat = 0;
        $diperbarui = 0;

        DB::transaction(function () use ($data, $managerId, &$dibuat, &$diperbarui) {
            foreach ($data as $baris) {
                $tarifLama = Tarif::where('zona', $baris['zona'])->exists();
                Tarif::updateOrCreate(
                    ['zona' => $baris['zona']],
                    [
                        'nama_zona' => $baris['nama_zona'],
                        'tarif_per_kg' => $baris['tarif_per_kg'],
                        'diubah_oleh' => $managerId,
                    ]
                );
                $tarifLama ? $diperbarui++ : $dibuat++;
            }
        });

        return "Tarif: {$dibuat} zona ditambahkan, {$diperbarui} zona diperbarui. Nilai ongkir paket lama tetap tersimpan.";
    }

    private function simpanPaketHistoris(array $data, int $adminId): string
    {
        $hasil = $this->paketHistorisService->simpan($data, $adminId);

        return "Riwayat paket: {$hasil['dibuat']} paket ditambahkan, {$hasil['diperbarui_zona']} zona paket lama dilengkapi, {$hasil['dilewati']} resi yang sudah ada dilewati.";
    }
}
