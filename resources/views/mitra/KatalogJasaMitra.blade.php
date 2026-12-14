<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Katalog Jasa Saya - SIP Jasa</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<style>
    ::-webkit-scrollbar {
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
    <a href="{{ route('mitra.katalogJasaMitra') }}" aria-current="page" class="mt-2 flex items-center gap-3 rounded-lg bg-mitra-500 px-3 py-2.5 font-semibold text-white">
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
          <span aria-current="page" class="font-medium text-brand-700">Katalog Jasa Saya</span>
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

  <main class="space-y-6 px-4 pb-12 pt-8 sm:px-8">

    <!-- Judul -->
    <div>
      <h1 class="font-display text-[28px] font-semibold leading-tight tracking-tight">Katalog Jasa Saya</h1>
      <p class="mt-1 text-[13px] text-ink-600">Kelola daftar layanan jasa, tarif harga, estimasi durasi, dan status ketersediaan layanan</p>
    </div>

    @php
        $mitra = Auth::user()->mitraProfile ?? null;
        $statusLangganan = $mitra->status_langganan ?? 'gratis';

        $batasJasa = match ($statusLangganan) {
            'gratis' => 1,
            'pro'    => 3,
            'bisnis' => null, // unlimited
            default  => 1,
        };

        $kuotaHabis = !is_null($batasJasa) && ($totalLayananJasa >= $batasJasa);
    @endphp

    <!-- Ringkasan + tombol tambah -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <article class="flex w-full max-w-[385px] items-center justify-between rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-ink-600">Total Layanan</p>
          <p class="mt-1 font-display text-[32px] font-bold leading-tight">{{ $totalLayananJasa }} Jasa</p>
          <p class="mt-1 max-w-[7rem] text-xs leading-snug text-ink-600">Semua kategori terdaftar</p>
        </div>
        <span class="grid h-12 w-12 place-items-center rounded-xl bg-indigo-100 text-brand-700">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2M2 13h20M10 13v2h4v-2"/></svg>
        </span>
      </article>

      @if ($kuotaHabis)
        <button
          type="button" onclick="alert('Batas tambah jasa telah habis, upgarade akun anda agar bisa menambah jasa')"
          class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-slate-300 px-6 py-3 text-[13px] font-semibold text-slate-600 opacity-80">
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
          Batas tambah jasa anda telah habis
        </button>
      @else
        <a
          href="{{ route('mitra.tambahKatalogJasaView') }}"
          class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-mitra-500 px-6 py-3 text-[15px] font-semibold text-white shadow-md shadow-mitra-500/30 transition hover:bg-mitra-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-mitra-500">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
          Tambah Jasa Baru
        </a>
      @endif
    </div>

    <!-- Daftar layanan -->
    <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm shadow-slate-200/80" aria-label="Daftar layanan jasa">

<!-- Pencarian + filter -->
<div class="flex flex-col gap-4 p-6 lg:flex-row lg:items-center lg:justify-between">
  <form action="{{ route('mitra.searchKatalogJasa') }}" method="GET" role="search" class="flex w-full flex-col gap-3 sm:flex-row sm:items-center lg:w-auto">
    <!-- Input Pencarian -->
    <label for="search" class="sr-only">Cari nama layanan jasa,Kategori</label>
    <div class="relative sm:w-[320px]">
      <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      <input id="search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama layanan jasa,kategori..."
             class="h-10 w-full rounded-lg border border-transparent bg-brand-50 pl-10 pr-3 text-sm placeholder:text-ink-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
    </div>

    <!-- Tombol Cari / Submit -->
    <button type="submit" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
    </button>
  </form>
</div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[780px] text-left">
          <thead>
            <tr class="bg-brand-50 text-[12px] font-bold uppercase tracking-[0.08em] text-ink-600">
              <th scope="col" class="py-4 pl-6 pr-3">Layanan Jasa</th>
              <th scope="col" class="px-3 py-4">Kategori</th>
              <th scope="col" class="px-3 py-4">Tarif Harga</th>
              <th scope="col" class="px-3 py-4 text-center">Status</th>
              <th scope="col" class="py-4 pr-4 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($layananJasa as $jasa)
            <tr class="hover:bg-slate-50/60 border-b border-slate-100">
              <td class="py-3 pl-6 pr-3">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('storage/' . $jasa->foto_layanan) }}" alt="Foto Layanan" class="h-14 w-14 shrink-0 rounded-lg object-cover">
                  <div class="min-w-0">
                    <p class="text-base font-medium leading-snug text-ink-900">{{ $jasa->nama_layanan }}</p>
                  </div>
                </div>
              </td>
              <td class="px-3"><span class="inline-block whitespace-nowrap rounded-md bg-indigo-100 px-2.5 py-1 text-[11px] font-bold text-slate-700">{{ $jasa->kategori->nama_kategori }}</span></td>
              <td class="px-3">
                <p class="text-base font-bold leading-snug text-ink-900">Rp {{ number_format($jasa->harga, 0, ',', '.') }}</p>
                <p class="mt-0.5 text-[13px] text-ink-500">{{ $jasa->satuan->nama_satuan }}</p>
              </td>
              <td class="px-3">
                @if ($jasa->status === 'approved')
                    <span class="inline-block whitespace-nowrap rounded-md bg-emerald-100 px-2.5 py-1 text-[11px] font-bold text-emerald-700">Disetujui Admin</span>
                @elseif ($jasa->status === 'rejected')
                    <span class="inline-block whitespace-nowrap rounded-md bg-red-100 px-2.5 py-1 text-[11px] font-bold text-red-700">Ditolak Admin</span>
                @else
                    <span class="inline-block whitespace-nowrap rounded-md bg-yellow-100 px-2.5 py-1 text-[11px] text-center font-bold text-yellow-700">Menunggu <br>Konfirmasi Admin</span>
                @endif
              </td>
              <td class="py-3 pl-3 pr-6">
                    <div class="flex items-center justify-center gap-1.5">
                    <!-- Tombol Edit -->
                    <a href="{{ route('mitra.editKatalogJasaView', $jasa->id) }}" aria-label="Edit" title="Edit" 
                        class="grid h-9 w-9 place-items-center rounded-xl text-brand-600 transition-colors hover:bg-brand-50 hover:text-brand-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>
                        </svg>
                    </a>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('mitra.hapusKatalogJasa', $jasa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan jasa ini?');">
                        @csrf
                        @method('DELETE')
                    <button type="submit" aria-label="Hapus" title="Hapus" 
                            class="grid h-9 w-9 place-items-center rounded-xl text-slate-400 transition-colors hover:bg-red-50 hover:text-red-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/>
                        </svg>
                    </button>
                    </form>
                    </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="4" class="py-6 text-center text-[13px] text-ink-600">Belum ada layanan jasa yang ditambahkan. Silakan klik tombol "Tambah Jasa Baru" untuk menambahkan layanan.</td>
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