<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Profil &amp; Alamat - SIP Jasa</title>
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
        brand: { 50: '#eff4ff', 100: '#dbe6fe', 500: '#2563eb', 600: '#1d5be0', 700: '#0b4bc9' },
        mitra: { 50: '#e8f7ef', 600: '#0f7a4f', 700: '#0b6a43' },
        ink: { 900: '#0f172a', 600: '#475569', 500: '#64748b', 400: '#94a3b8' }
      }
    }
  }
}
</script>
<style>
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { scrollbar-width: none; }
</style>
</head>
<body class="min-h-screen bg-[#f6f8fd] font-sans text-ink-900 antialiased">

<!-- Menu mobile tanpa JavaScript. Urutan input, label, aside harus tetap berurutan agar "peer" bekerja. -->
<input type="checkbox" id="menu-toggle" class="peer sr-only">
<label for="menu-toggle" aria-hidden="true" class="fixed inset-0 z-30 hidden bg-black/40 peer-checked:block lg:hidden"></label>

<!-- ============ SIDEBAR ============ -->
<aside class="fixed inset-y-0 left-0 z-40 flex w-[288px] -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 peer-checked:translate-x-0 lg:translate-x-0" aria-label="Navigasi pelanggan">
  <div class="flex h-20 items-center gap-3 border-b border-slate-200 px-6">
    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-500 text-white">
        <img src="{{ asset('assets/icon-sipjasa-solid.svg') }}" alt="Logo SIP Jasa" class="h-10 w-10">
    </span>
    <span class="font-display text-lg font-semibold text-brand-600">SIP JASA</span>
  </div>

  <nav class="flex-1 overflow-y-auto px-4 pt-6 text-[15px]">
    <p class="mb-3 px-2 text-[11px] font-semibold uppercase tracking-[0.1em] text-ink-500">Menu Utama</p>

    <a href="{{ route('costumer.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium text-ink-600 hover:bg-slate-50 hover:text-ink-900">
      <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <a href="{{ route('costumer.pesananSaya') }}" aria-current="page" class="mt-1.5 flex items-center gap-3 rounded-lg px-3 py-2 font-medium text-ink-600">
      <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 3v2h6V3M8 10h8M8 14h8M8 18h5"/></svg>
      Pesanan Saya
      @if($pesananAktif->count() > 0)
      <span class="ml-auto grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white">{{ $pesananAktif->count() }}</span>
      @endif

    <a href="{{ route('costumer.profile') }}" aria-current="page" class="mt-1.5 flex items-center gap-3 rounded-lg bg-brand-500 px-3 py-2.5 font-medium text-white">
      <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
      Profil &amp; Alamat
    </a>
  </nav>

  <div class="border-t border-slate-200 p-4">
    <div class="rounded-xl border border-brand-100 bg-brand-50 p-3">
      <p class="flex items-center gap-1.5 text-xs font-bold text-brand-700">
        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
        Alamat Utama
      </p>
      <p class="mt-1 text-[13px] leading-snug text-ink-900">{{ $pelanggan->alamat ?? 'Alamat belum ditambahkan' }}</p>
      <p class="mt-1 text-[11px] text-ink-600">(Alamat Utama Pengguna)</p>
    </div>
    <form action="{{ route('costumer.logout') }}" method="POST" class="mt-4">
      <button type="submit" class="flex items-center w-full gap-3 rounded-lg px-3 py-2 text-[15px] font-medium text-red-600 hover:bg-red-50">
        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        Keluar Akun
      </button>
    </form>
  </div>
</aside>

<!-- ============ KONTEN ============ -->
<div class="lg:pl-[288px]">
  <main class="mx-auto max-w-4xl px-4 pb-12 pt-6 sm:px-8 sm:pt-10">

    <!-- Tombol menu (hanya layar kecil) -->
    <label for="menu-toggle" aria-label="Buka menu" class="mb-4 grid h-9 w-9 cursor-pointer place-items-center rounded-lg border border-slate-200 bg-white lg:hidden">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </label>

    <!-- Judul -->
    <p class="flex items-center gap-2 text-base uppercase tracking-[0.1em] text-brand-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21c0-3.5 3-6 7-6M17 14v1.5M17 20.5V22M13.5 17.5H12M22 17.5h-1.5M14.5 15l1 1M19.5 20l1 1M20.5 15l-1 1M15.5 20l-1 1"/><circle cx="17" cy="17.5" r="1.8"/></svg>Pengaturan Akun</p>
    <h1 class="mt-1 font-display text-[28px] font-bold leading-tight tracking-tight">Profil &amp; Alamat Tersimpan</h1>
    <p class="mt-1.5 max-w-xl text-[15px] leading-relaxed text-ink-600">Kelola informasi kontak dan detail domisili utama Anda untuk kemudahan penugasan teknisi SIP Jasa ke lokasi.</p>

    <!-- Form -->
    <form action="{{ route('costumer.updateProfile', $pelanggan->id) }}" method="POST" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80 sm:p-8">
        @csrf
        @method('PUT')
      <!-- Foto profil -->
      <div class="flex flex-col gap-5 border-b border-brand-100 pb-6 sm:flex-row sm:items-center">
        <div class="relative h-24 w-24 shrink-0">
          <div class="h-full w-full overflow-hidden rounded-full bg-gradient-to-br from-slate-500 to-slate-800">
            <!-- Ganti dengan: <img id="avatar-img" src="assets/avatar.jpg" alt="Foto Budi Santoso" class="h-full w-full object-cover"> -->
            <img id="avatar-img" alt="Foto profil" class="hidden h-full w-full object-cover">
            <span id="avatar-ini" class="grid h-full w-full place-items-center font-display text-3xl font-bold text-white" aria-hidden="true">BS</span>
          </div>
          {{-- <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="peer sr-only"> --}}
          <label for="foto" title="Unggah foto baru" class="absolute -bottom-0.5 -right-0.5 grid h-8 w-8 cursor-pointer place-items-center rounded-full border-2 border-white bg-brand-700 text-white shadow transition hover:bg-brand-600 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 4h-5L8 6H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-3z"/><circle cx="12" cy="13" r="3.5"/></svg></label>
        </div>

        <div>
          <h2 class="font-display text-xl font-bold leading-tight">{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}</h2>
          <p class="mt-1.5 text-[13px] text-ink-600">Format JPG, PNG atau WebP. Maksimal ukuran file 2 MB.</p>
          <p class="mt-2.5 flex items-center gap-2 text-xs font-bold">
            <label for="foto" class="cursor-pointer text-brand-700 hover:underline">Unggah Foto Baru</label>
            <span class="h-1 w-1 rounded-full bg-slate-300" aria-hidden="true"></span>
            <button type="button" id="hapus-foto" class="text-red-600 hover:underline">Hapus Foto</button>
          </p>
          {{-- <input type="hidden" name="hapus_foto" id="hapus_foto" value="0"> --}}
          <p id="foto-error" role="alert" class="mt-2 hidden text-xs font-medium text-red-600"></p>
        </div>
      </div>

      <!-- Data diri -->
      <div class="mt-6 space-y-5">
        <div>
          <label for="nama_lengkap" class="mb-2 block text-xs font-bold">Nama Lengkap <span class="text-red-600" aria-hidden="true">*</span></label>
          <div class="relative">
            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7z"/></svg></span>
            <input id="nama_lengkap" name="nama_pelanggan" type="text" required autocomplete="name" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" class="h-11 w-full rounded-xl border border-slate-100 bg-brand-50/40 pl-12 pr-4 text-sm shadow-sm shadow-slate-200/60 placeholder:text-ink-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
          </div>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
          <div>
            <label for="email" class="mb-2 block text-xs font-bold">Alamat Email <span class="text-red-600" aria-hidden="true">*</span></label>
            <div class="relative">
              <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
              <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email', $pelanggan->user->email)  }}" aria-describedby="email-hint" class="h-11 w-full rounded-xl border border-slate-100 bg-brand-50/40 pl-12 pr-4 text-sm shadow-sm shadow-slate-200/60 placeholder:text-ink-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>
            <p id="email-hint" class="mt-2 text-[11px] text-ink-600">Digunakan untuk bukti bayar &amp; tiket invoice digital.</p>
          </div>

          <div>
            <label for="no_wa" class="mb-2 block text-xs font-bold">Nomor WhatsApp / HP <span class="text-red-600" aria-hidden="true">*</span></label>
            <div class="relative">
              <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg></span>
              <input id="no_wa" name="no_telp" type="tel" inputmode="tel" required autocomplete="tel" value="{{ old('no_telp', $pelanggan->no_telp)  }}" aria-describedby="wa-hint" class="h-11 w-full rounded-xl border border-slate-100 bg-brand-50/40 pl-12 pr-4 text-sm shadow-sm shadow-slate-200/60 placeholder:text-ink-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>
            <p id="wa-hint" class="mt-2 text-[11px] text-ink-600">Teknisi akan berkoordinasi via nomor ini sebelum berangkat.</p>
          </div>
        </div>

        <div>
          <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
            <label for="alamat" class="text-xs font-bold">Alamat Lengkap &amp; Patokan Lokasi <span class="text-red-600" aria-hidden="true">*</span></label>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>Alamat Servis Utama</span>
          </div>
          <textarea id="alamat" name="alamat" rows="4" required autocomplete="street-address"
                    class="w-full resize-y rounded-xl border border-slate-100 bg-brand-50/40 px-4 py-3 text-sm leading-relaxed shadow-sm shadow-slate-200/60 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20" > {{ old('alamat', $pelanggan->alamat)  }}</textarea>
        </div>
      </div>

      <!-- Aksi -->
      <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-brand-100 pt-6">
        <a href="{{ route('costumer.profile') }}" class="inline-flex items-center rounded-xl bg-indigo-100 px-5 py-3 text-[15px] font-bold transition hover:bg-indigo-200">Batal</a>
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-6 py-3 font-display text-[15px] font-semibold text-white shadow-md shadow-brand-500/30 transition hover:bg-brand-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>Simpan Perubahan</button>
      </div>
    </form>
  </main>
</div>

<script>
  // Unggah / hapus foto profil: pratinjau + validasi
  const foto = document.getElementById('foto');
  const img = document.getElementById('avatar-img');
  const ini = document.getElementById('avatar-ini');
  const galat = document.getElementById('foto-error');
  const hapus = document.getElementById('hapus-foto');
  const hapusInput = document.getElementById('hapus_foto');

  function tampilkanInisial() {
    if (img && img.src) URL.revokeObjectURL(img.src);
    if (img) { img.removeAttribute('src'); img.classList.add('hidden'); }
    if (ini) ini.classList.remove('hidden');
  }

  if (foto && img && ini && galat) {
    foto.addEventListener('change', () => {
      const file = foto.files[0];
      galat.classList.add('hidden');
      if (!file) return;
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        galat.textContent = 'Format harus JPG, PNG, atau WebP.';
      } else if (file.size > 2 * 1024 * 1024) {
        galat.textContent = 'Ukuran foto maksimal 2 MB.';
      } else {
        if (img.src) URL.revokeObjectURL(img.src);
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        ini.classList.add('hidden');
        if (hapusInput) hapusInput.value = '0';
        return;
      }
      foto.value = '';
      galat.classList.remove('hidden');
    });
  }

  if (hapus) {
    hapus.addEventListener('click', () => {
      if (foto) foto.value = '';
      if (hapusInput) hapusInput.value = '1';
      if (galat) galat.classList.add('hidden');
      tampilkanInisial();
    });
  }
</script>
</body>
</html>