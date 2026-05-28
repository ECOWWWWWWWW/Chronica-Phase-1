<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{

    public function index()
    {
        $totalUsers = User::count();

        $teacherCount = User::where('role', 'teacher')->count();

        $schoolHeadCount = User::where('role', 'school_head')->count();

        $adminCount = User::where('role', 'admin')->count();

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalUsers',
            'teacherCount',
            'schoolHeadCount',
            'adminCount',
            'recentUsers'
        ));
    }
    public function head()
    {
        return view('head.index');
    }

    public function users(Request $request)
    {
        $query = User::withCount('lessons');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('fname', 'like', "%{$search}%")
                    ->orWhere('lname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        $users = $query->latest()
            ->paginate(10)
            ->withQueryString();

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

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:admin,teacher,school_head'],
            'teaching_level' => [
                Rule::requiredIf($request->role === 'teacher'),
                'nullable',
                'in:junior_high,senior_high',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'fname' => $validated['fname'],
            'lname' => $validated['lname'],
            'gender' => $validated['gender'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'teaching_level' => $validated['role'] === 'teacher'
                ? $validated['teaching_level']
                : null,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.users')
            ->with('success', 'User created successfully.');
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
            'role' => 'required|in:user,admin,school_head',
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
