<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('name')->get();
        $roles = Role::all();

        return view('users.layout', compact('users', 'roles'));
    }

    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::all();

        return view('users.edit_role', compact('user', 'roles'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'nullable|string|exists:roles,name',
        ]);

        $user = User::findOrFail($id);

        // لا يمكن تغيير دور نفسك
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكنك تغيير دورك بنفسك'
            ], 403);
        }

        // إزالة جميع الأدوار الحالية
        $user->syncRoles([]);

        // تعيين الدور الجديد إن وُجد
        if ($request->input('role')) {
            $user->assignRole($request->input('role'));
        }

        return redirect()->route('users.index')->with('success', 'تم تحديث دور المستخدم بنجاح');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // لا يمكن حذف نفسك
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'لا يمكنك حذف حسابك بنفسك');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'تم حذف المستخدم بنجاح');
    }
}