<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventoryStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['available', 'rented', 'maintenance', 'retired', 'reserved', 'sold'] as $status) {
            DB::table('inventory_statuses')->updateOrInsert(
                ['status_name' => $status],
                ['status_name' => $status]
            );
        }
    }
}
