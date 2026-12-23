@extends('layouts.app')
@section('title', 'Lampiran File')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-xl font-bold">Lampiran File</h1>
        <p class="text-xs text-slate-500">Unggah dokumen, PDF, spreadsheet, atau foto temuan (maks. 10 MB per file).</p>
    </div>

    <form method="GET" action="{{ route('attachments.index') }}" class="flex items-center gap-2 text-xs">
        <select name="entity_type" class="rounded-lg border border-slate-300 px-2.5 py-1.5 bg-white">
            <option value="">Semua Entitas</option>
            @foreach($entityTypes as $et)
                <option value="{{ $et }}" @selected(request('entity_type') === $et)>{{ $et }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 font-medium">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Unggah Lampiran Baru</h2>
    <form method="POST" action="{{ route('attachments.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
        @csrf
        <select name="entity_type" required class="rounded-lg border border-slate-300 px-3 py-2 bg-white">
            @foreach($entityTypes as $et)
                <option value="{{ $et }}">{{ $et }}</option>
            @endforeach
        </select>
        <input type="number" name="entity_id" min="1" placeholder="ID Entitas (mis. 1)" required class="rounded-lg border border-slate-300 px-3 py-2">
        <input type="file" name="file" required class="rounded-lg border border-slate-300 px-3 py-1.5 bg-white">
        <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 font-medium">Upload File</button>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-xs text-left">
        <thead class="bg-slate-50 border-b border-slate-200 uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Waktu</th>
                <th class="px-4 py-3">Entitas</th>
                <th class="px-4 py-3">Nama File</th>
                <th class="px-4 py-3">Ukuran</th>
                <th class="px-4 py-3">Pengunggah</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($attachments as $a)
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap text-slate-500">{{ $a->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 whitespace-nowrap font-mono">{{ $a->entity_type }} #{{ $a->entity_id }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ $a->file_url }}" target="_blank" class="text-blue-600 hover:underline font-medium">{{ $a->file_name }}</a>
                        <div class="text-[10px] text-slate-400">{{ $a->mime_type ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $a->size_bytes ? number_format($a->size_bytes / 1024, 1) . ' KB' : '-' }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $a->uploader->name ?? '-' }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-right space-x-2">
                        <a href="{{ $a->file_url }}" target="_blank" class="text-blue-600 hover:underline">Buka</a>
                        @if((auth()->user()->role->name ?? '') === 'Admin' || $a->uploaded_by === auth()->id())
                            <form method="POST" action="{{ route('attachments.destroy', $a) }}" onsubmit="return confirm('Hapus lampiran ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada lampiran file.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($attachments->hasPages())
    <div class="mt-3">{{ $attachments->links() }}</div>
@endif
@endsection