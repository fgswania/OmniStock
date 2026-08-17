<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * List users.
     * - Admin  → all users (except the admin themselves if desired, but we show all)
     * - Manager → only staff users
     */
    public function index(Request $request): JsonResponse
    {
        $auth = $request->user();

        $query = User::with('role')->latest();

        if ($auth->isManager()) {
            // Managers can only see staff accounts
            $staffRole = Role::where('name', 'staff')->firstOrFail();
            $query->where('role_id', $staffRole->id);
        }
        // Admins see everyone

        return response()->json([
            'users' => $query->get(),
        ]);
    }

    /**
     * Create a new user.
     * - Admin  → can create manager or staff (never admin)
     * - Manager → can create staff only (never manager or admin)
     */
    public function store(Request $request): JsonResponse
    {
        $auth = $request->user();

        // Determine which roles the authenticated user is allowed to assign
        $allowedRoles = $auth->isAdmin()
            ? ['manager', 'staff']
            : ['staff'];   // manager can only create staff

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role'     => ['required', 'string', Rule::in($allowedRoles)],
        ]);

        $role = Role::where('name', $validated['role'])->firstOrFail();

        $user = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role_id'   => $role->id,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'User created successfully.',
            'user'    => $user->load('role'),
        ], 201);
    }

    /**
     * Show a single user.
     * - Admin  → any user
     * - Manager → staff only
     */
    public function show(Request $request, User $user): JsonResponse
    {
        $auth = $request->user();

        if ($auth->isManager() && ! $user->isStaff()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        return response()->json([
            'user' => $user->load('role'),
        ]);
    }

    /**
     * Update a user's details (name, email, password).
     * - Admin  → any non-admin user
     * - Manager → staff only
     * Nobody can change a user's role through this endpoint (use store for that).
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $auth = $request->user();

        // Prevent anyone from editing the admin account
        if ($user->isAdmin()) {
            return response()->json(['message' => 'The admin account cannot be modified.'], 403);
        }

        // Managers can only edit staff
        if ($auth->isManager() && ! $user->isStaff()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $validated = $request->validate([
            'name'     => ['sometimes', 'required', 'string', 'max:255'],
            'email'    => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['sometimes', 'nullable', 'confirmed', Password::defaults()],
        ]);

        if (isset($validated['password']) && $validated['password']) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'User updated successfully.',
            'user'    => $user->fresh()->load('role'),
        ]);
    }

    /**
     * Toggle a user's active / inactive status.
     * - Admin  → any non-admin user
     * - Manager → staff only
     */
    public function toggleStatus(Request $request, User $user): JsonResponse
    {
        $auth = $request->user();

        if ($user->isAdmin()) {
            return response()->json(['message' => 'The admin account status cannot be changed.'], 403);
        }

        if ($auth->isManager() && ! $user->isStaff()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $user->update(['is_active' => ! $user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'message' => "User {$status} successfully.",
            'user'    => $user->fresh()->load('role'),
        ]);
    }

    /**
     * Delete a user — Admin only.
     * The admin account itself cannot be deleted.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($user->isAdmin()) {
            return response()->json(['message' => 'The admin account cannot be deleted.'], 403);
        }

        // Revoke all tokens before deleting
        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully.',
        ]);
    }
}
