@extends('layouts.admin')

@section('judul', 'Ganti Password')
@section('title', 'Ganti Password')
@section('subtitle', 'Keamanan akun Anda')

@section('isi')
    <div class="max-w-lg mx-auto">
        <div class="bg-white border border-[#DFE4EA] rounded-lg p-6">
            <form method="POST" action="{{ route('password.ganti') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="passwordLama" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Password Lama</label>
                    <input type="password" id="passwordLama" name="password_lama" autocomplete="current-password" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                </div>

                <div>
                    <label for="passwordBaru" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Password Baru</label>
                    <input type="password" id="passwordBaru" name="password_baru" autocomplete="new-password" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                </div>

                <div>
                    <label for="passwordKonfirmasi" class="block text-xs font-semibold text-[#1E293B] mb-1.5">Ulangi Password Baru</label>
                    <input type="password" id="passwordKonfirmasi" name="password_baru_confirmation" autocomplete="new-password" class="w-full h-10 px-3 text-sm border border-[#DFE4EA] rounded-md bg-white text-[#1E293B] focus:outline-none focus:border-[#0F2942] focus:ring-1 focus:ring-[#0F2942]">
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-[#DFE4EA]">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-md border border-[#DFE4EA] bg-white text-[#52606D] hover:bg-[#F7F8FA] text-sm font-semibold transition-colors">Kembali</a>
                    <button type="submit" class="px-4 py-2 rounded-md bg-[#C88A2E] hover:bg-[#B07622] text-white text-sm font-semibold transition-colors cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
