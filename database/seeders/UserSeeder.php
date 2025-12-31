<?php
namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure roles exist (RoleSeeder should have run before this)
        $roles = Role::whereIn('name', ['admin', 'customer', 'vendor', 'instructor'])->get()->keyBy('name');
 
        // Use same password for all seeded users (hashed once)
        $password       = 'password';
        $hashedPassword = Hash::make($password);
        $verifiedAt     = now();
 
        // Create 1 admin
        $adminRole = $roles->get('admin');
        $adminUser = User::updateOrCreate(
            ['email' => 'wrappernetwork@gmail.com'],
            [
                'name'              => 'Administrator',
                'email'             => 'wrappernetwork@gmail.com',
                'password'          => $hashedPassword,
                'role_id'           => $adminRole ? $adminRole->id : null,
                'email_verified_at' => $verifiedAt,
            ]
        );
        if ($adminRole && $adminUser) {
            $adminUser->assignRole($adminRole);
        }
 
        // Create 100 customers with unique emails
        $customerRole = $roles->get('customer');
        for ($i = 1; $i <= 100; $i++) {
            $email = "customer{$i}@example.com";
            $customerUser = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => "Customer User {$i}",
                    'email'             => $email,
                    'password'          => $hashedPassword,
                    'role_id'           => $customerRole ? $customerRole->id : null,
                    'email_verified_at' => $verifiedAt,
                ]
            );
            if ($customerRole && $customerUser) {
                $customerUser->assignRole($customerRole);
            }
        }
 
        // Create 10 vendors with unique emails
        $vendorRole = $roles->get('vendor');
        for ($i = 1; $i <= 10; $i++) {
            $email = "vendor{$i}@example.com";
            $vendorUser = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => "Vendor User {$i}",
                    'email'             => $email,
                    'password'          => $hashedPassword,
                    'role_id'           => $vendorRole ? $vendorRole->id : null,
                    'email_verified_at' => $verifiedAt,
                ]
            );
            if ($vendorRole && $vendorUser) {
                $vendorUser->assignRole($vendorRole);
            }
        }
 
        // Create 10 instructors with unique emails
        $instructorRole = $roles->get('instructor');
        for ($i = 1; $i <= 10; $i++) {
            $email = "instructor{$i}@example.com";
            $instructorUser = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => "Instructor User {$i}",
                    'email'             => $email,
                    'password'          => $hashedPassword,
                    'role_id'           => $instructorRole ? $instructorRole->id : null,
                    'email_verified_at' => $verifiedAt,
                ]
            );
            if ($instructorRole && $instructorUser) {
                $instructorUser->assignRole($instructorRole);
            }
        }
    }
}
