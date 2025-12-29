<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User management
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Course management
            'view courses',
            'create courses',
            'edit courses',
            'delete courses',
            'publish courses',

            // Lesson management
            'view lessons',
            'create lessons',
            'edit lessons',
            'delete lessons',

            // Enrollment management
            'view enrollments',
            'manage enrollments',

            // Payment management
            'view payments',
            'manage payments',

            // Dashboard access
            'view admin dashboard',
            'view instructor dashboard',
            'view student dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions

        // SuperAdmin - Full access
        $superAdmin = Role::create(['name' => 'SuperAdmin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin - Manage users, courses, payments
        $admin = Role::create(['name' => 'Admin']);
        $admin->givePermissionTo([
            'view users',
            'create users',
            'edit users',
            'delete users',
            'view courses',
            'create courses',
            'edit courses',
            'delete courses',
            'publish courses',
            'view lessons',
            'create lessons',
            'edit lessons',
            'delete lessons',
            'view enrollments',
            'manage enrollments',
            'view payments',
            'manage payments',
            'view admin dashboard',
        ]);

        // Instructor - Manage own courses
        $instructor = Role::create(['name' => 'Instructor']);
        $instructor->givePermissionTo([
            'view courses',
            'create courses',
            'edit courses',
            'view lessons',
            'create lessons',
            'edit lessons',
            'delete lessons',
            'view instructor dashboard',
        ]);

        // Student - View enrolled courses
        $student = Role::create(['name' => 'Student']);
        $student->givePermissionTo([
            'view courses',
            'view lessons',
            'view student dashboard',
        ]);

        // Create default SuperAdmin user
        $superAdminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@lms.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $superAdminUser->assignRole('SuperAdmin');

        // Create default Admin user
        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@lms.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $adminUser->assignRole('Admin');

        // Create default Instructor user
        $instructorUser = User::create([
            'name' => 'John Instructor',
            'email' => 'instructor@lms.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $instructorUser->assignRole('Instructor');

        // Create default Student user
        $studentUser = User::create([
            'name' => 'Jane Student',
            'email' => 'student@lms.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $studentUser->assignRole('Student');
    }
}
