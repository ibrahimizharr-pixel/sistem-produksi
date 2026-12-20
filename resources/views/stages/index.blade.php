@extends('layouts.app')
@section('title', 'Master Tahapan Produksi')

@section('content')
<h1 class="text-xl font-bold">Master Tahapan Produksi</h1>

<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Tambah Tahapan</h2>
    <form method="POST" action="{{ route('stages.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @csrf
        <input type="text" name="name" placeholder="Nama Tahap (cth: Cutting, Welding)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="number" step="0.5" min="0" name="default_duration_hours" placeholder="Estimasi Durasi (Jam)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="description" placeholder="Deskripsi singkat" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <div class="md:col-span-3">
            <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Simpan Tahapan</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Nama Tahapan</th>
                <th class="px-4 py-3">Durasi Standar</th>
                <th class="px-4 py-3">Deskripsi</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($stages as $s)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $s->name }}</td>
                    <td class="px-4 py-3">{{ $s->default_duration_hours ? $s->default_duration_hours . ' jam' : '-' }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $s->description ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">
                        <form method="POST" action="{{ route('stages.destroy', $s) }}" onsubmit="return confirm('Hapus tahapan ini?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Belum ada tahapan produksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection