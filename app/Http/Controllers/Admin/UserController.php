<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users (non-admin).
     */
    public function index()
    {
        $users = User::where('is_admin', false)
            ->orderBy('id', 'desc')
            ->paginate(12);
        return view('admin.data_siswa', compact('users'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit_siswa', compact('user'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'kelas' => 'nullable|string|max:100',
            'nomor_induk' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|string',
            'pekerjaan' => 'nullable|string|max:255',
            'domisili' => 'nullable|string|max:255',
        ]);

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Siswa dihapus.');
    }
}
