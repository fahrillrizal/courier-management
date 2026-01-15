<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Courier;


class CourierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
            'email' => 'budiono@example.com',
            'level' => 3,
        ]);

        Courier::factory()->create([
            'name' => 'Ahmad Budi Santoso',
            'email' => 'ahmad@example.com',
            'level' => 2,
        ]);

        Courier::factory()->count(18)->create();
    }
}
