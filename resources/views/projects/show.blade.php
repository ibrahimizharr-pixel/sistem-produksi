@extends('layouts.app')
@section('title', 'Detail Proyek — ' . $project->name)

@section('content')
@php
    $roleName = auth()->user()->role->name ?? '';
    $canManageProject = in_array($roleName, ['Admin', 'Project Manager', 'PPIC'], true);
    $canManageWo = in_array($roleName, ['Admin', 'PPIC'], true);
@endphp

<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <a href="{{ route('projects.index') }}" class="text-xs text-blue-600 hover:underline">← Kembali ke Proyek</a>
        <h1 class="text-xl font-bold mt-1">{{ $project->name }} <span class="text-sm font-mono text-slate-500">({{ $project->code }})</span></h1>
        <p class="text-xs text-slate-500 mt-0.5">Pelanggan: {{ $project->customer->name ?? '-' }} · Progress: <b>{{ number_format($project->progress_pct, 1) }}%</b></p>
    </div>
    @if($canManageProject)
        <form method="POST" action="{{ route('projects.status', $project) }}" class="flex items-center gap-2">
            @csrf @method('PATCH')
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                @foreach (['draft','planned','in_progress','completed','cancelled'] as $st)
                    <option value="{{ $st }}" @selected($project->status === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-slate-800 text-white text-xs px-3 py-2">Ubah Status</button>
        </form>
    @else
        <span class="px-3 py-1.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">{{ $project->status }}</span>
    @endif
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-sm font-semibold">Daftar Work Order Proyek Ini</h2>
        @if($canManageWo)
            <a href="{{ route('work-orders.index') }}" class="text-xs text-blue-600 hover:underline">+ Buat Work Order</a>
        @endif
    </div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">No. WO</th>
                <th class="px-4 py-3">Produk</th>
                <th class="px-4 py-3">Target Qty</th>
                <th class="px-4 py-3">Progress</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($project->workOrders as $wo)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $wo->wo_number }}</td>
                    <td class="px-4 py-3">{{ $wo->product->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $wo->qty_target }}</td>
                    <td class="px-4 py-3 font-semibold text-blue-600">{{ number_format($wo->progress_pct, 1) }}%</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs bg-slate-100">{{ $wo->status }}</span></td>
                    <td class="px-4 py-3 text-right">
                        @if($roleName !== 'Klien')
                            <a href="{{ route('work-orders.show', $wo) }}" class="text-xs text-blue-600 hover:underline font-medium">Kelola Tahapan</a>
                        @else
                            <span class="text-xs text-slate-400">Read-only</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Belum ada Work Order untuk proyek ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection