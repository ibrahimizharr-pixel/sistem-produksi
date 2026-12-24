@extends('layouts.app')
@section('title', 'Manajemen Proyek')

@section('content')
@php
    $canManageProject = in_array(auth()->user()->role->name ?? '', ['Admin', 'Project Manager', 'PPIC'], true);
@endphp

<h1 class="text-xl font-bold">Manajemen Proyek</h1>

@if($canManageProject)
<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Buat Proyek Baru</h2>
    <form method="POST" action="{{ route('projects.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @csrf
        <input type="text" name="code" placeholder="Kode Proyek (cth: PRJ-2026-001)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="name" placeholder="Nama Proyek" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="customer_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- Pilih Pelanggan (Opsional) --</option>
            @foreach ($customers as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="priority" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="low">Prioritas: Low</option>
            <option value="medium" selected>Prioritas: Medium</option>
            <option value="high">Prioritas: High</option>
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="draft" selected>Status: Draft</option>
            <option value="planned">Status: Planned</option>
            <option value="in_progress">Status: In Progress</option>
            <option value="completed">Status: Completed</option>
            <option value="cancelled">Status: Cancelled</option>
        </select>
        <input type="number" step="0.01" min="0" name="budget" placeholder="Budget (Rp)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="date" name="start_date" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="date" name="target_end_date" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="description" placeholder="Deskripsi singkat" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <div class="md:col-span-3">
            <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Simpan Proyek</button>
        </div>
    </form>
</div>
@endif

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama Proyek</th>
                <th class="px-4 py-3">Pelanggan</th>
                <th class="px-4 py-3">WO</th>
                <th class="px-4 py-3">Progress</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($projects as $p)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $p->code }}</td>
                    <td class="px-4 py-3 font-medium">{{ $p->name }}</td>
                    <td class="px-4 py-3">{{ $p->customer->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $p->work_orders_count }} WO</td>
                    <td class="px-4 py-3 font-semibold text-blue-600">{{ number_format($p->progress_pct, 1) }}%</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-700">{{ $p->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-3">
                        <a href="{{ route('projects.show', $p) }}" class="text-xs text-blue-600 hover:underline font-medium">Detail</a>
                        @if($canManageProject)
                            <form method="POST" action="{{ route('projects.destroy', $p) }}" onsubmit="return confirm('Hapus proyek ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">Belum ada proyek.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection