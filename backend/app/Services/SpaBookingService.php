namespace App\Services;

use App\Models\User;
use App\Models\SpaService as SpaServiceModel;
use App\Models\Booking;
use App\Models\GuestPass;
use App\Models\Membership;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SpaBookingService
{
protected $schedulingService;
protected $entitlementService;

public function __construct(SchedulingService $schedulingService, EntitlementService $entitlementService)
{
$this->schedulingService = $schedulingService;
$this->entitlementService = $entitlementService;
}

/**
* Create a spa booking for member, guest, or non-member.
*/
public function bookService(User $user, SpaServiceModel $service, Carbon $start, array $resourceIds, string $type =
'member'): Booking
{
return DB::transaction(function () use ($user, $service, $start, $resourceIds, $type) {
$end = $start->copy()->addMinutes($service->duration_minutes);
$branchId = $service->branch_id;

// 1. Validate User Eligibility
$price = 0;
if ($type === 'member') {
if (!$this->entitlementService->hasEntitlement($user, 'spa_sessions', $branchId)) {
throw new \Exception('Member is not entitled to this spa service or has exceeded monthly limits.');
}
$price = $service->member_price;
} elseif ($type === 'guest') {
$guestPass = GuestPass::where('guest_email', $user->email)
->where('branch_id', $branchId)
->where('status', 'active')
->whereNull('consumed_at')
->first();

if (!$guestPass) {
throw new \Exception('No valid guest spa pass found for this user.');
}
$price = $service->guest_price;
$guestPass->update(['consumed_at' => Carbon::now(), 'status' => 'used']);
} else {
$price = $service->non_member_price;
}

// 2. Resource Allocation
$booking = $this->schedulingService->createBooking([
'branch_id' => $branchId,
'type' => 'spa',
'spa_service_id' => $service->id,
'title' => $service->name,
'starts_at' => $start,
'ends_at' => $end,
'status' => 'confirmed',
'price' => $price,
], $resourceIds);

// 3. Add Participant
$booking->participants()->create([
'user_id' => $user->id,
'status' => 'confirmed',
]);

return $booking;
});
}
}