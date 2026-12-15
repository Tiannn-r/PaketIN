<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'PaketIN — Ekspedisi & Logistik')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/paketin-logo-mark.svg') }}">
    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-[#1E293B] font-sans antialiased">
    {{-- Mobile Sidebar Backdrop --}}
    <div id="sidebarBackdrop" class="fixed inset-0 z-30 bg-[#0F2137]/45 hidden lg:hidden" aria-hidden="true"></div>

    {{-- Persistent Left Sidebar --}}
    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#0F2137] text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 border-r border-[#0A1829]">
        {{-- Brand Header --}}
        <div class="h-16 px-4 flex items-center justify-between border-b border-white/10 shrink-0">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center">
                <x-brand-logo variant="dark" size="sm" />
            </a>
            <button type="button" id="sidebarClose" class="lg:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-control text-slate-300 hover:text-white hover:bg-white/10" aria-label="Tutup menu">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-6" aria-label="Navigasi utama">
            <div>
                <p class="px-3 mb-2 text-xs font-semibold text-slate-400">Operasional</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-r-md text-sm font-medium transition-colors {{ request()->routeIs('dashboard', 'admin.dashboard', 'manager.dashboard') ? 'bg-white/10 text-white border-l-2 border-[#D48D2A]' : 'text-slate-300 hover:bg-white/5 hover:text-white border-l-2 border-transparent' }}">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('paket.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-r-md text-sm font-medium transition-colors {{ request()->routeIs('paket.*') ? 'bg-white/10 text-white border-l-2 border-[#D48D2A]' : 'text-slate-300 hover:bg-white/5 hover:text-white border-l-2 border-transparent' }}">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16.5 9.4 7.55 4.24"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/>
                        </svg>
                        <span>Paket</span>
                    </a>

                    <a href="{{ route('pelanggan.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-r-md text-sm font-medium transition-colors {{ request()->routeIs('pelanggan.*') ? 'bg-white/10 text-white border-l-2 border-[#D48D2A]' : 'text-slate-300 hover:bg-white/5 hover:text-white border-l-2 border-transparent' }}">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>Pelanggan</span>
                    </a>

                    <a href="{{ route('kurir.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-r-md text-sm font-medium transition-colors {{ request()->routeIs('kurir.*') ? 'bg-white/10 text-white border-l-2 border-[#D48D2A]' : 'text-slate-300 hover:bg-white/5 hover:text-white border-l-2 border-transparent' }}">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>
                        </svg>
                        <span>Kurir</span>
                    </a>
                </div>
            </div>

            <div>
                <p class="px-3 mb-2 text-xs font-semibold text-slate-400">Sistem &amp; Akses</p>
                <div class="space-y-1">
                    @if (request()->user()->role === 'admin')
                        <a href="{{ route('tarif.lihat') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-r-md text-sm font-medium transition-colors {{ request()->routeIs('tarif.*') ? 'bg-white/10 text-white border-l-2 border-[#D48D2A]' : 'text-slate-300 hover:bg-white/5 hover:text-white border-l-2 border-transparent' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                            <span>Tarif</span>
                        </a>
                    @endif

                    @if (request()->user()->role === 'manager')
                        <a href="{{ route('manager.tarif.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-r-md text-sm font-medium transition-colors {{ request()->routeIs('manager.tarif.*') ? 'bg-white/10 text-white border-l-2 border-[#D48D2A]' : 'text-slate-300 hover:bg-white/5 hover:text-white border-l-2 border-transparent' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                            <span>Tarif</span>
                        </a>

                        <a href="{{ route('manager.laporan.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-r-md text-sm font-medium transition-colors {{ request()->routeIs('manager.laporan.*') ? 'bg-white/10 text-white border-l-2 border-[#D48D2A]' : 'text-slate-300 hover:bg-white/5 hover:text-white border-l-2 border-transparent' }}">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>
                            </svg>
                            <span>Laporan</span>
                        </a>
                    @endif

                    <a href="{{ route('staf.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-r-md text-sm font-medium transition-colors {{ request()->routeIs('staf.*') ? 'bg-white/10 text-white border-l-2 border-[#D48D2A]' : 'text-slate-300 hover:bg-white/5 hover:text-white border-l-2 border-transparent' }}">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-4"/>
                        </svg>
                        <span>Karyawan</span>
                    </a>

                    <a href="{{ route('import.csv.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-r-md text-sm font-medium transition-colors {{ request()->routeIs('import.csv.*') ? 'bg-white/10 text-white border-l-2 border-[#D48D2A]' : 'text-slate-300 hover:bg-white/5 hover:text-white border-l-2 border-transparent' }}">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
                        </svg>
                        <span>Import CSV</span>
                    </a>
                </div>
            </div>
        </nav>

        {{-- Sidebar Footer (User Menu) --}}
        <div class="p-4 border-t border-white/10 shrink-0 space-y-3" aria-label="Menu pengguna">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ request()->user()->nama }}</p>
                <p class="text-xs text-slate-400 capitalize">{{ request()->user()->role }}</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('password.ganti') }}"
                   class="flex-1 min-h-[44px] sm:min-h-[34px] px-2.5 py-1.5 inline-flex items-center justify-center gap-1.5 text-xs font-medium rounded-control border transition-colors {{ request()->routeIs('password.ganti') ? 'bg-white/15 text-white border-gold-500' : 'text-slate-200 border-white/20 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <span>Ganti Password</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="m-0 shrink-0">
                    @csrf
                    <button type="submit" class="min-h-[44px] sm:min-h-[34px] px-3 py-1.5 text-xs font-medium text-slate-200 border border-white/20 rounded-control hover:bg-white/10 hover:text-white transition-colors cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="lg:pl-64 min-h-screen flex flex-col">
        {{-- Sticky Top Header Bar --}}
        <header class="sticky top-0 z-20 bg-white border-b border-[#DFE4EA]">
            <div class="px-4 sm:px-6 lg:px-8 min-h-16 py-3 flex flex-wrap items-center justify-between gap-3 max-w-7xl mx-auto">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="sidebarToggle" class="lg:hidden min-w-[44px] min-h-[44px] -ml-2 flex items-center justify-center rounded-control border border-[#DFE4EA] text-[#1E293B] hover:bg-[#F8FAFC]" aria-label="Buka menu" aria-controls="adminSidebar" aria-expanded="false">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>
                        </svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-lg sm:text-xl font-bold text-[#0F2137] tracking-tight truncate">@yield('title', 'PaketIN')</h1>
                        @hasSection('subtitle')
                            <p class="text-xs text-[#52606D] truncate">@yield('subtitle')</p>
                        @endif
                    </div>
                </div>

                @hasSection('actions')
                    <div class="flex items-center gap-2 shrink-0">
                        @yield('actions')
                    </div>
                @endif
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @if (session('sukses'))
                <x-toast variant="success" :message="session('sukses')" />
            @endif

            @if ($errors->any())
                <div class="mb-5 px-4 py-3 rounded-card bg-danger-bg border border-danger-text/20 text-danger-text text-sm" role="alert">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('isi')
        </main>
    </div>

    <x-confirm-dialog />

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggle');
            const closeBtn = document.getElementById('sidebarClose');
            const lgMedia = window.matchMedia('(min-width: 1024px)');

            function syncSidebarInert() {
                if (!sidebar || !backdrop) return;
                sidebar.inert = !lgMedia.matches && backdrop.classList.contains('hidden');
            }

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                syncSidebarInert();
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
                if (closeBtn) closeBtn.focus();
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                syncSidebarInert();
                if (toggleBtn) {
                    toggleBtn.setAttribute('aria-expanded', 'false');
                    toggleBtn.focus();
                }
            }

            syncSidebarInert();
            lgMedia.addEventListener('change', syncSidebarInert);

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !backdrop.classList.contains('hidden')) {
                    closeSidebar();
                }
            });
        });
    </script>
</body>
</html>
