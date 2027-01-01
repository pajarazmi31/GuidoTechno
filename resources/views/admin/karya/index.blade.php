@extends('admin.layouts.app')

@section('title', 'Kelola Karya')
@section('page-title', 'Kelola Karya')
@section('page-subtitle', 'Tambah, ubah, dan hapus portofolio website Guido Techno')

@section('content')
<div x-data="{
  search: '',
  modalOpen: false,
  deleteModal: false,
  isEdit: false,
  selectedId: null,
  toast: @js(session('success', '')),
  projects: @js($karyas),
  months: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
  years: Array.from({ length: 11 }, (_, i) => String(new Date().getFullYear() + 1 - i)),
  selectedMonth: '',
  selectedYear: '',
  form: { id: null, title: '', date: '', desc: '', img: '' },

  init() {
    if (this.toast) {
      setTimeout(() => this.toast = '', 3000);
    }
  },
  get filteredProjects() {
    const q = this.search.toLowerCase();
    return this.projects.filter(p => {
      return !q ||
        p.title.toLowerCase().includes(q) ||
        p.desc.toLowerCase().includes(q) ||
        p.date.toLowerCase().includes(q);
    });
  },
  syncDate() {
    this.form.date = (this.selectedMonth && this.selectedYear)
      ? `${this.selectedMonth} ${this.selectedYear}`
      : '';
  },
  openAdd() {
    this.isEdit = false;
    const now = new Date();
    this.selectedMonth = this.months[now.getMonth()];
    this.selectedYear = String(now.getFullYear());
    this.form = { id: null, title: '', date: '', desc: '', img: '' };
    this.syncDate();
    this.modalOpen = true;
    this.$nextTick(() => lucide.createIcons());
  },
  openEdit(item) {
    this.isEdit = true;
    this.form = { ...item };
    const parts = (item.date || '').split(' ');
    this.selectedMonth = parts[0] || this.months[0];
    this.selectedYear = parts[1] || String(new Date().getFullYear());
    this.modalOpen = true;
    this.$nextTick(() => lucide.createIcons());
  },
  previewFile(e) {
    const file = e.target.files[0];
    if (file) {
      this.form.img = URL.createObjectURL(file);
    }
  },
  confirmDelete(id) {
    this.selectedId = id;
    this.deleteModal = true;
    this.$nextTick(() => lucide.createIcons());
  }
}">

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

  <!-- Alert Error Validasi -->
  @if ($errors->any())
    <div class="admin-fade-up mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
      <ul class="list-disc list-inside space-y-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- Header & Toolbar (Instant Search + Tambah) -->
  <div class="admin-fade-up bg-white rounded-3xl p-5 sm:p-6 border border-blue-100 shadow-xs mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <!-- Search Instant -->
    <div class="relative flex-1 max-w-md">
      <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
      <input
        type="text"
        x-model="search"
        placeholder="Cari judul, deskripsi, atau bulan & tahun..."
        class="w-full pl-11 pr-4 py-2.5 rounded-full border border-blue-100 bg-blue-50/40 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
    </div>

    <button type="button" @click="openAdd()" class="group inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-full active:scale-[0.97] transition-all duration-200 shrink-0">
      <i data-lucide="plus" class="w-4 h-4 transition-transform duration-200 group-hover:rotate-90"></i>
      Tambah Karya
    </button>
  </div>

  <!-- Grid Card Karya -->
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    <template x-for="(item, index) in filteredProjects" :key="item.id">
      <div
        :style="`animation-delay: ${Math.min(index * 70, 350)}ms`"
        class="admin-fade-up admin-card-hover group bg-white rounded-3xl border border-blue-100 overflow-hidden shadow-xs flex flex-col">
        <!-- Thumbnail -->
        <div class="relative h-44 bg-blue-50 overflow-hidden">
          <img :src="item.img" :alt="item.title" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
          <span class="absolute top-3 right-3 text-[10px] font-semibold bg-slate-900/80 backdrop-blur-xs text-white px-2.5 py-1 rounded-full" x-text="item.date"></span>
        </div>

        <!-- Body -->
        <div class="p-5 flex-1 flex flex-col justify-between">
          <div>
            <h3 class="text-base font-bold text-slate-900 leading-snug group-hover:text-blue-700 transition-colors" x-text="item.title"></h3>
            <p class="mt-2 text-xs text-slate-500 leading-relaxed line-clamp-3" x-text="item.desc"></p>
          </div>

          <!-- Aksi -->
          <div class="mt-5 pt-4 border-t border-blue-50 flex items-center gap-2.5">
            <button type="button" @click="openEdit(item)"
              style="background: radial-gradient(circle at 85% 20%, rgba(168, 212, 255, 0.5), transparent 45%), linear-gradient(135deg, #2563eb 0%, #3b82f6 55%, #60a5fa 100%);"
              class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl text-white text-xs font-bold shadow-md shadow-blue-500/20 hover:opacity-90 hover:-translate-y-0.5 active:scale-[0.97] transition-all duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                <path d="m15 5 4 4" />
              </svg>
              Edit
            </button>
            <button type="button" @click="confirmDelete(item.id)"
              style="background: radial-gradient(circle at 85% 20%, rgba(254, 202, 202, 0.5), transparent 45%), linear-gradient(135deg, #dc2626 0%, #ef4444 55%, #f87171 100%);"
              class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl text-white text-xs font-bold shadow-md shadow-rose-500/20 hover:opacity-90 hover:-translate-y-0.5 active:scale-[0.97] transition-all duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h18" />
                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                <line x1="10" x2="10" y1="11" y2="17" />
                <line x1="14" x2="14" y1="11" y2="17" />
              </svg>
              Hapus
            </button>
          </div>
        </div>
      </div>
    </template>
  </div>

  <!-- Empty State -->
  <div x-show="filteredProjects.length === 0" x-cloak class="admin-fade-up delay-100 bg-white rounded-3xl border border-blue-100 p-12 text-center">
    <p class="text-sm font-semibold text-slate-700" x-text="search ? 'Tidak ada karya yang cocok dengan pencarian.' : 'Belum ada data karya.'"></p>
    <p class="text-xs text-slate-400 mt-1" x-text="search ? 'Coba ubah kata kunci pencarian Anda.' : 'Klik tombol Tambah Karya untuk menambahkan portofolio pertama Anda.'"></p>
  </div>

  <!-- MODAL TAMBAH / EDIT KARYA -->
  <div
    x-show="modalOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs">
    <div
      @click.away="modalOpen = false"
      x-show="modalOpen"
      x-transition:enter="transition ease-out duration-250"
      x-transition:enter-start="opacity-0 scale-95 translate-y-3"
      x-transition:enter-end="opacity-100 scale-100 translate-y-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 scale-100"
      x-transition:leave-end="opacity-0 scale-95"
      class="bg-white rounded-3xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-6 sm:p-8 shadow-2xl border border-blue-100">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-900" x-text="isEdit ? 'Edit Karya' : 'Tambah Karya Baru'"></h3>
        <button type="button" @click="modalOpen = false" class="p-1.5 rounded-full hover:bg-slate-100 text-slate-500 transition">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form
        :action="isEdit ? '/admin/karya/' + form.id : '{{ route('admin.karya.store') }}'"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-4">
        @csrf
        <template x-if="isEdit">
          <input type="hidden" name="_method" value="PUT">
        </template>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Karya</label>
          <input type="text" name="judul" x-model="form.title" required placeholder="Contoh: Sistem Absensi & Tiket Event" class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
        </div>

        <!-- Pilihan Bulan & Tahun -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1.5">Bulan &amp; Tahun</label>
          <input type="hidden" name="bulan_tahun" :value="form.date">
          <div class="grid grid-cols-2 gap-3">
            <select x-model="selectedMonth" @change="syncDate()" required class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
              <option value="" disabled>Pilih Bulan</option>
              <template x-for="m in months" :key="m">
                <option :value="m" x-text="m"></option>
              </template>
            </select>
            <select x-model="selectedYear" @change="syncDate()" required class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
              <option value="" disabled>Pilih Tahun</option>
              <template x-for="y in years" :key="y">
                <option :value="y" x-text="y"></option>
              </template>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi</label>
          <textarea name="deskripsi" x-model="form.desc" rows="3" required placeholder="Jelaskan fitur utama project ini..." class="w-full px-4 py-2.5 rounded-xl border border-blue-100 bg-blue-50/30 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition"></textarea>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1.5">Gambar Thumbnail <span class="font-normal text-slate-400">(Maks. 2MB)</span></label>
          <input type="file" name="gambar" accept="image/*" @change="previewFile($event)" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#eaf4ff] file:text-blue-700 hover:file:bg-[#dceeff] file:transition">
          <template x-if="form.img">
            <img :src="form.img" alt="Preview" class="mt-3 w-full h-36 object-cover rounded-2xl border border-blue-100">
          </template>
        </div>

        <div class="pt-4 flex items-center gap-3">
          <button type="button" @click="modalOpen = false" class="flex-1 py-2.5 rounded-full border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 active:scale-[0.98] transition">
            Batal
          </button>
          <button type="submit" class="flex-1 py-2.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold active:scale-[0.98] transition">
            Simpan Karya
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL KONFIRMASI HAPUS -->
  <div
    x-show="deleteModal"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs">
    <div
      @click.away="deleteModal = false"
      x-show="deleteModal"
      x-transition:enter="transition ease-out duration-250"
      x-transition:enter-start="opacity-0 scale-95 translate-y-2"
      x-transition:enter-end="opacity-100 scale-100 translate-y-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 scale-100"
      x-transition:leave-end="opacity-0 scale-95"
      class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl border border-blue-100 text-center">
      <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4">
        <i data-lucide="trash-2" class="w-6 h-6"></i>
      </div>
      <h3 class="text-lg font-bold text-slate-900">Hapus Karya Ini?</h3>
      <p class="mt-1.5 text-xs text-slate-500">Data karya yang dihapus tidak akan tampil lagi di halaman utama.</p>
      <div class="mt-6 flex items-center gap-3">
        <button type="button" @click="deleteModal = false" class="flex-1 py-2.5 rounded-full border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 active:scale-[0.98] transition">
          Batal
        </button>
        <form :action="'/admin/karya/' + selectedId" method="POST" class="flex-1">
          @csrf
          @method('DELETE')
          <button type="submit" class="w-full py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold active:scale-[0.98] transition">
            Ya, Hapus
          </button>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection