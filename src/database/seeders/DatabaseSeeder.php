<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            ContestantClassSeeder::class,
            ScoreCategorySeeder::class,
            PaymentMethodSeeder::class,
            BankAccountSeeder::class,
            DemoSeeder::class,
            OrganizationSeeder::class,
            RichDemoSeeder::class,
        ]);
    }
}
