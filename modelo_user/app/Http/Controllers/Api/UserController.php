<?php namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private function authenticate(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }

    public function index()
    {
        $users = User::paginate(10);

        return response()->json($users);
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'username' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json([
            'message' => 'Usuario creado exitosamente',
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = $this->authenticate($request->email, $request->password);

        if (! $user) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        return response()->json(['user' => $user]);
    }

    public function updateUsername(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'new_username' => 'required|string|unique:users,username',
        ]);

        $user = $this->authenticate($request->email, $request->password);

        if (! $user) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $user->username = $request->new_username;
        $user->save();

        return response()->json([
            'message' => 'Username actualizado',
            'user' => $user,
        ]);
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'new_email' => 'required|email|unique:users,email',
        ]);

        $user = $this->authenticate($request->email, $request->password);

        if (! $user) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $user->email = $request->new_email;
        $user->save();

        return response()->json([
            'message' => 'Email actualizado',
            'user' => $user,
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'new_password' => 'required|string|min:6',
        ]);

        $user = $this->authenticate($request->email, $request->password);

        if (! $user) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Contraseña actualizada']);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = $this->authenticate($request->email, $request->password);

        if (! $user) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $user->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente']);
    }
}
