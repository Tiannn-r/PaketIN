<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;

class CekResiController extends Controller
{
    public function index()
    {
        return view('resi.index');
    }

    public function cek(Request $request)
    {
        $data = $request->validate([
            'no_resi' => 'required|string|max:20',
        ], [
            'no_resi.required' => 'Masukkan nomor resi terlebih dahulu, contoh: PKE-261122-0001.',
            'no_resi.max' => 'Nomor resi terlalu panjang. Periksa penulisannya, contoh: PKE-261122-0001.',
        ]);
        $noResi = strtoupper(trim($data['no_resi']));

        $paket = Paket::select('id', 'no_resi', 'telepon_penerima', 'status')
            ->where('no_resi', $noResi)
            ->first();

        if (! $paket) {
            return back()
                ->withErrors(['no_resi' => 'Nomor resi tidak ditemukan. Periksa penulisannya, contoh: PKE-261122-0001.'])
                ->withInput();
        }

        $telepon = preg_replace('/\D/', '', $paket->telepon_penerima);
        $teleponDisamarkan = substr($telepon, 0, 7);

        $riwayat = RiwayatStatus::where('id_paket', $paket->id)
            ->orderBy('id')
            ->get(['status_dari', 'status_ke', 'catatan', 'dibuat_pada'])
            ->map(fn ($item) => [
                'waktu' => $item->dibuat_pada,
                'status_dari' => $item->status_dari,
                'status_ke' => $item->status_ke,
                'catatan' => $item->catatan,
            ]);

        return view('resi.index', [
            'noResi' => $paket->no_resi,
            'statusPaket' => $paket->status,
            'teleponDisamarkan' => $teleponDisamarkan,
            'riwayat' => $riwayat,
        ]);
    }
}
