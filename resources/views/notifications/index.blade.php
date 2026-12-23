@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-xl font-bold">Notifikasi</h1>
        <p class="text-xs text-slate-500">Belum dibaca: <b>{{ $unreadCount }}</b></p>
    </div>
    @if($unreadCount > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf @method('PATCH')
            <button type="submit" class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs px-3 py-2 font-medium">
                Tandai Semua Dibaca
            </button>
        </form>
    @endif
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm divide-y divide-slate-100">
    @forelse($notifications as $n)
        <div class="p-4 flex flex-wrap items-start justify-between gap-3 {{ $n->is_read ? '' : 'bg-blue-50/60' }}">
            <div class="space-y-1 min-w-0 flex-1">
                <div class="flex items-center gap-2">
                    <span class="text-[10px] px-2 py-0.5 rounded uppercase font-semibold bg-slate-200 text-slate-700">{{ $n->type }}</span>
                    @if(!$n->is_read)
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-600 text-white font-semibold">Baru</span>
                    @endif
                    <span class="text-[11px] text-slate-400">{{ $n->created_at?->format('d/m/Y H:i') }}</span>
                </div>
                <div class="text-sm font-semibold text-slate-800">{{ $n->title }}</div>
                @if($n->message)
                    <div class="text-xs text-slate-600">{{ $n->message }}</div>
                @endif
            </div>
            <div class="flex items-center gap-2 text-xs shrink-0">
                @if(!$n->is_read || $n->link)
                    <form method="POST" action="{{ route('notifications.read', $n) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="rounded bg-blue-600 hover:bg-blue-700 text-white px-2.5 py-1">
                            {{ $n->link ? 'Buka' : 'Tandai Dibaca' }}
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('notifications.destroy', $n) }}" onsubmit="return confirm('Hapus notifikasi ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline px-1">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="p-8 text-center text-sm text-slate-400">Belum ada notifikasi.</div>
    @endforelse
</div>

@if($notifications->hasPages())
    <div class="mt-3">{{ $notifications->links() }}</div>
@endif
@endsection