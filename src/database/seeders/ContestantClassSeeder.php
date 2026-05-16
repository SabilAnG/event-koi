<?php

namespace Database\Seeders;

use App\Models\ContestantClass;
use Illuminate\Database\Seeder;

class ContestantClassSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Size 1 (0-15cm)',  'code' => 'SZ1', 'size_range' => '0-15cm',  'sort_order' => 1],
            ['name' => 'Size 2 (15-25cm)', 'code' => 'SZ2', 'size_range' => '15-25cm', 'sort_order' => 2],
            ['name' => 'Size 3 (25-35cm)', 'code' => 'SZ3', 'size_range' => '25-35cm', 'sort_order' => 3],
            ['name' => 'Size 4 (35-45cm)', 'code' => 'SZ4', 'size_range' => '35-45cm', 'sort_order' => 4],
            ['name' => 'Size 5 (45-55cm)', 'code' => 'SZ5', 'size_range' => '45-55cm', 'sort_order' => 5],
            ['name' => 'Size 6 (55-65cm)', 'code' => 'SZ6', 'size_range' => '55-65cm', 'sort_order' => 6],
            ['name' => 'Size 7 (65-75cm)', 'code' => 'SZ7', 'size_range' => '65-75cm', 'sort_order' => 7],
            ['name' => 'Size 8 (75cm+)',   'code' => 'SZ8', 'size_range' => '75cm+',  'sort_order' => 8],
        ];

        foreach ($rows as $row) {
            ContestantClass::updateOrCreate(['code' => $row['code']], $row);
        }
    }
}
