<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat roles
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Akses penuh ke seluruh sistem'
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Mengelola user dan melihat laporan'
            ],
            [
                'name' => 'Manager',
                'slug' => 'manager',
                'description' => 'Mengelola operasional dan approval pinjaman'
            ],
            [
                'name' => 'UMKM',
                'slug' => 'umkm',
                'description' => 'Peminjam dana UMKM'
            ],
        ];
        foreach ($roles as $role) {
            if ($create = Role::create($role)) {
                $create->fresh();
            }
        }
    }
}
