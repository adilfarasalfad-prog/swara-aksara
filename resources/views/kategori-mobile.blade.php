<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $categoryName }} - Swara Aksara</title>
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
                <p class="text-[10px] font-bold text-black leading-tight">{{ Auth::user()->name ?? 'Member' }}</p>
                <p class="text-[8px] text-gray-500 leading-tight">Member Aktif</p>
            </div>
            <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold text-lg overflow-hidden">
                @if(Auth::user() && Auth::user()->profile_photo)
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto {{ Auth::user()->name }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr(Auth::user()->name ?? 'M', 0, 1)) }}
                @endif
            </div>
        </div>
    </header>

    <section class="px-6 py-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('katalog') }}" class="text-[#1e5350] hover:text-[#163f3d]">
                <i class="fa-solid fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $categoryName }}</h2>
                <p class="text-gray-500 text-sm">Koleksi buku {{ strtolower($categoryName) }}</p>
            </div>
        </div>
    </section>

    <main class="px-6 py-4">
        @if ($books->count() > 0)
            <div class="grid grid-cols-2 gap-4">
                @foreach ($books as $book)
                    <a href="{{ route('buku.detail', $book->id) }}" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition">
                        <div class="aspect-[3/4] overflow-hidden rounded-xl mb-3 shadow-sm">
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-500 font-bold text-center p-2 text-[11px]">
                                    {{ Str::limit($book->title, 15) }}
                                </div>
                            @endif
                        </div>
                        <div class="px-1">
                            <h3 class="font-bold text-[13px] text-gray-900 leading-tight line-clamp-2">{{ $book->title }}</h3>
                            <p class="text-[11px] text-gray-600 mb-2 line-clamp-1">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>
                            <div class="flex items-center justify-between text-[10px] mb-2">
                                <span class="text-gray-500">Stok: {{ $book->stock ?? 0 }}</span>
                                <span class="px-2 py-1 rounded-full {{ ($book->stock ?? 0) > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ($book->stock ?? 0) > 0 ? 'Tersedia' : 'Habis' }}
                                </span>
                            </div>
                            <button onclick="event.preventDefault(); document.getElementById('form-{{ $book->id }}').submit();" class="w-full bg-[#1e5350] hover:bg-[#163f3d] text-white text-[10px] py-2 rounded-lg flex items-center justify-center gap-2 transition">
                                <i class="fa-solid fa-cart-shopping text-[10px]"></i>
                                Masukan keranjang
                            </button>
                            <form id="form-{{ $book->id }}" action="{{ route('keranjang.add', $book->id) }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fa-solid fa-book text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Belum ada buku di kategori ini</p>
            </div>
        @endif
    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 px-6 py-3 flex justify-between items-center z-30">
        <a href="{{ route('katalog') }}" class="flex flex-col items-center {{ request()->routeIs('katalog') ? 'text-[#1e5350]' : 'text-gray-400' }}">
            <i class="fa-solid fa-house text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Katalog</span>
        </a>
        <a href="{{ route('riwayat') }}" class="flex flex-col items-center {{ request()->routeIs('riwayat') ? 'text-[#1e5350]' : 'text-gray-400' }} hover:text-[#1e5350] transition">
            <i class="fa-regular fa-clock text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Riwayat</span>
        </a>
        <a href="{{ route('profil') }}" class="flex flex-col items-center {{ request()->routeIs('profil') ? 'text-[#1e5350]' : 'text-gray-400' }} hover:text-[#1e5350] transition">
            <i class="fa-regular fa-user text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Akun</span>
        </a>
        <a href="{{ route('keranjang') }}" class="flex flex-col items-center {{ request()->routeIs('keranjang') ? 'text-[#1e5350]' : 'text-gray-400' }} hover:text-[#1e5350] transition">
            <i class="fa-solid fa-cart-shopping text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Keranjang</span>
        </a>
    </nav>

</body>
</html>
