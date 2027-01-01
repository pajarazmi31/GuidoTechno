<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Guido Techno</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .blue-active-nav {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        }

        /* ==================== ANIMASI ADMIN ==================== */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes blobDrift {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(16px, -14px) scale(1.08);
            }
        }

        .admin-fade-up {
            opacity: 0;
            animation: fadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .delay-100 { animation-delay: 80ms; }
        .delay-200 { animation-delay: 160ms; }
        .delay-300 { animation-delay: 240ms; }
        .delay-400 { animation-delay: 320ms; }

        .admin-card-hover {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.25s ease;
        }

        .admin-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(37, 99, 235, 0.14);
            border-color: #93c5fd;
        }

        .animate-blob {
            animation: blobDrift 9s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-[#f4f8ff] text-slate-900 font-sans antialiased" x-data="{ sidebarOpen: false, logoutModal: false }">

    <div class="min-h-screen flex">

        <!-- Overlay Mobile Sidebar -->
        <div
            x-show="sidebarOpen"
            x-transition.opacity
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 lg:hidden"></div>

        <!-- SIDEBAR -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 bg-white border-r border-blue-100 flex flex-col justify-between transition-transform duration-300 ease-out lg:translate-x-0 shrink-0">

            <div>
                <!-- Brand Logo -->
                <div class="h-20 px-6 flex items-center justify-between border-b border-blue-50">
                    <a href="/admin/dashboard" class="flex items-center gap-2.5 transition-transform duration-200 hover:scale-[1.03]">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="Guido Techno" class="h-8 w-auto">
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-blue-50 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Menu Navigasi -->
                <nav class="p-4 space-y-1.5">
                    <p class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Menu Utama</p>

                    <a href="/admin/dashboard"
                        class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 active:scale-[0.98] {{ request()->is('admin/dashboard') ? 'blue-active-nav text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-[#eaf4ff] hover:text-blue-700 hover:translate-x-1' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 transition-transform duration-200 group-hover:scale-110"></i>
                        Dashboard
                    </a>

                    <a href="/admin/karya"
                        class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 active:scale-[0.98] {{ request()->is('admin/karya*') ? 'blue-active-nav text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-[#eaf4ff] hover:text-blue-700 hover:translate-x-1' }}">
                        <i data-lucide="layers" class="w-4 h-4 transition-transform duration-200 group-hover:scale-110"></i>
                        Kelola Karya
                    </a>

                    <a href="/admin/konten"
                        class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 active:scale-[0.98] {{ request()->is('admin/konten*') ? 'blue-active-nav text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-[#eaf4ff] hover:text-blue-700 hover:translate-x-1' }}">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 transition-transform duration-200 group-hover:scale-110"></i>
                        Kelola Konten
                    </a>

                    <p class="px-3 pt-5 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Tautan</p>

                    <a href="/" target="_blank"
                        class="group flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:bg-[#eaf4ff] hover:text-blue-700 hover:translate-x-1 transition-all duration-200">
                        <span class="flex items-center gap-3">
                            <i data-lucide="globe" class="w-4 h-4 transition-transform duration-200 group-hover:rotate-12"></i>
                            Lihat Website
                        </span>
                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 opacity-60 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
                    </a>
                </nav>
            </div>

            <!-- Tombol Logout -->
            <div class="p-4 border-t border-blue-50">
                <button
                    @click="logoutModal = true"
                    class="group w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50 active:scale-[0.98] transition-all duration-200">
                    <i data-lucide="log-out" class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-0.5"></i>
                    Logout
                </button>
            </div>
        </aside>

        <!-- MAIN CONTENT WRAPPER -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- TOPBAR -->
            <header class="sticky top-0 z-30 h-20 bg-white/80 backdrop-blur-md border-b border-blue-100/80 px-4 sm:px-8 flex items-center justify-between">
                <div class="flex items-center gap-3 admin-fade-up">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl bg-[#eaf4ff] text-blue-700 active:scale-95 transition">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-[11px] text-slate-500 hidden sm:block">@yield('page-subtitle', 'Panel Pengelola Guido Techno')</p>
                    </div>
                </div>

                <!-- Profil Admin -->
                <div class="flex items-center gap-3 admin-fade-up delay-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-[#dceeff] border border-[#a8d4ff] text-blue-700 font-bold text-xs flex items-center justify-center uppercase transition-transform duration-200 hover:scale-105 cursor-default">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- MODAL KONFIRMASI LOGOUT -->
    <div
        x-show="logoutModal"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs">
        <div
            @click.away="logoutModal = false"
            x-show="logoutModal"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-3xl p-6 sm:p-7 max-w-sm w-full shadow-2xl border border-blue-100 text-center">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="log-out" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Keluar dari Admin?</h3>
            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                Anda akan keluar dari sesi saat ini dan diarahkan kembali ke halaman login.
            </p>
            <div class="mt-6 flex items-center gap-3">
                <button @click="logoutModal = false" class="flex-1 py-2.5 rounded-full border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 active:scale-[0.98] transition">
                    Batal
                </button>
                <form action="{{ route('logout') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold active:scale-[0.98] transition">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>