@extends('layouts.app')
@section('title', 'Manajemen Pengguna')

@section('content')
<h1 class="text-xl font-bold">Manajemen Pengguna</h1>

<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Tambah Pengguna Baru</h2>
    <form method="POST" action="{{ route('users.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        @csrf
        <input type="text" name="name" placeholder="Nama Lengkap" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="email" name="email" placeholder="Email" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="password" name="password" placeholder="Password (min. 4)" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="role_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach($roles as $r)
                <option value="{{ $r->id }}">{{ $r->name }}</option>
            @endforeach
        </select>
        <div class="md:col-span-4">
            <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Tambah User</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Ubah Role / Reset Password</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($users as $u)
                <tr>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $u->id }}</td>
                    <td class="px-4 py-3 font-medium">
                        {{ $u->name }}
                        @if($u->id === auth()->id())
                            <span class="ml-1 text-[10px] px-1.5 py-0.5 rounded bg-blue-100 text-blue-700">Anda</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $u->email }}</td>
                    <td class="px-4 py-2">
                        <form method="POST" action="{{ route('users.update', $u) }}" class="flex flex-wrap items-center gap-2">
                            @csrf @method('PATCH')
                            <select name="role_id" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                @foreach($roles as $r)
                                    <option value="{{ $r->id }}" @selected($u->role_id == $r->id)>{{ $r->name }}</option>
                                @endforeach
                            </select>
                            <input type="password" name="password" placeholder="Password baru (opsional)" class="w-44 rounded border border-slate-300 px-2 py-1 text-xs">
                            <button type="submit" class="rounded bg-slate-800 hover:bg-slate-900 text-white text-xs px-2.5 py-1">Simpan</button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        @else
                            <span class="text-xs text-slate-300">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection