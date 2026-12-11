<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Profil Toko - SIP Jasa Mitra</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<style>
  ::-webkit-scrollbar{
    display: none;
  }
</style>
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
  <main class="px-4 pb-12 pt-8 sm:px-8">

    <!-- Tombol menu (hanya layar kecil) -->
    <label for="menu-toggle" aria-label="Buka menu" class="mb-4 grid h-9 w-9 cursor-pointer place-items-center rounded-lg border border-slate-200 bg-white lg:hidden">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </label>

    <!-- Judul -->
    <div class="flex flex-col gap-3 border-b border-slate-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
      <div>
        <h1 class="font-display text-[28px] font-bold leading-tight tracking-tight">Profil Toko</h1>
        <p class="mt-1 text-sm text-ink-600">Informasi resmi dan kontak toko jasa Anda yang terdaftar pada sistem SIP Jasa.</p>
      </div>
      <a href="{{ route('mitra.editProfileMitraJasa', $mitraProfile->id) }}" class="inline-flex shrink-0 items-center gap-2 self-start rounded-lg bg-mitra-500 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-mitra-500/30 transition hover:bg-mitra-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-mitra-500"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit Profil Toko</a>
    </div>

<!-- Kartu profil -->
    <section class="mt-6 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/80 lg:mx-8" aria-label="Data toko">

      <div class="flex flex-col gap-5 border-b border-slate-200 pb-6 sm:flex-row sm:items-start">
        <div class="relative h-24 w-24 shrink-0">
          <div class="grid h-full w-full place-items-center rounded-full bg-gradient-to-br from-blue-500 to-brand-700 font-display text-4xl font-bold text-white" aria-hidden="true">MJ</div>
          <span class="absolute -bottom-0.5 -right-0.5 grid h-8 w-8 place-items-center rounded-full border-[3px] border-white bg-emerald-700 text-white" title="Terverifikasi"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4"/></svg></span>
        </div>

        <div class="sm:pt-1">
          <div class="flex flex-wrap items-center gap-2.5">
            <h2 class="font-display text-2xl font-bold leading-tight">{{ $mitraProfile->nama_usaha }}</h2>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-100 px-2.5 py-1 text-[11px] font-bold text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4"/></svg>Mitra Terverifikasi</span>
          </div>
          <p class="mt-2 flex items-center gap-2 text-sm text-ink-600"><span class="text-ink-500"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8.5" cy="11" r="2"/><path d="M5 16c.5-1.5 2-2 3.5-2s3 .5 3.5 2M14 10h4M14 14h4"/></svg></span>Pemilik: <strong class="text-ink-900">{{ $mitraProfile->nama_mitra }}</strong></p>
        </div>
      </div>

      <div class="mt-6 space-y-4">
        <div class="grid gap-4 md:grid-cols-2">
          <div class="rounded-xl border border-brand-100 bg-brand-50 p-4">
          <div class="flex items-center justify-between gap-2">
            <p class="flex items-center gap-2 text-[11px] text-ink-600"><span class="text-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l1.5-5h15L21 9M3 9v11h18V9M3 9c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3M9 20v-5h6v5"/></svg></span>Nama Toko</p>
          </div>
            <p class="mt-1.5 pl-6 font-display text-[17px] font-bold">{{ $mitraProfile->nama_usaha }}</p>
          </div>
          <div class="rounded-xl border border-brand-100 bg-brand-50 p-4">
          <div class="flex items-center justify-between gap-2">
            <p class="flex items-center gap-2 text-[11px] text-ink-600"><span class="text-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7z"/></svg></span>Nama Pemilik Toko</p>
          </div>
            <p class="mt-1.5 pl-6 font-display text-[17px] font-bold">{{ $mitraProfile->nama_mitra }}</p>
          </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
          <div class="rounded-xl border border-brand-100 bg-brand-50 p-4">
          <div class="flex items-center justify-between gap-2">
            <p class="flex items-center gap-2 text-[11px] text-ink-600"><span class="text-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>Email Toko</p>
            <span class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-800"><span class="h-1.5 w-1.5 rounded-full bg-emerald-700"></span>Terverifikasi</span>
          </div>
            <p class="mt-1.5 break-all pl-6 text-[15px] font-bold">{{ $mitraProfile->user->email }}</p>
          </div>
          <div class="rounded-xl border border-brand-100 bg-brand-50 p-4">
          <div class="flex items-center justify-between gap-2">
            <p class="flex items-center gap-2 text-[11px] text-ink-600"><span class="text-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>Nomor WhatsApp / HP</p>
            <span class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-800"><span class="h-1.5 w-1.5 rounded-full bg-emerald-700"></span>Aktif</span>
          </div>
            <p class="mt-1.5 pl-6 text-[15px] font-bold">{{ $mitraProfile->no_telp }}</p>
          </div>
        </div>

        <div class="rounded-xl border border-brand-100 bg-brand-50 p-4">
          <div class="flex items-center justify-between gap-2">
            <p class="flex items-center gap-2 text-[11px] text-ink-600"><span class="text-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>Jam Operasional</p>
          </div>
          <p class="mt-2 pl-6 font-display text-[17px] font-bold">{{ $mitraProfile->jam_operasional_buka ?? 'Jam Belum Ditambahkan' }} &ndash; {{ $mitraProfile->jam_operasional_tutup ?? 'Jam Belum Ditambahkan' }}</p>
        </div>

        <!-- Alamat Toko -->
        <div class="rounded-xl border border-brand-100 bg-brand-50 p-4">
          <div class="flex items-center justify-between gap-2">
            <p class="flex items-center gap-2 text-[11px] text-ink-600"><span class="text-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></span>Alamat Toko</p>
          </div>
          <p class="mt-2 pl-6 text-sm leading-relaxed">{{ $mitraProfile->alamat ?? 'Alamat Belum Ditambahkan' }}</p>
        </div>

        <div class="rounded-xl border border-brand-100 bg-brand-50 p-4">
          <div class="flex items-center justify-between gap-2">
            <p class="flex items-center gap-2 text-[11px] text-ink-600"><span class="text-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8M8 9h2"/></svg></span>Deskripsi Toko</p>
          </div>
          <p class="mt-2 pl-6 text-sm leading-relaxed">{{ $mitraProfile->deskripsi ?? 'Deskripsi Belum Ditambahkan' }}</p>
        </div>
      </div>
    </section>
  </main>
</div>

</body>
</html>