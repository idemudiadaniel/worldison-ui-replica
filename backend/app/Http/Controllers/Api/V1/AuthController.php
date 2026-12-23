<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
            'status' => 'approved',
        ]);
        $user->roles()->sync(Role::where('name', 'student')->pluck('id'));

        Auth::login($user);
        $request->session()->regenerate();

        return (new UserResource($user->load('roles')))
            ->additional(['meta' => ['message' => 'Registration successful.']])
            ->response()
            ->setStatusCode(201);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are incorrect.']]);
        }
        if (! $user->is_active || ($user->status !== null && $user->status !== 'approved')) {
            return response()->json([
                'code' => $user->is_active ? 'ACCOUNT_NOT_APPROVED' : 'ACCOUNT_DEACTIVATED',
                'message' => $user->is_active ? 'This account is not approved.' : 'This account has been deactivated.',
            ], 403);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return (new UserResource($user->load('roles')))->response();
    }

    public function me(Request $request): JsonResponse
    {
        return (new UserResource($request->user()->load('roles')))->response();
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['data' => ['message' => 'Logout successful.']]);
    }
}
