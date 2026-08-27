<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display and manage users with optional status filter.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $query = User::with('roles');

        if ($status === 'pending') {
            $query->where('is_approved', false);
        } elseif ($status === 'approved') {
            $query->where('is_approved', true);
        }

        $users = $query->orderByDesc('created_at')->get();

        $stats = [
            'total' => User::count(),
            'approved' => User::where('is_approved', true)->count(),
            'pending' => User::where('is_approved', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'status', 'stats'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        if (!$user->is_approved) {
            return redirect()->route('admin.users.index', ['status' => 'pending']);
        }

        $roles = Role::orderBy('display_name')->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        if (!$user->is_approved) {
            return redirect()->route('admin.users.index', ['status' => 'pending']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? $user->email,
            'phone' => $validated['phone'] ?? $user->phone,
            'branch_name' => $validated['branch_name'],
        ]);

        $user->roles()->sync($validated['roles'] ?? []);

        return redirect()->route('admin.users.index', ['status' => 'approved'])
            ->with('success', 'تم تحديث بيانات المستخدم وتوزيع الأدوار بنجاح');
    }
    
    /**
     * Approve a user.
     */
    public function approve(User $user)
    {
        // Check if user is already approved
        if ($user->is_approved) {
            return redirect()->route('admin.users.index')
                ->with('info', 'هذا المستخدم موافق عليه مسبقاً');
        }
        
        $user->is_approved = true;
        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'تمت الموافقة على المستخدم بنجاح');
    }

    /**
     * Reject a user (delete their account).
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'تم رفض طلب المستخدم وحذف الحساب');
    }
}
