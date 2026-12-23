@extends('layouts.app')
@section('title', 'Perencanaan Proyek')

@section('content')
@php
    $role = auth()->user()->role->name ?? '';
    $canEdit = in_array($role, ['Admin', 'Project Manager', 'PPIC'], true);
    $avgProgress = $tasks->count() ? round($tasks->avg('progress_pct'), 1) : 0;
    $statusLabels = [
        'todo' => ['label' => 'To Do', 'bg' => 'bg-slate-100 text-slate-700'],
        'in_progress' => ['label' => 'In Progress', 'bg' => 'bg-blue-100 text-blue-700'],
        'in_review' => ['label' => 'In Review', 'bg' => 'bg-amber-100 text-amber-700'],
        'done' => ['label' => 'Done', 'bg' => 'bg-emerald-100 text-emerald-700'],
        'blocked' => ['label' => 'Blocked', 'bg' => 'bg-red-100 text-red-700'],
    ];
    $priorityColors = [
        'low' => 'bg-slate-100 text-slate-600',
        'medium' => 'bg-blue-50 text-blue-700',
        'high' => 'bg-orange-100 text-orange-700',
        'urgent' => 'bg-red-100 text-red-700',
    ];
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <a href="{{ route('projects.show', $project) }}" class="text-xs text-blue-600 hover:underline">&larr; Kembali ke Detail Proyek</a>
        <h1 class="text-xl font-bold mt-1">Perencanaan: {{ $project->name ?? ('Proyek #' . $project->id) }}</h1>
        <p class="text-xs text-slate-500">Total Tugas: <b>{{ $tasks->count() }}</b> · Rata-rata Progress Tugas: <b>{{ $avgProgress }}%</b> · Milestone: <b>{{ $milestones->count() }}</b></p>
    </div>
    <div class="flex items-center gap-2 text-xs">
        <a href="{{ route('projects.plan', ['project' => $project, 'view' => 'kanban']) }}" class="px-3 py-1.5 rounded-lg border {{ $viewMode === 'kanban' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-700 border-slate-300' }}">Kanban</a>
        <a href="{{ route('projects.plan', ['project' => $project, 'view' => 'list']) }}" class="px-3 py-1.5 rounded-lg border {{ $viewMode === 'list' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-700 border-slate-300' }}">Daftar</a>
    </div>
</div>

{{-- MILESTONES & TIM --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm space-y-3">
        <h2 class="text-sm font-semibold">Milestone</h2>
        @if($canEdit)
            <form method="POST" action="{{ route('projects.milestones.store', $project) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                @csrf
                <input type="text" name="name" placeholder="Nama milestone" required class="sm:col-span-2 rounded border border-slate-300 px-2.5 py-1.5 text-xs">
                <input type="date" name="due_date" class="rounded border border-slate-300 px-2.5 py-1.5 text-xs">
                <button type="submit" class="rounded bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 font-medium">+ Tambah</button>
            </form>
        @endif
        <div class="divide-y divide-slate-100 text-xs">
            @forelse($milestones as $m)
                <div class="py-2 flex items-center justify-between gap-2">
                    <div>
                        <div class="font-medium text-slate-800">{{ $m->name }}</div>
                        <div class="text-[11px] text-slate-500">Target: {{ $m->due_date ?: '-' }}</div>
                    </div>
                    @if($canEdit)
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('projects.milestones.status', [$project, $m]) }}" class="flex items-center gap-1">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="rounded border border-slate-300 px-1.5 py-1 text-[11px]">
                                    @foreach(['pending', 'in_progress', 'achieved', 'missed'] as $ms)
                                        <option value="{{ $ms }}" @selected($m->status === $ms)>{{ $ms }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <form method="POST" action="{{ route('projects.milestones.destroy', [$project, $m]) }}" onsubmit="return confirm('Hapus milestone ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    @else
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px]">{{ $m->status }}</span>
                    @endif
                </div>
            @empty
                <p class="py-2 text-slate-400">Belum ada milestone.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm space-y-3">
        <h2 class="text-sm font-semibold">Tim Proyek</h2>
        @if($canEdit)
            <form method="POST" action="{{ route('projects.members.store', $project) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                @csrf
                <select name="user_id" required class="sm:col-span-2 rounded border border-slate-300 px-2.5 py-1.5 text-xs">
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role->name ?? '-' }})</option>
                    @endforeach
                </select>
                <input type="text" name="project_role" placeholder="Peran (mis. PIC)" class="rounded border border-slate-300 px-2.5 py-1.5 text-xs">
                <button type="submit" class="rounded bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 font-medium">+ Tambah</button>
            </form>
        @endif
        <div class="divide-y divide-slate-100 text-xs">
            @forelse($members as $mb)
                <div class="py-2 flex items-center justify-between gap-2">
                    <div>
                        <div class="font-medium text-slate-800">{{ $mb->user->name ?? '-' }}</div>
                        <div class="text-[11px] text-slate-500">{{ $mb->project_role ?: ($mb->user->role->name ?? 'Member') }}</div>
                    </div>
                    @if($canEdit)
                        <form method="POST" action="{{ route('projects.members.destroy', [$project, $mb]) }}" onsubmit="return confirm('Keluarkan anggota ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="py-2 text-slate-400">Belum ada anggota tim.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- TAMBAH TUGAS --}}
@if($canEdit)
<div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Tambah Tugas Baru</h2>
    <form method="POST" action="{{ route('projects.tasks.store', $project) }}" class="grid grid-cols-1 md:grid-cols-6 gap-2.5 text-xs">
        @csrf
        <input type="text" name="title" placeholder="Judul tugas" required class="md:col-span-2 rounded border border-slate-300 px-2.5 py-2">
        <select name="milestone_id" class="rounded border border-slate-300 px-2.5 py-2">
            <option value="">-- Milestone (opsional) --</option>
            @foreach($milestones as $m)
                <option value="{{ $m->id }}">{{ $m->name }}</option>
            @endforeach
        </select>
        <select name="assignee_id" class="rounded border border-slate-300 px-2.5 py-2">
            <option value="">-- PIC (opsional) --</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}">{{ $u->name }}</option>
            @endforeach
        </select>
        <select name="priority" class="rounded border border-slate-300 px-2.5 py-2">
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
            <option value="urgent">Urgent</option>
        </select>
        <input type="date" name="due_date" class="rounded border border-slate-300 px-2.5 py-2">
        <input type="text" name="description" placeholder="Deskripsi singkat (opsional)" class="md:col-span-4 rounded border border-slate-300 px-2.5 py-2">
        <input type="number" step="0.5" min="0" name="estimated_hours" placeholder="Est. jam" class="rounded border border-slate-300 px-2.5 py-2">
        <button type="submit" class="rounded bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 font-medium">+ Tambah Tugas</button>
    </form>
</div>
@endif

{{-- TAMPILAN KANBAN --}}
@if($viewMode === 'kanban')
<div class="grid grid-cols-1 md:grid-cols-5 gap-3">
    @foreach($statusLabels as $key => $meta)
        @php $colTasks = $tasks->where('status', $key); @endphp
        <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $meta['bg'] }}">{{ $meta['label'] }}</span>
                <span class="text-[11px] text-slate-500">{{ $colTasks->count() }}</span>
            </div>
            @forelse($colTasks as $t)
                <div class="bg-white rounded-lg border border-slate-200 p-3 shadow-sm space-y-2 text-xs">
                    <div class="flex items-start justify-between gap-2">
                        <span class="font-semibold text-slate-800">{{ $t->title }}</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded uppercase {{ $priorityColors[$t->priority] ?? '' }}">{{ $t->priority }}</span>
                    </div>
                    <div class="text-[11px] text-slate-500 space-y-0.5">
                        <div>PIC: {{ $t->assignee->name ?? '-' }}</div>
                        <div>Milestone: {{ $t->milestone->name ?? '-' }}</div>
                        <div>Due: {{ $t->due_date ?: '-' }} · <b>{{ (int)$t->progress_pct }}%</b></div>
                        @if($t->status === 'blocked' && $t->blocked_reason)
                            <div class="text-red-600 mt-1">Alasan: {{ $t->blocked_reason }}</div>
                        @endif
                    </div>
                    @if($canEdit)
                        <form method="POST" action="{{ route('projects.tasks.update', [$project, $t]) }}" class="space-y-1.5 pt-1 border-t border-slate-100">
                            @csrf @method('PATCH')
                            <div class="flex gap-1">
                                <select name="status" class="flex-1 rounded border border-slate-300 px-1.5 py-1 text-[11px]">
                                    @foreach($statusLabels as $sk => $sm)
                                        <option value="{{ $sk }}" @selected($t->status === $sk)>{{ $sm['label'] }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="progress_pct" min="0" max="100" value="{{ (int)$t->progress_pct }}" class="w-14 rounded border border-slate-300 px-1.5 py-1 text-[11px]">
                            </div>
                            <input type="text" name="blocked_reason" value="{{ $t->blocked_reason }}" placeholder="Alasan jika Blocked" class="w-full rounded border border-slate-300 px-1.5 py-1 text-[11px]">
                            <div class="flex items-center justify-between">
                                <button type="submit" class="rounded bg-slate-800 hover:bg-slate-900 text-white px-2 py-0.5 text-[11px]">Update</button>
                                <button type="submit" form="del-task-{{ $t->id }}" onclick="return confirm('Hapus tugas ini?')" class="text-[11px] text-red-600 hover:underline">Hapus</button>
                            </div>
                        </form>
                        <form id="del-task-{{ $t->id }}" method="POST" action="{{ route('projects.tasks.destroy', [$project, $t]) }}" class="hidden">
                            @csrf @method('DELETE')
                        </form>
                    @endif
                </div>
            @empty
                <div class="text-[11px] text-slate-400 italic py-2 text-center">Kosong</div>
            @endforelse
        </div>
    @endforeach
</div>
@else
{{-- TAMPILAN DAFTAR --}}
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Tugas</th>
                <th class="px-4 py-3">Milestone</th>
                <th class="px-4 py-3">PIC</th>
                <th class="px-4 py-3">Prioritas</th>
                <th class="px-4 py-3">Due</th>
                <th class="px-4 py-3">Status & Progress</th>
                @if($canEdit)<th class="px-4 py-3 text-right">Aksi</th>@endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
            @forelse($tasks as $t)
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-800">{{ $t->title }}</div>
                        @if($t->status === 'blocked' && $t->blocked_reason)
                            <div class="text-[11px] text-red-600">Alasan: {{ $t->blocked_reason }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $t->milestone->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $t->assignee->name ?? '-' }}</td>
                    <td class="px-4 py-3"><span class="px-1.5 py-0.5 rounded uppercase text-[10px] {{ $priorityColors[$t->priority] ?? '' }}">{{ $t->priority }}</span></td>
                    <td class="px-4 py-3">{{ $t->due_date ?: '-' }}</td>
                    <td class="px-4 py-2">
                        @if($canEdit)
                            <form method="POST" action="{{ route('projects.tasks.update', [$project, $t]) }}" class="flex flex-wrap items-center gap-1.5">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded border border-slate-300 px-1.5 py-1 text-[11px]">
                                    @foreach($statusLabels as $sk => $sm)
                                        <option value="{{ $sk }}" @selected($t->status === $sk)>{{ $sm['label'] }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="progress_pct" min="0" max="100" value="{{ (int)$t->progress_pct }}" class="w-14 rounded border border-slate-300 px-1.5 py-1 text-[11px]">
                                <input type="text" name="blocked_reason" value="{{ $t->blocked_reason }}" placeholder="Alasan blocked" class="w-28 rounded border border-slate-300 px-1.5 py-1 text-[11px]">
                                <button type="submit" class="rounded bg-slate-800 text-white px-2 py-1 text-[11px]">Simpan</button>
                            </form>
                        @else
                            <span class="px-2 py-0.5 rounded {{ $statusLabels[$t->status]['bg'] ?? '' }}">{{ $statusLabels[$t->status]['label'] ?? $t->status }}</span> · {{ (int)$t->progress_pct }}%
                        @endif
                    </td>
                    @if($canEdit)
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $t]) }}" onsubmit="return confirm('Hapus tugas ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $canEdit ? 7 : 6 }}" class="px-4 py-6 text-center text-slate-400">Belum ada tugas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif
@endsection