<?php

namespace App\Http\Controllers;

use App\Exceptions\AturanBisnisException;
use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Tarif;
use App\Rules\TeleponValid;
use App\Services\PaketService;
use App\Services\TarifKalkulator;
use App\Services\Wilayah;
use App\Support\Telepon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $daftarStatus = ['Diterima', 'Transit', 'Dikirim', 'Terkirim', 'Gagal Kirim', 'Retur'];
        $statusAktif = (string) $request->query('status', '');
        if (! in_array($statusAktif, $daftarStatus, true)) {
            $statusAktif = '';
        }

        $terapkanPencarian = function (Builder $query) use ($q): void {
            if ($q === '') {
                return;
            }

            $query->where(function (Builder $sub) use ($q): void {
                $sub->where('no_resi', 'like', "%{$q}%")
                    ->orWhere('nama_penerima', 'like', "%{$q}%")
                    ->orWhere('kota_tujuan', 'like', "%{$q}%");
            });
        };

        $jumlahPerStatus = Paket::query()
            ->tap($terapkanPencarian)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $daftarPaket = Paket::query()
            ->with('pelanggan:id,nama')
            ->tap($terapkanPencarian)
            ->when($statusAktif !== '', fn (Builder $query) => $query->where('status', $statusAktif))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalSemuaPaket = $q === '' && $statusAktif === ''
            ? $daftarPaket->total()
            : Paket::query()->count();

        $daftarPelanggan = $request->user()->role === 'admin'
            ? Pelanggan::orderBy('nama')->get()
            : collect();

        $daftarKotaTujuan = $request->user()->role === 'admin'
            ? Paket::query()->select('kota_tujuan')->whereNotNull('kota_tujuan')->distinct()->orderBy('kota_tujuan')->pluck('kota_tujuan')
            : collect();

        return view('paket.index', compact(
            'daftarPaket',
            'daftarPelanggan',
            'daftarKotaTujuan',
            'daftarStatus',
            'jumlahPerStatus',
            'q',
            'statusAktif',
            'totalSemuaPaket',
        ));
    }

    public function estimasi(Request $request, Wilayah $wilayah, TarifKalkulator $tarifKalkulator): JsonResponse
    {
        $data = $request->validate([
            'kota_tujuan' => ['nullable', 'string', 'max:100'],
            'berat' => ['required', 'numeric', 'gt:0', 'max:1000'],
            'layanan' => ['required', 'in:Reguler,Express'],
            'status_pembayaran' => ['nullable', 'boolean'],
            'nilai_cod' => ['nullable', 'integer', 'min:1'],
            'zona_manual' => ['nullable', 'in:1,2,3'],
        ]);

        $kota = trim((string) ($data['kota_tujuan'] ?? ''));
        $zona = $kota !== '' ? $wilayah->cariZona($kota) : null;
        $zonaManual = false;

        if ($zona === null) {
            if (empty($data['zona_manual'])) {
                return response()->json([
                    'perlu_zona_manual' => true,
                    'message' => 'Layanan wilayah tidak merespons atau kota belum dikenali. Pilih zona secara manual untuk melihat perkiraan ongkir.',
                ]);
            }

            $zona = (int) $data['zona_manual'];
            $zonaManual = true;
        }

        $tarifZona = Tarif::where('zona', $zona)->first();
        if (! $tarifZona) {
            return response()->json([
                'perlu_zona_manual' => true,
                'message' => 'Data tarif zona tidak ditemukan.',
            ], 422);
        }

        $beratAsli = (float) $data['berat'];
        $beratBulat = $tarifKalkulator->bulatkanBerat($beratAsli);
        $ongkir = $tarifKalkulator->hitungOngkir(
            $tarifZona->tarif_per_kg,
            $beratBulat,
            $data['layanan']
        );

        $adalahCod = $request->boolean('status_pembayaran');
        $nilaiCod = $adalahCod && ! empty($data['nilai_cod']) ? (int) $data['nilai_cod'] : null;
        $biayaCod = ($adalahCod && $nilaiCod !== null) ? $tarifKalkulator->hitungbiayaCOD($nilaiCod) : 0;

        return response()->json([
            'perlu_zona_manual' => false,
            'zona' => $zona,
            'nama_zona' => $tarifZona->nama_zona,
            'status_zona_manual' => $zonaManual,
            'berat_bulat' => $beratBulat,
            'tarif_per_kg' => $tarifZona->tarif_per_kg,
            'layanan' => $data['layanan'],
            'ongkir' => $ongkir,
            'biaya_cod' => $biayaCod,
            'total_loket' => $ongkir + $biayaCod,
        ]);
    }

    public function store(Request $request, Wilayah $wilayah, PaketService $paketService)
    {

        $dataPaket = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id',
            'nama_penerima' => 'required|string|max:100',
            'telepon_penerima' => ['required', new TeleponValid],
            'alamat_penerima' => 'required|string|max:255',
            'kota_tujuan' => 'required|string|max:100',
            'berat' => 'required|numeric|gt:0|max:1000',
            'layanan' => 'required|in:Reguler,Express',
            'nilai_cod' => 'required_if:status_pembayaran,1|nullable|integer|min:1',
            'zona_manual' => 'nullable|in:1,2,3',
        ]);

        $dataPaket['status_pembayaran'] = $request->boolean('status_pembayaran');
        $dataPaket['nama_penerima'] = mb_convert_case(trim($dataPaket['nama_penerima']), MB_CASE_TITLE, 'UTF-8');
        $dataPaket['telepon_penerima'] = Telepon::rapikan($dataPaket['telepon_penerima']);
        $dataPaket['kota_tujuan'] = trim($dataPaket['kota_tujuan']);

        $zona = $wilayah->cariZona($dataPaket['kota_tujuan']);
        $zonaDipilihManual = false;

        if ($zona === null) {
            if (empty($dataPaket['zona_manual'])) {
                return back()
                    ->withInput()
                    ->with('perlu_zona_manual', true)
                    ->withErrors(['zona_manual' => 'Zona tidak bisa ditemukan otomatis. Pilih zona secaara manual, lalu simpan lagi']);
            }

            $zona = (int) $dataPaket['zona_manual'];
            $zonaDipilihManual = true;
        }

        $paketBaru = $paketService->buatPaket($dataPaket, $zona, $zonaDipilihManual, $request->user()->id);

        return redirect()
            ->route('paket.show', $paketBaru)
            ->with('sukses', "Paket {$paketBaru->no_resi} berhasil disimpan.");
    }

    public function show(Paket $paket)
    {
        $paket->load(['pelanggan', 'kurir', 'daftarRiwayat', 'setoran']);

        $daftarKurirAktif = Kurir::where('status', true)
            ->withCount(['daftarPaket as jumlah_paket_dikirim' => fn ($query) => $query->where('status', 'Dikirim')])
            ->orderBy('kode')
            ->get();

        return view('paket.struk', compact('paket', 'daftarKurirAktif'));
    }

    public function transit(Request $request, Paket $paket, PaketService $paketService)
    {
        try {
            $paketService->ubahKeTransit($paket, $request->user()->id, $request->input('catatan'));
        } catch (AturanBisnisException $error) {
            return back()->withErrors(['paket' => $error->getMessage()]);
        }

        return back()->with('sukses', "Paket {$paket->no_resi} sekarang berstatus Transit");
    }

    public function tugaskan(Request $request, Paket $paket, PaketService $paketService)
    {
        $dataForm = $request->validate([
            'id_kurir' => 'required|exists:kurir,id',
            'catatan' => 'nullable|string|max:255',
        ]);

        $kurir = Kurir::findOrFail($dataForm['id_kurir']);
        try {
            $paketService->tugaskan($paket, $kurir, $request->user()->id, $dataForm['catatan'] ?? null);
        } catch (AturanBisnisException $error) {
            return back()->withErrors(['paket' => $error->getMessage()]);
        }

        return back()->with('sukses', "Paket {$paket->no_resi} ditugaskan ke {$kurir->kode} dan berstatus Dikirim");
    }

    public function retur(Request $request, Paket $paket, PaketService $paketService)
    {
        try {
            $paketService->returkan($paket, $request->user()->id, $request->input('catatan'));
        } catch (AturanBisnisException $error) {
            return back()->withErrors(['paket' => $error->getMessage()]);
        }

        return back()->with('sukses', "Paket {$paket->no_resi} diubah menjadi Retur");
    }
}
