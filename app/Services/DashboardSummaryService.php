<?php

namespace App\Services;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DashboardSummaryService
{
    private const SEMUA_STATUS = [
        'Diterima',
        'Transit',
        'Dikirim',
        'Terkirim',
        'Gagal Kirim',
        'Retur',
    ];

    private const ALUR_STATUS = [
        'Diterima',
        'Transit',
        'Dikirim',
        'Terkirim',
    ];

    public function __construct(private readonly PaketStateMachine $stateMachine) {}

    /**
     * Ringkasan data operasional untuk halaman dashboard Admin dan Manager.
     *
     * @return array<string, mixed>
     */
    public function ringkasan(bool $sertakanGrafik = false): array
    {
        $sekarang = Carbon::now('Asia/Jakarta');

        $jumlahPerStatus = Paket::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalPaket = (int) $jumlahPerStatus->sum();

        $dalamPengiriman = 0;
        foreach (self::SEMUA_STATUS as $status) {
            if (! $this->stateMachine->adalahStatusFinal($status)) {
                $dalamPengiriman += (int) $jumlahPerStatus->get($status, 0);
            }
        }

        $totalPelanggan = Pelanggan::query()->count();
        $kurirAktif = Kurir::query()->where('status', true)->count();

        $codBelumDisetorRow = Paket::query()
            ->where('status', 'Terkirim')
            ->where('status_pembayaran', true)
            ->whereDoesntHave('setoran')
            ->selectRaw('COUNT(*) as jumlah, COALESCE(SUM(nilai_cod), 0) as total')
            ->first();

        $paketMenungguTransit = (int) $jumlahPerStatus->get('Diterima', 0);
        $paketGagalKirim = (int) $jumlahPerStatus->get('Gagal Kirim', 0);
        $codBelumDisetor = (int) ($codBelumDisetorRow->jumlah ?? 0);
        $codBelumDisetorNominal = (int) ($codBelumDisetorRow->total ?? 0);

        $alurStatus = collect(self::ALUR_STATUS)->map(fn (string $status): array => [
            'status' => $status,
            'jumlah' => (int) $jumlahPerStatus->get($status, 0),
        ]);

        $paketTerbaru = Paket::query()
            ->with('pelanggan:id,nama')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $data = [
            'sapaan' => $this->sapaanWaktu($sekarang),
            'totalPaket' => $totalPaket,
            'dalamPengiriman' => $dalamPengiriman,
            'totalPelanggan' => $totalPelanggan,
            'kurirAktif' => $kurirAktif,
            'paketMenungguTransit' => $paketMenungguTransit,
            'paketGagalKirim' => $paketGagalKirim,
            'codBelumDisetor' => $codBelumDisetor,
            'codBelumDisetorNominal' => $codBelumDisetorNominal,
            'alurStatus' => $alurStatus,
            'paketTerbaru' => $paketTerbaru,
        ];

        if ($sertakanGrafik) {
            $data['grafikTujuhHari'] = $this->paketTujuhHariTerakhir($sekarang);
        }

        return $data;
    }

    public function sapaanWaktu(?Carbon $waktu = null): string
    {
        $jam = ($waktu ?? Carbon::now('Asia/Jakarta'))->hour;

        if ($jam >= 4 && $jam < 11) {
            return 'Selamat pagi';
        }

        if ($jam >= 11 && $jam < 15) {
            return 'Selamat siang';
        }

        if ($jam >= 15 && $jam < 18) {
            return 'Selamat sore';
        }

        return 'Selamat malam';
    }

    /**
     * @return Collection<int, array{tanggal: string, label: string, jumlah: int}>
     */
    private function paketTujuhHariTerakhir(Carbon $sekarang): Collection
    {
        $selesai = $sekarang->copy()->startOfDay();
        $mulai = $selesai->copy()->subDays(6);

        $jumlahHarian = Paket::query()
            ->whereDate('tanggal_masuk', '>=', $mulai->toDateString())
            ->whereDate('tanggal_masuk', '<=', $selesai->toDateString())
            ->selectRaw('DATE(tanggal_masuk) as tanggal, COUNT(*) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $hari = collect();
        for ($i = 0; $i < 7; $i++) {
            $tanggal = $mulai->copy()->addDays($i);
            $kunci = $tanggal->toDateString();
            $hari->push([
                'tanggal' => $kunci,
                'label' => $tanggal->format('d/m'),
                'jumlah' => (int) $jumlahHarian->get($kunci, 0),
            ]);
        }

        return $hari;
    }
}
