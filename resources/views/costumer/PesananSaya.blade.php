<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Pesanan Saya - SIP Jasa</title>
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
    <a href="{{ route('costumer.pesananSaya') }}" aria-current="page" class="mt-1.5 flex items-center gap-3 rounded-lg bg-brand-500 px-3 py-2 font-medium text-white">
      <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 3v2h6V3M8 10h8M8 14h8M8 18h5"/></svg>
      Pesanan Saya
      @if($pesananAktif->count() > 0)
      <span class="ml-auto grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white">{{ $pesananAktif->count() }}</span>
      @endif
    </a>
    <a href="{{ route('costumer.profile') }}" class="mt-1.5 flex items-center gap-3 rounded-lg px-3 py-2 font-medium text-ink-600 hover:bg-slate-50 hover:text-ink-900">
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

  <!-- Top bar -->
  <header class="sticky top-0 z-20 flex h-20 items-center gap-4 border-b border-slate-200 bg-white px-4 sm:px-8">
    <label for="menu-toggle" aria-label="Buka menu" class="grid h-9 w-9 shrink-0 cursor-pointer place-items-center rounded-lg border border-slate-200 lg:hidden">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </label>

    <div class="hidden shrink-0 leading-tight sm:block">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[11px] text-ink-600">
        <span aria-current="page" class="font-semibold text-brand-700">Pesanan Saya</span>
      </nav>
      <p class="mt-1 font-display text-base font-bold">Pesanan Saya</p>
    </div>

    <form action="{{ route('costumer.searchPesananSaya') }}" method="GET" role="search" class="relative mx-auto flex w-full max-w-[540px] items-center gap-2">
          @if (request()->filled('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
          @endif

          <div class="relative flex-1">
            <label for="search" class="sr-only">Cari pesanan</label>
            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-600">
              <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
              </svg>
            </span>
            <input id="search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari no. pesanan, nama mitra jasa..."
                  class="h-10 w-full rounded-full border border-brand-100 bg-brand-50 pl-11 pr-4 text-[13px] placeholder:text-ink-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
          </div>

        <button type="submit" aria-label="Cari"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-500 text-white transition hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
          </svg>
        </button>
        </form>

    <div class="flex shrink-0 items-center gap-3 sm:border-l sm:border-slate-200 sm:pl-5">
      <span class="hidden text-xs font-bold sm:block">{{ $pelanggan->nama_pelanggan }}</span>
      <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-700 text-white" aria-hidden="true"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg></span>
    </div>
  </header>

  <main class="px-4 pb-12 pt-8 sm:px-8">

    <!-- Judul -->
    <div class="border-b border-slate-200 pb-4">
      <div class="flex flex-wrap items-center gap-3">
        <h1 class="font-display text-4xl font-bold leading-tight tracking-tight">Pesanan Saya</h1>
      </div>
      <p class="mt-2 text-[15px] text-ink-600">Pantau progres pengerjaan teknisi secara real-time dan kelola riwayat transaksi Anda</p>
    </div>

    <!-- Tab status -->
    <nav aria-label="Status pesanan" class="mt-6 flex items-end gap-1 overflow-x-auto shadow-[inset_0_-1px_0_0_#e2e8f0] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
      <a href="{{ route('costumer.filterPesananSaya') }}" class="flex shrink-0 items-center gap-2 whitespace-nowrap border-b-[3px]  {{ request('status') == null ? 'border-brand-500 px-4 py-3 text-sm font-bold text-brand-600' : 'border-transparent px-4 py-3 text-sm font-semibold text-ink-600 transition hover:border-slate-300 hover:text-ink-900' }} focus-visible:rounded-t-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-500">
        Semua
        <span class="inline-grid h-5 min-w-5 place-items-center rounded-full {{ request('status') == null ? 'bg-brand-500 px-1.5 text-[11px] font-bold tabular-nums text-white' : 'bg-slate-100 px-1.5 text-[11px] font-bold tabular-nums text-ink-600' }}">{{ $pesananSemua }}</span>
      </a>
      <a href="{{ route('costumer.filterPesananSaya', ['status' => 'pending']) }}" class="flex shrink-0 items-center gap-2 whitespace-nowrap border-b-[3px]  {{ request('status') == 'pending' ? 'border-brand-500 px-4 py-3 text-sm font-bold text-brand-600' : 'border-transparent px-4 py-3 text-sm font-semibold text-ink-600 transition hover:border-slate-300 hover:text-ink-900' }} focus-visible:rounded-t-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-500">
        Menunggu Konfirmasi
        <span class="inline-grid h-5 min-w-5 place-items-center rounded-full {{ request('status') == 'pending' ? 'bg-brand-500 px-1.5 text-[11px] font-bold tabular-nums text-white' : 'bg-slate-100 px-1.5 text-[11px] font-bold tabular-nums text-ink-600' }}">{{ $pesananPending }}</span>
      </a>
      <a href="{{ route('costumer.filterPesananSaya', ['status' => 'diterima']) }}" class="flex shrink-0 items-center gap-2 whitespace-nowrap border-b-[3px]  {{ request('status') == 'diterima' ? 'border-brand-500 px-4 py-3 text-sm font-bold text-brand-600' : 'border-transparent px-4 py-3 text-sm font-semibold text-ink-600 transition hover:border-slate-300 hover:text-ink-900' }} focus-visible:rounded-t-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-500">
        Diterima
        <span class="inline-grid h-5 min-w-5 place-items-center rounded-full {{ request('status') == 'diterima' ? 'bg-brand-500 px-1.5 text-[11px] font-bold tabular-nums text-white' : 'bg-slate-100 px-1.5 text-[11px] font-bold tabular-nums text-ink-600' }}">{{ $pesananDiterima }}</span>
      </a>
      <!-- Tab aktif -->
      <a href="{{ route('costumer.filterPesananSaya', ['status' => 'proses']) }}" aria-current="page" class="flex shrink-0 items-center gap-2 whitespace-nowrap border-b-[3px]  {{ request('status') == 'proses' ? 'border-brand-500 px-4 py-3 text-sm font-bold text-brand-600' : 'border-transparent px-4 py-3 text-sm font-semibold text-ink-600 transition hover:border-slate-300 hover:text-ink-900' }} focus-visible:rounded-t-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-500">
        Sedang Dikerjakan
        <span class="inline-grid h-5 min-w-5 place-items-center rounded-full {{ request('status') == 'proses' ? 'bg-brand-500 px-1.5 text-[11px] font-bold tabular-nums text-white' : 'bg-slate-100 px-1.5 text-[11px] font-bold tabular-nums text-ink-600' }}">{{ $pesananProses }}</span>
      </a>
      <a href="{{ route('costumer.filterPesananSaya', ['status' => 'selesai']) }}" class="flex shrink-0 items-center gap-2 whitespace-nowrap border-b-[3px]  {{ request('status') == 'selesai' ? 'border-brand-500 px-4 py-3 text-sm font-bold text-brand-600' : 'border-transparent px-4 py-3 text-sm font-semibold text-ink-600 transition hover:border-slate-300 hover:text-ink-900' }} focus-visible:rounded-t-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-500">
        Selesai
        <span class="inline-grid h-5 min-w-5 place-items-center rounded-full {{ request('status') == 'selesai' ? 'bg-brand-500 px-1.5 text-[11px] font-bold tabular-nums text-white' : 'bg-slate-100 px-1.5 text-[11px] font-bold tabular-nums text-ink-600' }}">{{ $pesananSelesai }}</span>
      </a>
      <a href="{{ route('costumer.filterPesananSaya', ['status' => 'dibatalkan']) }}" class="flex shrink-0 items-center gap-2 whitespace-nowrap border-b-[3px]  {{ request('status') == 'dibatalkan' ? 'border-brand-500 px-4 py-3 text-sm font-bold text-brand-600' : 'border-transparent px-4 py-3 text-sm font-semibold text-ink-600 transition hover:border-slate-300 hover:text-ink-900' }} focus-visible:rounded-t-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-500">
        Dibatalkan
        <span class="inline-grid h-5 min-w-5 place-items-center rounded-full {{ request('status') == 'dibatalkan' ? 'bg-brand-500 px-1.5 text-[11px] font-bold tabular-nums text-white' : 'bg-slate-100 px-1.5 text-[11px] font-bold tabular-nums text-ink-600' }}">{{ $pesananDibatalkan }}</span>
      </a>
    </nav>

    <div class="mt-6 space-y-6">

    @forelse( $pesananSaya as $pesanan)
      <!-- Pesanan 1: sedang dikerjakan -->
      <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/70" aria-label="Pesanan Cuci AC Split Standar 1 PK">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-6 py-5">
          @if($pesanan->status === 'pending')
          <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700"><span class="h-2 w-2 rounded-full bg-amber-500"></span>Pending</span>
          @elseif($pesanan->status === 'diterima')
          <span class="inline-flex items-center gap-2 rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700"><span class="h-2 w-2 rounded-full bg-indigo-500"></span>Diterima</span>
          @elseif($pesanan->status === 'proses')
          <span class="inline-flex items-center gap-2 rounded-full bg-brand-100 px-3 py-1 text-xs font-bold text-brand-700"><span class="h-2 w-2 rounded-full bg-brand-500"></span>Diproses</span>
          @elseif($pesanan->status === 'dibatalkan')
          <span class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700"><span class="h-2 w-2 rounded-full bg-red-500"></span>Ditolak/Dibatalkan</span>
          @else
          <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>Selesai</span>
          @endif
          <p class="flex items-center gap-2 text-[13px] text-ink-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>{{ $pesanan->tanggal_pengerjaan?->translatedFormat('d F Y') }}, {{ $pesanan->jam_kedatangan }}</p>
        </div>

        <div class="p-6">
          <div class="flex flex-col gap-6 lg:flex-row">
            <div class="flex flex-1 gap-4">
              <img src="{{ asset('storage/'. $pesanan->layananJasa->foto_layanan) }}" alt="" class="h-[124px] w-24 shrink-0 rounded-xl object-cover">
              <div class="min-w-0 flex-1">
                <p class="flex flex-wrap items-center gap-2 text-[13px] text-ink-600">
                  <span class="rounded bg-brand-50 px-2 py-0.5 text-[11px] font-bold text-brand-700">{{ $pesanan->kategori->nama_kategori }}</span>
                </p>
                <h2 class="mt-1.5 font-display text-[22px] font-bold leading-snug">{{ $pesanan->layananJasa->nama_layanan }}</h2>
                <p class="mt-1 text-sm font-bold">
                  <span class="flex gap-1">
                  {{ $pesanan->layananJasa->mitra->nama_usaha }}
                    @if ($pesanan->layananJasa->mitra->status_langganan === 'pro' || $pesanan->layananJasa->mitra->status_langganan === 'pro' )
                    <svg class="h-4 w-4 shrink-0 text-blue-500" viewBox="0 0 24 24" fill="currentColor" title="Mitra Berlangganan">
                      <path d="M22.5 12.5c0-1.58-.875-2.95-2.148-3.6.154-.435.238-.905.238-1.4 0-2.21-1.79-3.99-4-3.99-.495 0-.965.084-1.4.238C14.55 2.475 13.18 1.6 11.6 1.6c-1.58 0-2.95.875-3.6 2.148-.435-.154-.905-.238-1.4-.238-2.21 0-3.99 1.79-3.99 4 0 .495.084.965.238 1.4C1.575 9.55.7 10.92.7 12.5c0 1.58.875 2.95 2.148 3.6-.154.435-.238.905-.238 1.4 0 2.21 1.79 3.99 4 3.99.495 0 .965-.084 1.4-.238 1.05 1.273 2.42 2.148 4 2.148 1.58 0 2.95-.875 3.6-2.148.435.154.905.238 1.4.238 2.21 0 3.99-1.79 3.99-4 0-.495-.084-.965-.238-1.4 1.273-1.05 2.148-2.42 2.148-4z"/>
                      <path d="m9.8 17.3-4.2-4.2 1.4-1.4 2.8 2.8 7.4-7.4 1.4 1.4-8.8 8.8z" fill="#ffffff"/>
                    </svg>
                    @endif
                  </span>
                </p>
                <p class="mt-3 flex items-center gap-2.5 rounded-lg border border-brand-100 bg-brand-50 px-3.5 py-2.5 text-[13px] text-ink-600"><span class="shrink-0"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10"/></svg></span><span><strong class="text-ink-900">Catatan:</strong> {{ $pesanan->catatan }}</span></p>
              </div>
            </div>

            <div class="border-t border-slate-200 pt-5 text-left lg:w-[300px] lg:shrink-0 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-1 lg:text-right">
              <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-600">Total Pembayaran</p>
              <p class="mt-1 font-display text-[30px] font-bold leading-tight text-mitra-700">Rp {{ number_format($pesanan->harga, 0, ',', '.') }}</p>
              <p class="mt-1 flex items-center gap-1.5 text-xs text-ink-600 lg:justify-end"><span class="text-mitra-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg></span>Tunai di Tempat (COD)</p>
              <p class="mt-3 flex items-center gap-1.5 text-[13px] text-ink-600 lg:justify-end"><span class="shrink-0 text-ink-500"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></span>{{ $pesanan->alamat }}</p>
            </div>
          </div>

          <!-- Progres pengerjaan -->
          @if($pesanan->status === 'pending')
          <section class="mt-6 rounded-2xl border border-brand-100 bg-brand-50 p-5" aria-labelledby="progres-1">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <h3 id="progres-1" class="font-display text-[17px] font-bold">Progres Pengerjaan</h3>
              <p class="flex items-center gap-1.5 text-[11px] font-bold text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8M21 3v5h-5M21 12a9 9 0 0 1-15.5 6.2L3 16M3 21v-5h5"/></svg>Update Terkini: Menunggu Konfirmasi Mitra Jasa</p>
            </div>

            <div class="mt-6 overflow-x-auto">
              <div class="relative min-w-[560px]">
                <span class="absolute left-0 right-0 top-[44px] h-1 rounded-full bg-slate-200" aria-hidden="true"></span>
                <span class="absolute left-0 top-[44px] h-1 w-[0%] rounded-full bg-emerald-800" aria-hidden="true"></span>

                <ol class="relative grid grid-cols-4 text-center">
                  <li>
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full border-2 border-brand-500 bg-white text-brand-700 ring-4 ring-brand-100">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <polyline points="12 6 12 12 16 14" />
                      </svg>
                    </span>
                    <p class="mt-3 text-[13px] font-bold">Menunggu Konfirmasi</p>
                  </li>

                  <li>
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-brand-100 text-slate-400">
                      <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m5 12 5 5 9-10" />
                      </svg>
                    </span>
                    <p class="mt-3 text-[13px] font-bold text-ink-400">Pesanan Diterima</p>
                  </li>

                  <li aria-current="step">
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-brand-100 text-slate-400">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.1-3.1a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z" />
                      </svg>
                    </span>
                    <p class="mt-3 text-[13px] font-bold text-ink-400">Sedang Dikerjakan</p>
                  </li>

                  <li>
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-brand-100 text-slate-400">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8.5 12 2.5 2.5 4.5-5" />
                      </svg>
                    </span>
                    <p class="mt-3 text-[13px] font-bold text-ink-400">Pekerjaan Selesai</p>
                  </li>
                </ol>
              </div>
            </div>
          </section>
          @elseif($pesanan->status === 'diterima')
          <section class="mt-6 rounded-2xl border border-brand-100 bg-brand-50 p-5" aria-labelledby="progres-1">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <h3 id="progres-1" class="font-display text-[17px] font-bold">Progres Pengerjaan</h3>
              <p class="flex items-center gap-1.5 text-[11px] font-bold text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8M21 3v5h-5M21 12a9 9 0 0 1-15.5 6.2L3 16M3 21v-5h5"/></svg>Update Terkini: Teknisi Menerima Pesanan</p>
            </div>

            <div class="mt-6 overflow-x-auto">
              <div class="relative min-w-[560px]">
                <span class="absolute left-0 right-0 top-[44px] h-1 rounded-full bg-slate-200" aria-hidden="true"></span>
                <span class="absolute left-0 top-[44px] h-1 w-[35%] rounded-full bg-emerald-800" aria-hidden="true"></span>

                <ol class="relative grid grid-cols-4 text-center">
                  <li>
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-emerald-800 text-white"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg></span>
                    <p class="mt-3 text-[13px] font-bold">Menunggu Konfirmasi</p>
                  </li>

                  <li>
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full border-2 border-brand-500 bg-white text-brand-700 ring-4 ring-brand-100">
                      <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m5 12 5 5 9-10" />
                      </svg>
                    </span>
                    <p class="mt-3 text-[13px] font-bold">Pesanan Diterima</p>
                  </li>

                  <li aria-current="step">
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-brand-100 text-slate-400">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.1-3.1a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z" />
                      </svg>
                    </span>
                    <p class="mt-3 text-[13px] font-bold text-ink-400">Sedang Dikerjakan</p>
                  </li>

                  <li>
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-brand-100 text-slate-400">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8.5 12 2.5 2.5 4.5-5" />
                      </svg>
                    </span>
                    <p class="mt-3 text-[13px] font-bold text-ink-400">Pekerjaan Selesai</p>
                  </li>
                </ol>
              </div>
            </div>
          </section>
          @elseif($pesanan->status === 'proses')
          <section class="mt-6 rounded-2xl border border-brand-100 bg-brand-50 p-5" aria-labelledby="progres-1">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <h3 id="progres-1" class="font-display text-[17px] font-bold">Progres Pengerjaan</h3>
              <p class="flex items-center gap-1.5 text-[11px] font-bold text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8M21 3v5h-5M21 12a9 9 0 0 1-15.5 6.2L3 16M3 21v-5h5"/></svg>Update Terkini: Teknisi Sedang Memproses</p>
            </div>

            <div class="mt-6 overflow-x-auto">
              <div class="relative min-w-[560px]">
                <span class="absolute left-0 right-0 top-[44px] h-1 rounded-full bg-slate-200" aria-hidden="true"></span>
                <span class="absolute left-0 top-[44px] h-1 w-[60%] rounded-full bg-emerald-800" aria-hidden="true"></span>

                <ol class="relative grid grid-cols-4 text-center">
                  <li>
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-emerald-800 text-white"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg></span>
                    <p class="mt-3 text-[13px] font-bold">Menunggu Konfirmasi</p>
                  </li>

                  <li>
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-emerald-800 text-white"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg></span>
                    <p class="mt-3 text-[13px] font-bold">Pesanan Diterima</p>
                  </li>

                  <li aria-current="step">
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full border-2 border-brand-500 bg-white text-brand-700 ring-4 ring-brand-100">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.1-3.1a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z" />
                      </svg>
                    </span>
                    <p class="mt-3 text-[13px] font-bold">Sedang Dikerjakan</p>
                  </li>

                  <li>
                    <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-brand-100 text-slate-400">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8.5 12 2.5 2.5 4.5-5" />
                      </svg>
                    </span>
                    <p class="mt-3 text-[13px] font-bold text-ink-400">Pekerjaan Selesai</p>
                  </li>
                </ol>
              </div>
            </div>
          </section>
          @elseif($pesanan->status === 'selesai')
          <section class="mt-6 rounded-2xl border border-emerald-200/80 bg-emerald-50/50 p-5" aria-labelledby="progres-selesai">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <h3 id="progres-selesai" class="font-display text-[17px] font-bold text-emerald-950">Progres Pengerjaan</h3>
              <p class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-700">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="12" r="9"/>
                  <path d="m8.5 12 2.5 2.5 4.5-5"/>
                </svg>
                Update Terkini: Pekerjaan Selesai
              </p>
            </div>

            <!-- Tampilan 1 Ikon Centang Hijau Besar di Tengah saat Selesai -->
            <div class="mt-6 flex flex-col items-center justify-center rounded-xl border border-emerald-200/80 bg-white px-4 py-7 text-center">
              <span class="grid h-16 w-16 place-items-center rounded-full bg-emerald-100 text-emerald-600 ring-8 ring-emerald-50">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="m5 12 5 5 9-10"/>
                </svg>
              </span>

              <p class="mt-4 font-display text-[16px] font-bold text-emerald-700">Pekerjaan Selesai</p>
              <p class="mt-1 max-w-md text-[12px] text-slate-500">
                Layanan telah selesai dikerjakan oleh teknisi. Terima kasih telah menggunakan SIP Jasa.
              </p>
            </div>
          </section>
          @elseif($pesanan->status === 'dibatalkan')
          <section class="mt-6 rounded-2xl border border-rose-100 bg-rose-50/50 p-5" aria-labelledby="progres-1">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <h3 id="progres-1" class="font-display text-[17px] font-bold text-rose-950">Progres Pengerjaan</h3>
              <p class="flex items-center gap-1.5 text-[11px] font-bold text-rose-700">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="12" r="10"/>
                  <line x1="12" y1="8" x2="12" y2="12"/>
                  <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                Update Terkini: Pesanan Ditolak/Dibatalkan
              </p>
            </div>

            <!-- Tampilan 1 Ikon Besar di Tengah saat Dibatalkan -->
            <div class="mt-6 flex flex-col items-center justify-center rounded-xl border border-rose-200/70 bg-white px-4 py-7 text-center">
              <span class="grid h-16 w-16 place-items-center rounded-full bg-rose-100 text-rose-600 ring-8 ring-rose-50">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
              </span>

              <p class="mt-4 font-display text-[16px] font-bold text-rose-700">Pesanan Ditolak/Dibatalkan</p>
              <p class="mt-1 max-w-md text-[12px] text-slate-500">
                Proses pengerjaan dihentikan karena pesanan telah ditolak/dibatalkan.
              </p>
            </div>
          </section>
          @endif
          <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-5">
            @if($pesanan->status === 'pending' ||$pesanan->status === 'diterima' ||$pesanan->status === 'proses')
            <button
              type="button"
              onclick="hubungiTeknisiWa(@js($rawPhone = $pesanan->mitra->no_telp), @js($namaUsaha = $pesanan->mitra->nama_usaha), @js($namaLayanan = $pesanan->layananJasa->nama_layanan))"
              class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-bold text-ink-900 shadow-sm transition hover:border-brand-500 hover:text-brand-700">
              <span class="text-brand-600">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
              </span>
              Hubungi Teknisi
          </button>
            @endif
            @if($pesanan->status === 'pending')
            <form action="{{ route('costumer.batalkanPesanan', $pesanan->id) }}" method="post">
              @csrf
              <button type="submit" class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-[13px] font-bold text-red-600 transition hover:bg-red-50"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m15 9-6 6M9 9l6 6"/></svg>Batalkan Pesanan</button>
            </form>
            @elseif($pesanan->status === 'selesai')
            <button class="inline-flex items-center gap-2 rounded-lg border border-blue-700 bg-white px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                <path d="M3 3v5h5" />
              </svg>
              Pesan Lagi
            </button>
            @endif
          </div>
        </div>
      </article>
      @empty
      <div class="mt-4 rounded-xl border border-slate-200 bg-white px-6 py-10 text-center">
        <p class="font-display text-sm font-bold text-ink-900">Belum ada pesanan</p>
        <p class="mt-1 text-xs text-ink-500">Belum ada data pesanan untuk status ini.</p>
        @if(request('status'))
          <a href="{{ route('costumer.filterPesananSaya') }}" class="mt-4 inline-block rounded-lg border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-ink-900 hover:bg-slate-50">
            Lihat Semua
          </a>
        @endif
      </div>
      @endforelse
    </div>
  </main>
</div>

<script>
function hubungiTeknisiWa(rawPhone, namaUsaha, namaLayanan) {
        if (!rawPhone) {
            alert('Nomor WhatsApp pemilik mitra belum tersedia.');
            return;
        }

        // Ambil angka saja, lalu ubah awalan 0 menjadi 62
        let digits = String(rawPhone).replace(/\D/g, '');
        if (digits.startsWith('0')) {
            digits = '62' + digits.slice(1);
        }

        if (!digits) {
            alert('Format nomor WhatsApp tidak valid.');
            return;
        }

        const pesan = `Halo ${namaUsaha}, saya ingin menanyakan terkait pesanan layanan ${namaLayanan}.`;
        const waUrl = `https://wa.me/${digits}?text=${encodeURIComponent(pesan)}`;

        // Buka tab baru untuk WhatsApp Web/Aplikasi
        window.open(waUrl, '_blank', 'noopener,noreferrer');
    }
</script>
</body>
</html>