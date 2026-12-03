<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Approval Mitra - SIP Jasa Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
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
        brand: { 50: '#eff4ff', 100: '#dbe6fe', 500: '#2563eb', 600: '#1d5be0', 700: '#0b4bc9' },
        mitra: { 50: '#e8f7ef', 600: '#0f7a4f', 700: '#0b6a43' },
        ink: { 900: '#0f172a', 600: '#475569', 500: '#64748b', 400: '#94a3b8' }
      }
    }
  }
}
</script>
</head>
<body class="min-h-screen bg-[#f6f8fd] font-sans text-ink-900 antialiased">

<!-- Overlay mobile -->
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

    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium hover:bg-navy-800 hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 14l4-4"/><path d="M3.3 17a10 10 0 1 1 17.4 0"/><path d="M3.3 17h17.4"/></svg>
      Dashboard
    </a>

    <!-- Aktif: Approval Mitra -->
    <a href="{{ route('admin.approvalMitra') }}" aria-current="page" class="mt-1 flex items-center gap-3 rounded-xl bg-brand-500 px-3 py-2.5 font-medium text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21c0-3.5 3-6 7-6M16 19l2 2 4-4"/></svg>
      Approval Mitra
      @if($totalMitraNonAktif > 0)
      <span class="ml-auto grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1.5 text-[11px] font-bold text-white">{{ $totalMitraNonAktif }}</span>
      @endif
    </a>

    <!-- Kelola Pengguna + submenu -->
    <button type="button" id="users-toggle" aria-expanded="true" aria-controls="users-menu"
            class="mt-2 flex w-full items-center gap-3 rounded-xl px-3 py-3 font-semibold shadow-lg hover:bg-navy-800 hover:text-white">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3"/><circle cx="5" cy="9" r="2"/><circle cx="19" cy="9" r="2"/><path d="M7 20c0-3 2.2-5 5-5s5 2 5 5M1 19c0-2 1.5-3.5 4-3.5M23 19c0-2-1.5-3.5-4-3.5"/></svg>
      Kelola Pengguna
      <svg id="users-chevron" class="ml-auto h-4 w-4 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </button>

    <ul id="users-menu" class="relative ml-[17px] mt-2 space-y-1 border-l-2 border-brand-500 pl-[17px]">
      <li>
        <a href="{{ route('admin.dataPelanggan') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:text-white">
          <span class="h-1.5 w-1.5 rounded-full bg-slate-600"></span>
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
        <a href="{{ route('admin.kategoriMitra') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:text-white">
          <span class="h-1.5 w-1.5 rounded-full bg-slate-600"></span>
          Kategori Layanan
          <span class="ml-auto text-xs text-slate-500">{{ $totalKategori }}</span>
        </a>
      </li>
    </ul>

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

  <main class="px-4 pb-12 pt-10 sm:px-6">
    <!-- Judul -->
    <header class="rounded-2xl border border-slate-100 bg-white px-6 py-5 shadow-sm shadow-slate-200/80">
    <h1 class="flex items-center gap-2.5 font-display text-[28px] font-bold leading-tight tracking-tight">
        <span class="h-7 w-2 rounded-full bg-brand-700" aria-hidden="true"></span>
        Approval Mitra Baru
    </h1>
    <p class="mt-1.5 max-w-2xl text-[13px] leading-snug text-ink-600">Daftar pengajuan verifikasi calon mitra penyedia jasa yang memerlukan peninjauan dan persetujuan admin</p>
    </header>

<!-- Ringkasan total -->
<section aria-label="Ringkasan mitra" class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-5">

  <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/80">
    <p class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-500">
      <span class="h-2 w-2 rounded-full bg-brand-500"></span>Semua
    </p>
    <p class="mt-2 font-display text-3xl font-bold">{{ $totalMitra }}</p>
  </div>

  <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/80">
    <p class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-500">
      <span class="h-2 w-2 rounded-full bg-amber-400"></span>Pending
    </p>
    <p class="mt-2 font-display text-3xl font-bold text-amber-600">{{ $totalMitraNonAktif }}</p>
  </div>

  <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/80">
    <p class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-500">
      <span class="h-2 w-2 rounded-full bg-emerald-500"></span>Disetujui
    </p>
    <p class="mt-2 font-display text-3xl font-bold text-emerald-600">{{ $totalMitraDisetujui }}</p>
  </div>

  <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/80">
    <p class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-500">
      <span class="h-2 w-2 rounded-full bg-red-500"></span>Ditolak
    </p>
    <p class="mt-2 font-display text-3xl font-bold text-red-600">{{ $totalMitraDitolak }}</p>
  </div>

  <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm shadow-slate-200/80">
    <p class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-500">
      <span class="h-2 w-2 rounded-full bg-slate-700"></span>Diblokir
    </p>
    <p class="mt-2 font-display text-3xl font-bold text-slate-700">{{ $totalMitraDiblokir }}</p>
  </div>

</section>
    <!-- Pencarian -->
    <form action="{{ route('admin.searchDataMitra') }}" id="search-form" role="search" class="mt-5 flex items-center gap-2">
      <label for="search" class="sr-only">Cari mitra</label>
      <div class="relative w-full max-w-[395px]">
        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        <input id="search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama pemilik, nama toko mitra, atau NIK..."
               class="h-10 w-full rounded-xl border border-slate-200 bg-white pl-10 pr-3 text-[13px] placeholder:text-ink-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
      </div>
      <button type="submit" aria-label="Cari" class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#1e293b] text-white hover:bg-navy-900">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      </button>
    </form>

    <!-- Tabel -->
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm shadow-slate-200/80">
      <div class="overflow-x-auto">
        <table class="w-full min-w-[820px] text-left">
          <thead>
            <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-500">
              <th scope="col" class="w-16 py-5 pl-6 pr-2">No</th>
              <th scope="col" class="px-3 py-5">Nama Mitra / Usaha</th>
              <th scope="col" class="px-3 py-5">NIK</th>
              <th scope="col" class="px-3 py-5">Nomor<br>WhatsApp / HP</th>
              <th scope="col" class="px-3 py-5">Status</th>
              <th scope="col" class="py-5 pl-3 pr-6 text-center">Aksi Verifikasi</th>
            </tr>
          </thead>
          <tbody id="rows" class="text-[13px]">
        @forelse($mitraProfiles as $item)
            <tr data-status="review" class="border-b border-slate-100">
              <td class="py-7 pl-6 pr-2 text-ink-600">{{ $loop->iteration }}</td>
              <td class="px-3 font-bold">{{$item->nama_mitra}}<br> <p class="text-sm text-ink-500">{{$item->nama_usaha}}</p></td>
              <td class="px-3">{{$item->NIK}}</td>
              <td class="px-3 font-mono text-xs text-ink-600">{{$item->no_telp}}</td>
              <td class="px-3">
                @if($item->status === 'pending')
                <span title="Menunggu review" class="inline-grid h-7 w-8 place-items-center rounded-lg border border-amber-300 bg-amber-100 text-amber-600">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                </span>
                @elseif($item->status === 'approved')
                <span title="Disetujui" class="inline-grid h-7 w-8 place-items-center rounded-lg border border-green-300 bg-green-100 text-green-600">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                </span>
                @elseif($item->status === 'rejected')
                <span title="Ditolak" class="inline-grid h-7 w-8 place-items-center rounded-lg border border-red-300 bg-red-100 text-red-600">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </span>
                @elseif($item->status === 'blokir')
                <span title="Diblokir" class="inline-grid h-7 w-8 place-items-center rounded-lg border border-slate-300 bg-slate-100 text-slate-600">
                  <svg class="h-4 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                @endif
            </td>
            <td class="py-3 pl-3 pr-6 text-center">
                  @if($item->status === 'pending')
                <a href="{{ route('admin.detailApprovalMitra', $item->id) }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-ink-600 hover:border-brand-500 hover:text-brand-700">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </a>
                <form action="{{ route('admin.approveMitra', $item->id) }}" method="POST" class="inline-flex items-center gap-2" onsubmit="return confirm('Terima pendaftaran mitra ini?')">
                    @csrf
                <button type="submit" aria-label="Terima pengajuan" class="inline-flex items-center gap-1.5 rounded-full border border-emerald-300 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-700 transition hover:border-emerald-600 hover:bg-emerald-600 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>
                </button>
                </form>
                <form action="{{ route('admin.rejectMitra', $item->id) }}" method="POST" class="inline-flex items-center gap-2" onsubmit="return confirm('Tolak pendaftaran mitra ini?')">
                    @csrf
                <button type="submit" aria-label="Tolak pengajuan"class="inline-flex items-center gap-1.5 rounded-full border border-red-300 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-600 transition hover:border-red-600 hover:bg-red-600 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
                </form>
                @elseif($item->status === 'approved')
                <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs font-medium text-emerald-700">
                  <svg class="h-4 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                  Akun ini telah <br> diverifikasi
                </span>
                @elseif($item->status === 'blokir')
                <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-medium text-slate-700">
                  <svg class="h-4 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                  Akun ini telah <br> diblokir
                </span>
                @else
                <a href="{{ route('admin.detailApprovalMitra', $item->id) }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-ink-600 hover:border-brand-500 hover:text-brand-700">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </a>
                <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-red-200 bg-red-50 px-4 py-2 text-xs font-medium text-red-700">
                  <svg class="h-4 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                  Akun telah ditolak 
                </span>
                @endif
            </td>
            </tr>
            @empty
              <tr>
                <td colspan="6" class="px-6 py-10 text-center text-sm text-ink-500">Tidak ada data yang cocok.</td>
              </tr>
        @endforelse
          </tbody>
        </table>
      </div>
      <p id="empty" class="hidden px-6 py-10 text-center text-sm text-ink-500">Tidak ada data yang cocok.</p>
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