<?php

namespace App\Http\Controllers;

use App\Models\Outlet; // <-- Jangan lupa import Model Outlet
use Illuminate\Http\Request;

class OutletController extends Controller
{
    /**
     * Menampilkan halaman daftar semua outlet (Read).
     */
    public function index()
    {
        // 1. Ambil semua data dari tabel 'tb_outlet'
        $outlets = Outlet::all();

        // 2. Kirim data tersebut ke view 'outlet.index'
        return view('outlet.index', compact('outlets'));
    }

    /**
     * Menampilkan form untuk membuat outlet baru (Create).
     */
    public function create()
    {
        // Cukup tampilkan view-nya saja
        return view('outlet.create');
    }

    /**
     * Menyimpan data outlet baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi data yang masuk
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'tlp' => 'required|numeric|min:15',
        ]);

        // 2. Jika validasi berhasil, simpan data ke database
        Outlet::create($validatedData);

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('outlet.index')->with('success', 'Outlet baru berhasil ditambahkan!');
    }


    /**
     * Menampilkan form untuk mengedit outlet (Update).
     */
    public function edit(Outlet $outlet) // <- Ini menggunakan Route Model Binding
    {
        // Langsung kirim data outlet yang mau diedit ke view
        return view('outlet.edit', compact('outlet'));
    }

    /**
     * Mengupdate data outlet di database.
     */
    public function update(Request $request, Outlet $outlet)
    {
        // 1. Validasi data
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'tlp' => 'required|numeric|min:15',
        ]);

        // 2. Update data di database
        $outlet->update($validatedData);

        // 3. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('outlet.index')->with('success', 'Data outlet berhasil diupdate!');
    }

    /**
     * Menghapus data outlet dari database (Delete).
     */
    public function destroy(Outlet $outlet)
    {
        // Hapus data
        $outlet->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('outlet.index')->with('success', 'Outlet berhasil dihapus!');
    }
}