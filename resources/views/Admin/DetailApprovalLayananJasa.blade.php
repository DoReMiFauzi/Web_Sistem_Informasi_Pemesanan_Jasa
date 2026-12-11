<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Layanan Jasa - SIP Jasa Admin</title>

  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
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
<body class="bg-[#F8FAFC] font-sans text-slate-800 antialiased">

  <!-- Checkbox tersembunyi untuk toggle sidebar di mobile (tanpa JS) -->
  <input type="checkbox" id="sidebar-toggle" class="peer hidden">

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

  <!-- Overlay gelap saat sidebar terbuka di mobile -->
  <label for="sidebar-toggle" class="fixed inset-0 z-30 hidden bg-slate-900/50 peer-checked:block lg:hidden"></label>

  <!-- ============ WRAPPER KONTEN UTAMA ============ -->
  <div class="flex min-h-screen flex-col lg:pl-[260px]">

  <!-- Top bar -->
  <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-100 bg-white px-4 shadow-sm shadow-slate-200/70 sm:px-8">
    <div class="flex items-center gap-3">
      <label for="menu-toggle" aria-label="Buka menu" class="grid h-9 w-9 shrink-0 cursor-pointer place-items-center rounded-lg border border-slate-200 lg:hidden">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </label>
      <nav aria-label="Breadcrumb" class="hidden items-center gap-2 text-[13px] text-ink-500 sm:flex">
        <span>Kelola Pengguna</span>
        <span class="text-slate-300">/</span>
        <span><a href="{{ route('admin.dataMitra') }}"> Data Mitra</a></span>
        <span class="text-slate-300">/</span>
        <span><a href="{{ route('admin.approvalLayananJasa') }}"> Konfirmasi Layanan Jasa</a></span>
        <span class="text-slate-300">/</span>
        <span aria-current="page" class="rounded-md border border-brand-100 bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">Detail Konfirmasi Layanan Jasa</span>
      </nav>
    </div>
  </header>

    <!-- MAIN CONTENT -->
    <main class="mx-auto w-full max-w-6xl flex-1 p-4 sm:p-8">

      <!-- Card Header Halaman -->
      <section class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm shadow-slate-200/50 sm:flex-row sm:items-center">
        <div>
          <div class="flex flex-wrap items-center gap-3">
            <h1 class="font-display text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
              Detail Pengajuan Layanan Jasa
            </h1>
            
            <!-- Badge Status -->
            @if(($layananJasa->status ?? 'pending') === 'pending')
              <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-600">
                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                Menunggu Konfirmasi
              </span>
            @elseif($layananJasa->status === 'approved' || $layananJasa->status === 'disetujui')
              <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-600">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Disetujui
              </span>
            @else
              <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span>
                Ditolak
              </span>
            @endif
          </div>
          <p class="mt-1.5 text-xs text-slate-500 sm:text-sm">
            Tinjau detail layanan, tarif biaya, dan identitas mitra pengaju sebelum melakukan verifikasi.
          </p>
        </div>

        <!-- Tombol Kembali -->
        <a href="{{ route('admin.approvalLayananJasa') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
          <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
          Kembali ke Konfirmasi Layanan
        </a>
      </section>

      <!-- Grid Konten Bawah (Kiri 7 Kolom, Kanan 5 Kolom) -->
      <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">

        <!-- KOLOM KIRI: Foto & Detail Layanan -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm shadow-slate-200/50 lg:col-span-7">
          
          <!-- Container Gambar Layanan + Floating Badges -->
          <div class="relative aspect-[16/10] w-full bg-slate-100">
            <img src="{{ asset('storage/' . $layananJasa->foto_layanan) }}" 
                 alt="{{ $layananJasa->nama_layanan }}" 
                 class="h-full w-full object-cover">

            <!-- Badge Kiri Atas -->
            <div class="absolute left-4 top-4 flex flex-wrap items-center gap-2">
              <span class="rounded-full bg-blue-600 px-3.5 py-1 text-xs font-semibold text-white shadow-sm">
                {{ $layananJasa->kategori->nama_kategori ?? 'Kategori Tidak Tersedia' }}
              </span>
            </div>
          </div>

          <!-- Detail Teks Layanan -->
          <div class="p-6">
            <div class="flex items-start gap-4">
              <!-- Kotak Ikon Kipas / AC -->
              <div class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12c-2-2.67-4-4-6-4a4 4 0 1 0 0 8c2 0 4-1.33 6-4Zm0 0c2 2.67 4 4 6 4a4 4 0 0 0 0-8c-2 0-4 1.33-6 4Zm0 0c2.67-2 4-4 4-6a4 4 0 1 0-8 0c0 2 1.33 4 4 6Zm0 0c-2.67 2-4 4-4 6a4 4 0 0 0 8 0c0-2-1.33-4-4-6Z"/></svg>
              </div>
              <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Layanan</p>
                <h2 class="mt-0.5 text-lg font-bold text-slate-900 sm:text-xl">
                  {{ $layananJasa->nama_layanan }}
                </h2>
              </div>
            </div>

            <!-- Box Deskripsi Layanan -->
            <div class="mt-6 rounded-xl border border-slate-100 bg-slate-50/70 p-4">
              <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Deskripsi Layanan</p>
              <p class="mt-2 text-sm leading-relaxed text-slate-600">
                {{ $layananJasa->deskripsi }}
              </p>
            </div>
          </div>
        </div>

        <!-- KOLOM KANAN: Tarif, Mitra & Aksi Verifikasi -->
        <div class="flex flex-col gap-6 lg:col-span-5">

          <!-- Card 1: Tarif / Biaya -->
          <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm shadow-slate-200/50">
            <div class="flex items-center justify-between">
              <h3 class="text-sm font-bold text-slate-800">Tarif / Biaya</h3>
              <span class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-50 text-emerald-600">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
              </span>
            </div>

            <div class="mt-4 rounded-xl border border-emerald-200/70 bg-emerald-50/60 p-4">
              <p class="font-display text-2xl font-bold text-emerald-700">
                Rp {{ number_format($layananJasa->harga, 0, ',', '.') }}
              </p>
              <p class="mt-0.5 text-xs font-medium text-emerald-600">
                {{ $layananJasa->satuan->nama_satuan }}
              </p>
            </div>
          </div>

          <!-- Card 2: Nama Mitra & Toko -->
          <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm shadow-slate-200/50">
            <h3 class="text-sm font-bold text-slate-800">Nama Mitra & Toko</h3>

            <div class="mt-4 flex items-center gap-3.5 rounded-xl border border-slate-100 bg-slate-50/70 p-3.5">
              <div class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                {{ strtoupper(substr($layananJasa->mitra->nama_mitra ?? 'HK', 0, 2)) }}
              </div>
              <div class="min-w-0">
                <p class="truncate text-sm font-bold text-slate-900">
                  {{ $layananJasa->mitra->nama_mitra }}
                </p>
                <p class="truncate text-xs text-slate-500">
                  {{ $layananJasa->mitra->nama_usaha }}
                </p>
              </div>
            </div>
          </div>

          <!-- Card 3: Aksi Verifikasi -->
          <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm shadow-slate-200/50">
            <h3 class="text-sm font-bold text-slate-800">Aksi Verifikasi</h3>

            @if ($layananJasa->status === 'pending')
              <div class="mt-4 space-y-3">
                <!-- Form Konfirmasi Layanan -->
                <form action="{{ route('admin.approveLayananJasa', $layananJasa->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menyetujui pengajuan layanan ini?')">
                  @csrf
                  <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-3 text-xs font-bold text-white shadow-sm shadow-blue-600/20 transition hover:bg-green-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                    Konfirmasi Layanan
                  </button>
                </form>

                <!-- Form Tolak Pengajuan -->
                <form action="{{ route('admin.rejectLayananJasa', $layananJasa->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak pengajuan layanan ini?')">
                  @csrf
                  <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50/70 px-4 py-3 text-xs font-bold text-rose-600 transition hover:bg-rose-100">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                    Tolak Pengajuan
                  </button>
                </form>
              </div>
            @else
              <div class="mt-4 flex flex-col items-center justify-center rounded-xl border border-slate-200/80 bg-slate-50/80 px-4 py-6 text-center">
                <span class="grid h-12 w-12 place-items-center rounded-full bg-slate-200/80 text-slate-600">
                  <!-- Ikon Gembok -->
                  <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                  </svg>
                </span>
                <p class="mt-3 text-xs font-semibold text-slate-700">anda telah memverifikasi pesanan ini</p>
                <p class="mt-1 text-[11px] capitalize text-slate-500">Status saat ini: {{ $layananJasa->status }}</p>
              </div>
            @endif
          </div>

        </div>
      </div>

    </main>
  </div>

</body>
</html>