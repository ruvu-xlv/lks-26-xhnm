<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@superadmin.com',
                'password' => Hash::make('superadmin123'),
                'role_id' => 1,
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'password' => Hash::make('admin123'),
                'role_id' => 2,
            ],
            [
                'name' => 'Manager',
                'email' => 'manager@manager.com',
                'password' => Hash::make('manager123'),
                'role_id' => 3,
            ],
            [
                'name' => 'UMKM 1',
                'email' => 'umkm1@umkm.com',
                'password' => Hash::make('umkm123'),
                'role_id' => 4,
            ],
            [
                'name' => 'UMKM 2',
                'email' => 'umkm2@umkm.com',
                'password' => Hash::make('umkm123'),
                'role_id' => 4,
            ],
            [
                'name' => 'UMKM 3',
                'email' => 'umkm3@umkm.com',
                'password' => Hash::make('umkm123'),
                'role_id' => 4,
            ]
        ];

        foreach ($users as $value) {
            if ($create = User::create($value)) {
                $create->fresh();
            }
        }
    }
}
