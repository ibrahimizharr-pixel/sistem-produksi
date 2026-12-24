@extends('layouts.app')
@section('title', 'Kendala Produksi (Issues)')

@section('content')
@php
    $canManageIssue = in_array(auth()->user()->role->name ?? '', ['Admin', 'Supervisor', 'PPIC'], true);
@endphp

<h1 class="text-xl font-bold">Kendala Produksi (Issues)</h1>

<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Laporkan Kendala Baru</h2>
    <form method="POST" action="{{ route('issues.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @csrf
        <select name="work_order_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- Work Order (Opsional) --</option>
            @foreach ($workOrders as $wo)
                <option value="{{ $wo->id }}">{{ $wo->wo_number }} — {{ $wo->product->name ?? '-' }}</option>
            @endforeach
        </select>

        <select name="category" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="machine">Kategori: Machine (Mesin)</option>
            <option value="material">Kategori: Material (Bahan)</option>
            <option value="manpower">Kategori: Manpower (SDM)</option>
            <option value="quality">Kategori: Quality (Mutu)</option>
            <option value="method">Kategori: Method (Proses)</option>
            <option value="other">Kategori: Other (Lainnya)</option>
        </select>

        <select name="severity" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="low">Severity: Low</option>
            <option value="medium" selected>Severity: Medium</option>
            <option value="high">Severity: High</option>
            <option value="critical">Severity: Critical</option>
        </select>

        <select name="assigned_to" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- PIC Penanganan (Opsional) --</option>
            @foreach ($users as $u)
                <option value="{{ $u->id }}">{{ $u->name }}</option>
            @endforeach
        </select>

        <input type="number" name="downtime_minutes" min="0" value="0" placeholder="Downtime (Menit)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">

        <input type="text" name="description" placeholder="Deskripsi kendala yang terjadi" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">

        <div class="md:col-span-3">
            <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Simpan Kendala</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Waktu</th>
                <th class="px-4 py-3">WO</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Severity</th>
                <th class="px-4 py-3">Deskripsi</th>
                <th class="px-4 py-3">Downtime / Status</th>
                @if($canManageIssue)
                    <th class="px-4 py-3 text-right">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($issues as $issue)
                @php
                    $sevBadge = match($issue->severity) {
                        'critical' => 'bg-red-100 text-red-700',
                        'high' => 'bg-orange-100 text-orange-700',
                        'medium' => 'bg-amber-100 text-amber-700',
                        default => 'bg-slate-100 text-slate-600',
                    };
                @endphp
                <tr>
                    <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $issue->reported_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $issue->workOrder->wo_number ?? 'Umum' }}</td>
                    <td class="px-4 py-3 capitalize">{{ $issue->category }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $sevBadge }}">{{ strtoupper($issue->severity) }}</span>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-700">
                        <div>{{ $issue->description }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">
                            Lapor: {{ $issue->reporter->name ?? '-' }}
                            @if($issue->assignee) · PIC: {{ $issue->assignee->name }} @endif
                        </div>
                    </td>
                    <td class="px-4 py-2">
                        @if($canManageIssue)
                            <form method="POST" action="{{ route('issues.status', $issue) }}" class="flex items-center gap-1.5">
                                @csrf @method('PATCH')
                                <input type="number" name="downtime_minutes" min="0" value="{{ $issue->downtime_minutes }}" class="w-16 rounded border border-slate-300 px-2 py-1 text-xs" title="Downtime (menit)">
                                <select name="status" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                    @foreach (['open','in_progress','resolved','closed'] as $st)
                                        <option value="{{ $st }}" @selected($issue->status === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded bg-slate-800 hover:bg-slate-900 text-white text-xs px-2.5 py-1">Simpan</button>
                            </form>
                        @else
                            <div class="text-xs text-slate-600">
                                <span>{{ $issue->downtime_minutes }} mnt</span> ·
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">{{ $issue->status }}</span>
                            </div>
                        @endif
                    </td>
                    @if($canManageIssue)
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('issues.destroy', $issue) }}" onsubmit="return confirm('Hapus catatan kendala ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $canManageIssue ? 7 : 6 }}" class="px-4 py-6 text-center text-slate-400">Belum ada kendala produksi yang dilaporkan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection