<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Konfirmasi Layanan Jasa - SIP Jasa Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<style>
  /* Custom scrollbar */
  ::-webkit-scrollbar {
    width: 8px;
    height: 8px;
  }
  ::-webkit-scrollbar-track {
    background: transparent;
  }
  ::-webkit-scrollbar-thumb {
    background-color: rgba(100, 116, 139, 0.5);
    border-radius: 9999px;
    border: 2px solid transparent;
    background-clip: content-box;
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

<div class="lg:pl-[260px]">

  <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-100 bg-white px-4 shadow-sm shadow-slate-200/70 sm:px-8">
    <div class="flex items-center gap-3">
      <label for="menu-toggle" aria-label="Buka menu" class="grid h-9 w-9 shrink-0 cursor-pointer place-items-center rounded-lg border border-slate-200 lg:hidden">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </label>
      <nav aria-label="Breadcrumb" class="hidden items-center gap-2 text-[13px] text-ink-500 sm:flex">
        <span>Kelola Pengguna</span>
        <span class="text-slate-300">/</span>
        <a href="{{ route('admin.dataMitra') }}" class="hover:text-ink-900">Data Mitra</a>
        <span class="text-slate-300">/</span>
        <span aria-current="page" class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-brand-700">Konfirmasi Layanan Jasa</span>
      </nav>
    </div>
  </header>

  <main class="space-y-5 px-4 pb-12 pt-6 sm:px-8">

    <!-- Kembali -->
    <div class="flex justify-end">
      <a href="{{ route('admin.dataMitra') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-[13px] font-medium shadow-sm shadow-slate-200/80 transition hover:bg-slate-50">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Kembali ke Data Mitra
      </a>
    </div>

    <!-- Judul -->
    <header class="rounded-2xl bg-white p-6 shadow-sm shadow-slate-200/80">
      <div class="flex flex-wrap items-center gap-3">
        <h1 class="font-display text-[28px] font-bold leading-tight tracking-tight">Konfirmasi Layanan Jasa</h1>
        @if($totalLayananJasaPending > 0)
        <span class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800">
          <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>{{ $totalLayananJasaPending }} Menunggu Konfirmasi
        </span>
        @endif
      </div>
      <p class="mt-2 max-w-2xl text-[15px] leading-relaxed text-ink-600">Tinjau dan verifikasi pengajuan penambahan katalog jasa baru dari mitra teknisi terverifikasi sebelum dipublikasikan ke aplikasi publik pelanggan SIP Jasa.</p>
    </header>

    <!-- Tab status + pencarian + filter -->
    <section class="flex flex-col gap-4 rounded-2xl bg-white p-4 shadow-sm shadow-slate-200/80 xl:flex-row xl:items-center" aria-label="Filter pengajuan">

    <form action="{{ route('admin.searchApprovalLayananJasa') }}" method="GET" role="search" class="flex w-full flex-col gap-3 sm:flex-row xl:flex-1">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center flex-1">
        <label for="search" class="sr-only">Cari pengajuan</label>
        <div class="relative flex-1">
          <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-600">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="7"/>
              <path d="m21 21-4.3-4.3"/>
            </svg>
          </span>
          <input id="search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari layanan, nama mitra, atau ID..."
                class="h-11 w-full rounded-lg border border-transparent bg-brand-50 pl-11 pr-4 text-sm placeholder:text-ink-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
        </div>

        <button type="submit"
                class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7"/>
            <path d="m21 21-4.3-4.3"/>
          </svg>
          <span>Cari</span>
        </button>
      </div>

      {{-- Filter Kategori --}}
      <label for="kategori" class="sr-only">Filter kategori</label>
      <div class="relative sm:w-[190px]">
        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-600">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M7 12h10M10 18h4"/></svg>
        </span>
        <select id="kategori" name="kategori" class="h-11 w-full appearance-none rounded-lg border border-transparent bg-brand-50 pl-11 pr-10 text-sm font-medium focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
          <option value="">Semua Kategori</option>
          @foreach($kategori as $kat)
            <option value="{{ $kat->id }}" {{ (string) request('kategori') === (string) $kat->id ? 'selected' : '' }}>
              {{ $kat->nama_kategori }}
            </option>
          @endforeach
        </select>
        <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-ink-600">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </span>
      </div>

      {{-- Filter Status --}}
      <label for="status" class="sr-only">Filter Status</label>
      <div class="relative sm:w-[190px]">
        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-600">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M7 12h10M10 18h4"/></svg>
        </span>
        <select id="status" name="status" class="h-11 w-full appearance-none rounded-lg border border-transparent bg-brand-50 pl-11 pr-10 text-sm font-medium focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
          <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>Semua Status</option>
          <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Diterima</option>
          <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
        </select>
        <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-ink-600">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </span>
      </div>

      <button type="submit" class="sr-only">Terapkan</button>
    </form>
    </section>

    <!-- Tabel -->
    <section class="overflow-hidden rounded-2xl bg-white shadow-sm shadow-slate-200/80" aria-label="Daftar pengajuan layanan">
      <div class="overflow-x-auto">
        <table class="w-full min-w-[1120px] text-left">
          <thead>
            <tr class="bg-brand-50 text-[12px] font-bold uppercase tracking-[0.08em] text-ink-600">
              <th scope="col" class="w-20 py-4 pl-6 pr-2">No</th>
              <th scope="col" class="px-3 py-4">Nama Layanan &amp; Deskripsi</th>
              <th scope="col" class="px-3 py-4">Nama Mitra &amp; Toko</th>
              <th scope="col" class="px-3 py-4">Kategori</th>
              <th scope="col" class="px-3 py-4">Tarif</th>
              <th scope="col" class="py-4 pl-3 pr-6 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($layananJasa as $item)
            <tr class="align-middle hover:bg-slate-50/60 border-b border-slate-100">
              <td class="py-5 pl-6 pr-2 text-sm text-ink-600">{{ $loop->iteration }}</td>
              <td class="px-3 py-4">
                <div class="flex items-start gap-3">
                  <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M12 10c0-4 1-6 3-6s2 3 0 5M14 12c4 0 6 1 6 3s-3 2-5 0M12 14c0 4-1 6-3 6s-2-3 0-5M10 12c-4 0-6-1-6-3s3-2 5 0"/></svg></span>
                  <div class="max-w-[17rem]">
                        <p class="flex flex-wrap items-center gap-2 text-[15px] font-semibold leading-snug">{{ $item->nama_layanan }}</p>
                        <p class="mt-1 text-[13px] leading-snug text-ink-600">{{ substr($item->deskripsi, 0, 40) }}...</p>
                  </div>
                </div>
              </td>
              <td class="px-3">
                <div class="flex items-center gap-3">
                  <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-indigo-100 text-xs font-bold text-slate-600" aria-hidden="true">{{ substr($item->mitra->nama_mitra, 0, 2) }}</span>
                  <div>
                    <p class="text-sm font-semibold">{{ $item->mitra->nama_mitra }}</p>
                    <p class="mt-0.5 max-w-[11rem] text-xs leading-relaxed text-ink-600">{{ $item->mitra->nama_usaha }}</p>
                  </div>
                </div>
              </td>
              <td class="px-3"><span class="inline-block max-w-[9rem] rounded-full px-3 py-1.5 text-xs font-bold leading-snug bg-indigo-100 text-slate-800">{{ $item->kategori->nama_kategori }}</span></td>
              <td class="px-3">
                <p class="text-sm font-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                <p class="mt-0.5 text-xs text-ink-500">{{ $item->satuan->nama_satuan }}</p>
              </td>
              <td class="py-3 pl-3 pr-6">
                <div class="flex items-center justify-center gap-2">
                  <a href="{{ route('admin.detailApprovalLayananJasa', $item->id) }}" aria-label="Detail" title="Detail"
                    class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 bg-white text-ink-600 hover:border-brand-500 hover:text-brand-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                      <circle cx="12" cy="12" r="3"/>
                    </svg>
                  </a>

                  @if($item->status === 'pending')
                    <form action="{{ route('admin.approveLayananJasa', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui layanan ini?');">
                      @csrf
                      <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                          <path d="m5 12 5 5 9-10"/>
                        </svg>
                        Setujui
                      </button>
                    </form>

                    <form action="{{ route('admin.rejectLayananJasa', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menolak layanan ini?');">
                      @csrf
                      <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-300 bg-white px-3.5 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                          <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                        Tolak
                      </button>
                    </form>
                  @elseif($item->status === 'approved')
                    <span class="inline-flex items-center gap-2 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs text-center font-semibold text-emerald-700">
                      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m5 12 5 5 9-10"/>
                      </svg>
                      Layanan ini <br> telah disetujui
                    </span>
                  @elseif($item->status === 'rejected')
                    <span class="inline-flex items-center gap-4 rounded-lg bg-red-50 px-3 py-1.5 text-xs text-center font-semibold text-red-700">
                      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12"/>
                      </svg>
                      Layanan ini <br> telah ditolak
                    </span>
                  @endif
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="px-3 py-4 text-center text-sm text-ink-600">Tidak ada pengajuan layanan jasa yang menunggu konfirmasi.</td>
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