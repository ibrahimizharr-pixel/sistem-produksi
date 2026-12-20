<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductionStage;
use App\Models\ProductRouting;
use App\Models\Project;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderStage;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        // 1. Pelanggan
        $cust1 = Customer::firstOrCreate(
            ['code' => 'CUST-001'],
            [
                'name' => 'PT Nusantara Jaya Manufaktur',
                'contact_person' => 'Budi Santoso',
                'email' => 'budi@nusantarajaya.co.id',
                'phone' => '081234567890',
                'address' => 'Jl. Soekarno-Hatta No. 120, Bandung',
            ]
        );

        $cust2 = Customer::firstOrCreate(
            ['code' => 'CUST-002'],
            [
                'name' => 'CV Sinar Teknik Abadi',
                'contact_person' => 'Rina Kartika',
                'email' => 'rina@sinarteknik.co.id',
                'phone' => '082198765432',
                'address' => 'Kawasan Industri Jababeka, Bekasi',
            ]
        );

        // 2. Tahapan Produksi
        $cutting = ProductionStage::firstOrCreate(
            ['name' => 'Cutting'],
            ['description' => 'Pemotongan bahan plat/besi sesuai ukuran', 'default_duration_hours' => 4]
        );
        $welding = ProductionStage::firstOrCreate(
            ['name' => 'Welding'],
            ['description' => 'Pengelasan rangka dan komponen utama', 'default_duration_hours' => 8]
        );
        $painting = ProductionStage::firstOrCreate(
            ['name' => 'Painting'],
            ['description' => 'Pengecatan dasar dan finishing anti karat', 'default_duration_hours' => 6]
        );
        $assembly = ProductionStage::firstOrCreate(
            ['name' => 'Assembly'],
            ['description' => 'Perakitan akhir dan pengecekan fungsi', 'default_duration_hours' => 5]
        );

        // 3. Produk
        $prod1 = Product::firstOrCreate(
            ['sku' => 'PRD-RACK-01'],
            [
                'name' => 'Rangka Rak Gudang Heavy Duty',
                'unit' => 'unit',
                'description' => 'Rak baja kapasitas 2 ton per level',
                'is_active' => true,
            ]
        );

        $prod2 = Product::firstOrCreate(
            ['sku' => 'PRD-CONV-01'],
            [
                'name' => 'Frame Conveyor Mini 2 Meter',
                'unit' => 'set',
                'description' => 'Rangka konveyor stainless steel 2m',
                'is_active' => true,
            ]
        );

        // 4. Product Routing (Total Bobot 100%)
        $routingsProd1 = [
            ['stage_id' => $cutting->id, 'sequence_no' => 1, 'weight_pct' => 20],
            ['stage_id' => $welding->id, 'sequence_no' => 2, 'weight_pct' => 35],
            ['stage_id' => $painting->id, 'sequence_no' => 3, 'weight_pct' => 25],
            ['stage_id' => $assembly->id, 'sequence_no' => 4, 'weight_pct' => 20],
        ];
        foreach ($routingsProd1 as $r) {
            ProductRouting::firstOrCreate(
                ['product_id' => $prod1->id, 'sequence_no' => $r['sequence_no']],
                ['stage_id' => $r['stage_id'], 'weight_pct' => $r['weight_pct']]
            );
        }

        $routingsProd2 = [
            ['stage_id' => $cutting->id, 'sequence_no' => 1, 'weight_pct' => 30],
            ['stage_id' => $welding->id, 'sequence_no' => 2, 'weight_pct' => 40],
            ['stage_id' => $assembly->id, 'sequence_no' => 3, 'weight_pct' => 30],
        ];
        foreach ($routingsProd2 as $r) {
            ProductRouting::firstOrCreate(
                ['product_id' => $prod2->id, 'sequence_no' => $r['sequence_no']],
                ['stage_id' => $r['stage_id'], 'weight_pct' => $r['weight_pct']]
            );
        }

        // 5. Proyek
        $proj1 = Project::firstOrCreate(
            ['code' => 'PRJ-2026-001'],
            [
                'customer_id' => $cust1->id,
                'manager_id' => $admin?->id,
                'name' => 'Pengadaan Rak Gudang Cabang Bandung',
                'description' => 'Pembuatan 50 unit rak heavy duty untuk gudang baru',
                'status' => 'in_progress',
                'priority' => 'high',
                'start_date' => '2026-12-01',
                'target_end_date' => '2027-01-15',
                'budget' => 75000000,
                'progress_pct' => 55.00,
            ]
        );

        $proj2 = Project::firstOrCreate(
            ['code' => 'PRJ-2026-002'],
            [
                'customer_id' => $cust2->id,
                'manager_id' => $admin?->id,
                'name' => 'Instalasi Line Conveyor Packing',
                'description' => 'Fabrication frame conveyor untuk lini pengemasan',
                'status' => 'planned',
                'priority' => 'medium',
                'start_date' => '2026-12-20',
                'target_end_date' => '2027-02-01',
                'budget' => 42000000,
                'progress_pct' => 0,
            ]
        );

        // 6. Work Order 1 (Sudah ada progress 55% untuk demo)
        $wo1 = WorkOrder::firstOrCreate(
            ['wo_number' => 'WO-2026-001'],
            [
                'project_id' => $proj1->id,
                'product_id' => $prod1->id,
                'created_by' => $admin?->id,
                'qty_target' => 20,
                'qty_completed' => 0,
                'qty_rejected' => 0,
                'status' => 'in_production',
                'priority' => 'high',
                'start_date' => '2026-12-02',
                'target_date' => '2026-12-30',
                'progress_pct' => 55.00,
                'notes' => 'Prioritas pengiriman minggu pertama',
            ]
        );

        $wo1Stages = [
            ['stage_id' => $cutting->id, 'sequence_no' => 1, 'weight_pct' => 20, 'qty_target' => 20, 'qty_completed' => 20, 'qty_rejected' => 0, 'status' => 'completed'],
            ['stage_id' => $welding->id, 'sequence_no' => 2, 'weight_pct' => 35, 'qty_target' => 20, 'qty_completed' => 18, 'qty_rejected' => 2, 'status' => 'completed'],
            ['stage_id' => $painting->id, 'sequence_no' => 3, 'weight_pct' => 25, 'qty_target' => 20, 'qty_completed' => 0, 'qty_rejected' => 0, 'status' => 'pending'],
            ['stage_id' => $assembly->id, 'sequence_no' => 4, 'weight_pct' => 20, 'qty_target' => 20, 'qty_completed' => 0, 'qty_rejected' => 0, 'status' => 'pending'],
        ];
        foreach ($wo1Stages as $s) {
            WorkOrderStage::firstOrCreate(
                ['work_order_id' => $wo1->id, 'sequence_no' => $s['sequence_no']],
                $s
            );
        }

        // 7. Work Order 2 (Baru mulai 0%)
        $wo2 = WorkOrder::firstOrCreate(
            ['wo_number' => 'WO-2026-002'],
            [
                'project_id' => $proj2->id,
                'product_id' => $prod2->id,
                'created_by' => $admin?->id,
                'qty_target' => 10,
                'qty_completed' => 0,
                'qty_rejected' => 0,
                'status' => 'released',
                'priority' => 'medium',
                'start_date' => '2026-12-20',
                'target_date' => '2027-01-20',
                'progress_pct' => 0,
                'notes' => 'Menunggu bahan stainless dari gudang',
            ]
        );

        foreach ($routingsProd2 as $r) {
            WorkOrderStage::firstOrCreate(
                ['work_order_id' => $wo2->id, 'sequence_no' => $r['sequence_no']],
                [
                    'stage_id' => $r['stage_id'],
                    'weight_pct' => $r['weight_pct'],
                    'qty_target' => 10,
                    'qty_completed' => 0,
                    'qty_rejected' => 0,
                    'status' => 'pending',
                ]
            );
        }
    }
}