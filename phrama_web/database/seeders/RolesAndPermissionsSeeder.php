<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // مسح الكاش الخاص بالصلاحيات لتجنب أي تعارض
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. إنشاء صلاحيات الصيدليات
        Permission::firstOrCreate(['name' => 'view pharmacies']);
        Permission::firstOrCreate(['name' => 'add pharmacies']);
        Permission::firstOrCreate(['name' => 'edit pharmacies']);
        Permission::firstOrCreate(['name' => 'delete pharmacies']);
        Permission::firstOrCreate(['name' => 'import pharmacies']);

        // 2. إنشاء صلاحيات المخالفات (مستقلة)
        Permission::firstOrCreate(['name' => 'view violations']);
        Permission::firstOrCreate(['name' => 'add violations']);
        Permission::firstOrCreate(['name' => 'update violations']);
        Permission::firstOrCreate(['name' => 'cancel violations']);

        // 3. الأدوار
        $pharmacistRole = Role::firstOrCreate(['name' => 'pharmacist']);
        $pharmacistRole->syncPermissions([
            'view pharmacies',
            'add pharmacies',
            'edit pharmacies',
            'view violations',
            'add violations',
        ]);

        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdminRole->syncPermissions(Permission::all());

        // 4. إنشاء مستخدم الأدمن الافتراضي وربطه بالدور
        $admin = \App\Models\User::firstOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'مدير النظام',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('super-admin');
    }
}