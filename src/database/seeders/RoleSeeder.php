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
            'view categories', 'create categories', 'edit categories', 'delete categories',
            'view comments', 'create comments', 'edit comments', 'delete comments',
            'view users', 'create users', 'edit users', 'delete users',
            'view posts', 'create posts', 'edit posts', 'delete posts',
            'view contracts', 'create contracts', 'edit contracts', 'delete contracts',
            'manage roles', 'manage users',
            // Yeni Frontend Yetkileri
            'frontend view posts', 'frontend create posts',
            'frontend view comments', 'frontend create comments'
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
        
        $admin->givePermissionTo([
            'view categories', 'create categories', 'edit categories', 'delete categories',
            'view comments', 'create comments', 'edit comments', 'delete comments',
            'view posts', 'create posts', 'edit posts', 'delete posts',
            'view contracts', 'create contracts', 'edit contracts', 'delete contracts',
            'view users', 'manage users',
            // Backend yetkilisi doğal olarak frontendde de bunları yapabilsin
            'frontend view posts', 'frontend create posts',
            'frontend view comments', 'frontend create comments'
        ]);

        $editor->givePermissionTo([
            'view posts', 'create posts', 'edit posts', 'view comments', 'create comments',
            'frontend view posts', 'frontend create posts', 'frontend view comments', 'frontend create comments'
        ]);
        
        $user->givePermissionTo([
            'frontend view posts', 'frontend create posts', 'frontend view comments', 'frontend create comments'
        ]);
    }
}
