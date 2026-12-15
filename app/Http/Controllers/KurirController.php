<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use App\Rules\TeleponValid;
use App\Support\Telepon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KurirController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', '');
        if (! in_array($statusFilter, ['aktif', 'nonaktif'], true)) {
            $statusFilter = '';
        }

        $terapkanPencarian = function (Builder $query) use ($q): void {
            if ($q === '') {
                return;
            }

            $query->where(function (Builder $sub) use ($q): void {
                $sub->where('kode', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('telepon', 'like', "%{$q}%");
            });
        };

        $jumlahStatus = Kurir::query()
            ->tap($terapkanPencarian)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $jumlahAktif = (int) ($jumlahStatus->get(1, 0) ?: $jumlahStatus->get('1', 0));
        $jumlahNonaktif = (int) ($jumlahStatus->get(0, 0) ?: $jumlahStatus->get('0', 0));

        $daftarKurir = Kurir::query()
            ->withCount([
                'daftarPaket as jumlah_paket_dikirim' => fn ($query) => $query->where('status', 'Dikirim'),
            ])
            ->tap($terapkanPencarian)
            ->when($statusFilter === 'aktif', fn (Builder $query) => $query->where('status', true))
            ->when($statusFilter === 'nonaktif', fn (Builder $query) => $query->where('status', false))
            ->orderBy('kode')
            ->paginate(10)
            ->withQueryString();

        $totalSemuaKurir = $q === '' && $statusFilter === ''
            ? $daftarKurir->total()
            : Kurir::query()->count();

        return view('kurir.index', compact(
            'daftarKurir',
            'q',
            'statusFilter',
            'jumlahAktif',
            'jumlahNonaktif',
            'totalSemuaKurir',
        ));
    }

    public function store(Request $request)
    {
        $dataKurir = $this->periksaInput($request);

        $passwordSementara = Str::random(10);

        $kurirBaru = Kurir::create([
            'kode' => $this->buatKodeKurirBerikutnya(),
            'nama' => $dataKurir['nama'],
            'telepon' => $dataKurir['telepon'],
            'password' => Hash::make($passwordSementara),
            'gantipassword' => true,
            'status' => true,
        ]);

        return redirect()
            ->route('kurir.index')
            ->with('sukses', "Kurir {$kurirBaru->kode} berhasil disimpan.")
            ->with('akun_baru', [
                'kode' => $kurirBaru->kode,
                'password' => $passwordSementara,
            ]);
    }

    public function update(Request $request, Kurir $kurir)
    {
        $dataKurir = $this->periksaInput($request);

        $kurir->update($dataKurir);

        return redirect()->route('kurir.index')->with('sukses', 'Data kurir berhasil di perbarui');
    }

    public function nonaktifkan(Kurir $kurir)
    {
        $jumlahPaketDikirim = $kurir->daftarPaket()->where('status', 'Dikirim')->count();

        if ($jumlahPaketDikirim > 0) {
            return back()->withErrors([
                'kurir' => "Kurir {$kurir->kode} masih membawa {$jumlahPaketDikirim} paket berstatus Dikirim, jadi belum bisa untuk di nonaktifkan",
            ]);
        }

        $kurir->update(['status' => false]);

        return back()->with('sukses', "Kurir {$kurir->kode} di nonaktifkan");
    }

    public function aktifkan(Kurir $kurir)
    {
        $kurir->update(['status' => true]);

        return back()->with('sukses', "Kurir {$kurir->kode} diaktifkan kembali");
    }

    public function resetPassword(Kurir $kurir)
    {
        $passwordSementara = Str::random(10);

        $kurir->update([
            'password' => Hash::make($passwordSementara),
            'gantipassword' => true,
        ]);

        return redirect()
            ->route('kurir.index')
            ->with('sukses', "Password kurir {$kurir->kode} berhasil direset.")
            ->with('akun_baru', [
                'kode' => $kurir->kode,
                'password' => $passwordSementara,
            ]);
    }

    private function periksaInput(Request $request): array
    {
        $dataKurir = $request->validate([
            'nama' => 'required|string|max:100',
            'telepon' => ['required', new TeleponValid],
        ]);

        $dataKurir['nama'] = mb_convert_case(trim($dataKurir['nama']), MB_CASE_TITLE);
        $dataKurir['telepon'] = Telepon::rapikan($dataKurir['telepon']);

        return $dataKurir;
    }

    private function buatKodeKurirBerikutnya(): string
    {
        $nomorTerbesar = Kurir::pluck('kode')
            ->map(fn ($kode) => (int) substr($kode, 4))
            ->max() ?? 0;

        return sprintf('KUR-%02d', $nomorTerbesar + 1);
    }
}
