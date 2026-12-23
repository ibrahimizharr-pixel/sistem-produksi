<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $projects = DB::table('projects as p')
            ->leftJoin('customers as c', 'c.id', '=', 'p.customer_id')
            ->whereNull('p.deleted_at')
            ->select('p.*', 'c.name as customer_name')
            ->orderByDesc('p.id')
            ->get();

        $workOrders = DB::table('work_orders as w')
            ->join('projects as p', 'p.id', '=', 'w.project_id')
            ->join('products as pr', 'pr.id', '=', 'w.product_id')
            ->whereNull('w.deleted_at')
            ->select('w.*', 'p.name as project_name', 'pr.name as product_name')
            ->orderByDesc('w.id')
            ->get()
            ->map(function ($wo) use ($today) {
                $done = in_array($wo->status, ['completed', 'closed', 'cancelled'], true);
                $wo->is_overdue = !$done && $wo->target_date && $wo->target_date < $today;
                return $wo;
            });

        $qc = DB::table('qc_inspections as q')
            ->join('work_orders as w', 'w.id', '=', 'q.work_order_id')
            ->join('users as u', 'u.id', '=', 'q.inspector_id')
            ->select('q.*', 'w.wo_number', 'u.name as inspector_name')
            ->orderByDesc('q.inspected_at')
            ->get();

        $issues = DB::table('issues as i')
            ->leftJoin('work_orders as w', 'w.id', '=', 'i.work_order_id')
            ->join('users as u', 'u.id', '=', 'i.reported_by')
            ->select('i.*', 'w.wo_number', 'u.name as reporter_name')
            ->orderByDesc('i.reported_at')
            ->get();

        $summary = [
            'projects_total' => $projects->count(),
            'projects_completed' => $projects->where('status', 'completed')->count(),
            'wo_total' => $workOrders->count(),
            'wo_overdue' => $workOrders->where('is_overdue', true)->count(),
            'total_completed' => (int) $workOrders->sum('qty_completed'),
            'total_rejected' => (int) $workOrders->sum('qty_rejected'),
            'qc_total' => $qc->count(),
            'qc_pass' => $qc->where('result', 'pass')->count(),
            'total_downtime' => (int) $issues->sum('downtime_minutes'),
            'issues_open' => $issues->whereIn('status', ['open', 'in_progress'])->count(),
        ];

        return view('reports.index', compact('projects', 'workOrders', 'qc', 'issues', 'summary'));
    }

    public function exportCsv(string $type): StreamedResponse
    {
        $filename = "laporan-{$type}-" . now()->format('Ymd-His') . ".csv";

        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 + pemisah titik koma (;) agar langsung rapi di Excel Windows/ID
            fwrite($out, "\xEF\xBB\xBF");
            $writeRow = fn (array $row) => fputcsv($out, $row, ';', '"', '');

            if ($type === 'projects') {
                $writeRow(['Kode', 'Nama Proyek', 'Pelanggan', 'Status', 'Prioritas', 'Mulai', 'Target Selesai', 'Progress (%)', 'Budget']);
                $rows = DB::table('projects as p')
                    ->leftJoin('customers as c', 'c.id', '=', 'p.customer_id')
                    ->whereNull('p.deleted_at')
                    ->select('p.*', 'c.name as customer_name')
                    ->orderBy('p.id')
                    ->get();
                foreach ($rows as $r) {
                    $writeRow([$r->code, $r->name, $r->customer_name, $r->status, $r->priority, $r->start_date, $r->target_end_date, $r->progress_pct, $r->budget]);
                }
            } elseif ($type === 'work-orders') {
                $writeRow(['No WO', 'Proyek', 'Produk', 'Status', 'Prioritas', 'Target Qty', 'Selesai', 'Reject', 'Progress (%)', 'Target Tanggal']);
                $rows = DB::table('work_orders as w')
                    ->join('projects as p', 'p.id', '=', 'w.project_id')
                    ->join('products as pr', 'pr.id', '=', 'w.product_id')
                    ->whereNull('w.deleted_at')
                    ->select('w.*', 'p.name as project_name', 'pr.name as product_name')
                    ->orderBy('w.id')
                    ->get();
                foreach ($rows as $r) {
                    $writeRow([$r->wo_number, $r->project_name, $r->product_name, $r->status, $r->priority, $r->qty_target, $r->qty_completed, $r->qty_rejected, $r->progress_pct, $r->target_date]);
                }
            } elseif ($type === 'qc') {
                $writeRow(['ID', 'No WO', 'Inspector', 'Sample', 'Lolos', 'Gagal', 'Hasil', 'Catatan Cacat', 'Waktu Inspeksi']);
                $rows = DB::table('qc_inspections as q')
                    ->join('work_orders as w', 'w.id', '=', 'q.work_order_id')
                    ->join('users as u', 'u.id', '=', 'q.inspector_id')
                    ->select('q.*', 'w.wo_number', 'u.name as inspector_name')
                    ->orderByDesc('q.inspected_at')
                    ->get();
                foreach ($rows as $r) {
                    $writeRow([$r->id, $r->wo_number, $r->inspector_name, $r->sample_size, $r->qty_passed, $r->qty_failed, $r->result, $r->defect_notes, $r->inspected_at]);
                }
            } elseif ($type === 'issues') {
                $writeRow(['ID', 'No WO', 'Pelapor', 'Kategori', 'Severity', 'Status', 'Downtime (menit)', 'Deskripsi', 'Dilaporkan']);
                $rows = DB::table('issues as i')
                    ->leftJoin('work_orders as w', 'w.id', '=', 'i.work_order_id')
                    ->join('users as u', 'u.id', '=', 'i.reported_by')
                    ->select('i.*', 'w.wo_number', 'u.name as reporter_name')
                    ->orderByDesc('i.reported_at')
                    ->get();
                foreach ($rows as $r) {
                    $writeRow([$r->id, $r->wo_number, $r->reporter_name, $r->category, $r->severity, $r->status, $r->downtime_minutes, $r->description, $r->reported_at]);
                }
            } else {
                abort(404);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}