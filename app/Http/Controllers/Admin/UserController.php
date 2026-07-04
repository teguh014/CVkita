<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Admin\UserController: CRUD manajemen pengguna oleh admin.
 * Fitur: Lihat daftar user, edit data user, hapus user.
 */
class UserController extends Controller
{
    /**
     * Tampilkan daftar semua user (kecuali admin yang sedang login).
     */
    public function index(Request $request)
    {
        // Ambil query pencarian jika ada
        $search = $request->get('search');

        $users = User::where('role', 'user')
            ->when($search, function ($query) use ($search) {
                // Filter berdasarkan nama atau email
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->withCount('cvProfile') // Hitung jumlah CV per user
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users', 'search'));
    }

    /**
     * Tampilkan form edit data user.
     * Parameter: $cp = primary key user (id)
     */
    public function edit(string $cp)
    {
        // Cari user berdasarkan cp (id), atau tampilkan 404 jika tidak ada
        $user = User::findOrFail($cp);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Simpan perubahan data user ke database.
     * Parameter: $cp = primary key user (id)
     */
    public function update(Request $request, string $cp)
    {
        $user = User::findOrFail($cp);

        // Validasi input
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'  => 'required|in:admin,user',
            // Password hanya divalidasi jika diisi
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update data user
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Data user '{$user->name}' berhasil diperbarui.");
    }

    /**
     * Hapus user beserta data CV-nya (cascade delete via DB).
     * Parameter: $cp = primary key user (id)
     */
    public function destroy(string $cp)
    {
        $user = User::findOrFail($cp);
        $userName = $user->name;

        // Hapus user (data CV otomatis terhapus via cascade)
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$userName}' berhasil dihapus.");
    }
}
