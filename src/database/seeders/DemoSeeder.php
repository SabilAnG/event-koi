<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Judge;
use App\Models\JudgeAssignment;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@koishow.local'],
            ['name' => 'Super Admin', 'password' => 'password', 'status' => UserStatus::Active, 'email_verified_at' => now()],
        );
        $admin->syncRoles([RoleName::SuperAdmin->value]);

        $eo = User::firstOrCreate(
            ['email' => 'eo@koishow.local'],
            ['name' => 'EO Demo', 'password' => 'password', 'status' => UserStatus::Active, 'email_verified_at' => now()],
        );
        $eo->syncRoles([RoleName::EoAdmin->value]);

        $judgeUser = User::firstOrCreate(
            ['email' => 'judge@koishow.local'],
            ['name' => 'Juri Demo', 'password' => 'password', 'status' => UserStatus::Active, 'email_verified_at' => now()],
        );
        $judgeUser->syncRoles([RoleName::Judge->value]);

        $participant = User::firstOrCreate(
            ['email' => 'peserta@koishow.local'],
            ['name' => 'Peserta Demo', 'password' => 'password', 'status' => UserStatus::Active, 'email_verified_at' => now()],
        );
        $participant->syncRoles([RoleName::Participant->value]);

        $judge = Judge::firstOrCreate(
            ['user_id' => $judgeUser->id],
            ['specialization' => 'All Variety', 'license_number' => 'JG-001', 'status' => 'active'],
        );

        $venue = Venue::firstOrCreate(
            ['slug' => 'demo-arena-jakarta'],
            ['name' => 'Demo Arena Jakarta', 'city' => 'Jakarta', 'province' => 'DKI Jakarta'],
        );

        $event = Event::firstOrCreate(
            ['slug' => 'all-indonesia-koi-show-demo'],
            [
                'venue_id'           => $venue->id,
                'created_by'         => $admin->id,
                'title'              => 'All Indonesia Koi Show (Demo)',
                'description'        => 'Event demo untuk testing platform.',
                'status'             => EventStatus::Published,
                'start_date'         => now()->addDays(30),
                'end_date'           => now()->addDays(32),
                'registration_open'  => now()->subDay(),
                'registration_close' => now()->addDays(20),
                'entry_fee'          => 250000,
            ]
        );

        foreach ([
            ['name' => 'Kohaku Size 2',  'code' => 'KH-S2', 'size_range' => '15-25cm', 'fee' => 250000],
            ['name' => 'Sanke Size 3',   'code' => 'SN-S3', 'size_range' => '25-35cm', 'fee' => 350000],
            ['name' => 'Showa Size 4',   'code' => 'SH-S4', 'size_range' => '35-45cm', 'fee' => 500000],
        ] as $cat) {
            EventCategory::firstOrCreate(
                ['event_id' => $event->id, 'code' => $cat['code']],
                $cat + ['event_id' => $event->id],
            );
        }

        JudgeAssignment::firstOrCreate([
            'judge_id' => $judge->id,
            'event_id' => $event->id,
            'event_category_id' => null,
        ], ['role' => 'head_judge']);
    }
}
