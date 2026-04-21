<html lang="id" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Katalog - Swara Aksara</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/dark-mode.css">
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <style>
        body {
            background-color: #f3f0ea !important;
        }

        /* Dark mode styles */
        .dark body {
            background-color: #1f2937 !important;
        }

        .category-card {
            transition: all 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .dark .category-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="flex min-h-screen" style="background-color: #f3f0ea;">

    @include('partials.sidebar')

            <!-- main content begins -->

    <main class="flex-1 overflow-y-auto">
        <header class="bg-white shadow-sm border-b px-8 py-6 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Jelajahi Pustaka</h1>
                    <p class="text-gray-600 mt-1">Koleksi buku terbaik untuk menunjang wawasanmu.</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="font-semibold text-gray-900">{{ Auth::user()->name ?? 'Budi Santoso' }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Member Aktif</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold text-xl overflow-hidden border-2 border-orange-600">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto {{ Auth::user()->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(Auth::user()->name ?? 'B', 0, 1)) }}
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                <a href="{{ route('kategori.show', 'novel') }}" class="category-card bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-colors duration-300">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-teal-100 rounded-full flex items-center justify-center mb-4 transition-colors duration-300">
                            <svg class="w-10 h-10 text-teal-700" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 2L14 6.5V17.5L19 13V2M6.5 5C4.55 5 2.45 5.4 1 6.5V21.16C1 21.41 1.25 21.66 1.5 21.66C1.6 21.66 1.65 21.59 1.75 21.59C3.1 20.94 5.05 20.5 6.5 20.5C8.45 20.5 10.55 20.9 12 22C13.35 21.15 15.8 20.5 17.5 20.5C19.15 20.5 20.85 20.81 22.25 21.56C22.35 21.61 22.4 21.59 22.5 21.59C22.75 21.59 23 21.34 23 21.09V6.5C22.4 6.05 21.75 5.75 21 5.5V19C19.9 18.65 18.7 18.5 17.5 18.5C15.8 18.5 13.35 19.15 12 20V6.5C10.55 5.4 8.45 5 6.5 5Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Novel</h3>
                    </div>
                </a>

                <a href="{{ route('kategori.show', 'komik') }}" class="category-card bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-colors duration-300">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mb-4 transition-colors duration-300">
                            <svg class="w-10 h-10 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,17.5C14.33,17.5 16.3,16.04 17.11,14H6.89C7.69,16.04 9.67,17.5 12,17.5M8.5,11A1.5,1.5 0 0,0 10,9.5A1.5,1.5 0 0,0 8.5,8A1.5,1.5 0 0,0 7,9.5A1.5,1.5 0 0,0 8.5,11M15.5,11A1.5,1.5 0 0,0 17,9.5A1.5,1.5 0 0,0 15.5,8A1.5,1.5 0 0,0 14,9.5A1.5,1.5 0 0,0 15.5,11M12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20M12,2C6.47,2 2,6.5 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Komik</h3>
                    </div>
                </a>

                <a href="{{ route('kategori.show', 'sejarah') }}" class="category-card bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-colors duration-300">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-teal-100 rounded-full flex items-center justify-center mb-4 transition-colors duration-300">
                            <svg class="w-10 h-10 text-teal-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4C16.41,4 20,7.59 20,12C20,16.41 16.41,20 12,20C7.59,20 4,16.41 4,12C4,7.59 7.59,4 12,4M12.5,7V12.25L17,14.92L16.25,16.15L11,13V7H12.5Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Sejarah</h3>
                    </div>
                </a>

                <a href="{{ route('kategori.show', 'bisnis') }}" class="category-card bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-colors duration-300">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mb-4 transition-colors duration-300">
                            <svg class="w-10 h-10 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20,6C20.58,6 21.05,6.2 21.42,6.59C21.8,7 22,7.45 22,8V19C22,19.55 21.8,20 21.42,20.41C21.05,20.8 20.58,21 20,21H4C3.42,21 2.95,20.8 2.58,20.41C2.2,20 2,19.55 2,19V8C2,7.45 2.2,7 2.58,6.59C2.95,6.2 3.42,6 4,6H8V4C8,3.42 8.2,2.95 8.58,2.58C8.95,2.2 9.42,2 10,2H14C14.58,2 15.05,2.2 15.42,2.58C15.8,2.95 16,3.42 16,4V6H20M4,8V19H20V8H4M14,6V4H10V6H14Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Bisnis</h3>
                    </div>
                </a>

                <a href="{{ route('kategori.show', 'biografi') }}" class="category-card bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-colors duration-300">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-teal-100 rounded-full flex items-center justify-center mb-4 transition-colors duration-300">
                            <svg class="w-10 h-10 text-teal-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,5.5A3.5,3.5 0 0,1 15.5,9A3.5,3.5 0 0,1 12,12.5A3.5,3.5 0 0,1 8.5,9A3.5,3.5 0 0,1 12,5.5M5,8C5.56,8 6.08,8.15 6.53,8.42C6.38,9.85 6.8,11.27 7.66,12.38C7.16,13.34 6.16,14 5,14A3,3 0 0,1 2,11A3,3 0 0,1 5,8M19,8A3,3 0 0,1 22,11A3,3 0 0,1 19,14C17.84,14 16.84,13.34 16.34,12.38C17.2,11.27 17.62,9.85 17.47,8.42C17.92,8.15 18.44,8 19,8M5.5,18.25C5.5,16.18 8.41,14.5 12,14.5C15.59,14.5 18.5,16.18 18.5,18.25V20H5.5V18.25M0,20V18.5C0,17.11 1.89,15.94 4.45,15.6C3.86,16.28 3.5,17.22 3.5,18.25V20H0M24,20H20.5V18.25C20.5,17.22 20.14,16.28 19.55,15.6C22.11,15.94 24,17.11 24,18.5V20Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Biografi</h3>
                    </div>
                </a>

                <a href="{{ route('kategori.show', 'teknologi') }}" class="category-card bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-colors duration-300">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mb-4 transition-colors duration-300">
                            <svg class="w-10 h-10 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21,16H3V4H21M21,2H3C1.89,2 1,2.89 1,4V16A2,2 0 0,0 3,18H10V20H8V22H16V20H14V18H21A2,2 0 0,0 23,16V4C23,2.89 22.1,2 21,2Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Teknologi</h3>
                    </div>
                </a>

            </div>
        </div>
    </main>

    @include('partials.device-mode-toggle')

</body>
</html>
