<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class RoleAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Buat Roles (Menggunakan firstOrCreate agar tidak error jika sudah ada)
        $roleAdmin     = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $roleManager   = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $roleCashier   = Role::firstOrCreate(['name' => 'cashier', 'guard_name' => 'web']);
        $roleWarehouse = Role::firstOrCreate(['name' => 'warehouse', 'guard_name' => 'web']);

        // 2. Buat Akun Super Admin Pertama
        $admin = User::create([
            'name' => 'Owner System',
            'email' => 'admin@toko.com',
            'password' => Hash::make('password123'), // Jangan lupa ganti saat production
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        // 3. Berikan role admin ke user tersebut
        // assignRole sudah aman digunakan berkali-kali (tidak akan menduplikasi assignment)
        $admin->assignRole($roleAdmin);
    }
}