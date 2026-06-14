<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $users = $query->withCount(['auctions', 'bids'])->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->loadCount(['auctions', 'bids', 'wonAuctions']);
        $auctions = $user->auctions()->with('category')->latest()->take(5)->get();
        $bids     = $user->bids()->with('auction')->latest()->take(5)->get();

        return view('admin.users.show', compact('user', 'auctions', 'bids'));
    }

    public function toggleBan(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot ban an admin account.');
        }

        $user->update([
            'status' => $user->isBanned() ? 'active' : 'banned',
        ]);

        $action = $user->isBanned() ? 'banned' : 'unbanned';
        return back()->with('success', "User {$user->name} has been {$action}.");
    }

    public function changeRole(User $user, Request $request)
    {
        $request->validate(['role' => 'required|in:admin,user']);
        $user->update(['role' => $request->role]);

        return back()->with('success', "User role updated to {$request->role}.");
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot delete an admin account.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
