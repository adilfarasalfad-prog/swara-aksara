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
            <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        </div>
    </header>

    <section class="px-6 py-4">
        <h2 class="text-2xl font-bold text-gray-900">Jelajahi Pustaka</h2>
        <p class="text-gray-500 text-sm">Koleksi buku terbaik untuk wawasanmu</p>
    </section>

    <main class="px-6 py-4 grid grid-cols-2 gap-4">

        <a href="#" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-book-bookmark text-[#1e5350] text-xl"></i>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Novel</h3>
            <p class="text-[10px] text-gray-400">Fiksi & Imajinasi</p>
        </a>

        <a href="#" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-book-bookmark text-[#1e5350] text-xl"></i>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Komik</h3>
            <p class="text-[10px] text-gray-400">Cerita Bergambar</p>
        </a>

        <a href="#" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-book-bookmark text-[#1e5350] text-xl"></i>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Sejarah</h3>
            <p class="text-[10px] text-gray-400">Masa Lampau</p>
        </a>

        <a href="#" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-book-bookmark text-[#1e5350] text-xl"></i>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Finansial</h3>
            <p class="text-[10px] text-gray-400">Ekonomi</p>
        </a>

        <a href="#" class="bg-white p-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-book-bookmark text-[#1e5350] text-xl"></i>
            </div>
            <h3 class="font-bold text-sm text-gray-900">Biografi</h3>
            <p class="text-[10px] text-gray-400">Tokoh Inspiratif</p>
        </a>

        <a href="#" class="bg-white p-4 py-6 rounded-[2rem] shadow-md text-center border border-gray-50 hover:shadow-lg transition">
            <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-book-bookmark text-[#1e5350] text-xl"></i>
            </div>
            <h3 class="font-bold text-[11px] leading-tight text-gray-900">Psikologi & Self Improvement</h3>
            <p class="text-[9px] text-gray-400 mt-1">Mindset & Perilaku</p>
        </a>

    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 px-6 py-3 flex justify-between items-center z-30">
        <a href="{{ route('katalog') }}" class="flex flex-col items-center text-[#1e5350]">
            <i class="fa-solid fa-house text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Katalog</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400 hover:text-[#1e5350] transition">
            <i class="fa-regular fa-clock text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Riwayat</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400 hover:text-[#1e5350] transition">
            <i class="fa-regular fa-user text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Akun</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400 hover:text-[#1e5350] transition">
            <i class="fa-solid fa-cart-shopping text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Keranjang</span>
        </a>
    </nav>

</body>
</html>
