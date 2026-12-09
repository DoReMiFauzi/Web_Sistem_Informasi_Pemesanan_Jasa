<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Profil Saya - SIP Jasa</title>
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

    <a href="{{ route('costumer.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium text-ink-600 hover:bg-slate-50 hover:text-ink-900">
      <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <a href="{{ route('costumer.pesananSaya') }}" aria-current="page" class="mt-1.5 flex items-center gap-3 rounded-lg px-3 py-2 font-medium text-ink-600">
      <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 3v2h6V3M8 10h8M8 14h8M8 18h5"/></svg>
      Pesanan Saya
      @if($pesananAktif->count() > 0)
      <span class="ml-auto grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white">{{ $pesananAktif->count() }}</span>
      @endif

    <a href="{{ route('costumer.profile') }}" aria-current="page" class="mt-1.5 flex items-center gap-3 rounded-lg bg-brand-500 px-3 py-2.5 font-medium text-white">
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
  <header class="sticky top-0 z-20 flex h-[70px] items-center gap-4 border-b border-slate-200 bg-white px-4 sm:px-8">
    <label for="menu-toggle" aria-label="Buka menu" class="grid h-9 w-9 shrink-0 cursor-pointer place-items-center rounded-lg border border-slate-200 lg:hidden">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </label>

    <nav aria-label="Breadcrumb" class="hidden shrink-0 items-center gap-2 text-xs text-ink-900 sm:flex">
      <span aria-current="page" class="font-semibold text-brand-600">Profil Saya</span>
    </nav>
  </header>

 <main class="mx-auto max-w-4xl px-4 pb-8 pt-6 sm:px-6 lg:px-8">

    <!-- Judul -->
    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-[0.1em] text-brand-600">
      <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7z"/></svg>
      Profil Pelanggan
    </p>
    <div class="mt-0.5 flex flex-wrap items-center gap-2.5">
      <h1 class="font-display text-2xl font-bold leading-tight tracking-tight">Profil Saya</h1>
    </div>
    <p class="mt-1 max-w-xl text-sm leading-relaxed text-ink-600">
      Informasi kontak dan data alamat domisili utama Anda untuk pemesanan layanan SIP Jasa.
    </p>

    <!-- Kartu profil -->
    <section class="mt-5 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/80 sm:p-6" aria-label="Data profil pelanggan">

      <div class="flex flex-col gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-center">
        <div class="relative h-16 w-16 shrink-0 sm:h-20 sm:w-20">
          <div class="h-full w-full overflow-hidden rounded-full border-2 border-white bg-gradient-to-br from-slate-300 to-slate-500 shadow-sm ring-2 ring-indigo-200">
            <!-- Ganti dengan: <img src="assets/avatar.jpg" alt="Foto Budi Santoso" class="h-full w-full object-cover"> -->
            <span class="grid h-full w-full place-items-center font-display text-xl font-bold text-white sm:text-2xl" aria-hidden="true">BS</span>
          </div>
          <span class="absolute -bottom-0.5 -right-0.5 grid h-6 w-6 place-items-center rounded-full border-2 border-white bg-emerald-700 text-white" title="Terverifikasi">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4"/></svg>
          </span>
        </div>

        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h2 class="font-display text-xl font-bold leading-tight">{{ $pelanggan->nama_pelanggan }}</h2>
            <span class="rounded-full bg-indigo-100 px-2.5 py-0.5 text-[11px] font-bold text-brand-700">Pelanggan Terverifikasi</span>
          </div>
          <p class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-ink-600 sm:text-sm">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            Bergabung sejak {{ $pelanggan->created_at->translatedFormat('d F Y')}}
          </p>
        </div>
      </div>

      <div class="mt-5 space-y-3">
        <div class="rounded-xl border border-brand-100 bg-brand-50 p-3.5">
          <p class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-600">
            <span class="text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8.5" cy="11" r="2"/><path d="M5 16c.5-1.5 2-2 3.5-2s3 .5 3.5 2M14 10h4M14 14h4"/></svg></span>
            Nama Lengkap
          </p>
          <p class="mt-1 text-base font-medium">{{ $pelanggan->nama_pelanggan }}</p>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
          <div class="rounded-xl border border-brand-100 bg-brand-50 p-3.5">
            <div class="flex items-center justify-between gap-2">
              <p class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-600">
                <span class="text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
                Alamat Email
              </p>
              <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>Terverifikasi
              </span>
            </div>
            <p class="mt-1 break-all text-base font-medium">{{ $pelanggan->user->email }}</p>
            <p class="mt-1 text-xs text-ink-600">Digunakan untuk bukti bayar &amp; invoice tiket digital.</p>
          </div>

          <div class="rounded-xl border border-brand-100 bg-brand-50 p-3.5">
            <div class="flex items-center justify-between gap-2">
              <p class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-600">
                <span class="text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg></span>
                Nomor WhatsApp / HP
              </p>
              <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>Aktif
              </span>
            </div>
            <p class="mt-1 text-base font-medium">{{ $pelanggan->no_telp }}</p>
            <p class="mt-1 text-xs text-ink-600">Teknisi akan berkoordinasi via WhatsApp/Telepon ini.</p>
          </div>
        </div>

        <div class="rounded-xl border border-brand-100 bg-brand-50 p-3.5">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-600">
              <span class="text-brand-700"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
              Alamat Domisili Utama / Servis
            </p>
            <span class="inline-flex items-center gap-1 rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-bold text-brand-700">
              <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 2.4 1.8 3-.2 1 2.8 2.5 1.7-.9 2.9.9 2.9-2.5 1.7-1 2.8-3-.2L12 22l-2.4-1.8-3 .2-1-2.8-2.5-1.7.9-2.9-.9-2.9 2.5-1.7 1-2.8 3 .2z"/><path d="m9 12 2 2 4-4"/></svg>
              Alamat Utama / Default
            </span>
          </div>
          <div class="mt-2.5 flex items-start gap-2.5 rounded-lg border border-slate-100 bg-white p-3 shadow-sm shadow-slate-200/50">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <p class="pt-0.5 text-sm leading-relaxed">{{ $pelanggan->alamat ?? 'Alamat Belum Diisi' }}</p>
          </div>
        </div>
      </div>

      <div class="mt-5 border-t border-slate-200 pt-5">
        <a href="{{ route('costumer.editProfile', $pelanggan->id) }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-brand-500/30 transition hover:bg-brand-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
          Edit Profil
        </a>
      </div>
    </section>
  </main>
</div>

</body>
</html>