<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Update a user's role.
     */
    public function updateRole(Request $request, User $user)
    {
        if (!$request->user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['user', 'moderator', 'admin'])],
        ]);

        // Prevent an administrator from removing their own admin access.
        if ($request->user()->id === $user->id && $validated['role'] !== 'admin') {
            return back()->with('error', 'You cannot remove your own administrator role.');
        }

        $user->role = $validated['role'];
        $user->save();

        return back()->with('success', 'User role updated successfully.');
    }
}
