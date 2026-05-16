<?php

namespace Database\Seeders;

use App\Models\ScoreCategory;
use Illuminate\Database\Seeder;

class ScoreCategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Body Shape',  'code' => 'BODY',    'max_score' => 100, 'weight' => 1.50, 'sort_order' => 1],
            ['name' => 'Color',       'code' => 'COLOR',   'max_score' => 100, 'weight' => 1.25, 'sort_order' => 2],
            ['name' => 'Pattern',     'code' => 'PATTERN', 'max_score' => 100, 'weight' => 1.00, 'sort_order' => 3],
            ['name' => 'Elegance',    'code' => 'ELEG',    'max_score' => 100, 'weight' => 0.75, 'sort_order' => 4],
            ['name' => 'Imposingness','code' => 'IMPO',    'max_score' => 100, 'weight' => 0.50, 'sort_order' => 5],
        ];

        foreach ($rows as $row) {
            ScoreCategory::updateOrCreate(
                ['code' => $row['code'], 'event_id' => null],
                $row + ['event_id' => null],
            );
        }
    }
}
