<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Project;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['customer', 'manager'])
            ->withCount('workOrders')
            ->orderByDesc('id')
            ->get();
        $customers = Customer::orderBy('name')->get();

        return view('projects.index', compact('projects', 'customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:projects,code'],
            'name' => ['required', 'string', 'max:200'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:draft,planned,in_progress,completed,cancelled'],
            'start_date' => ['nullable', 'date'],
            'target_end_date' => ['nullable', 'date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
        $data['manager_id'] = auth()->id();

        $project = Project::create($data);

        AuditLogger::log('create', 'project', $project->id, null, [
            'code' => $project->code,
            'name' => $project->name,
            'status' => $project->status,
            'priority' => $project->priority,
        ]);

        return back()->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        $project->load(['customer', 'manager', 'workOrders.product']);
        return view('projects.show', compact('project'));
    }

    public function updateStatus(Request $request, Project $project)
    {
        $data = $request->validate([
            'status' => ['required', 'in:draft,planned,in_progress,completed,cancelled'],
        ]);

        $old = ['status' => $project->status];
        if ($data['status'] === 'completed' && !$project->actual_end_date) {
            $data['actual_end_date'] = now()->toDateString();
        }

        $project->update($data);

        AuditLogger::log('update_status', 'project', $project->id, $old, [
            'status' => $data['status'],
        ]);

        return back()->with('success', 'Status proyek diperbarui.');
    }

    public function destroy(Project $project)
    {
        $old = [
            'code' => $project->code,
            'name' => $project->name,
            'status' => $project->status,
        ];
        $id = $project->id;
        $project->delete();

        AuditLogger::log('delete', 'project', $id, $old, null);

        return redirect()->route('projects.index')->with('success', 'Proyek dihapus.');
    }
}