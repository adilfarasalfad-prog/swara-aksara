<html lang="id" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduInv - Detail Pengembalian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/dark-mode.css">
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }

        /* Dark mode styles */
        .dark body {
            background-color: #1f2937 !important;
            color: #f9fafb !important;
        }
    </style>
</head>
<body class="bg-[#F8F9FD] dark:bg-gray-800 text-gray-700 dark:text-gray-300">

    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-white border-r border-gray-100 flex flex-col justify-between p-6">
            <div>
                <div class="flex flex-col items-center mb-10 px-2">
                    <img src="/logo-eduread.svg" alt="eduread" class="w-16 h-auto mb-2">
                    <div class="text-center">
                        <h1 class="text-sm font-bold text-gray-800">eduread</h1>
                        <div class="text-xs text-gray-500">Buku Buku, Buka Dunia</div>
                    </div>
                </div>
                <nav class="space-y-2">
                    <a href="/katalog" class="flex items-center gap-3 text-gray-500 hover:bg-blue-50 px-4 py-3 rounded-xl transition">
                        <i class="fa-solid fa-border-all"></i><span class="font-medium">Katalog</span>
                    </a>
                    <a href="/riwayat" class="flex items-center gap-3 bg-blue-600 text-white px-4 py-3 rounded-xl shadow-md">
                        <i class="fa-regular fa-clock"></i><span class="font-medium">Riwayat</span>
                    </a>
                    <a href="/profil" class="flex items-center gap-3 text-gray-500 hover:bg-blue-50 px-4 py-3 rounded-xl transition">
                        <i class="fa-regular fa-user"></i><span class="font-medium">Profil Saya</span>
                    </a>
                </nav>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 text-red-500 px-4 py-3 rounded-xl hover:bg-red-50 transition">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i><span class="font-medium">Logout</span>
                </button>
            </form>
        </aside>

        <main class="flex-1 overflow-y-auto p-8 lg:p-12">

            <div class="mb-8">
                <a href="/riwayat" class="flex items-center gap-2 text-gray-400 hover:text-blue-600 transition font-medium text-sm">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Riwayat
                </a>
            </div>

            <header class="mb-10">
                <h2 class="text-2xl font-bold text-gray-800">Detail Pengembalian</h2>
                <p class="text-gray-500 text-sm mt-1">ID Transaksi: #TRX-992834</p>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col md:flex-row gap-8">
                        <div class="w-32 h-44 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center shrink-0 shadow-inner">
                            @if(isset($book) && $book->image)
                                <img src="{{ asset('storage/'.$book->image) }}" alt="Cover" class="w-full h-full object-cover rounded-2xl" />
                            @else
                                <i class="fa-solid fa-book-open text-4xl"></i>
                            @endif
                        </div>

                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <div>
                                    @if(isset($book))
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-500 bg-blue-50 px-2 py-1 rounded">{{ ucfirst($book->category) }}</span>
                                        <h3 class="text-2xl font-bold text-gray-800 mt-2">{{ $book->title }}</h3>
                                        <p class="text-gray-400">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>
                                    @else
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-500 bg-blue-50 px-2 py-1 rounded">Novel</span>
                                        <h3 class="text-2xl font-bold text-gray-800 mt-2">Laskar Pelangi</h3>
                                        <p class="text-gray-400">Andrea Hirata • Bentang Pustaka</p>
                                    @endif
                                </div>
                                <span class="bg-green-100 text-green-700 text-xs font-bold px-4 py-1.5 rounded-full flex items-center gap-2">
                                    <i class="fa-solid fa-check-double"></i> Tepat Waktu
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-6 mt-8">
                                <div>
                                    <p class="text-gray-400 text-xs mb-1 uppercase tracking-tighter">Tanggal Pinjam</p>
                                    <p class="font-semibold text-gray-700">08 Mei 2024</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-xs mb-1 uppercase tracking-tighter">Tanggal Kembali</p>
                                    <p class="font-semibold text-gray-700">15 Mei 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                        <h4 class="font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-blue-500"></i> Catatan Transaksi
                        </h4>
                        <div class="space-y-4">
                            <div class="flex gap-4">
                                <div class="w-2 h-2 rounded-full bg-blue-500 mt-2 shrink-0"></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-700">Buku diterima oleh petugas</p>
                                    <p class="text-xs text-gray-400 italic">"Kondisi buku sangat baik, tidak ada lipatan."</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="w-2 h-2 rounded-full bg-gray-200 mt-2 shrink-0"></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-500">Denda keterlambatan: Rp 0</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-blue-600 p-8 rounded-3xl text-white shadow-lg shadow-blue-100">
                        <h4 class="font-bold mb-6">Peminjam</h4>
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center font-bold border border-white/30">
                                {{ substr($user->name ?? 'U', 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold">{{ $user->name ?? 'Nama Pengguna' }}</p>
                                <p class="text-blue-100 text-xs">{{ $user->kelas ?? 'Kelas' }}</p>
                            </div>
                        </div>
                        <div class="text-xs text-blue-100 pt-6 border-t border-white/10 space-y-2">
                            <div class="flex justify-between">
                                <span>No. Induk</span>
                                <span class="font-mono">{{ $user->nomor_induk ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Total Pinjam</span>
                                <span>{{ $user->total_borrowings ?? '0' }} Buku</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>
