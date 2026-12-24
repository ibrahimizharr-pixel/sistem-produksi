<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->orderBy('id')->get();
        $roles = DB::table('roles')->orderBy('id')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:4'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
            'is_active' => true,
        ]);

        AuditLogger::log('create', 'user', $user->id, null, [
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        $old = ['role_id' => $user->role_id];
        $payload = ['role_id' => $data['role_id']];
        $passwordChanged = false;

        if (!empty($data['password'])) {
            $payload['password_hash'] = Hash::make($data['password']);
            $passwordChanged = true;
        }

        $user->update($payload);

        AuditLogger::log('update', 'user', $user->id, $old, [
            'role_id' => (int) $data['role_id'],
            'password_changed' => $passwordChanged,
        ]);

        return back()->with('success', "Data pengguna {$user->name} diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Tidak bisa menghapus akun yang sedang login.']);
        }

        $old = [
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
        ];
        $id = $user->id;
        $user->delete();

        AuditLogger::log('delete', 'user', $id, $old, null);

        return back()->with('success', 'Pengguna dihapus.');
    }
}