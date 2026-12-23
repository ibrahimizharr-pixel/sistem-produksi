<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Task;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Notifier;
use Illuminate\Http\Request;

class ProjectPlanController extends Controller
{
    public function index(Project $project)
    {
        $milestones = Milestone::where('project_id', $project->id)
            ->orderBy('sort_order')
            ->orderBy('due_date')
            ->orderBy('id')
            ->get();

        $tasks = Task::with(['milestone', 'assignee'])
            ->where('project_id', $project->id)
            ->orderBy('due_date')
            ->orderByDesc('id')
            ->get();

        $members = ProjectMember::with('user.role')
            ->where('project_id', $project->id)
            ->orderBy('id')
            ->get();

        $users = User::with('role')->orderBy('name')->get();
        $viewMode = request('view', 'kanban') === 'list' ? 'list' : 'kanban';

        return view('projects.plan', compact('project', 'milestones', 'tasks', 'members', 'users', 'viewMode'));
    }

    // --- MILESTONES ---
    public function storeMilestone(Request $request, Project $project)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'due_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $milestone = Milestone::create([
            'project_id' => $project->id,
            'name' => $data['name'],
            'due_date' => $data['due_date'] ?? null,
            'status' => 'pending',
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        AuditLogger::log('create', 'milestone', $milestone->id, null, [
            'project_id' => $project->id,
            'name' => $milestone->name,
            'status' => $milestone->status,
        ]);

        return back()->with('success', 'Milestone ditambahkan.');
    }

    public function updateMilestoneStatus(Request $request, Project $project, Milestone $milestone)
    {
        abort_if($milestone->project_id !== $project->id, 404);

        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,achieved,missed'],
        ]);

        $oldStatus = $milestone->status;
        $milestone->update(['status' => $data['status']]);

        AuditLogger::log('update_status', 'milestone', $milestone->id, ['status' => $oldStatus], ['status' => $data['status']]);

        return back()->with('success', 'Status milestone diperbarui.');
    }

    public function destroyMilestone(Project $project, Milestone $milestone)
    {
        abort_if($milestone->project_id !== $project->id, 404);
        $old = ['project_id' => $milestone->project_id, 'name' => $milestone->name, 'status' => $milestone->status];
        $milestone->delete();

        AuditLogger::log('delete', 'milestone', $milestone->id, $old, null);

        return back()->with('success', 'Milestone dihapus.');
    }

    // --- TASKS ---
    public function storeTask(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'milestone_id' => ['nullable', 'exists:milestones,id'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $task = Task::create([
            'project_id' => $project->id,
            'milestone_id' => $data['milestone_id'] ?? null,
            'assignee_id' => $data['assignee_id'] ?? null,
            'created_by' => auth()->id(),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => 'todo',
            'priority' => $data['priority'],
            'start_date' => $data['start_date'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'estimated_hours' => $data['estimated_hours'] ?? null,
            'progress_pct' => 0,
        ]);

        if ($task->assignee_id && $task->assignee_id !== auth()->id()) {
            Notifier::send(
                (int) $task->assignee_id,
                'assignment',
                'Tugas Baru: ' . $task->title,
                'Anda ditugaskan pada proyek ' . ($project->name ?? ('#' . $project->id)) . ' (prioritas: ' . $task->priority . ').',
                route('projects.plan', $project, false)
            );
        }

        AuditLogger::log('create', 'task', $task->id, null, [
            'project_id' => $project->id,
            'title' => $task->title,
            'priority' => $task->priority,
            'assignee_id' => $task->assignee_id,
        ]);

        return back()->with('success', 'Tugas baru ditambahkan.');
    }

    public function updateTask(Request $request, Project $project, Task $task)
    {
        abort_if($task->project_id !== $project->id, 404);

        $data = $request->validate([
            'status' => ['required', 'in:todo,in_progress,in_review,done,blocked'],
            'progress_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'blocked_reason' => ['nullable', 'string'],
        ]);

        if ($data['status'] === 'blocked' && empty(trim($data['blocked_reason'] ?? ''))) {
            return back()->withErrors(['blocked_reason' => 'Alasan wajib diisi jika status tugas adalah Blocked.']);
        }

        $old = [
            'status' => $task->status,
            'progress_pct' => (float) $task->progress_pct,
            'blocked_reason' => $task->blocked_reason,
        ];

        $progress = $data['status'] === 'done'
            ? 100
            : ($data['progress_pct'] ?? $task->progress_pct);

        $newReason = $data['status'] === 'blocked' ? trim($data['blocked_reason']) : null;

        $task->update([
            'status' => $data['status'],
            'progress_pct' => $progress,
            'blocked_reason' => $newReason,
        ]);

        AuditLogger::log('update', 'task', $task->id, $old, [
            'status' => $data['status'],
            'progress_pct' => (float) $progress,
            'blocked_reason' => $newReason,
        ]);

        return back()->with('success', 'Status tugas diperbarui.');
    }

    public function destroyTask(Project $project, Task $task)
    {
        abort_if($task->project_id !== $project->id, 404);
        $old = ['project_id' => $task->project_id, 'title' => $task->title, 'status' => $task->status];
        $task->delete();

        AuditLogger::log('delete', 'task', $task->id, $old, null);

        return back()->with('success', 'Tugas dihapus.');
    }

    // --- PROJECT MEMBERS ---
    public function storeMember(Request $request, Project $project)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'project_role' => ['nullable', 'string', 'max:50'],
        ]);

        $member = ProjectMember::updateOrCreate(
            ['project_id' => $project->id, 'user_id' => $data['user_id']],
            ['project_role' => $data['project_role'] ?? 'Member']
        );

        AuditLogger::log('assign_member', 'project_member', $member->id, null, [
            'project_id' => $project->id,
            'user_id' => $member->user_id,
            'project_role' => $member->project_role,
        ]);

        return back()->with('success', 'Anggota tim ditambahkan ke proyek.');
    }

    public function destroyMember(Project $project, ProjectMember $member)
    {
        abort_if($member->project_id !== $project->id, 404);
        $old = ['project_id' => $member->project_id, 'user_id' => $member->user_id, 'project_role' => $member->project_role];
        $member->delete();

        AuditLogger::log('remove_member', 'project_member', $member->id, $old, null);

        return back()->with('success', 'Anggota tim dihapus.');
    }
}