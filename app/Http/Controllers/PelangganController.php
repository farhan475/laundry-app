<?php

namespace App\Http\Controllers;

// Import Model yang akan kita gunakan
use App\Models\Member;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Menampilkan halaman daftar semua pelanggan (Read).
     * Method ini dipanggil untuk route 'pelanggan.index'.
     */
    public function index()
    {
        // 1. Mengambil semua data dari tabel member (pelanggan)
        $pelanggans = Member::all();

        // 2. Mengirim data tersebut ke file view 'pelanggan.index'
        return view('pelanggan.index', compact('pelanggans'));
    }

    /**
     * Menampilkan form untuk membuat pelanggan baru (Create).
     * Method ini dipanggil untuk route 'pelanggan.create'.
     */
    public function create()
    {
        // Hanya perlu menampilkan halaman form-nya
        return view('pelanggan.create');
    }

    /**
     * Menyimpan data pelanggan baru yang dikirim dari form ke database.
     * Method ini dipanggil untuk route 'pelanggan.store'.
     */
    public function store(Request $request)
    {
        // 1. Validasi data yang masuk dari form
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tlp' => 'required|string|max:15',
        ]);

        // 2. Jika validasi berhasil, simpan data ke database menggunakan Model Member
        Member::create($validatedData);

        // 3. Alihkan (redirect) kembali ke halaman daftar pelanggan dengan pesan sukses
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan data seorang pelanggan di form edit.
     * Method ini dipanggil untuk route 'pelanggan.edit'.
     * Laravel secara otomatis akan mencari data Member berdasarkan {pelanggan} dari URL.
     */
    public function edit(Member $pelanggan)
    {
        // Kirim data pelanggan yang ingin diedit ke file view 'pelanggan.edit'
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Mengupdate data pelanggan di database.
     * Method ini dipanggil untuk route 'pelanggan.update'.
     */
    public function update(Request $request, Member $pelanggan)
    {
        // 1. Validasi data yang masuk
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tlp' => 'required|string|max:15',
        ]);

        // 2. Update data pelanggan yang ada dengan data baru yang sudah divalidasi
        $pelanggan->update($validatedData);

        // 3. Redirect kembali ke halaman daftar pelanggan dengan pesan sukses
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diupdate!');
    }

    /**
     * Menghapus data pelanggan dari database (Delete).
     * Method ini dipanggil untuk route 'pelanggan.destroy'.
     */
    public function destroy(Member $pelanggan)
    {
        // Hapus data pelanggan dari database
        $pelanggan->delete();

        // Redirect kembali ke halaman daftar pelanggan dengan pesan sukses
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus!');
    }
}