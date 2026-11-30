<?php

namespace App\Http\Controllers;

use App\Services\UniversalCsvImportService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImportCsvController extends Controller
{
    public function index(Request $request, UniversalCsvImportService $importService)
    {
        return view('import-csv.index', [
            'jenisDiizinkan' => $importService->jenisYangDiizinkan($request->user()->role),
        ]);
    }

    public function preview(Request $request, UniversalCsvImportService $importService)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ], [
            'file.mimes' => 'File harus berformat CSV.',
            'file.max' => 'Ukuran CSV maksimal 10 MB.',
        ]);

        $file = $request->file('file');
        if (strtolower($file->getClientOriginalExtension()) !== 'csv') {
            return back()->withErrors(['file' => 'Gunakan file dengan ekstensi .csv.']);
        }

        $this->hapusPratinjauSebelumnya($request);

        $namaSimpan = Str::uuid()->toString() . '.csv';
        $pathSimpan = $file->storeAs('imports/csv', $namaSimpan, 'local');
        $pathAbsolut = Storage::disk('local')->path($pathSimpan);

        try {
            $preview = $importService->periksaFile($pathAbsolut, $request->user());
        } catch (AuthorizationException $error) {
            Storage::disk('local')->delete($pathSimpan);
            abort(403, $error->getMessage());
        } catch (RuntimeException $error) {
            Storage::disk('local')->delete($pathSimpan);
            return back()->withErrors(['file' => $error->getMessage()]);
        }

        if ($preview['bisa_diimpor']) {
            $token = Str::uuid()->toString();
            $request->session()->put('csv_import_pending', [
                'token' => $token,
                'path' => $pathSimpan,
                'hash' => hash_file('sha256', $pathAbsolut),
                'user_id' => $request->user()->id,
            ]);
            $preview['token'] = $token;
        } else {
            Storage::disk('local')->delete($pathSimpan);
        }

        unset($preview['_data_siap'], $preview['_persiapan']);

        if ($request->user()->role === 'admin') {
            return view('admin.dashboard', [
                'preview' => $preview,
            ]);
        }

        return view('import-csv.index', [
            'jenisDiizinkan' => $importService->jenisYangDiizinkan($request->user()->role),
            'preview' => $preview,
        ]);
    }

    public function store(Request $request, UniversalCsvImportService $importService)
    {
        $request->validate(['token' => ['required', 'uuid']]);
        $pending = $request->session()->get('csv_import_pending');

        if (!is_array($pending)
            || !hash_equals((string) ($pending['token'] ?? ''), (string) $request->input('token'))
            || (int) ($pending['user_id'] ?? 0) !== (int) $request->user()->id) {
            abort(419, 'Pratinjau CSV sudah kedaluwarsa. Silakan unggah ulang file.');
        }

        $pathSimpan = (string) ($pending['path'] ?? '');
        $pathAbsolut = Storage::disk('local')->path($pathSimpan);

        if (!is_file($pathAbsolut)
            || !hash_equals((string) ($pending['hash'] ?? ''), (string) hash_file('sha256', $pathAbsolut))) {
            $this->hapusPratinjauSebelumnya($request);
            abort(419, 'File pratinjau tidak ditemukan atau sudah berubah. Silakan unggah ulang.');
        }

        try {
            $hasil = $importService->imporFile($pathAbsolut, $request->user());
        } catch (AuthorizationException $error) {
            $this->hapusPratinjauSebelumnya($request);
            abort(403, $error->getMessage());
        } catch (RuntimeException $error) {
            $this->hapusPratinjauSebelumnya($request);

            if ($request->user()->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->withErrors(['import' => $error->getMessage()])
                    ->with('csv_modal_open', true);
            }

            return redirect()->route('import.csv.index')->withErrors(['import' => $error->getMessage()]);
        }

        $this->hapusPratinjauSebelumnya($request);
        $tujuan = $request->user()->role === 'admin' ? 'admin.dashboard' : 'import.csv.index';

        return redirect()->route($tujuan)->with(
            'sukses',
            "Impor {$hasil['jenis']} selesai. {$hasil['ringkasan']}"
        );
    }

    private function hapusPratinjauSebelumnya(Request $request): void
    {
        $pending = $request->session()->pull('csv_import_pending');
        if (is_array($pending) && !empty($pending['path'])) {
            Storage::disk('local')->delete($pending['path']);
        }
    }
}
