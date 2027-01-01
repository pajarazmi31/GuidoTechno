<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- SEO Utama -->
  <title>Guido Techno | Jasa Pembuatan Website dan Solusi Digital</title>

  <meta name="description"
    content="Guido Techno menyediakan jasa pembuatan website, pengembangan software, konsultasi IT, layanan pembayaran listrik, dan penyediaan ATK untuk bisnis dan instansi di Indonesia.">

  <meta name="robots" content="index, follow">
  <meta name="author" content="Guido Techno">
  <meta name="language" content="id">

  <link rel="canonical" href="https://guidotechno.id/">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/images/favicon.png') }}">

  <!-- Open Graph / Facebook / WhatsApp -->
  <meta property="og:type" content="website">
  <meta property="og:title"
    content="Guido Techno | Jasa Pembuatan Website dan Solusi Digital">
  <meta property="og:description"
    content="Mitra teknologi terpercaya untuk pengembangan website, software, konsultasi IT, dan kebutuhan bisnis Anda.">
  <meta property="og:url" content="https://guidotechno.id/">
  <meta property="og:site_name" content="Guido Techno">
  <meta property="og:locale" content="id_ID">
  <meta property="og:image"
    content="{{ asset('assets/images/logo.png') }}">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title"
    content="Guido Techno | Solusi Digital">
  <meta name="twitter:description"
    content="Menghadirkan inovasi digital dan membangun solusi masa depan.">
  <meta name="twitter:image"
    content="{{ asset('assets/images/logo.png') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Vite -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <!-- Alpine.js -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Model Viewer 3D -->
  <script type="module"
    src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.4.0/model-viewer.min.js">
  </script>

  <!-- JSON-LD Structured Data -->
  <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Organization",
      "name": "Guido Techno",
      "url": "https://guidotechno.id/",
      "logo": "https://guidotechno.id/assets/images/logo.png",
      "description": "Guido Techno menyediakan layanan pengembangan website, software, konsultasi IT, pembayaran listrik, dan penyediaan ATK."
    }
  </script>

  <style>
    [x-cloak] {
      display: none !important;
    }

    .hero-bg {
      background:
        radial-gradient(circle at 20% 25%, rgba(56, 152, 255, 0.45), transparent 45%),
        radial-gradient(circle at 80% 35%, rgba(99, 179, 255, 0.4), transparent 45%),
        linear-gradient(180deg, #dceeff 0%, #c4e2ff 45%, #eaf4ff 78%, #ffffff 100%);
    }

    .cta-bg {
      background:
        radial-gradient(circle at 15% 50%, rgba(125, 195, 255, 0.65), transparent 45%),
        radial-gradient(circle at 85% 50%, rgba(79, 160, 255, 0.65), transparent 45%),
        linear-gradient(180deg, #e5f2ff 0%, #a8d4ff 60%, #75b8ff 100%);
    }

    .soft-blue-bg {
      background:
        radial-gradient(circle at 10% 20%, rgba(125, 195, 255, 0.25), transparent 40%),
        radial-gradient(circle at 90% 80%, rgba(56, 152, 255, 0.2), transparent 40%),
        linear-gradient(180deg, #ffffff 0%, #f0f7ff 50%, #ffffff 100%);
    }

    .blue-panel-bg {
      background:
        radial-gradient(circle at 20% 20%, rgba(168, 212, 255, 0.6), transparent 50%),
        linear-gradient(160deg, #eaf4ff 0%, #c4e2ff 55%, #93c9ff 100%);
    }

    .blue-card-bg {
      background:
        radial-gradient(circle at 85% 15%, rgba(168, 212, 255, 0.55), transparent 45%),
        linear-gradient(135deg, #2563eb 0%, #3b82f6 55%, #60a5fa 100%);
    }

    /* ==================== ANIMASI STATIS (DIAM DI TEMPAT TAPI BERGERAK) ==================== */
    @keyframes floatY {

      0%,
      100% {
        transform: translateY(0px);
      }

      50% {
        transform: translateY(-10px);
      }
    }

    @keyframes floatYSlow {

      0%,
      100% {
        transform: translateY(0px);
      }

      50% {
        transform: translateY(-6px);
      }
    }

    @keyframes blobDrift {

      0%,
      100% {
        transform: translate(0, 0) scale(1);
      }

      33% {
        transform: translate(20px, -18px) scale(1.06);
      }

      66% {
        transform: translate(-16px, 14px) scale(0.96);
      }
    }

    @keyframes spinSlow {
      from {
        transform: rotate(0deg);
      }

      to {
        transform: rotate(360deg);
      }
    }

    @keyframes pulseSoft {

      0%,
      100% {
        transform: scale(1);
        opacity: 0.9;
      }

      50% {
        transform: scale(1.08);
        opacity: 1;
      }
    }

    .animate-float {
      animation: floatY 4.5s ease-in-out infinite;
    }

    .animate-float-slow {
      animation: floatYSlow 6s ease-in-out infinite;
    }

    .animate-blob {
      animation: blobDrift 10s ease-in-out infinite;
    }

    .animate-spin-slow {
      animation: spinSlow 28s linear infinite;
    }

    .animate-pulse-soft {
      animation: pulseSoft 3s ease-in-out infinite;
    }

    /* ==================== ANIMASI INTERAKTIF SAAT SCROLL ==================== */
    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
      will-change: opacity, transform;
    }

    .reveal-left {
      opacity: 0;
      transform: translateX(-32px);
      transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
      will-change: opacity, transform;
    }

    .reveal-right {
      opacity: 0;
      transform: translateX(32px);
      transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
      will-change: opacity, transform;
    }

    .reveal-scale {
      opacity: 0;
      transform: scale(0.95);
      transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
      will-change: opacity, transform;
    }

    .reveal.is-visible,
    .reveal-left.is-visible,
    .reveal-right.is-visible,
    .reveal-scale.is-visible {
      opacity: 1;
      transform: translate(0, 0) scale(1);
    }

    .delay-100 {
      transition-delay: 100ms;
    }

    .delay-200 {
      transition-delay: 200ms;
    }

    .delay-300 {
      transition-delay: 300ms;
    }
  </style>
</head>

<body class="bg-white text-slate-900 font-sans antialiased overflow-x-hidden">

  <!-- ==================== NAVBAR FIXED (IKUT SAAT DI-SCROLL) ==================== -->
  <header
    x-data="{ open: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 24; window.addEventListener('scroll', () => { scrolled = window.scrollY > 24 })"
    :class="scrolled ? 'bg-white/80 backdrop-blur-md border-b border-blue-100/80 shadow-sm' : 'bg-transparent'"
    class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 h-20 flex items-center justify-between">
      <!-- Logo -->
      <a href="#home">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Perusahaan" class="h-10 w-auto">
      </a>

      <!-- Desktop Menu -->
      <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-700">
        <a href="#home" class="hover:text-blue-600 transition">Beranda</a>
        <a href="#profile" class="hover:text-blue-600 transition">Profile</a>
        <a href="#layanan" class="hover:text-blue-600 transition">Layanan</a>
        <a href="#karya" class="hover:text-blue-600 transition">Karya</a>
        <a href="#faq" class="hover:text-blue-600 transition">FAQ</a>
        <a href="#contact" class="hover:text-blue-600 transition">Contact</a>
        <a href="https://magang.guidotechno.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-blue-600 hover:text-blue-700 transition">
          Magang
          <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
        </a>
      </nav>

      <!-- Desktop CTA -->
      <div class="hidden md:flex items-center gap-2.5">
        <a href="{{ $contents['hero_cta_link'] ?? '#contact' }}" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
          {{ $contents['hero_cta_text'] ?? 'Konsultasi Gratis' }}
        </a>
        @auth
        <a href="/admin/dashboard" title="Dashboard Admin" aria-label="Dashboard Admin" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-blue-600 hover:bg-blue-700 text-white border border-blue-600 transition shadow-sm">
          <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
        </a>
        @else
        <a href="{{ url('/login') }}" title="Login Admin" aria-label="Login Admin" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/90 hover:bg-blue-600 text-slate-700 hover:text-white border border-blue-100 hover:border-blue-600 transition shadow-sm">
          <i data-lucide="log-in" class="w-4 h-4"></i>
        </a>
        @endauth
      </div>

      <!-- Mobile Hamburger -->
      <button @click="open = !open" class="md:hidden p-2 rounded-lg text-slate-800 hover:bg-white/60 transition" aria-label="Toggle Menu">
        <i data-lucide="menu" x-show="!open" class="w-6 h-6"></i>
        <i data-lucide="x" x-show="open" x-cloak class="w-6 h-6"></i>
      </button>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="open" x-transition x-cloak class="md:hidden bg-white/95 backdrop-blur-md border-b border-blue-100 px-5 py-4 space-y-3 shadow-lg">
      <a @click="open = false" href="#home" class="block text-sm font-medium text-slate-700 py-1">Beranda</a>
      <a @click="open = false" href="#profile" class="block text-sm font-medium text-slate-700 py-1">Profile</a>
      <a @click="open = false" href="#layanan" class="block text-sm font-medium text-slate-700 py-1">Layanan</a>
      <a @click="open = false" href="#karya" class="block text-sm font-medium text-slate-700 py-1">Karya</a>
      <a @click="open = false" href="#faq" class="block text-sm font-medium text-slate-700 py-1">FAQ</a>
      <a @click="open = false" href="#contact" class="block text-sm font-medium text-slate-700 py-1">Contact</a>
      <a @click="open = false" href="https://magang.guidotechno.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-700 py-1">
        Magang
        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
      </a>
      <div class="flex items-center gap-2 pt-1">
        <a @click="open = false" href="{{ $contents['hero_cta_link'] ?? '#contact' }}" class="flex-1 inline-flex justify-center items-center gap-2 bg-slate-900 text-white text-sm font-semibold px-5 py-2.5 rounded-full">
          {{ $contents['hero_cta_text'] ?? 'Konsultasi Gratis' }}
        </a>
        <a @click="open = false" href="{{ url('/login') }}" title="Login Admin" aria-label="Login Admin" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-50 hover:bg-blue-600 text-slate-700 hover:text-white border border-blue-100 transition shrink-0">
          <i data-lucide="log-in" class="w-4 h-4"></i>
        </a>
      </div>
    </div>
  </header>

  <!-- ==================== BERANDA: HERO ==================== -->
  <div class="hero-bg relative overflow-hidden pt-20">
    <!-- Ambient Blob Bergerak Halus di Belakang -->
    <div class="animate-blob pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-blue-300/35 blur-3xl"></div>
    <div class="animate-blob pointer-events-none absolute top-24 -right-20 w-80 h-80 rounded-full bg-sky-300/35 blur-3xl" style="animation-delay: -4s;"></div>

    <!-- Hero Content -->
    <section id="home" class="relative z-10 pt-10 pb-14 md:py-16 px-5 sm:px-8">
      <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-12 items-center">

        <!-- Kiri: Teks & Tombol -->
        <div class="text-center lg:text-left">
          <h1 class="text-4xl sm:text-5xl lg:text-[52px] font-bold tracking-tight leading-[1.12] text-slate-900">
            {{ $contents['hero_title'] ?? 'Menghadirkan Inovasi Digital, Membangun Solusi Masa Depan.' }}
          </h1>
          <p class="mt-4 text-sm sm:text-base text-slate-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
            {{ $contents['hero_description'] ?? '' }}
          </p>

          <!-- Tombol CTA -->
          <div class="mt-7 max-w-md mx-auto lg:mx-0 flex items-center justify-center lg:justify-start">
            <a href="{{ $contents['hero_cta_link'] ?? '#contact' }}" class="shrink-0 inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white text-base font-semibold px-7 py-3.5 rounded-full transition">
              {{ $contents['hero_cta_text'] ?? 'Konsultasi Gratis' }}
            </a>
          </div>
        </div>

        <!-- Kanan: 3D Model -->
        <div class="w-full h-[360px] sm:h-[440px] lg:h-[520px] animate-float-slow">
          <model-viewer
            src="{{ asset('assets/models/commodore_64__computer_full_pack.glb') }}"
            camera-controls
            shadow-intensity="1"
            auto-rotate
            class="w-full h-full">
          </model-viewer>
        </div>

      </div>
    </section>
  </div>

  <!-- ==================== PROFILE (TENTANG, VISI & MISI) ==================== -->
  <section id="profile" class="soft-blue-bg overflow-hidden">

    <!-- 1. TENTANG KAMI -->
    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-16 md:py-24">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

        <!-- Kiri: Judul & Deskripsi -->
        <div class="lg:col-span-5 reveal-left">
          <h2 class="text-4xl sm:text-5xl font-bold tracking-tight text-slate-900">
            Tentang Kami
          </h2>

          <h3 class="mt-8 text-lg sm:text-xl font-semibold text-slate-800">
            {{ $contents['about_subtitle'] ?? 'Mengenal Guido Techno Lebih Dekat' }}
          </h3>

          <p class="mt-3 text-sm text-slate-600 leading-relaxed text-justify">
            {{ $contents['about_description'] ?? '' }}
          </p>

          <!-- Kotak Highlight Biru Terang -->
          <div class="mt-6 bg-[#dceeff] border border-[#a8d4ff] text-slate-900 rounded-xl px-5 py-4 text-xs sm:text-sm font-medium leading-relaxed shadow-sm">
            Kami mengutamakan kualitas, inovasi, dan profesionalisme melalui pengembangan teknologi yang adaptif serta didukung oleh tim yang kompeten dan kreatif.
          </div>
        </div>

        <!-- Kanan: Foto + Kartu Biru Overlapping -->
        <div class="lg:col-span-7 relative flex flex-col sm:block reveal-right">
          <!-- Foto Bangunan / Kantor -->
          <div class="w-full sm:w-[68%] h-[300px] sm:h-[380px] rounded-2xl overflow-hidden shadow-md bg-blue-50 border border-blue-100">
            <img
              src="{{ asset('assets/images/company_guido.jpeg') }}"
              alt="Tentang Perusahaan"
              class="w-full h-full object-cover">
          </div>

          <!-- Kartu Biru Overlapping (Animasi Float Halus) -->
          <div class="mt-4 sm:mt-0 sm:absolute sm:right-0 sm:top-1/2 sm:-translate-y-1/2 sm:w-[52%] z-10">
            <div class="animate-float blue-card-bg text-white rounded-2xl p-6 sm:p-8 shadow-xl shadow-blue-500/25">
              <p class="text-sm sm:text-[15px] leading-relaxed font-normal text-white/95">
                Kami berkomitmen menjadi mitra teknologi terpercaya dengan menghadirkan solusi digital yang inovatif, berkualitas, dan kompetitif. Melalui kolaborasi jangka panjang, kami mendukung perkembangan bisnis dan instansi sekaligus mendorong pemanfaatan teknologi digital di Indonesia.
              </p>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- 2. VISI & MISI (3 Kolom) -->
    <div id="visi-misi" class="grid grid-cols-1 lg:grid-cols-12 border-y border-blue-100">

      <!-- Kolom Kiri (Putih): Judul & Visi -->
      <div class="lg:col-span-4 bg-white px-6 sm:px-10 lg:px-12 py-14 lg:py-20 flex flex-col justify-between reveal">
        <div>
          <h2 class="text-4xl sm:text-5xl font-bold tracking-tight text-slate-900 leading-[1.1]">
            Visi &amp; <br>
            <span class="inline-flex items-center gap-3 mt-1">
              Misi
              <span class="animate-pulse-soft w-9 h-9 rounded-full bg-blue-500 text-white inline-flex items-center justify-center shrink-0 shadow-sm">
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
              </span>
            </span>
          </h2>
          <p class="mt-4 text-sm text-slate-500">
            Arah dan Tujuan Kami
          </p>
        </div>

        <div class="mt-12 lg:mt-20">
          <h3 class="text-xl font-semibold text-slate-800 mb-3">Visi</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
            {{ $contents['visi'] ?? '' }}
          </p>
        </div>
      </div>

      <!-- Kolom Tengah: Gambar Gedung Vertikal -->
      <div class="lg:col-span-4 relative min-h-[280px] sm:min-h-[380px] lg:min-h-full bg-blue-50 overflow-hidden reveal delay-100">
        <img
          src="{{ asset('assets/images/work_guido.jpeg') }}"
          alt="Visi dan Misi"
          class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-blue-500/20 mix-blend-multiply"></div>
      </div>

      <!-- Kolom Kanan (Biru Terang): Daftar Misi -->
      <div class="lg:col-span-4 blue-panel-bg text-slate-900 px-6 sm:px-10 py-14 lg:py-20 flex flex-col justify-center reveal delay-200">
        <h3 class="text-lg font-bold mb-8 text-slate-900">Misi</h3>

        <div class="space-y-6">
          <!-- Misi 01 -->
          <div class="flex items-start gap-4">
            <span class="text-2xl font-bold leading-none text-blue-700 shrink-0">01</span>
            <div>
              <h4 class="text-sm font-bold text-slate-900">{{ $contents['misi_1'] ?? 'Layanan Profesional' }}</h4>
              <p class="mt-1 text-xs text-slate-700 leading-relaxed">
                Memberikan layanan pengembangan perangkat lunak yang profesional dan sesuai kebutuhan klien.
              </p>
            </div>
          </div>

          <!-- Misi 02 -->
          <div class="flex items-start gap-4">
            <span class="text-2xl font-bold leading-none text-blue-700 shrink-0">02</span>
            <div>
              <h4 class="text-sm font-bold text-slate-900">{{ $contents['misi_2'] ?? 'Tim Kompeten dan Inovatif' }}</h4>
              <p class="mt-1 text-xs text-slate-700 leading-relaxed">
                Membangun tim yang kompeten, kreatif, dan adaptif terhadap perkembangan teknologi.
              </p>
            </div>
          </div>

          <!-- Misi 03 -->
          <div class="flex items-start gap-4">
            <span class="text-2xl font-bold leading-none text-blue-700 shrink-0">03</span>
            <div>
              <h4 class="text-sm font-bold text-slate-900">{{ $contents['misi_3'] ?? 'Solusi Digital Berkualitas' }}</h4>
              <p class="mt-1 text-xs text-slate-700 leading-relaxed">
                Menyediakan solusi digital dengan harga kompetitif tanpa mengorbankan kualitas.
              </p>
            </div>
          </div>

          <!-- Misi 04 -->
          <div class="flex items-start gap-4">
            <span class="text-2xl font-bold leading-none text-blue-700 shrink-0">04</span>
            <div>
              <h4 class="text-sm font-bold text-slate-900">{{ $contents['misi_4'] ?? 'Kemitraan Strategis' }}</h4>
              <p class="mt-1 text-xs text-slate-700 leading-relaxed">
                Menjalin kemitraan jangka panjang dengan berbagai sektor usaha dan instansi.
              </p>
            </div>
          </div>
        </div>
      </div>

    </div>

  </section>

  <!-- ==================== LAYANAN (INTERACTIVE ACCORDION) ==================== -->
  <section id="layanan" class="py-16 md:py-24 bg-white">
    <div
      x-data="{
        active: 0,
        services: @js($services)
      }"
      class="max-w-6xl mx-auto px-5 sm:px-8">
      <!-- Header -->
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 md:mb-12 reveal">
        <div>
          <span class="block text-sm font-semibold text-blue-600 mb-1.5">
            Layanan Kami
          </span>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">
            Solusi Lengkap Untuk Anda
          </h2>
        </div>
        <p class="text-xs sm:text-sm text-slate-500 max-w-sm leading-relaxed">
          Mulai dari pengembangan perangkat lunak, konsultasi IT, loket pembayaran listrik, hingga penyediaan ATK dalam satu tempat.
        </p>
      </div>

      <!-- Expanding Cards -->
      <div class="flex flex-col md:flex-row gap-3.5 md:h-[400px] reveal delay-100">
        <template x-for="(item, index) in services" :key="item.num">
          <div
            @click="active = index"
            @mouseenter="if (window.innerWidth >= 768) active = index"
            :class="active === index ? 'md:flex-[3.2] bg-blue-600 text-white shadow-xl shadow-blue-500/20' : 'md:flex-[0.6] bg-[#eaf4ff] hover:bg-[#dceeff] text-slate-900 border border-blue-100'"
            class="relative rounded-3xl overflow-hidden cursor-pointer transition-all duration-500 ease-out flex flex-col justify-between p-6 min-h-[100px] md:min-h-0">
            <!-- Background Image & Overlay Biru (muncul saat aktif) -->
            <img
              :src="item.img"
              :alt="item.title"
              :class="active === index ? 'opacity-40 scale-100' : 'opacity-0 scale-105'"
              class="absolute inset-0 w-full h-full object-cover transition-all duration-500 pointer-events-none">
            <div
              :class="active === index ? 'opacity-100' : 'opacity-0'"
              class="absolute inset-0 bg-gradient-to-t from-blue-900/90 via-blue-700/55 to-blue-500/35 transition-opacity duration-500 pointer-events-none"></div>

            <!-- Konten Saat TIDAK Aktif (Desktop: Teks Vertikal) -->
            <div
              x-show="active !== index"
              class="relative z-10 flex md:flex-col items-center justify-between h-full w-full">
              <span class="text-sm font-semibold text-slate-800 whitespace-nowrap md:[writing-mode:vertical-rl] md:rotate-180 md:tracking-wide" x-text="item.title"></span>
              <span class="w-10 h-10 rounded-full bg-white text-blue-600 text-xs font-bold flex items-center justify-center shrink-0 shadow-sm" x-text="item.num"></span>
            </div>

            <!-- Konten Saat AKTIF -->
            <div
              x-show="active === index"
              x-transition:enter="transition ease-out duration-300 delay-150"
              x-transition:enter-start="opacity-0 translate-y-2"
              x-transition:enter-end="opacity-100 translate-y-0"
              class="relative z-10 flex flex-col justify-end h-full min-h-[260px] md:min-h-0">
              <div class="mt-auto">
                <h3 class="text-2xl sm:text-3xl font-bold text-white leading-tight" x-text="item.title"></h3>
                <p class="mt-2.5 text-xs sm:text-sm text-blue-50 max-w-md leading-relaxed" x-text="item.desc"></p>
              </div>

              <!-- Baris Bawah: Nomor + Tombol Panah Biru Terang -->
              <div class="mt-6 flex items-center justify-between">
                <span class="w-10 h-10 rounded-full bg-white text-blue-700 text-xs font-bold flex items-center justify-center shrink-0" x-text="item.num"></span>
                <a
                  href="#contact"
                  @click.stop
                  aria-label="Tanyakan layanan ini"
                  class="w-10 h-10 rounded-full bg-[#75b8ff] hover:bg-white text-slate-900 flex items-center justify-center transition shadow-md">
                  <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                </a>
              </div>
            </div>
          </div>
        </template>
      </div>
    </div>
  </section>

  <!-- ==================== KARYA (CIRCULAR WHEEL SHOWCASE) ==================== -->
  <section id="karya" class="py-16 md:py-24 soft-blue-bg border-y border-blue-100/70 overflow-hidden">
    <div
      x-data="{
        activeIndex: 0,
        projects: @js($karyas),
        get current() {
          return this.projects[this.activeIndex] || null;
        },
        select(i) {
          this.activeIndex = i;
        },
        next() {
          if (this.projects.length === 0) return;
          this.activeIndex = (this.activeIndex + 1) % this.projects.length;
        },
        prev() {
          if (this.projects.length === 0) return;
          this.activeIndex = (this.activeIndex - 1 + this.projects.length) % this.projects.length;
        },
        getArcStyle(index) {
          const offset = index - this.activeIndex;
          const angleDeg = offset * 18;
          const radius = 340;
          const rad = (angleDeg * Math.PI) / 180;
          const x = Math.cos(rad) * radius - radius;
          const y = Math.sin(rad) * radius;
          const isVisible = Math.abs(offset) <= 2;
          const scale = offset === 0 ? 1.08 : (Math.abs(offset) === 1 ? 0.92 : 0.78);
          const opacity = offset === 0 ? 1 : (Math.abs(offset) === 1 ? 0.75 : 0.35);

          return `transform: translate(${x}px, ${y}px) rotate(${angleDeg * 0.45}deg) scale(${scale}); opacity: ${isVisible ? opacity : 0}; pointer-events: ${isVisible ? 'auto' : 'none'}; z-index: ${20 - Math.abs(offset)};`;
        }
      }"
      class="max-w-6xl mx-auto px-5 sm:px-8">

      <!-- Header -->
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal">
        <div>
          <span class="inline-block text-[11px] font-semibold text-blue-600 bg-[#dceeff] border border-[#a8d4ff] px-3 py-1 rounded-full mb-3">
            Portofolio
          </span>
          <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">
            Karya &amp; Hasil Project Website
          </h2>
        </div>
      </div>

      <!-- Empty State jika database karya masih kosong -->
      <template x-if="projects.length === 0">
        <div class="bg-white rounded-3xl border border-blue-100 p-12 text-center shadow-sm">
          <p class="text-sm font-semibold text-slate-700">Belum ada karya portofolio yang ditampilkan.</p>
          <p class="text-xs text-slate-400 mt-1">Tambahkan karya melalui panel admin untuk menampilkannya di sini.</p>
        </div>
      </template>

      <!-- Main Stage (Muncul jika ada minimal 1 karya) -->
      <div x-show="projects.length > 0" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center reveal delay-100">

        <!-- KIRI: Circular Arc Wheel (Desktop) -->
        <div class="hidden lg:flex lg:col-span-5 relative h-[460px] items-center justify-center">
          <div class="animate-spin-slow absolute right-8 w-[420px] h-[420px] rounded-full border-2 border-dashed border-[#a8d4ff] pointer-events-none"></div>

          <div class="absolute left-0 top-1/2 -translate-y-1/2 flex flex-col gap-3 z-30" x-show="projects.length > 1">
            <button @click="prev()" aria-label="Project sebelumnya" class="w-10 h-10 rounded-full bg-white border border-blue-200 text-blue-600 hover:bg-blue-600 hover:text-white shadow-sm flex items-center justify-center transition">
              <i data-lucide="chevron-up" class="w-5 h-5"></i>
            </button>
            <button @click="next()" aria-label="Project berikutnya" class="w-10 h-10 rounded-full bg-white border border-blue-200 text-blue-600 hover:bg-blue-600 hover:text-white shadow-sm flex items-center justify-center transition">
              <i data-lucide="chevron-down" class="w-5 h-5"></i>
            </button>
          </div>

          <div class="relative w-full h-full flex items-center justify-end pr-6">
            <template x-for="(item, idx) in projects" :key="item.id">
              <button
                @click="select(idx)"
                :style="getArcStyle(idx)"
                :class="activeIndex === idx ? 'ring-4 ring-blue-500 border-white shadow-xl shadow-blue-500/20' : 'border-blue-100 hover:border-blue-400 shadow-md'"
                class="absolute w-36 h-24 rounded-2xl overflow-hidden border-2 bg-white transition-all duration-500 ease-out focus:outline-none text-left group">
                <img :src="item.img" :alt="item.title" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-blue-950/75 via-transparent to-transparent flex items-end p-2">
                  <span class="text-[10px] font-semibold text-white truncate w-full" x-text="item.title"></span>
                </div>
              </button>
            </template>
          </div>
        </div>

        <!-- Navigasi Thumbnail Horizontal (Mobile / Tablet) -->
        <div class="flex lg:hidden items-center gap-3 overflow-x-auto pb-2 snap-x">
          <template x-for="(item, idx) in projects" :key="item.id">
            <button
              @click="select(idx)"
              :class="activeIndex === idx ? 'ring-2 ring-blue-600 border-blue-600 opacity-100 scale-[1.02]' : 'border-blue-100 opacity-70'"
              class="shrink-0 snap-start w-32 h-20 rounded-2xl overflow-hidden border bg-white transition-all relative">
              <img :src="item.img" :alt="item.title" class="w-full h-full object-cover">
              <div class="absolute inset-0 bg-blue-950/40 flex items-end p-2">
                <span class="text-[10px] font-semibold text-white truncate w-full" x-text="item.title"></span>
              </div>
            </button>
          </template>
        </div>

        <!-- KANAN: Detail Project Aktif -->
        <div class="lg:col-span-7" x-show="current">
          <div
            :key="current ? current.id : 'empty'"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-3"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="bg-white rounded-3xl border border-blue-100 shadow-xl shadow-blue-900/5 overflow-hidden grid grid-cols-1 md:grid-cols-12">
            <!-- Preview Gambar Besar -->
            <div class="md:col-span-6 relative min-h-[240px] md:min-h-[340px] bg-blue-50">
              <img :src="current?.img" :alt="current?.title" class="w-full h-full object-cover">
              <span class="absolute top-4 left-4 text-[11px] font-semibold bg-white/90 backdrop-blur-sm text-blue-700 px-3 py-1 rounded-full shadow-sm" x-text="current?.date"></span>
            </div>

            <!-- Info Project -->
            <div class="md:col-span-6 p-6 sm:p-8 flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between text-xs text-slate-400 font-medium mb-3">
                  <span x-text="'Project ' + String(activeIndex + 1).padStart(2, '0') + ' / ' + String(projects.length).padStart(2, '0')"></span>
                  <span x-text="current?.date"></span>
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug" x-text="current?.title"></h3>
                <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="current?.desc"></p>
              </div>

              <!-- CTA -->
              <div class="mt-8 pt-5 border-t border-blue-50 flex items-center justify-between gap-3">
                <a href="#contact" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                  Tanyakan Project Serupa
                  <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
                <div class="flex lg:hidden items-center gap-1.5" x-show="projects.length > 1">
                  <button @click="prev()" class="w-8 h-8 rounded-full border border-blue-200 text-blue-600 flex items-center justify-center">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                  </button>
                  <button @click="next()" class="w-8 h-8 rounded-full border border-blue-200 text-blue-600 flex items-center justify-center">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==================== FAQ (PERTANYAAN YANG SERING DITANYAKAN) ==================== -->
  <section id="faq" class="py-16 md:py-24 bg-white">
    <div class="max-w-6xl mx-auto px-5 sm:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

        <!-- KIRI: Judul & Kartu CTA -->
        <div class="lg:col-span-4 flex flex-col justify-between lg:min-h-[420px] reveal-left">
          <div>
            <span class="block text-[11px] font-semibold uppercase tracking-widest text-blue-500 mb-3">
              FAQ
            </span>
            <h2 class="text-4xl sm:text-5xl font-bold tracking-tight text-slate-900 leading-[1.08]">
              Pertanyaan,
              <span class="block text-blue-400 font-medium">terjawab.</span>
            </h2>
            <p class="mt-4 text-xs sm:text-sm text-slate-500 leading-relaxed max-w-xs">
              Masih ada yang ingin ditanyakan? Tim kami siap membalas pesan Anda dalam satu hari kerja.
            </p>
          </div>

          <!-- Kartu Tanya Langsung (Biru Terang) -->
          <div class="mt-10 rounded-3xl p-6 text-slate-900 relative overflow-hidden shadow-lg shadow-blue-400/20 cta-bg border border-[#a8d4ff]">
            <div class="relative z-10">
              <div class="flex items-center justify-between mb-4">
                <div class="animate-pulse-soft w-9 h-9 rounded-full bg-white/80 backdrop-blur-sm flex items-center justify-center shadow-sm">
                  <i data-lucide="message-circle" class="w-4 h-4 text-blue-600"></i>
                </div>
                <i data-lucide="sparkles" class="animate-pulse-soft w-4 h-4 text-blue-700/70"></i>
              </div>

              <h3 class="text-sm font-bold text-slate-900">Tanya Langsung</h3>
              <p class="mt-1.5 text-xs text-slate-700 leading-relaxed">
                Butuh jawaban cepat terkait pembuatan website, konsultasi komputer, atau pemesanan ATK? Hubungi kami sekarang.
              </p>

              <a href="#contact" class="mt-5 inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2 rounded-full transition shadow-sm">
                Mulai chat
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- KANAN: Daftar Accordion Minimalis -->
        <div x-data="{ active: 0 }" class="lg:col-span-8 divide-y divide-blue-100 border-t border-b border-blue-100 reveal-right">
          @forelse ($faqs as $i => $faq)
          <div>
            <button @click="active = active === {{ $i }} ? null : {{ $i }}" class="w-full py-6 text-left flex items-center justify-between gap-4 group">
              <span class="text-sm sm:text-base font-semibold text-slate-900 group-hover:text-blue-600 transition">
                {{ $faq['q'] }}
              </span>
              <span
                :class="active === {{ $i }} ? 'bg-blue-600 text-white border-blue-600' : 'bg-[#eaf4ff] text-blue-600 border-blue-200 group-hover:border-blue-400'"
                class="w-8 h-8 rounded-full border flex items-center justify-center shrink-0 transition">
                <i data-lucide="minus" x-show="active === {{ $i }}" class="w-3.5 h-3.5"></i>
                <i data-lucide="plus" x-show="active !== {{ $i }}" x-cloak class="w-3.5 h-3.5"></i>
              </span>
            </button>
            <div x-show="active === {{ $i }}" x-transition x-cloak class="pb-6 pr-10 text-xs sm:text-sm text-slate-600 leading-relaxed">
              {{ $faq['a'] }}
            </div>
          </div>
          @empty
          <div class="py-8 text-xs text-slate-500 text-center">
            Belum ada item FAQ yang ditambahkan.
          </div>
          @endforelse
        </div>

      </div>
    </div>
  </section>

  <!-- ==================== CONTACT ==================== -->
  <section id="contact" class="py-16 md:py-24 bg-white">
    <div class="max-w-6xl mx-auto px-5 sm:px-8 reveal-scale">
      <div class="cta-bg rounded-[2rem] p-8 sm:p-12 shadow-sm border border-[#a8d4ff]/60 relative overflow-hidden">
        <!-- Ambient orb lembut di sudut -->
        <div class="animate-blob pointer-events-none absolute -bottom-20 -right-20 w-64 h-64 rounded-full bg-white/30 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

          <!-- Info Kontak -->
          <div class="lg:col-span-5 text-slate-900">
            <span class="inline-block text-[11px] font-semibold text-blue-700 bg-white/80 px-3 py-1 rounded-full mb-3">
              Hubungi Kami
            </span>
            <h2 class="text-3xl font-bold tracking-tight">
              Siap Memulai Project atau Butuh Layanan Kami?
            </h2>
            <p class="mt-3 text-sm text-slate-700 leading-relaxed">
              Silakan hubungi kami melalui informasi di bawah ini atau kirimkan pesan langsung melalui formulir.
            </p>

            <div class="mt-8 space-y-4">
              <div class="flex items-start gap-3.5">
                <span class="w-10 h-10 rounded-xl bg-white/85 text-blue-600 flex items-center justify-center shrink-0 shadow-sm">
                  <i data-lucide="map-pin" class="w-5 h-5"></i>
                </span>
                <div>
                  <p class="text-xs font-bold text-slate-900">Alamat</p>
                  <p class="text-xs text-slate-700 mt-0.5">{{ $contents['kontak_alamat'] ?? '' }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3.5">
                <span class="w-10 h-10 rounded-xl bg-white/85 text-blue-600 flex items-center justify-center shrink-0 shadow-sm">
                  <i data-lucide="phone" class="w-5 h-5"></i>
                </span>
                <div>
                  <p class="text-xs font-bold text-slate-900">Telepon / WhatsApp</p>
                  <p class="text-xs text-slate-700 mt-0.5">{{ $contents['kontak_telepon'] ?? '' }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3.5">
                <span class="w-10 h-10 rounded-xl bg-white/85 text-blue-600 flex items-center justify-center shrink-0 shadow-sm">
                  <i data-lucide="mail" class="w-5 h-5"></i>
                </span>
                <div>
                  <p class="text-xs font-bold text-slate-900">Email</p>
                  <p class="text-xs text-slate-700 mt-0.5">{{ $contents['kontak_email'] ?? '' }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3.5">
                <span class="w-10 h-10 rounded-xl bg-white/85 text-blue-600 flex items-center justify-center shrink-0 shadow-sm">
                  <i data-lucide="clock" class="w-5 h-5"></i>
                </span>
                <div>
                  <p class="text-xs font-bold text-slate-900">Jam Operasional</p>
                  <p class="text-xs text-slate-700 mt-0.5">{{ $contents['kontak_jam'] ?? '' }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Form Pesan -->
          <div class="lg:col-span-7">
            <form action="#" method="POST" class="bg-white rounded-3xl p-6 sm:p-8 shadow-lg space-y-4">
              @csrf
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                  <input type="text" name="name" required placeholder="Masukkan nama Anda" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email / No. WhatsApp</label>
                  <input type="text" name="contact" required placeholder="email@anda.com / 08..." class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Layanan</label>
                <select name="service" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                  @foreach ($services as $service)
                  <option value="{{ $service['title'] }}">{{ $service['title'] }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pesan</label>
                <textarea name="message" rows="4" required placeholder="Ceritakan kebutuhan Anda..." class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
              </div>

              <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-6 py-3 rounded-full transition">
                <i data-lucide="send" class="w-4 h-4"></i>
                Kirim Pesan
              </button>
            </form>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- ==================== FOOTER ==================== -->
  <footer class="bg-blue-950 text-blue-100 pt-14 pb-8">
    <div class="max-w-6xl mx-auto px-5 sm:px-8">
      <div class="grid grid-cols-2 md:grid-cols-12 gap-8 pb-12 border-b border-white/10">
        <!-- Brand -->
        <div class="col-span-2 md:col-span-5">
          <a href="#home" class="inline-block">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Perusahaan" class="h-10 w-auto">
          </a>
          <p class="mt-4 text-xs text-blue-200/80 max-w-xs leading-relaxed">
            Mitra terpercaya untuk pengembangan software, konsultasi komputer, loket pembayaran listrik, dan penyediaan ATK.
          </p>
        </div>

        <!-- Navigasi -->
        <div class="col-span-1 md:col-span-3">
          <h4 class="text-xs font-semibold text-white mb-4">Navigasi</h4>
          <ul class="space-y-2.5 text-xs text-blue-200/80">
            <li><a href="#home" class="hover:text-white transition">Beranda</a></li>
            <li><a href="#profile" class="hover:text-white transition">Profile</a></li>
            <li><a href="#layanan" class="hover:text-white transition">Layanan</a></li>
            <li><a href="#karya" class="hover:text-white transition">Karya</a></li>
            <li><a href="#faq" class="hover:text-white transition">FAQ</a></li>
          </ul>
        </div>

        <!-- Kontak Singkat -->
        <div class="col-span-1 md:col-span-4 md:text-right">
          <h4 class="text-xs font-semibold text-white mb-4">Contact</h4>
          <ul class="space-y-2.5 text-xs text-blue-200/80">
            <li>{{ $contents['kontak_email'] ?? '' }}</li>
            <li>{{ $contents['kontak_telepon'] ?? '' }}</li>
            <li>{{ $contents['kontak_jam'] ?? '' }}</li>
          </ul>
        </div>
      </div>

      <!-- Bottom Legal -->
      <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-blue-300/70">
        <p>&copy; {{ date('Y') }} Guido Techno. All Rights Reserved.</p>
        <div class="flex items-center gap-5">
          <a href="#profile" class="hover:text-white transition">Tentang Kami</a>
          <a href="#contact" class="hover:text-white transition">Hubungi Kami</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    lucide.createIcons();

    // ==================== SCROLL REVEAL OBSERVER ====================
    document.addEventListener('DOMContentLoaded', () => {
      const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
      const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
      });

      revealEls.forEach((el) => observer.observe(el));
    });
  </script>
</body>

</html>