<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DashboardWidget;
use App\Models\User;

class Phase8_6Seeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Widgets
        $widgets = [
            [
                'key' => 'KPI_REVENUE',
                'name' => 'Total Revenue',
                'component_type' => 'KPI',
                'default_permissions' => ['admin', 'super_admin'],
            ],
            [
                'key' => 'STAFF_ATTENDANCE',
                'name' => 'Staff Attendance',
                'component_type' => 'TABLE',
                'default_permissions' => ['admin'],
            ],
            [
                'key' => 'MY_SCHEDULE_TODAY',
                'name' => 'Today\'s Schedule',
                'component_type' => 'LIST',
                'default_permissions' => ['trainer'],
            ],
            [
                'key' => 'ASSIGNED_CLIENTS_ALERT',
                'name' => 'At-Risk Clients',
                'component_type' => 'ALERT',
                'default_permissions' => ['trainer'],
            ],
            [
                'key' => 'MEMBERSHIP_STATUS',
                'name' => 'My Membership',
                'component_type' => 'CARD',
                'default_permissions' => ['member'],
            ],
        ];

        foreach ($widgets as $widget) {
            DashboardWidget::firstOrCreate(
                ['key' => $widget['key']],
                $widget
            );
        }

        // 2. Ensure Role Usage (Mocking Update)
        $trainer = User::where('email', 'trainer_mike@ultragym.com')->first();
        if ($trainer && !$trainer->role) {
            $trainer->role = 'trainer';
            $trainer->save();
        }

        $admin = User::first();
        if ($admin && !$admin->role) {
            $admin->role = 'admin';
            $admin->save();
        }

        $this->command->info('Phase 8.6 Widgets Seeded.');
    }
}
