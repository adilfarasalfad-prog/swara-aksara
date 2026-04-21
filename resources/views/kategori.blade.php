<html lang="id" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduInv - {{ $categoryName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/dark-mode.css">
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f3f0ea !important;
        }

        /* Dark mode styles */
        .dark body {
            background-color: #1f2937 !important;
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden" style="background-color: #f3f0ea;">

    @include('partials.sidebar')

    <main class="flex-1 overflow-y-auto">

        <header class="bg-white shadow-sm border-b px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $categoryName }}</h1>
                    <p class="text-gray-600 mt-1">Koleksi buku kategori {{ strtolower($categoryName) }}</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="font-semibold text-gray-900">{{ Auth::user()->name ?? 'Member' }}</p>
                        <p class="text-sm text-gray-500">Member Aktif</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold text-xl overflow-hidden border-2 border-orange-600">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto {{ Auth::user()->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(Auth::user()->name ?? 'M', 0, 1)) }}
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <div class="p-8">
                <!-- Search Bar -->
                <div class="mb-8">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M15.5,12C15.5,13.93 14.04,15.5 12,15.5C9.96,15.5 8.5,13.93 8.5,12C8.5,10.07 9.96,8.5 12,8.5C14.04,8.5 15.5,10.07 15.5,12M12,2A10,10 0 0,1 22,12A10,10 0 0,1 12,22A10,10 0 0,1 2,12A10,10 0 0,1 12,2Z"/></svg>
                        </span>
                        <input type="text" placeholder="Cari judul atau pengarang..." class="w-full py-3 pl-12 pr-4 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-100 transition-all shadow-sm">
                    </div>
                </div>

            <!-- Book Grid -->
            @if ($books->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @foreach ($books as $book)
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition group cursor-pointer flex flex-col justify-between h-full">
                    <button onclick="openBookModal({{ $book->id }}, '{{ addslashes($book->title) }}', '{{ addslashes($book->author ?? 'Unknown') }}', '{{ addslashes($book->publisher ?? '-') }}', {{ $book->year ?? 0 }}, {{ $book->stock ?? 0 }}, '{{ $book->category ?? 'Umum' }}')" class="flex-1 text-left">
                        <div class="aspect-[3/4] bg-gradient-to-br from-teal-600 to-blue-600 rounded-xl mb-4 shadow-inner overflow-hidden relative group/img">
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full flex items-center justify-center text-white font-bold text-center p-4">
                                    <span class="text-lg">{{ $book->title }}</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <span class="bg-white text-teal-600 px-4 py-2 rounded-lg text-xs font-bold shadow-lg">Lihat Detail</span>
                            </div>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-teal-600 bg-teal-50 px-2 py-1 rounded-md">{{ $book->category ?? 'Umum' }}</span>
                            <h4 class="font-bold text-gray-900 mt-2 line-clamp-1">{{ $book->title }}</h4>
                            <p class="text-gray-400 text-xs mt-1">{{ $book->author ?? 'Author Unknown' }}</p>
                        </div>
                    </button>

                    <div class="mt-4 pt-4 border-t border-gray-50 flex items-center justify-between">
                        <span class="text-[10px] text-green-600 font-bold flex items-center gap-1">
                            <svg class="w-2 h-2 fill-current" viewBox="0 0 10 10"><circle cx="5" cy="5" r="4"/></svg> Tersedia
                        </span>
                        <form action="{{ route('keranjang.add', $book->id) }}" method="POST" class="inline" onclick="event.stopPropagation();">
                            @csrf
                            <button type="submit" class="text-teal-600 hover:text-teal-800 transition" title="Tambah ke keranjang">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M7,18C5.9,18 5,18.9 5,20A2,2 0 0,0 7,22A2,2 0 0,0 9,20C9,18.9 8.1,18 7,18M1,2V4H3L6.6,11.59L5.24,14.04C5.09,14.32 5,14.65 5,15A2,2 0 0,0 7,17H19V15H7.42A0.25,0.25 0 0,1 7.17,14.75C7.17,14.7 7.18,14.66 7.2,14.63L8.1,13H15.55C16.3,13 16.96,12.58 17.3,11.97L20.88,5.5C20.95,5.34 21,5.17 21,5A1,1 0 0,0 20,4H5.21L4.27,2M17,18C15.9,18 15,18.9 15,20A2,2 0 0,0 17,22A2,2 0 0,0 19,20C19,18.9 18.1,18 17,18Z"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="bg-white p-8 rounded-2xl border border-gray-100 text-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M4 6H2V20C2 21.1 2.9 22 4 22H18V20H4V6M20 2H8C6.9 2 6 2.9 6 4V16C6 17.1 6.9 18 8 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2M20 16H8V4H20V16M10 9H18V11H10V9M10 12H14V14H10V12Z"/></svg>
                <p class="text-gray-500 text-lg">Tidak ada buku dalam kategori ini</p>
            </div>
            @endif
        </div>
    </main>

</body>
</html>

<!-- Modal Detail Buku -->
<div id="bookModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full my-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-teal-600 to-blue-600 p-6 rounded-t-2xl flex items-start justify-between">
            <div>
                <span id="modalCategory" class="text-[10px] font-bold uppercase tracking-wider text-white bg-white/20 px-2 py-1 rounded-md inline-block">Novel</span>
            </div>
            <button onclick="closeBookModal()" class="text-white hover:bg-white/20 p-2 rounded-lg transition">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"/></svg>
            </button>
        </div>

        <!-- Content -->
        <div class="p-6 space-y-4 dark:text-gray-200">
            <div>
                <h3 id="modalTitle" class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Judul Buku</h3>
                <p id="modalAuthor" class="text-gray-500 dark:text-gray-400 text-sm">Penulis • Penerbit</p>
            </div>

            <hr class="border-gray-100 dark:border-gray-700">

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-400 dark:text-gray-400 text-xs mb-1 uppercase font-bold tracking-tight">Tahun Terbit</p>
                    <p id="modalYear" class="font-semibold text-gray-700 dark:text-gray-300">2023</p>
                </div>
                <div>
                    <p class="text-gray-400 dark:text-gray-400 text-xs mb-1 uppercase font-bold tracking-tight">Stok Tersedia</p>
                    <p id="modalStock" class="font-semibold text-green-600 dark:text-green-400 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 10 10"><circle cx="5" cy="5" r="4"/></svg>
                        <span id="stockInfo">5 Buku</span>
                    </p>
                </div>
            </div>

            <hr class="border-gray-100 dark:border-gray-700">

            <div id="publisherSection">
                <p class="text-gray-400 dark:text-gray-400 text-xs mb-2 uppercase font-bold tracking-tight">Penerbit</p>
                <p id="modalPublisher" class="text-gray-700 dark:text-gray-300 font-medium">-</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-b-2xl flex gap-3">
            <form id="cartForm" action="" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 rounded-xl transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7,18C5.9,18 5,18.9 5,20A2,2 0 0,0 7,22A2,2 0 0,0 9,20C9,18.9 8.1,18 7,18M1,2V4H3L6.6,11.59L5.24,14.04C5.09,14.32 5,14.65 5,15A2,2 0 0,0 7,17H19V15H7.42A0.25,0.25 0 0,1 7.17,14.75C7.17,14.7 7.18,14.66 7.2,14.63L8.1,13H15.55C16.3,13 16.96,12.58 17.3,11.97L20.88,5.5C20.95,5.34 21,5.17 21,5A1,1 0 0,0 20,4H5.21L4.27,2M17,18C15.9,18 15,18.9 15,20A2,2 0 0,0 17,22A2,2 0 0,0 19,20C19,18.9 18.1,18 17,18Z"/></svg>
                    Tambah ke Keranjang
                </button>
            </form>
            <button onclick=\"closeBookModal()\" class=\"px-4 font-bold text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition\">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function openBookModal(id, title, author, publisher, year, stock, category) {
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalAuthor').textContent = author + ' • ' + (publisher || '-');
        document.getElementById('modalYear').textContent = year || '-';
        document.getElementById('modalPublisher').textContent = publisher || '-';
        document.getElementById('modalCategory').textContent = category;
        document.getElementById('stockInfo').textContent = stock + (stock === 1 ? ' Buku' : ' Buku');

        // Set form action untuk add to cart
        const form = document.getElementById('cartForm');
        form.action = '{{ route("keranjang.add", ":id") }}'.replace(':id', id);

        document.getElementById('bookModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeBookModal() {
        document.getElementById('bookModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    document.getElementById('bookModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeBookModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeBookModal();
        }
    });
</script>
