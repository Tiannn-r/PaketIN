<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Rules\TeleponValid;
use App\Support\Telepon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $daftar = Pelanggan::query()
            ->when($q !== '', function (Builder $query) use ($q): void {
                $query->where(function (Builder $sub) use ($q): void {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('telepon', 'like', "%{$q}%")
                        ->orWhere('alamat', 'like', "%{$q}%")
                        ->orWhere('kota', 'like', "%{$q}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $totalSemuaPelanggan = $q === '' ? $daftar->total() : Pelanggan::query()->count();

        return view('pelanggan.index', compact('daftar', 'q', 'totalSemuaPelanggan'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if (Pelanggan::where('telepon', $data['telepon'])->exists()) {
            return back()->withErrors(['telepon' => 'Nomor telepon sudah terdaftar'])->withInput();
        }

        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan berhasil ditambahkan');
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $this->validasi($request);

        $dipakai = Pelanggan::where('telepon', $data['telepon'])
            ->where('id', '!=', $pelanggan->id)
            ->exists();

        if ($dipakai) {
            return back()->withErrors(['telepon' => 'nomor telepon sudah dipakai pelanggan lain'])->withInput();
        }

        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('sukses', 'pelanggan berhasil diperbarui');
    }

    public function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'telepon' => ['required', new TeleponValid],
            'alamat' => 'nullable|string|max:255',
            'kota' => 'nullable|string|max:100',
        ]);

        $data['nama'] = mb_convert_case(trim($data['nama']), MB_CASE_TITLE, 'UTF-8');
        $data['telepon'] = Telepon::rapikan($data['telepon']);

        return $data;
    }
}
