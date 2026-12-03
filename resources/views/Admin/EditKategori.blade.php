<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Tambah Kategori Layanan - SIP Jasa Admin</title>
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
<body class="min-h-screen bg-white font-sans text-ink-900 antialiased">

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
        <a href="{{ route('admin.kategoriMitra') }}" class="hover:text-ink-900">Kategori Layanan</a>
        <span class="text-slate-300">/</span>
        <span aria-current="page" class="rounded-md border border-brand-100 bg-brand-50 px-2 py-0.5 text-xs font-bold text-brand-700">Tambah Kategori Baru</span>
      </nav>
    </div>
  </header>

  <main class="px-4 pb-16 pt-8 sm:px-8">

    <!-- Kembali -->
    <div class="flex justify-end">
      <a href="{{ route('admin.kategoriMitra') }}   " class="inline-flex items-center gap-2 text-[13px] font-medium text-ink-600 hover:text-brand-700">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Kembali ke Daftar Kategori
      </a>
    </div>

    <div class="mx-auto mt-10 max-w-4xl">

      <!-- Judul -->
      <h1 class="font-display text-[30px] font-bold leading-tight tracking-tight">Edit Kategori Layanan</h1>
      <p class="mt-1 text-[13px] text-ink-600">Daftarkan kelompok kategori jasa rumah tangga baru ke dalam sistem katalog SIP Jasa.</p>

      <!-- Form -->
      <form action="{{ route('admin.updateKategori', $kategori->id) }}" method="POST" class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
        @csrf
        @method('PUT')
        <div class="space-y-7 p-7">

          <div>
            <label for="nama_kategori" class="mb-2 block text-[13px] font-semibold">Nama Kategori <span class="text-red-500" aria-hidden="true">*</span></label>
            <input id="nama_kategori" name="nama_kategori" type="text" required maxlength="100" placeholder="Contoh: Cuci Karpet &amp; Sofa"
                   aria-describedby="nama-hint" value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   class="h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 text-[13px] placeholder:text-ink-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/25">
            <p id="nama-hint" class="mt-2 text-xs text-ink-400">Nama resmi yang akan dilihat pengguna akhir saat mencari layanan jasa.</p>
          </div>

          <div>
            <label for="deskripsi" class="mb-2 block text-[13px] font-semibold">Deskripsi Singkat Kategori</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="250" placeholder="Contoh: Layanan pembersihan mendalam (deep clean), sedot tungau debu, dan pencucian basah higienis untuk berbagai jenis sofa, karpet kantor, karpet permadani, serta jok furniture rumah tangga."
                        class="w-full resize-y rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-[13px] leading-relaxed placeholder:text-ink-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/25">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            <div class="mt-2 flex items-center justify-between text-xs text-ink-400">
              <p id="deskripsi-hint">Maksimal 250 karakter disarankan.</p>
              <p id="hitung"></p>
            </div>
          </div>
        </div>

        <!-- Footer aksi -->
        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 bg-slate-50 px-7 py-4">
          <a href="{{ route('admin.kategoriMitra') }}" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-[13px] font-medium text-ink-600 transition hover:bg-slate-100">Batal</a>
          <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-2.5 text-[13px] font-semibold text-white shadow-md shadow-brand-500/30 transition hover:bg-brand-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v10m0 0-3.5-3.5M12 14l3.5-3.5"/><path d="M4 15v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/></svg>
            Edit &amp; Publikasikan Kategori
          </button>
        </div>
      </form>
    </div>
  </main>
</div>


<script>
  // Penghitung karakter deskripsi
  const desc = document.getElementById('deskripsi');
  const hitung = document.getElementById('hitung');
  if (desc && hitung) {
    const update = () => { hitung.textContent = desc.value.length + '/' + desc.maxLength; };
    desc.addEventListener('input', update);
    update();
  }
</script>
</body>
</html>