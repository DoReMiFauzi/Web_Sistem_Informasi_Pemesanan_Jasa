<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Detail Approval Mitra - SIP Jasa Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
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



<input type="checkbox" id="menu-toggle" class="peer sr-only">
<label for="menu-toggle" aria-hidden="true" class="fixed inset-0 z-30 hidden bg-black/50 peer-checked:block lg:hidden"></label>

<div id="overlay" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

<!-- ============ SIDEBAR ============ -->

<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-[260px] -translate-x-full flex-col overflow-y-auto bg-navy-900 text-slate-400 transition-transform duration-200 lg:translate-x-0" aria-label="Navigasi admin">
  <div class="flex items-center gap-3 px-8 pb-6 pt-6">
    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-500 text-white shadow-lg shadow-brand-500/40">
        <img src="{{ asset('assets/icon-sipjasa-solid.svg') }}" alt="Logo SIP Jasa" class="h-10 w-10">
    </span>
    <div class="leading-tight">
      <div class="flex items-center gap-1.5">
        <span class="font-display text-[15px] font-bold text-white">SIP Jasa</span>
      </div>
      <span class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-500">Admin</span>
    </div>
  </div>

  <nav class="flex-1 px-3 pb-6 text-[13px]">
    <p class="mb-3 mt-5 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-300">Operasional Utama</p>

    <a href="#" aria-current="page" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium bg-brand-500 text-white">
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

    <!-- Kelola Pengguna + submenu -->
    <button type="button" id="users-toggle" aria-expanded="true" aria-controls="users-menu"
            class="mt-2 flex w-full items-center gap-3 rounded-xl px-3 py-3 hover:bg-navy-800 font-semibold hover:text-white shadow-lg ">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3"/><circle cx="5" cy="9" r="2"/><circle cx="19" cy="9" r="2"/><path d="M7 20c0-3 2.2-5 5-5s5 2 5 5M1 19c0-2 1.5-3.5 4-3.5M23 19c0-2-1.5-3.5-4-3.5"/></svg>
      Kelola Pengguna
      <svg id="users-chevron" class="ml-auto h-4 w-4 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </button>

    <ul id="users-menu" class="relative ml-[17px] mt-2 space-y-1 border-l-2 border-brand-500 pl-[17px]">
      <li>
        <a href="#" aria-current="page" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:text-white">
          <span class="h-1.5 w-1.5 rounded-full bg-slate-600""></span>
          Data Pelanggan
          <span class="ml-auto text-xs text-slate-500">{{ $totalPelanggan }}</span>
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

  <main class="space-y-5 px-4 pb-12 pt-5 sm:px-8">

    <!-- Judul -->
    <div>
      <a href="{{ route('admin.approvalMitra') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-700 hover:underline">
        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Kembali ke Approval Mitra
      </a>
      <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-[28px] font-bold leading-tight tracking-tight">Detail Pendaftaran Mitra</h1>
        @if($mitraProfile->status === 'pending')
        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold bg-amber-50 text-amber-800">
          <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Menunggu Review
        </span>
        @elseif($mitraProfile->status === 'approved')
        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold bg-green-50 text-green-800">
          <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>Akun Diterima
        </span>
        @else
        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold bg-red-50 text-red-800">
          <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>Akun Ditolak
        </span>
        @endif
      </div>
    </div>

    <!-- Profil usaha + data pemilik -->
    <div class="grid gap-5 lg:grid-cols-[5fr_7fr]">

      <!-- Profil usaha -->
      <section class="relative flex flex-col overflow-hidden rounded-2xl bg-white p-6 shadow-sm shadow-slate-200/80" aria-label="Profil usaha">
        <div class="pointer-events-none absolute -right-7 -top-7 h-32 w-32 rounded-full bg-brand-50" aria-hidden="true"></div>

        <div class="relative flex items-start gap-4">
          <span class="grid h-20 w-20 shrink-0 place-items-center rounded-2xl bg-brand-500 font-display text-[28px] font-semibold text-white">{{ substr($mitraProfile->nama_usaha, 0, 2) }}</span>
          <div class="min-w-0 pt-1">
            <p class="text-[11px] uppercase tracking-[0.08em] text-ink-500">Profil Usaha</p>
            <h2 class="mt-1 font-display text-[22px] font-bold leading-tight">{{ $mitraProfile->nama_usaha }}</h2>
          </div>
        </div>

        <div class="relative mb-3 flex items-center justify-between gap-3 rounded-xl bg-brand-50 px-4 py-3 lg:mt-auto lg:pt-3">
          <span class="flex items-center gap-2 text-[12px] text-ink-600">
            <svg class="h-4 w-4 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            Tanggal Daftar
          </span>
          <span class="font-mono text-xs font-bold">{{ $mitraProfile->created_at }}</span>
        </div>
      </section>

      <!-- Data pemilik -->
      <section class="rounded-2xl bg-white p-6 shadow-sm shadow-slate-200/80" aria-label="Data pemilik">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h2 class="flex items-center gap-2 font-display text-lg font-semibold">
            <svg class="h-[18px] w-[18px] text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8.5" cy="11" r="2"/><path d="M5 16c.5-1.5 2-2 3.5-2s3 .5 3.5 2M14 10h4M14 14h4"/></svg>
            Data Pemilik Lengkap
          </h2>
          <span class="rounded-full bg-emerald-100 px-3 py-1 text-[11px] font-semibold text-emerald-800">Identitas Terlampir</span>
        </div>

        <dl class="mt-5 grid gap-3 sm:grid-cols-2">
          <div class="rounded-xl bg-brand-50 p-4">
            <dt class="text-[11px] uppercase tracking-[0.08em] text-ink-500">Nama Lengkap Pemilik</dt>
            <dd class="mt-1.5 text-[15px] font-bold">{{ $mitraProfile->nama_mitra }}</dd>
          </div>
          <div class="rounded-xl bg-brand-50 p-4">
            <dt class="text-[11px] uppercase tracking-[0.08em] text-ink-500">NIK KTP</dt>
            <dd class="mt-1.5 break-all font-mono text-sm font-bold">{{ $mitraProfile->NIK }}</dd>
          </div>
          <div class="rounded-xl bg-brand-50 p-4">
            <dt class="text-[11px] uppercase tracking-[0.08em] text-ink-500">Nomor WhatsApp / HP</dt>
            <dd class="mt-1.5 flex items-center gap-2 font-mono text-sm font-bold">
              <svg class="h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
                {{ $mitraProfile->no_telp }}
            </dd>
          </div>
          <div class="rounded-xl bg-brand-50 p-4">
            <dt class="text-[11px] uppercase tracking-[0.08em] text-ink-500">Email</dt>
            <dd class="mt-1.5 flex items-center gap-2 break-all font-mono text-sm font-bold">
              <svg class="h-4 w-4 shrink-0 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
              {{ $mitraProfile->user->email }}
            </dd>
          </div>
        </dl>
      </section>
    </div>

    <!-- Informasi operasional + foto KTP -->
        <section class="rounded-2xl bg-white p-6 shadow-sm shadow-slate-200/80" aria-label="Informasi operasional">
        <h2 class="flex items-center gap-2 font-display text-lg font-semibold">
            <svg class="h-[18px] w-[18px] text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21c0-3.5 3-6 7-6M17 14v1.5M17 20.5V22M13.5 17.5H12M22 17.5h-1.5M14.5 15l1 1M19.5 20l1 1M20.5 15l-1 1M15.5 20l-1 1"/><circle cx="17" cy="17.5" r="1.8"/></svg>
            Informasi Operasional &amp; Keahlian
        </h2>

        <figure class="mx-auto mt-5 max-w-3xl rounded-2xl bg-brand-50 p-5">
            <figcaption class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.08em] text-ink-600">
            <svg class="h-4 w-4 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8.5" cy="11" r="2"/><path d="M5 16c.5-1.5 2-2 3.5-2s3 .5 3.5 2M14 10h4M14 14h4"/></svg>
            Foto KTP Elektronik (Asli)
            </figcaption>
            <div class="relative mt-4 aspect-[16/9] w-full overflow-hidden rounded-xl bg-slate-200">
                    <img src="{{ asset('storage/'.$mitraProfile->foto_ktp) }}" alt="Foto KTP" class="h-full w-full object-contain">
            </div>
        </figure>
        </section>

    <!-- Keputusan -->
    <section class="rounded-2xl bg-white p-5 shadow-sm shadow-slate-200/80" aria-label="Keputusan verifikasi">
      <p class="flex items-center gap-2 text-[13px] text-ink-600">
        <svg class="h-4 w-4 shrink-0 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V5l8-3 8 3z"/><path d="m9 12 2 2 4-4"/></svg>
        Pastikan seluruh data identitas dan legalitas usaha telah diverifikasi sebelum mengambil keputusan.
      </p>
      @if($mitraProfile->status === 'pending')
      <div class="mt-4 flex flex-wrap items-center justify-end gap-3">
        <form action="{{ route('admin.rejectMitra', $mitraProfile->id) }}" method="POST" onsubmit="return confirm('Tolak pendaftaran mitra ini?')">
          @csrf
          <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-red-600 shadow-sm shadow-slate-300/60 transition hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
            Tolak Pendaftaran
          </button>
        </form>

        <form action="{{ route('admin.approveMitra', $mitraProfile->id) }}" method="POST" onsubmit="return confirm('Setujui pendaftaran mitra ini?')">
          @csrf
          <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-500/30 transition hover:bg-emerald-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>
            Setujui Mitra
          </button>
        </form>
      </div>
      @endif
    </section>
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