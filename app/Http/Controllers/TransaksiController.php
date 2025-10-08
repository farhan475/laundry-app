<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\Paket;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar semua transaksi.
     */
    public function index()
    {
        // Ambil data transaksi diurutkan dari yang terbaru
        $transaksis = Transaksi::orderBy('created_at', 'desc')->get();
        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Menampilkan form untuk membuat transaksi baru.
     */
    public function create()
    {
        // Ambil data pelanggan dan paket untuk ditampilkan di form
        $members = Member::all();
        $pakets = Paket::all();
        return view('transaksi.create', compact('members', 'pakets'));
    }

    /**
     * Menyimpan data transaksi baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data dasar
        $request->validate([
            'id_member' => 'required|exists:tb_member,id',
            'batas_waktu' => 'required|date',
            'diskon' => 'nullable|numeric|min:0',
            'pajak' => 'nullable|numeric|min:0',
            'biaya_tambahan' => 'nullable|numeric|min:0',
            'pakets' => 'required|array|min:1', // Pastikan minimal ada 1 paket dipilih
            'pakets.*.id' => 'required|exists:tb_paket,id',
            'pakets.*.qty' => 'required|numeric|min:1',
        ]);

        // Mulai transaksi database
        DB::beginTransaction();
        try {
            // 1. Simpan data ke tabel 'tb_transaksi'
            $transaksi = Transaksi::create([
                'id_outlet' => Auth::user()->id_outlet,
                'kode_invoice' => 'INV-' . time(), // Kode invoice sederhana
                'id_member' => $request->id_member,
                'tgl' => Carbon::now(),
                'batas_waktu' => $request->batas_waktu,
                'tgl_bayar' => null, // Awalnya belum dibayar
                'biaya_tambahan' => $request->biaya_tambahan ?? 0,
                'diskon' => $request->diskon ?? 0,
                'pajak' => $request->pajak ?? 0,
                'status' => 'baru',
                'dibayar' => 'belum_dibayar',
                'id_user' => Auth::id(),
            ]);

            // 2. Simpan data detail ke tabel 'tb_detail_transaksi'
            foreach ($request->pakets as $paketData) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id,
                    'id_paket' => $paketData['id'],
                    'qty' => $paketData['qty'],
                    'keterangan' => $paketData['keterangan'] ?? null,
                ]);
            }

            // Jika semua berhasil, commit transaksi
            DB::commit();

            return redirect()->route('transaksi.index')->with('success', 'Transaksi baru berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Jika ada error, rollback semua query
            DB::rollBack();
            // Tampilkan pesan error
            return back()->with('error', 'Terjadi kesalahan saat menyimpan transaksi: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Transaksi $transaksi)
    {
        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Mengupdate status transaksi.
     */
    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate(['status' => 'required|in:baru,proses,selesai,diambil']);

        $updateData = ['status' => $request->status];

        // Jika status diubah menjadi 'diambil', update juga tanggal bayar jika belum dibayar
        if ($request->status == 'diambil' && $transaksi->dibayar == 'belum_dibayar') {
            $updateData['dibayar'] = 'dibayar';
            $updateData['tgl_bayar'] = Carbon::now();
        }

        $transaksi->update($updateData);

        return redirect()->route('transaksi.show', $transaksi)->with('success', 'Status transaksi berhasil diupdate!');
    }

    public function tandaiLunas(Transaksi $transaksi)  // <-- INI METHOD YANG HILANG
    {
        // 1. Update status pembayaran menjadi 'dibayar'
        $transaksi->dibayar = 'dibayar';

        // 2. Catat tanggal pembayaran saat ini
        $transaksi->tgl_bayar = Carbon::now();

        // 3. Simpan perubahan ke database
        $transaksi->save();

        // 4. Redirect kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Transaksi ' . $transaksi->kode_invoice . ' berhasil ditandai lunas.');
    }

    // Nanti bisa ditambahkan method untuk detail, update status, dll.

    public function invoice(Transaksi $transaksi)
    {
        $this->loadInvoiceRelations($transaksi);

        $inv   = $transaksi->kode_invoice ?? "INV-{$transaksi->id}";
        $actor = strtolower(Auth::user()?->role ?? (Auth::user()?->nama ?? 'user'));

        $pdf = Pdf::loadView('transaksi.invoice-pdf', ['trx' => $transaksi, 'inv' => $inv])
            ->setPaper('A5', 'portrait')
            ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true, 'defaultFont' => 'DejaVu Sans']);

        ActivityLog::create([
            'id_user'    => Auth::id(),
            'action'     => 'custom',
            'ip'         => request()->ip(),
            'user_agent' => request()->userAgent(),
            'message'    => "{$actor} mencetak invoice {$inv}",
        ]);

        return $pdf->stream($inv . '.pdf');
    }

    public function invoiceDownload(Transaksi $transaksi)
    {
        $this->loadInvoiceRelations($transaksi);

        $inv = $transaksi->kode_invoice ?? "INV-{$transaksi->id}";
        $pdf = Pdf::loadView('transaksi.invoice-pdf', ['trx' => $transaksi, 'inv' => $inv])
            ->setPaper('A5', 'portrait')
            ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true, 'defaultFont' => 'DejaVu Sans']);

        return $pdf->download($inv . '.pdf'); // download, bukan stream
    }

    private function loadInvoiceRelations(Transaksi $transaksi): void
    {
        $transaksi->load([
            'member' => fn($q) => $q->select('id', 'nama', 'alamat', 'tlp'),
            'detailTransaksi' => fn($q) => $q->select('id', 'id_transaksi', 'id_paket', 'qty')
                ->with('paket:id,nama_paket,satuan'),
        ]);
    }
}
