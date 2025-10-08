<x-section-card class="mb-6">
  <h3 class="text-2xl font-bold text-slate-800">
    Selamat Datang, {{ strtok(auth()->user()->nama ?? auth()->user()->name, ' ') }}!
  </h3>
  <p class="mt-2 text-slate-600">Siap untuk melayani pelanggan hari ini?</p>
</x-section-card>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
  <x-cta-card :href="route('transaksi.create')" title="Entri Transaksi Baru"
              desc="Klik di sini untuk membuat transaksi laundry baru." />
  <x-cta-card :href="route('pelanggan.index')" title="Data Pelanggan"
              desc="Klik di sini untuk mengelola data pelanggan." />
</div>

<x-section-card>
  <h3 class="font-semibold text-lg text-slate-800 mb-4">5 Transaksi Terakhir Anda</h3>
  <x-table-transaksi :items="$transaksiTerbaruKasir" />
</x-section-card>
