<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminController extends Controller
{

    public function index()
    {
        $users = User::paginate(10);
        return view('admin.index', compact('users'));
    }
    public function head(){
        return view('head.index');
    }

    public function users()
    {
        $users = User::paginate(10);
        return view('admin.user_management', compact('users'));
    }

    public function melc()
    {
        return view('admin.melc');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function template()
    {
        return view('admin.template');
    }

    public function showProfile($id)
    {
        $user = User::findorFail($id);
        return view('admin.admin_profile', compact('user'));
    }

    public function updateProfile(Request $request, $id)
    {
        $user = User::findorFail($id);
        $authUser = Auth::user();

        if ($authUser->role === 'admin' && $user->role === 'admin' && $authUser->id !== $user->id) {
            abort(403, 'Cannot edit other admin');
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:user,admin,schoolhead',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->password = $request->password ? bcrypt($request->password) : $user->password;
        $user->save();

        return redirect()->back();
    }

    public function deleteUser($id)
    {
        $user = User::findorFail($id);
        $user->delete();

        return redirect()->route('supaadmin');
    }

    public function deleteProfile()
    {
        $admin = Auth::user();
        Auth::logout();
        $admin->delete();

        return redirect()->route('login');
    }
}
