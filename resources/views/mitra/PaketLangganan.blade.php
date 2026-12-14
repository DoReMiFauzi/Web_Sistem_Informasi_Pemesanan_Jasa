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
        <div class="inline-flex items-center gap-1.5">
          <p class="font-display text-xl font-semibold leading-tight">
            {{ $namaUsaha }}
          </p>
          @if($mitraProfile->status_langganan === 'pro' || $mitraProfile->status_langganan === 'bisnis')
          <svg class="h-5 w-5 shrink-0 text-blue-500" viewBox="0 0 24 24" fill="currentColor" aria-label="Terverifikasi" title="Terverifikasi">
            <path d="M22.5 12.5c0-1.58-.875-2.95-2.148-3.6.154-.435.238-.905.238-1.4 0-2.21-1.79-3.99-4-3.99-.495 0-.965.084-1.4.238C14.55 2.475 13.18 1.6 11.6 1.6c-1.58 0-2.95.875-3.6 2.148-.435-.154-.905-.238-1.4-.238-2.21 0-3.99 1.79-3.99 4 0 .495.084.965.238 1.4C1.575 9.55.7 10.92.7 12.5c0 1.58.875 2.95 2.148 3.6-.154.435-.238.905-.238 1.4 0 2.21 1.79 3.99 4 3.99.495 0 .965-.084 1.4-.238 1.05 1.273 2.42 2.148 4 2.148 1.58 0 2.95-.875 3.6-2.148.435.154.905.238 1.4.238 2.21 0 3.99-1.79 3.99-4 0-.495-.084-.965-.238-1.4 1.273-1.05 2.148-2.42 2.148-4z"/>
            <path d="m9.8 17.3-4.2-4.2 1.4-1.4 2.8 2.8 7.4-7.4 1.4 1.4-8.8 8.8z" fill="#ffffff"/>
          </svg>
          @endif
        </div>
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

      <!-- Gratis -->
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
            @if ($mitraProfile->status_langganan === 'gratis')
            <button type="button" disabled class="w-full cursor-not-allowed rounded-lg bg-slate-100 px-4 py-2.5 text-[13px] font-bold text-slate-400">Paket Saat Ini</button>
            @else
            <button
              type="button"
              data-open-paket-modal
              data-paket="gratis"
              data-nama="Mitra Gratis"
              data-harga="Rp 0"
              data-periode="Gratis"
              class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
            >
              Pilih Paket Gratis
            </button>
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
          <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span>Maksimal <strong class="text-ink-900">3 layanan aktif</strong> di katalog jasa</span></li>
          <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Lencana <strong class="text-ink-900">Centang Biru Terverifikasi</strong> di profil toko</span></li>
        </ul>

        <div class="mt-6 border-t border-slate-200 pt-5">
            @if ($mitraProfile->status_langganan === 'pro')
            <button type="button" disabled class="w-full cursor-not-allowed rounded-lg bg-slate-100 px-4 py-2.5 text-[13px] font-bold text-slate-400">Paket Saat Ini</button>
            @else
            <button
              type="button"
              data-open-paket-modal
              data-paket="pro"
              data-nama="Mitra Pro"
              data-harga="Rp 49.000"
              data-periode="Per bulan"
              class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
            >
              Pilih Paket Pro
            </button>
            @endif
        </div>
      </article>

      <!-- Bisnis -->
      <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
          <span class="rounded-md bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-emerald-700">Bisnis</span>
        </div>
        <h3 class="mt-5 font-display text-2xl font-bold">Mitra Bisnis</h3>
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
            @if ($mitraProfile->status_langganan === 'bisnis')
            <button type="button" disabled class="w-full cursor-not-allowed rounded-lg bg-slate-100 px-4 py-2.5 text-[13px] font-bold text-slate-400">Paket Saat Ini</button>
            @else
            <button
              type="button"
              data-open-paket-modal
              data-paket="bisnis"
              data-nama="Mitra Bisnis"
              data-harga="Rp 149.000"
              data-periode="Per bulan"
              class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
            >
              Pilih Paket Bisnis
            </button>
            @endif
        </div>
      </article>
    </section>
  </main>
</div>

<!-- ============ MODAL PEMBAYARAN LANGGANAN ============ -->
<div
  id="paketModal"
  class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-3 backdrop-blur-[2px]"
  role="dialog"
  aria-modal="true"
  aria-labelledby="modalPembayaranTitle"
>
  <div id="paketModalCard" class="w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
    <!-- Header Modal -->
    <div class="flex items-start justify-between border-b border-slate-100 px-5 py-3.5">
      <div>
        <h2 id="modalPembayaranTitle" class="text-base font-bold text-slate-900">Pembayaran Langganan Mitra</h2>
        <p class="text-xs text-slate-500">
          Paket dipilih: <span id="modalPaketNama" class="font-semibold text-slate-700">Mitra Pro</span>
          <span class="mx-1 text-slate-300">&bull;</span>
          <span id="modalPaketPeriode">Per bulan</span>
        </p>
      </div>
      <button
        type="button"
        id="closePaketModalBtn"
        aria-label="Tutup"
        class="grid h-7 w-7 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
      >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M18 6 6 18M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Body Modal -->
    <div class="grid gap-5 px-5 py-4 md:grid-cols-12 md:items-center">
      <!-- Kolom Kiri: Kartu QRIS -->
      <div class="md:col-span-5">
        <div class="rounded-xl border border-slate-200 bg-white p-3.5 shadow-2xs">
          <div class="mb-2.5 flex items-center justify-between gap-2">
            <span class="rounded bg-blue-600 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
              QRIS
            </span>
            <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">
              SIP JASA OFFICIAL
            </span>
          </div>

          <!-- Kotak QR Code -->
          <div class="rounded-lg border border-slate-100 bg-slate-50 p-2.5">
            <div class="mx-auto grid aspect-square w-full max-w-[170px] place-items-center rounded-md bg-white p-1.5 shadow-inner">
              <img src="{{ asset('assets/qrcode.jpeg') }}" alt="QRIS SIP Jasa" class="h-full w-full object-contain"> 
              <svg class="h-full w-full text-slate-900" viewBox="0 0 100 100" fill="currentColor" aria-label="QR Code Pembayaran">
                <path d="M4 4h24v24H4zm4 4v16h16V8zm4 4h8v8h-8zM72 4h24v24H72zm4 4v16h16V8zm4 4h8v8h-8zM4 72h24v24H4zm4 4v16h16V76zm4 4h8v8h-8z" />
                <path d="M34 6h6v6h-6zm10 0h4v10h-4zm8 4h6v6h-6zm-18 10h8v6h-8zm14 4h10v4H48zM34 34h8v6h-8zm14 0h6v8h-6zm12 0h8v6h-8zm14 0h6v6h-6zm6 0h10v8h-10zM6 34h6v10H6zm10 6h10v6H16zm-10 12h12v6H6zm16 2h6v12h-6zm12-12h10v6H34zm14 10h8v6h-8zm12-2h6v10h-6zm12 4h10v6H72zm14-4h10v10H86zM34 56h6v10h-6zm10 8h10v6H44zm16-2h12v6H60zm16 6h8v6H76zm10 2h10v8H86zM34 74h10v6H34zm14 0h6v10h-6zm10 4h10v6H58zm16 2h12v6H74zM34 86h6v10h-6zm10 4h12v6H44zm18-2h8v8h-8zm14 2h20v6H76z" />
              </svg>
            </div>
          </div>

          <div class="my-2.5 border-t border-slate-100"></div>

          <!-- Total Pembayaran -->
          <div class="text-center">
            <p class="text-[11px] font-medium text-slate-500">Total Pembayaran</p>
            <p id="modalPaketHarga" class="mt-0.5 text-xl font-extrabold tracking-tight text-emerald-600">-</p>
            <p class="mt-0.5 text-[10px] text-slate-400">Nominal QRIS sesuaikan dengan paket</p>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Langkah-Langkah Pembayaran -->
      <div class="md:col-span-7">
        <h3 class="text-sm font-bold text-slate-900">Langkah-Langkah Pembayaran</h3>
        <p class="mt-0.5 text-xs text-slate-500">
          Ikuti panduan berikut untuk mengaktifkan paket langganan Anda.
        </p>

        <ol class="mt-3.5 space-y-3">
          <li class="flex items-start gap-2.5">
            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700">
              1
            </span>
            <div>
              <h4 class="text-xs font-bold text-slate-900">Buka Aplikasi Pembayaran</h4>
              <p class="text-xs leading-snug text-slate-500">
                Buka Mobile Banking atau e-Wallet (GoPay, OVO, DANA, ShopeePay) yang mendukung QRIS.
              </p>
            </div>
          </li>

          <li class="flex items-start gap-2.5">
            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700">
              2
            </span>
            <div>
              <h4 class="text-xs font-bold text-slate-900">Scan QR Code di Sebelah Kiri</h4>
              <p class="text-xs leading-snug text-slate-500">
                Arahkan kamera ke kode QR. Nominal pembayaran akan otomatis sesuai dengan harga paket.
              </p>
            </div>
          </li>

          <li class="flex items-start gap-2.5">
            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700">
              3
            </span>
            <div>
              <h4 class="text-xs font-bold text-slate-900">Periksa &amp; Selesaikan Pembayaran</h4>
              <p class="text-xs leading-snug text-slate-500">
                Pastikan penerima adalah <strong class="font-semibold text-slate-700">SIP JASA OFFICIAL</strong>, lalu konfirmasi transaksi Anda.
              </p>
            </div>
          </li>

          <li class="flex items-start gap-2.5">
            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700">
              4
            </span>
            <div>
              <h4 class="text-xs font-bold text-slate-900">Kirim Bukti Pembayaran via WhatsApp</h4>
              <p class="text-xs leading-snug text-slate-500">
                Simpan atau screenshot resi berhasil, lalu kirim ke admin melalui tombol di bawah ini.
              </p>
            </div>
          </li>
        </ol>
      </div>
    </div>

    <!-- Footer Modal -->
    <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/50 px-5 py-3">
      <button
        type="button"
        id="cancelPaketModalBtn"
        class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
      >
        Batal
      </button>

      <a
        id="modalWaBtn"
        href="https://wa.me/6281214960561"
        target="_blank"
        rel="noopener noreferrer"
        class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700"
      >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5L2 22l5.172-1.359c1.484.812 3.156 1.234 4.859 1.234 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-1.984 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.312-4.984-4.344-5.141-4.547-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.062-2.516c.281-.297.609-.375.812-.375.203 0 .406.016.594.016.188 0 .453-.078.703.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.328-.312.516-.156.188-.328.422-.469.562-.156.156-.328.328-.141.641.188.312.828 1.359 1.781 2.203 1.219 1.094 2.25 1.438 2.562 1.594.312.156.5.125.688-.078.188-.203.797-.922 1.016-1.234.219-.312.422-.266.719-.156.297.109 1.891.891 2.219 1.047.328.156.547.234.625.375.078.141.078.812-.172 1.516z" />
        </svg>
        Kirim Bukti Pembayaran via WA
      </a>
    </div>
  </div>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('paketModal');
  const modalCard = document.getElementById('paketModalCard');
  const openButtons = document.querySelectorAll('[data-open-paket-modal]');
  const closeBtn = document.getElementById('closePaketModalBtn');
  const cancelBtn = document.getElementById('cancelPaketModalBtn');

  const namaEl = document.getElementById('modalPaketNama');
  const periodeEl = document.getElementById('modalPaketPeriode');
  const hargaEl = document.getElementById('modalPaketHarga');
  const waBtn = document.getElementById('modalWaBtn');

  const waNumber = '6281936339561'; // Ganti dengan nomor WhatsApp admin SIP Jasa
  const namaUsaha = @json($namaUsaha);

  function openModal(btn) {
    const nama = btn.dataset.nama || 'Mitra Pro';
    const harga = btn.dataset.harga || 'Rp 49.000';
    const periode = btn.dataset.periode || 'Per bulan';

    namaEl.textContent = nama;
    periodeEl.textContent = periode;
    hargaEl.textContent = harga;
    const hari = @json($hariIni->translatedFormat('d F Y'));
    const satuBulan = @json($satuBulan->translatedFormat('d F Y'));

    const pesan = `Halo Admin SIP Jasa, saya ingin konfirmasi pembayaran langganan *${nama}* (${harga}) untuk usaha *${namaUsaha}*, dengan jangka waktu dari tanggal *${hari}* - *${satuBulan}*.`;
    waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(pesan)}`;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
  }

  function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  }

  openButtons.forEach((btn) => {
    btn.addEventListener('click', () => openModal(btn));
  });

  closeBtn.addEventListener('click', closeModal);
  cancelBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', (e) => {
    if (!modalCard.contains(e.target)) {
      closeModal();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
      closeModal();
    }
  });
});
</script>

</body>
</html>