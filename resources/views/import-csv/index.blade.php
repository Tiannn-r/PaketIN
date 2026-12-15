@extends('layouts.admin')

@section('judul', 'Import CSV')
@section('title', 'Import CSV')
@section('subtitle', 'Deteksi otomatis dari nama kolom')

@section('isi')
    <div class="space-y-6">
        <x-card title="Unggah Data" :subtitle="request()->user()->role === 'manager' ? 'Manager hanya dapat mengimpor CSV tarif zona.' : 'Admin dapat mengimpor data staf, kurir, pelanggan, dan riwayat paket.'">
            @include('import-csv.partials._upload-form', [
                'fileInputId' => 'csvPageFile',
                'inModal' => false,
                'jenisDiizinkan' => $jenisDiizinkan ?? null,
            ])
        </x-card>

        @isset($preview)
            <x-card>
                @include('import-csv.partials._preview', ['preview' => $preview])
            </x-card>
        @endisset
    </div>
@endsection
