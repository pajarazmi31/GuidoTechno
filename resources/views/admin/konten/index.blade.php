@extends('admin.layouts.app')

@section('title', 'Kelola Konten')
@section('page-title', 'Kelola Konten Halaman Utama')
@section('page-subtitle', 'Atur teks, visi misi, layanan, FAQ, dan informasi kontak Guido Techno')

@section('content')
<div x-data="{
  tab: new URLSearchParams(window.location.search).get('tab') || 'hero',
  toast: @js(session('success', ''))
}" x-init="if (toast) setTimeout(() => toast = '', 3000)">

  <!-- Toast Notifikasi -->
  <div
    x-show="toast"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-4 scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-4"
    x-cloak
    class="fixed bottom-6 right-6 z-50 bg-slate-900 text-white text-xs font-semibold px-5 py-3 rounded-2xl shadow-xl flex items-center gap-2">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i>
    <span x-text="toast"></span>
  </div>

  <!-- Tab Navigasi -->
  <div class="admin-fade-up flex items-center gap-2 overflow-x-auto pb-2 mb-6">
    <button type="button" @click="tab = 'hero'" :class="tab === 'hero' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-white text-slate-600 border border-blue-100 hover:border-blue-300'" class="shrink-0 px-4 py-2.5 rounded-full text-xs font-semibold active:scale-95 transition-all duration-200">
      Hero / Beranda
    </button>
    <button type="button" @click="tab = 'profile'" :class="tab === 'profile' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-white text-slate-600 border border-blue-100 hover:border-blue-300'" class="shrink-0 px-4 py-2.5 rounded-full text-xs font-semibold active:scale-95 transition-all duration-200">
      Tentang, Visi &amp; Misi
    </button>
    <button type="button" @click="tab = 'layanan'" :class="tab === 'layanan' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-white text-slate-600 border border-blue-100 hover:border-blue-300'" class="shrink-0 px-4 py-2.5 rounded-full text-xs font-semibold active:scale-95 transition-all duration-200">
      Layanan
    </button>
    <button type="button" @click="tab = 'faq'" :class="tab === 'faq' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-white text-slate-600 border border-blue-100 hover:border-blue-300'" class="shrink-0 px-4 py-2.5 rounded-full text-xs font-semibold active:scale-95 transition-all duration-200">
      FAQ
    </button>
    <button type="button" @click="tab = 'kontak'" :class="tab === 'kontak' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-white text-slate-600 border border-blue-100 hover:border-blue-300'" class="shrink-0 px-4 py-2.5 rounded-full text-xs font-semibold active:scale-95 transition-all duration-200">
      Kontak &amp; Footer
    </button>
  </div>

  <!-- TAB 1: HERO -->
  <form
    x-show="tab === 'hero'"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    action="{{ route('admin.konten.update', 'hero') }}" method="POST"
    class="bg-white rounded-3xl p-6 sm:p-8 border border-blue-100 shadow-xs space-y-5">
    @csrf
    @method('PUT')
    <h3 class="text-base font-bold text-slate-900 border-b border-blue-50 pb-4">Konten Hero (Beranda)</h3>

    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Utama (Heading)</label>
      <input type="text" name="hero_title" value="{{ $contents['hero_title'] ?? '' }}" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
    </div>

    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Singkat</label>
      <textarea name="hero_description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">{{ $contents['hero_description'] ?? '' }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Teks Tombol CTA</label>
        <input type="text" name="hero_cta_text" value="{{ $contents['hero_cta_text'] ?? '' }}" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tautan Tombol CTA</label>
        <input type="text" name="hero_cta_link" value="{{ $contents['hero_cta_link'] ?? '' }}" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
      </div>
    </div>

    <div class="pt-2 flex justify-end">
      <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold px-6 py-2.5 rounded-full active:scale-[0.98] transition-all duration-200">
        <i data-lucide="save" class="w-4 h-4"></i>
        Simpan Perubahan
      </button>
    </div>
  </form>

  <!-- TAB 2: PROFILE (TENTANG, VISI & MISI) -->
  <form
    x-show="tab === 'profile'"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-cloak action="{{ route('admin.konten.update', 'profile') }}" method="POST"
    class="bg-white rounded-3xl p-6 sm:p-8 border border-blue-100 shadow-xs space-y-5">
    @csrf
    @method('PUT')
    <h3 class="text-base font-bold text-slate-900 border-b border-blue-50 pb-4">Tentang Kami, Visi &amp; Misi</h3>

    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Subjudul Tentang Kami</label>
      <input type="text" name="about_subtitle" value="{{ $contents['about_subtitle'] ?? '' }}" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
    </div>

    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Tentang Kami</label>
      <textarea name="about_description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">{{ $contents['about_description'] ?? '' }}</textarea>
    </div>

    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Teks Visi</label>
      <textarea name="visi" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">{{ $contents['visi'] ?? '' }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Misi 01</label>
        <input type="text" name="misi_1" value="{{ $contents['misi_1'] ?? '' }}" class="w-full px-4 py-2 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Misi 02</label>
        <input type="text" name="misi_2" value="{{ $contents['misi_2'] ?? '' }}" class="w-full px-4 py-2 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Misi 03</label>
        <input type="text" name="misi_3" value="{{ $contents['misi_3'] ?? '' }}" class="w-full px-4 py-2 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Misi 04</label>
        <input type="text" name="misi_4" value="{{ $contents['misi_4'] ?? '' }}" class="w-full px-4 py-2 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
      </div>
    </div>

    <div class="pt-2 flex justify-end">
      <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold px-6 py-2.5 rounded-full active:scale-[0.98] transition-all duration-200">
        <i data-lucide="save" class="w-4 h-4"></i>
        Simpan Perubahan
      </button>
    </div>
  </form>

  <!-- TAB 3: LAYANAN -->
  <form
    x-show="tab === 'layanan'"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-cloak action="{{ route('admin.konten.update', 'layanan') }}" method="POST"
    class="bg-white rounded-3xl p-6 sm:p-8 border border-blue-100 shadow-xs space-y-5">
    @csrf
    @method('PUT')
    <h3 class="text-base font-bold text-slate-900 border-b border-blue-50 pb-4">Daftar Layanan Kami</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @for ($i = 1; $i <= 4; $i++)
        <div class="admin-card-hover p-4 rounded-2xl border border-blue-100 bg-blue-50/20 space-y-2.5">
          <span class="text-[11px] font-bold text-blue-600">Layanan 0{{ $i }}</span>
          <input type="text" name="layanan_{{ $i }}_title" value="{{ $contents["layanan_{$i}_title"] ?? '' }}" class="w-full px-3.5 py-2 rounded-xl border border-blue-100 bg-white text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
          <textarea name="layanan_{{ $i }}_desc" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-blue-100 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition">{{ $contents["layanan_{$i}_desc"] ?? '' }}</textarea>
        </div>
      @endfor
    </div>

    <div class="pt-2 flex justify-end">
      <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold px-6 py-2.5 rounded-full active:scale-[0.98] transition-all duration-200">
        <i data-lucide="save" class="w-4 h-4"></i>
        Simpan Perubahan
      </button>
    </div>
  </form>

  <!-- TAB 4: FAQ -->
  <form
    x-show="tab === 'faq'"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-cloak action="{{ route('admin.konten.update', 'faq') }}" method="POST"
    class="bg-white rounded-3xl p-6 sm:p-8 border border-blue-100 shadow-xs space-y-4">
    @csrf
    @method('PUT')
    <h3 class="text-base font-bold text-slate-900 border-b border-blue-50 pb-4">Kelola FAQ (Tanya Jawab)</h3>

    @for ($i = 1; $i <= 2; $i++)
      <div class="admin-card-hover p-4 rounded-2xl border border-blue-100 bg-blue-50/20 space-y-2.5">
        <input type="text" name="faq_{{ $i }}_q" value="{{ $contents["faq_{$i}_q"] ?? '' }}" class="w-full px-3.5 py-2 rounded-xl border border-blue-100 bg-white text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
        <textarea name="faq_{{ $i }}_a" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-blue-100 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition">{{ $contents["faq_{$i}_a"] ?? '' }}</textarea>
      </div>
    @endfor

    <div class="pt-2 flex justify-end">
      <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold px-6 py-2.5 rounded-full active:scale-[0.98] transition-all duration-200">
        <i data-lucide="save" class="w-4 h-4"></i>
        Simpan Perubahan
      </button>
    </div>
  </form>

  <!-- TAB 5: KONTAK -->
  <form
    x-show="tab === 'kontak'"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-cloak action="{{ route('admin.konten.update', 'kontak') }}" method="POST"
    class="bg-white rounded-3xl p-6 sm:p-8 border border-blue-100 shadow-xs space-y-5">
    @csrf
    @method('PUT')
    <h3 class="text-base font-bold text-slate-900 border-b border-blue-50 pb-4">Informasi Kontak &amp; Footer</h3>

    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Lengkap</label>
      <textarea name="kontak_alamat" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">{{ $contents['kontak_alamat'] ?? '' }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Telepon / WhatsApp</label>
        <input type="text" name="kontak_telepon" value="{{ $contents['kontak_telepon'] ?? '' }}" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
        <input type="email" name="kontak_email" value="{{ $contents['kontak_email'] ?? '' }}" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
      </div>
    </div>

    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jam Operasional</label>
      <input type="text" name="kontak_jam" value="{{ $contents['kontak_jam'] ?? '' }}" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
    </div>

    <div class="pt-2 flex justify-end">
      <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold px-6 py-2.5 rounded-full active:scale-[0.98] transition-all duration-200">
        <i data-lucide="save" class="w-4 h-4"></i>
        Simpan Perubahan
      </button>
    </div>
  </form>

</div>
@endsection