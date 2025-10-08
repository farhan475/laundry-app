<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-slate-800 leading-tight">Dashboard</h2>
  </x-slot>

  <div class="px-4 sm:px-6 lg:px-8">
    @php($role = auth()->user()->role)

    @switch($role)
      @case('admin')
        @include('dashboard.partials.admin', [
          'totalOutlet' => $totalOutlet,
          'totalPaket' => $totalPaket,
          'totalPengguna' => $totalPengguna,
          'totalPelanggan' => $totalPelanggan,
          'totalTransaksi' => $totalTransaksi,
          'chartLabels' => $chartLabels ?? [],
          'chartData' => $chartData ?? [],
        ])
      @break

      @case('kasir')
        @include('dashboard.partials.kasir', [
          'transaksiTerbaruKasir' => $transaksiTerbaruKasir
        ])
      @break

      @case('owner')
        @include('dashboard.partials.owner', [
          'transaksiHariIni' => $transaksiHariIni,
          'transaksiBulanIni' => $transaksiBulanIni,
          'pelangganBaruBulanIni' => $pelangganBaruBulanIni,
          'transaksiTerbaru' => $transaksiTerbaru,
        ])
      @break
    @endswitch
  </div>
</x-app-layout>
