<?php

namespace App\Services;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\RiwayatStatus;
use App\Models\Tarif;
use App\Services\SetoranService;
use App\Services\TarifKalkulator;
use App\Services\Wilayah;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaketHistorisImportService
{
    /**
     * Menyiapkan data historis tanpa menulis ke database.
     * Baris yang tidak valid dikembalikan sebagai error agar dapat ditampilkan
     * pada layar pratinjau sebelum pengguna mengonfirmasi impor.
     */
    public function siapkan(array $barisCsv, int $adminId): array
    {
        if ($adminId <= 0) {
            throw new RuntimeException('Akun Admin belum tersedia.');
        }

        $errors = [];
        $barisUnik = [];
        $resiTerbaca = [];
        $jumlahResiDuplikat = 0;

        foreach ($barisCsv as $index => $baris) {
            $noResi = trim((string) ($baris['no_resi'] ?? ''));
            $nomorBaris = $index + 2;

            if ($noResi === '') {
                $errors[] = "Nomor resi wajib diisi pada baris {$nomorBaris}.";
                continue;
            }

            if (isset($resiTerbaca[$noResi])) {
                $jumlahResiDuplikat++;
                continue;
            }

            $resiTerbaca[$noResi] = true;
            $barisUnik[] = ['nomor_baris' => $nomorBaris, 'data' => $baris];
        }

        $pelangganByNama = [];
        foreach (Pelanggan::all() as $pelanggan) {
            $pelangganByNama[$this->kunciNama($pelanggan->nama)][] = $pelanggan;
        }

        $kurirByKode = Kurir::all()->keyBy('kode');
        $tarifByZona = Tarif::all()->keyBy('zona');
        $kalkulator = app(TarifKalkulator::class);
        $wilayah = app(Wilayah::class);
        $zonaPerKota = [];
        $dataSiap = [];

        $daftarStatus = ['Diterima', 'Transit', 'Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur'];
        $statusDenganKurir = ['Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur'];

        foreach ($barisUnik as $item) {
            $nomorBaris = $item['nomor_baris'];
            $baris = $item['data'];

            try {
                $noResi = trim((string) $baris['no_resi']);
                $tanggal = trim((string) $baris['tanggal_terima']);
                $pengirim = trim((string) $baris['pengirim']);
                $penerima = trim((string) $baris['penerima']);
                $teleponAsli = trim((string) $baris['telepon_penerima']);
                $telepon = \App\Support\Telepon::rapikan($teleponAsli);
                $kota = trim((string) $baris['kota_tujuan']);
                $layanan = trim((string) $baris['layanan']);
                $status = trim((string) $baris['status']);
                $kodeKurir = trim((string) $baris['kode_kurir']);

                if (!preg_match('/^PKE-\d{6}-\d{4}$/', $noResi)) {
                    throw new RuntimeException("Format nomor resi tidak valid pada baris {$nomorBaris}: {$noResi}");
                }

                if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tanggal, $tanggalBagian)
                    || !checkdate((int) $tanggalBagian[2], (int) $tanggalBagian[3], (int) $tanggalBagian[1])) {
                    throw new RuntimeException("Tanggal terima tidak valid pada baris {$nomorBaris}: {$tanggal}");
                }

                if ($pengirim === '' || $penerima === '' || $kota === '') {
                    throw new RuntimeException("Pengirim, penerima, dan kota tujuan wajib diisi pada baris {$nomorBaris}.");
                }

                if (!\App\Support\Telepon::valid($telepon)) {
                    throw new RuntimeException("Nomor telepon penerima tidak valid pada baris {$nomorBaris}: {$teleponAsli}");
                }

                if (!in_array($layanan, ['Reguler', 'Express'], true)) {
                    throw new RuntimeException("Layanan tidak dikenal pada baris {$nomorBaris}: {$layanan}");
                }

                if (!in_array($status, $daftarStatus, true)) {
                    throw new RuntimeException("Status paket tidak dikenal pada baris {$nomorBaris}: {$status}");
                }

                $calonPelanggan = $pelangganByNama[$this->kunciNama($pengirim)] ?? [];
                if (count($calonPelanggan) !== 1) {
                    throw new RuntimeException("Nama pengirim '{$pengirim}' pada baris {$nomorBaris} tidak ditemukan atau tidak unik di data pelanggan.");
                }

                $kurir = null;
                if ($kodeKurir !== '') {
                    $kurir = $kurirByKode->get($kodeKurir);
                    if (!$kurir) {
                        throw new RuntimeException("Kode kurir '{$kodeKurir}' pada baris {$nomorBaris} tidak ditemukan di data kurir.");
                    }
                }

                if (in_array($status, $statusDenganKurir, true) && !$kurir) {
                    throw new RuntimeException("Paket berstatus {$status} wajib memiliki kode kurir pada baris {$nomorBaris}.");
                }

                $beratAsli = null;
                $beratCsv = trim((string) ($baris['berat_kg'] ?? ''));
                if ($beratCsv !== '') {
                    if (!is_numeric($beratCsv) || (float) $beratCsv <= 0) {
                        throw new RuntimeException("Berat harus berupa angka lebih dari 0 pada baris {$nomorBaris}.");
                    }
                    $beratAsli = (float) $beratCsv;
                }

                $nilaiCod = 0;
                $nilaiCodCsv = trim((string) ($baris['nilai_cod'] ?? ''));
                if ($nilaiCodCsv !== '') {
                    if (!preg_match('/^\d+$/', $nilaiCodCsv)) {
                        throw new RuntimeException("Nilai COD harus berupa bilangan bulat pada baris {$nomorBaris}.");
                    }
                    $nilaiCod = (int) $nilaiCodCsv;
                }

                $kunciKota = mb_strtolower($kota, 'UTF-8');
                if (!array_key_exists($kunciKota, $zonaPerKota)) {
                    $zonaPerKota[$kunciKota] = $wilayah->cariZona($kota);
                }
                $zona = $zonaPerKota[$kunciKota];
                $tarif = $zona !== null ? $tarifByZona->get($zona) : null;

                if ($zona !== null && !$tarif) {
                    throw new RuntimeException("Tarif untuk zona {$zona} belum tersedia. Periksa data tarif terlebih dahulu.");
                }

                $beratBulat = $beratAsli !== null ? $kalkulator->bulatkanBerat($beratAsli) : null;
                $ongkir = ($beratBulat !== null && $tarif)
                    ? $kalkulator->hitungOngkir((int) $tarif->tarif_per_kg, $beratBulat, $layanan)
                    : null;
                $biayaCod = $nilaiCod > 0 ? $kalkulator->hitungbiayaCOD($nilaiCod) : 0;
                $jumlahGagal = match ($status) {
                    'Gagal Kirim' => 1,
                    'Retur' => 2,
                    default => 0,
                };

                $dataSiap[] = [
                    'no_resi' => $noResi,
                    'id_pelanggan' => $calonPelanggan[0]->id,
                    'id_kurir' => $kurir?->id,
                    'dibuat_oleh' => $adminId,
                    'nama_penerima' => mb_convert_case($penerima, MB_CASE_TITLE, 'UTF-8'),
                    'telepon_penerima' => $telepon,
                    'alamat_penerima' => null,
                    'kota_tujuan' => $kota,
                    'zona' => $zona,
                    'status_zona' => false,
                    'berat_asli' => $beratAsli,
                    'berat_bulat' => $beratBulat,
                    'layanan' => $layanan,
                    'tarif_per_kg' => $tarif?->tarif_per_kg,
                    'ongkir' => $ongkir,
                    'status_pembayaran' => $nilaiCod > 0,
                    'nilai_cod' => $nilaiCod > 0 ? $nilaiCod : null,
                    'biaya_cod' => $biayaCod,
                    'status' => $status,
                    'jumlah_gagal' => $jumlahGagal,
                    'perlu_verifikasi' => $beratAsli === null || $zona === null,
                    'tanggal_masuk' => $tanggal,
                ];
            } catch (RuntimeException $error) {
                $errors[] = $error->getMessage();
            }
        }

        return [
            'data' => $dataSiap,
            'errors' => $errors,
            'jumlah_resi_duplikat' => $jumlahResiDuplikat,
            'jumlah_perlu_verifikasi' => collect($dataSiap)->where('perlu_verifikasi', true)->count(),
        ];
    }

    /** Menyimpan data yang telah lolos pemeriksaan ke tabel paket dan turunannya. */
    public function simpan(array $dataSiap, int $adminId): array
    {
        $dibuat = 0;
        $dilewati = 0;
        $diperbaruiZona = 0;
        $setoranService = app(SetoranService::class);
        $kalkulator = app(TarifKalkulator::class);

        DB::transaction(function () use ($dataSiap, $adminId, $setoranService, $kalkulator, &$dibuat, &$dilewati, &$diperbaruiZona) {
            foreach ($dataSiap as $data) {
                $paket = Paket::where('no_resi', $data['no_resi'])->first();

                if ($paket) {
                    $dilewati++;

                    // Hanya melengkapi zona yang sebelumnya belum diketahui dari API.
                    // Zona manual dan tarif historis yang sudah tersimpan tidak ditimpa.
                    if ($paket->zona === null && !$paket->status_zona && $data['zona'] !== null) {
                        $tarif = Tarif::find($data['zona']);

                        if (!$tarif) {
                            throw new RuntimeException("Tarif zona {$data['zona']} tidak ditemukan.");
                        }

                        $beratBulat = $paket->berat_asli !== null
                            ? $kalkulator->bulatkanBerat((float) $paket->berat_asli)
                            : null;

                        $ongkir = $beratBulat !== null
                            ? $kalkulator->hitungOngkir((int) $tarif->tarif_per_kg, $beratBulat, $paket->layanan)
                            : null;

                        $paket->update([
                            'zona' => $tarif->zona,
                            'tarif_per_kg' => $tarif->tarif_per_kg,
                            'berat_bulat' => $beratBulat,
                            'ongkir' => $ongkir,
                            'perlu_verifikasi' => $beratBulat === null,
                        ]);

                        $diperbaruiZona++;
                    }

                    if ($paket->status === 'Terkirim' && $paket->status_pembayaran && !$paket->setoran()->exists()) {
                        $setoranService->catat($paket, $adminId);
                    }

                    continue;
                }

                $paket = Paket::create($data);

                RiwayatStatus::create([
                    'id_paket' => $paket->id,
                    'status_dari' => null,
                    'status_ke' => $paket->status,
                    'tipe_pelaku' => 'Import',
                    'id_pelaku' => null,
                    'catatan' => 'Snapshot status terakhir dari data CSV paket historis. Waktu dan pelaku perubahan status sebelumnya tidak tersedia pada CSV.',
                ]);

                if ($paket->status === 'Terkirim' && $paket->status_pembayaran) {
                    $setoranService->catat($paket, $adminId);
                }

                $dibuat++;
            }
        });

        return [
            'dibuat' => $dibuat,
            'dilewati' => $dilewati,
            'diperbarui_zona' => $diperbaruiZona,
        ];
    }

    private function kunciNama(string $nama): string
    {
        $nama = preg_replace('/\s+/u', ' ', trim($nama));
        return mb_strtolower($nama, 'UTF-8');
    }
}
