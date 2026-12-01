namespace App\Http\Controllers;

use App\Services\HardwareService;
use App\Models\LockerAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LockerController extends Controller
{
protected $hardwareService;

public function __construct(HardwareService $hardwareService)
{
$this->hardwareService = $hardwareService;
}

public function assign(Request $request)
{
$locker = $this->hardwareService->assignLocker(
Auth::user(),
app('active_branch_id')
);

if (!$locker) {
return response()->json(['message' => 'No lockers available'], 404);
}

return response()->json($locker, 201);
}

public function release(LockerAssignment $assignment)
{
$this->hardwareService->releaseLocker($assignment);

return response()->json(['message' => 'Locker released']);
}
}