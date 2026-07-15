<?php

namespace Database\Seeders;

use App\Models\Jantina;
use Illuminate\Database\Seeder;

class JantinaSeeder extends Seeder
{
    public function run(): void
    {
        Jantina::updateOrCreate([
            'name' => 'Lelaki',
        ]);

        Jantina::updateOrCreate([
            'name' => 'Perempuan',
        ]);
    }
}
