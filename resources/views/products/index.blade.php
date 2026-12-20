@extends('layouts.app')
@section('title', 'Master Produk')

@section('content')
<h1 class="text-xl font-bold">Master Produk</h1>

<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Tambah Produk</h2>
    <form method="POST" action="{{ route('products.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        @csrf
        <input type="text" name="sku" placeholder="SKU (cth: PRD-001)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="name" placeholder="Nama Produk" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="unit" value="pcs" placeholder="Satuan (pcs/unit/set)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="description" placeholder="Deskripsi" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <div class="md:col-span-4 flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                Aktif
            </label>
            <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Simpan Produk</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">SKU</th>
                <th class="px-4 py-3">Nama Produk</th>
                <th class="px-4 py-3">Satuan</th>
                <th class="px-4 py-3">Tahapan Routing</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($products as $p)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $p->sku }}</td>
                    <td class="px-4 py-3 font-medium">{{ $p->name }}</td>
                    <td class="px-4 py-3">{{ $p->unit }}</td>
                    <td class="px-4 py-3">{{ $p->routings_count }} tahap</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $p->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-3">
                        <a href="{{ route('products.show', $p) }}" class="text-xs text-blue-600 hover:underline font-medium">Atur Routing</a>
                        <form method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Belum ada data produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection