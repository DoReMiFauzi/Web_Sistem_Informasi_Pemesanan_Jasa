<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Profil Toko - SIP Jasa Mitra</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        display: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif']
      },
      colors: {
        side: { DEFAULT: '#1f2f4a', hover: '#293a58' },
        brand: { 50: '#eff4ff', 100: '#dbe6fe', 500: '#2563eb', 600: '#1d5be0', 700: '#0b4bc9' },
        mitra: { 50: '#e8f7ef', 400: '#6ee7b7', 500: '#128a5b', 600: '#0f7a4f', 700: '#0b6a43' },
        ink: { 900: '#0f172a', 600: '#475569', 500: '#64748b', 400: '#94a3b8' }
      }
    }
  }
}
</script>
</head>
<body class="min-h-screen bg-[#f6f8fd] font-sans text-ink-900 antialiased">

<!-- Menu mobile tanpa JavaScript. Urutan input, label, aside harus tetap berurutan agar "peer" bekerja. -->
<input type="checkbox" id="menu-toggle" class="peer sr-only">
<label for="menu-toggle" aria-hidden="true" class="fixed inset-0 z-30 hidden bg-black/50 peer-checked:block lg:hidden"></label>

<!-- ============ SIDEBAR ============ -->
<aside class="fixed inset-y-0 left-0 z-40 flex w-[256px] -translate-x-full flex-col bg-side text-slate-200 transition-transform duration-200 peer-checked:translate-x-0 lg:translate-x-0" aria-label="Navigasi mitra">
  <div class="flex items-center gap-3 px-6 pb-6 pt-6">
    <span class="grid h-10 w-10 place-items-center rounded-xl bg-white text-brand-500">
      <img src="{{ asset('assets/icon-sipjasa-green.svg') }}" alt="Logo SIP Jasa" class="h-10 w-10">
    </span>
    <span class="font-display text-[15px] font-semibold text-white">SIP JASA</span>
  </div>

  <nav class="flex-1 px-4 pt-3 text-[15px]">
    <p class="mb-3 px-2 text-[11px] font-semibold uppercase tracking-[0.1em] text-slate-300">Navigasi Mitra</p>

    <a href="{{ route('mitra.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 hover:bg-side-hover hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
      Dashboard
    </a>
    <a href="{{ route('mitra.katalogJasaMitra') }}" class="mt-2 flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 hover:bg-side-hover hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2M2 13h20M10 13v2h4v-2"/></svg>
      Katalog Jasa Saya
    </a>
    <a href="{{ route('mitra.pesananMasuk') }}" class="mt-2 flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 hover:bg-side-hover hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg>
      Pesanan Masuk
      @if($pesananBaru > 0)
      <span class="ml-auto mr-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white">{{ $pesananBaru }}</span>
      @endif
    </a>
    <a href="{{ route('mitra.profileMitraJasa') }}" aria-current="page" class="mt-2 flex items-center gap-3 rounded-lg bg-mitra-500 px-3 py-2.5 font-semibold text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l1.5-5h15L21 9M3 9v11h18V9M3 9c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3M9 20v-5h6v5"/></svg>
      Profil Toko
    </a>
    <a href="{{ route('mitra.paketLangganan') }}" class="mt-2 flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 hover:bg-side-hover hover:text-white">
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
    Paket Langganan
    </a>
  </nav>

  <form action="{{ route('mitra.logout') }}" method="POST" class="p-4 pb-6">
    @csrf
    <button type="submit" class="flex w-full items-center justify-start gap-2 rounded-lg px-3 py-2.5 text-[15px] font-medium text-rose-100 hover:bg-side-hover">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
      Keluar Akun
    </button>
  </form>
</aside>

<!-- ============ KONTEN ============ -->
<div class="lg:pl-[256px]">

  <!-- Top bar -->
  <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-100 bg-white px-4 sm:px-6">
    <div class="flex items-center gap-3">
      <label for="menu-toggle" aria-label="Buka menu" class="grid h-9 w-9 shrink-0 cursor-pointer place-items-center rounded-lg border border-slate-200 lg:hidden">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </label>
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-ink-600">
          <a href="#" class="hover:text-ink-900">Profil Toko</a>
          <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
          <span aria-current="page" class="font-medium text-brand-700">Edit Profil Toko</span>
        </nav>
        <p class="font-display text-xl font-semibold leading-tight">{{ old('nama_usaha', $mitraProfile->nama_usaha) }}</p>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-700 text-white" aria-hidden="true">
        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
      </span>
      <div class="hidden leading-tight sm:block">
        <p class="font-display text-[15px] font-semibold">{{ old('nama_mitra', $mitraProfile->nama_mitra) }}</p>
        <p class="text-[11px] text-ink-600">Mitra Penyedia</p>
      </div>
    </div>
  </header>

  <main class="px-4 pb-12 pt-8 sm:px-8">

    <!-- Judul -->
    <div class="border-b border-slate-200 pb-4">
      <h1 class="font-display text-[30px] font-bold leading-tight tracking-tight">Profil Toko</h1>
      <p class="mt-1 max-w-2xl text-sm leading-relaxed text-ink-600">Kelola informasi dasar toko jasa Anda agar pelanggan dapat mengenali dan menghubungi usaha Anda dengan mudah.</p>
    </div>

<!-- Kartu form -->
    <form action="{{ route('mitra.updateProfileMitraJasa', $mitraProfile->id) }}" method="POST" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80 lg:mx-8">
      @csrf
      @method('PUT')
      
      <!-- Identitas toko -->
      <div class="flex flex-col gap-5 border-b border-slate-200 pb-6 sm:flex-row sm:items-center">
        <div class="relative h-24 w-24 shrink-0">
          <div class="grid h-full w-full place-items-center overflow-hidden rounded-full bg-brand-700 font-display text-[40px] font-bold text-white">
            <img id="avatar-preview" alt="Foto profil toko" class="hidden h-full w-full object-cover">
            <span id="avatar-inisial">MJ</span>
          </div>
          <span class="absolute -bottom-0.5 -right-0.5 grid h-7 w-7 place-items-center rounded-full border-2 border-white bg-emerald-700 text-white" title="Terverifikasi">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4"/></svg>
          </span>
        </div>

        <div>
          <div class="flex flex-wrap items-center gap-2.5">
            <h2 class="font-display text-[22px] font-bold leading-tight">{{ old('nama_usaha', $mitraProfile->nama_usaha) }}</h2>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-100 px-2.5 py-1 text-[11px] font-bold text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4"/></svg>Mitra Terverifikasi</span>
          </div>
          <p class="mt-1.5 text-sm text-ink-600">Pemilik: <strong class="text-ink-900">{{ old('nama_mitra', $mitraProfile->nama_mitra) }}</strong></p>

          <input id="foto_profil" name="foto_profil" type="file" accept="image/jpeg,image/png" class="peer sr-only">
          <label for="foto_profil" class="mt-3 inline-flex cursor-pointer items-center gap-2 rounded-lg bg-brand-50 px-3.5 py-2 text-xs font-bold text-brand-700 transition hover:bg-brand-100 peer-focus-visible:ring-2 peer-focus-visible:ring-mitra-500"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 4h-5L8 6H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-3z"/><circle cx="12" cy="13" r="3.5"/></svg>Ubah Foto Profil</label>
          <p id="foto-error" role="alert" class="mt-2 hidden text-xs font-medium text-red-600"></p>
        </div>
      </div>

      <!-- Data toko -->
      <div class="grid gap-x-8 gap-y-5 pt-6 md:grid-cols-2">

        <div>
          <div class="mb-2 flex items-center justify-between">
            <label for="nama_toko" class="text-xs font-bold">Nama Toko</label>
            <span class="text-[11px] text-ink-500">Wajib diisi</span>
          </div>
          <div class="relative">
            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l1.5-5h15L21 9M3 9v11h18V9M3 9c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3M9 20v-5h6v5"/></svg></span>
            <input id="nama_toko" name="nama_usaha" type="text" required value="{{ old('nama_usaha', $mitraProfile->nama_usaha) }}" class="pl-11 pr-4 h-10 w-full rounded-lg border border-transparent bg-slate-50 text-sm text-ink-900 placeholder:text-ink-400 focus:border-mitra-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
          </div>
        </div>

        <div>
          <div class="mb-2 flex items-center justify-between">
            <label for="nama_pemilik" class="text-xs font-bold">Nama Pemilik Toko</label>
            <span class="text-[11px] text-ink-500">Wajib diisi</span>
          </div>
          <div class="relative">
            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7z"/></svg></span>
            <input id="nama_pemilik" name="nama_mitra" type="text" required value="{{ old('nama_mitra', $mitraProfile->nama_mitra) }}" autocomplete="name" class="pl-11 pr-4 h-10 w-full rounded-lg border border-transparent bg-slate-50 text-sm text-ink-900 placeholder:text-ink-400 focus:border-mitra-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
          </div>
        </div>

        <div>
          <div class="mb-2 flex items-center justify-between">
            <label for="email" class="text-xs font-bold">Email</label>
            <span class="text-[11px] text-ink-500">Aktif</span>
          </div>
          <div class="relative">
            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
            <input id="email" name="email" type="email" required value="{{ old('email', $mitraProfile->user->email) }}" autocomplete="email" class="pl-11 pr-4 h-10 w-full rounded-lg border border-transparent bg-slate-50 text-sm text-ink-900 placeholder:text-ink-400 focus:border-mitra-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
          </div>
        </div>

        <div>
          <div class="mb-2 flex items-center justify-between">
            <label for="no_wa" class="text-xs font-bold">Nomor WhatsApp / HP</label>
            <span class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>Aktif</span>
          </div>
          <div class="flex overflow-hidden rounded-lg bg-slate-50 focus-within:ring-2 focus-within:ring-mitra-500/20">
            <input id="no_wa" name="no_telp" type="tel" inputmode="tel" required value="{{ old('no_telp', $mitraProfile->no_telp) }}" autocomplete="tel-national" class="h-10 min-w-0 flex-1 border-0 bg-transparent px-4 text-sm focus:outline-none focus:ring-0">
          </div>
        </div>

        <!-- Jam operasional -->
        <fieldset class="md:col-span-2">
          <legend class="mb-3 text-xs font-bold">Jam Operasional (Buka / Tutup)</legend>
          <div class="grid gap-x-8 gap-y-4 md:grid-cols-2">
            <div>
              <label for="jam_buka" class="mb-2 block text-[11px] text-ink-600">Jam Buka</label>
              <div class="relative">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                <input id="jam_buka" name="jam_operasional_buka" type="time" required value="{{ old('jam_operasional_buka', $mitraProfile->jam_operasional_buka ?? '00:00') }}" class="pl-11 pr-14 font-semibold h-10 w-full rounded-lg border border-transparent bg-slate-50 text-sm text-ink-900 placeholder:text-ink-400 focus:border-mitra-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-ink-600">WIB</span>
              </div>
            </div>
            <div>
              <label for="jam_tutup" class="mb-2 block text-[11px] text-ink-600">Jam Tutup</label>
              <div class="relative">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="12" height="10" rx="2"/><path d="M7 11V8a3 3 0 0 1 6 0v3"/><circle cx="18" cy="18" r="3.5"/><path d="M18 16.5V18l1 .8"/></svg></span>
                <input id="jam_tutup" name="jam_operasional_tutup" type="time" required value="{{ old('jam_operasional_tutup', $mitraProfile->jam_operasional_tutup ?? '00:00') }}" class="pl-11 pr-14 font-semibold h-10 w-full rounded-lg border border-transparent bg-slate-50 text-sm text-ink-900 placeholder:text-ink-400 focus:border-mitra-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-ink-600">WIB</span>
              </div>
            </div>
          </div>
        </fieldset>

        <!-- Alamat toko -->
        <div class="md:col-span-2">
          <div class="mb-2 flex items-center justify-between">
            <label for="alamat" class="text-xs font-bold">Alamat Toko</label>
            <span class="text-[11px] text-ink-500">Wajib diisi</span>
          </div>
          <div class="relative">
            <span class="pointer-events-none absolute left-3.5 top-3.5 text-ink-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
            <textarea id="alamat" name="alamat" rows="3" required placeholder="Masukkan alamat lengkap toko..." class="w-full resize-y rounded-lg border border-transparent bg-slate-50 py-3 pl-11 pr-4 text-sm leading-relaxed text-ink-900 placeholder:text-ink-400 focus:border-mitra-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mitra-500/20">{{ old('alamat', $mitraProfile->alamat) }}</textarea>
          </div>
        </div>

        <div class="md:col-span-2">
          <div class="mb-2 flex items-center justify-between">
            <label for="deskripsi" class="text-xs font-bold">Deskripsi Toko</label>
            <span class="text-[11px] text-ink-500">Maks. 500 Karakter</span>
          </div>
          <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="500" class="w-full resize-y rounded-lg border border-transparent bg-slate-50 p-4 text-sm leading-relaxed focus:border-mitra-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-mitra-500/20">{{ old('deskripsi', $mitraProfile->deskripsi ?? 'Deskripsi belum diisi') }}</textarea>
        </div>
      </div>

      <!-- Aksi -->
      <div class="mt-6 flex items-center justify-end gap-3 border-t border-slate-200 pt-4">
        <a href="{{ route('mitra.profileMitraJasa') }}" class="inline-flex items-center rounded-lg bg-slate-100 px-5 py-3 text-xs font-bold transition hover:bg-slate-200">Batal</a>
        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-mitra-500 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-mitra-500/30 transition hover:bg-mitra-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-mitra-500"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h11l4 4v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M7 3v5h8V3M7 21v-7h10v7"/></svg>Simpan Perubahan</button>
      </div>
    </form>
  </main>
</div>


<script>
  // Pratinjau foto profil + validasi
  const foto = document.getElementById('foto_profil');
  const avatar = document.getElementById('avatar-preview');
  const inisial = document.getElementById('avatar-inisial');
  const galat = document.getElementById('foto-error');
  if (foto && avatar && inisial && galat) {
    foto.addEventListener('change', () => {
      const file = foto.files[0];
      galat.classList.add('hidden');
      if (!file) return;
      if (!['image/jpeg', 'image/png'].includes(file.type)) {
        galat.textContent = 'Format harus JPG atau PNG.';
      } else if (file.size > 5 * 1024 * 1024) {
        galat.textContent = 'Ukuran foto maksimal 5 MB.';
      } else {
        if (avatar.src) URL.revokeObjectURL(avatar.src);
        avatar.src = URL.createObjectURL(file);
        avatar.classList.remove('hidden');
        inisial.classList.add('hidden');
        return;
      }
      foto.value = '';
      galat.classList.remove('hidden');
    });
  }
</script>
</body>
</html>