<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RentalStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['pending', 'rented', 'returned', 'overdue'] as $status) {
            DB::table('rental_statuses')->updateOrInsert(
                ['status_name' => $status],
                ['status_name' => $status]
            );
        }
    }
}
