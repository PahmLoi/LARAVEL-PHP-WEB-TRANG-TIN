<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    // Hiển thị danh sách user
    public function index()
    {
        $users = User::with('role')->latest('user_id')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    // Hiển thị form sửa user (chủ yếu là sửa Role)
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    // Cập nhật User
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->user_id . ',user_id',
            'role_id' => 'required|exists:roles,role_id',
            'password' => 'nullable|string|min:8', // Cho phép đổi mật khẩu (nếu admin muốn)
        ]);

        // Cập nhật các trường cơ bản
        $user->full_name = $validated['full_name'];
        $user->email = $validated['email'];
        $user->role_id = $validated['role_id'];

        // Nếu admin nhập mật khẩu mới
        if (!empty($validated['password'])) {
            $user->password_hash = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Đã cập nhật người dùng.');
    }
}