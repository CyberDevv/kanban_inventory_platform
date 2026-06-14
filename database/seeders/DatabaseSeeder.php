<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            RolesPermissionsSeeder::class,
        ]);

        // Super admin user
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'ibrahim@gmail.com',
            // 'password'=> bcrypt('...'),
        ]);

        $superAdmin->assignRole('Super Admin');
    }
}
