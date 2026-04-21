<html lang="id" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Riwayat Saya - Swara Aksara</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/dark-mode.css">
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <style>
        body {
            background-color: #f3f0ea !important;
        }

        /* Dark mode styles */
        .dark body {
            background-color: #1f2937 !important;
        }

        .book-card {
            transition: all 0.3s ease;
        }

        .book-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .dark .book-card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden" style="background-color: #f3f0ea;">

    @include('partials.sidebar')

    <main class="flex-1 overflow-y-auto">
        <header class="bg-white shadow-sm border-b px-8 py-6 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Riwayat Peminjaman</h1>
                    <p class="text-gray-600 mt-1">Catatan lengkap buku yang telah Anda pinjam.</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="font-semibold text-gray-900">{{ Auth::user()->name ?? 'Budi Santoso' }}</p>
                        <p class="text-sm text-gray-500">Member Aktif</p>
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

        <!-- Content -->
        <div class="p-8 max-w-6xl mx-auto">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-400 text-sm uppercase">
                        <tr>
                            <th class="px-6 py-4 font-medium">No</th>
                            <th class="px-6 py-4 font-medium">Judul Buku</th>
                            <th class="px-6 py-4 font-medium">Tgl Pinjam</th>
                            <th class="px-6 py-4 font-medium">Tgl Kembali</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($riwayats) && $riwayats->count())
                            @foreach($riwayats as $index => $item)
                                <tr class="border-b last:border-b-0">
                                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4">{{ $item->katalog->title ?? $item->katalog->judul ?? '–' }}</td>
                                    <td class="px-6 py-4">{{ date('d M Y', strtotime($item->tanggal_pinjam)) }}</td>
                                    <td class="px-6 py-4">{{ date('d M Y', strtotime($item->tanggal_kembali)) }}</td>
                                    <td class="px-6 py-4">
                                        @if($item->status === 'dikembalikan')
                                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">✓ Dikembalikan</span>
                                        @elseif($item->status === 'disetujui')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">✓ Disetujui</span>
                                        @elseif($item->status === 'menunggu')
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">⏳ Menunggu Verifikasi</span>
                                        @elseif($item->status === 'ditolak')
                                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">✗ Ditolak</span>
                                        @else
                                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-medium">{{ ucfirst($item->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                        <tr>
                            <td colspan="5" class="p-8 text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M4 6H2V20C2 21.1 2.9 22 4 22H18V20H4V6M20 2H8C6.9 2 6 2.9 6 4V16C6 17.1 6.9 18 8 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2M20 16H8V4H20V16M10 9H18V11H10V9M10 12H14V14H10V12Z"/></svg>
                                <p class="text-gray-500 text-lg">Kamu belum meminjam buku apapun.<br><a href="{{ route('katalog') }}" class="text-teal-700 font-semibold">Mulai Pinjam Sekarang</a></p>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    @include('partials.device-mode-toggle')

</body>
