<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default roles
        $adminRole = Role::firstOrCreate(
            ['slug' => Role::ADMIN],
            [
                'name' => 'Admin',
                'description' => 'Team administrator with full access',
            ]
        );

        $memberRole = Role::firstOrCreate(
            ['slug' => Role::MEMBER],
            [
                'name' => 'Member',
                'description' => 'Regular team member',
            ]
        );

        $viewerRole = Role::firstOrCreate(
            ['slug' => Role::VIEWER],
            [
                'name' => 'Viewer',
                'description' => 'Read-only access',
            ]
        );

        // Create super admin user
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_super_admin' => true,
            ]
        );

        // Create regular test user
        $testUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_super_admin' => false,
            ]
        );

        // Create a demo team
        $team = Team::firstOrCreate(
            ['slug' => 'demo-team'],
            [
                'name' => 'Demo Team',
                'description' => 'A demo team for testing purposes',
            ]
        );

        // Attach test user to team with admin role
        if (! $testUser->teams()->where('team_id', $team->id)->exists()) {
            $testUser->teams()->attach($team, ['role_id' => $adminRole->id]);
        }

        // Output credentials
        $this->command->info('');
        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('');
        $this->command->info('👤 Super Admin Panel (/super-admin):');
        $this->command->info('   📧 Email: superadmin@example.com');
        $this->command->info('   🔑 Password: password');
        $this->command->info('');
        $this->command->info('👥 Admin Panel (/admin):');
        $this->command->info('   📧 Email: test@example.com');
        $this->command->info('   🔑 Password: password');
        $this->command->info('   🏢 Team: Demo Team');
        $this->command->info('');
    }
}
