<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Produksi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    @php
        $role = auth()->user()->role->name ?? '';
        $can = fn(array $allowed) => $role === 'Admin' || in_array($role, $allowed, true);
    @endphp
    <nav class="bg-white border-b border-slate-200 px-6 py-3 print:hidden">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="font-bold text-slate-900">Sistem Produksi</a>
                <div class="flex flex-wrap items-center gap-1 text-sm">
                    <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Dashboard</a>

                    @if($can(['Manajer', 'Project Manager', 'PPIC', 'Klien']))
                        <a href="{{ route('projects.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('projects.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Proyek</a>
                    @endif

                    @if($can(['Manajer', 'Project Manager', 'PPIC', 'Supervisor', 'Operator', 'QC Inspector']))
                        <a href="{{ route('work-orders.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('work-orders.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Work Order</a>
                    @if($can(['PPIC', 'Supervisor', 'Operator']))
                        <a href="{{ route('operator.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('operator.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Operator</a>
                    @endif
                    @endif

                    @if($can(['Manajer', 'Supervisor', 'QC Inspector']))
                        <a href="{{ route('qc.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('qc.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">QC</a>
                    @endif

                    @if($can(['Manajer', 'PPIC', 'Supervisor', 'Operator', 'QC Inspector']))
                        <a href="{{ route('issues.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('issues.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Kendala</a>
                    @endif

                    @if($can(['Manajer', 'Project Manager', 'PPIC']))
                        <a href="{{ route('reports.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Laporan</a>
                    <a href="{{ route('attachments.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('attachments.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Lampiran</a>
                    @endif

                    @if($can(['Manajer', 'PPIC']))
                        <a href="{{ route('materials.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('materials.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Material</a>
                        <a href="{{ route('customers.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('customers.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Pelanggan</a>
                        <a href="{{ route('stages.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('stages.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Tahapan</a>
                        <a href="{{ route('products.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('products.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Produk</a>
                    @endif

                    @if($role === 'Admin')
                        <a href="{{ route('users.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('users.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">User</a>
                        <a href="{{ route('audit-logs.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('audit-logs.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">Audit Log</a>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-4">
                                @php
                    $unreadNotif = \App\Models\AppNotification::where('user_id', auth()->id())->where('is_read', false)->count();
                @endphp
                <a href="{{ route('notifications.index') }}" class="text-xs px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 flex items-center gap-1.5">
                    <span>Notifikasi</span>
                    @if($unreadNotif > 0)
                        <span class="px-1.5 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-bold leading-none">{{ $unreadNotif }}</span>
                    @endif
                </a>
                <span class="text-xs text-slate-500">{{ auth()->user()->name }} &middot; <b>{{ $role ?: '-' }}</b></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs px-3 py-1.5">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6 space-y-6">
        @if(session('success'))
            <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700 print:hidden">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 print:hidden">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>