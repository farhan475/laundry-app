<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan halaman daftar semua pengguna (Read).
     */
    public function index()
    {
        // Ambil semua data user
        $users = User::all();
        // Kirim data ke view
        return view('pengguna.index', compact('users'));
    }

    /**
     * Menampilkan form untuk membuat pengguna baru (Create).
     */
    public function create()
    {
        // Ambil data outlet untuk dropdown
        $outlets = Outlet::all();
        return view('pengguna.create', compact('outlets'));
    }

    /**
     * Menyimpan data pengguna baru ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:30|unique:tb_user',
            'password' => 'required|string|min:6',
            'id_outlet' => 'required|exists:tb_outlet,id',
            'role' => 'required|in:admin,kasir,owner',
        ]);

        $validatedData['password'] = Hash::make($request->password);

        User::create($validatedData);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit pengguna (Update).
     */
    public function edit(User $pengguna)
    {
        $outlets = Outlet::all();
        return view('pengguna.edit', compact('pengguna', 'outlets'));
    }

    /**
     * Mengupdate data pengguna di database.
     */
    public function update(Request $request, User $pengguna)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:30|unique:tb_user,username,' . $pengguna->id,
            'id_outlet' => 'required|exists:tb_outlet,id',
            'role' => 'required|in:admin,kasir,owner',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:6']);
            $validatedData['password'] = Hash::make($request->password);
        }

        $pengguna->update($validatedData);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diupdate!');
    }

    /**
     * Menghapus data pengguna dari database (Delete).
     */
    public function destroy(User $pengguna)
    {
        if (auth()->user()->id == $pengguna->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $pengguna->delete();
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus!');
    }
}