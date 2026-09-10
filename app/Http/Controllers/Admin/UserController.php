<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display all registered users.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Display a single user.
     */
    public function show(User $user)
    {
    $user->loadCount('posts');

    return view('admin.users.show', compact('user'));
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        // Prevent an admin from accidentally deleting themselves
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
