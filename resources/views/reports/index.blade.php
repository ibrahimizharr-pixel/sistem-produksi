@extends('layouts.app')
@section('title', 'Laporan & Ekspor')

@section('content')
@php
    $totalOutput = $summary['total_completed'] + $summary['total_rejected'];
    $rejectRate = $totalOutput > 0 ? round(($summary['total_rejected'] / $totalOutput) * 100, 1) : 0;
    $qcPassRate = $summary['qc_total'] > 0 ? round(($summary['qc_pass'] / $summary['qc_total']) * 100, 1) : 0;
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-xl font-bold">Laporan &amp; Ekspor Produksi</h1>
        <p class="text-xs text-slate-500">Rekap proyek, work order, QC, dan kendala/downtime. Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
    <div class="flex flex-wrap gap-2 print:hidden">
        <a href="{{ route('reports.export', 'projects') }}" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-2 font-medium">CSV Proyek</a>
        <a href="{{ route('reports.export', 'work-orders') }}" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-2 font-medium">CSV Work Order</a>
        <a href="{{ route('reports.export', 'qc') }}" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-2 font-medium">CSV QC</a>
        <a href="{{ route('reports.export', 'issues') }}" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-2 font-medium">CSV Kendala</a>
        <button onclick="window.print()" class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs px-3 py-2 font-medium">Cetak / PDF</button>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-slate-500">Total Proyek</div>
        <div class="text-2xl font-bold mt-1">{{ $summary['projects_total'] }}</div>
        <div class="text-[11px] text-slate-500">Selesai: {{ $summary['projects_completed'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-slate-500">Work Order Terlambat</div>
        <div class="text-2xl font-bold mt-1 {{ $summary['wo_overdue'] > 0 ? 'text-red-600' : 'text-emerald-600' }}">{{ $summary['wo_overdue'] }}</div>
        <div class="text-[11px] text-slate-500">dari {{ $summary['wo_total'] }} WO</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-slate-500">Reject Rate / QC Pass</div>
        <div class="text-2xl font-bold mt-1">{{ $rejectRate }}%</div>
        <div class="text-[11px] text-slate-500">QC Pass: {{ $qcPassRate }}% ({{ $summary['qc_pass'] }}/{{ $summary['qc_total'] }})</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs text-slate-500">Total Downtime</div>
        <div class="text-2xl font-bold mt-1">{{ $summary['total_downtime'] }} <span class="text-xs font-normal text-slate-500">mnt</span></div>
        <div class="text-[11px] text-slate-500">Issue aktif: {{ $summary['issues_open'] }}</div>
    </div>
</div>

{{-- PROYEK --}}
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <div class="px-4 py-3 border-b border-slate-200 text-sm font-semibold">Rekap Proyek</div>
    <table class="w-full text-xs text-left">
        <thead class="bg-slate-50 text-slate-500 uppercase">
            <tr>
                <th class="px-4 py-2">Kode</th>
                <th class="px-4 py-2">Proyek</th>
                <th class="px-4 py-2">Pelanggan</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Target</th>
                <th class="px-4 py-2 text-right">Progress</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($projects as $p)
                <tr>
                    <td class="px-4 py-2 font-mono">{{ $p->code }}</td>
                    <td class="px-4 py-2 font-medium">{{ $p->name }}</td>
                    <td class="px-4 py-2">{{ $p->customer_name ?? '-' }}</td>
                    <td class="px-4 py-2 uppercase">{{ $p->status }}</td>
                    <td class="px-4 py-2">{{ $p->target_end_date ?? '-' }}</td>
                    <td class="px-4 py-2 text-right">{{ (float) $p->progress_pct }}%</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-4 text-center text-slate-400">Belum ada data proyek.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- WORK ORDERS --}}
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <div class="px-4 py-3 border-b border-slate-200 text-sm font-semibold">Rekap Work Order</div>
    <table class="w-full text-xs text-left">
        <thead class="bg-slate-50 text-slate-500 uppercase">
            <tr>
                <th class="px-4 py-2">No WO</th>
                <th class="px-4 py-2">Produk</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2 text-right">Target / Selesai / Reject</th>
                <th class="px-4 py-2">Target Tgl</th>
                <th class="px-4 py-2 text-right">Progress</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($workOrders as $w)
                <tr class="{{ $w->is_overdue ? 'bg-red-50' : '' }}">
                    <td class="px-4 py-2 font-mono">
                        {{ $w->wo_number }}
                        @if($w->is_overdue)
                            <span class="ml-1 px-1.5 py-0.5 rounded bg-red-100 text-red-700 text-[10px] font-sans font-semibold">TERLAMBAT</span>
                        @endif
                    </td>
                    <td class="px-4 py-2">{{ $w->product_name }}</td>
                    <td class="px-4 py-2 uppercase">{{ $w->status }}</td>
                    <td class="px-4 py-2 text-right">{{ $w->qty_target }} / {{ $w->qty_completed }} / {{ $w->qty_rejected }}</td>
                    <td class="px-4 py-2">{{ $w->target_date ?? '-' }}</td>
                    <td class="px-4 py-2 text-right">{{ (float) $w->progress_pct }}%</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-4 text-center text-slate-400">Belum ada data work order.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- QC & ISSUES --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <div class="px-4 py-3 border-b border-slate-200 text-sm font-semibold">Rekap QC Inspection</div>
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr>
                    <th class="px-3 py-2">No WO</th>
                    <th class="px-3 py-2">Inspector</th>
                    <th class="px-3 py-2 text-right">Pass/Fail</th>
                    <th class="px-3 py-2">Hasil</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($qc as $q)
                    <tr>
                        <td class="px-3 py-2 font-mono">{{ $q->wo_number }}</td>
                        <td class="px-3 py-2">{{ $q->inspector_name }}</td>
                        <td class="px-3 py-2 text-right">{{ $q->qty_passed }} / {{ $q->qty_failed }}</td>
                        <td class="px-3 py-2 uppercase font-medium">{{ $q->result }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-4 text-center text-slate-400">Belum ada inspeksi QC.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <div class="px-4 py-3 border-b border-slate-200 text-sm font-semibold">Rekap Kendala &amp; Downtime</div>
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr>
                    <th class="px-3 py-2">No WO</th>
                    <th class="px-3 py-2">Kategori</th>
                    <th class="px-3 py-2 text-right">Downtime</th>
                    <th class="px-3 py-2">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($issues as $i)
                    <tr>
                        <td class="px-3 py-2 font-mono">{{ $i->wo_number ?? '-' }}</td>
                        <td class="px-3 py-2 uppercase">{{ $i->category }}</td>
                        <td class="px-3 py-2 text-right">{{ $i->downtime_minutes }} mnt</td>
                        <td class="px-3 py-2 uppercase">{{ $i->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-4 text-center text-slate-400">Belum ada kendala.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection