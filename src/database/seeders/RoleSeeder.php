<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Permissions oluştur
        $permissions = [
            'view posts',
            'create posts', 
            'edit posts',
            'delete posts',
            'view comments',
            'create comments',
            'edit comments',
            'delete comments',
            'manage users',
            'manage roles'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roller oluştur
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $user = Role::firstOrCreate(['name' => 'user']);

        // Yetkileri rollere ata
        $superAdmin->givePermissionTo(Permission::all());
        $admin->givePermissionTo(['view posts', 'create posts', 'edit posts', 'delete posts', 'view comments', 'edit comments', 'delete comments']);
        $editor->givePermissionTo(['view posts', 'create posts']); // Sadece görüntuleme ve ekleme
        $user->givePermissionTo(['view posts', 'create comments']);
    }
}
