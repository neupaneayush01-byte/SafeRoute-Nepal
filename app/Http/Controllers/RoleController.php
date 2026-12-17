<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function updateRole(Request $request, User $user)
    {
        // Allow administrators and the Super Administrator.
        if (
            !$request->user()->isSuperAdmin()
            && !$request->user()->hasRole('admin')
        ) {
            abort(403, 'Unauthorized action.');
        }

        // Protect the Super Administrator account.
        if ($user->isSuperAdmin()) {
            return back()->with(
                'error',
                'The Super Administrator account is protected and its role cannot be changed.'
            );
        }

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['user', 'moderator', 'admin'])],
        ]);

        // Prevent administrators from removing their own admin access.
        if (
            (int) $request->user()->id === (int) $user->id
            && $validated['role'] !== 'admin'
        ) {
            return back()->with(
                'error',
                'You cannot remove your own administrator role.'
            );
        }

        $user->role = $validated['role'];
        $user->save();

        return back()->with('success', 'User role updated successfully.');
    }
}
