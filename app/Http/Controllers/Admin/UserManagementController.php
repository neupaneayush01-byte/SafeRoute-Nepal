<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $role = $request->input('role', '');

        $currentUser = $request->user();

        $users = User::query()

            // Regular administrators can only see users and moderators.
            // The Super Administrator can see every account.
            ->when(!$currentUser->isSuperAdmin(), function ($query) {
                $query->whereIn('role', ['user', 'moderator']);
            })

            // Search by name or email.
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })

            // Filter by selected role.
            ->when($role, function ($query, $role) {
                $query->where('role', $role);
            })

            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Return JSON for live search requests.
        if ($request->expectsJson()) {
            return response()->json([
                'users' => $users->getCollection()->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'is_active' => $user->isActive(),
                        'created_at' => $user->created_at?->format('d M Y') ?? 'N/A',
                    ];
                }),
                'total' => $users->total(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'pagination' => $users->links()->render(),
            ]);
        }

        return view('admin.users', compact('users', 'search', 'role'));
    }

    /**
     * Activate or suspend a user account.
     */
    public function updateAccountStatus(Request $request, User $user)
    {
        $currentUser = $request->user();

        // The Super Administrator account is always protected.
        if ($user->isSuperAdmin()) {
            return back()->with(
                'error',
                'The Super Administrator account cannot be suspended or deactivated.'
            );
        }

        // Prevent administrators from suspending their own accounts.
        if ((int) $currentUser->id === (int) $user->id) {
            return back()->with(
                'error',
                'You cannot change the status of your own account.'
            );
        }

        // Regular administrators can only manage Users and Moderators.
        if (
            !$currentUser->isSuperAdmin()
            && (
                !$currentUser->hasRole('admin')
                || !in_array($user->role, ['user', 'moderator'], true)
            )
        ) {
            abort(403, 'You are not authorized to manage this account.');
        }

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $user->is_active = $validated['is_active'];
        $user->save();

        $message = $user->isActive()
            ? 'Account activated successfully.'
            : 'Account suspended successfully.';

        return back()->with('success', $message);
    }
}
