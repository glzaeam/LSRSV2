<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['pending', 'paid', 'cancelled'] as $status) {
            DB::table('payment_statuses')->updateOrInsert(
                ['status_name' => $status],
                ['status_name' => $status]
            );
        }
    }
}
