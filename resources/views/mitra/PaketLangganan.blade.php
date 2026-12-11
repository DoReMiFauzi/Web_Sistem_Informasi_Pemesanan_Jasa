<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Paket Berlangganan - SIP Jasa Mitra</title>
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
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2M2 13h20M10 13v2h4v-2"/></svg>
      Katalog Jasa Saya
    </a>
    <a href="{{ route('mitra.pesananMasuk') }}" class="mt-2 flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 hover:bg-side-hover hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg>
      Pesanan Masuk
      @if($pesananMasuk > 0)
      <span class="ml-auto mr-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white">{{ $pesananMasuk }}</span>
      @endif
    </a>
    <a href="{{ route('mitra.profileMitraJasa') }}" class="mt-2 flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 hover:bg-side-hover hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l1.5-5h15L21 9M3 9v11h18V9M3 9c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3M9 20v-5h6v5"/></svg>
      Profil Toko
    </a>
    <a href="{{ route('mitra.paketLangganan') }}" class="mt-2 flex items-center gap-3 rounded-lg bg-mitra-500 px-3 py-2.5 font-semibold text-white">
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

  <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-100 bg-white px-4 sm:px-6">
    <div class="flex items-center gap-3">
      <label for="menu-toggle" aria-label="Buka menu" class="grid h-9 w-9 shrink-0 cursor-pointer place-items-center rounded-lg border border-slate-200 lg:hidden">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </label>
      <div>
        <nav aria-label="Breadcrumb" class="flex items-center gap-1 text-[11px] text-ink-600">
          <span aria-current="page" class="font-medium text-brand-700">Paket Berlangganan</span>
        </nav>
        <p class="font-display text-xl font-semibold leading-tight">{{ $namaUsaha }}</p>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-700 text-white" aria-hidden="true">
        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
      </span>
      <div class="hidden leading-tight sm:block">
        <p class="font-display text-[15px] font-semibold">{{ $nama }}</p>
        <p class="text-[11px] text-ink-600">Mitra Penyedia</p>
      </div>
    </div>
  </header>

  <main class="px-4 pb-12 pt-8 sm:px-6">

    <!-- Judul -->
    <h1 class="font-display text-[28px] font-bold leading-tight tracking-tight">Paket Berlangganan Mitra</h1>
    <p class="mt-1 text-[13px] text-ink-600">Tingkatkan visibilitas toko, dapatkan lencana centang biru terverifikasi, dan kelola lebih banyak layanan.</p>

    <!-- Paket aktif -->
    <section class="mt-6 flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-5 sm:flex-row sm:items-center sm:justify-between" aria-label="Paket aktif">
      <div class="flex items-center gap-4">
        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-slate-100 text-ink-600"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4"/></svg></span>
        <div>
          <div class="flex flex-wrap items-center gap-2.5">
            <p class="text-xs font-semibold uppercase tracking-[0.08em] text-ink-600">Paket Aktif Saat Ini</p>
          </div>
          <h2 class="mt-1 font-display text-xl font-bold leading-tight">
            @if ($mitraProfile->status_langganan === 'bisnis')
            Paket Bisnis
            @elseif($mitraProfile->status_langganan === 'pro')
            Paket Pro
            @else
            Paket Gratis
            @endif
        </h2>
        </div>
      </div>

    </section>

    <!-- Pilihan paket -->
    <section class="mt-6 grid items-stretch gap-6 md:grid-cols-3" aria-label="Pilihan paket">

      <!-- Plus -->
      <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
          <span class="rounded-md bg-slate-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-slate-700">Gratis</span>
        </div>
        <h3 class="mt-5 font-display text-2xl font-bold">Mitra Gratis</h3>
        <p class="mt-1.5 text-[13px] leading-relaxed text-ink-600">Cocok untuk teknisi perorangan atau usaha jasa yang mulai menerima pesanan rutin.</p>
        <p class="mt-6 flex items-baseline gap-1"><span class="font-display text-3xl font-bold leading-none">Gratis</span></p>

        <ul class="mt-5 flex-1 space-y-3 border-t border-slate-200 pt-5 text-[13px] text-ink-600">
          <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span>Maksimal <strong class="text-ink-900">1 layanan aktif</strong> di katalog jasa</span></li>
        </ul>

        <div class="mt-6 border-t border-slate-200 pt-5">
            @if ($mitraProfile->status_langganan === 'gratis' )
            <button type="button" disabled class="w-full cursor-not-allowed rounded-lg bg-slate-100 px-4 py-2.5 text-[13px] font-bold text-slate-400">Paket Saat Ini</button>
            @else
            <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">Pilih Paket Gratis</button>
            @endif
        </div>
      </article>

      <!-- Pro -->
      <article class="relative flex flex-col rounded-2xl border-2 border-brand-500 bg-white p-6 shadow-lg shadow-brand-500/10" aria-label="Mitra Pro, paling populer">
        <span class="absolute -top-3 right-6 rounded-full bg-brand-500 px-3 py-1 text-[11px] font-bold text-white">Paling Populer</span>
        <div class="flex items-center justify-between">
          <span class="rounded-md bg-slate-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-slate-700">Pro</span>
        </div>
        <h3 class="mt-5 font-display text-2xl font-bold">Mitra Pro</h3>
        <p class="mt-1.5 text-[13px] leading-relaxed text-ink-600">Dirancang untuk bengkel &amp; penyedia jasa aktif yang ingin tampil di urutan teratas.</p>
        <p class="mt-6 flex items-baseline gap-1"><span class="font-display text-4xl font-bold leading-none">Rp 49.000</span><span class="text-[13px] text-ink-500">/ bulan</span></p>
        <p class="mt-2 text-[11px] text-ink-500">Ditagih bulanan &bull; Dapat dibatalkan kapan saja</p>

        <ul class="mt-5 flex-1 space-y-3 border-t border-slate-200 pt-5 text-[13px] text-ink-600">
          <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span>Maksimal <strong class="text-ink-900">3 layanan aktif</strong> di katalog jasa</span></li>
          <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Lencana <strong class="text-ink-900">Centang Biru Terverifikasi</strong> di profil toko</span></li>
        </ul>

        <div class="mt-6 border-t border-slate-200 pt-5">
            @if ($mitraProfile->status_langganan === 'pro' )
            <button type="button" disabled class="w-full cursor-not-allowed rounded-lg bg-slate-100 px-4 py-2.5 text-[13px] font-bold text-slate-400">Paket Saat Ini</button>
            @else
            <button type="button" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">Pilih Paket Pro</button>
            @endif
        </div>

      </article>

      <!-- Ultra -->
      <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
          <span class="rounded-md bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-emerald-700">Ultra</span>
          <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-[11px] font-bold text-brand-700">Centang Biru</span>
        </div>
        <h3 class="mt-5 font-display text-2xl font-bold">Mitra Ultra</h3>
        <p class="mt-1.5 text-[13px] leading-relaxed text-ink-600">Solusi lengkap untuk perusahaan jasa dengan banyak teknisi dan volume order tinggi.</p>
        <p class="mt-6 flex items-baseline gap-1"><span class="font-display text-3xl font-bold leading-none">Rp 149.000</span><span class="text-[13px] text-ink-500">/ bulan</span></p>
        <p class="mt-2 text-[11px] text-ink-500">Ditagih bulanan &bull; Termasuk dukungan prioritas</p>

        <ul class="mt-5 flex-1 space-y-3 border-t border-slate-200 pt-5 text-[13px] text-ink-600">
          <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span>Katalog layanan <strong class="text-ink-900">Tanpa Batas</strong></span></li>
          <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Lencana <strong class="text-ink-900">Centang Biru Terverifikasi</strong> di profil toko</span></li>
          <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span>Slot promosi unggulan di beranda pelanggan</span></li>
          <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span>Status layanan jasa otomatis disetujui tanpa menunggu konfirmasi admin</span></li>
        </ul>


        <div class="mt-6 border-t border-slate-200 pt-5">
            @if ($mitraProfile->status_langganan === 'bisnis' )
            <button type="button" disabled class="w-full cursor-not-allowed rounded-lg bg-slate-100 px-4 py-2.5 text-[13px] font-bold text-slate-400">Paket Saat Ini</button>
            @else
            <button type="button" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">Pilih Paket Bisnis</button>
            @endif
        </div>
      </article>
    </section>
  </main>
</div>

</body>
</html>