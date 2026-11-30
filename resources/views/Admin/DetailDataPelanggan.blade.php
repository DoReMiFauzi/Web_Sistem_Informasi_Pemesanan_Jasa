<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Detail Data Pelanggan - SIP Jasa Admin</title>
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
          <a href="{{ route('admin.dataPelanggan') }}" aria-current="page" class="flex items-center gap-3 rounded-lg bg-navy-800 px-3 py-2.5 font-medium text-white">
            <span class="h-2 w-2 rounded-full bg-brand-500 ring-4 ring-brand-500/25"></span>
            Data Pelanggan
            <span class="ml-auto rounded bg-brand-700/60 px-1.5 py-0.5 text-[11px] font-semibold text-brand-100">{{ $totalPelanggan }}</span>
          </a>
        </li>
        <li>
          <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:text-white">
            <span class="h-1.5 w-1.5 rounded-full bg-slate-600"></span>
            <span class="leading-tight">Data<br>Mitra</span>
            <span class="ml-auto text-xs text-slate-500">{{ $totalMitra }}</span>
          </a>
        </li>
        <li>
          <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:text-white">
            <span class="h-1.5 w-1.5 rounded-full bg-slate-600"></span>
            Kategori Layanan
            <span class="ml-auto text-xs text-slate-500">6</span>
          </a>
        </li>
      </ul>
    </details>

    <p class="mb-3 mt-9 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Manajemen &amp; Kontrol</p>
    <a href="#" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium hover:bg-navy-800 hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7z"/></svg>
      Profil Admin
    </a>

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
        <a href="{{ route('admin.dataPelanggan') }}" class="hover:text-ink-900">Data Pelanggan</a>
        <span class="text-slate-300">/</span>
        <span aria-current="page" class="rounded-md border border-brand-100 bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">Detail Data Pelanggan</span>
      </nav>
    </div>
  </header>

  <main class="px-4 pb-12 pt-6 sm:px-8">

    <!-- Judul -->
    <div>
      <p class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.1em] text-brand-700">
        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7z"/></svg>
        Profil Pelanggan
      </p>
      <h1 class="mt-2 font-display text-[28px] font-bold leading-tight tracking-tight">Profil</h1>
      <p class="mt-1 text-sm text-ink-600">Informasi kontak dan data alamat domisili utama Anda untuk pemesanan layanan SIP Jasa.</p>
    </div>

    <!-- Kartu profil -->
    <section class="mt-5 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm shadow-slate-200/80" aria-label="Profil pelanggan">

      <!-- Header profil -->
      <div class="flex flex-wrap items-center gap-5">
        <div class="relative h-[76px] w-[76px] shrink-0">
          <!-- Ganti dengan foto: <img src="assets/avatar.jpg" alt="Budi Santoso" class="h-full w-full rounded-full object-cover"> -->
          <div class="grid h-full w-full place-items-center rounded-full bg-gradient-to-br from-violet-400 via-indigo-400 to-brand-500 font-display text-xl font-bold text-white">{{ substr($pelangganProfile->nama_pelanggan, 0, 1) }}</div>
          <span class="absolute -bottom-0.5 -right-0.5 grid h-6 w-6 place-items-center rounded-full border-2 border-white bg-emerald-700 text-white" title="Terverifikasi">
            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>
          </span>
        </div>

        <div>
          <div class="flex flex-wrap items-center gap-2.5">
            <h2 class="font-display text-[22px] font-bold leading-tight">{{ $pelangganProfile->nama_pelanggan }}</h2>
            <span class="rounded-md bg-indigo-100 px-2.5 py-1 text-[11px] font-semibold text-brand-700">Pelanggan Terverifikasi</span>
          </div>
          <p class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] text-ink-600">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            {{ $pelangganProfile->created_at }}
            @if($pelangganProfile->status === 'aktif')
            <span class="text-slate-400" aria-hidden="true">•</span>
            <span class="flex items-center gap-1.5 font-bold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>Akun Aktif</span>
            @else
            <span class="text-red-400" aria-hidden="true">•</span>
            <span class="flex items-center gap-1.5 font-bold text-red-700"><span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>Akun Nonaktif</span>
            @endif
        </p>
        </div>
      </div>

      <!-- Data -->
      <div class="mt-6 space-y-4">

        <div class="rounded-xl border border-brand-100 bg-brand-50/70 p-4">
          <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.06em] text-ink-600">
            <svg class="h-3.5 w-3.5 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8.5" cy="11" r="2"/><path d="M5 16c.5-1.5 2-2 3.5-2s3 .5 3.5 2M14 10h4M14 14h4"/></svg>
            Nama Lengkap
          </p>
          <p class="mt-1.5 font-display text-[17px] font-bold">{{ $pelangganProfile->nama_pelanggan }}</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
          <div class="rounded-xl border border-brand-100 bg-brand-50/70 p-4">
            <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.06em] text-ink-600">
              <svg class="h-3.5 w-3.5 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
              Alamat Email
            </p>
            <p class="mt-1.5 break-all font-display text-[17px] font-bold">{{ $pelangganProfile->user->email }}</p>
            <p class="mt-1 text-xs text-ink-500">Digunakan untuk bukti bayar &amp; Invoice tiket digital.</p>
          </div>

          <div class="rounded-xl border border-brand-100 bg-brand-50/70 p-4">
            <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.06em] text-ink-600">
              <svg class="h-3.5 w-3.5 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
              Nomor WhatsApp / HP
            </p>
            <p class="mt-1.5 font-display text-[17px] font-bold">{{ $pelangganProfile->user->no_telp }}</p>
            <p class="mt-1 text-xs text-ink-500">Teknisi akan berkoordinasi via WhatsApp/Telepon ini.</p>
          </div>
        </div>

        <div class="rounded-xl border border-brand-100 bg-brand-50/70 p-4">
          <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.06em] text-ink-600">
            <svg class="h-3.5 w-3.5 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
            Alamat Domisili Utama / Servis
          </p>
          <div class="mt-3 flex items-start gap-3 rounded-xl bg-white p-4 shadow-sm shadow-slate-200/70">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-100 text-brand-700">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <p class="pt-0.5 text-[13px] leading-relaxed">{{ $pelangganProfile->alamat ?? 'Alamat Belum Tersedia' }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Kembali -->
    <a href="{{ route('admin.dataPelanggan') }}" class="ml-0 mt-8 inline-flex items-center gap-2 rounded-lg bg-brand-700 px-5 py-3 text-xs font-bold text-white shadow-md shadow-brand-700/25 transition hover:bg-brand-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700 sm:ml-5">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      Kembali ke Data pelanggan
    </a>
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

  // Submenu Kelola Pengguna
  const usersToggle = document.getElementById('users-toggle');
  const usersMenu = document.getElementById('users-menu');
  const usersChevron = document.getElementById('users-chevron');

  usersToggle.addEventListener('click', () => {
    const open = usersToggle.getAttribute('aria-expanded') !== 'true';
    usersToggle.setAttribute('aria-expanded', String(open));
    usersMenu.classList.toggle('hidden', !open);
    usersChevron.classList.toggle('rotate-180', !open);
  });
</script>

</body>
</html>