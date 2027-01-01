@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan aktivitas konten & portofolio Guido Techno')

@section('content')
<!-- Banner Sambutan -->
  <div class="admin-fade-up rounded-3xl p-6 sm:p-8 text-white shadow-lg shadow-blue-500/15 mb-8 relative overflow-hidden"
    style="background: radial-gradient(circle at 85% 20%, rgba(168, 212, 255, 0.5), transparent 45%), linear-gradient(135deg, #2563eb 0%, #3b82f6 55%, #60a5fa 100%);">
    <!-- Ambient Blob Bergerak Halus -->
    <div class="animate-blob pointer-events-none absolute -top-12 -right-12 w-48 h-48 rounded-full bg-white/15 blur-2xl"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
      <div>
        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Halo, {{ auth()->user()->name }}</h2>
        <p class="mt-1.5 text-xs sm:text-sm text-blue-50 max-w-xl leading-relaxed">
          Dari panel ini Anda bisa memperbarui teks halaman utama, visi misi, layanan, FAQ, serta menambah atau mengedit karya portofolio.
        </p>
      </div>
    </div>
  </div>

  <!-- Kartu Statistik -->
  <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 mb-8">
    <div class="admin-fade-up delay-100 admin-card-hover group bg-white rounded-2xl p-5 border border-blue-100 shadow-xs">
      <div class="flex items-center justify-between mb-3">
        <span class="w-10 h-10 rounded-xl bg-[#eaf4ff] text-blue-600 flex items-center justify-center transition-transform duration-200 group-hover:scale-110 group-hover:-rotate-3">
          <i data-lucide="layers" class="w-5 h-5"></i>
        </span>
        <span class="text-[11px] font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Total</span>
      </div>
      <p class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $totalKarya }}</p>
      <p class="text-xs text-slate-500 mt-1">Karya Portofolio</p>
    </div>

    <div class="admin-fade-up delay-200 admin-card-hover group bg-white rounded-2xl p-5 border border-blue-100 shadow-xs">
      <div class="flex items-center justify-between mb-3">
        <span class="w-10 h-10 rounded-xl bg-[#eaf4ff] text-blue-600 flex items-center justify-center transition-transform duration-200 group-hover:scale-110 group-hover:-rotate-3">
          <i data-lucide="briefcase" class="w-5 h-5"></i>
        </span>
        <span class="text-[11px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Aktif</span>
      </div>
      <p class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $totalLayanan }}</p>
      <p class="text-xs text-slate-500 mt-1">Layanan Utama</p>
    </div>

    <div class="admin-fade-up delay-300 admin-card-hover group bg-white rounded-2xl p-5 border border-blue-100 shadow-xs col-span-2 lg:col-span-1">
      <div class="flex items-center justify-between mb-3">
        <span class="w-10 h-10 rounded-xl bg-[#eaf4ff] text-blue-600 flex items-center justify-center transition-transform duration-200 group-hover:scale-110 group-hover:-rotate-3">
          <i data-lucide="help-circle" class="w-5 h-5"></i>
        </span>
        <span class="text-[11px] font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Publik</span>
      </div>
      <p class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $totalFaq }}</p>
      <p class="text-xs text-slate-500 mt-1">Item FAQ</p>
    </div>
  </div>

  <!-- Grid Bawah: Karya Terbaru & Akses Cepat Konten -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Karya Terbaru -->
    <div class="admin-fade-up delay-300 lg:col-span-7 bg-white rounded-3xl p-6 border border-blue-100 shadow-xs">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 class="text-base font-bold text-slate-900">Karya Terbaru</h3>
          <p class="text-xs text-slate-500">Daftar project yang tampil di halaman utama</p>
        </div>
        <a href="/admin/karya" class="group text-xs font-semibold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1 transition">
          Kelola Semua
          <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1"></i>
        </a>
      </div>

      <div class="space-y-3">
        @forelse ($karyaTerbaru as $item)
          <div class="group flex items-center gap-4 p-3 rounded-2xl border border-blue-50 hover:border-blue-200 hover:bg-blue-50/50 hover:translate-x-1 transition-all duration-200">
            <img
              src="{{ Str::startsWith($item->gambar, ['http://', 'https://']) ? $item->gambar : asset('storage/' . $item->gambar) }}"
              alt="{{ $item->judul }}"
              class="w-16 h-12 rounded-xl object-cover shrink-0 bg-blue-50 transition-transform duration-300 group-hover:scale-105">
            <div class="min-w-0 flex-1">
              <h4 class="text-sm font-bold text-slate-900 truncate">{{ $item->judul }}</h4>
              <p class="text-xs text-slate-500">{{ $item->bulan_tahun }}</p>
            </div>
          </div>
        @empty
          <p class="text-xs text-slate-500 text-center py-6">Belum ada karya portofolio yang ditambahkan.</p>
        @endforelse
      </div>
    </div>

    <!-- Akses Cepat Kelola Konten -->
    <div class="admin-fade-up delay-400 lg:col-span-5 bg-white rounded-3xl p-6 border border-blue-100 shadow-xs">
      <div class="mb-5">
        <h3 class="text-base font-bold text-slate-900">Bagian Halaman Utama</h3>
        <p class="text-xs text-slate-500">Pilih bagian konten yang ingin diperbarui</p>
      </div>

      <div class="space-y-2.5">
        <a href="/admin/konten?tab=hero" class="group flex items-center justify-between p-3.5 rounded-2xl bg-[#f4f8ff] hover:bg-[#dceeff] hover:translate-x-1 transition-all duration-200">
          <span class="flex items-center gap-3 text-sm font-semibold text-slate-800">
            <i data-lucide="sparkles" class="w-4 h-4 text-blue-600 transition-transform duration-200 group-hover:scale-110"></i>
            Hero &amp; Judul Utama
          </span>
          <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-blue-600"></i>
        </a>

        <a href="/admin/konten?tab=profile" class="group flex items-center justify-between p-3.5 rounded-2xl bg-[#f4f8ff] hover:bg-[#dceeff] hover:translate-x-1 transition-all duration-200">
          <span class="flex items-center gap-3 text-sm font-semibold text-slate-800">
            <i data-lucide="building-2" class="w-4 h-4 text-blue-600 transition-transform duration-200 group-hover:scale-110"></i>
            Tentang, Visi &amp; Misi
          </span>
          <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-blue-600"></i>
        </a>

        <a href="/admin/konten?tab=layanan" class="group flex items-center justify-between p-3.5 rounded-2xl bg-[#f4f8ff] hover:bg-[#dceeff] hover:translate-x-1 transition-all duration-200">
          <span class="flex items-center gap-3 text-sm font-semibold text-slate-800">
            <i data-lucide="briefcase" class="w-4 h-4 text-blue-600 transition-transform duration-200 group-hover:scale-110"></i>
            Layanan Kami
          </span>
          <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-blue-600"></i>
        </a>

        <a href="/admin/konten?tab=faq" class="group flex items-center justify-between p-3.5 rounded-2xl bg-[#f4f8ff] hover:bg-[#dceeff] hover:translate-x-1 transition-all duration-200">
          <span class="flex items-center gap-3 text-sm font-semibold text-slate-800">
            <i data-lucide="message-circle-question" class="w-4 h-4 text-blue-600 transition-transform duration-200 group-hover:scale-110"></i>
            FAQ (Tanya Jawab)
          </span>
          <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-blue-600"></i>
        </a>

        <a href="/admin/konten?tab=kontak" class="group flex items-center justify-between p-3.5 rounded-2xl bg-[#f4f8ff] hover:bg-[#dceeff] hover:translate-x-1 transition-all duration-200">
          <span class="flex items-center gap-3 text-sm font-semibold text-slate-800">
            <i data-lucide="phone" class="w-4 h-4 text-blue-600 transition-transform duration-200 group-hover:scale-110"></i>
            Info Kontak &amp; Footer
          </span>
          <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-blue-600"></i>
        </a>
      </div>
    </div>

  </div>
@endsection