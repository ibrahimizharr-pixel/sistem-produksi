<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\AuditLogger;
use App\Services\Notifier;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function index()
    {
        $issues = Issue::with(['workOrder.product', 'reporter', 'assignee'])
            ->orderByDesc('reported_at')
            ->get();

        $workOrders = WorkOrder::with('product')->orderByDesc('id')->get();
        $users = User::orderBy('name')->get();

        return view('issues.index', compact('issues', 'workOrders', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'work_order_id' => ['nullable', 'exists:work_orders,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'category' => ['required', 'in:machine,material,manpower,quality,method,other'],
            'severity' => ['required', 'in:low,medium,high,critical'],
            'description' => ['required', 'string'],
            'downtime_minutes' => ['required', 'integer', 'min:0'],
        ]);

        $data['reported_by'] = auth()->id();
        $data['status'] = 'open';
        $data['reported_at'] = now();

        $issue = Issue::create($data);

        AuditLogger::log('create', 'issue', $issue->id, null, [
            'work_order_id' => $issue->work_order_id,
            'category' => $issue->category,
            'severity' => $issue->severity,
            'downtime_minutes' => $issue->downtime_minutes,
        ]);

        if ($issue->assigned_to && $issue->assigned_to !== auth()->id()) {
            Notifier::send(
                (int) $issue->assigned_to,
                'issue_assigned',
                'Kendala Baru (' . strtoupper($issue->severity) . ')',
                $issue->description,
                route('issues.index', [], false)
            );
        }

        return back()->with('success', 'Kendala produksi berhasil dicatat.');
    }

    public function updateStatus(Request $request, Issue $issue)
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
            'downtime_minutes' => ['required', 'integer', 'min:0'],
        ]);

        $old = [
            'status' => $issue->status,
            'downtime_minutes' => $issue->downtime_minutes,
        ];

        if (in_array($data['status'], ['resolved', 'closed']) && !$issue->resolved_at) {
            $data['resolved_at'] = now();
        }
        if (in_array($data['status'], ['open', 'in_progress'])) {
            $data['resolved_at'] = null;
        }

        $issue->update($data);

        AuditLogger::log('update_status', 'issue', $issue->id, $old, [
            'status' => $data['status'],
            'downtime_minutes' => (int) $data['downtime_minutes'],
        ]);

        return back()->with('success', 'Status kendala diperbarui.');
    }

    public function destroy(Issue $issue)
    {
        $old = [
            'work_order_id' => $issue->work_order_id,
            'category' => $issue->category,
            'status' => $issue->status,
        ];
        $id = $issue->id;
        $issue->delete();

        AuditLogger::log('delete', 'issue', $id, $old, null);

        return back()->with('success', 'Catatan kendala dihapus.');
    }
}