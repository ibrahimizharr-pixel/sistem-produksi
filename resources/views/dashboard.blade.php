@extends('layouts.app')
@section('title', 'Dashboard — Sistem Produksi')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-bold text-slate-800 mb-4">Ringkasan Produksi</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                <p class="text-xs text-slate-500">Total Proyek</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['projects'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                <p class="text-xs text-slate-500">Work Order Aktif</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['work_orders'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                <p class="text-xs text-slate-500">Inspeksi QC</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['qc_total'] }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">{{ $stats['qc_pass'] }} Pass</p>
            </div>
            <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                <p class="text-xs text-slate-500">Pelanggan</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['customers'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                <p class="text-xs text-slate-500">Pengguna Terdaftar</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['users'] }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-800">Progress Proyek Terbaru</h2>
                <a href="{{ route('projects.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua</a>
            </div>
            @forelse ($recentProjects as $p)
                <div class="space-y-1">
                    <div class="flex items-center justify-between text-xs">
                        <a href="{{ route('projects.show', $p) }}" class="font-medium text-slate-700 hover:text-blue-600">
                            {{ $p->code }} — {{ $p->name }}
                        </a>
                        <span class="font-semibold text-blue-600">{{ number_format($p->progress_pct, 1) }}%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-600 rounded-full" style="width: {{ min(100, (float)$p->progress_pct) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada proyek.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-800">Progress Work Order Terbaru</h2>
                <a href="{{ route('work-orders.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua</a>
            </div>
            @forelse ($recentWorkOrders as $wo)
                <div class="space-y-1">
                    <div class="flex items-center justify-between text-xs">
                        <a href="{{ route('work-orders.show', $wo) }}" class="font-medium text-slate-700 hover:text-blue-600">
                            {{ $wo->wo_number }} · {{ $wo->product->name ?? '-' }}
                        </a>
                        <span class="font-semibold text-emerald-600">{{ number_format($wo->progress_pct, 1) }}%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, (float)$wo->progress_pct) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada Work Order.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection