<?php

namespace Database\Seeders;

use App\Models\Issue;
use App\Models\Material;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderMaterial;
use Illuminate\Database\Seeder;

class ExtraDummySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $wo1 = WorkOrder::where('wo_number', 'WO-2026-001')->first();
        $wo2 = WorkOrder::where('wo_number', 'WO-2026-002')->first();

        // 1. Master Material
        $plat = Material::firstOrCreate(
            ['code' => 'MAT-PLT-02'],
            ['name' => 'Plat Besi 2mm', 'unit' => 'lembar']
        );
        $hollow = Material::firstOrCreate(
            ['code' => 'MAT-HLW-40'],
            ['name' => 'Pipa Hollow 40x40', 'unit' => 'batang']
        );
        $cat = Material::firstOrCreate(
            ['code' => 'MAT-CAT-EP'],
            ['name' => 'Cat Epoxy Abu-Abu', 'unit' => 'kaleng']
        );
        $baut = Material::firstOrCreate(
            ['code' => 'MAT-BAU-M8'],
            ['name' => 'Baut & Mur M8', 'unit' => 'pcs']
        );

        // 2. BOM Work Order 1
        if ($wo1) {
            WorkOrderMaterial::updateOrCreate(
                ['work_order_id' => $wo1->id, 'material_id' => $plat->id],
                ['qty_planned' => 25, 'qty_used' => 20]
            );
            WorkOrderMaterial::updateOrCreate(
                ['work_order_id' => $wo1->id, 'material_id' => $hollow->id],
                ['qty_planned' => 40, 'qty_used' => 38]
            );
            WorkOrderMaterial::updateOrCreate(
                ['work_order_id' => $wo1->id, 'material_id' => $cat->id],
                ['qty_planned' => 6, 'qty_used' => 2]
            );

            // 3. Dummy Kendala (Issues)
            if ($admin) {
                Issue::firstOrCreate(
                    ['work_order_id' => $wo1->id, 'description' => 'Mesin las MIG wire feeder sempat macet'],
                    [
                        'reported_by' => $admin->id,
                        'assigned_to' => $admin->id,
                        'category' => 'machine',
                        'severity' => 'high',
                        'status' => 'in_progress',
                        'downtime_minutes' => 45,
                        'reported_at' => now()->subHours(5),
                    ]
                );
            }
        }

        // BOM Work Order 2
        if ($wo2) {
            WorkOrderMaterial::updateOrCreate(
                ['work_order_id' => $wo2->id, 'material_id' => $baut->id],
                ['qty_planned' => 120, 'qty_used' => 0]
            );
            if ($admin) {
                Issue::firstOrCreate(
                    ['work_order_id' => $wo2->id, 'description' => 'Stok baut M8 di gudang tinggal 50 pcs, menunggu PO'],
                    [
                        'reported_by' => $admin->id,
                        'assigned_to' => $admin->id,
                        'category' => 'material',
                        'severity' => 'medium',
                        'status' => 'open',
                        'downtime_minutes' => 0,
                        'reported_at' => now()->subHours(2),
                    ]
                );
            }
        }
    }
}