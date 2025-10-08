<!-- resources/views/welcome/stats.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Selamat Datang - Statistik</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { 'sans': ['Poppins','sans-serif'] },
          colors: {
            'brand-cream': '#F5EFE6',
            'brand-cream-dark': '#EAE3D2',
            'brand-olive': '#557153',
            'brand-olive-dark': '#435942',
            'brand-text': '#3D403A'
          }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen bg-gray-200 flex items-center justify-center p-6">

  <div class="w-full max-w-5xl bg-brand-cream rounded-[2.5rem] shadow-2xl overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2">
      <!-- Kiri: Hero -->
      <div class="bg-brand-olive text-white p-10 lg:p-14 flex flex-col justify-center">
        <h1 class="text-4xl lg:text-5xl font-bold">Selamat Datang</h1>
        <p class="mt-4 text-gray-100 text-lg">
          Ringkasan outlet dan paket laundry yang tersedia.
        </p>
        <div class="mt-8">
          <a href="{{ route('login') }}"
             class="px-10 py-3 border-2 border-white rounded-full font-semibold hover:bg-white hover:text-brand-olive transition">
             Kembali ke Login
          </a>
        </div>
      </div>

      <!-- Kanan: Stats -->
      <div class="p-10 lg:p-14">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="bg-white rounded-2xl shadow p-8 text-center">
            <div class="text-sm uppercase tracking-wider text-gray-500">Jumlah Outlet</div>
            <div class="mt-3 text-5xl font-bold text-brand-text">{{ $outlets }}</div>
          </div>
          <div class="bg-white rounded-2xl shadow p-8 text-center">
            <div class="text-sm uppercase tracking-wider text-gray-500">Paket Laundry</div>
            <div class="mt-3 text-5xl font-bold text-brand-text">{{ $pakets }}</div>
          </div>
        </div>

        <div class="mt-10 bg-brand-cream-dark rounded-2xl p-6">
          <h2 class="text-xl font-semibold text-brand-text">Info</h2>
          <ul class="mt-3 text-brand-text/80 list-disc list-inside space-y-1">
            <li>Data realtime dari database</li>
            <li>Cache 60 detik untuk efisiensi</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
