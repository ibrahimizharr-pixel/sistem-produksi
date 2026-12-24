<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionStageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectPlanController;
use App\Http\Controllers\QcInspectionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkOrderController;
use App\Models\Project;
use App\Models\WorkOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $today = now()->toDateString();

        $woOverdueCount = DB::table('work_orders')
            ->whereNull('deleted_at')
            ->whereNotIn('status', ['completed', 'closed', 'cancelled'])
            ->whereNotNull('target_date')
            ->where('target_date', '<', $today)
            ->count();

        $woQty = DB::table('work_orders')
            ->whereNull('deleted_at')
            ->selectRaw('COALESCE(SUM(qty_completed), 0) as completed, COALESCE(SUM(qty_rejected), 0) as rejected')
            ->first();

        $totalOut = (int) $woQty->completed + (int) $woQty->rejected;
        $rejectRate = $totalOut > 0 ? round(((int) $woQty->rejected / $totalOut) * 100, 1) : 0;

        $stats = [
            'projects' => DB::table('projects')->whereNull('deleted_at')->count(),
            'work_orders' => DB::table('work_orders')->whereNull('deleted_at')->count(),
            'wo_overdue' => $woOverdueCount,
            'reject_rate' => $rejectRate,
            'customers' => DB::table('customers')->count(),
            'users' => DB::table('users')->count(),
            'qc_total' => DB::table('qc_inspections')->count(),
            'qc_pass' => DB::table('qc_inspections')->where('result', 'pass')->count(),
        ];

        $recentProjects = Project::orderByDesc('id')->take(5)->get();
        $recentWorkOrders = WorkOrder::with('product')->orderByDesc('id')->take(5)->get();

        return view('dashboard', compact('stats', 'recentProjects', 'recentWorkOrders'));
    })->name('dashboard');

    // Laporan & Export (Admin, Manajer, PM, PPIC)
    Route::middleware('role:Manajer,Project Manager,PPIC')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/{type}', [ReportController::class, 'exportCsv'])->name('reports.export');
        Route::get('/reports/export-excel/{type}', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
        Route::get('/reports/export-pdf/{type}', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    });

    // Lampiran File (semua role)
    Route::resource('attachments', AttachmentController::class)->only(['index', 'store', 'destroy']);

    // Notifikasi In-App (semua role)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Manajemen User (Khusus Admin)
    Route::middleware('role:Admin')->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    // Master Data (Admin, Manajer, PPIC)
    Route::middleware('role:Manajer,PPIC')->group(function () {
        Route::resource('customers', CustomerController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('stages', ProductionStageController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('materials', MaterialController::class)->only(['index', 'store', 'destroy']);
        Route::resource('products', ProductController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
        Route::post('/products/{product}/routings', [ProductController::class, 'storeRouting'])->name('products.routings.store');
        Route::delete('/products/{product}/routings/{routing}', [ProductController::class, 'destroyRouting'])->name('products.routings.destroy');
    });

    // Proyek (Admin, Manajer, Project Manager, PPIC, Klien)
    Route::middleware('role:Manajer,Project Manager,PPIC,Klien')->group(function () {
        Route::resource('projects', ProjectController::class)->only(['index', 'show']);
        Route::get('/projects/{project}/plan', [ProjectPlanController::class, 'index'])->name('projects.plan');
    });
    Route::middleware('role:Project Manager,PPIC')->group(function () {
        Route::resource('projects', ProjectController::class)->only(['store', 'destroy']);
        Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.status');

        Route::post('/projects/{project}/milestones', [ProjectPlanController::class, 'storeMilestone'])->name('projects.milestones.store');
        Route::patch('/projects/{project}/milestones/{milestone}/status', [ProjectPlanController::class, 'updateMilestoneStatus'])->name('projects.milestones.status');
        Route::delete('/projects/{project}/milestones/{milestone}', [ProjectPlanController::class, 'destroyMilestone'])->name('projects.milestones.destroy');

        Route::post('/projects/{project}/tasks', [ProjectPlanController::class, 'storeTask'])->name('projects.tasks.store');
        Route::patch('/projects/{project}/tasks/{task}', [ProjectPlanController::class, 'updateTask'])->name('projects.tasks.update');
        Route::delete('/projects/{project}/tasks/{task}', [ProjectPlanController::class, 'destroyTask'])->name('projects.tasks.destroy');

        Route::post('/projects/{project}/members', [ProjectPlanController::class, 'storeMember'])->name('projects.members.store');
        Route::delete('/projects/{project}/members/{member}', [ProjectPlanController::class, 'destroyMember'])->name('projects.members.destroy');
    });

    // Work Order (Admin, Manajer, Project Manager, PPIC, Supervisor, Operator, QC Inspector)
    Route::middleware('role:Manajer,Project Manager,PPIC,Supervisor,Operator,QC Inspector')->group(function () {
        Route::resource('work-orders', WorkOrderController::class)->only(['index', 'show']);
    });
    Route::middleware('role:PPIC')->group(function () {
        Route::resource('work-orders', WorkOrderController::class)->only(['store', 'destroy']);
        Route::patch('/work-orders/{workOrder}/status', [WorkOrderController::class, 'updateStatus'])->name('work-orders.status');
        Route::post('/work-orders/{workOrder}/materials', [WorkOrderController::class, 'storeMaterial'])->name('work-orders.materials.store');
        Route::patch('/work-orders/{workOrder}/materials/{bom}', [WorkOrderController::class, 'updateMaterial'])->name('work-orders.materials.update');
        Route::delete('/work-orders/{workOrder}/materials/{bom}', [WorkOrderController::class, 'destroyMaterial'])->name('work-orders.materials.destroy');
    });
    Route::middleware('role:PPIC,Supervisor,Operator')->group(function () {
        Route::get('/operator', [OperatorController::class, 'index'])->name('operator.index');
        Route::patch('/work-orders/{workOrder}/stages/{stage}', [WorkOrderController::class, 'updateStage'])->name('work-orders.stages.update');
    });

    // QC Inspection (Admin, Manajer, Supervisor, QC Inspector)
    Route::middleware('role:Manajer,Supervisor,QC Inspector')->group(function () {
        Route::resource('qc', QcInspectionController::class)->only(['index']);
    });
    Route::middleware('role:QC Inspector')->group(function () {
        Route::resource('qc', QcInspectionController::class)->only(['store', 'destroy']);
    });

    // Kendala Produksi / Issues (Admin, Manajer, PPIC, Supervisor, Operator, QC Inspector)
    Route::middleware('role:Manajer,PPIC,Supervisor,Operator,QC Inspector')->group(function () {
        Route::resource('issues', IssueController::class)->only(['index', 'store']);
    });
    Route::middleware('role:Supervisor,PPIC')->group(function () {
        Route::patch('/issues/{issue}/status', [IssueController::class, 'updateStatus'])->name('issues.status');
        Route::resource('issues', IssueController::class)->only(['destroy']);
    });
});