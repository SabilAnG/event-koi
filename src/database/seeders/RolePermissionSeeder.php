<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Events
            'event.view', 'event.create', 'event.update', 'event.delete',
            // Registrations
            'registration.view', 'registration.create', 'registration.approve', 'registration.reject',
            // Contestants
            'contestant.view', 'contestant.create', 'contestant.update', 'contestant.delete',
            // Scoring
            'score.input', 'score.view', 'ranking.publish',
            // Payments
            'payment.view', 'payment.refund',
            // Users
            'user.view', 'user.manage',
            // Reports
            'report.view',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        $matrix = [
            RoleName::SuperAdmin->value  => $permissions,
            RoleName::EoAdmin->value     => [
                'event.view', 'event.create', 'event.update', 'event.delete',
                'registration.view', 'registration.approve', 'registration.reject',
                'contestant.view', 'score.view', 'ranking.publish',
                'payment.view', 'user.view', 'report.view',
            ],
            RoleName::Judge->value       => ['event.view', 'score.input', 'score.view', 'contestant.view'],
            RoleName::Participant->value => ['event.view', 'registration.create', 'registration.view',
                                             'contestant.view', 'contestant.create', 'contestant.update', 'contestant.delete',
                                             'payment.view'],
            RoleName::Handler->value     => ['event.view', 'contestant.view'],
            RoleName::Viewer->value      => ['event.view'],
        ];

        foreach ($matrix as $role => $perms) {
            $r = Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
            $r->syncPermissions($perms);
        }
    }
}
