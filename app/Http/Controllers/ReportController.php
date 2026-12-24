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

    private function getReportData(string $type): array
    {
        if ($type === 'projects') {
            $headers = ['Kode', 'Nama Proyek', 'Pelanggan', 'Status', 'Prioritas', 'Mulai', 'Target Selesai', 'Progress (%)', 'Budget'];
            $rows = DB::table('projects as p')
                ->leftJoin('customers as c', 'c.id', '=', 'p.customer_id')
                ->whereNull('p.deleted_at')
                ->select('p.*', 'c.name as customer_name')
                ->orderBy('p.id')
                ->get()
                ->map(fn ($r) => [$r->code, $r->name, $r->customer_name, $r->status, $r->priority, $r->start_date, $r->target_end_date, $r->progress_pct, $r->budget])
                ->all();
            return ['title' => 'Laporan Proyek', 'headers' => $headers, 'rows' => $rows];
        }

        if ($type === 'work-orders') {
            $headers = ['No WO', 'Proyek', 'Produk', 'Status', 'Prioritas', 'Target Qty', 'Selesai', 'Reject', 'Progress (%)', 'Target Tanggal'];
            $rows = DB::table('work_orders as w')
                ->join('projects as p', 'p.id', '=', 'w.project_id')
                ->join('products as pr', 'pr.id', '=', 'w.product_id')
                ->whereNull('w.deleted_at')
                ->select('w.*', 'p.name as project_name', 'pr.name as product_name')
                ->orderBy('w.id')
                ->get()
                ->map(fn ($r) => [$r->wo_number, $r->project_name, $r->product_name, $r->status, $r->priority, $r->qty_target, $r->qty_completed, $r->qty_rejected, $r->progress_pct, $r->target_date])
                ->all();
            return ['title' => 'Laporan Work Order', 'headers' => $headers, 'rows' => $rows];
        }

        if ($type === 'qc') {
            $headers = ['ID', 'No WO', 'Inspector', 'Sample', 'Lolos', 'Gagal', 'Hasil', 'Catatan Cacat', 'Waktu Inspeksi'];
            $rows = DB::table('qc_inspections as q')
                ->join('work_orders as w', 'w.id', '=', 'q.work_order_id')
                ->join('users as u', 'u.id', '=', 'q.inspector_id')
                ->select('q.*', 'w.wo_number', 'u.name as inspector_name')
                ->orderByDesc('q.inspected_at')
                ->get()
                ->map(fn ($r) => [$r->id, $r->wo_number, $r->inspector_name, $r->sample_size, $r->qty_passed, $r->qty_failed, $r->result, $r->defect_notes, $r->inspected_at])
                ->all();
            return ['title' => 'Laporan Quality Control (QC)', 'headers' => $headers, 'rows' => $rows];
        }

        if ($type === 'issues') {
            $headers = ['ID', 'No WO', 'Pelapor', 'Kategori', 'Severity', 'Status', 'Downtime (menit)', 'Deskripsi', 'Dilaporkan'];
            $rows = DB::table('issues as i')
                ->leftJoin('work_orders as w', 'w.id', '=', 'i.work_order_id')
                ->join('users as u', 'u.id', '=', 'i.reported_by')
                ->select('i.*', 'w.wo_number', 'u.name as reporter_name')
                ->orderByDesc('i.reported_at')
                ->get()
                ->map(fn ($r) => [$r->id, $r->wo_number, $r->reporter_name, $r->category, $r->severity, $r->status, $r->downtime_minutes, $r->description, $r->reported_at])
                ->all();
            return ['title' => 'Laporan Kendala & Downtime', 'headers' => $headers, 'rows' => $rows];
        }

        abort(404);
    }

    public function exportCsv(string $type): StreamedResponse
    {
        $data = $this->getReportData($type);
        $filename = "laporan-{$type}-" . now()->format('Ymd-His') . ".csv";

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $data['headers'], ';', '"', '');
            foreach ($data['rows'] as $row) {
                fputcsv($out, $row, ';', '"', '');
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportExcel(string $type): StreamedResponse
    {
        $data = $this->getReportData($type);
        $filename = "laporan-{$type}-" . now()->format('Ymd-His') . ".xls";

        return response()->streamDownload(function () use ($data) {
            echo '<html><head><meta charset="UTF-8"></head><body>';
            echo '<h3>' . e($data['title']) . '</h3>';
            echo '<p>Dicetak: ' . now()->format('d-m-Y H:i') . '</p>';
            echo '<table border="1" cellspacing="0" cellpadding="5"><thead><tr>';
            foreach ($data['headers'] as $h) {
                echo '<th style="background:#e2e8f0;font-weight:bold;">' . e($h) . '</th>';
            }
            echo '</tr></thead><tbody>';
            foreach ($data['rows'] as $row) {
                echo '<tr>';
                foreach ($row as $cell) {
                    echo '<td>' . e($cell ?? '-') . '</td>';
                }
                echo '</tr>';
            }
            echo '</tbody></table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    public function exportPdf(string $type)
    {
        $data = $this->getReportData($type);
        return view('reports.print', [
            'title' => $data['title'],
            'headers' => $data['headers'],
            'rows' => $data['rows'],
            'printedAt' => now()->format('d/m/Y H:i'),
        ]);
    }
}
