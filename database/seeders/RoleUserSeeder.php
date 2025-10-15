<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Администратор',
                'description' => 'Это роль администратора, который может редактировать информацию на сайте, добавлять и верифицировать партнёров и коворкинги и т.п;',
                'key' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Вставка данных в базу данных
        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
