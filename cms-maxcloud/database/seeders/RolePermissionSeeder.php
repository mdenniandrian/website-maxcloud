<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions (only if they don't exist)
        $permissions = [
            // User Management
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',
            
            // Role Management
            'role.view',
            'role.create',
            'role.edit',
            'role.delete',
            
            // Permission Management
            'permission.view',
            'permission.create',
            'permission.edit',
            'permission.delete',
            
            // Content Management
            'post.view',
            'post.create',
            'post.edit',
            'post.delete',
            'post.publish',
            
            // Homepage Management
            'homepage.view',
            'homepage.edit',
            
            // Package Management
            'package.view',
            'package.create',
            'package.edit',
            'package.delete',
            
            // Testimonial Management
            'testimonial.view',
            'testimonial.create',
            'testimonial.edit',
            'testimonial.delete',
            
            // FAQ Management
            'faq.view',
            'faq.create',
            'faq.edit',
            'faq.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles (only if they don't exist)
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $viewer = Role::firstOrCreate(['name' => 'viewer']);

        // Assign permissions to roles
        $superAdmin->syncPermissions(Permission::all());
        
        $admin->syncPermissions([
            'user.view',
            'user.create',
            'user.edit',
            'post.view',
            'post.create',
            'post.edit',
            'post.publish',
            'homepage.view',
            'homepage.edit',
            'package.view',
            'package.create',
            'package.edit',
            'testimonial.view',
            'testimonial.create',
            'testimonial.edit',
            'faq.view',
            'faq.create',
            'faq.edit',
        ]);
        
        $editor->syncPermissions([
            'post.view',
            'post.create',
            'post.edit',
            'testimonial.view',
            'testimonial.create',
            'testimonial.edit',
            'faq.view',
            'faq.create',
            'faq.edit',
        ]);
        
        $viewer->syncPermissions([
            'post.view',
            'testimonial.view',
            'faq.view',
        ]);

        // Create super admin user (only if doesn't exist)
        if (!User::where('email', 'superadmin@maxcloud.id')->exists()) {
            $superAdminUser = User::create([
                'name' => 'Super Admin',
                'email' => 'superadmin@maxcloud.id',
                'password' => bcrypt('password'),
            ]);
            $superAdminUser->assignRole('super-admin');
        }

        // Create admin user (only if doesn't exist)
        if (!User::where('email', 'admin@maxcloud.id')->exists()) {
            $adminUser = User::create([
                'name' => 'Admin',
                'email' => 'admin@maxcloud.id',
                'password' => bcrypt('password'),
            ]);
            $adminUser->assignRole('admin');
        }
    }
}
