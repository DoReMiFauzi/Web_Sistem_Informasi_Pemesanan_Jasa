<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Data Mitra - SIP Jasa Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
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
        display: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace']
      },
      colors: {
        navy: { 900: '#0b1224', 800: '#121b30', 700: '#1a2540' },
        brand: { 50: '#eef3fd', 100: '#dbe6fe', 500: '#2563eb', 600: '#1d5be0', 700: '#0b4bc9' },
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

<div id="overlay" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

<!-- ============ SIDEBAR ============ -->
<aside class="fixed inset-y-0 left-0 z-40 flex w-[260px] -translate-x-full flex-col overflow-y-auto bg-navy-900 text-slate-400 transition-transform duration-200 peer-checked:translate-x-0 lg:translate-x-0" aria-label="Navigasi admin">
  <div class="flex items-center gap-3 px-8 pb-6 pt-6">
    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-500 text-white shadow-lg shadow-brand-500/40">
      <img src="{{ asset('assets/icon-sipjasa-solid.svg') }}" alt="Logo SIP Jasa" class="h-10 w-10">
    </span>
    <div class="leading-tight">
      <span class="block font-display text-[15px] font-bold text-white">SIP Jasa</span>
      <span class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-500">Admin</span>
    </div>
  </div>

  <nav class="flex-1 px-3 pb-6 text-[13px]">
    <p class="mb-3 mt-5 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-300">Operasional Utama</p>

    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium hover:bg-navy-800 hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 14l4-4"/><path d="M3.3 17a10 10 0 1 1 17.4 0"/><path d="M3.3 17h17.4"/></svg>
      Dashboard
    </a>

    <a href="{{ route('admin.approvalMitra') }}" class="mt-1 flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium hover:bg-navy-800 hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21c0-3.5 3-6 7-6M16 19l2 2 4-4"/></svg>
      Approval Mitra
        @if($totalMitraNonAktif > 0)
      <span class="ml-auto grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1.5 text-[11px] font-bold text-white">{{ $totalMitraNonAktif }}</span>
      @endif
    </a>

    <!-- Kelola Pengguna (aktif) + submenu: details/summary, tanpa JavaScript -->
    <details open class="group mt-2">
      <summary class="flex cursor-pointer list-none items-center gap-3 rounded-xl bg-brand-500 px-3 py-3 font-semibold text-white shadow-lg shadow-brand-500/30 [&::-webkit-details-marker]:hidden">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3"/><circle cx="5" cy="9" r="2"/><circle cx="19" cy="9" r="2"/><path d="M7 20c0-3 2.2-5 5-5s5 2 5 5M1 19c0-2 1.5-3.5 4-3.5M23 19c0-2-1.5-3.5-4-3.5"/></svg>
        Kelola Pengguna
        <svg class="ml-auto h-4 w-4 rotate-180 transition-transform group-open:rotate-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
      </summary>

      <ul class="relative ml-[17px] mt-2 space-y-1 border-l-2 border-brand-500 pl-[17px]">
        <li>
          <a href="{{ route('admin.dataPelanggan') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:text-white">
            <span class="h-1.5 w-1.5 rounded-full bg-slate-600"></span>
            Data Pelanggan
            <span class="ml-auto text-xs text-slate-500">{{ $totalPelanggan }}</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.dataMitra') }}" aria-current="page" class="flex items-center gap-3 rounded-lg bg-navy-800 px-3 py-2.5 font-medium text-white">
            <span class="h-2 w-2 rounded-full bg-brand-500 ring-4 ring-brand-500/25"></span>
            Data Mitra
            <span class="ml-auto rounded bg-brand-700/60 px-1.5 py-0.5 text-[11px] font-semibold text-brand-100">{{ $totalMitra }}</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.kategoriMitra') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:text-white">
            <span class="h-1.5 w-1.5 rounded-full bg-slate-600"></span>
            Kategori Layanan
            <span class="ml-auto text-xs text-slate-500">{{ $totalKategori }}</span>
          </a>
        </li>
      </ul>
    </details>


    <p class="mb-3 mt-8 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Lainnya</p>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
      <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 font-medium text-red-500 hover:bg-red-500/10">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        Keluar / Logout
      </button>
    </form>
  </nav>
</aside>

<!-- ============ KONTEN ============ -->
<div class="lg:pl-[260px]">

  <!-- Top bar -->
  <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-100 bg-white px-4 shadow-sm shadow-slate-200/70 sm:px-8">
    <div class="flex items-center gap-3">
      <label for="menu-toggle" aria-label="Buka menu" class="grid h-9 w-9 shrink-0 cursor-pointer place-items-center rounded-lg border border-slate-200 lg:hidden">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </label>
      <nav aria-label="Breadcrumb" class="hidden items-center gap-2 text-[13px] text-ink-500 sm:flex">
        <span>Kelola Pengguna</span>
        <span class="text-slate-300">/</span>
        <span aria-current="page" class="rounded-md border border-brand-100 bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">Data Mitra</span>
      </nav>
    </div>
  </header>

  <main class="space-y-5 px-4 pb-12 pt-8 sm:px-8">

    <!-- Judul -->
    <div>
      <div class="flex flex-wrap items-center gap-3">
        <h1 class="font-display text-[28px] font-bold leading-tight tracking-tight">Manajemen Data Mitra</h1>
      </div>
      <p class="mt-1 max-w-3xl text-sm text-ink-600">Pusat kendali database mitra penyedia, pemantauan status toko jasa, verifikasi identitas, dan tata kelola akun mitra.</p>
    </div>

    <!-- Kartu ringkasan -->
    <section class="grid gap-5 sm:grid-cols-3" aria-label="Ringkasan mitra">
      <article class="flex min-h-[150px] items-start justify-between rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-ink-400">Total Mitra</p>
          <p class="mt-2 font-display text-4xl font-bold leading-tight">{{ $totalMitra }}</p>
        </div>
        <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand-50 text-brand-500">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6M16 4.5a3.5 3.5 0 0 1 0 7M22 20c0-3-2-5-5-5.7"/></svg>
        </span>
      </article>

      <article class="flex min-h-[150px] items-start justify-between rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-ink-400">Mitra Aktif</p>
          <p class="mt-2 font-display text-4xl font-bold leading-tight">{{ $totalMitraAktif }}</p>
        </div>
        <span class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21c0-3.5 3-6 7-6M16 11l2 2 4-4"/></svg>
        </span>
      </article>

      <article class="flex min-h-[150px] items-start justify-between rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-ink-400">Akun Diblokir</p>
          <p class="mt-2 font-display text-4xl font-bold leading-tight text-red-600">{{ $totalMitraDiblokir }}</p>
        </div>
        <span class="grid h-11 w-11 place-items-center rounded-xl bg-red-50 text-red-500">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21c0-3.5 3-6 7-6 1.2 0 2.3.2 3.3.6M3 3l18 18"/></svg>
        </span>
      </article>
    </section>

<!-- Pencarian + filter + aksi -->
<section class="flex flex-col gap-4 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm shadow-slate-200/80 lg:flex-row lg:items-center" aria-label="Pencarian dan filter">

  <form action="{{ route('admin.searchDataMitra') }}" method="GET" role="search" class="flex w-full items-center gap-2 lg:flex-1">
    @csrf
    <label for="search" class="sr-only">Cari mitra</label>
    <div class="relative flex-1">
      <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      <input id="search" name="q" value="{{ request('q') }}" type="search" placeholder="Cari nama mitra, nama toko, nomor WhatsApp..."
             class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-3 text-[13px] placeholder:text-ink-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
    </div>

    <button type="submit" aria-label="Cari"
            class="inline-flex h-11 shrink-0 items-center gap-2 rounded-xl bg-[#1e293b] px-2 text-sm font-semibold text-white transition hover:bg-navy-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1e293b] sm:px-5">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
    </button>
  </form>

  <nav class="flex gap-1 self-start overflow-x-auto rounded-full border border-slate-100 bg-slate-50 p-1 text-xs font-semibold text-ink-600" aria-label="Filter status">
    <a href="{{ route('admin.dataMitra') }}" aria-current="true" 
         class="flex items-center gap-2 whitespace-nowrap rounded-lg px-4 py-2 {{ request('status') == null ? 'bg-white text-ink-900 shadow-sm' : 'hover:text-ink-900' }}">
      Semua <span class="rounded-full bg-brand-100 px-2 py-0.5 text-[11px] text-brand-700">{{ $totalMitra }}</span>
    </a>
    <a href="{{ route('admin.filterDataMitra', ['status' => 'approved']) }}" 
       class="flex items-center gap-2 whitespace-nowrap rounded-lg px-4 py-2 {{ request('status') == 'approved' ? 'bg-white text-ink-900 shadow-sm' : 'hover:text-ink-900' }}">
      <span class="h-2 w-2 rounded-full bg-emerald-500"></span>Aktif <span class="text-ink-500">{{ $totalMitraAktif }}</span>
    </a>
    <a href="{{ route('admin.filterDataMitra', ['status' => 'blokir']) }}"
      class="flex items-center gap-2 whitespace-nowrap rounded-lg px-4 py-2 {{ request('status') == 'blokir' ? 'bg-white text-ink-900 shadow-sm' : 'hover:text-ink-900' }}">
      <span class="h-2 w-2 rounded-full bg-red-500"></span>Diblokir <span class="text-ink-500">{{ $totalMitraDiblokir }}</span>
    </a>
  </nav>

  <a href="{{ route('admin.approvalLayananJasa') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-brand-500/30 transition hover:bg-brand-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500">
    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4"/></svg>
    Konfirmasi Layanan
    @if($totalLayananPending > 0)
    <span class="grid h-5 min-w-5 place-items-center rounded-md bg-white/25 px-1 text-[11px] font-bold">{{ $totalLayananPending }}</span>
    @endif
  </a>
</section>

    <!-- Tabel -->
    <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm shadow-slate-200/80" aria-labelledby="daftar">
      <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5">
        <div class="flex items-center gap-3">
          <span class="h-2.5 w-2.5 rounded-full bg-brand-500" aria-hidden="true"></span>
          <div class="leading-tight">
            <h2 id="daftar" class="font-display text-[15px] font-bold">Daftar Akun Mitra</h2>
            <p class="mt-0.5 text-xs text-ink-500">Menampilkan 1-5 dari {{ $totalMitra }} total akun terdaftar</p>
          </div>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left">
          <thead>
            <tr class="border-y border-slate-100 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-600">
              <th scope="col" class="w-16 py-5 pl-6 pr-2">No</th>
              <th scope="col" class="px-3 py-5">Nama Mitra /<br>Toko</th>
              <th scope="col" class="px-3 py-5">Email / Kontak</th>
              <th scope="col" class="px-3 py-5 text-center">Status</th>
              <th scope="col" class="px-3 py-5 text-center">Status Langganan</th>
              <th scope="col" class="py-5 pl-3 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($mitraProfile as $item)                
            <tr class="border-b border-slate-100 hover:bg-slate-50">
              <td class="py-5 pl-6 pr-2 text-sm font-medium text-ink-600">{{ $loop->iteration }}</td>
              <td class="px-3 py-4">
                <div class="flex items-center gap-2">
                  <p class="min-w-[110px] max-w-[140px] text-sm font-bold leading-snug">{{ $item->nama_mitra }}<span class="mt-0.5 block text-xs font-normal text-ink-500">{{ $item->nama_usaha }}</span></p>
                </div>
              </td>
              <td class="px-3">
                <p class="flex items-center gap-2 text-xs text-ink-600"><svg class="h-3.5 w-3.5 shrink-0 text-ink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>{{ $item->user->email }}</p>
                <p class="mt-2 flex items-center gap-2 text-xs text-ink-600"><svg class="h-3.5 w-3.5 shrink-0 text-ink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>{{ $item->no_telp }}</p>
              </td>
              @if($item->status === 'approved')
              <td class="px-3 text-center"><span class="inline-flex items-center gap-1 rounded-full bg-emerald-200 px-3 py-1.5 text-xs font-semibold text-emerald-900"><svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>Aktif</span></td>
              @else
              <td class="px-3 text-center"><span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-4 py-2 text-xs font-semibold leading-tight text-red-600"><svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m5.6 5.6 12.8 12.8"/></svg>Diblokir</span></td>
              @endif

              <!-- Kolom Dropdown Status Langganan -->
              <td class="px-3 py-3">
                <form action="{{ route('admin.updateLanggananMitra', $item->id) }}" method="POST" class="flex items-center justify-center gap-1.5">
                  @csrf
                  @method('PATCH')
                  <select name="status_langganan" aria-label="Status Langganan" class="h-9 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-ink-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                    <option value="gratis" {{ ($item->status_langganan ?? 'gratis') === 'gratis' ? 'selected' : '' }}>Gratis</option>
                    <option value="pro" {{ ($item->status_langganan ?? 'gratis') === 'pro' ? 'selected' : '' }}>Pro</option>
                    <option value="bisnis" {{ ($item->status_langganan ?? 'gratis') === 'bisnis' ? 'selected' : '' }}>Bisnis</option>
                  </select>
                  <button type="submit" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-brand-600 px-3 text-xs font-semibold text-white hover:bg-brand-700">
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                      <polyline points="17 21 17 13 7 13 7 21"/>
                      <polyline points="7 3 7 8 15 8"/>
                    </svg>
                  </button>
                </form>
              </td>

              @if ($item->status === 'approved')
              <td class="py-3 px-3">
                  <div class="flex items-center justify-end gap-2">
                      <a href="{{ route('admin.detailDataMitra', $item->id)  }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-ink-900 hover:border-brand-500 hover:text-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>Detail</a>
                      <form action="{{ route('admin.blokirAkunMitra', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda Yakin Ingin Memblokir Akun Tersebut')">
                        @csrf
                          <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-300 bg-white px-3.5 py-2 text-xs font-semibold text-red-500 hover:bg-red-50"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m5.6 5.6 12.8 12.8"/></svg>Blokir</button>
                      </form>
                    </div>
                </td>
                @else
              <td class="py-3 pl-3 pr-6">
                <div class="flex items-center justify-end gap-2">
                  <a href="{{ route('admin.detailDataMitra', $item->id) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-ink-900 hover:border-brand-500 hover:text-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>Detail</a>
                  <form action="{{ route('admin.pulihkanAkunMitra', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda Yakin Ingin Memulihkan Akun Tersebut')">
                    @csrf
                      <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-800 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-900"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>Pulihkan</button>
                  </form>
                  <form action="{{route('admin.hapusAkunMitra', $item->id)}}" method="POST" onsubmit="return confirm('Apakah Anda Yakin Ingin Menghapus Akun Tersebut')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-300 bg-white px-3.5 py-2 text-xs font-semibold text-red-500 hover:bg-red-50"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg>Hapus</button>
                  </form>
                </div>
              </td>
                @endif
            </tr>
            @empty
              <tr>
                <td colspan="6" class="px-6 py-10 text-center text-sm text-ink-500">Tidak ada data yang cocok.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>

<script>
  // Sidebar mobile (aman walau tombol #menu-open tidak ada)
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const menuOpen = document.getElementById('menu-open');

  function openMenu(open) {
    sidebar.classList.toggle('-translate-x-full', !open);
    overlay.classList.toggle('hidden', !open);
  }
  menuOpen?.addEventListener('click', () => openMenu(true));
  overlay.addEventListener('click', () => openMenu(false));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') openMenu(false); });
</script>
</body>
</html>