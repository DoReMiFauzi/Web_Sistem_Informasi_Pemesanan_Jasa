<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Kategori Layanan - SIP Jasa Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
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
<body class="min-h-screen bg-[#f8fafc] font-sans text-ink-900 antialiased">

<!-- Menu mobile tanpa JavaScript. Urutan input, label, aside harus tetap berurutan agar "peer" bekerja. -->
<input type="checkbox" id="menu-toggle" class="peer sr-only">
<label for="menu-toggle" aria-hidden="true" class="fixed inset-0 z-30 hidden bg-black/50 peer-checked:block lg:hidden"></label>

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
        <a href="{{ route('admin.dataPelanggan') }}" aria-current="page" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:text-white">
          <span class="h-1.5 w-1.5 rounded-full bg-slate-600""></span>
          Data Pelanggan
          <span class="ml-auto text-xs text-slate-500">{{ $totalPelanggan }}</span>
        </a>
        </li>
        <li>
        <a href="{{ route('admin.dataMitra') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:text-white">
          <span class="h-1.5 w-1.5 rounded-full bg-slate-600"></span>
          <span class="leading-tight">Data Mitra</span>
          <span class="ml-auto text-xs text-slate-500">{{ $totalMitra }}</span>
        </a>
        </li>
        <li>
          <a href="{{ route('admin.kategoriMitra') }}" aria-current="page" class="flex items-center gap-3 rounded-lg bg-navy-800 px-3 py-2.5 font-medium text-white">
            <span class="h-2 w-2 rounded-full bg-brand-500 ring-4 ring-brand-500/25"></span>
            Kategori Layanan
            <span class="ml-auto rounded bg-brand-700/60 px-1.5 py-0.5 text-[11px] font-semibold text-brand-100">{{ $totalKategori }}</span>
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
        <span aria-current="page" class="rounded-md border border-brand-100 bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">Kategori Layanan</span>
      </nav>
    </div>
  </header>

  <main class="space-y-6 px-4 pb-12 pt-10 sm:px-8">

    <!-- Judul -->
    <div>
      <h1 class="font-display text-[28px] font-bold leading-tight tracking-tight">Manajemen Kategori Layanan</h1>
      <p class="mt-1 text-sm text-ink-600">Kelola taksonomi kategori jasa rumah tangga, ikon layanan, dan status tampil di katalog</p>
    </div>

    <!-- Kartu ringkasan -->
    <section class="grid gap-5 sm:grid-cols-2" aria-label="Ringkasan kategori">
      <article class="flex items-center justify-between rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80">
        <div>
          <p class="text-xs font-bold uppercase tracking-[0.06em] text-ink-600">Total Kategori</p>
          <p class="mt-1 font-display text-[32px] font-bold leading-tight">{{ $totalKategori }}</p>
        </div>
        <span class="grid h-14 w-14 place-items-center rounded-2xl border border-brand-100 bg-brand-50 text-brand-500">
          <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 9V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v3"/><rect x="3" y="9" width="18" height="12" rx="2"/><path d="M3 14h18"/></svg>
        </span>
      </article>

      <article class="flex items-center justify-between rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80">
        <div>
          <p class="text-xs font-bold uppercase tracking-[0.06em] text-ink-600">Total Layanan Terdaftar</p>
          <p class="mt-1 font-display text-[32px] font-bold leading-tight">{{ $totalLayanan }}</p>
        </div>
        <span class="grid h-14 w-14 place-items-center rounded-2xl border border-amber-100 bg-amber-50 text-amber-500">
          <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6M16 4.5a3.5 3.5 0 0 1 0 7M22 20c0-3-2-5-5-5.7"/></svg>
        </span>
      </article>
    </section>

    <!-- Daftar kategori -->
    <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm shadow-slate-200/80" aria-labelledby="daftar">
      <div class="flex flex-col gap-4 px-6 py-5 md:flex-row md:items-center md:justify-between">
        <div>
          <div class="flex flex-wrap items-center gap-2.5">
            <h2 id="daftar" class="font-display text-base font-bold">Daftar Kategori Jasa</h2>
          </div>
          <p class="mt-1 text-xs text-ink-600">Daftar seluruh kelompok bidang layanan aktif di sistem</p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <form action="{{ route('admin.searchKategoriMitra') }}" method="GET" role="search" class="relative w-full sm:w-[288px]">
          <label for="search" class="sr-only">Cari nama kategori</label>
          <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
          <input id="search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama kategori..."
                class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pl-11 pr-4 text-xs placeholder:text-ink-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
        </form>

          <a href="{{ route('admin.tambahKategoriView') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-brand-500 px-5 py-3 text-xs font-bold text-white shadow-md shadow-brand-500/30 transition hover:bg-brand-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Kategori Baru
          </a>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] text-left">
          <thead>
            <tr class="border-y border-slate-100 bg-slate-50/60 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-600">
              <th scope="col" class="w-20 py-4 pl-6 pr-2">No</th>
              <th scope="col" class="px-3 py-4">Nama Kategori</th>
              <th scope="col" class="px-3 py-4">Jumlah Layanan</th>
              <th scope="col" class="py-4 pl-3 pr-6 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($kategori as $item)
            <tr class="hover:bg-slate-50/70 border-b border-slate-100">
              <td class="py-5 pl-6 pr-2 text-sm text-ink-500">{{ $loop->iteration }}</td>
              <td class="px-3 py-4">
                <p class="text-sm font-bold">{{ ($item->nama_kategori) }}</p>
                <p class="mt-0.5 text-xs text-ink-500">{{ substr($item->deskripsi, 0, 40) }}...</p>
              </td>
              <td class="px-3">
                <p class="text-[13px] font-bold">{{ $item->layananJasa->count() }} Jasa</p>
              </td>
              <td class="py-3 pl-3 pr-6">
                <div class="flex items-center justify-end gap-2">
                  <a href="{{ route('admin.editKategori', $item->id) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-100 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 hover:border-brand-500"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit</a>
                  <form action="{{ route('admin.hapusKategori', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                    @csrf
                    @method('DELETE')
                  <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:border-red-500"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg>Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
              <tr>
                <td colspan="3" class="px-6 py-10 text-center text-sm text-ink-500">Tidak ada data yang cocok.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>

</body>
</html>