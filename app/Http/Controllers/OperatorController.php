<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class OperatorController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $workOrders = DB::table('work_orders as w')
            ->join('products as pr', 'pr.id', '=', 'w.product_id')
            ->join('projects as p', 'p.id', '=', 'w.project_id')
            ->whereNull('w.deleted_at')
            ->whereIn('w.status', ['released', 'in_production', 'qc'])
            ->select('w.*', 'pr.name as product_name', 'p.name as project_name')
            ->orderByRaw("CASE w.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END")
            ->orderBy('w.target_date')
            ->get()
            ->map(function ($wo) use ($today) {
                $wo->is_overdue = $wo->target_date && $wo->target_date < $today;
                return $wo;
            });

        $stats = [
            'active' => $workOrders->count(),
            'in_production' => $workOrders->where('status', 'in_production')->count(),
            'overdue' => $workOrders->where('is_overdue', true)->count(),
        ];

        return view('operator.index', compact('workOrders', 'stats'));
    }
}