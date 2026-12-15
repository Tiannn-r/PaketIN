@extends('layouts.admin')

@section('judul', 'Data Karyawan')
@section('title', 'Data Karyawan')
@section('subtitle', 'Akun Admin dan Manager')

@section('actions')
    @if (request()->user()->role === 'admin')
        <x-button variant="primary" :href="route('import.csv.index')">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
            </svg>
            <span>Import CSV</span>
        </x-button>
    @endif
@endsection

@section('isi')
    @if ($daftarStaf->isEmpty())
        <x-card>
            <x-empty-state
                title="Belum ada data karyawan"
                description="Akun Admin dan Manager akan muncul di sini setelah ditambahkan atau diimpor."
            >
                @if (request()->user()->role === 'admin')
                    <x-slot:action>
                        <x-button variant="primary" size="sm" :href="route('import.csv.index')">Import CSV</x-button>
                    </x-slot:action>
                @endif
            </x-empty-state>
        </x-card>
    @else
        {{-- Mobile Cards (< md) --}}
        <div class="space-y-3 md:hidden">
            @foreach ($daftarStaf as $staf)
                <div class="bg-surface border border-line rounded-card p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-semibold text-navy-900 truncate">{{ $staf->nama }}</p>
                        <p class="font-mono text-xs text-muted mt-0.5 truncate">{{ $staf->username }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-badge text-xs font-semibold shrink-0 {{ $staf->role === 'admin' ? 'bg-info-bg text-info-text' : 'bg-warning-bg text-warning-text' }}">
                        {{ $staf->role === 'admin' ? 'Admin' : 'Manager' }}
                    </span>
                </div>
            @endforeach
        </div>

        {{-- Desktop Table (>= md) --}}
        <x-card :padded="false" class="hidden md:block">
            <div data-pagination data-page-size="10">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-bg border-b border-line">
                            <tr class="text-xs font-semibold text-muted">
                                <th class="px-5 py-3">Nama</th>
                                <th class="px-5 py-3">Username</th>
                                <th class="px-5 py-3">Role</th>
                            </tr>
                        </thead>
                        <tbody data-page-items class="divide-y divide-line text-sm">
                            @foreach ($daftarStaf as $staf)
                                <tr data-page-item class="hover:bg-bg transition-colors">
                                    <td class="px-5 py-3.5 font-semibold text-navy-900">{{ $staf->nama }}</td>
                                    <td class="px-5 py-3.5 font-mono text-xs text-muted">{{ $staf->username }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-badge text-xs font-semibold {{ $staf->role === 'admin' ? 'bg-info-bg text-info-text' : 'bg-warning-bg text-warning-text' }}">
                                            {{ $staf->role === 'admin' ? 'Admin' : 'Manager' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="table-pagination" data-pagination-controls></div>
            </div>
        </x-card>
    @endif
@endsection
