@extends('layouts.app')
@section('title', 'QC Inspection')

@section('content')
@php
    $canManageQc = in_array(auth()->user()->role->name ?? '', ['Admin', 'QC Inspector'], true);
@endphp

<h1 class="text-xl font-bold">Quality Control (QC Inspection)</h1>

@if($canManageQc)
<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-semibold mb-3">Catat Hasil Inspeksi QC</h2>
    <form method="POST" action="{{ route('qc.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @csrf
        <select name="work_order_id" id="wo_select" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- Pilih Work Order --</option>
            @foreach ($workOrders as $wo)
                <option value="{{ $wo->id }}">{{ $wo->wo_number }} — {{ $wo->product->name ?? '-' }}</option>
            @endforeach
        </select>

        <select name="wo_stage_id" id="stage_select" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- Tahapan (Opsional / Umum) --</option>
        </select>

        <select name="result" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="pass">Hasil: Pass (Lulus)</option>
            <option value="rework">Hasil: Rework (Perbaikan)</option>
            <option value="fail">Hasil: Fail (Gagal/Reject)</option>
        </select>

        <input type="number" name="sample_size" min="1" placeholder="Jumlah Sampel" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="number" name="qty_passed" min="0" value="0" placeholder="Qty Lulus" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="number" name="qty_failed" min="0" value="0" placeholder="Qty Gagal" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">

        <input type="text" name="defect_notes" placeholder="Catatan cacat / temuan QC (opsional)" class="md:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 font-medium">+ Simpan Inspeksi QC</button>
    </form>
</div>
@endif

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Waktu</th>
                <th class="px-4 py-3">Work Order</th>
                <th class="px-4 py-3">Tahapan</th>
                <th class="px-4 py-3">Sampel / Lulus / Gagal</th>
                <th class="px-4 py-3">Hasil</th>
                <th class="px-4 py-3">Catatan</th>
                <th class="px-4 py-3">Inspektor</th>
                @if($canManageQc)
                    <th class="px-4 py-3 text-right">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($inspections as $qc)
                <tr>
                    <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $qc->inspected_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $qc->workOrder->wo_number ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $qc->woStage?->stage?->name ?? 'Umum' }}</td>
                    <td class="px-4 py-3 text-xs">
                        <b>{{ $qc->sample_size }}</b> /
                        <span class="text-emerald-600 font-semibold">{{ $qc->qty_passed }}</span> /
                        <span class="text-red-600 font-semibold">{{ $qc->qty_failed }}</span>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $badge = match($qc->result) {
                                'pass' => 'bg-emerald-100 text-emerald-700',
                                'rework' => 'bg-amber-100 text-amber-700',
                                default => 'bg-red-100 text-red-700',
                            };
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ strtoupper($qc->result) }}</span>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-600">{{ $qc->defect_notes ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $qc->inspector->name ?? '-' }}</td>
                    @if($canManageQc)
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('qc.destroy', $qc) }}" onsubmit="return confirm('Hapus catatan QC ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $canManageQc ? 8 : 7 }}" class="px-4 py-6 text-center text-slate-400">Belum ada catatan inspeksi QC.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($canManageQc)
@php
    $woStagesMap = $workOrders->mapWithKeys(fn($wo) => [
        $wo->id => $wo->stages->map(fn($s) => [
            'id' => $s->id,
            'name' => $s->sequence_no . '. ' . ($s->stage->name ?? '-'),
        ])->values(),
    ]);
@endphp
<script>
    const woStages = @json($woStagesMap);
    const woSelect = document.getElementById('wo_select');
    const stageSelect = document.getElementById('stage_select');
    woSelect.addEventListener('change', () => {
        stageSelect.innerHTML = '<option value="">-- Tahapan (Opsional / Umum) --</option>';
        (woStages[woSelect.value] || []).forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name;
            stageSelect.appendChild(opt);
        });
    });
</script>
@endif
@endsection