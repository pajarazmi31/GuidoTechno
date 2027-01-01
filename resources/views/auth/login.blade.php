<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Guido Techno</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script type="module" src="https://cdn.spline.design/@splinetool/viewer@2.0.259/build/spline-viewer.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .hero-bg {
            background:
                radial-gradient(circle at 15% 20%, rgba(56, 152, 255, 0.35), transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(99, 179, 255, 0.3), transparent 45%),
                linear-gradient(160deg, #dceeff 0%, #c4e2ff 45%, #eaf4ff 80%, #ffffff 100%);
        }

        .blue-card-bg {
            background:
                radial-gradient(circle at 85% 15%, rgba(168, 212, 255, 0.55), transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(30, 64, 175, 0.65), transparent 55%),
                linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #60a5fa 100%);
        }

        spline-viewer {
            width: 100%;
            height: 100%;
            display: block;
        }

        /* ==================== ANIMASI LOGIN ==================== */
        @keyframes cardPop {
            from {
                opacity: 0;
                transform: scale(0.96) translateY(16px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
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
                transform: translate(22px, -18px) scale(1.08);
            }
        }

        .login-card-enter {
            animation: cardPop 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .fade-up {
            opacity: 0;
            animation: fadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .delay-100 { animation-delay: 120ms; }
        .delay-200 { animation-delay: 220ms; }
        .delay-300 { animation-delay: 320ms; }
        .delay-400 { animation-delay: 420ms; }

        .animate-blob {
            animation: blobDrift 10s ease-in-out infinite;
        }
    </style>
</head>

<body class="hero-bg min-h-screen antialiased text-slate-900 flex items-center justify-center p-4 sm:p-6 relative overflow-hidden">

    <!-- Ambient Blob Bergerak Halus di Background -->
    <div class="animate-blob pointer-events-none fixed -top-24 -left-24 w-80 h-80 rounded-full bg-blue-300/35 blur-3xl"></div>
    <div class="animate-blob pointer-events-none fixed -bottom-24 -right-24 w-96 h-96 rounded-full bg-sky-300/35 blur-3xl" style="animation-delay: -5s;"></div>

    <!-- Container Utama -->
    <div class="login-card-enter relative z-10 w-full max-w-5xl bg-white rounded-[2rem] shadow-2xl shadow-blue-900/15 border border-blue-100/80 p-3 sm:p-4 grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-6">

        <!-- KIRI: Panel Karakter 3D Spline (Rounded Inset) -->
        <div class="hidden md:flex md:col-span-6 blue-card-bg rounded-[1.5rem] relative overflow-hidden min-h-[540px] flex-col justify-between p-7 text-white">

            <!-- Karakter 3D Spline sebagai Background/Visual Utama -->
            <div class="absolute inset-0 z-0 overflow-hidden flex items-center justify-center">
                <spline-viewer
                    url="https://prod.spline.design/QrCwJJwZQcOJ9BNL/scene.splinecode"
                    class="w-full h-full scale-[1.2] translate-y-25 -translate-x-5">
                </spline-viewer>
            </div>

            <!-- Overlay Gradient Halus di Bawah agar teks tetap terbaca jelas -->
            <div class="absolute inset-x-0 bottom-0 h-44 bg-gradient-to-t from-slate-950/75 via-slate-950/30 to-transparent z-10 pointer-events-none"></div>

            <!-- Logo Pojok Kiri Atas -->
            <div class="fade-up delay-200 relative z-20 pointer-events-auto w-fit">
                <a href="/" class="inline-flex items-center gap-2.5 bg-white/95 backdrop-blur-sm px-3.5 py-2 rounded-xl shadow-md transition-transform duration-200 hover:scale-105">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Guido Techno" class="h-7 w-auto">
                </a>
            </div>

            <!-- Teks Pojok Kiri Bawah -->
            <div class="fade-up delay-300 relative z-20 pointer-events-none">
                <p class="text-xs font-medium text-blue-100/90 mb-1.5">Guido Techno Workspace</p>
            </div>
        </div>

        <!-- KANAN: Form Login -->
        <div class="md:col-span-6 px-4 py-6 sm:px-8 lg:px-10 flex flex-col justify-center"
            x-data="{ showPassword: false, loading: false }">

            <!-- Logo Mobile -->
            <div class="md:hidden mb-6 fade-up delay-100">
                <a href="/" class="inline-flex items-center">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Guido Techno" class="h-9 w-auto">
                </a>
            </div>

            <!-- Header Form -->
            <div class="fade-up delay-100">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Masuk ke Admin</h2>
                <p class="mt-2 text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Kelola seluruh isi halaman utama, informasi layanan, FAQ, serta karya portofolio Guido Techno dalam satu tempat.
                </p>
            </div>

            <!-- Alert Error -->
            @if ($errors->any())
                <div class="fade-up mt-5 flex items-start gap-2.5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('login.post') }}" method="POST" @submit="loading = true" class="mt-7 space-y-4">
                @csrf

                <!-- Email -->
                <div class="fade-up delay-200">
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Admin</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="admin@guidotechno.com"
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>
                </div>

                <!-- Password -->
                <div class="fade-up delay-300">
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            placeholder="••••••••"
                            class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-600 transition"
                            aria-label="Lihat password">
                            <i data-lucide="eye" x-show="!showPassword" class="w-4 h-4"></i>
                            <i data-lucide="eye-off" x-show="showPassword" class="w-4 h-4" style="display: none;"></i>
                        </button>
                    </div>
                </div>

                <div class="fade-up delay-300 flex items-center justify-end text-xs pt-0.5">
                    <a href="/" class="group font-semibold text-blue-500 hover:text-blue-700 transition inline-flex items-center gap-1">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:-translate-x-0.5"></i>
                        Ke Beranda
                    </a>
                </div>

                <!-- Tombol Submit -->
                <button
                    type="submit"
                    :disabled="loading"
                    style="background: radial-gradient(circle at 85% 20%, rgba(168, 212, 255, 0.5), transparent 45%), linear-gradient(135deg, #2563eb 0%, #3b82f6 55%, #60a5fa 100%);"
                    class="fade-up delay-400 group w-full mt-2 inline-flex items-center justify-center gap-2 text-white text-sm font-semibold px-6 py-3 rounded-xl shadow-lg shadow-blue-500/25 hover:opacity-95 hover:-translate-y-0.5 active:scale-[0.98] transition-all duration-200 disabled:opacity-70">
                    <span x-show="!loading" class="inline-flex items-center gap-2">
                        Masuk ke Dashboard
                        <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1"></i>
                    </span>
                    <span x-show="loading" style="display: none;">Memproses...</span>
                </button>
            </form>

            <!-- Footer kecil -->
            <p class="fade-up delay-400 mt-8 text-center text-[11px] text-slate-400">
                &copy; {{ date('Y') }} Guido Techno. Seluruh hak cipta dilindungi.
            </p>
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>