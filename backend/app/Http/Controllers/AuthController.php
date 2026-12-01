namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
public function login(Request $request)
{
$request->validate([
'email' => 'required|email',
'password' => 'required',
'device_name' => 'required',
]);

$user = User::where('email', $request->email)->first();

if (! $user || ! Hash::check($request->password, $user->password)) {
throw ValidationException::withMessages([
'email' => ['The provided credentials are incorrect.'],
]);
}

$token = $user->createToken($request->device_name)->plainTextToken;

return response()->json([
'token' => $token,
'user' => $user->load('roles'),
]);
}

public function switchBranch(Request $request)
{
$request->validate([
'branch_id' => 'required|exists:branches,id',
]);

$user = Auth::user();

// In the future, check if user has access to this branch
$user->update(['last_active_branch_id' => $request->branch_id]);

return response()->json([
'message' => 'Branch switched successfully',
'branch_id' => $request->branch_id,
]);
}

public function logout(Request $request)
{
$request->user()->currentAccessToken()->delete();

return response()->json(['message' => 'Logged out successfully']);
}
}