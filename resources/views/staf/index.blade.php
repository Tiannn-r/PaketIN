@extends('layouts.admin')

@section('judul', 'Data Karyawan')
@section('title', 'Data Karyawan')
@section('subtitle', 'Akun Admin dan Manager')

@section('actions')
    @if (request()->user()->role === 'admin')
        <a href="{{ route('import.csv.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
            </svg>
            <span>Import CSV</span>
        </a>
    @endif
@endsection

@section('isi')
    <div data-pagination data-page-size="10" class="bg-white border border-[#DFE4EA] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left border-collapse">
                <thead class="bg-[#F7F8FA] border-b border-[#DFE4EA]">
                    <tr class="text-xs font-semibold uppercase tracking-wider text-[#52606D]">
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Role</th>
                    </tr>
                </thead>
                <tbody data-page-items class="divide-y divide-[#DFE4EA] text-sm">
                    @forelse ($daftarStaf as $staf)
                        <tr data-page-item class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3.5 font-semibold text-[#0F2942]">{{ $staf->nama }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs text-[#52606D]">{{ $staf->username }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $staf->role === 'admin' ? 'bg-[#E8F0FE] text-[#1B4B98]' : 'bg-[#FEF3C7] text-[#92400E]' }}">
                                    {{ $staf->role === 'admin' ? 'Admin' : 'Manager' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-10 text-center text-sm text-[#52606D]">Belum ada data karyawan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-pagination" data-pagination-controls></div>
    </div>
@endsection
