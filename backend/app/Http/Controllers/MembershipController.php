namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\Membership;
use App\Services\MembershipService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembershipController extends Controller
{
protected $membershipService;

public function __construct(MembershipService $membershipService)
{
$this->membershipService = $membershipService;
}

public function index()
{
return MembershipPlan::where('is_active', true)->get();
}

public function store(Request $request)
{
$request->validate([
'plan_id' => 'required|exists:membership_plans,id',
]);

$membership = Membership::create([
'user_id' => Auth::id(),
'branch_id' => app('active_branch_id'),
'membership_plan_id' => $request->plan_id,
'status' => 'lead',
]);

return response()->json($membership, 201);
}

public function freeze(Request $request, Membership $membership)
{
$request->validate([
'start_date' => 'required|date|after_or_equal:today',
'reason' => 'nullable|string',
]);

$this->membershipService->transitionTo($membership, 'frozen', $request->reason);

return response()->json(['message' => 'Membership frozen']);
}
}