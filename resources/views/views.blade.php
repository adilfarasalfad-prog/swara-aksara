<html lang="id" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profil Saya - EduInv</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/dark-mode.css">
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <script>
        // Ensure light mode is default display
        document.documentElement.classList.remove('dark');

        // Dark Mode Script - Light mode is default
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <style>
        .sidebar-active {
            background-color: #0f766e;
            color: white;
        }

        .sidebar-item {
            transition: all 0.3s ease;
        }

        .sidebar-item:hover {
            background-color: #f0f0f0;
        }

        .dark .sidebar-item:hover {
            background-color: #374151;
        }

        /* Dark mode toggle animation */
        .toggle-checkbox:checked {
            right: 0;
            border-color: #0f766e;
        }

        .toggle-checkbox:checked + .toggle-label {
            background-color: #0f766e;
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden transition-colors duration-300" style="background-color: #f3f0ea;">

    <!-- Sidebar -->
    <aside class="w-64 bg-white dark:bg-gray-800 shadow-lg flex flex-col transition-colors duration-300">
        <!-- Logo -->
        <div class="p-6 border-b dark:border-gray-700">
            <div class="flex items-center gap-2">
                <div class="bg-teal-700 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 2C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2H6M6 4H13V9H18V20H6V4M8 12V14H16V12H8M8 16V18H13V16H8Z"/>
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">EduInv</h1>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 py-6 px-4 space-y-2">
            <a href="{{ route('katalog') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M4 6H2V20C2 21.1 2.9 22 4 22H18V20H4V6M20 2H8C6.9 2 6 2.9 6 4V16C6 17.1 6.9 18 8 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2M20 16H8V4H20V16M10 9H18V11H10V9M10 12H14V14H10V12Z"/>
                </svg>
                <span class="font-medium">Katalog</span>
            </a>

            <a href="{{ route('riwayat') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M13.5,8H12V13L16.28,15.54L17,14.33L13.5,12.25V8M13,3A9,9 0 0,0 4,12H1L4.96,16.03L9,12H6A7,7 0 0,1 13,5A7,7 0 0,1 20,12A7,7 0 0,1 13,19C11.07,19 9.32,18.21 8.06,16.94L6.64,18.36C8.27,20 10.5,21 13,21A9,9 0 0,0 22,12A9,9 0 0,0 13,3"/>
                </svg>
                <span class="font-medium">Riwayat</span>
            </a>

            <a href="{{ route('profil') }}" class="sidebar-item sidebar-active flex items-center gap-3 px-4 py-3 rounded-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/>
                </svg>
                <span class="font-medium">Profil Saya</span>
            </a>

            <a href="{{ route('keranjang') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M7,18C5.9,18 5,18.9 5,20A2,2 0 0,0 7,22A2,2 0 0,0 9,20C9,18.9 8.1,18 7,18M1,2V4H3L6.6,11.59L5.24,14.04C5.09,14.32 5,14.65 5,15A2,2 0 0,0 7,17H19V15H7.42A0.25,0.25 0 0,1 7.17,14.75C7.17,14.7 7.18,14.66 7.2,14.63L8.1,13H15.55C16.3,13 16.96,12.58 17.3,11.97L20.88,5.5C20.95,5.34 21,5.17 21,5A1,1 0 0,0 20,4H5.21L4.27,2M17,18C15.9,18 15,18.9 15,20A2,2 0 0,0 17,22A2,2 0 0,0 19,20C19,18.9 18.1,18 17,18Z"/>
                </svg>
                <span class="font-medium">Keranjang</span>
            </a>
        </nav>

        <!-- Logout Button -->
        <div class="p-4 border-t dark:border-gray-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg text-orange-600 dark:text-orange-400 hover:bg-orange-50 dark:hover:bg-gray-700 w-full transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16,17V14H9V10H16V7L21,12L16,17M14,2A2,2 0 0,1 16,4V6H14V4H5V20H14V18H16V20A2,2 0 0,1 14,22H5A2,2 0 0,1 3,20V4A2,2 0 0,1 5,2H14Z"/>
                    </svg>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto dark:bg-gray-900">
        <!-- Header -->
        <header class="bg-white dark:bg-gray-800 shadow-sm border-b dark:border-gray-700 px-8 py-6 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Kartu Member</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Informasi keanggotaan perpustakaan.</p>
                </div>

                <!-- User Profile -->
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name ?? 'Budi Santoso' }}</p>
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

        <!-- Profile Content -->
        <div class="p-8 max-w-4xl mx-auto">
            <!-- Profile Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden transition-colors duration-300">

                <!-- Profile Header -->
                <div class="bg-gradient-to-r from-teal-700 to-teal-600 dark:from-teal-800 dark:to-teal-700 p-8 text-center">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center text-teal-700 font-bold text-4xl mx-auto mb-4 shadow-lg overflow-hidden border-4 border-teal-600">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto {{ Auth::user()->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(Auth::user()->name ?? 'B', 0, 1)) }}
                        @endif
                    </div>
                    <h2 class="text-2xl font-bold text-white">{{ Auth::user()->name ?? 'Budi Santoso' }}</h2>
                    <p class="text-teal-100 mt-1">{{ '@' . (Auth::user()->username ?? 'budi') }}</p>
                </div>

                <!-- Profile Info Grid -->
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                        <!-- No. Pelanggan -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-xl border border-gray-200 dark:border-gray-600 transition-colors duration-300">
                            <div class="flex items-start gap-4">
                                <div class="bg-teal-100 dark:bg-teal-900 p-3 rounded-lg">
                                    <svg class="w-6 h-6 text-teal-700 dark:text-teal-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20M10,19L12,15H9V10L7,14H10V19Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold mb-1">No. Pelanggan</p>
                                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ Auth::user()->nomor_induk ?? 'PLG-2024-2' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Domisili -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-xl border border-gray-200 dark:border-gray-600 transition-colors duration-300">
                            <div class="flex items-start gap-4">
                                <div class="bg-teal-100 dark:bg-teal-900 p-3 rounded-lg">
                                    <svg class="w-6 h-6 text-teal-700 dark:text-teal-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12,11.5A2.5,2.5 0 0,1 9.5,9A2.5,2.5 0 0,1 12,6.5A2.5,2.5 0 0,1 14.5,9A2.5,2.5 0 0,1 12,11.5M12,2A7,7 0 0,0 5,9C5,14.25 12,22 12,22C12,22 19,14.25 19,9A7,7 0 0,0 12,2Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold mb-1">Domisili</p>
                                    <p class="text-lg font-bold text-gray-900 dark:text-white">Jakarta Selatan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-xl border border-gray-200 dark:border-gray-600 transition-colors duration-300">
                            <div class="flex items-start gap-4">
                                <div class="bg-teal-100 dark:bg-teal-900 p-3 rounded-lg">
                                    <svg class="w-6 h-6 text-teal-700 dark:text-teal-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M9,9C10.29,9 11.5,9.41 12.47,10.11L17.58,5H13V3H21V11H19V6.41L13.89,11.5C14.59,12.5 15,13.7 15,15A6,6 0 0,1 9,21A6,6 0 0,1 3,15A6,6 0 0,1 9,9M9,11A4,4 0 0,0 5,15A4,4 0 0,0 9,19A4,4 0 0,0 13,15A4,4 0 0,0 9,11Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold mb-1">Jenis Kelamin</p>
                                    <p class="text-lg font-bold text-gray-900 dark:text-white">Laki-laki</p>
                                </div>
                            </div>
                        </div>

                        <!-- Pekerjaan -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-xl border border-gray-200 dark:border-gray-600 transition-colors duration-300">
                            <div class="flex items-start gap-4">
                                <div class="bg-teal-100 dark:bg-teal-900 p-3 rounded-lg">
                                    <svg class="w-6 h-6 text-teal-700 dark:text-teal-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20,6C20.58,6 21.05,6.2 21.42,6.59C21.8,7 22,7.45 22,8V19C22,19.55 21.8,20 21.42,20.41C21.05,20.8 20.58,21 20,21H4C3.42,21 2.95,20.8 2.58,20.41C2.2,20 2,19.55 2,19V8C2,7.45 2.2,7 2.58,6.59C2.95,6.2 3.42,6 4,6H8V4C8,3.42 8.2,2.95 8.58,2.58C8.95,2.2 9.42,2 10,2H14C14.58,2 15.05,2.2 15.42,2.58C15.8,2.95 16,3.42 16,4V6H20M4,8V19H20V8H4M14,6V4H10V6H14Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold mb-1">Pekerjaan</p>
                                    <p class="text-lg font-bold text-gray-900 dark:text-white">Web Developer</p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Dark Mode Toggle -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-xl border border-gray-200 dark:border-gray-600 mb-6 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="bg-teal-100 dark:bg-teal-900 p-3 rounded-lg">
                                    <svg class="w-6 h-6 text-teal-700 dark:text-teal-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.75,4.09L15.22,6.03L16.13,9.09L13.5,7.28L10.87,9.09L11.78,6.03L9.25,4.09L12.44,4L13.5,1L14.56,4L17.75,4.09M21.25,11L19.61,12.25L20.2,14.23L18.5,13.06L16.8,14.23L17.39,12.25L15.75,11L17.81,10.95L18.5,9L19.19,10.95L21.25,11M18.97,15.95C19.8,15.87 20.69,17.05 20.16,17.8C19.84,18.25 19.5,18.67 19.08,19.07C15.17,23 8.84,23 4.94,19.07C1.03,15.17 1.03,8.83 4.94,4.93C5.34,4.53 5.76,4.17 6.21,3.85C6.96,3.32 8.14,4.21 8.06,5.04C7.79,7.9 8.75,10.87 10.95,13.06C13.14,15.26 16.1,16.22 18.97,15.95M17.33,17.97C14.5,17.81 11.7,16.64 9.53,14.5C7.36,12.31 6.2,9.5 6.04,6.68C3.23,9.82 3.34,14.64 6.35,17.66C9.37,20.67 14.19,20.78 17.33,17.97Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Mode Malam</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Aktifkan mode gelap untuk kenyamanan mata</p>
                                </div>
                            </div>

                            <!-- Toggle Switch -->
                            <div class="relative w-12 h-6">
                                <input type="checkbox" id="darkModeToggle" class="sr-only peer" onchange="toggleDarkMode()">
                                <div class="block w-full h-full bg-gray-300 peer-checked:bg-teal-600 rounded-full transition-colors duration-300"></div>
                                <div class="absolute top-1 left-1 w-4 h-4 bg-white rounded-full transition-transform duration-300 peer-checked:translate-x-6"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Button -->
                    <button class="w-full bg-white dark:bg-gray-700 border-2 border-teal-700 dark:border-teal-500 text-teal-700 dark:text-teal-400 font-semibold py-4 rounded-xl hover:bg-teal-50 dark:hover:bg-gray-600 transition-all duration-200 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.71,7.04C21.1,6.65 21.1,6 20.71,5.63L18.37,3.29C18,2.9 17.35,2.9 16.96,3.29L15.12,5.12L18.87,8.87M3,17.25V21H6.75L17.81,9.93L14.06,6.18L3,17.25Z"/>
                        </svg>
                        <span>Edit Informasi Akun</span>
                    </button>

                </div>
            </div>
        </div>
    </main>

    <!-- Dark Mode Toggle Script -->
    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            const body = document.body;

            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                body.style.backgroundColor = '#f3f0ea';
                localStorage.setItem('darkMode', 'false');
            } else {
                html.classList.add('dark');
                body.style.backgroundColor = '#111827';
                localStorage.setItem('darkMode', 'true');
            }
        }

        // Initialize dark mode on page load
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('darkModeToggle');
            const body = document.body;
            const isDark = localStorage.getItem('darkMode') === 'true';

            // Always start with light mode
            if (toggle) toggle.checked = false;
            body.style.backgroundColor = '#f3f0ea';
            document.documentElement.classList.remove('dark');

            // Apply dark mode if localStorage says so
            if (isDark) {
                if (toggle) toggle.checked = true;
                body.style.backgroundColor = '#111827';
                document.documentElement.classList.add('dark');
            }
        });
    </script>

</body>
</html>
