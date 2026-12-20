<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionStageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QcInspectionController;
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
        $stats = [
            'projects' => DB::table('projects')->whereNull('deleted_at')->count(),
            'work_orders' => DB::table('work_orders')->whereNull('deleted_at')->count(),
            'customers' => DB::table('customers')->count(),
            'users' => DB::table('users')->count(),
            'qc_total' => DB::table('qc_inspections')->count(),
            'qc_pass' => DB::table('qc_inspections')->where('result', 'pass')->count(),
        ];

        $recentProjects = Project::orderByDesc('id')->take(5)->get();
        $recentWorkOrders = WorkOrder::with('product')->orderByDesc('id')->take(5)->get();

        return view('dashboard', compact('stats', 'recentProjects', 'recentWorkOrders'));
    })->name('dashboard');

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
    });
    Route::middleware('role:Project Manager,PPIC')->group(function () {
        Route::resource('projects', ProjectController::class)->only(['store', 'destroy']);
        Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.status');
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