@extends('layouts.app')
@section('title', 'Work Order — ' . $workOrder->wo_number)

@section('content')
@php
    $roleName = auth()->user()->role->name ?? '';
    $canManageWo = in_array($roleName, ['Admin', 'PPIC'], true);
    $canUpdateStage = in_array($roleName, ['Admin', 'PPIC', 'Supervisor', 'Operator'], true);
    $canViewMaterials = in_array($roleName, ['Admin', 'Manajer', 'PPIC'], true);
@endphp

<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <a href="{{ route('work-orders.index') }}" class="text-xs text-blue-600 hover:underline">← Kembali ke Work Order</a>
        <h1 class="text-xl font-bold mt-1">{{ $workOrder->wo_number }} — {{ $workOrder->product->name ?? '-' }}</h1>
        <p class="text-xs text-slate-500 mt-0.5">
            Proyek: <b>{{ $workOrder->project->name ?? '-' }}</b> · Target: <b>{{ $workOrder->qty_target }}</b> · Progress: <b class="text-blue-600">{{ number_format($workOrder->progress_pct, 1) }}%</b>
        </p>
    </div>
    @if($canManageWo)
        <form method="POST" action="{{ route('work-orders.status', $workOrder) }}" class="flex items-center gap-2">
            @csrf @method('PATCH')
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                @foreach (['draft','released','in_production','qc','completed','closed','cancelled'] as $st)
                    <option value="{{ $st }}" @selected($workOrder->status === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-slate-800 text-white text-xs px-3 py-2">Ubah Status</button>
        </form>
    @else
        <span class="px-3 py-1.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">{{ $workOrder->status }}</span>
    @endif
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <div class="px-4 py-3 border-b border-slate-200">
        <h2 class="text-sm font-semibold">Tahapan Produksi</h2>
    </div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Tahapan</th>
                <th class="px-4 py-3">Bobot</th>
                <th class="px-4 py-3">Target</th>
                <th class="px-4 py-3">Selesai / Reject / Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($workOrder->stages as $s)
                <tr>
                    <td class="px-4 py-3 font-bold">{{ $s->sequence_no }}</td>
                    <td class="px-4 py-3 font-medium">{{ $s->stage->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ number_format($s->weight_pct, 1) }}%</td>
                    <td class="px-4 py-3">{{ $s->qty_target }}</td>
                    <td class="px-4 py-2">
                        @if($canUpdateStage)
                            <form method="POST" action="{{ route('work-orders.stages.update', [$workOrder, $s]) }}" class="flex flex-wrap items-center gap-2">
                                @csrf @method('PATCH')
                                <input type="number" name="qty_completed" min="0" max="{{ $s->qty_target }}" value="{{ $s->qty_completed }}" class="w-20 rounded border border-slate-300 px-2 py-1 text-xs" title="Selesai">
                                <input type="number" name="qty_rejected" min="0" max="{{ $s->qty_target }}" value="{{ $s->qty_rejected }}" class="w-20 rounded border border-slate-300 px-2 py-1 text-xs" title="Reject">
                                <select name="status" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                    @foreach (['pending','in_progress','completed','skipped'] as $st)
                                        <option value="{{ $st }}" @selected($s->status === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1">Update</button>
                            </form>
                        @else
                            <div class="text-xs text-slate-600">
                                Selesai: <b>{{ $s->qty_completed }}</b> · Reject: <b>{{ $s->qty_rejected }}</b> ·
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">{{ $s->status }}</span>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Produk ini belum punya routing tahapan. Atur dulu di Master Produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-sm font-semibold">Kebutuhan Material (BOM)</h2>
        @if($canViewMaterials)
            <a href="{{ route('materials.index') }}" class="text-xs text-blue-600 hover:underline">Kelola Master Material</a>
        @endif
    </div>

    @if($canManageWo)
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <form method="POST" action="{{ route('work-orders.materials.store', $workOrder) }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                @csrf
                <select name="material_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Material --</option>
                    @foreach ($materials as $m)
                        <option value="{{ $m->id }}">{{ $m->code }} — {{ $m->name }} ({{ $m->unit }})</option>
                    @endforeach
                </select>
                <input type="number" step="0.001" min="0" name="qty_planned" placeholder="Qty Rencana" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <input type="number" step="0.001" min="0" name="qty_used" value="0" placeholder="Qty Terpakai" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Tambah BOM</button>
            </form>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Material</th>
                    <th class="px-4 py-3">Satuan</th>
                    <th class="px-4 py-3">Rencana / Terpakai</th>
                    @if($canManageWo)
                        <th class="px-4 py-3 text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($workOrder->materials as $bom)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $bom->material->code ?? '-' }}</td>
                        <td class="px-4 py-3 font-medium">{{ $bom->material->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $bom->material->unit ?? '-' }}</td>
                        <td class="px-4 py-2">
                            @if($canManageWo)
                                <form method="POST" action="{{ route('work-orders.materials.update', [$workOrder, $bom]) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input type="number" step="0.001" min="0" name="qty_planned" value="{{ $bom->qty_planned }}" class="w-24 rounded border border-slate-300 px-2 py-1 text-xs" title="Qty Rencana">
                                    <input type="number" step="0.001" min="0" name="qty_used" value="{{ $bom->qty_used }}" class="w-24 rounded border border-slate-300 px-2 py-1 text-xs" title="Qty Terpakai">
                                    <button type="submit" class="rounded bg-slate-800 hover:bg-slate-900 text-white text-xs px-2.5 py-1">Simpan</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-600">{{ $bom->qty_planned }} / <b>{{ $bom->qty_used }}</b></span>
                            @endif
                        </td>
                        @if($canManageWo)
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('work-orders.materials.destroy', [$workOrder, $bom]) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $canManageWo ? 5 : 4 }}" class="px-4 py-6 text-center text-slate-400">Belum ada material (BOM) untuk Work Order ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection