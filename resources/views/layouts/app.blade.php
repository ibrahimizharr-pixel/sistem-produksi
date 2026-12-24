<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Produksi') — Sistem Produksi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; font-feature-settings: "cv02", "cv03", "cv04", "cv11"; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        /* Rapikan scroll sidebar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: #d4d4d8; border-radius: 9999px; }
        ::-webkit-scrollbar-track { background: transparent; }
    </style>
</head>
<body class="min-h-full bg-[#fafafa] text-zinc-900">
    @php
        $role = auth()->user()->role->name ?? '';
        $can = fn(array $allowed) => $role === 'Admin' || in_array($role, $allowed, true);
        $unreadNotif = \App\Models\AppNotification::where('user_id', auth()->id())->where('is_read', false)->count();
        $initials = collect(explode(' ', trim(auth()->user()->name ?? 'U')))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
        $navClass = fn(bool $active) => $active
            ? 'flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium bg-zinc-900 text-white shadow-sm transition'
            : 'flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 transition';
    @endphp

    <div class="min-h-screen flex">
        <!-- Mobile overlay -->
        <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-zinc-950/30 z-30 hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 shrink-0 bg-white border-r border-zinc-200 flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0 print:hidden">
            <!-- Brand -->
            <div class="h-16 px-5 border-b border-zinc-200 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-zinc-900 text-white flex items-center justify-center font-bold text-xs tracking-wider">SP</div>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-zinc-900 tracking-tight">Sistem Produksi</div>
                        <div class="text-[11px] text-zinc-500">Operations Suite</div>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="lg:hidden text-zinc-400 hover:text-zinc-700 p-1" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-zinc-400">Utama</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('dashboard') }}" class="{{ $navClass(request()->routeIs('dashboard')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>Dashboard</span>
                        </a>

                        @if($can(['Manajer', 'Project Manager', 'PPIC', 'Klien']))
                            <a href="{{ route('projects.index') }}" class="{{ $navClass(request()->routeIs('projects.*')) }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                                <span>Proyek</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if($can(['Manajer', 'Project Manager', 'PPIC', 'Supervisor', 'Operator', 'QC Inspector']))
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-zinc-400">Produksi</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('work-orders.index') }}" class="{{ $navClass(request()->routeIs('work-orders.*')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <span>Work Order</span>
                        </a>

                        @if($can(['PPIC', 'Supervisor', 'Operator']))
                            <a href="{{ route('operator.index') }}" class="{{ $navClass(request()->routeIs('operator.*')) }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span>Layar Operator</span>
                            </a>
                        @endif

                        @if($can(['Manajer', 'Supervisor', 'QC Inspector']))
                            <a href="{{ route('qc.index') }}" class="{{ $navClass(request()->routeIs('qc.*')) }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Quality Control</span>
                            </a>
                        @endif

                        @if($can(['Manajer', 'PPIC', 'Supervisor', 'Operator', 'QC Inspector']))
                            <a href="{{ route('issues.index') }}" class="{{ $navClass(request()->routeIs('issues.*')) }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>Kendala & Downtime</span>
                            </a>
                        @endif
                    </div>
                </div>
                @endif

                @if($can(['Manajer', 'Project Manager', 'PPIC']))
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-zinc-400">Laporan & Dokumen</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('reports.index') }}" class="{{ $navClass(request()->routeIs('reports.*')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <span>Laporan</span>
                        </a>
                        <a href="{{ route('attachments.index') }}" class="{{ $navClass(request()->routeIs('attachments.*')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            <span>Lampiran</span>
                        </a>
                    </div>
                </div>
                @endif

                @if($can(['Manajer', 'PPIC']))
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-zinc-400">Master Data</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('customers.index') }}" class="{{ $navClass(request()->routeIs('customers.*')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>Pelanggan</span>
                        </a>
                        <a href="{{ route('products.index') }}" class="{{ $navClass(request()->routeIs('products.*')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            <span>Produk</span>
                        </a>
                        <a href="{{ route('stages.index') }}" class="{{ $navClass(request()->routeIs('stages.*')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/></svg>
                            <span>Tahapan</span>
                        </a>
                        <a href="{{ route('materials.index') }}" class="{{ $navClass(request()->routeIs('materials.*')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <span>Material</span>
                        </a>
                    </div>
                </div>
                @endif

                @if($role === 'Admin')
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-zinc-400">Administrasi</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('users.index') }}" class="{{ $navClass(request()->routeIs('users.*')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span>Pengguna</span>
                        </a>
                        <a href="{{ route('audit-logs.index') }}" class="{{ $navClass(request()->routeIs('audit-logs.*')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Audit Log</span>
                        </a>
                    </div>
                </div>
                @endif
            </nav>

            <!-- User Footer -->
            <div class="p-3 border-t border-zinc-200 bg-zinc-50/70">
                <div class="flex items-center gap-2.5 px-2 py-1.5">
                    <div class="w-8 h-8 rounded-full bg-zinc-200 text-zinc-700 text-xs font-semibold flex items-center justify-center uppercase shrink-0">{{ $initials }}</div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-semibold text-zinc-900 truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-zinc-500 truncate">{{ $role ?: '-' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-medium py-1.5 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="sticky top-0 z-20 h-16 bg-white/90 backdrop-blur border-b border-zinc-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 print:hidden">
                <div class="flex items-center gap-3 min-w-0">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 rounded-lg text-zinc-600 hover:bg-zinc-100" aria-label="Buka menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-sm sm:text-[15px] font-semibold text-zinc-900 truncate tracking-tight">@yield('title', 'Sistem Produksi')</h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('notifications.index') }}" class="relative inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 px-3 py-1.5 text-xs font-medium text-zinc-700 transition">
                        <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="hidden sm:inline">Notifikasi</span>
                        @if($unreadNotif > 0)
                            <span class="ml-0.5 px-1.5 py-0.5 rounded-full bg-zinc-900 text-white text-[10px] font-semibold leading-none tabular-nums">{{ $unreadNotif }}</span>
                        @endif
                    </a>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
                @if(session('success'))
                    <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 print:hidden">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 print:hidden">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 print:hidden">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>