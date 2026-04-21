<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Teknologi - Swara Aksara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fa; }
        .font-serif-title { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="pb-24">

    <header class="p-6 flex justify-between items-center bg-white/50 backdrop-blur-sm sticky top-0 z-20">
        <h1 class="text-[#1a2b4b] text-3xl font-serif-title">Swara Aksara</h1>
        <div class="bg-white rounded-full py-1 pl-4 pr-1 shadow-sm border border-gray-100 flex items-center gap-3">
            <div class="text-right">
                <p class="text-[10px] font-bold text-black leading-tight">Ziyaddino</p>
                <p class="text-[8px] text-gray-500 leading-tight">Member Aktif</p>
            </div>
            <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold text-lg">Z</div>
        </div>
    </header>

    <section class="px-6 py-4">
        <h2 class="text-2xl font-bold text-gray-900">Kategori: Teknologi</h2>
        <p class="text-gray-500 text-sm">Menampilkan koleksi buku teknologi</p>
    </section>

    <main class="px-4 py-2 grid grid-cols-2 gap-4">

        <div class="bg-[#dcdcdc] p-3 rounded-2xl shadow-sm border border-gray-200">
            <div class="aspect-[3/4] overflow-hidden rounded-xl mb-3 shadow-md">
                <img src="https://m.media-amazon.com/images/I/81Q8Z8Z8Z8L.jpg" alt="Clean Code" class="w-full h-full object-cover">
            </div>
            <div class="px-1">
                <h3 class="font-bold text-[13px] text-gray-900 leading-tight">Clean Code</h3>
                <p class="text-[11px] text-gray-600 mb-3">Robert C. Martin</p>
                <button class="w-full bg-[#1e5350] hover:bg-[#163f3d] text-white text-[10px] py-2 rounded-lg flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-cart-shopping text-[10px]"></i>
                    Masukan keranjang
                </button>
            </div>
        </div>

        <div class="bg-[#dcdcdc] p-3 rounded-2xl shadow-sm border border-gray-200">
            <div class="aspect-[3/4] overflow-hidden rounded-xl mb-3 shadow-md">
                <img src="https://m.media-amazon.com/images/I/71v9S+Z4BFL.jpg" alt="The Pragmatic Programmer" class="w-full h-full object-cover">
            </div>
            <div class="px-1">
                <h3 class="font-bold text-[13px] text-gray-900 leading-tight">The Pragmatic Programmer</h3>
                <p class="text-[11px] text-gray-600 mb-3">Andrew Hunt & David Thomas</p>
                <button class="w-full bg-[#1e5350] hover:bg-[#163f3d] text-white text-[10px] py-2 rounded-lg flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-cart-shopping text-[10px]"></i>
                    Masukan keranjang
                </button>
            </div>
        </div>

        <div class="bg-[#dcdcdc] p-3 rounded-2xl shadow-sm border border-gray-200">
            <div class="aspect-[3/4] overflow-hidden rounded-xl mb-3 shadow-md">
                <img src="https://m.media-amazon.com/images/I/91M16r2p9GL.jpg" alt="Design Patterns" class="w-full h-full object-cover">
            </div>
            <div class="px-1">
                <h3 class="font-bold text-[13px] text-gray-900 leading-tight">Design Patterns</h3>
                <p class="text-[11px] text-gray-600 mb-3">Gang of Four</p>
                <button class="w-full bg-[#1e5350] hover:bg-[#163f3d] text-white text-[10px] py-2 rounded-lg flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-cart-shopping text-[10px]"></i>
                    Masukan keranjang
                </button>
            </div>
        </div>

        <div class="bg-[#dcdcdc] p-3 rounded-2xl shadow-sm border border-gray-200">
            <div class="aspect-[3/4] overflow-hidden rounded-xl mb-3 shadow-md">
                <img src="https://m.media-amazon.com/images/I/71I26L1tL-L.jpg" alt="Introduction to Algorithms" class="w-full h-full object-cover">
            </div>
            <div class="px-1">
                <h3 class="font-bold text-[13px] text-gray-900 leading-tight">Introduction to Algorithms</h3>
                <p class="text-[11px] text-gray-600 mb-3">Cormen et al.</p>
                <button class="w-full bg-[#1e5350] hover:bg-[#163f3d] text-white text-[10px] py-2 rounded-lg flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-cart-shopping text-[10px]"></i>
                    Masukan keranjang
                </button>
            </div>
        </div>

    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 px-6 py-3 flex justify-between items-center z-30">
        <div class="flex flex-col items-center text-[#1e5350]">
            <i class="fa-solid fa-house text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Katalog</span>
        </div>
        <div class="flex flex-col items-center text-gray-400">
            <i class="fa-regular fa-clock text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Riwayat</span>
        </div>
        <div class="flex flex-col items-center text-gray-400">
            <i class="fa-regular fa-user text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Akun</span>
        </div>
        <div class="flex flex-col items-center text-gray-400">
            <i class="fa-solid fa-cart-shopping text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Keranjang</span>
        </div>
    </nav>

</body>
</html>
