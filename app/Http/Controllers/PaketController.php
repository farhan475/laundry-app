<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Outlet; // Kita butuh ini untuk menampilkan pilihan outlet
use Illuminate\Http\Request;

class PaketController extends Controller
{
    /**
     * Menampilkan halaman daftar semua paket.
     */
    public function index()
    {
        $pakets = Paket::all();
        return view('paket.index', compact('pakets'));
    }

    /**
     * Menampilkan form untuk membuat paket baru.
     */
    public function create()
    {
        // Ambil semua data outlet untuk ditampilkan di dropdown
        $outlets = Outlet::all();
        return view('paket.create', compact('outlets'));
    }

    /**
     * Menyimpan data paket baru ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id',
            'jenis' => 'required|in:kiloan,selimut,bed_cover,kaos,lain',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|integer',
        ]);

        Paket::create($validatedData);

        return redirect()->route('paket.index')->with('success', 'Paket baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit paket.
     */
    public function edit(Paket $paket)
    {
        $outlets = Outlet::all();
        return view('paket.edit', compact('paket', 'outlets'));
    }

    /**
     * Mengupdate data paket di database.
     */
    public function update(Request $request, Paket $paket)
    {
        $validatedData = $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id',
            'jenis' => 'required|in:kiloan,selimut,bed_cover,kaos,lain',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|integer',
        ]);

        $paket->update($validatedData);

        return redirect()->route('paket.index')->with('success', 'Data paket berhasil diupdate!');
    }

    /**
     * Menghapus data paket dari database.
     */
    public function destroy(Paket $paket)
    {
        $paket->delete();
        return redirect()->route('paket.index')->with('success', 'Paket berhasil dihapus!');
    }
}