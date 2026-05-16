<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $org = Organization::firstOrCreate(
            ['slug' => 'aikc-nasional'],
            [
                'name'          => 'AIKC Nasional',
                'contact_email' => 'office@aikc.local',
                'city'          => 'Jakarta',
                'province'      => 'DKI Jakarta',
                'is_active'     => true,
            ]
        );

        foreach (['admin@koishow.local', 'eo@koishow.local', 'judge@koishow.local'] as $email) {
            $user = User::where('email', $email)->first();
            if (! $user) {
                continue;
            }
            $role = match ($email) {
                'admin@koishow.local' => 'owner',
                'eo@koishow.local'    => 'admin',
                default               => 'member',
            };
            $org->users()->syncWithoutDetaching([$user->id => ['role' => $role]]);
        }
    }
}
