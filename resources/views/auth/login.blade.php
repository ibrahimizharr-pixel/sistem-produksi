<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Produksi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; font-feature-settings: "cv02", "cv03", "cv04", "cv11"; }
    </style>
</head>
<body class="min-h-screen bg-[#fafafa] text-zinc-900 grid lg:grid-cols-2">
    <!-- Left Brand Panel (Desktop) -->
    <div class="hidden lg:flex flex-col justify-between bg-zinc-950 text-zinc-100 p-12 border-r border-zinc-800">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-white text-zinc-950 flex items-center justify-center font-bold text-xs tracking-wider">SP</div>
            <div class="leading-tight">
                <div class="text-sm font-semibold tracking-tight">Sistem Produksi</div>
                <div class="text-xs text-zinc-400">Operations & Project Tracking</div>
            </div>
        </div>

        <div class="max-w-md space-y-4">
            <h2 class="text-3xl font-semibold tracking-tight leading-tight text-white">
                Pantau proyek, Work Order, dan kualitas produksi dari satu ruang kerja.
            </h2>
            <p class="text-sm text-zinc-400 leading-relaxed">
                Terintegrasi penuh untuk 8 peran tim—dari perencanaan PPIC, eksekusi lantai produksi, inspeksi QC otomatis, hingga laporan dan jejak audit.
            </p>
        </div>

        <div class="flex items-center justify-between text-xs text-zinc-500 border-t border-zinc-800/80 pt-6">
            <span>Akses internal perusahaan</span>
            <span>RBAC &middot; Audit Logged</span>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-sm">
            <div class="lg:hidden flex items-center gap-2.5 mb-8">
                <div class="w-8 h-8 rounded-lg bg-zinc-900 text-white flex items-center justify-center font-bold text-xs">SP</div>
                <span class="text-sm font-semibold text-zinc-900">Sistem Produksi</span>
            </div>

            <div class="mb-7">
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-900">Masuk ke akun</h1>
                <p class="text-sm text-zinc-500 mt-1.5">Gunakan email kerja yang terdaftar untuk melanjutkan.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-lg bg-red-50 border border-red-200 px-3.5 py-2.5 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="nama@sistemproduksi.local"
                        class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 focus:outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                        placeholder="••••••••"
                        class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 focus:outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition">
                </div>
                <button type="submit"
                    class="w-full rounded-lg bg-zinc-900 hover:bg-zinc-800 active:bg-zinc-950 text-white font-medium py-2.5 text-sm shadow-sm transition mt-2">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-xs text-zinc-500 leading-relaxed">
                Belum punya akun atau lupa password? Hubungi Administrator sistem.
            </p>
        </div>
    </div>
</body>
</html>