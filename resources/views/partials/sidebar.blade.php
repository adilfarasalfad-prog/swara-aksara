<aside class="hidden md:flex w-64 bg-white dark:bg-gray-800 dark:border-gray-700 shadow-lg flex-col transition-colors duration-300">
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

    <nav class="flex-1 py-6 px-4 space-y-2">

        <a href="{{ route('katalog') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200
           {{ request()->routeIs('katalog') || request()->is('kategori/*') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M4 6H2V20C2 21.1 2.9 22 4 22H18V20H4V6M20 2H8C6.9 2 6 2.9 6 4V16C6 17.1 6.9 18 8 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2M20 16H8V4H20V16M10 9H18V11H10V9M10 12H14V14H10V12Z"/>
            </svg>
            <span class="font-medium">Katalog</span>
        </a>

        <a href="{{ route('riwayat') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200
           {{ request()->routeIs('riwayat') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M13.5,8H12V13L16.28,15.54L17,14.33L13.5,12.25V8M13,3A9,9 0 0,0 4,12H1L4.96,16.03L9,12H6A7,7 0 0,1 13,5A7,7 0 0,1 20,12A7,7 0 0,1 13,19C11.07,19 9.32,18.21 8.06,16.94L6.64,18.36C8.27,20 10.5,21 13,21A9,9 0 0,0 22,12A9,9 0 0,0 13,3"/>
            </svg>
            <span class="font-medium">Riwayat</span>
        </a>

        <a href="{{ route('profil') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200
           {{ request()->routeIs('profil') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/>
            </svg>
            <span class="font-medium">Profil Saya</span>
        </a>

        <a href="{{ route('keranjang') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200
           {{ request()->routeIs('keranjang') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7,18C5.9,18 5,18.9 5,20A2,2 0 0,0 7,22A2,2 0 0,0 9,20C9,18.9 8.1,18 7,18M1,2V4H3L6.6,11.59L5.24,14.04C5.09,14.32 5,14.65 5,15A2,2 0 0,0 7,17H19V15H7.42A0.25,0.25 0 0,1 7.17,14.75C7.17,14.7 7.18,14.66 7.2,14.63L8.1,13H15.55C16.3,13 16.96,12.58 17.3,11.97L20.88,5.5C20.95,5.34 21,5.17 21,5A1,1 0 0,0 20,4H5.21L4.27,2M17,18C15.9,18 15,18.9 15,20A2,2 0 0,0 17,22A2,2 0 0,0 19,20C19,18.9 18.1,18 17,18Z"/>
            </svg>
            <span class="font-medium">Keranjang</span>
        </a>
    </nav>

    <div class="p-4 border-t dark:border-gray-700 space-y-3">
        <!-- Dark Mode Toggle -->
        <div class="flex items-center justify-between px-4 py-2 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
            <div class="flex items-center gap-3">
                <svg id="dark-mode-icon" class="w-5 h-5 {{ Auth::user()->dark_mode ? 'text-yellow-500' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 24 24">
                    <path d="{{ Auth::user()->dark_mode ? 'M12,7A5,5 0 0,1 17,12A5,5 0 0,1 12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9M12,2L13.09,8.26L22,9L13.09,9.74L12,16L10.91,9.74L2,9L10.91,8.26L12,2Z' : 'M12,2A9.91,9.91 0 0,0 9,2.46A10,10 0 0,1 9,21.54A10,10 0 0,0 21.54,12A9.91,9.91 0 0,0 21.54,11A10,10 0 0,1 12,2Z' }}"/>
                </svg>
                <span class="font-medium text-gray-700 dark:text-gray-300">Dark Mode</span>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" id="dark-mode-toggle" class="sr-only peer" {{ Auth::user()->dark_mode ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-gray-200 dark:bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
            </label>
        </div>

        <!-- Logout Button -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg text-orange-600 dark:text-orange-400 hover:bg-orange-50 dark:hover:bg-orange-900/20 w-full transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16,17V14H9V10H16V7L21,12L16,17M14,2A2,2 0 0,1 16,4V6H14V4H5V20H14V18H16V20A2,2 0 0,1 14,22H5A2,2 0 0,1 3,20V4A2,2 0 0,1 5,2H14Z"/>
                </svg>
                <span class="font-medium">Logout</span>
            </button>
        </form>
    </div>
</aside>

    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const darkModeToggle = document.getElementById('dark-mode-toggle');
    const darkModeIcon = document.getElementById('dark-mode-icon');
    const html = document.documentElement;

    // Initialize dark mode based on user preference
    if ({{ Auth::user()->dark_mode ? 'true' : 'false' }}) {
        html.classList.add('dark');
    }

    // Handle toggle change
    if (darkModeToggle) {
        darkModeToggle.addEventListener('change', function() {
            const isDark = this.checked;

            // Update icon
            updateIcon(isDark);

            // Toggle dark class on html element
            html.classList.toggle('dark', isDark);

            // Save preference to server
            fetch('{{ route("profil.toggleDarkMode") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ dark_mode: isDark })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    console.error('Failed to save dark mode preference');
                    // Revert toggle if save failed
                    darkModeToggle.checked = !isDark;
                    html.classList.toggle('dark', !isDark);
                    updateIcon(!isDark);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Revert toggle if request failed
                darkModeToggle.checked = !isDark;
                html.classList.toggle('dark', !isDark);
                updateIcon(!isDark);
            });
        });
    }

    function updateIcon(isDark) {
        if (!darkModeIcon) return;

        if (isDark) {
            // Sun icon
            darkModeIcon.innerHTML = '<path d="M12,7A5,5 0 0,1 17,12A5,5 0 0,1 12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9M12,2L13.09,8.26L22,9L13.09,9.74L12,16L10.91,9.74L2,9L10.91,8.26L12,2Z"/>';
            darkModeIcon.classList.remove('text-gray-600');
            darkModeIcon.classList.add('text-yellow-500');
        } else {
            // Moon icon
            darkModeIcon.innerHTML = '<path d="M12,2A9.91,9.91 0 0,0 9,2.46A10,10 0 0,1 9,21.54A10,10 0 0,0 21.54,12A9.91,9.91 0 0,0 21.54,11A10,10 0 0,1 12,2Z"/>';
            darkModeIcon.classList.remove('text-yellow-500');
            darkModeIcon.classList.add('text-gray-600');
        }
    }
});
</script>
