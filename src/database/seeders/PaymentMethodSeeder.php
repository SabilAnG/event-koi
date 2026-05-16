<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Midtrans Snap', 'code' => 'midtrans_snap', 'provider' => 'midtrans', 'type' => 'online', 'sort_order' => 1],
            ['name' => 'BCA Transfer',  'code' => 'bca_transfer',  'provider' => 'manual',   'type' => 'manual', 'sort_order' => 2],
            ['name' => 'GoPay',         'code' => 'gopay',         'provider' => 'midtrans', 'type' => 'online', 'sort_order' => 3],
            ['name' => 'QRIS',          'code' => 'qris',          'provider' => 'midtrans', 'type' => 'online', 'sort_order' => 4],
        ];

        foreach ($rows as $row) {
            PaymentMethod::updateOrCreate(['code' => $row['code']], $row + ['is_active' => true]);
        }
    }
}
