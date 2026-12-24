<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BulkDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $hash = Hash::make('1234');
        $roles = DB::table('roles')->pluck('id', 'name');

        // 1. Tambah User Ekstra (biar assignment & log bervariasi)
        $extraUsers = [
            ['name' => 'Budi Santoso', 'email' => 'operator2@sistemproduksi.local', 'role' => 'Operator', 'phone' => '081234567001'],
            ['name' => 'Dedi Kurniawan', 'email' => 'operator3@sistemproduksi.local', 'role' => 'Operator', 'phone' => '081234567002'],
            ['name' => 'Rina Wijaya', 'email' => 'supervisor2@sistemproduksi.local', 'role' => 'Supervisor', 'phone' => '081234567003'],
            ['name' => 'Siti Aminah', 'email' => 'qc2@sistemproduksi.local', 'role' => 'QC Inspector', 'phone' => '081234567004'],
            ['name' => 'Agus Pratama', 'email' => 'pm2@sistemproduksi.local', 'role' => 'Project Manager', 'phone' => '081234567005'],
            ['name' => 'PT Mitra Utama', 'email' => 'klien2@sistemproduksi.local', 'role' => 'Klien', 'phone' => '081234567006'],
        ];
        foreach ($extraUsers as $u) {
            if (!isset($roles[$u['role']])) continue;
            DB::table('users')->updateOrInsert(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'role_id' => $roles[$u['role']],
                    'password_hash' => $hash,
                    'phone' => $u['phone'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $usersByRole = function (string $roleName) use ($roles) {
            if (!isset($roles[$roleName])) return [];
            return DB::table('users')->where('role_id', $roles[$roleName])->pluck('id')->all();
        };

        $allUserIds = DB::table('users')->pluck('id')->all();
        $pmIds = $usersByRole('Project Manager') ?: $allUserIds;
        $ppicIds = $usersByRole('PPIC') ?: $allUserIds;
        $spvIds = $usersByRole('Supervisor') ?: $allUserIds;
        $oprIds = $usersByRole('Operator') ?: $allUserIds;
        $qcIds = $usersByRole('QC Inspector') ?: $allUserIds;
        $mgrIds = $usersByRole('Manajer') ?: $allUserIds;
        $klnIds = $usersByRole('Klien') ?: $allUserIds;

        // 2. Customers (10)
        $customers = [
            ['code' => 'CUST-D01', 'name' => 'PT Nusantara Manufaktur', 'contact_person' => 'Hendra Gunawan', 'email' => 'hendra@nusantara.co.id', 'phone' => '022-7001101', 'address' => 'Bandung'],
            ['code' => 'CUST-D02', 'name' => 'CV Karya Mandiri Jaya', 'contact_person' => 'Dewi Lestari', 'email' => 'dewi@karyamandiri.id', 'phone' => '021-8002202', 'address' => 'Bekasi'],
            ['code' => 'CUST-D03', 'name' => 'PT Sinar Abadi Teknik', 'contact_person' => 'Rudi Hartono', 'email' => 'rudi@sinarabadi.co.id', 'phone' => '031-5003303', 'address' => 'Surabaya'],
            ['code' => 'CUST-D04', 'name' => 'PT Global Otomasi', 'contact_person' => 'Maya Sari', 'email' => 'maya@globalotomasi.id', 'phone' => '021-5504404', 'address' => 'Tangerang'],
            ['code' => 'CUST-D05', 'name' => 'CV Prima Logam', 'contact_person' => 'Eko Prasetyo', 'email' => 'eko@primalogam.id', 'phone' => '024-6005505', 'address' => 'Semarang'],
            ['code' => 'CUST-D06', 'name' => 'PT Cipta Kreasi Furnitur', 'contact_person' => 'Lina Marlina', 'email' => 'lina@ciptakreasi.co.id', 'phone' => '0291-406606', 'address' => 'Jepara'],
            ['code' => 'CUST-D07', 'name' => 'PT Baja Perkasa', 'contact_person' => 'Taufik Hidayat', 'email' => 'taufik@bajaperkasa.id', 'phone' => '0254-307707', 'address' => 'Cilegon'],
            ['code' => 'CUST-D08', 'name' => 'CV Bintang Konveksi', 'contact_person' => 'Nadia Putri', 'email' => 'nadia@bintangkonveksi.id', 'phone' => '022-408808', 'address' => 'Cimahi'],
            ['code' => 'CUST-D09', 'name' => 'PT Indo Panel Listrik', 'contact_person' => 'Arif Rahman', 'email' => 'arif@indopanel.co.id', 'phone' => '021-609909', 'address' => 'Karawang'],
            ['code' => 'CUST-D10', 'name' => 'PT Harapan Baru Mesin', 'contact_person' => 'Yudi Setiawan', 'email' => 'yudi@harapanbaru.id', 'phone' => '0271-701010', 'address' => 'Surakarta'],
        ];
        $customerIds = [];
        foreach ($customers as $c) {
            DB::table('customers')->updateOrInsert(['code' => $c['code']], array_merge($c, ['created_at' => $now]));
            $customerIds[] = DB::table('customers')->where('code', $c['code'])->value('id');
        }

        // 3. Work Centers (6)
        $workCenters = [
            ['code' => 'WC-CUT', 'name' => 'Lini Pemotongan', 'type' => 'line', 'is_active' => true],
            ['code' => 'WC-WLD', 'name' => 'Lini Pengelasan', 'type' => 'line', 'is_active' => true],
            ['code' => 'WC-PNT', 'name' => 'Booth Pengecatan', 'type' => 'machine', 'is_active' => true],
            ['code' => 'WC-ASM', 'name' => 'Lini Perakitan', 'type' => 'line', 'is_active' => true],
            ['code' => 'WC-QC', 'name' => 'Area Inspeksi QC', 'type' => 'station', 'is_active' => true],
            ['code' => 'WC-PCK', 'name' => 'Area Packing & Kirim', 'type' => 'station', 'is_active' => true],
        ];
        $wcIds = [];
        foreach ($workCenters as $wc) {
            DB::table('work_centers')->updateOrInsert(['code' => $wc['code']], $wc);
            $wcIds[] = DB::table('work_centers')->where('code', $wc['code'])->value('id');
        }

        // 4. Production Stages (6)
        $stages = [
            ['name' => 'Potong & Persiapan', 'description' => 'Pemotongan bahan baku sesuai ukuran', 'default_duration_hours' => 4],
            ['name' => 'Pembentukan & Las', 'description' => 'Pembentukan dan penyambungan rangka', 'default_duration_hours' => 8],
            ['name' => 'Finishing & Cat', 'description' => 'Penghalusan permukaan dan pelapisan cat', 'default_duration_hours' => 6],
            ['name' => 'Perakitan Akhir', 'description' => 'Pemasangan komponen lengkap', 'default_duration_hours' => 5],
            ['name' => 'Inspeksi QC', 'description' => 'Uji kualitas dan dimensi akhir', 'default_duration_hours' => 2],
            ['name' => 'Packing & Kirim', 'description' => 'Pengemasan dan pelabelan produk', 'default_duration_hours' => 2],
        ];
        $stageIds = [];
        foreach ($stages as $s) {
            DB::table('production_stages')->updateOrInsert(['name' => $s['name']], $s);
            $stageIds[] = DB::table('production_stages')->where('name', $s['name'])->value('id');
        }

        // 5. Materials (12)
        $materials = [
            ['code' => 'MAT-001', 'name' => 'Plat Besi 2mm', 'unit' => 'lembar'],
            ['code' => 'MAT-002', 'name' => 'Pipa Hollow 40x40', 'unit' => 'batang'],
            ['code' => 'MAT-003', 'name' => 'Cat Powder Coating', 'unit' => 'kg'],
            ['code' => 'MAT-004', 'name' => 'Baut M8 Galvanis', 'unit' => 'pcs'],
            ['code' => 'MAT-005', 'name' => 'Kawat Las RD-260', 'unit' => 'kg'],
            ['code' => 'MAT-006', 'name' => 'Karet Seal Industri', 'unit' => 'meter'],
            ['code' => 'MAT-007', 'name' => 'Kaca Tempered 6mm', 'unit' => 'lembar'],
            ['code' => 'MAT-008', 'name' => 'Engsel Heavy Duty', 'unit' => 'pcs'],
            ['code' => 'MAT-009', 'name' => 'Karton Box Double Wall', 'unit' => 'pcs'],
            ['code' => 'MAT-010', 'name' => 'Busa Pelindung Packing', 'unit' => 'roll'],
            ['code' => 'MAT-011', 'name' => 'Kabel NYY 3x2.5', 'unit' => 'meter'],
            ['code' => 'MAT-012', 'name' => 'Aluminium Profile 2020', 'unit' => 'batang'],
        ];
        $materialIds = [];
        foreach ($materials as $m) {
            DB::table('materials')->updateOrInsert(['code' => $m['code']], $m);
            $materialIds[] = DB::table('materials')->where('code', $m['code'])->value('id');
        }

        // 6. Products (10) & Routings
        $products = [
            ['sku' => 'PRD-D01', 'name' => 'Rak Gudang Heavy Duty', 'unit' => 'unit', 'description' => 'Rak baja kapasitas 500kg per tingkat'],
            ['sku' => 'PRD-D02', 'name' => 'Meja Kerja Industri', 'unit' => 'unit', 'description' => 'Meja kerja rangka hollow + top plate'],
            ['sku' => 'PRD-D03', 'name' => 'Panel Box Listrik IP55', 'unit' => 'unit', 'description' => 'Box panel tahan debu dan cipratan'],
            ['sku' => 'PRD-D04', 'name' => 'Troli Barang Lipat', 'unit' => 'unit', 'description' => 'Troli dorong kapasitas 300kg'],
            ['sku' => 'PRD-D05', 'name' => 'Lemari Arsip Besi', 'unit' => 'unit', 'description' => 'Lemari 2 pintu dengan kunci sentral'],
            ['sku' => 'PRD-D06', 'name' => 'Conveyor Frame Modular', 'unit' => 'set', 'description' => 'Rangka konveyor 3 meter'],
            ['sku' => 'PRD-D07', 'name' => 'Housing Mesin CNC', 'unit' => 'set', 'description' => 'Enclosure pengaman mesin'],
            ['sku' => 'PRD-D08', 'name' => 'Palet Besi Galvanis', 'unit' => 'pcs', 'description' => 'Palet standar ekspor 120x100'],
            ['sku' => 'PRD-D09', 'name' => 'Partisi Ruang Pabrik', 'unit' => 'set', 'description' => 'Partisi baja dan kaca tempered'],
            ['sku' => 'PRD-D10', 'name' => 'Loker Karyawan 12 Pintu', 'unit' => 'unit', 'description' => 'Loker baja powder coating'],
        ];
        $productIds = [];
        $weights = [15, 25, 20, 20, 10, 10];
        foreach ($products as $p) {
            DB::table('products')->updateOrInsert(
                ['sku' => $p['sku']],
                array_merge($p, ['is_active' => true])
            );
            $pid = DB::table('products')->where('sku', $p['sku'])->value('id');
            $productIds[] = $pid;

            foreach ($stageIds as $idx => $sid) {
                DB::table('product_routings')->updateOrInsert(
                    ['product_id' => $pid, 'stage_id' => $sid],
                    ['sequence_no' => $idx + 1, 'weight_pct' => $weights[$idx]]
                );
            }
        }

        // 7. Projects (10), Members, Milestones (30), Tasks (50), Comments (20)
        $projectStatuses = ['in_progress', 'in_progress', 'completed', 'planned', 'in_progress', 'on_hold', 'completed', 'in_progress', 'draft', 'in_progress'];
        $priorities = ['low', 'medium', 'high', 'critical'];
        $taskStatuses = ['to_do', 'in_progress', 'in_review', 'done', 'blocked'];

        $projectIds = [];
        for ($i = 1; $i <= 10; $i++) {
            $code = sprintf('PRJ-2026-%03d', $i);
            $status = $projectStatuses[$i - 1];
            $progress = match ($status) {
                'completed' => 100,
                'in_progress' => rand(25, 85),
                'on_hold' => rand(15, 40),
                default => 0,
            };
            $start = now()->subDays(rand(10, 60))->toDateString();
            $target = $i <= 3 ? now()->subDays(rand(2, 10))->toDateString() : now()->addDays(rand(10, 45))->toDateString();

            DB::table('projects')->updateOrInsert(
                ['code' => $code],
                [
                    'customer_id' => $customerIds[($i - 1) % count($customerIds)],
                    'manager_id' => $pmIds[($i - 1) % count($pmIds)],
                    'name' => "Proyek Pengadaan {$products[$i - 1]['name']} Batch {$i}",
                    'description' => "Produksi dan pengiriman {$products[$i - 1]['name']} untuk kebutuhan operasional pelanggan.",
                    'status' => $status,
                    'priority' => $priorities[$i % count($priorities)],
                    'start_date' => $start,
                    'target_end_date' => $target,
                    'actual_end_date' => $status === 'completed' ? now()->subDays(rand(1, 5))->toDateString() : null,
                    'budget' => rand(40, 250) * 1000000,
                    'progress_pct' => $progress,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $prjId = DB::table('projects')->where('code', $code)->value('id');
            $projectIds[] = $prjId;

            // Project Members
            $members = [
                ['user_id' => $pmIds[0], 'project_role' => 'Project Manager'],
                ['user_id' => $ppicIds[0], 'project_role' => 'PPIC'],
                ['user_id' => $spvIds[0], 'project_role' => 'Supervisor'],
                ['user_id' => $klnIds[0], 'project_role' => 'Klien'],
            ];
            foreach ($members as $mb) {
                DB::table('project_members')->updateOrInsert(
                    ['project_id' => $prjId, 'user_id' => $mb['user_id']],
                    ['project_role' => $mb['project_role']]
                );
            }

            // Milestones (3 per project)
            $msNames = ['Desain & Persiapan Bahan', 'Produksi & Perakitan', 'QC & Pengiriman'];
            $msIds = [];
            foreach ($msNames as $mIdx => $mName) {
                $msStatus = $status === 'completed' ? 'completed' : ($mIdx === 0 ? 'completed' : ($mIdx === 1 ? 'in_progress' : 'pending'));
                DB::table('milestones')->updateOrInsert(
                    ['project_id' => $prjId, 'name' => $mName],
                    [
                        'due_date' => now()->addDays(($mIdx + 1) * 10)->toDateString(),
                        'status' => $msStatus,
                        'sort_order' => $mIdx + 1,
                    ]
                );
                $msIds[] = DB::table('milestones')->where('project_id', $prjId)->where('name', $mName)->value('id');
            }

            // Tasks (5 per project = 50 total)
            $taskTitles = [
                'Verifikasi gambar kerja & spesifikasi',
                'Pemesanan material & cek stok',
                'Penjadwalan lini & alokasi operator',
                'Monitoring output harian & kendala',
                'Finalisasi laporan & serah terima',
            ];
            foreach ($taskTitles as $tIdx => $tTitle) {
                $tStatus = $status === 'completed' ? 'done' : $taskStatuses[($i + $tIdx) % count($taskStatuses)];
                $existingTask = DB::table('tasks')->where('project_id', $prjId)->where('title', $tTitle)->first();
                if (!$existingTask) {
                    $taskId = DB::table('tasks')->insertGetId([
                        'project_id' => $prjId,
                        'milestone_id' => $msIds[$tIdx % count($msIds)],
                        'assignee_id' => $oprIds[($i + $tIdx) % count($oprIds)],
                        'created_by' => $pmIds[0],
                        'title' => $tTitle,
                        'description' => "Tugas {$tTitle} untuk proyek {$code}.",
                        'status' => $tStatus,
                        'priority' => $priorities[($i + $tIdx) % count($priorities)],
                        'start_date' => now()->subDays(rand(5, 20))->toDateString(),
                        'due_date' => now()->addDays(rand(-3, 20))->toDateString(),
                        'estimated_hours' => rand(4, 24),
                        'progress_pct' => $tStatus === 'done' ? 100 : ($tStatus === 'to_do' ? 0 : rand(20, 80)),
                        'blocked_reason' => $tStatus === 'blocked' ? 'Menunggu kedatangan material tambahan dari supplier' : null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    if ($tIdx < 2) {
                        DB::table('comments')->insert([
                            'task_id' => $taskId,
                            'user_id' => $spvIds[0],
                            'body' => 'Mohon update progres paling lambat sore ini sebelum pergantian shift.',
                            'created_at' => now()->subHours(rand(2, 48)),
                        ]);
                    }
                }
            }
        }

        // 8. Work Orders (20), WO Stages, BOM, Progress Logs, QC, Issues
        $woStatuses = ['draft', 'released', 'in_production', 'qc', 'completed', 'closed'];
        $defectTypes = ['Cat mengelupas', 'Dimensi meleset 2mm', 'Las kurang rapi', 'Baut kurang kencang', 'Goresan di permukaan'];
        $issueCategories = ['machine', 'material', 'quality', 'manpower', 'other'];
        $severities = ['low', 'medium', 'high', 'critical'];

        $woIds = [];
        for ($w = 1; $w <= 20; $w++) {
            $woNumber = sprintf('WO-2026-%04d', $w);
            $prjId = $projectIds[($w - 1) % count($projectIds)];
            $prdId = $productIds[($w - 1) % count($productIds)];
            $status = $woStatuses[$w % count($woStatuses)];
            $qtyTarget = rand(20, 100);
            $qtyCompleted = match ($status) {
                'completed', 'closed' => $qtyTarget,
                'qc' => $qtyTarget - rand(0, 5),
                'in_production' => rand((int)($qtyTarget * 0.2), (int)($qtyTarget * 0.8)),
                default => 0,
            };
            $qtyRejected = in_array($status, ['in_production', 'qc', 'completed', 'closed']) ? rand(0, 5) : 0;
            $progressPct = $qtyTarget > 0 ? round(($qtyCompleted / $qtyTarget) * 100, 1) : 0;
            $targetDate = ($w % 4 === 0 && !in_array($status, ['completed', 'closed']))
                ? now()->subDays(rand(2, 8))->toDateString()
                : now()->addDays(rand(3, 25))->toDateString();

            $woId = DB::table('work_orders')->where('wo_number', $woNumber)->value('id');
            if (!$woId) {
                $woId = DB::table('work_orders')->insertGetId([
                    'wo_number' => $woNumber,
                    'project_id' => $prjId,
                    'product_id' => $prdId,
                    'created_by' => $ppicIds[0],
                    'qty_target' => $qtyTarget,
                    'qty_completed' => $qtyCompleted,
                    'qty_rejected' => $qtyRejected,
                    'status' => $status,
                    'priority' => $priorities[$w % count($priorities)],
                    'start_date' => now()->subDays(rand(5, 25))->toDateString(),
                    'target_date' => $targetDate,
                    'actual_end_date' => in_array($status, ['completed', 'closed']) ? now()->subDays(rand(1, 3))->toDateString() : null,
                    'progress_pct' => $progressPct,
                    'notes' => "Batch produksi {$woNumber} - mohon jaga toleransi standar.",
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
            $woIds[] = $woId;

            // WO Stages (dari routing)
            $woStageIds = [];
            foreach ($stageIds as $sIdx => $sid) {
                $existingStage = DB::table('work_order_stages')->where('work_order_id', $woId)->where('stage_id', $sid)->value('id');
                if (!$existingStage) {
                    $stStatus = in_array($status, ['completed', 'closed']) ? 'completed' : ($status === 'draft' || $status === 'released' ? 'pending' : ($sIdx < 2 ? 'completed' : ($sIdx === 2 ? 'in_progress' : 'pending')));
                    $stDone = $stStatus === 'completed' ? $qtyTarget : ($stStatus === 'in_progress' ? $qtyCompleted : 0);
                    $existingStage = DB::table('work_order_stages')->insertGetId([
                        'work_order_id' => $woId,
                        'stage_id' => $sid,
                        'work_center_id' => $wcIds[$sIdx % count($wcIds)],
                        'sequence_no' => $sIdx + 1,
                        'weight_pct' => $weights[$sIdx],
                        'qty_target' => $qtyTarget,
                        'qty_completed' => $stDone,
                        'qty_rejected' => $stStatus === 'pending' ? 0 : rand(0, 2),
                        'status' => $stStatus,
                        'started_at' => $stStatus !== 'pending' ? now()->subDays(rand(1, 10)) : null,
                        'finished_at' => $stStatus === 'completed' ? now()->subDays(rand(0, 3)) : null,
                    ]);
                }
                $woStageIds[] = $existingStage;
            }

            // BOM Materials (3 per WO)
            for ($m = 0; $m < 3; $m++) {
                $matId = $materialIds[($w + $m) % count($materialIds)];
                $planned = rand(10, 80);
                DB::table('work_order_materials')->updateOrInsert(
                    ['work_order_id' => $woId, 'material_id' => $matId],
                    [
                        'qty_planned' => $planned,
                        'qty_used' => in_array($status, ['draft', 'released']) ? 0 : rand((int)($planned * 0.5), $planned),
                    ]
                );
            }

            // Progress Logs (2 per active/completed WO)
            if (!in_array($status, ['draft', 'released']) && DB::table('progress_logs')->where('wo_stage_id', $woStageIds[0])->count() === 0) {
                for ($l = 0; $l < 2; $l++) {
                    $oprId = $oprIds[($w + $l) % count($oprIds)];
                    DB::table('progress_logs')->insert([
                        'wo_stage_id' => $woStageIds[$l],
                        'user_id' => $oprId,
                        'validated_by' => $spvIds[$w % count($spvIds)],
                        'qty_completed' => rand(5, 25),
                        'qty_rejected' => rand(0, 2),
                        'shift' => ($l % 2 === 0) ? 'Pagi' : 'Siang',
                        'notes' => 'Input output shift berjalan lancar',
                        'logged_at' => now()->subDays(rand(0, 12)),
                        'validated_at' => now()->subDays(rand(0, 10)),
                    ]);
                }
            }

            // QC Inspections (1-2 per WO)
            if (DB::table('qc_inspections')->where('work_order_id', $woId)->count() === 0) {
                $sample = rand(10, 20);
                $res = ($w % 5 === 0) ? 'fail' : (($w % 3 === 0) ? 'rework' : 'pass');
                $failed = $res === 'pass' ? 0 : rand(1, 4);
                DB::table('qc_inspections')->insert([
                    'work_order_id' => $woId,
                    'wo_stage_id' => $woStageIds[4] ?? $woStageIds[0],
                    'inspector_id' => $qcIds[$w % count($qcIds)],
                    'sample_size' => $sample,
                    'qty_passed' => max(0, $sample - $failed),
                    'qty_failed' => $failed,
                    'result' => $res,
                    'defect_notes' => $res === 'pass' ? 'Seluruh sampel sesuai standar mutu.' : $defectTypes[$w % count($defectTypes)],
                    'inspected_at' => now()->subDays(rand(0, 14)),
                ]);
            }

            // Issues & Downtime (20 total)
            if (DB::table('issues')->where('work_order_id', $woId)->count() === 0) {
                $iStatus = ['open', 'in_progress', 'resolved', 'closed'][$w % 4];
                DB::table('issues')->insert([
                    'work_order_id' => $woId,
                    'work_center_id' => $wcIds[$w % count($wcIds)],
                    'reported_by' => $oprIds[$w % count($oprIds)],
                    'assigned_to' => $spvIds[$w % count($spvIds)],
                    'category' => $issueCategories[$w % count($issueCategories)],
                    'severity' => $severities[$w % count($severities)],
                    'status' => $iStatus,
                    'description' => "Kendala pada {$woNumber}: " . $defectTypes[$w % count($defectTypes)] . ' sehingga memerlukan penyesuaian lini.',
                    'downtime_minutes' => rand(10, 120),
                    'reported_at' => now()->subDays(rand(1, 15)),
                    'resolved_at' => in_array($iStatus, ['resolved', 'closed']) ? now()->subDays(rand(0, 5)) : null,
                ]);
            }
        }

        // 9. Notifications (20)
        if (DB::table('notifications')->count() < 20) {
            for ($n = 1; $n <= 20; $n++) {
                DB::table('notifications')->insert([
                    'user_id' => $allUserIds[$n % count($allUserIds)],
                    'type' => ['qc_fail', 'task_assigned', 'wo_overdue', 'issue_reported'][$n % 4],
                    'title' => ['Inspeksi QC Gagal', 'Tugas Baru Diberikan', 'Peringatan WO Terlambat', 'Kendala Baru Dilaporkan'][$n % 4] . " #{$n}",
                    'message' => "Mohon segera tindak lanjuti item produksi #{$n} sesuai wewenang role Anda.",
                    'link' => ['/qc', '/projects', '/work-orders', '/issues'][$n % 4],
                    'is_read' => ($n % 3 === 0),
                    'created_at' => now()->subHours($n * 3),
                ]);
            }
        }

        // 10. Audit Logs (25)
        if (DB::table('audit_logs')->count() < 25) {
            $actions = ['login', 'create', 'update', 'delete', 'export'];
            $entities = ['users', 'projects', 'work_orders', 'qc_inspections', 'issues'];
            for ($a = 1; $a <= 25; $a++) {
                DB::table('audit_logs')->insert([
                    'user_id' => $allUserIds[$a % count($allUserIds)],
                    'action' => $actions[$a % count($actions)],
                    'entity_type' => $entities[$a % count($entities)],
                    'entity_id' => $a,
                    'old_values' => json_encode(['status' => 'draft']),
                    'new_values' => json_encode(['status' => 'in_progress']),
                    'ip_address' => '127.0.0.1',
                    'created_at' => now()->subMinutes($a * 45),
                ]);
            }
        }
    }
}