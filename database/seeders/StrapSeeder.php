<?php

namespace Database\Seeders;

use App\Models\strap;
use App\Models\supplier;
use Illuminate\Database\Seeder;

class StrapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = supplier::all();
        strap::factory(60)->recycle($suppliers)->create();
    }
}
