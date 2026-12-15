<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activeStatusId = CustomerStatus::whereRaw('LOWER(status_name) = ?', ['active'])->value('status_id');
        $inactiveStatusId = CustomerStatus::whereRaw('LOWER(status_name) = ?', ['inactive'])->value('status_id');
        $defaultUserId = DB::table('users')->where('email', 'admin@admin.com')->value('user_id')
            ?? DB::table('users')->value('user_id');

        $customers = [
            [
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'email' => 'maria.santos@example.com',
                'contact_number' => '09171234567',
                'address' => '34 Sampaguita St, Quezon City',
                'measurement' => ['bust' => 34, 'waist' => 27, 'hips' => 36, 'height_cm' => 162],
                'status_id' => $activeStatusId,
            ],

            [
                'first_name' => 'Rho',
                'last_name' => 'Alphonce',
                'email' => 'r.alphonce@example.com',
                'contact_number' => '09171234567',
                'address' => '34 Sampaguita St, Quezon City',
                'measurement' => ['bust' => 34, 'waist' => 27, 'hips' => 36, 'height_cm' => 162],
                'status_id' => $activeStatusId,
            ],
            [
                'first_name' => 'Ava',
                'last_name' => 'Reyes',
                'email' => 'demo-customer-1@example.test',
                'contact_number' => '09000000001',
                'address' => 'Demo address 1, Quezon City',
                'measurement' => ['bust' => 34, 'waist' => 26, 'hips' => 36, 'height_cm' => 160],
                'status_id' => $activeStatusId,
            ],
            [
                'first_name' => 'Noah',
                'last_name' => 'Garcia',
                'email' => 'demo-customer-2@example.test',
                'contact_number' => '09000000002',
                'address' => 'Demo address 2, Quezon City',
                'measurement' => ['bust' => 38, 'waist' => 32, 'hips' => 39, 'height_cm' => 175],
                'status_id' => $activeStatusId,
            ],
            [
                'first_name' => 'Mia',
                'last_name' => 'Lim',
                'email' => 'demo-customer-3@example.test',
                'contact_number' => '09000000003',
                'address' => 'Demo address 3, Quezon City',
                'measurement' => ['bust' => 32, 'waist' => 25, 'hips' => 35, 'height_cm' => 158],
                'status_id' => $activeStatusId,
            ],
            [
                'first_name' => 'Ethan',
                'last_name' => 'Cruz',
                'email' => 'demo-customer-4@example.test',
                'contact_number' => '09000000004',
                'address' => 'Demo address 4, Quezon City',
                'measurement' => ['bust' => 40, 'waist' => 34, 'hips' => 41, 'height_cm' => 180],
                'status_id' => $activeStatusId,
            ],
            [
                'first_name' => 'Sofia',
                'last_name' => 'Tan',
                'email' => 'demo-customer-5@example.test',
                'contact_number' => '09000000005',
                'address' => 'Demo address 5, Quezon City',
                'measurement' => ['bust' => 35, 'waist' => 27, 'hips' => 37, 'height_cm' => 164],
                'status_id' => $inactiveStatusId,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['email' => $customer['email']],
                array_merge($customer, ['updated_by' => $defaultUserId])
            );
        }
    }
}
