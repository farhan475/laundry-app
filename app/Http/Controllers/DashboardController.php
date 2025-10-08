<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Outlet;
use App\Models\Paket;
use App\Models\User;
use App\Models\Member;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = [];

        // ===============================================
        // DATA UNTUK ADMIN
        // ===============================================
        if ($user->role == 'admin') {
            $data['totalOutlet'] = Outlet::count();
            $data['totalPaket'] = Paket::count();
            $data['totalPengguna'] = User::count();
            $data['totalPelanggan'] = Member::count();
            $data['totalTransaksi'] = Transaksi::count();

            // Data untuk grafik
            $startDate = Carbon::now()->subDays(6);
            $endDate = Carbon::now();
            $transaksiPerHari = Transaksi::select(
                DB::raw('DATE(tgl) as tanggal'),
                DB::raw('COUNT(*) as jumlah_transaksi')
            )
                ->whereBetween('tgl', [$startDate, $endDate])
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'ASC')
                ->get()
                ->pluck('jumlah_transaksi', 'tanggal');
            $dates = [];
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                $dates[$date->format('Y-m-d')] = 0;
            }
            $chartData = array_replace($dates, $transaksiPerHari->toArray());
            $data['chartLabels'] = array_map(function ($date) {
                return Carbon::parse($date)->format('d M');
            }, array_keys($chartData));
            $data['chartData'] = array_values($chartData);
        }

        // ===============================================
        // DATA UNTUK KASIR
        // ===============================================
        elseif ($user->role == 'kasir') { // <--- Kurung kurawal pembuka di baris yang sama
            $data['transaksiTerbaruKasir'] = Transaksi::where('id_user', $user->id)
                ->latest()
                ->take(5)
                ->get();
        }

        // ===============================================
        // DATA UNTUK OWNER
        // ===============================================
        elseif ($user->role == 'owner') { // <--- Kurung kurawal pembuka di baris yang sama
            $data['transaksiHariIni'] = Transaksi::whereDate('tgl', Carbon::today())->count();
            $data['transaksiBulanIni'] = Transaksi::whereMonth('tgl', Carbon::now()->month)
                ->whereYear('tgl', Carbon::now()->year)
                ->count();
            $data['pelangganBaruBulanIni'] = Member::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count();

            $data['transaksiTerbaru'] = Transaksi::with(['member', 'outlet'])
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard', $data);
    }

    public function WelcomeView()
    {
        $outlets =  Outlet::count();
        $pakets = Paket::count();
        return view('welcome.stats', $stats = compact('outlets', 'pakets'));
    }
}
