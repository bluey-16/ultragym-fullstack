<?php

namespace App\Services;

use App\Models\User;
use App\Models\Notification;
use App\Models\MessageLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send a notification to a user.
     */
    public function notify(User $user, string $title, string $content, string $type = 'info', array $channels = ['in_app'], ?string $branchId = null): void
    {
        $branchId = $branchId ?? (app()->bound('active_branch_id') ? app('active_branch_id') : $user->last_active_branch_id);

        if (!$branchId) {
            // Fallback for system-level notifications if no branch context exists
            Log::warning("Notification generated without branch_id for user {$user->id}");
            return;
        }
        Notification::create([
            'branch_id' => $branchId,
            'user_id' => $user->id,
            'title' => $title,
            'content' => $content,
            'type' => $type,
        ]);

        // 2. Dispatch to other channels
        foreach ($channels as $channel) {
            if ($channel === 'in_app')
                continue;

            $this->dispatchToChannel($user, $channel, $title, $content);
        }
    }

    /**
     * Dispatch notification to a specific channel (Email, SMS, Push).
     */
    protected function dispatchToChannel(User $user, string $channel, string $title, string $content): void
    {
        // Simulate sending
        $status = 'sent'; // In a real system, this might be 'pending' for a queue

        $log = MessageLog::create([
            'user_id' => $user->id,
            'channel' => $channel,
            'status' => $status,
            'payload' => [
                'title' => $title,
                'content' => $content,
            ],
            'sent_at' => Carbon::now(),
        ]);

        Log::info("Notification sent via {$channel} to user {$user->id}: {$title}");
    }

    /**
     * Notify an entire branch (e.g., maintenance).
     */
    public function notifyBranch(string $branchId, string $title, string $content, string $type = 'warning'): void
    {
        $users = User::whereHas('memberships', function ($q) use ($branchId) {
            $q->where('branch_id', $branchId)->where('status', 'active');
        })->get();

        foreach ($users as $user) {
            $this->notify($user, $title, $content, $type);
        }
    }
}
