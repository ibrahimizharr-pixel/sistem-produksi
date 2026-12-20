<?php

namespace App\Http\Controllers;

use App\Models\QcInspection;
use App\Models\WorkOrder;
use App\Models\WorkOrderStage;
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

        QcInspection::create($data);
        return back()->with('success', 'Hasil inspeksi QC berhasil dicatat.');
    }

    public function destroy(QcInspection $qc)
    {
        $qc->delete();
        return back()->with('success', 'Catatan QC dihapus.');
    }
}