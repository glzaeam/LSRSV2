<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Active', 'Inactive'] as $status) {
            DB::table('customer_statuses')->updateOrInsert(
                ['status_name' => $status],
                ['status_name' => $status]
            );
        }
    }
}
