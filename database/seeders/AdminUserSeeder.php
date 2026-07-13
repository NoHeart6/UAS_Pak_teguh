<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Mebel Maaff',
            'email' => 'admin@mebelmaaff.com',
            'password' => bcrypt('admin123'),
            'is_admin' => true,
        ]);

        $this->command->info('Admin user created: admin@mebelmaaff.com / admin123');
    }
}
