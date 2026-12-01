namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Resource;
use App\Services\SchedulingService;
use App\Services\WaitlistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
protected $schedulingService;
protected $waitlistService;

public function __construct(SchedulingService $schedulingService, WaitlistService $waitlistService)
{
$this->schedulingService = $schedulingService;
$this->waitlistService = $waitlistService;
}

public function store(Request $request)
{
$request->validate([
'type' => 'required|in:class,personal_training,spa',
'starts_at' => 'required|date',
'ends_at' => 'required|date|after:starts_at',
'resource_ids' => 'required|array',
]);

$booking = $this->schedulingService->createBooking($request->all(), $request->resource_ids);

return response()->json($booking, 201);
}

public function join(Booking $booking)
{
try {
$participant = $this->schedulingService->addParticipant($booking, Auth::user());
return response()->json($participant, 201);
} catch (\Exception $e) {
// If full, offer waitlist
$waitlist = $this->waitlistService->addToWaitlist($booking, Auth::user());
return response()->json([
'message' => 'Booking full, added to waitlist.',
'waitlist' => $waitlist
], 202);
}
}

public function cancel(Booking $booking)
{
// Cancel logic
$participant = $booking->participants()->where('user_id', Auth::id())->first();
if ($participant) {
$participant->update(['status' => 'cancelled']);

// Trigger waitlist promotion
$this->waitlistService->promoteNext($booking);
}

return response()->json(['message' => 'Booking cancelled']);
}
}