@extends('layouts.app')
@section('title', 'Routing Produk — ' . $product->name)

@section('content')
<div class="flex items-center justify-between">
    <div>
        <a href="{{ route('products.index') }}" class="text-xs text-blue-600 hover:underline">← Kembali ke Master Produk</a>
        <h1 class="text-xl font-bold mt-1">{{ $product->name }} <span class="text-sm font-mono text-slate-500">({{ $product->sku }})</span></h1>
    </div>
    <div class="text-right">
        <p class="text-xs text-slate-500">Total Bobot Routing</p>
        <p class="text-lg font-bold {{ (float)$totalWeight === 100.0 ? 'text-emerald-600' : 'text-amber-600' }}">
            {{ number_format($totalWeight, 2) }}%
        </p>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Tambah Tahapan ke Routing</h2>
    <form method="POST" action="{{ route('products.routings.store', $product) }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        @csrf
        <select name="stage_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- Pilih Tahapan --</option>
            @foreach ($stages as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
            @endforeach
        </select>
        <input type="number" name="sequence_no" min="1" value="{{ $product->routings->count() + 1 }}" placeholder="Urutan (1, 2, 3...)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="number" step="0.01" min="0" max="100" name="weight_pct" placeholder="Bobot (%)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Tambah ke Routing</button>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Urutan</th>
                <th class="px-4 py-3">Tahapan Produksi</th>
                <th class="px-4 py-3">Bobot</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($product->routings as $r)
                <tr>
                    <td class="px-4 py-3 font-bold">{{ $r->sequence_no }}</td>
                    <td class="px-4 py-3">{{ $r->stage->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ number_format($r->weight_pct, 2) }}%</td>
                    <td class="px-4 py-3 text-right">
                        <form method="POST" action="{{ route('products.routings.destroy', [$product, $r]) }}" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Belum ada tahapan routing untuk produk ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection