<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Pesanan Masuk - SIP Jasa Mitra</title>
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
<body class="min-h-screen bg-[#f1f5f9] font-sans text-ink-900 antialiased">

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
    <a href="{{ route('mitra.pesananMasuk') }}" aria-current="page" class="mt-2 flex items-center gap-3 rounded-lg bg-mitra-500 px-3 py-2.5 font-semibold text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg>
      Pesanan Masuk
      @if($pesananBaru > 0)
      <span class="ml-auto mr-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white">{{ $pesananBaru }}</span>
      @endif
    </a>
    <a href="{{ route('mitra.profileMitraJasa') }}" class="mt-2 flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 hover:bg-side-hover hover:text-white">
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
          <span aria-current="page" class="font-medium text-brand-700">Pesanan Masuk</span>
        </nav>
        <div class="inline-flex items-center gap-1.5">
          <p class="font-display text-xl font-semibold leading-tight">
            {{ $namaUsaha }}
          </p>          
          @if($mitraProfile->status_langganan === 'pro' ||$mitraProfile->status_langganan === 'bisnis' )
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

  <main class="px-4 pb-12 pt-8 sm:px-8">

    <!-- Judul -->
    <div>
      <h1 class="font-display text-[30px] font-bold leading-tight tracking-tight">Manajemen Pesanan Masuk</h1>
      <p class="mt-1 text-[13px] text-ink-600">Konfirmasi pesanan baru pelanggan dan perbarui progres pengerjaan secara real-time</p>
    </div>

    <!-- Ringkasan -->
    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan pesanan">
      <article class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
        <div class="min-w-0">
          <p class="text-[11px] font-bold uppercase leading-snug tracking-[0.08em] text-ink-600">Antrean Pesanan Baru</p>
          <p class="mt-1 font-display text-[28px] font-bold leading-tight">{{ $pesananBaru }} Pesanan</p>
          @if ($pesananBaru > 0)
          <p class="mt-1 flex items-center gap-1.5 text-[11px] font-semibold text-amber-700"><svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/></svg>Perlu konfirmasi segera</p>
          @endif
        </div>
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-500"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
      </article>
      <article class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
        <div class="min-w-0">
          <p class="text-[11px] font-bold uppercase leading-snug tracking-[0.08em] text-ink-600">Sedang Dikerjakan</p>
          <p class="mt-1 font-display text-[28px] font-bold leading-tight">{{ $pesananDiproses }} Layanan</p>
          @if($pesananDiproses > 0)
          <p class="mt-1 flex items-center gap-1.5 text-[11px] font-semibold text-brand-700">Teknisi di lokasi pelanggan</p>
          @endif
        </div>
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-500"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg></span>
      </article>
      <article class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
        <div class="min-w-0">
          <p class="text-[11px] font-bold uppercase leading-snug tracking-[0.08em] text-ink-600">Target Hari Ini</p>
          <p class="mt-1 font-display text-[28px] font-bold leading-tight">{{ $pesananSelesai->count() }} Selesai</p>
        </div>
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 12l4-3M8 12h.01M12 7v.01"/></svg></span>
      </article>
      <article class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
        <div class="min-w-0">
          <p class="text-[11px] font-bold uppercase leading-snug tracking-[0.08em] text-ink-600">Potensi Pendapatan</p>
          <p class="mt-1 font-display text-[28px] font-bold leading-tight">Rp {{ number_format($pesananSelesai->sum('harga'), 0, ',', '.') }}</p>
        </div>
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg></span>
      </article>
    </section>

    <!-- Daftar pesanan -->
    <section class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 sm:p-5" aria-label="Daftar pesanan">

      <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <nav class="flex gap-1 overflow-x-auto" aria-label="Status pesanan">

          <a href="{{ route('mitra.filterPesananMasuk', ['status' => 'pending']) }}" 
          class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg {{ request('status') == 'pending' ? 'bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm' : ' px-3.5 py-2 text-xs font-semibold text-ink-900 hover:bg-white' }}">
          Pesanan Baru<span class="rounded-full bg-slate-200/80 px-1.5 text-[10px] text-emerald-900">{{ $pesananBaru }}</span></a>
          
          <a href="{{ route('mitra.filterPesananMasuk', ['status' => 'diterima']) }}" 
          class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg {{ request('status') == 'diterima' ? 'bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm' : ' px-3.5 py-2 text-xs font-semibold text-ink-900 hover:bg-white' }}">
          Pesanan Diterima<span class="rounded-full bg-slate-200/80 px-1.5 text-[10px] text-emerald-900">{{ $pesananDiterima}}</span></a>

          <a href="{{ route('mitra.filterPesananMasuk', ['status' => 'proses']) }}" 
          class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg {{ request('status') == 'proses' ? 'bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm' : ' px-3.5 py-2 text-xs font-semibold text-ink-900 hover:bg-white' }}">
          Sedang Dikerjakan <span class="rounded-full bg-slate-200/80 px-1.5 text-[10px] text-emerald-900">{{ $pesananDiproses}}</span></a>

          <a href="{{ route('mitra.filterPesananMasuk', ['status' => 'selesai']) }}" 
          class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg {{ request('status') == 'selesai' ? 'bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm' : ' px-3.5 py-2 text-xs font-semibold text-ink-900 hover:bg-white' }}">
          Selesai <span class="rounded-full bg-slate-200/80 px-1.5 text-[10px] text-emerald-900">{{ $pesananSelesai->count()}}</span></a>

          <a href="{{ route('mitra.filterPesananMasuk', ['status' => 'dibatalkan']) }}" 
          class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg {{ request('status') == 'dibatalkan' ? 'bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm' : ' px-3.5 py-2 text-xs font-semibold text-ink-900 hover:bg-white' }}">
          Ditolak / Batal <span class="rounded-full bg-slate-200/80 px-1.5 text-[10px] text-emerald-900">{{ $pesananDibatalkan}}</span></a>
        </nav>

        <form action="{{ route('mitra.searchPesananMasuk') }}" method="GET" role="search" class="flex w-full flex-col gap-2 sm:flex-row sm:items-center lg:w-auto">
          @csrf
          <label for="search" class="sr-only">Cari pesanan</label>
          <div class="relative w-full lg:w-[288px]">
            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-500">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m21 21-4.3-4.3"/>
              </svg>
            </span>
            <input id="search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama / no. pesanan..."
              class="h-10 w-full rounded-lg border border-slate-200 bg-white pl-10 pr-3 text-xs placeholder:text-ink-500 focus:border-mitra-500 focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
          </div>

          <button
            type="submit"
            class="inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-mitra-500 px-4 text-xs font-semibold text-white shadow-sm transition hover:bg-mitra-600 focus:outline-none focus:ring-2 focus:ring-mitra-500/20"
          >
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="7"/>
              <path d="m21 21-4.3-4.3"/>
            </svg>
          </button>
        </form>
      </div>

      <div class="mt-4 space-y-4">
        @forelse ($pesanan as $item)
      <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/50" aria-label="Pesanan Cuci AC Split Standar (0.5 &ndash; 2 PK)">
        <div class="flex flex-wrap items-center justify-between gap-2">
        @if ($item->status === 'pending')
          <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-bold text-amber-800"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Menunggu Konfirmasi</span>
        @elseif ($item->status === 'diterima')
          <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3 py-1 text-[11px] font-bold text-brand-800"><span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>Pesanan Diterima</span>
        @elseif ($item->status === 'proses')
          <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3 py-1 text-[11px] font-bold text-brand-800"><span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>Pesanan Sedang Dikerjakan</span>
        @elseif ($item->status === 'dibatalkan')
            <span class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[11px] font-bold text-red-800"><span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>Pesanan Dibatalkan/Ditolak</span>
        @else
            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-800"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Pesanan Selesai</span>
        @endif
        <span class="rounded border border-brand-100 bg-brand-50 px-2.5 py-0.5 text-[11px] font-semibold text-brand-700">Tunai (COD)</span>
        </div>

        <div class="mt-4 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
          <div class="flex min-w-0 gap-4">
            <img src="{{ asset('storage/' . $item->layananJasa->foto_layanan) }}" alt="" class="h-16 w-16 shrink-0 rounded-lg object-cover">
            <div class="min-w-0">
              <span class="inline-block rounded bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-700">{{ $item->kategori->nama_kategori }}</span>
              <h2 class="mt-1 text-[15px] font-bold leading-snug">{{ $item->layananJasa->nama_layanan }}</h2>
              <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[13px] text-ink-600">
                <span class="flex items-center gap-1.5"><span class="text-ink-500"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg></span><span class="text-ink-900">{{ $item->pelanggan->nama_pelanggan }}</span> <span class="text-ink-500">({{ $item->pelanggan->no_telp }})</span></span>
              </p>
              <p class="mt-1 text-xs text-ink-600"><strong class="text-ink-900">{{ $item->tanggal_pengerjaan?->translatedFormat('d F Y') }}</strong> &bull; {{ $item->jam_kedatangan }}</p>
                <p class="mt-1 flex items-center gap-1.5 text-xs text-ink-600"><span class="text-red-500"><svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></span>{{ $item->alamat }}</p>
            </div>
          </div>

          @if($item->status === 'pending')
          <div class="shrink-0 lg:text-right">
            <p class="text-[10px] font-semibold uppercase tracking-[0.08em] text-ink-500">Total Tarif Jasa</p>
            <p class="font-display text-xl font-bold leading-tight text-emerald-700">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
            <div class="mt-3 flex flex-wrap items-center gap-2 lg:justify-end">
              <form action="{{ route('mitra.tolakPesanan', $item->id) }}" method="POST" onsubmit="return confirm('Tolak pesanan ini?')">
                @csrf
                <button type="submit" class="rounded-lg border border-red-200 bg-red-50/60 px-3.5 py-2 text-xs font-bold text-red-600 hover:bg-red-50">Tolak</button>
              </form>
              <form action="{{ route('mitra.terimaPesanan', $item->id) }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>Terima Pesanan</button>
              </form>
            </div>
          </div>
          @elseif($item->status === 'diterima')
          <div class="shrink-0 lg:text-right">
            <p class="text-[10px] font-semibold uppercase tracking-[0.08em] text-ink-500">Total Tarif Jasa</p>
            <p class="font-display text-xl font-bold leading-tight">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
            <form action="{{ route('mitra.kerjakanPesanan', $item->id) }}" method="POST" class="mt-3 flex flex-wrap items-center gap-2 lg:justify-end"> 
              @csrf
              <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>Mulai Kerjakan</button>
            </form>
          </div>
          @elseif($item->status === 'proses')
          <div class="shrink-0 lg:text-right">
            <p class="text-[10px] font-semibold uppercase tracking-[0.08em] text-ink-500">Total Tarif Jasa</p>
            <p class="font-display text-xl font-bold leading-tight">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
            <form action="{{ route('mitra.selesaikanPesanan', $item->id) }}" method="POST" class="mt-3 flex flex-wrap items-center gap-2 lg:justify-end"> 
              @csrf
              <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-green-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-green-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>Selesaikan Pekerjaan</button>
            </form>
          </div>
          @elseif($item->status === 'dibatalkan')
            <div class="shrink-0 lg:text-right">
                <p class="text-[10px] font-semibold uppercase tracking-[0.08em] text-ink-500">Total Tarif Jasa</p>
                <p class="font-display text-xl font-bold leading-tight text-red-700">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                <div class="mt-3 flex flex-wrap items-center gap-2 lg:justify-end">
                  <form action="{{ route('mitra.hapusPesanan', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pesanan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-bold text-red-600 shadow-sm transition hover:bg-red-50">
                      <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 6h18"/>
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                        <line x1="10" y1="11" x2="10" y2="17"/>
                        <line x1="14" y1="11" x2="14" y2="17"/>
                      </svg>
                      Hapus
                    </button>
                  </form>

                  <div class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="m5 12 5 5 9-10"/>
                    </svg>
                    Pesanan Dibatalkan/Ditolak
                  </div>
                </div>
            </div>
          @else
            <div class="shrink-0 lg:text-right">
                <p class="text-[10px] font-semibold uppercase tracking-[0.08em] text-ink-500">Total Tarif Jasa</p>
                <p class="font-display text-xl font-bold leading-tight text-emerald-700">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                <div class="mt-3 flex flex-wrap items-center gap-2 lg:justify-end">
                    <div class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>Pesanan Selesai</div>
                </div>
            </div>
          @endif 
        </div>
      </article>
      @empty
      <div class="rounded-xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm shadow-slate-200/50">
            <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-ink-500">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/>
                <path d="M9 8h6M9 12h6"/>
              </svg>
            </div>
            <h2 class="mt-3 font-display text-base font-bold text-ink-900">Belum Ada Pesanan</h2>
            <p class="mx-auto mt-1 max-w-sm text-xs leading-relaxed text-ink-500">
              Saat ini belum ada pesanan layanan jasa yang masuk atau sesuai dengan filter yang dipilih.
            </p>
          </div>
      @endforelse
      </div>

      <div class="mt-4 flex flex-col gap-3 border-t border-emerald-100 pt-4 text-xs text-ink-600 sm:flex-row sm:items-center sm:justify-between">
        <p>Menampilkan 1-3 dari 4 pesanan aktif</p>
        <nav aria-label="Paginasi" class="flex items-center gap-1.5">
          <span aria-disabled="true" class="rounded-lg border border-slate-200 bg-white/70 px-3.5 py-2 text-ink-400">Sebelumnya</span>
          <a href="#" aria-current="page" class="grid h-8 w-8 place-items-center rounded-lg bg-brand-700 font-bold text-white">1</a>
          <a href="#" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white font-medium hover:border-brand-500 hover:text-brand-700">2</a>
          <a href="#" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 font-medium text-ink-900 hover:border-brand-500 hover:text-brand-700">Selanjutnya</a>
        </nav>
      </div>
    </section>
  </main>
</div>

</body>
</html>