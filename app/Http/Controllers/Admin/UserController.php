<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Cek apakah user adalah admin, kalau bukan abort(403)
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }
    }

    public function index()
    {
        $user = Auth::user();

        // Izinkan admin melihat semua user (kecuali admin lain)
        if ($user->role === 'admin') {
            $users = User::where('role', '!=', 'admin')->paginate(10);
            return view('admin.users.index', compact('users'));
        }

        // Izinkan founder melihat daftar user, tapi tidak bisa CRUD
        if ($user->role === 'founder') {
            $users = User::where('role', '!=', 'admin')->paginate(10);
            return view('founder.users.index', compact('users')); // 
        }

        // Role lain tidak diizinkan
        abort(403, 'Unauthorized.');
    }


    public function create()
    {
        $this->checkAdmin();

        $roles = ['founder', 'manager', 'staff']; // Admin yang buat user selain admin
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:founder,manager,staff',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->checkAdmin();

        $user = User::findOrFail($id);
        $roles = ['founder', 'manager', 'staff']; // Role yang bisa diatur admin

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $this->checkAdmin();

        $user = User::findOrFail($id);

        // Validasi input
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role'     => 'required|in:founder,manager,staff',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update data
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->checkAdmin();

        $user = User::findOrFail($id);

        // Jangan izinkan menghapus admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'Tidak dapat menghapus user admin.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }

}
