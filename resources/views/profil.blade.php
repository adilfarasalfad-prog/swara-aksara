<html lang="id" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kartu Member - EduInv</title>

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
        .info-box {
            transition: all 0.2s ease;
        }
        .info-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden" style="background-color: #f3f0ea;">

    <aside class="w-64 bg-white shadow-lg flex flex-col">
        <div class="p-6 border-b">
            <div class="flex items-center gap-2">
                <div class="bg-teal-700 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M6 2C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2H6M6 4H13V9H18V20H6V4M8 12V14H16V12H8M8 16V18H13V16H8Z"/></svg>
                </div>
                <h1 class="text-xl font-bold text-gray-800">EduInv</h1>
            </div>
        </div>

        <nav class="flex-1 py-6 px-4 space-y-2">
            <a href="{{ route('katalog') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('katalog') || request()->is('kategori/*') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4 6H2V20C2 21.1 2.9 22 4 22H18V20H4V6M20 2H8C6.9 2 6 2.9 6 4V16C6 17.1 6.9 18 8 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2M20 16H8V4H20V16M10 9H18V11H10V9M10 12H14V14H10V12Z"/></svg>
                <span class="font-medium">Katalog</span>
            </a>
            <a href="{{ route('riwayat') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('riwayat') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5,8H12V13L16.28,15.54L17,14.33L13.5,12.25V8M13,3A9,9 0 0,0 4,12H1L4.96,16.03L9,12H6A7,7 0 0,1 13,5A7,7 0 0,1 20,12A7,7 0 0,1 13,19C11.07,19 9.32,18.21 8.06,16.94L6.64,18.36C8.27,20 10.5,21 13,21A9,9 0 0,0 22,12A9,9 0 0,0 13,3"/></svg>
                <span class="font-medium">Riwayat</span>
            </a>
            <a href="{{ route('profil') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('profil') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/></svg>
                <span class="font-medium">Profil Saya</span>
            </a>
            <a href="{{ route('keranjang') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('keranjang') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7,18C5.9,18 5,18.9 5,20A2,2 0 0,0 7,22A2,2 0 0,0 9,20C9,18.9 8.1,18 7,18M1,2V4H3L6.6,11.59L5.24,14.04C5.09,14.32 5,14.65 5,15A2,2 0 0,0 7,17H19V15H7.42A0.25,0.25 0 0,1 7.17,14.75C7.17,14.7 7.18,14.66 7.2,14.63L8.1,13H15.55C16.3,13 16.96,12.58 17.3,11.97L20.88,5.5C20.95,5.34 21,5.17 21,5A1,1 0 0,0 20,4H5.21L4.27,2M17,18C15.9,18 15,18.9 15,20A2,2 0 0,0 17,22A2,2 0 0,0 19,20C19,18.9 18.1,18 17,18Z"/></svg>
                <span class="font-medium">Keranjang</span>
            </a>
        </nav>

        <div class="p-4 border-t space-y-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg text-orange-600 hover:bg-orange-50 w-full transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M16,17V14H9V10H16V7L21,12L16,17M14,2A2,2 0 0,1 16,4V6H14V4H5V20H14V18H16V20A2,2 0 0,1 14,22H5A2,2 0 0,1 3,20V4A2,2 0 0,1 5,2H14Z"/></svg>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto">
        <header class="px-8 py-6">
            <h1 class="text-3xl font-bold text-gray-900">Kartu Member</h1>
            <p class="text-gray-600 mt-1">Informasi identitas keanggotaan Anda.</p>
        </header>

        <div class="p-8 max-w-3xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <!-- teal header -->
                <div class="bg-teal-800 text-white px-10 py-12 text-center">
                    <div class="w-32 h-32 bg-white rounded-full mx-auto flex items-center justify-center text-teal-800 text-4xl font-bold overflow-hidden border-4 border-teal-600">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto Profil" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(Auth::user()->name ?? 'M',0,1)) }}
                        @endif
                    </div>
                    <h2 class="mt-4 text-2xl font-bold">{{ Auth::user()->name ?? 'Member' }}</h2>
                    <p class="text-teal-300">{{ '@' . (Auth::user()->username ?? strtolower(str_replace(' ', '', Auth::user()->name ?? 'member'))) }}</p>
                </div>

                <div class="p-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="info-box bg-gray-50 rounded-lg p-4 flex items-center gap-4">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/></svg>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">No. Pelanggan</p>
                            <p class="font-bold text-gray-900">{{ Auth::user()->nomor_induk ?? 'PLG-2026-000' }}</p>
                        </div>
                    </div>

                    <div class="info-box bg-gray-50 rounded-lg p-4 flex items-center gap-4">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/></svg>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Domisili / Kota</p>
                            <p class="font-bold text-gray-900">{{ Auth::user()->domisili ?? 'Unknown' }}</p>
                        </div>
                    </div>

                    <div class="info-box bg-gray-50 rounded-lg p-4 flex items-center gap-4">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Jenis Kelamin</p>
                            <p class="font-bold text-gray-900">{{ Auth::user()->jenis_kelamin ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="info-box bg-gray-50 rounded-lg p-4 flex items-center gap-4">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Pekerjaan / Status</p>
                            <p class="font-bold text-gray-900">{{ Auth::user()->pekerjaan ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="px-8 pb-8">
                    <a href="{{ route('profil.edit') }}" class="inline-block w-full text-center py-3 border-2 border-teal-800 text-teal-800 rounded-lg font-semibold hover:bg-teal-50 transition-colors">Edit Informasi Akun</a>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
