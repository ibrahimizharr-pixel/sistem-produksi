@extends('layouts.app')
@section('title', 'Master Material')

@section('content')
<h1 class="text-xl font-bold">Master Material</h1>

<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Tambah Material Baru</h2>
    <form method="POST" action="{{ route('materials.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        @csrf
        <input type="text" name="code" placeholder="Kode (cth: MAT-001)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="name" placeholder="Nama Material (cth: Plat Besi 2mm)" required class="md:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="unit" placeholder="Satuan (kg/lembar/pcs)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <div class="md:col-span-4">
            <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Simpan Material</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama Material</th>
                <th class="px-4 py-3">Satuan</th>
                <th class="px-4 py-3">Dipakai di WO</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($materials as $m)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $m->code }}</td>
                    <td class="px-4 py-3 font-medium">{{ $m->name }}</td>
                    <td class="px-4 py-3">{{ $m->unit }}</td>
                    <td class="px-4 py-3">{{ $m->work_order_materials_count }} WO</td>
                    <td class="px-4 py-3 text-right">
                        <form method="POST" action="{{ route('materials.destroy', $m) }}" onsubmit="return confirm('Hapus material ini?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada data material.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection