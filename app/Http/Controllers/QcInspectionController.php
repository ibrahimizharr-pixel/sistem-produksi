<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\QcInspection;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderStage;
use App\Services\AuditLogger;
use App\Services\Notifier;
use Illuminate\Http\Request;

class QcInspectionController extends Controller
{
    public function index()
    {
        $inspections = QcInspection::with(['workOrder.product', 'woStage.stage', 'inspector'])
            ->orderByDesc('inspected_at')
            ->get();

        $workOrders = WorkOrder::with(['product', 'stages.stage'])
            ->orderByDesc('id')
            ->get();

        return view('qc.index', compact('inspections', 'workOrders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'work_order_id' => ['required', 'exists:work_orders,id'],
            'wo_stage_id' => ['nullable', 'exists:work_order_stages,id'],
            'sample_size' => ['required', 'integer', 'min:1'],
            'qty_passed' => ['required', 'integer', 'min:0'],
            'qty_failed' => ['required', 'integer', 'min:0'],
            'result' => ['required', 'in:pass,fail,rework'],
            'defect_notes' => ['nullable', 'string'],
        ]);

        if (($data['qty_passed'] + $data['qty_failed']) > $data['sample_size']) {
            return back()->withErrors([
                'error' => "Total lulus + gagal tidak boleh melebihi jumlah sampel ({$data['sample_size']}).",
            ])->withInput();
        }

        if (!empty($data['wo_stage_id'])) {
            $validStage = WorkOrderStage::where('id', $data['wo_stage_id'])
                ->where('work_order_id', $data['work_order_id'])
                ->exists();
            if (!$validStage) {
                return back()->withErrors(['error' => 'Tahapan tidak sesuai dengan Work Order yang dipilih.'])->withInput();
            }
        }

        $data['inspector_id'] = auth()->id();
        $data['inspected_at'] = now();

        $qc = QcInspection::create($data);

        AuditLogger::log('create', 'qc_inspection', $qc->id, null, [
            'work_order_id' => $qc->work_order_id,
            'result' => $qc->result,
            'qty_passed' => $qc->qty_passed,
            'qty_failed' => $qc->qty_failed,
        ]);

        // Otomatisasi FR-QC-02: QC fail/rework -> buat Issue & kirim Notifikasi ke Supervisor/PPIC
        if (in_array($qc->result, ['fail', 'rework'], true)) {
            $wo = WorkOrder::find($qc->work_order_id);
            $woLabel = $wo->wo_number ?? ('WO #' . $qc->work_order_id);
            $statusLabel = $qc->result === 'fail' ? 'GAGAL (FAIL)' : 'REWORK';
            $notes = trim($qc->defect_notes ?? '');
            $desc = "[Auto QC {$statusLabel}] {$woLabel} - Gagal: {$qc->qty_failed} dari {$qc->sample_size} sampel."
                . ($notes !== '' ? " Catatan: {$notes}" : '');

            $issue = Issue::create([
                'work_order_id' => $qc->work_order_id,
                'reported_by' => auth()->id(),
                'category' => 'quality',
                'severity' => $qc->result === 'fail' ? 'high' : 'medium',
                'status' => 'open',
                'description' => $desc,
                'downtime_minutes' => 0,
                'reported_at' => now(),
            ]);

            AuditLogger::log('auto_create', 'issue', $issue->id, null, [
                'source' => 'qc_inspection #' . $qc->id,
                'work_order_id' => $issue->work_order_id,
                'severity' => $issue->severity,
            ]);

            $recipients = User::where('is_active', true)
                ->whereHas('role', fn ($q) => $q->whereIn('name', ['Supervisor', 'PPIC']))
                ->where('id', '!=', auth()->id())
                ->pluck('id');

            foreach ($recipients as $userId) {
                Notifier::send(
                    (int) $userId,
                    'qc_alert',
                    "QC {$statusLabel}: {$woLabel}",
                    $desc,
                    route('issues.index', [], false)
                );
            }

            return back()->with('success', "Inspeksi QC ({$statusLabel}) dicatat, tiket Kendala dibuat otomatis, dan notifikasi dikirim ke Supervisor/PPIC.");
        }

        return back()->with('success', 'Hasil inspeksi QC berhasil dicatat.');
    }

    public function destroy(QcInspection $qc)
    {
        $old = [
            'work_order_id' => $qc->work_order_id,
            'result' => $qc->result,
            'qty_failed' => $qc->qty_failed,
        ];
        $id = $qc->id;
        $qc->delete();

        AuditLogger::log('delete', 'qc_inspection', $id, $old, null);

        return back()->with('success', 'Catatan QC dihapus.');
    }
}