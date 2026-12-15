@extends('layouts.guest')

@section('judul', 'Login - PaketIN')

@section('isi')
    <div class="min-h-screen flex items-start md:items-center justify-center p-3 sm:p-6">
        <main class="w-full max-w-6xl md:min-h-[calc(100vh-3rem)] bg-surface border border-line rounded-card overflow-hidden grid grid-cols-1 md:grid-cols-2">
            {{-- Left Brand Panel (compact on mobile so form stays above the fold) --}}
            <section class="bg-navy-900 text-white px-5 py-4 md:p-10 lg:p-14 flex flex-col justify-between gap-6 md:gap-8">
                <div class="flex items-center justify-between gap-3">
                    <div class="md:hidden">
                        <x-brand-logo variant="dark" size="sm" />
                    </div>
                    <div class="hidden md:block lg:hidden">
                        <x-brand-logo variant="dark" size="md" />
                    </div>
                    <div class="hidden lg:block">
                        <x-brand-logo variant="dark" size="lg" />
                    </div>
                    <span class="text-xs font-medium text-white/75 md:hidden">Portal Staf</span>
                </div>

                {{-- Custom Two-Tone SVG Illustration (Desktop / Tablet) --}}
                <div class="hidden md:flex flex-col gap-6 my-auto">
                    <div class="p-6 rounded-card bg-white/[0.04] border border-white/10">
                        <svg class="w-full h-auto max-w-[340px] mx-auto" viewBox="0 0 340 190" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            {{-- Subtle route grid --}}
                            <line x1="20" y1="158" x2="320" y2="158" stroke="rgba(255,255,255,0.14)" stroke-width="1.5" stroke-dasharray="4 6" />
                            <circle cx="48" cy="140" r="14" fill="rgba(255,255,255,0.08)" stroke="rgba(255,255,255,0.35)" stroke-width="1.5" />
                            <circle cx="48" cy="140" r="4.5" fill="#EEF3F8" />

                            {{-- Dotted shipping route connecting origin to parcel destination --}}
                            <path d="M62 134 C 110 74, 154 68, 198 94" stroke="#D48D2A" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="6 6" />

                            {{-- Midpoint hub indicator --}}
                            <circle cx="132" cy="84" r="6" fill="#0F2137" stroke="#D48D2A" stroke-width="2.5" />

                            {{-- Isometric Parcel Box (Navy & Gold) --}}
                            <g transform="translate(198, 38)">
                                <polygon points="56,6 106,32 56,58 6,32" fill="#173252" stroke="#EEF3F8" stroke-width="2" stroke-linejoin="round" />
                                <polygon points="6,32 56,58 56,112 6,86" fill="#10253E" stroke="#EEF3F8" stroke-width="2" stroke-linejoin="round" />
                                <polygon points="106,32 106,86 56,112 56,58" fill="#1E3E63" stroke="#EEF3F8" stroke-width="2" stroke-linejoin="round" />
                                {{-- Gold tape seal across parcel --}}
                                <polygon points="35,17 48,10 94,34 81,41" fill="#D48D2A" />
                                <polygon points="81,41 94,34 94,54 81,61" fill="#B8761E" />
                            </g>

                            {{-- Destination gold waypoint --}}
                            <circle cx="298" cy="40" r="10" fill="rgba(212,141,42,0.2)" />
                            <circle cx="298" cy="40" r="5" fill="#D48D2A" />
                        </svg>
                    </div>

                    <div class="space-y-1.5">
                        <h1 class="text-lg font-bold text-white tracking-tight">Operasional harian PaketIN</h1>
                        <p class="text-sm text-white/75 leading-relaxed max-w-sm">
                            Kelola pencatatan paket, penugasan kurir, dan setoran COD dalam satu ruang kerja.
                        </p>
                    </div>
                </div>

                <div class="hidden md:flex items-center justify-between pt-4 border-t border-white/15 text-xs font-medium text-white/65">
                    <span>Ekspedisi &amp; Logistik</span>
                    <span>Akses Internal</span>
                </div>
            </section>

            {{-- Right Login Form --}}
            <section class="p-6 sm:p-10 lg:p-12 flex items-center justify-center bg-surface">
                <div class="w-full max-w-sm">
                    <h2 class="text-2xl sm:text-3xl font-bold text-navy-900 tracking-tight">Masuk</h2>
                    <p class="mt-1.5 mb-6 text-sm text-muted leading-relaxed">
                        Selamat datang kembali. Masuk untuk mengelola pengiriman.
                    </p>

                    <form action="{{ route('login') }}" method="POST" class="space-y-5" data-submit-guard>
                        @csrf

                        <x-field
                            id="username"
                            name="username"
                            type="text"
                            label="Username"
                            autocomplete="username"
                            required
                            :autofocus="!$errors->has('password')"
                        />

                        <x-field id="password" name="password" label="Password" required>
                            <div class="relative" data-password-wrapper>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                    @if ($errors->has('password')) aria-invalid="true" autofocus @endif
                                    data-password-input
                                    class="w-full min-h-[44px] sm:min-h-[40px] pl-3.5 pr-12 text-sm border rounded-control bg-surface text-ink placeholder:text-muted transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-900 {{ $errors->has('password') ? 'border-danger-text focus:border-danger-text' : 'border-line focus:border-navy-900' }}"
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

                        <x-button type="submit" variant="primary" class="w-full" data-submit-button data-processing-text="Memproses...">
                            Masuk
                        </x-button>
                    </form>
                </div>
            </section>
        </main>
    </div>
@endsection
