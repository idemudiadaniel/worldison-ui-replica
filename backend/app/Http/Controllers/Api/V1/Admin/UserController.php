<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $users = User::query()
            ->with('roles')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($request->filled('role'), fn ($query) => $query->whereHas('roles', fn ($q) => $q->where('name', $request->string('role'))))
            ->paginate(max(1, min(100, $request->integer('per_page', 20))));

        return UserResource::collection($users)->response();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', 'in:student,instructor,admin'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => $validated['is_active'] ?? true,
            'status' => 'approved',
        ]);
        $user->assignRoles($validated['roles']);

        return (new UserResource($user->load('roles')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['sometimes', 'string', 'min:8'],
            'roles' => ['sometimes', 'array', 'min:1'],
            'roles.*' => ['string', 'in:student,instructor,admin'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $updates = collect($validated)->except(['password', 'roles'])->all();
        if (isset($validated['password'])) {
            $updates['password'] = Hash::make($validated['password']);
        }
        $user->update($updates);
        if (isset($validated['roles'])) {
            $user->assignRoles($validated['roles']);
        }

        return (new UserResource($user->fresh()->load('roles')))->response();
    }

    public function destroy(User $user): JsonResponse
    {
        if ($user->id === auth()->id()) {
            return response()->json([
                'code' => 'SELF_DEACTIVATION_NOT_ALLOWED',
                'message' => 'Administrators cannot deactivate their own account through this endpoint.',
            ], 422);
        }

        $user->update(['is_active' => false]);

        return (new UserResource($user->load('roles')))->response();
    }
}
