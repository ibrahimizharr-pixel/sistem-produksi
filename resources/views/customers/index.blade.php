@extends('layouts.app')
@section('title', 'Master Pelanggan')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-xl font-bold">Master Pelanggan</h1>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Tambah Pelanggan</h2>
    <form method="POST" action="{{ route('customers.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @csrf
        <input type="text" name="code" placeholder="Kode (cth: CUST-001)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="name" placeholder="Nama Perusahaan / Pelanggan" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="contact_person" placeholder="PIC / Contact Person" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="email" name="email" placeholder="Email" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="phone" placeholder="No. Telepon" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="text" name="address" placeholder="Alamat" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <div class="md:col-span-3">
            <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Simpan Pelanggan</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">PIC</th>
                <th class="px-4 py-3">Kontak</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($customers as $c)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $c->code }}</td>
                    <td class="px-4 py-3 font-medium">{{ $c->name }}</td>
                    <td class="px-4 py-3">{{ $c->contact_person ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $c->email ?? '-' }} · {{ $c->phone ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">
                        <form method="POST" action="{{ route('customers.destroy', $c) }}" onsubmit="return confirm('Hapus pelanggan ini?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada data pelanggan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection