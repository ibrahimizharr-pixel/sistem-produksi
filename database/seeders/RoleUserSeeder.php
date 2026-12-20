<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = DB::table('roles')->pluck('id', 'name');
        $hash = Hash::make('1234');

        $accounts = [
            ['name' => 'Manajer Produksi', 'email' => 'manajer@sistemproduksi.local', 'role' => 'Manajer'],
            ['name' => 'Project Manager', 'email' => 'pm@sistemproduksi.local', 'role' => 'Project Manager'],
            ['name' => 'Staf PPIC', 'email' => 'ppic@sistemproduksi.local', 'role' => 'PPIC'],
            ['name' => 'Supervisor Line', 'email' => 'supervisor@sistemproduksi.local', 'role' => 'Supervisor'],
            ['name' => 'Operator Produksi', 'email' => 'operator@sistemproduksi.local', 'role' => 'Operator'],
            ['name' => 'QC Inspector', 'email' => 'qc@sistemproduksi.local', 'role' => 'QC Inspector'],
            ['name' => 'Akun Klien', 'email' => 'klien@sistemproduksi.local', 'role' => 'Klien'],
        ];

        foreach ($accounts as $acc) {
            if (!isset($roles[$acc['role']])) {
                continue;
            }

            DB::table('users')->updateOrInsert(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'password_hash' => $hash,
                    'role_id' => $roles[$acc['role']],
                    'is_active' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // Sekalian reset password Admin jadi 1234
        DB::table('users')->update([
            'password_hash' => $hash,
            'updated_at' => now(),
        ]);
    }
}