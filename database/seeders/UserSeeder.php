<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Extra customer accounts for testing
        $customers = [
            ['name' => 'Budi Santoso', 'email' => 'budi@test.com'],
            ['name' => 'Siti Rahayu', 'email' => 'siti@test.com'],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad@test.com'],
        ];

        foreach ($customers as $c) {
            User::firstOrCreate(
                ['email' => $c['email']],
                [
                    'name'     => $c['name'],
                    'password' => bcrypt('password'),
                    'role'     => 'customer',
                ]
            );
        }
    }
}
