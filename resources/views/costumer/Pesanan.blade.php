<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Cuci AC Split Standar - Pesan Layanan - SIP Jasa</title>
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

    <a href="{{ route('costumer.dashboard') }}" aria-current="page" class="flex items-center gap-3 rounded-lg bg-brand-500 px-3 py-2 font-medium text-white">
      <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <a href="{{ route('costumer.pesananSaya') }}" class="mt-1.5 flex items-center gap-3 rounded-lg px-3 py-2 font-medium text-ink-600 hover:bg-slate-50 hover:text-ink-900">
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
  <main class="mx-auto max-w-4xl space-y-6 px-4 pb-12 pt-6 sm:px-8 sm:pt-10">

    <!-- Tombol menu (hanya layar kecil) -->
    <label for="menu-toggle" aria-label="Buka menu" class="grid h-9 w-9 cursor-pointer place-items-center rounded-lg border border-slate-200 bg-white lg:hidden">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </label>

    <!-- Detail layanan -->
    <article class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm shadow-slate-200/80" aria-label="Detail layanan">
      <div class="relative flex h-60 items-end bg-gradient-to-b from-brand-50 via-slate-200 to-slate-500 sm:h-80">
       <img src="{{ asset('storage/'. $layananJasa->foto_layanan) }}" alt="Cuci AC Split Standar" class="absolute inset-0 h-full w-full object-cover">
       <input type="hidden" name="layanan_id" value="{{ $layananJasa->id }}">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 via-transparent to-transparent"></div>
        <div class="relative p-6">
          <span class="inline-block rounded-full bg-brand-500 px-3 py-1 text-xs font-bold text-white">{{ $layananJasa->kategori->nama_kategori }}</span>
          <h1 class="mt-3 font-display text-2xl font-bold leading-tight text-white sm:text-[28px]">{{ $layananJasa->nama_layanan }}</h1>
        </div>
      </div>

      <div class="p-6">
        <h2 class="font-display text-[17px] font-bold">Deskripsi Layanan</h2>
        <p class="mt-2 text-[15px] leading-relaxed text-ink-600">{{ $layananJasa->deskripsi }}</p>

        <div class="mt-5 flex items-center gap-4 rounded-xl border border-brand-100 bg-brand-50 p-4">
          <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-500 font-display text-sm font-bold text-white" aria-hidden="true">MJ</span>
          <div>
            <p class="font-display text-sm font-bold">
              <span class="flex gap-1.5">
                {{ $layananJasa->mitra->nama_usaha }}
                @if ($layananJasa->mitra->status_langganan === 'pro' ||$layananJasa->mitra->status_langganan === 'pro' )
                <svg class="h-4 w-4 shrink-0 text-blue-500" viewBox="0 0 24 24" fill="currentColor" title="Mitra Berlangganan">
                  <path d="M22.5 12.5c0-1.58-.875-2.95-2.148-3.6.154-.435.238-.905.238-1.4 0-2.21-1.79-3.99-4-3.99-.495 0-.965.084-1.4.238C14.55 2.475 13.18 1.6 11.6 1.6c-1.58 0-2.95.875-3.6 2.148-.435-.154-.905-.238-1.4-.238-2.21 0-3.99 1.79-3.99 4 0 .495.084.965.238 1.4C1.575 9.55.7 10.92.7 12.5c0 1.58.875 2.95 2.148 3.6-.154.435-.238.905-.238 1.4 0 2.21 1.79 3.99 4 3.99.495 0 .965-.084 1.4-.238 1.05 1.273 2.42 2.148 4 2.148 1.58 0 2.95-.875 3.6-2.148.435.154.905.238 1.4.238 2.21 0 3.99-1.79 3.99-4 0-.495-.084-.965-.238-1.4 1.273-1.05 2.148-2.42 2.148-4z"/>
                  <path d="m9.8 17.3-4.2-4.2 1.4-1.4 2.8 2.8 7.4-7.4 1.4 1.4-8.8 8.8z" fill="#ffffff"/>
                </svg>
                @endif
              </p>
            </span>
            <p class="mt-0.5 flex items-center gap-1.5 text-[13px] text-ink-600"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l1.5-5h15L21 9M3 9v11h18V9M3 9c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3M9 20v-5h6v5"/></svg>{{ $layananJasa->mitra->alamat }}</p>
          </div>
        </div>
      </div>
    </article>

    <!-- Form pemesanan -->
    <form action="{{ route('costumer.pesananStore') }}" method="POST" class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80" aria-labelledby="form-judul">
    @csrf
        <input type="hidden" name="layanan_id" value="{{ $layananJasa->id }}">

      <h2 id="form-judul" class="font-display text-xl font-bold">Form Pemesanan</h2>

      <!-- Jadwal -->
      <fieldset class="mt-6">
        <legend class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.08em] text-ink-600 text-brand-700"><span class="text-brand-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span><span class="text-ink-600">Pilih Jadwal Kunjungan</span></legend>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
          <div>
            <label for="tanggal" class="mb-1.5 block text-[13px] text-ink-600">Tanggal Pengerjaan</label>
            <input id="tanggal" name="tanggal_pengerjaan" type="date" required placeholder="Pilih tanggal" class="h-11 w-full rounded-xl border border-brand-100 bg-brand-50 px-4 text-sm focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
          </div>
          <div>
            <label for="jam" class="mb-1.5 block text-[13px] text-ink-600">Jam Kedatangan</label>
            <input id="jam" name="jam_kedatangan" type="time" required placeholder="Pilih jam" class="h-11 w-full rounded-xl border border-brand-100 bg-brand-50 px-4 text-sm focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
          </div>
        </div>
      </fieldset>

      <!-- Alamat -->
<fieldset class="mt-6">
        <legend class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.08em] text-ink-600">
          <span class="text-brand-600">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </span>
          Alamat Pemesan / Lokasi Pengerjaan
        </legend>

        <div class="mt-3 rounded-xl border border-brand-100 bg-brand-50 p-4">
          <div class="mb-2 flex items-center justify-between gap-2">
            <label for="alamat" class="flex items-center gap-2 text-sm font-semibold text-ink-900">
              Rumah Utama/Alamat Lain
              <span class="rounded bg-indigo-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-brand-700">Tersimpan</span>
            </label>  
          </div>

          <textarea
            id="alamat"
            name="alamat"
            rows="2"
            required
            placeholder="Masukkan alamat lengkap lokasi pengerjaan..."
            class="w-full rounded-xl border border-brand-200 bg-white px-3.5 py-2.5 text-[13px] text-ink-900 placeholder:text-ink-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
          >{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
        </div>
      </fieldset>

      <!-- Catatan -->
      <div class="mt-6">
        <label for="catatan" class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.08em] text-ink-600"><span class="text-brand-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10"/></svg></span>Catatan Tambahan (Opsional)</label>
        <textarea id="catatan" name="catatan" rows="2" maxlength="250" placeholder="Contoh: AC berada di kamar utama lantai 2, teknisi mohon bawa tangga lipat..."
                  class="mt-3 w-full resize-y rounded-xl border border-brand-100 bg-brand-50 px-4 py-3 text-sm placeholder:text-ink-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20"></textarea>
      </div>

      <!-- Pembayaran -->
      <fieldset class="mt-6">
        <legend class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.08em] text-ink-600"><span class="text-brand-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg></span>Metode Pembayaran</legend>
        <label class="mt-3 flex cursor-pointer flex-wrap items-center gap-4 rounded-xl border-2 border-brand-500 bg-brand-50 p-4">
          <input type="radio" name="metode" value="cod" checked class="h-5 w-5 shrink-0 accent-brand-500">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-white text-brand-600 shadow-sm"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3M14 14l2.5 2.5a1 1 0 1 0 3-3l-3.9-3.9a3 3 0 0 0-4.2 0l-.9.9a1 1 0 0 1-1.4 0l-.9-.9a1 1 0 0 1 0-1.4L10 6M3 11l8 8"/></svg></span>
          <span class="min-w-0 flex-1">
            <span class="block text-sm font-semibold">Bayar di Tempat (COD / Tunai)</span>
            <span class="mt-0.5 block text-[13px] text-ink-600">Bayar langsung tunai kepada teknisi setelah seluruh pengerjaan selesai</span>
          </span>
          <span class="rounded bg-brand-500 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-white">Tunai COD</span>
        </label>
      </fieldset>

      <!-- Total + kirim -->
      <div class="mt-6 border-t border-dashed border-slate-200 pt-6">
        <div class="flex items-center justify-between">
          <p class="font-display text-base font-bold">Total Biaya</p>
          <p class="font-display text-[28px] font-bold leading-none text-mitra-700">Rp {{ number_format($layananJasa->harga, 0, ',', '.') }} </p> 
        </div>

        <button type="submit" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-6 py-4 text-base font-semibold text-white shadow-lg shadow-brand-500/30 transition hover:bg-brand-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500">
          Pesan Jasa Sekarang (Bayar COD) <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>

        <p class="mt-4 flex items-center justify-center gap-1.5 text-[11px] font-medium text-ink-600"><span class="text-emerald-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V5l8-3 8 3z"/><path d="m9 12 2 2 4-4"/></svg></span>Dilindungi Jaminan Bebas Risiko &amp; Garansi SIP Jasa</p>
      </div>
    </form>
  </main>
</div>

</body>
</html>