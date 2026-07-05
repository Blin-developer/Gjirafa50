<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Display a listing of users (admin).
     */
    public function index(Request $request)
    {
        $query = User::withCount('orders')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $role = $request->role;
            $query->where('is_admin', $role === 'admin' ? 1 : 0);
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Delete a user (admin).
     */
    public function destroy(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return back()->with('error', __('Nuk mund ta fshini llogarinë tuaj aktuale.'));
        }

        $user->delete();

        return back()->with('success', __('Përdoruesi u fshi me sukses.'));
    }
}
