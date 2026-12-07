@php($hasOverlayHero = request()->routeIs('home'))

<header @class([
    'inset-x-0 top-0 z-50 transition-colors duration-300',
    'absolute border-0 bg-transparent' => $hasOverlayHero,
    'fixed border-b border-outline-variant/40 bg-surface/95 shadow-[0_2px_16px_rgba(7,36,23,0.06)] backdrop-blur-xl' => ! $hasOverlayHero,
])>
    <div @class([
        'mx-auto flex h-16 max-w-7xl items-center justify-between gap-2 px-4 sm:h-20 sm:gap-3 sm:px-6 lg:px-8',
        'mx-3 mt-3 rounded-2xl border border-white/20 bg-primary/25 px-4 shadow-lg shadow-black/10 backdrop-blur-md sm:mx-6 lg:mx-auto lg:mt-0 lg:rounded-none lg:border-0 lg:bg-transparent lg:px-8 lg:shadow-none lg:backdrop-blur-none' => $hasOverlayHero,
    ])>
        <a class="flex shrink-0 items-center gap-1.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary sm:gap-2" href="{{ route('home') }}" aria-label="VILAGRO, kembali ke beranda">
            <img src="{{ asset('images/logo-symbol.png') }}" alt="" class="h-11 w-11 shrink-0 object-contain sm:h-12 sm:w-12">
            <span @class(['font-body-lg text-lg font-extrabold leading-none tracking-[-0.035em] sm:text-xl', 'text-white' => $hasOverlayHero, 'text-primary' => ! $hasOverlayHero])>VILAGRO</span>
        </a>

        <nav @class([
            'hidden items-center gap-2 rounded-full p-2 xl:flex',
            'bg-white shadow-sm shadow-primary/10' => ! $hasOverlayHero,
        ]) aria-label="Navigasi utama">
            <a @class(['rounded-full px-4 py-3 text-base font-semibold transition-all duration-200 active:scale-[0.97]', 'text-white hover:bg-white/15 focus-visible:bg-white/20' => $hasOverlayHero, 'text-primary hover:bg-primary/5 focus-visible:bg-primary/10' => ! $hasOverlayHero, 'bg-primary text-white shadow-sm' => request()->routeIs('scanner')]) href="{{ route('scanner') }}">Scan AI</a>
            <a @class(['rounded-full px-4 py-3 text-base font-semibold transition-all duration-200 active:scale-[0.97]', 'text-white hover:bg-white/15 focus-visible:bg-white/20' => $hasOverlayHero, 'text-primary hover:bg-primary/5 focus-visible:bg-primary/10' => ! $hasOverlayHero, 'bg-primary text-white shadow-sm' => request()->routeIs('farm-map')]) href="{{ route('farm-map') }}">Peta Kebun</a>
            <a @class(['rounded-full px-4 py-3 text-base font-semibold transition-all duration-200 active:scale-[0.97]', 'text-white hover:bg-white/15 focus-visible:bg-white/20' => $hasOverlayHero, 'text-primary hover:bg-primary/5 focus-visible:bg-primary/10' => ! $hasOverlayHero, 'bg-primary text-white shadow-sm' => request()->routeIs('encyclopedia')]) href="{{ route('encyclopedia') }}">Katalog Penyakit</a>
            <a @class(['rounded-full px-4 py-3 text-base font-semibold transition-all duration-200 active:scale-[0.97]', 'text-white hover:bg-white/15 focus-visible:bg-white/20' => $hasOverlayHero, 'text-primary hover:bg-primary/5 focus-visible:bg-primary/10' => ! $hasOverlayHero, 'bg-primary text-white shadow-sm' => request()->routeIs('guide')]) href="{{ route('guide') }}">Panduan Petani</a>
        </nav>

        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <a class="inline-flex min-h-9 shrink-0 items-center justify-center whitespace-nowrap rounded-full bg-primary px-3 py-2 text-sm font-semibold text-on-primary transition-all duration-200 hover:bg-primary-container active:scale-[0.97] sm:min-h-12 sm:px-4 sm:py-3 sm:text-base" href="{{ route('consultation') }}">
                Konsultasi
            </a>

            @auth
                <details class="relative hidden xl:block">
                    <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-outline-variant/70 bg-white text-primary transition duration-200 hover:bg-surface-container-low [&::-webkit-details-marker]:hidden" aria-label="Buka aktivitas">
                        <span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span>
                    </summary>
                    <div class="absolute right-0 top-full z-50 mt-3 w-64 rounded-2xl border border-outline-variant/50 bg-white p-3 shadow-xl">
                        <p class="px-3 pb-2 pt-1 text-xs font-bold uppercase tracking-wider text-outline">Aktivitas Anda</p>
                        <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary {{ request()->routeIs('notifications.*') ? 'bg-surface-container-low text-primary' : '' }}" href="{{ route('notifications.index') }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
                            Notifikasi
                        </a>
                        <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary {{ request()->routeIs('scan-history.*') ? 'bg-surface-container-low text-primary' : '' }}" href="{{ route('scan-history.index') }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">history</span>
                            Riwayat Scan
                        </a>
                    </div>
                </details>
            @endauth

            <details class="relative order-2 xl:hidden">
                <summary @class(['flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-xl border transition duration-200 [&::-webkit-details-marker]:hidden', 'border-white/25 bg-white/10 text-white hover:bg-white/20' => $hasOverlayHero, 'border-outline-variant/70 bg-white text-primary hover:bg-surface-container-low' => ! $hasOverlayHero]) aria-label="Buka navigasi">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
                    <span class="sr-only">Navigasi</span>
                </summary>
                <nav class="mobile-nav-panel flex flex-col gap-1 rounded-2xl border border-outline-variant/50 bg-white/95 p-2 shadow-xl backdrop-blur-xl" aria-label="Navigasi utama">
                    <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary {{ request()->routeIs('scanner') ? 'bg-surface-container-low text-primary' : '' }}" href="{{ route('scanner') }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">document_scanner</span>Scan AI
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary {{ request()->routeIs('farm-map') ? 'bg-surface-container-low text-primary' : '' }}" href="{{ route('farm-map') }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">map</span>Peta Kebun
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary {{ request()->routeIs('encyclopedia') ? 'bg-surface-container-low text-primary' : '' }}" href="{{ route('encyclopedia') }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu_book</span>Katalog Penyakit
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary {{ request()->routeIs('guide') ? 'bg-surface-container-low text-primary' : '' }}" href="{{ route('guide') }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>Panduan Petani
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary {{ request()->routeIs('consultation') ? 'bg-surface-container-low text-primary' : '' }}" href="{{ route('consultation') }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">support_agent</span>Konsultasi
                    </a>
                    @auth
                        <div class="mt-1 border-t border-outline-variant/50 px-3 pb-1 pt-3 text-xs font-bold uppercase tracking-wider text-outline">Aktivitas</div>
                        <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary {{ request()->routeIs('notifications.*') ? 'bg-surface-container-low text-primary' : '' }}" href="{{ route('notifications.index') }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>Notifikasi
                        </a>
                        <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary {{ request()->routeIs('scan-history.*') ? 'bg-surface-container-low text-primary' : '' }}" href="{{ route('scan-history.index') }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">history</span>Riwayat Scan
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="xl:hidden">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                                Keluar
                            </button>
                        </form>
                    @endauth
                </nav>
            </details>

            @guest
                <a class="hidden h-10 w-10 items-center justify-center rounded-full border border-outline-variant/70 bg-white text-primary transition duration-200 hover:bg-surface-container-low xl:flex" href="{{ route('notifications.index') }}" title="Masuk untuk melihat notifikasi" aria-label="Masuk untuk melihat notifikasi">
                    <span class="material-symbols-outlined text-[21px]" aria-hidden="true">notifications</span>
                </a>
            @else
                <form method="POST" action="{{ route('logout') }}" class="hidden xl:block">
                    @csrf
                    <button type="submit" @class(['flex h-10 w-10 items-center justify-center rounded-lg border transition', 'border-white/40 text-white hover:bg-white/15' => $hasOverlayHero, 'border-outline-variant/70 text-primary hover:bg-surface-container-low' => ! $hasOverlayHero]) title="Keluar" aria-label="Keluar">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                    </button>
                </form>
            @endguest
        </div>
    </div>
</header>