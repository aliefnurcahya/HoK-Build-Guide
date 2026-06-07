<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('builds')->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        $users = $query->paginate(20);
        $roles = ['admin', 'editor', 'user'];

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:admin,editor,user',
        ]);

        $user = User::findOrFail($id);

        // Prevent self-role-demoting if currently logged-in admin
        if ($user->id === auth()->id() && $request->role !== 'admin') {
            return redirect()->back()->with('error', 'You cannot change your own admin role.');
        }

        // Update database role column
        $user->role = $request->role;
        $user->save();

        // Sync Spatie roles
        $user->syncRoles([$request->role]);

        return redirect()->back()->with('success', "User '{$user->name}' role updated to '{$request->role}' successfully.");
    }
}
