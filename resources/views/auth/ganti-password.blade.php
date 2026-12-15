@extends('layouts.admin')

@section('judul', 'Ganti Password')
@section('title', 'Ganti Password')
@section('subtitle', 'Perbarui kata sandi akun Anda')

@section('isi')
    @php
        $passwordFields = [
            [
                'id' => 'passwordLama',
                'name' => 'password_lama',
                'label' => 'Password lama',
                'helper' => null,
                'autocomplete' => 'current-password',
            ],
            [
                'id' => 'passwordBaru',
                'name' => 'password_baru',
                'label' => 'Password baru',
                'helper' => 'Minimal 8 karakter.',
                'autocomplete' => 'new-password',
            ],
            [
                'id' => 'passwordKonfirmasi',
                'name' => 'password_baru_confirmation',
                'label' => 'Ulangi password baru',
                'helper' => null,
                'autocomplete' => 'new-password',
            ],
        ];
        $firstErrorField = collect($passwordFields)->pluck('name')->first(fn (string $name) => $errors->has($name));
    @endphp

    <div class="max-w-lg mx-auto">
        <x-card>
            <form method="POST" action="{{ route('password.ganti') }}" class="space-y-4" data-submit-guard>
                @csrf

                @foreach ($passwordFields as $field)
                    @php
                        $hasFieldError = $errors->has($field['name']);
                        $describedBy = collect([
                            $field['helper'] ? $field['id'] . '-helper' : null,
                            $hasFieldError ? $field['id'] . '-error' : null,
                        ])->filter()->implode(' ');
                    @endphp

                    <x-field
                        :id="$field['id']"
                        :name="$field['name']"
                        :label="$field['label']"
                        :helper="$field['helper']"
                        required
                    >
                        <div class="relative" data-password-wrapper>
                            <input
                                id="{{ $field['id'] }}"
                                name="{{ $field['name'] }}"
                                type="password"
                                autocomplete="{{ $field['autocomplete'] }}"
                                required
                                @if ($hasFieldError) aria-invalid="true" @endif
                                @if ($firstErrorField === $field['name']) autofocus @endif
                                @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
                                data-password-input
                                class="w-full min-h-[44px] sm:min-h-[40px] pl-3.5 pr-12 text-sm border rounded-control bg-surface text-ink placeholder:text-muted transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-900 {{ $hasFieldError ? 'border-danger-text focus:border-danger-text' : 'border-line focus:border-navy-900' }}"
                            >
                            <button
                                type="button"
                                data-password-toggle
                                aria-pressed="false"
                                aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center text-muted hover:text-navy-900 rounded-r-control cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-900"
                            >
                                <svg data-icon-show class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-icon-hide class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                    <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                                    <path d="m2 2 20 20" />
                                </svg>
                            </button>
                        </div>
                    </x-field>
                @endforeach

                <div class="flex flex-wrap justify-end gap-2 pt-4 border-t border-line">
                    <x-button variant="secondary" :href="route('dashboard')">Kembali</x-button>
                    <x-button type="submit" variant="primary" data-submit-button data-processing-text="Menyimpan...">Simpan password</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
