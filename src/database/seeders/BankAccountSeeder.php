<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'bank_name'      => 'BCA',
                'account_number' => '1234567890',
                'account_holder' => 'PT Koi Show Indonesia',
                'branch'         => 'KCP Jakarta Pusat',
                'instructions'   => 'Mohon transfer sesuai nominal invoice. Cantumkan no. invoice di berita transfer.',
                'is_active'      => true,
                'sort_order'     => 1,
            ],
            [
                'bank_name'      => 'Mandiri',
                'account_number' => '0987654321',
                'account_holder' => 'PT Koi Show Indonesia',
                'branch'         => 'KCP Jakarta Selatan',
                'instructions'   => 'Mohon transfer sesuai nominal invoice.',
                'is_active'      => true,
                'sort_order'     => 2,
            ],
            [
                'bank_name'      => 'BNI',
                'account_number' => '1122334455',
                'account_holder' => 'PT Koi Show Indonesia',
                'branch'         => null,
                'instructions'   => null,
                'is_active'      => true,
                'sort_order'     => 3,
            ],
        ];

        foreach ($rows as $row) {
            BankAccount::firstOrCreate(
                ['bank_name' => $row['bank_name'], 'account_number' => $row['account_number']],
                $row
            );
        }
    }
}
