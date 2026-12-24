@extends('layouts.app')
@section('title', 'Work Order')

@section('content')
@php
    $canManageWo = in_array(auth()->user()->role->name ?? '', ['Admin', 'PPIC'], true);
@endphp

<h1 class="text-xl font-bold">Work Order</h1>

@if($canManageWo)
<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Buat Work Order Baru</h2>
    <form method="POST" action="{{ route('work-orders.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        @csrf
        <input type="text" name="wo_number" placeholder="No. WO (cth: WO-2026-001)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="project_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- Pilih Proyek --</option>
            @foreach ($projects as $p)
                <option value="{{ $p->id }}">{{ $p->code }} — {{ $p->name }}</option>
            @endforeach
        </select>
        <select name="product_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- Pilih Produk --</option>
            @foreach ($products as $pr)
                <option value="{{ $pr->id }}">{{ $pr->name }} ({{ $pr->routings_count }} tahap)</option>
            @endforeach
        </select>
        <input type="number" name="qty_target" min="1" placeholder="Target Qty" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="priority" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="low">Prioritas: Low</option>
            <option value="medium" selected>Prioritas: Medium</option>
            <option value="high">Prioritas: High</option>
            <option value="urgent">Prioritas: Urgent</option>
        </select>
        <input type="date" name="start_date" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="date" name="target_date" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="notes" placeholder="Catatan" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <div class="md:col-span-4">
            <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Buat WO & Generate Tahapan</button>
        </div>
    </form>
</div>
@endif

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">No. WO</th>
                <th class="px-4 py-3">Proyek</th>
                <th class="px-4 py-3">Produk</th>
                <th class="px-4 py-3">Target</th>
                <th class="px-4 py-3">Tahapan</th>
                <th class="px-4 py-3">Progress</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($workOrders as $wo)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $wo->wo_number }}</td>
                    <td class="px-4 py-3">{{ $wo->project->code ?? '-' }}</td>
                    <td class="px-4 py-3 font-medium">{{ $wo->product->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $wo->qty_target }}</td>
                    <td class="px-4 py-3">{{ $wo->stages_count }} tahap</td>
                    <td class="px-4 py-3 font-semibold text-blue-600">{{ number_format($wo->progress_pct, 1) }}%</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs bg-slate-100">{{ $wo->status }}</span></td>
                    <td class="px-4 py-3 text-right space-x-3">
                        <a href="{{ route('work-orders.show', $wo) }}" class="text-xs text-blue-600 hover:underline font-medium">Detail</a>
                        @if($canManageWo)
                            <form method="POST" action="{{ route('work-orders.destroy', $wo) }}" onsubmit="return confirm('Hapus Work Order ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-6 text-center text-slate-400">Belum ada Work Order.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection