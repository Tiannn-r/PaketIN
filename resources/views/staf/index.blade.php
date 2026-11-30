@extends('layout.app')

@section('judul', 'Data Karyawan / Staf')

@section('isi')
    <section class="customer-page">
        <div class="customer-heading">
            <div>
                <h1>Data Karyawan / Staf</h1>
                <p>Daftar akun pengguna PaketIN yang tersimpan pada sumber data yang sama.</p>
            </div>
            @if (request()->user()->role === 'admin')
                <a href="{{ route('import.csv.index') }}" class="customer-add">Import CSV</a>
            @endif
        </div>

        <div data-pagination data-page-size="10">
            <div class="customer-table-wrap">
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody data-page-items>
                        @forelse ($daftarStaf as $staf)
                            <tr data-page-item>
                                <td class="customer-name">{{ $staf->nama }}</td>
                                <td>{{ $staf->username }}</td>
                                <td>{{ $staf->role === 'admin' ? 'Admin' : 'Manager' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="customer-empty">Belum ada data karyawan/staf.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="table-pagination" data-pagination-controls></div>
        </div>
    </section>
@endsection
