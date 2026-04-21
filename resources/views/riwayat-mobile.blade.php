<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Swara Aksara</title>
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
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr(Auth::user()->name ?? 'M', 0, 1)) }}
                @endif
            </div>
        </div>
    </header>

    <section class="px-6 py-4">
        <h2 class="text-2xl font-bold text-gray-900 leading-tight">Riwayat Peminjaman</h2>
        <p class="text-gray-600 text-sm">Koleksi buku terbaik untuk wawasanmu</p>
    </section>

    <main class="px-4 py-2">
        <div class="bg-white rounded-[2rem] shadow-sm p-4 min-h-[600px]">

            <div class="flex items-center bg-gray-100 rounded-lg py-2 px-4 mb-4 text-[11px] font-bold text-gray-600 uppercase tracking-wider">
                <div class="w-[10%]">No</div>
                <div class="w-[60%] px-2">Judul Buku</div>
                <div class="w-[30%] text-right">Status</div>
            </div>

            @if(isset($riwayats) && $riwayats->count())
                @foreach($riwayats as $index => $item)
                    <div class="mb-6">
                        <div class="flex items-start px-4 text-xs">
                            <div class="w-[10%] pt-1">{{ $loop->iteration }}.</div>
                            <div class="w-[60%] px-2 font-bold text-gray-900 leading-tight">{{ $item->katalog->judul ?? $item->judul_buku }}</div>
                            <div class="w-[30%] text-right">
                                @if($item->status === 'dipinjam')
                                    <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-[10px] font-bold">Dipinjam</span>
                                @elseif($item->status === 'dikembalikan')
                                    <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-bold">Dikembalikan</span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-[10px] font-bold">{{ ucfirst($item->status) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-4 border-t border-b border-slate-300 py-1 flex justify-between px-4 text-[10px] text-slate-500">
                            <span>{{ $item->tanggal_pinjam ? date('d M Y', strtotime($item->tanggal_pinjam)) : '-' }}</span>
                            <span>{{ $item->tanggal_kembali ? date('d M Y', strtotime($item->tanggal_kembali)) : '-' }}</span>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-12">
                    <i class="fa-regular fa-clock text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-sm">Belum ada riwayat peminjaman</p>
                </div>
            @endif

        </div>
    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 px-6 py-3 flex justify-between items-center z-30">
        <a href="{{ route('katalog') }}" class="flex flex-col items-center {{ request()->routeIs('katalog') ? 'text-[#1e5350]' : 'text-gray-400' }}">
            <i class="fa-solid fa-house text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Katalog</span>
        </a>
        <a href="{{ route('riwayat') }}" class="flex flex-col items-center text-[#1e5350]">
            <i class="fa-solid fa-clock text-xl"></i>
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