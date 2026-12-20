<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Admin', 'permissions' => json_encode(['all' => true])],
            ['name' => 'Manajer', 'permissions' => json_encode(['dashboard' => ['view'], 'reports' => ['view', 'export']])],
            ['name' => 'Project Manager', 'permissions' => json_encode(['projects' => ['view', 'create', 'edit'], 'tasks' => ['view', 'create', 'edit']])],
            ['name' => 'PPIC', 'permissions' => json_encode(['work_orders' => ['view', 'create', 'edit', 'release'], 'master_data' => ['view', 'create', 'edit']])],
            ['name' => 'Supervisor', 'permissions' => json_encode(['progress_logs' => ['view', 'validate'], 'issues' => ['view', 'create', 'edit']])],
            ['name' => 'Operator', 'permissions' => json_encode(['progress_logs' => ['view', 'create'], 'issues' => ['create']])],
            ['name' => 'QC Inspector', 'permissions' => json_encode(['qc_inspections' => ['view', 'create', 'edit'], 'issues' => ['create']])],
            ['name' => 'Klien', 'permissions' => json_encode(['client_portal' => ['view']])],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role['name']],
                ['permissions' => $role['permissions']]
            );
        }

        $adminRoleId = DB::table('roles')->where('name', 'Admin')->value('id');

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@sistemproduksi.local'],
            [
                'role_id' => $adminRoleId,
                'name' => 'Administrator',
                'password_hash' => Hash::make('admin123'),
                'phone' => '081234567890',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
