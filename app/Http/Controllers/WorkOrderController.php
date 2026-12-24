<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Product;
use App\Models\Project;
use App\Models\WorkOrder;
use App\Models\WorkOrderMaterial;
use App\Models\WorkOrderStage;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkOrderController extends Controller
{
    public function index()
    {
        $workOrders = WorkOrder::with(['project', 'product'])
            ->withCount('stages')
            ->orderByDesc('id')
            ->get();
        $projects = Project::orderByDesc('id')->get();
        $products = Product::where('is_active', true)->withCount('routings')->orderBy('name')->get();

        return view('work_orders.index', compact('workOrders', 'projects', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'wo_number' => ['required', 'string', 'max:40', 'unique:work_orders,wo_number'],
            'project_id' => ['required', 'exists:projects,id'],
            'product_id' => ['required', 'exists:products,id'],
            'qty_target' => ['required', 'integer', 'min:1'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'start_date' => ['nullable', 'date'],
            'target_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['created_by'] = auth()->id();
        $data['status'] = 'draft';

        $workOrder = DB::transaction(function () use ($data) {
            $wo = WorkOrder::create($data);
            $product = Product::with('routings')->findOrFail($data['product_id']);

            foreach ($product->routings as $routing) {
                WorkOrderStage::create([
                    'work_order_id' => $wo->id,
                    'stage_id' => $routing->stage_id,
                    'sequence_no' => $routing->sequence_no,
                    'weight_pct' => $routing->weight_pct,
                    'qty_target' => $data['qty_target'],
                    'qty_completed' => 0,
                    'qty_rejected' => 0,
                    'status' => 'pending',
                ]);
            }

            return $wo;
        });

        AuditLogger::log('create', 'work_order', $workOrder->id, null, [
            'wo_number' => $workOrder->wo_number,
            'project_id' => $workOrder->project_id,
            'product_id' => $workOrder->product_id,
            'qty_target' => $workOrder->qty_target,
            'status' => $workOrder->status,
        ]);

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Work Order berhasil dibuat dan tahapan di-generate otomatis dari routing produk.');
    }

    public function show(WorkOrder $workOrder)
    {
        $workOrder->load(['project.customer', 'product', 'creator', 'stages.stage', 'materials.material']);
        $materials = Material::orderBy('name')->get();

        return view('work_orders.show', compact('workOrder', 'materials'));
    }

    public function updateStatus(Request $request, WorkOrder $workOrder)
    {
        $data = $request->validate([
            'status' => ['required', 'in:draft,released,in_production,qc,completed,closed,cancelled'],
        ]);

        $old = ['status' => $workOrder->status];
        if ($data['status'] === 'completed' && !$workOrder->actual_end_date) {
            $data['actual_end_date'] = now()->toDateString();
        }

        $workOrder->update($data);

        AuditLogger::log('update_status', 'work_order', $workOrder->id, $old, [
            'status' => $data['status'],
        ]);

        return back()->with('success', 'Status Work Order diperbarui.');
    }

    public function updateStage(Request $request, WorkOrder $workOrder, WorkOrderStage $stage)
    {
        if ($stage->work_order_id !== $workOrder->id) {
            abort(404);
        }

        $data = $request->validate([
            'qty_completed' => ['required', 'integer', 'min:0'],
            'qty_rejected' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:pending,in_progress,completed,skipped'],
        ]);

        if (($data['qty_completed'] + $data['qty_rejected']) > $stage->qty_target) {
            return back()->withErrors([
                'error' => "Total selesai + reject tidak boleh melebihi target ({$stage->qty_target}).",
            ]);
        }

        $old = [
            'status' => $stage->status,
            'qty_completed' => $stage->qty_completed,
            'qty_rejected' => $stage->qty_rejected,
        ];

        if ($data['status'] === 'in_progress' && !$stage->started_at) {
            $data['started_at'] = now();
        }
        if ($data['status'] === 'completed') {
            if (!$stage->started_at) $data['started_at'] = now();
            if (!$stage->finished_at) $data['finished_at'] = now();
        }

        DB::transaction(function () use ($workOrder, $stage, $data) {
            $stage->update($data);
            $this->recalculateProgress($workOrder);
        });

        AuditLogger::log('update_stage', 'work_order_stage', $stage->id, $old, [
            'work_order_id' => $workOrder->id,
            'status' => $data['status'],
            'qty_completed' => (int) $data['qty_completed'],
            'qty_rejected' => (int) $data['qty_rejected'],
        ]);

        return back()->with('success', 'Progress tahapan berhasil diperbarui.');
    }

    public function storeMaterial(Request $request, WorkOrder $workOrder)
    {
        $data = $request->validate([
            'material_id' => ['required', 'exists:materials,id'],
            'qty_planned' => ['required', 'numeric', 'min:0'],
            'qty_used' => ['required', 'numeric', 'min:0'],
        ]);

        $bom = WorkOrderMaterial::updateOrCreate(
            [
                'work_order_id' => $workOrder->id,
                'material_id' => $data['material_id'],
            ],
            [
                'qty_planned' => $data['qty_planned'],
                'qty_used' => $data['qty_used'],
            ]
        );

        AuditLogger::log('upsert_bom', 'work_order_material', $bom->id, null, [
            'work_order_id' => $workOrder->id,
            'material_id' => (int) $data['material_id'],
            'qty_planned' => (float) $data['qty_planned'],
            'qty_used' => (float) $data['qty_used'],
        ]);

        return back()->with('success', 'Kebutuhan material (BOM) Work Order disimpan.');
    }

    public function updateMaterial(Request $request, WorkOrder $workOrder, WorkOrderMaterial $bom)
    {
        if ($bom->work_order_id !== $workOrder->id) {
            abort(404);
        }

        $data = $request->validate([
            'qty_planned' => ['required', 'numeric', 'min:0'],
            'qty_used' => ['required', 'numeric', 'min:0'],
        ]);

        $old = [
            'qty_planned' => (float) $bom->qty_planned,
            'qty_used' => (float) $bom->qty_used,
        ];

        $bom->update($data);

        AuditLogger::log('update_bom', 'work_order_material', $bom->id, $old, [
            'work_order_id' => $workOrder->id,
            'qty_planned' => (float) $data['qty_planned'],
            'qty_used' => (float) $data['qty_used'],
        ]);

        return back()->with('success', 'Pemakaian material diperbarui.');
    }

    public function destroyMaterial(WorkOrder $workOrder, WorkOrderMaterial $bom)
    {
        if ($bom->work_order_id !== $workOrder->id) {
            abort(404);
        }

        $old = [
            'work_order_id' => $bom->work_order_id,
            'material_id' => $bom->material_id,
            'qty_planned' => (float) $bom->qty_planned,
            'qty_used' => (float) $bom->qty_used,
        ];
        $id = $bom->id;
        $bom->delete();

        AuditLogger::log('delete_bom', 'work_order_material', $id, $old, null);

        return back()->with('success', 'Material dihapus dari Work Order.');
    }

    public function destroy(WorkOrder $workOrder)
    {
        $old = [
            'wo_number' => $workOrder->wo_number,
            'project_id' => $workOrder->project_id,
            'status' => $workOrder->status,
        ];
        $id = $workOrder->id;
        $project = $workOrder->project;
        $workOrder->delete();

        if ($project) {
            $avg = WorkOrder::where('project_id', $project->id)->avg('progress_pct') ?? 0;
            $project->update(['progress_pct' => round($avg, 2)]);
        }

        AuditLogger::log('delete', 'work_order', $id, $old, null);

        return redirect()->route('work-orders.index')->with('success', 'Work Order dihapus.');
    }

    private function recalculateProgress(WorkOrder $workOrder): void
    {
        $stages = $workOrder->stages()->get();
        $totalWeight = (float) $stages->sum('weight_pct');
        $progress = 0.0;

        if ($stages->count() > 0) {
            foreach ($stages as $s) {
                $ratio = 0.0;
                if ($s->status === 'completed' || $s->status === 'skipped') {
                    $ratio = 1.0;
                } elseif ($s->qty_target > 0) {
                    $ratio = min(1.0, ($s->qty_completed + $s->qty_rejected) / $s->qty_target);
                }

                $weight = $totalWeight > 0 ? ((float) $s->weight_pct / $totalWeight) : (1.0 / $stages->count());
                $progress += $ratio * $weight * 100;
            }
        }

        $lastStage = $stages->last();
        $workOrder->update([
            'progress_pct' => round($progress, 2),
            'qty_completed' => $lastStage ? $lastStage->qty_completed : 0,
            'qty_rejected' => (int) $stages->sum('qty_rejected'),
        ]);

        if ($workOrder->project) {
            $avg = WorkOrder::where('project_id', $workOrder->project_id)->avg('progress_pct') ?? 0;
            $workOrder->project->update(['progress_pct' => round($avg, 2)]);
        }
    }
}