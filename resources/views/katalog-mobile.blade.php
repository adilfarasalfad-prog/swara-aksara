<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swara Aksara - Katalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .font-serif-title {
            font-family: 'Playfair Display', serif;
        }
        .icon-buku {
            color: #1e5350;
            background-color: rgba(30, 83, 80, 0.1);
        }
    </style>
</head>
<body class="pb-24">

    <header class="p-6 flex justify-between items-center bg-white/50 backdrop-blur-sm sticky top-0 z-20">
        <h1 class="text-[#1a2b4b] text-3xl font-serif-title">Swara Aksara</h1>

        <div class="bg-white rounded-full py-1 pl-4 pr-1 shadow-sm border border-gray-100 flex items-center gap-3">
            <div class="text-right">
                <p class="text-[10px] font-bold text-black leading-tight">{{ Auth::user()->name }}</p>
                <p class="text-[8px] text-gray-500 leading-tight">Member Aktif</p>
            </div>
            <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold text-lg overflow-hidden">
                @if(Auth::user()->profile_photo)
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto {{ Auth::user()->name }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                @endif
            </div>
        </div>
    </header>

    <section class="px-6 py-4">
        <h2 class="text-2xl font-bold text-gray-900">Jelajahi Pustaka</h2>
        <p class="text-gray-500 text-sm">Koleksi buku terbaik untuk wawasanmu</p>
    </section>

    <main class="px-6 py-4 grid grid-cols-2 gap-4">

        <a href="{{ route('kategori.show', 'novel') }}" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="icon-buku w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                </svg>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Novel</h3>
            <p class="text-[10px] text-gray-400">Fiksi & Imajinasi</p>
        </a>

        <a href="{{ route('kategori.show', 'komik') }}" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="icon-buku w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zm-5.04-6.71l-2.75 3.54h2.5l1.96 2.36V9.29z"/>
                </svg>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Komik</h3>
            <p class="text-[10px] text-gray-400">Cerita Bergambar</p>
        </a>

        <a href="{{ route('kategori.show', 'sejarah') }}" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="icon-buku w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-13c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5z"/>
                </svg>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Sejarah</h3>
            <p class="text-[10px] text-gray-400">Masa Lampau</p>
        </a>

        <a href="{{ route('kategori.show', 'bisnis') }}" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="icon-buku w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                </svg>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Bisnis</h3>
            <p class="text-[10px] text-gray-400">Keuangan</p>
        </a>

        <a href="{{ route('kategori.show', 'biografi') }}" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="icon-buku w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Biografi</h3>
            <p class="text-[10px] text-gray-400">Tokoh Inspiratif</p>
        </a>

        <a href="{{ route('kategori.show', 'teknologi') }}" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="icon-buku w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V7l-5-5zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V5h10v3z"/>
                </svg>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Teknologi</h3>
            <p class="text-[10px] text-gray-400">Inovasi Digital</p>
        </a>

    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 px-6 py-3 flex justify-between items-center z-30">
        <a href="{{ route('katalog') }}" class="flex flex-col items-center text-[#1e5350]">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
            <span class="text-[10px] font-bold mt-1">Katalog</span>
        </a>
        <a href="{{ route('riwayat') }}" class="flex flex-col items-center text-gray-400 hover:text-[#1e5350] transition">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.41C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm0 5v5l4.28 2.52.46-.46L15.5 13V8z"/>
            </svg>
            <span class="text-[10px] font-bold mt-1">Riwayat</span>
        </a>
        <a href="{{ route('profil') }}" class="flex flex-col items-center text-gray-400 hover:text-[#1e5350] transition">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
            <span class="text-[10px] font-bold mt-1">Akun</span>
        </a>
        <a href="{{ route('keranjang') }}" class="flex flex-col items-center text-gray-400 hover:text-[#1e5350] transition">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
            </svg>
            <span class="text-[10px] font-bold mt-1">Keranjang</span>
        </a>
    </nav>

</body>
</html>
