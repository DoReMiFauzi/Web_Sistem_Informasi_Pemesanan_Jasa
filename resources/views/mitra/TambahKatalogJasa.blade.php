<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Tambah Jasa Baru - SIP Jasa Mitra</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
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

    <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 hover:bg-side-hover hover:text-white">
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
          <a href="{{ route('mitra.katalogJasaMitra') }}" class="hover:text-ink-900">Katalog Jasa Saya</a>
          <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
          <span aria-current="page" class="font-medium text-brand-700">Tambah Jasa Baru</span>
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
    <form action="{{ route('mitra.tambahKatalogJasa') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
      <div class="grid gap-6 lg:grid-cols-[1.43fr_1fr]">
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <!-- Informasi dasar -->
        <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80" aria-label="Informasi dasar layanan">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.1-3.1a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/></svg>
          </span>
          <div class="leading-tight">
            <h2 class="font-display text-base font-bold">Informasi Dasar Layanan</h2>
            <p class="mt-1 text-[13px] text-ink-600">Identitas utama layanan yang langsung dilihat pembeli.</p>
          </div>
        </div>

          <div class="mt-5 space-y-5">
            <div>
              <div class="mb-2 flex items-center justify-between">
                <label for="nama_layanan" class="text-[13px] font-bold">Nama Layanan Jasa <span class="text-red-600" aria-hidden="true">*</span></label>
                <span id="hitung-nama" class="rounded-md bg-brand-50 px-2 py-0.5 text-[11px] font-semibold text-ink-600"></span>
              </div>
              <input id="nama_layanan" name="nama_layanan" type="text" required maxlength="80" placeholder="Contoh: Cuci AC Split Standar (0.5 - 2 PK)" aria-describedby="nama-hint"
                     class="h-11 w-full rounded-xl border border-slate-200 bg-white px-4 text-sm placeholder:text-ink-400 focus:border-mitra-500 focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
              <p id="nama-hint" class="mt-2 flex items-center gap-1.5 text-[11px] text-ink-500">
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                Gunakan nama yang spesifik dan memuat tipe unit agar memudahkan pencarian.
              </p>
            </div>

            <div>
              <label for="kategori" class="mb-2 block text-[13px] font-bold">Kategori Layanan <span class="text-red-600" aria-hidden="true">*</span></label>
              <div class="relative">
                <select id="kategori" name="kategori" required class="h-11 appearance-none pr-10 w-full rounded-xl border border-slate-200 bg-white px-4 text-sm placeholder:text-ink-400 focus:border-mitra-500 focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
                  <option value="" selected disabled>Pilih Kategori</option>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
                    @endforeach
                </select>
                <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
              </div>
            </div>

            <div>
              <label for="deskripsi" class="mb-2 block text-[13px] font-bold">Deskripsi &amp; Cakupan Pekerjaan <span class="text-red-600" aria-hidden="true">*</span></label>
              <textarea id="deskripsi" name="deskripsi" rows="6" required placeholder="Deskripsikan layanan jasa dan cakupan pekerjaan yang disediakan..." class="resize-y py-3 leading-relaxed w-full rounded-xl border border-slate-200 bg-white px-4 text-sm placeholder:text-ink-400 focus:border-mitra-500 focus:outline-none focus:ring-2 focus:ring-mitra-500/20"></textarea>
            </div>
          </div>
        </section>

        <!-- Foto dokumentasi -->
        <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80" aria-label="Foto dokumentasi layanan">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L8 6H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4"/><circle cx="12" cy="13" r="3.5"/><path d="M19 3v4M17 5h4"/></svg>
          </span>
          <div class="leading-tight">
            <h2 class="font-display text-base font-bold">Foto Dokumentasi Layanan</h2>
            <p class="mt-1 text-[13px] text-ink-600">Format JPG/PNG, rasio 16:9 atau 4:3 maks 2 MB.</p>
          </div>
        </div>

          <div class="mt-5">
            <input id="foto" name="foto_layanan" type="file" accept="image/jpeg,image/png" class="peer sr-only">
            <label for="foto" class="relative block aspect-[16/9] w-full cursor-pointer overflow-hidden rounded-xl bg-slate-100 ring-offset-2 transition hover:bg-slate-200 peer-focus-visible:ring-2 peer-focus-visible:ring-mitra-500">
              <img id="foto-preview" alt="Pratinjau foto layanan" class="absolute inset-0 hidden h-full w-full object-cover">
              <span id="foto-kosong" class="absolute inset-0 grid place-items-center text-center text-xs text-ink-500">
                <span>
                  <svg class="mx-auto mb-2 h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="m21 15-4.5-4.5L6 21"/></svg>
                  Klik untuk unggah foto<br><span class="text-ink-400">JPG / PNG, maks 2 MB</span>
                </span>
              </span>
            </label>
            <p id="foto-error" role="alert" class="mt-2 hidden text-xs font-medium text-red-600"></p>

            <div class="mt-4 flex gap-3 rounded-xl border border-brand-100 bg-brand-50 p-4">
              <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.2 1 2V17h6v-.3c0-.8.4-1.5 1-2A7 7 0 0 0 12 2z"/></svg>
              <p class="text-[13px] leading-relaxed text-ink-600"><strong class="text-brand-700">Tips Foto SIP Jasa:</strong> Gunakan dokumentasi pengerjaan asli saat teknisi bertugas memakai seragam rapi untuk melipatgandakan konversi pesanan.</p>
            </div>
          </div>
        </section>
      </div>

      <!-- Tarif -->
      <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80" aria-label="Tarif">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg>
          </span>
          <div class="leading-tight">
            <h2 class="font-display text-base font-bold">Tarif</h2>
            <p class="mt-1 text-[13px] text-ink-600">Tentukan harga standar, lama waktu kerja, dan proteksi garansi purna-jasa.</p>
          </div>
        </div>

        <div class="mt-5 grid gap-6 md:grid-cols-2">
          <div>
            <label for="tarif_dasar" class="mb-2 block text-[13px] font-bold">Tarif Dasar <span class="text-red-600" aria-hidden="true">*</span></label>
            <div class="relative">
              <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-base text-ink-500" aria-hidden="true">Rp</span>
              <input id="tarif" name="harga" type="text" inputmode="numeric" required  placeholder="0" aria-describedby="tarif-hint"
                     class="h-12 pl-12 text-base font-bold w-full rounded-xl border border-slate-200 bg-white px-4 text-sm placeholder:text-ink-400 focus:border-mitra-500 focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
            </div>
            <p id="tarif-hint" class="mt-2 flex items-center gap-1.5 text-[11px] text-ink-500">
              <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>
              Sudah termasuk biaya transport awal.
            </p>
          </div>

          <div>
            <label for="satuan" class="mb-2 block text-[13px] font-bold">Satuan Hitung Biaya <span class="text-red-600" aria-hidden="true">*</span></label>
            <div class="relative">
              <select id="satuan" name="satuan" required aria-describedby="satuan-hint" class="h-12 appearance-none pr-10 w-full rounded-xl border border-slate-200 bg-white px-4 text-sm placeholder:text-ink-400 focus:border-mitra-500 focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
                <option value="" selected disabled>Pilih Satuan</option>    
                    @foreach($satuan as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_satuan }}</option>
                    @endforeach
              </select>
              <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
            </div>
            <p id="satuan-hint" class="mt-2 max-w-xs text-[11px] leading-relaxed text-ink-500">Satuan yang akan dihitung kelipatannya oleh sistem checkout.</p>
          </div>
        </div>
      </section>

      <!-- Aksi -->
      <div class="flex flex-wrap items-center justify-end gap-3 rounded-2xl border border-slate-100 bg-white p-4 shadow-lg shadow-slate-200/80">
        <a href="{{ route('mitra.katalogJasaMitra') }}" class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-[15px] font-bold transition hover:bg-slate-50">Batal / Kembali</a>
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-mitra-500 px-6 py-3 text-[15px] font-bold text-white shadow-md shadow-mitra-500/30 transition hover:bg-mitra-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-mitra-500">
          <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>
          Simpan &amp; Publikasikan Layanan
        </button>
      </div>
    </form>
  </main>
</div>


<script>
  // Penghitung karakter nama layanan
  const nama = document.getElementById('nama_layanan');
  const hitungNama = document.getElementById('hitung-nama');
  if (nama && hitungNama) {
    const update = () => { hitungNama.textContent = nama.value.length + '/' + nama.maxLength; };
    nama.addEventListener('input', update);
    update();
  }

// Format tarif: hanya angka, dengan titik pemisah ribuan
  const tarif = document.getElementById('tarif');
  if (tarif) {
    tarif.addEventListener('input', () => {
      // Hapus semua karakter yang bukan angka
      const digits = tarif.value.replace(/\D/g, '');
      // Format angka dengan pemisah ribuan (Format Indonesia)
      tarif.value = digits ? Number(digits).toLocaleString('id-ID') : '';
    });
  } 
  // Pratinjau dan validasi foto
  const foto = document.getElementById('foto');
  const preview = document.getElementById('foto-preview');
  const kosong = document.getElementById('foto-kosong');
  const galat = document.getElementById('foto-error');
  if (foto && preview && kosong && galat) {
    foto.addEventListener('change', () => {
      const file = foto.files[0];
      galat.classList.add('hidden');
      if (!file) return;
      if (!['image/jpeg', 'image/png'].includes(file.type)) {
        galat.textContent = 'Format harus JPG atau PNG.';
      } else if (file.size > 5 * 1024 * 1024) {
        galat.textContent = 'Ukuran foto maksimal 5 MB.';
      } else {
        if (preview.src) URL.revokeObjectURL(preview.src);
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        kosong.classList.add('hidden');
        return;
      }
      foto.value = '';
      galat.classList.remove('hidden');
    });
  }
</script>
</body>
</html>