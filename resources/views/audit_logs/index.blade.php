@extends('layouts.app')
@section('title', 'Audit Log')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-xl font-bold">Audit Log Aktivitas</h1>
        <p class="text-xs text-slate-500">Riwayat perubahan data penting oleh pengguna.</p>
    </div>

    <form method="GET" action="{{ route('audit-logs.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
        <select name="entity_type" class="rounded-lg border border-slate-300 px-2.5 py-1.5 bg-white">
            <option value="">Semua Entitas</option>
            @foreach($entityTypes as $et)
                <option value="{{ $et }}" @selected(request('entity_type') === $et)>{{ $et }}</option>
            @endforeach
        </select>
        <select name="action" class="rounded-lg border border-slate-300 px-2.5 py-1.5 bg-white">
            <option value="">Semua Aksi</option>
            @foreach($actions as $act)
                <option value="{{ $act }}" @selected(request('action') === $act)>{{ $act }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 font-medium">Filter</button>
        @if(request('entity_type') || request('action'))
            <a href="{{ route('audit-logs.index') }}" class="text-slate-600 hover:underline px-1">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-xs text-left">
        <thead class="bg-slate-50 border-b border-slate-200 uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Waktu</th>
                <th class="px-4 py-3">Pengguna</th>
                <th class="px-4 py-3">Aksi</th>
                <th class="px-4 py-3">Entitas</th>
                <th class="px-4 py-3">Nilai Lama</th>
                <th class="px-4 py-3">Nilai Baru</th>
                <th class="px-4 py-3">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($logs as $log)
                <tr class="align-top">
                    <td class="px-4 py-3 whitespace-nowrap text-slate-500">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="font-medium text-slate-800">{{ $log->user->name ?? 'System' }}</div>
                        <div class="text-[10px] text-slate-400">{{ $log->user->role->name ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">{{ $log->action }}</span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap font-mono">
                        {{ $log->entity_type }}{{ $log->entity_id ? ' #' . $log->entity_id : '' }}
                    </td>
                    <td class="px-4 py-3 max-w-xs break-all font-mono text-[11px] text-slate-500">
                        {{ $log->old_values ? json_encode($log->old_values, JSON_UNESCAPED_UNICODE) : '-' }}
                    </td>
                    <td class="px-4 py-3 max-w-xs break-all font-mono text-[11px] text-emerald-700">
                        {{ $log->new_values ? json_encode($log->new_values, JSON_UNESCAPED_UNICODE) : '-' }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap font-mono text-slate-400">{{ $log->ip_address ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada catatan audit log.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($logs->hasPages())
    <div class="mt-3">{{ $logs->links() }}</div>
@endif
@endsection