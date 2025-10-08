<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-6">
  <x-stat-card title="Total Outlet"    :value="$totalOutlet"    icon="fa-store" />
  <x-stat-card title="Total Paket"     :value="$totalPaket"     icon="fa-box-archive" />
  <x-stat-card title="Total Pengguna"  :value="$totalPengguna"  icon="fa-users-gear" />
  <x-stat-card title="Total Pelanggan" :value="$totalPelanggan" icon="fa-users" />
  <x-stat-card title="Total Transaksi" :value="$totalTransaksi" icon="fa-file-invoice-dollar" />
</div>

<x-section-card title="Grafik Transaksi 7 Hari Terakhir" class="mt-6">
  <x-chart-bar id="revenueChart" :labels="$chartLabels" :data="$chartData" label="Jumlah Transaksi" />
</x-section-card>
