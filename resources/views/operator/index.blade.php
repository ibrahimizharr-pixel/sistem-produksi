@extends('layouts.app')
@section('title', 'Layar Operator')

@section('content')
<div class="max-w-lg mx-auto space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold">Layar Operator</h1>
            <p class="text-xs text-slate-500">Daftar Work Order aktif (tampilan cepat HP/tablet).</p>
        </div>
        <a href="{{ route('issues.index') }}" class="rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-2 font-semibold">
            + Kendala
        </a>
    </div>

    <div class="grid grid-cols-3 gap-2 text-center">
        <div class="bg-white rounded-xl border border-slate-200 p-3 shadow-sm">
            <div class="text-[11px] text-slate-500">WO Aktif</div>
            <div class="text-xl font-bold text-slate-800">{{ $stats['active'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3 shadow-sm">
            <div class="text-[11px] text-slate-500">Berjalan</div>
            <div class="text-xl font-bold text-blue-600">{{ $stats['in_production'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3 shadow-sm">
            <div class="text-[11px] text-slate-500">Terlambat</div>
            <div class="text-xl font-bold {{ $stats['overdue'] > 0 ? 'text-red-600' : 'text-emerald-600' }}">{{ $stats['overdue'] }}</div>
        </div>
    </div>

    <div class="space-y-3">
        @forelse($workOrders as $wo)
            <div class="bg-white rounded-xl border {{ $wo->is_overdue ? 'border-red-300' : 'border-slate-200' }} p-4 shadow-sm space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="font-mono text-sm font-bold text-slate-900">{{ $wo->wo_number }}</span>
                            @if($wo->is_overdue)
                                <span class="px-1.5 py-0.5 rounded bg-red-100 text-red-700 text-[10px] font-semibold">TERLAMBAT</span>
                            @endif
                            <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] uppercase">{{ $wo->priority }}</span>
                        </div>
                        <div class="text-sm font-medium text-slate-800 mt-0.5">{{ $wo->product_name }}</div>
                        <div class="text-xs text-slate-500">{{ $wo->project_name }}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] uppercase font-semibold shrink-0">
                        {{ $wo->status }}
                    </span>
                </div>

                <div class="space-y-1">
                    <div class="flex justify-between text-xs text-slate-600">
                        <span>Selesai: <b>{{ $wo->qty_completed }}</b> / {{ $wo->qty_target }} (Reject: {{ $wo->qty_rejected }})</span>
                        <span class="font-semibold">{{ (float) $wo->progress_pct }}%</span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full {{ $wo->is_overdue ? 'bg-red-500' : 'bg-blue-600' }}" style="width: {{ min(100, max(0, (float) $wo->progress_pct)) }}%"></div>
                    </div>
                    <div class="text-[11px] text-slate-400">Target selesai: {{ $wo->target_date ?? '-' }}</div>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-1">
                    <a href="{{ route('work-orders.show', $wo->id) }}" class="text-center rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm py-2.5 font-semibold">
                        Input Progress
                    </a>
                    <a href="{{ route('attachments.index', ['entity_type' => 'work_order']) }}" class="text-center rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm py-2.5 font-medium">
                        Lampiran
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-400">
                Tidak ada Work Order aktif saat ini.
            </div>
        @endforelse
    </div>
</div>
@endsection