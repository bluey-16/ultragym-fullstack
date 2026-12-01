namespace App\Http\Controllers;

use App\Services\AccessValidationService;
use App\Services\HardwareService;
use App\Models\Device;
use Illuminate\Http\Request;

class HardwareController extends Controller
{
protected $accessValidationService;
protected $hardwareService;

public function __construct(AccessValidationService $accessValidationService, HardwareService $hardwareService)
{
$this->accessValidationService = $accessValidationService;
$this->hardwareService = $hardwareService;
}

public function validateAccess(Request $request)
{
$request->validate([
'token' => 'required|string',
'type' => 'required|in:nfc,fingerprint_hash,facial_hash',
'branch_id' => 'required|exists:branches,id',
]);

$result = $this->accessValidationService->validateAccess(
$request->token,
$request->type,
$request->branch_id
);

return response()->json($result, $result['granted'] ? 200 : 403);
}

public function heartbeat(Request $request, Device $device)
{
$this->hardwareService->recordHeartbeat($device, $request->all());

return response()->json(['message' => 'Heartbeat recorded']);
}
}