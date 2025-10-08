<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Laundry</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        // Palet warna Cream & Olive
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Poppins', 'sans-serif'],
                    },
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

<body class="bg-gray-200 flex items-center justify-center min-h-screen p-4">

    <!-- [DIGEDEIN] Container Utama lebih lebar (max-w-5xl) dan lebih tinggi (min-h-[600px]) -->
    <div class="relative w-full max-w-5xl min-h-[600px] bg-brand-cream rounded-[2.5rem] shadow-2xl overflow-hidden">
        <div class="absolute inset-0 grid grid-cols-1 lg:grid-cols-2">

            <!-- Kolom Kiri: Form Login -->
            <div class="flex flex-col items-center justify-center p-10 sm:p-16 text-center">
                <div class="w-full max-w-sm">
                    <!-- [DIGEDEIN] Judul lebih besar (text-5xl) -->
                    <h2 class="text-5xl font-bold text-brand-text mb-8">Login</h2>

                    @if ($errors->any())
                        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-left"
                            role="alert">
                            <strong class="font-bold">Oops!</strong>
                            <span class="block sm:inline">{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <!-- [DIGEDEIN] Jarak antar input lebih besar (space-y-5) -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf
                        <!-- [DIGEDEIN] Input lebih tinggi (py-4) dan teks lebih besar (text-lg) -->
                        <input id="username" type="text" name="username" placeholder="Username"
                            value="{{ old('username') }}" required autofocus
                            class="w-full px-5 py-4 bg-brand-cream-dark border border-transparent rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-brand-olive transition-all duration-300">

                        <!-- [DIGEDEIN] Input lebih tinggi (py-4) dan teks lebih besar (text-lg) -->
                        <input id="password" type="password" name="password" placeholder="Password" required
                            class="w-full px-5 py-4 bg-brand-cream-dark border border-transparent rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-brand-olive transition-all duration-300">

                        <div class="pt-4">
                            <!-- [DIGEDEIN] Tombol lebih tinggi (py-4), teks lebih besar (text-lg), dan padding horizontal lebih banyak (px-12) -->
                            <button type="submit"
                                class="px-12 py-4 border border-transparent rounded-full shadow-sm font-semibold text-lg text-white bg-brand-olive hover:bg-brand-olive-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-olive transition-transform transform hover:scale-105 duration-300">
                                LOG IN
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Kolom Kanan: Panel Overlay -->
            <div class="hidden lg:flex flex-col items-center justify-center text-center text-white p-12 bg-brand-olive">
                <!-- [DIGEDEIN] Judul lebih besar (text-5xl) -->
                <h2 class="text-5xl font-bold">Halo, Kembali!</h2>
                <!-- [DIGEDEIN] Teks paragraf lebih besar (text-lg) -->
                <p class="mt-4 max-w-xs text-lg text-gray-200">
                    Masuk dan lanjutkan manajemen laundry Anda dengan mudah dan efisien.
                </p>
                <div class="mt-8">
                    <!-- [DIGEDEIN] Tombol lebih tinggi (py-4), teks lebih besar (text-lg), dan padding horizontal lebih banyak (px-12) -->
                    <a href="{{ route('welcome.stats') }}"
                        class="px-12 py-4 border-2 border-white rounded-full font-semibold text-lg hover:bg-white hover:text-brand-olive transition-colors duration-300">
                        SELAMAT DATANG
                    </a>
                </div>
            </div>

        </div>
    </div>

</body>

</html>