<?php

// app/Http/Controllers/LaporanController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi; // Sesuaikan dengan nama model Transaksi Anda
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel; // Import facade untuk maatwebsite/excel
use App\Exports\TransaksiExport; // Kita akan buat file ini nanti
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan dengan data yang difilter.
     */
    public function index(Request $request)
    {
        // Ambil tanggal awal dan akhir dari request, atau set default
        $tanggal_awal = $request->input('tanggal_awal', Carbon::now()->startOfMonth()->toDateString());
        $tanggal_akhir = $request->input('tanggal_akhir', Carbon::now()->endOfMonth()->toDateString());

        // Ambil data transaksi berdasarkan rentang tanggal
        $transaksis = Transaksi::whereBetween('tgl', [$tanggal_awal, $tanggal_akhir])
            ->with('member') // Eager loading untuk relasi member
            ->orderBy('tgl', 'asc')
            ->get();

        return view('laporan.index', compact('transaksis', 'tanggal_awal', 'tanggal_akhir'));
    }

    /**
     * Generate laporan dalam format PDF.
     */
    public function generatePDF(Request $request)
    {
        $tanggal_awal = $request->input('tanggal_awal');
        $tanggal_akhir = $request->input('tanggal_akhir');

        $transaksis = Transaksi::whereBetween('tgl', [$tanggal_awal, $tanggal_akhir])
            ->with('member')
            ->orderBy('tgl', 'asc')
            ->get();

        // Data yang akan dikirim ke view PDF
        $data = [
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir,
            'transaksis' => $transaksis
        ];

        // Load view dan data, lalu generate PDF
        $pdf = PDF::loadView('laporan.pdf', $data);

        // Download file PDF
        return $pdf->download('laporan-transaksi-' . $tanggal_awal . '-sd-' . $tanggal_akhir . '.pdf');
    }

    /**
     * Generate laporan dalam format Excel.
     */
    public function generateExcel(Request $request)
    {
        $tanggal_awal = $request->input('tanggal_awal');
        $tanggal_akhir = $request->input('tanggal_akhir');

        // Download file Excel menggunakan class Export yang sudah kita buat
        return Excel::download(new TransaksiExport($tanggal_awal, $tanggal_akhir), 'laporan-transaksi-' . $tanggal_awal . '-sd-' . $tanggal_akhir . '.xlsx');
    }
}