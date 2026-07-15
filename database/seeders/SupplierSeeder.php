<?php

namespace Database\Seeders;

use App\Models\Jantina;
use Illuminate\Database\Seeder;


class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::factory()
            ->count(250)
            ->lelaki()
            ->create();
    
        Supplier::factory()
            ->count(250)
            ->perempuan()
            ->create();
    }
    
}
