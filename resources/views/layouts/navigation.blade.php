<nav class="relative z-40 w-full">

    {{-- HEADER --}}
    <div class="relative overflow-visible bg-gradient-to-r from-blue-950 via-blue-900 to-blue-950 text-white shadow-md">

        {{-- Background Batik --}}
        <div class="pointer-events-none absolute inset-0 bg-repeat opacity-[0.3]"
            style="background-image: url('/images/batik.png'); background-size: 940px;">
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex min-h-[110px] items-center justify-between gap-4 py-5">

                {{-- LOGO & IDENTITY --}}
                <a href="#" class="flex min-w-0 items-center gap-3 sm:gap-4">

                    <div
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white/15 p-2 ring-1 ring-white/20 sm:h-16 sm:w-16">
                        <img src="/images/logo.png" alt="Logo LKP UNSADA" class="h-full w-full object-contain">
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-medium tracking-wide text-blue-100 sm:text-base">
                            Lembaga Kursus dan Pelatihan
                        </p>

                        <h1 class="mt-0.5 text-lg font-extrabold leading-tight tracking-wide sm:text-xl lg:text-2xl">
                            Universitas Darma Persada
                        </h1>
                    </div>
                </a>

                {{-- RIGHT ACTIONS --}}
                <div class="relative z-50 flex shrink-0 items-center gap-2 sm:gap-4">

                    {{-- NOTIFICATION --}}
                    <div x-data="{ open: false }" class="relative">

                        <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Notifikasi"
                            class="relative rounded-xl p-2.5 text-white transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">

                            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0" />
                            </svg>

                            <span
                                class="absolute right-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-blue-900">
                                40
                            </span>
                        </button>

                        {{-- NOTIFICATION DROPDOWN --}}
                        <div x-show="open" x-cloak @click.outside="open = false" @keydown.escape.window="open = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="translate-y-2 opacity-0"
                            x-transition:enter-end="translate-y-0 opacity-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="translate-y-0 opacity-100"
                            x-transition:leave-end="translate-y-2 opacity-0"
                            class="absolute right-0 z-[100] mt-3 w-72 overflow-hidden rounded-xl border border-gray-100 bg-white text-gray-700 shadow-xl sm:w-80">

                            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                                <h3 class="text-sm font-bold text-gray-800">
                                    Notifikasi
                                </h3>

                                <span class="rounded-full bg-blue-50 px-2 py-1 text-[10px] font-semibold text-blue-700">
                                    Terbaru
                                </span>
                            </div>

                            <div class="max-h-64 overflow-y-auto">

                                <a href="#" class="block border-b border-gray-50 px-4 py-3 transition hover:bg-gray-50">
                                    <p class="text-sm font-medium">
                                        🔔 Data peserta baru ditambahkan
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        2 menit lalu
                                    </p>
                                </a>

                                <a href="#" class="block border-b border-gray-50 px-4 py-3 transition hover:bg-gray-50">
                                    <p class="text-sm font-medium">
                                        📄 Laporan berhasil dibuat
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        10 menit lalu
                                    </p>
                                </a>

                                <a href="#" class="block px-4 py-3 transition hover:bg-gray-50">
                                    <p class="text-sm font-medium">
                                        ⚠️ Validasi data diperlukan
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        1 jam lalu
                                    </p>
                                </a>

                            </div>

                            <div class="border-t border-gray-100 px-4 py-3 text-center">
                                <a href="#"
                                    class="text-sm font-semibold text-blue-700 transition hover:text-orange-600">
                                    Lihat Semua
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- USER PROFILE --}}
                    <div x-data="{ open: false }" class="relative">

                        <button type="button" @click="open = !open" :aria-expanded="open"
                            class="flex items-center gap-2 rounded-xl p-1.5 transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">

                            <div class="hidden text-right sm:block">
                                <p class="max-w-[150px] truncate text-sm font-bold">
                                    Administrator
                                </p>

                                <p class="text-xs text-blue-100">
                                    Admin LKP
                                </p>
                            </div>

                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-full bg-white/20 ring-1 ring-white/30">
                                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z" />
                                </svg>
                            </div>

                            <svg class="hidden h-4 w-4 text-blue-100 sm:block" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        {{-- PROFILE DROPDOWN --}}
                        <div x-show="open" x-cloak @click.outside="open = false" @keydown.escape.window="open = false"
                            x-transition
                            class="absolute right-0 z-[100] mt-3 w-48 overflow-hidden rounded-xl border border-gray-100 bg-white py-1 text-gray-700 shadow-xl">

                            <a href="#" class="block px-4 py-3 text-sm transition hover:bg-gray-50">
                                <span class="mr-2">👤</span>
                                Profile
                            </a>

                            <a href="#" class="block px-4 py-3 text-sm transition hover:bg-gray-50">
                                <span class="mr-2">⚙️</span>
                                Pengaturan Akun
                            </a>

                            <div class="border-t border-gray-100"></div>

                            <a href="#" class="block px-4 py-3 text-sm text-red-600 transition hover:bg-red-50">
                                <span class="mr-2">↪</span>
                                Logout
                            </a>
                        </div>
                    </div>

                    {{-- MOBILE MENU BUTTON --}}
                    <button type="button" @click="$dispatch('toggle-mobile-menu')" aria-label="Buka menu navigasi"
                        class="rounded-xl p-2.5 transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white lg:hidden">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                </div>
            </div>
        </div>
    </div>


    {{-- DESKTOP NAVIGATION --}}
    <div class="relative z-40 hidden border-b border-gray-200 bg-white lg:block">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


            <div class="flex items-center gap-0">

                {{-- DASHBOARD --}}
                <a href="#"
                    class="relative flex items-center px-3 py-4 text-sm font-semibold whitespace-nowrap text-orange-600">

                    Dashboard

                    <span class="absolute bottom-0 left-3 right-3 h-[3px] rounded-t-sm bg-orange-600"></span>
                </a>


                {{-- MASTER DATA --}}
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false"
                    @keydown.escape="open = false" class="relative">

                    <button type="button" @click="open = !open" :aria-expanded="open"
                        class="flex items-center gap-1.5 px-3 py-4 text-sm font-semibold whitespace-nowrap text-slate-700 hover:text-orange-600"
                        :class="open ? 'text-orange-600' : ''">

                        Master Data

                        <svg class="h-3 w-3 text-slate-500 transition-transform duration-150"
                            :class="open ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                        class="absolute left-0 top-full z-50 w-60 border border-slate-200 bg-white py-1 shadow-lg">

                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">
                            Data Peserta
                        </a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">
                            Data Instruktur
                        </a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">
                            Data User
                        </a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">
                            Kategori Program
                        </a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">
                            Periode / Siklus
                        </a>
                    </div>
                </div>


                {{-- AKADEMIK --}}
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false"
                    @keydown.escape="open = false" class="relative">

                    <button type="button" @click="open = !open" :aria-expanded="open"
                        class="flex items-center gap-1.5 px-3 py-4 text-sm font-semibold whitespace-nowrap text-slate-700 hover:text-orange-600"
                        :class="open ? 'text-orange-600' : ''">

                        Akademik

                        <svg class="h-3 w-3 text-slate-500 transition-transform duration-150"
                            :class="open ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                        class="absolute left-0 top-full z-50 w-60 border border-slate-200 bg-white py-1 shadow-lg">

                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Program
                            per Periode</a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Pendaftaran
                            Peserta</a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Data
                            Kelas</a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Jadwal
                            Kelas</a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Pengajar
                            per Program</a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Kehadiran</a>
                    </div>
                </div>


                {{-- EVALUASI --}}
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false"
                    @keydown.escape="open = false" class="relative">

                    <button type="button" @click="open = !open" :aria-expanded="open"
                        class="flex items-center gap-1.5 px-3 py-4 text-sm font-semibold whitespace-nowrap text-slate-700 hover:text-orange-600"
                        :class="open ? 'text-orange-600' : ''">

                        Evaluasi

                        <svg class="h-3 w-3 text-slate-500 transition-transform duration-150"
                            :class="open ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                        class="absolute left-0 top-full z-50 w-52 border border-slate-200 bg-white py-1 shadow-lg">

                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Data
                            Tes</a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Nilai
                            Tes</a>
                    </div>
                </div>


                {{-- LAPORAN --}}
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false"
                    @keydown.escape="open = false" class="relative">

                    <button type="button" @click="open = !open" :aria-expanded="open"
                        class="flex items-center gap-1.5 px-3 py-4 text-sm font-semibold whitespace-nowrap text-slate-700 hover:text-orange-600"
                        :class="open ? 'text-orange-600' : ''">

                        Laporan

                        <svg class="h-3 w-3 text-slate-500 transition-transform duration-150"
                            :class="open ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                        class="absolute left-0 top-full z-50 w-56 border border-slate-200 bg-white py-1 shadow-lg">

                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Laporan
                            Peserta</a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Laporan
                            Kehadiran</a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Laporan
                            Hasil Tes</a>
                    </div>
                </div>


                {{-- PENGATURAN --}}
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false"
                    @keydown.escape="open = false" class="relative">

                    <button type="button" @click="open = !open" :aria-expanded="open"
                        class="flex items-center gap-1.5 px-3 py-4 text-sm font-semibold whitespace-nowrap text-slate-700 hover:text-orange-600"
                        :class="open ? 'text-orange-600' : ''">

                        Pengaturan

                        <svg class="h-3 w-3 text-slate-500 transition-transform duration-150"
                            :class="open ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                        class="absolute right-0 top-full z-50 w-56 border border-slate-200 bg-white py-1 shadow-lg">

                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Manajemen
                            Pengguna</a>
                        <a href="#"
                            class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-orange-600">Role
                            & Permission</a>
                    </div>
                </div>

            </div>


        </div>
    </div>


    {{-- MOBILE NAVIGATION --}}
    <div x-data="{ open: false }" @toggle-mobile-menu.window="open = !open" class="relative z-40 lg:hidden">

        <div x-show="open" x-cloak x-transition @click.outside="open = false"
            class="border-b border-gray-200 bg-white shadow-lg">

            <div class="mx-auto max-w-7xl space-y-1 px-4 py-4">

                {{-- DASHBOARD --}}
                <a href="#" class="mobile-nav-link mobile-nav-active">
                    Dashboard
                </a>

                {{-- MASTER DATA --}}
                <div x-data="{ submenu: false }">

                    <button type="button" @click="submenu = !submenu" class="mobile-nav-button">

                        <span>Master Data</span>

                        <svg class="nav-chevron" :class="submenu ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="submenu" x-collapse class="mobile-submenu">
                        <a href="#" class="mobile-submenu-link">Data Peserta</a>
                        <a href="#" class="mobile-submenu-link">Data Instruktur</a>
                        <a href="#" class="mobile-submenu-link">Data User</a>
                        <a href="#" class="mobile-submenu-link">Kategori Program</a>
                        <a href="#" class="mobile-submenu-link">Periode / Siklus</a>
                    </div>
                </div>

                {{-- AKADEMIK --}}
                <div x-data="{ submenu: false }">

                    <button type="button" @click="submenu = !submenu" class="mobile-nav-button">

                        <span>Akademik</span>

                        <svg class="nav-chevron" :class="submenu ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="submenu" x-collapse class="mobile-submenu">
                        <a href="#" class="mobile-submenu-link">Program per Periode</a>
                        <a href="#" class="mobile-submenu-link">Pendaftaran Peserta</a>
                        <a href="#" class="mobile-submenu-link">Data Kelas</a>
                        <a href="#" class="mobile-submenu-link">Jadwal Kelas</a>
                        <a href="#" class="mobile-submenu-link">Pengajar per Program</a>
                        <a href="#" class="mobile-submenu-link">Kehadiran</a>
                    </div>
                </div>

                {{-- EVALUASI --}}
                <div x-data="{ submenu: false }">

                    <button type="button" @click="submenu = !submenu" class="mobile-nav-button">

                        <span>Evaluasi</span>

                        <svg class="nav-chevron" :class="submenu ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="submenu" x-collapse class="mobile-submenu">
                        <a href="#" class="mobile-submenu-link">Data Tes</a>
                        <a href="#" class="mobile-submenu-link">Nilai Tes</a>
                    </div>
                </div>

                {{-- LAPORAN --}}
                <div x-data="{ submenu: false }">

                    <button type="button" @click="submenu = !submenu" class="mobile-nav-button">

                        <span>Laporan</span>

                        <svg class="nav-chevron" :class="submenu ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="submenu" x-collapse class="mobile-submenu">
                        <a href="#" class="mobile-submenu-link">Laporan Peserta</a>
                        <a href="#" class="mobile-submenu-link">Laporan Kehadiran</a>
                        <a href="#" class="mobile-submenu-link">Laporan Hasil Tes</a>
                    </div>
                </div>

                {{-- PENGATURAN --}}
                <div x-data="{ submenu: false }">

                    <button type="button" @click="submenu = !submenu" class="mobile-nav-button">

                        <span>Pengaturan</span>

                        <svg class="nav-chevron" :class="submenu ? 'rotate-180' : ''" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="submenu" x-collapse class="mobile-submenu">
                        <a href="#" class="mobile-submenu-link">Manajemen Pengguna</a>
                        <a href="#" class="mobile-submenu-link">Role & Permission</a>
                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- NAVIGATION STYLES --}}
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* DESKTOP MENU */
        .nav-main-item {
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 19px 18px;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .nav-main-item:hover,
        .nav-main-open {
            color: #ea580c;
        }

        .nav-active {
            color: #ea580c !important;
        }

        .nav-active-line {
            position: absolute;
            right: 18px;
            bottom: 0;
            left: 18px;
            height: 3px;
            border-radius: 4px 4px 0 0;
            background: #ea580c;
        }

        .nav-chevron {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
            color: #94a3b8;
            transition: transform .2s ease;
        }

        .nav-dropdown {
            position: relative;
        }

        /* DESKTOP DROPDOWN */
        .nav-dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 100;
            overflow: hidden;
            padding: 6px;
            border: 1px solid #e5e7eb;
            border-radius: 0 0 12px 12px;
            background: #fff;
            box-shadow: 0 12px 25px rgba(15, 23, 42, .12);
        }

        .nav-dropdown-link {
            display: block;
            padding: 11px 14px;
            border-radius: 7px;
            color: #475569;
            font-size: 14px;
            font-weight: 500;
            transition: all .2s ease;
        }

        .nav-dropdown-link:hover {
            padding-left: 18px;
            color: #ea580c;
            background: #fff7ed;
        }

        .nav-dropdown-active {
            color: #c2410c;
            background: #fff7ed;
            font-weight: 700;
        }

        /* MOBILE MENU */
        .mobile-nav-link,
        .mobile-nav-button {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            padding: 13px 15px;
            border-radius: 8px;
            color: #475569;
            font-size: 15px;
            font-weight: 600;
            text-align: left;
            transition: all .2s ease;
        }

        .mobile-nav-link:hover,
        .mobile-nav-button:hover {
            color: #ea580c;
            background: #fff7ed;
        }

        .mobile-nav-active {
            color: #c2410c !important;
            background: #fff7ed !important;
            font-weight: 700;
        }

        .mobile-submenu {
            margin: 4px 0 8px 14px;
            padding: 5px 0 5px 12px;
            border-left: 2px solid #fed7aa;
        }

        .mobile-submenu-link {
            display: block;
            padding: 10px 13px;
            border-radius: 6px;
            color: #64748b;
            font-size: 14px;
            transition: all .2s ease;
        }

        .mobile-submenu-link:hover {
            color: #ea580c;
            background: #fff7ed;
        }

        .mobile-submenu-active {
            color: #c2410c;
            background: #fff7ed;
            font-weight: 700;
        }

        /* ACCESSIBILITY */
        nav button:focus-visible,
        nav a:focus-visible {
            outline: 2px solid #ea580c;
            outline-offset: 3px;
        }

        /* REDUCED MOTION */
        @media (prefers-reduced-motion: reduce) {

            .nav-main-item,
            .nav-dropdown-link,
            .nav-chevron,
            .mobile-nav-link,
            .mobile-nav-button,
            .mobile-submenu-link {
                transition: none !important;
            }
        }
    </style>

</nav>