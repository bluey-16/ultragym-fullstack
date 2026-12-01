<?php

namespace App\Services;

use App\Models\Device;
use App\Models\DeviceHeartbeat;
use App\Models\Locker;
use App\Models\LockerAssignment;
use App\Models\User;
use Carbon\Carbon;

class HardwareService
{
    /**
     * Record a heartbeat from a device.
     */
    public function recordHeartbeat(Device $device, array $data): void
    {
        DeviceHeartbeat::create([
            'device_id' => $device->id,
            'battery_level' => $data['battery_level'] ?? null,
            'status' => $data['status'] ?? 'online',
            'metrics' => $data['metrics'] ?? null,
        ]);

        $device->update([
            'status' => $data['status'] ?? 'online',
            'last_heartbeat' => Carbon::now(),
        ]);
    }

    /**
     * Assign a locker to a user.
     */
    public function assignLocker(User $user, string $branchId): ?Locker
    {
        $locker = Locker::where('branch_id', $branchId)
            ->where('status', 'available')
            ->first();

        if (!$locker) {
            return null;
        }

        LockerAssignment::create([
            'locker_id' => $locker->id,
            'user_id' => $user->id,
            'assigned_at' => Carbon::now(),
            'status' => 'active',
        ]);

        $locker->update(['status' => 'occupied']);

        return $locker;
    }

    /**
     * Release a locker assignment.
     */
    public function releaseLocker(LockerAssignment $assignment): void
    {
        $assignment->update([
            'released_at' => Carbon::now(),
            'status' => 'completed',
        ]);

        $assignment->locker->update(['status' => 'available']);
    }
}
