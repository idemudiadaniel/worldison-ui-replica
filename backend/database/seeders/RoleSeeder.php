<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['student', 'instructor', 'admin'] as $role) {
            \App\Models\Role::firstOrCreate(['name' => $role]);
        }
    }
}
