<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\LessonTemplate;
use Illuminate\Support\Facades\Storage;
use App\Models\SystemSetting;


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

    public function users()
    {
        $query = User::withCount('lessons');

        if (request('search')) {
            $search = request('search');

            $query->where(function ($q) use ($search) {
                $q->where('fname', 'like', "%{$search}%")
                    ->orWhere('lname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (request('role') && request('role') !== 'all') {
            $query->where('role', request('role'));
        }

        $users = $query
            ->orderBy('role')
            ->orderBy('lname')
            ->paginate(10)
            ->withQueryString();

        return view('admin.user_management', compact('users'));
    }

    public function updateUser(Request $request, User $user)
    {
        $authUser = Auth::user();

        if ($authUser->id === $user->id) {
            return redirect()
                ->route('admin.users')
                ->with('error', 'You cannot edit your own account from User Management. Use Account Settings instead.');
        }

        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:Male,Female'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', 'in:admin,teacher,school_head'],
            'teaching_level' => [
                Rule::requiredIf($request->role === 'teacher'),
                'nullable',
                'in:junior_high,senior_high',
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'fname' => $validated['fname'],
            'lname' => $validated['lname'],
            'gender' => $validated['gender'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'teaching_level' => $validated['role'] === 'teacher'
                ? $validated['teaching_level']
                : null,
        ]);

        if (!empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        return redirect()
            ->route('admin.users')
            ->with('success', 'User updated successfully.');
    }

    public function melc()
    {
        return view('admin.melc');
    }

    public function settings()
    {
        $schoolYear = SystemSetting::getValue('school_year', '2025-2026');

        $schoolYearStart = (int) (explode('-', $schoolYear)[0] ?? now()->year);

        $currentYear = now()->year;

        $allowedSchoolYearStarts = range($currentYear - 1, $currentYear + 2);

        $settings = [
            'school_year' => $schoolYear,
            'school_year_start' => $schoolYearStart,
            'submission_deadline_day' => SystemSetting::getValue('submission_deadline_day', 'Friday'),
            'submission_deadline_time' => SystemSetting::getValue('submission_deadline_time', '23:59'),
        ];

        return view('admin.settings', compact('settings', 'allowedSchoolYearStarts'));
    }

    public function updateSettings(Request $request)
    {
        $currentYear = now()->year;

        $allowedSchoolYearStarts = range($currentYear - 1, $currentYear + 5);

        $validated = $request->validate([
            'school_year_start' => [
                'required',
                'integer',
                Rule::in($allowedSchoolYearStarts),
            ],

            'submission_deadline_day' => [
                'required',
                'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            ],

            'submission_deadline_time' => [
                'required',
                'date_format:H:i',
            ],
        ]);

        $schoolYearStart = (int) $validated['school_year_start'];
        $schoolYearEnd = $schoolYearStart + 1;

        SystemSetting::setValue('school_year', $schoolYearStart . '-' . $schoolYearEnd);
        SystemSetting::setValue('submission_deadline_day', $validated['submission_deadline_day']);
        SystemSetting::setValue('submission_deadline_time', $validated['submission_deadline_time']);

        return redirect()
            ->route('admin.settings')
            ->with('success', 'System settings updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Password updated successfully.');
    }

    public function template()
    {
        $templates = LessonTemplate::with('uploader')
            ->latest()
            ->get();

        $defaultTemplate = LessonTemplate::where('is_default', true)->first();

        return view('admin.template', compact('templates', 'defaultTemplate'));
    }

    public function storeTemplate(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'template_file' => ['required', 'file', 'mimes:docx', 'max:10240'],
        ]);

        $file = $request->file('template_file');

        $path = $file->store('lesson-templates', 'public');

        $isFirstTemplate = LessonTemplate::count() === 0;

        LessonTemplate::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $file->getClientOriginalExtension(),
            'is_default' => $isFirstTemplate,
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.template')
            ->with('success', $isFirstTemplate
                ? 'Lesson plan template uploaded and set as default.'
                : 'Lesson plan template uploaded successfully.');
    }

    public function setDefaultTemplate(LessonTemplate $template)
    {
        LessonTemplate::query()->update([
            'is_default' => false,
        ]);

        $template->update([
            'is_default' => true,
        ]);

        return redirect()
            ->route('admin.template')
            ->with('success', 'Default lesson plan template updated successfully.');
    }

    public function deleteTemplate(LessonTemplate $template)
    {
        if ($template->is_default) {
            return redirect()
                ->route('admin.template')
                ->with('error', 'You cannot delete the default template. Set another template as default first.');
        }

        if ($template->file_path) {
            Storage::disk('public')->delete($template->file_path);
        }

        $template->delete();

        return redirect()
            ->route('admin.template')
            ->with('success', 'Lesson plan template deleted successfully.');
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

    public function deleteUser(User $user)
    {
        if (Auth::id() === $user->id) {
            return redirect()
                ->route('admin.users')
                ->with('error', 'You cannot delete your own admin account.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users')
            ->with('success', 'User deleted successfully.');
    }

    public function deleteProfile()
    {
        $admin = Auth::user();
        Auth::logout();
        $admin->delete();

        return redirect()->route('login');
    }
}
