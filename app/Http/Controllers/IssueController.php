<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\User;
use App\Models\WorkOrder;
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

        Issue::create($data);
        return back()->with('success', 'Kendala produksi berhasil dicatat.');
    }

    public function updateStatus(Request $request, Issue $issue)
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
            'downtime_minutes' => ['required', 'integer', 'min:0'],
        ]);

        if (in_array($data['status'], ['resolved', 'closed']) && !$issue->resolved_at) {
            $data['resolved_at'] = now();
        }
        if (in_array($data['status'], ['open', 'in_progress'])) {
            $data['resolved_at'] = null;
        }

        $issue->update($data);
        return back()->with('success', 'Status kendala diperbarui.');
    }

    public function destroy(Issue $issue)
    {
        $issue->delete();
        return back()->with('success', 'Catatan kendala dihapus.');
    }
}