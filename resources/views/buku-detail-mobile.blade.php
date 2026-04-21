<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - Swara Aksara</title>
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
        <div class="flex items-center gap-3">
            <a href="{{ url()->previous() }}" class="text-[#1e5350] hover:text-[#163f3d]">
                <i class="fa-solid fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Detail Buku</h2>
                <p class="text-gray-500 text-sm">Informasi lengkap buku</p>
            </div>
        </div>
    </section>

    <main class="px-6 pb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <div class="flex flex-col items-center text-center">
                <div class="w-48 h-64 rounded-xl overflow-hidden shadow-md mb-4">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-500 font-bold text-center p-4">
                            {{ Str::limit($book->title, 20) }}
                        </div>
                    @endif
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $book->title }}</h3>
                <p class="text-gray-600 mb-4">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>

                <div class="w-full space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600">Kategori</span>
                        <span class="font-semibold text-gray-900">{{ $book->category ?? 'Tidak dikategorikan' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600">Penerbit</span>
                        <span class="font-semibold text-gray-900">{{ $book->publisher ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600">Tahun Terbit</span>
                        <span class="font-semibold text-gray-900">{{ $book->year ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600">Stok</span>
                        <span class="font-semibold text-gray-900">{{ $book->stock ?? 0 }} Buku</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            <form action="{{ route('keranjang.add', $book->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-[#1e5350] hover:bg-[#163f3d] text-white text-sm py-3 rounded-lg flex items-center justify-center gap-2 transition {{ ($book->stock ?? 0) < 1 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ ($book->stock ?? 0) < 1 ? 'disabled' : '' }}>
                    <i class="fa-solid fa-cart-shopping"></i>
                    {{ ($book->stock ?? 0) < 1 ? 'Stok Habis' : 'Masukan keranjang' }}
                </button>
            </form>

            <button onclick="window.location.href='{{ route('kategori.show', \Illuminate\Support\Str::slug($book->category ?? 'novel')) }}'" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm py-3 rounded-lg transition">
                Kembali ke Kategori
            </button>
        </div>

        @if(($book->stock ?? 0) < 1)
        <p class="text-center text-gray-500 text-xs mt-4">* Jika stok habis, kamu tetap bisa melihat detail dan kembali lagi nanti.</p>
        @endif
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
