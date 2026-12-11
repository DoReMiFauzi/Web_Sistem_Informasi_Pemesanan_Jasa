<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Edit Layanan Jasa - SIP Jasa Mitra</title>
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
  <main class="px-4 pb-12 pt-8 sm:px-8">

    <!-- Tombol menu (hanya layar kecil) -->
    <label for="menu-toggle" aria-label="Buka menu" class="mb-4 grid h-9 w-9 cursor-pointer place-items-center rounded-lg border border-slate-200 bg-white lg:hidden">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </label>

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-ink-600">
      <a href="{{ route('mitra.katalogJasaMitra') }}" class="hover:text-ink-900">Katalog Jasa Saya</a>
      <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
      <span aria-current="page" class="text-brand-600">Edit Layanan Jasa</span>
    </nav>

    <!-- Judul + kembali -->
    <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
      <div>
        <h1 class="font-display text-[28px] font-bold leading-tight tracking-tight">Edit Layanan Jasa</h1>
        <p class="mt-1 text-[13px] text-ink-600">Perbarui rincian informasi jasa, tarif harga, dan foto dokumentasi layanan Anda secara berkala.</p>
      </div>
      <a href="{{ route('mitra.katalogJasaMitra') }}" class="inline-flex shrink-0 items-center gap-2 self-start rounded-xl bg-white px-5 py-3 text-[15px] font-semibold shadow-sm shadow-slate-200/80 transition hover:bg-slate-50">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Kembali ke Katalog
      </a>
    </div>

    <form action="{{ route('mitra.editKatalogJasa', $layananJasa->id) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
        @method('PUT')
        @csrf
      <div class="grid gap-6 lg:grid-cols-[1.43fr_1fr]">
        @if ($errors->any())
            <div class="col-span-full rounded-lg bg-rose-50 p-4 text-sm text-rose-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <!-- Informasi dasar -->
        <section class="self-start overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm shadow-slate-200/80" aria-label="Informasi dasar layanan">
          <div class="flex flex-wrap items-center justify-between gap-3 bg-brand-50/70 px-6 py-4">
            <div class="flex items-center gap-3">
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-indigo-100 text-brand-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></svg>
              </span>
              <div class="leading-tight">
                <h2 class="font-display text-base font-bold">Informasi Dasar Layanan</h2>
                <p class="mt-0.5 text-xs text-ink-600">Atribut inti yang ditampilkan kepada calon pelanggan</p>
              </div>
            </div>
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-emerald-700">Katalog Aktif</span>
          </div>

          <div class="space-y-5 p-6">
            <div>
              <div class="mb-2 flex items-center justify-between">
                <label for="nama_layanan" class="text-xs font-bold">Nama Layanan Jasa</label>
                <span class="text-[11px] text-ink-500">Maks. 80 Karakter</span>
              </div>
              <input id="nama_layanan" name="nama_layanan" type="text" required maxlength="80" placeholder="Isi Nama Layanan Jasa" value="{{ old('nama_layanan', $layananJasa->nama_layanan) }}" aria-describedby="nama-hint" class="h-11 w-full rounded-xl border border-slate-200 bg-white px-4 text-sm placeholder:text-ink-400 focus:border-mitra-500 focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
              <p id="nama-hint" class="mt-2 text-[13px] text-ink-600">Tuliskan nama spesifik yang mencakup spesifikasi unit kerja.</p>
            </div>

            <div>
              <label for="kategori" class="mb-2 block text-xs font-bold">Kategori Layanan</label>
              <div class="relative">
                <select id="kategori" name="kategori" required aria-describedby="kategori-hint" class="h-11 appearance-none pr-10 w-full rounded-xl border border-slate-200 bg-white px-4 text-sm placeholder:text-ink-400 focus:border-mitra-500 focus:outline-none focus:ring-2 focus:ring-mitra-500/20">
                <option value="" disabled>Pilih Kategori</option>
                @foreach($kategori as $item)
                    <option value="{{ $item->id }}" {{ old('kategori', $layananJasa->kategori_id ?? '') == $item->id ? 'selected' : '' }}>
                    {{ $item->nama_kategori }}
                    </option>
                @endforeach
                </select>
                <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
              </div>
              <p id="kategori-hint" class="mt-2 text-[13px] text-ink-600">Kategori membantu verifikator menetapkan standar SOP pengerjaan.</p>
            </div>

            <div>
            <label for="tarif_dasar" class="mb-2 block text-xs font-bold">Tarif Layanan Dasar</label>
            <div class="flex overflow-hidden rounded-xl border border-slate-200 focus-within:border-mitra-500 focus-within:ring-2 focus-within:ring-mitra-500/20">
                <span class="grid w-14 shrink-0 place-items-center bg-indigo-100 text-xs font-bold text-ink-900" aria-hidden="true">Rp</span>
                
                <!-- Input Tarif -->
                <input id="tarif_dasar" name="harga" type="text" inputmode="numeric" required value="{{ old('harga', number_format($layananJasa->harga, 0, ',', '.')) }}" aria-describedby="tarif-hint"
                    class="h-11 min-w-0 flex-1 border-0 bg-white px-4 text-base font-medium focus:outline-none focus:ring-0">
                
                <!-- Select Satuan -->
                <div class="relative flex shrink-0 items-center border-l border-slate-200 bg-slate-50">
                <select id="satuan_id" name="satuan" required class="h-11 appearance-none bg-transparent pl-3 pr-8 text-[13px] font-medium text-ink-600 focus:outline-none">
                    <option value="" disabled>Pilih Satuan</option>
                    @foreach($satuan as $item)
                    <option value="{{ $item->id }}" {{ old('satuan_id', $layananJasa->satuan_id ?? '') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_satuan }}
                    </option>
                    @endforeach
                </select>
                <!-- Ikon Panah Kebawah -->
                <svg class="pointer-events-none absolute right-2.5 h-4 w-4 text-ink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
                </div>
            </div>
            <p id="tarif-hint" class="mt-2 text-[13px] leading-relaxed text-ink-600">Nominal jasa teknisi resmi di luar penggantian suku cadang atau pengisian freon tambahan.</p>
            </div>

            <div>
              <div class="mb-2 flex items-center justify-between">
                <label for="deskripsi" class="text-xs font-bold">Deskripsi &amp; Cakupan Pekerjaan</label>
                <span class="text-[11px] text-ink-500">Detail SOP Transparan</span>
              </div>
              <textarea id="deskripsi" name="deskripsi" rows="6" required class="resize-y py-3 text-[15px] leading-relaxed w-full rounded-xl border border-slate-200 bg-white px-4 text-sm placeholder:text-ink-400 focus:border-mitra-500 focus:outline-none focus:ring-2 focus:ring-mitra-500/20">{{ $layananJasa->deskripsi }}</textarea>
            </div>
          </div>
        </section>

        <!-- Foto & dokumentasi -->
        <section class="self-start rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80" aria-label="Foto dan dokumentasi">
          <div class="flex items-center justify-between gap-3">
            <h2 class="flex items-center gap-2.5 font-display text-lg font-bold">
              <svg class="h-5 w-5 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="7" y="3" width="14" height="14" rx="2"/><path d="M3 7v12a2 2 0 0 0 2 2h12"/><circle cx="12" cy="8" r="1.5"/><path d="m21 13-3.5-3.5L9 17"/></svg>
              Foto &amp; Dokumentasi
            </h2>
          </div>

        <!-- Foto utama -->
        <p class="mt-6 text-xs font-bold">Foto Sampul Utama</p>
        <input id="foto_utama" name="foto_layanan" type="file" accept="image/jpeg,image/png" class="peer sr-only">
        <div class="relative mt-3 aspect-[16/10] overflow-hidden rounded-2xl bg-gradient-to-b from-slate-300 via-slate-400 to-slate-600">
        <img id="foto-preview" src="{{ asset('storage/' . $layananJasa->foto_layanan) }}" alt="Foto utama layanan" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>

        <span class="absolute left-3 top-0 inline-flex items-center gap-1.5 rounded-b-lg bg-emerald-500 px-3 py-1.5 text-[11px] font-bold text-white">
            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/></svg>
            Foto Utama Aktif
        </span>

        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-3 text-white">
            <div class="min-w-0">
            <p id="foto-nama" class="truncate text-xs font-bold">{{ basename($layananJasa->foto_layanan) }}</p>
            </div>
            <label for="foto_utama" class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg bg-white px-3 py-2 text-xs font-bold text-ink-900 shadow transition hover:bg-slate-100 peer-focus-visible:ring-2 peer-focus-visible:ring-white">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8M21 3v5h-5M21 12a9 9 0 0 1-15.5 6.2L3 16M3 21v-5h5"/></svg>
            Ganti Foto
            </label>
        </div>
        </div>
        <p id="foto-error" role="alert" class="mt-2 hidden text-xs font-medium text-red-600"></p>
        </section>
      </div>

      <!-- Aksi -->
      <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-100 bg-white p-6 shadow-lg shadow-slate-200/80">
        <a href="{{ route('mitra.katalogJasaMitra') }}" class="inline-flex items-center rounded-xl bg-brand-50 px-6 py-3 text-[15px] font-semibold transition hover:bg-brand-100">Batal</a>
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-6 py-3 text-[15px] font-semibold text-white shadow-md shadow-emerald-500/30 transition hover:bg-emerald-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
          <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>
          Simpan Perubahan Layanan
        </button>
      </div>
    </form>
  </main>
</div>

<script>
  const MAKS = 5 * 1024 * 1024; // 5 MB
  const TIPE = ['image/jpeg', 'image/png'];

  // Format tarif: hanya angka, dengan titik pemisah ribuan
  const tarif = document.getElementById('tarif_dasar');
  if (tarif) {
    tarif.addEventListener('input', () => {
      const digits = tarif.value.replace(/\D/g, '');
      tarif.value = digits ? Number(digits).toLocaleString('id-ID') : '';
    });
  }

  // Ganti foto utama: pratinjau + validasi
  const utama = document.getElementById('foto_layanan');
  const preview = document.getElementById('foto-preview');
  const namaFoto = document.getElementById('foto-nama');
  const galat = document.getElementById('foto-error');

  if (utama && preview && namaFoto && galat) {
    utama.addEventListener('change', () => {
      const file = utama.files[0];
      galat.classList.add('hidden');
      if (!file) return;

      if (!TIPE.includes(file.type)) {
        galat.textContent = 'Format harus JPG atau PNG.';
        utama.value = '';
        galat.classList.remove('hidden');
      } else if (file.size > MAKS) {
        galat.textContent = 'Ukuran foto maksimal 5 MB.';
        utama.value = '';
        galat.classList.remove('hidden');
      } else {
        if (preview.src) URL.revokeObjectURL(preview.src);
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        namaFoto.textContent = file.name;
      }
    });
  }
</script>
</body>
</html>