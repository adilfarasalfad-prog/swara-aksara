<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Riwayat Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style> body { background-color: #f3f0ea; font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="flex h-screen">

    <aside class="w-72 bg-white flex flex-col justify-between py-8 px-6 shadow-sm overflow-y-auto">
        <div>
            <div class="flex items-center gap-2 mb-12">
                <div class="w-8 h-8 bg-teal-700 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shield-alt text-white text-sm"></i>
                </div>
                <h2 class="font-bold text-gray-800 text-lg">AdminPanel</h2>
            </div>

            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-6">MENU UTAMA</p>
            <nav class="space-y-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg font-medium text-sm transition">
                    <i class="fas fa-th-large"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.books.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg font-medium text-sm transition">
                    <i class="far fa-folder"></i>
                    <span>Data Buku</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg font-medium text-sm transition">
                    <i class="far fa-user"></i>
                    <span>Data Siswa</span>
                </a>
                <a href="{{ route('admin.statistics') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg font-medium text-sm transition">
                    <i class="far fa-chart-bar"></i>
                    <span>Statistik</span>
                </a>
                <a href="{{ route('admin.riwayat.index') }}" class="flex items-center gap-3 px-4 py-3 bg-teal-50 text-teal-700 rounded-lg font-medium text-sm transition">
                    <i class="far fa-history"></i>
                    <span>Riwayat</span>
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-lg font-medium text-sm transition">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        @if(session('success'))
        <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-2xl p-8 max-w-sm shadow-lg">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-green-100 rounded-full mb-4">
                        <i class="fas fa-check text-green-600 text-lg"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-800 mb-2">Sukses!</h2>
                    <p class="text-gray-600 text-sm mb-4">{{ session('success') }}</p>
                    <button onclick="document.getElementById('successModal').remove()" class="w-full bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700 transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const modal = document.getElementById('successModal');
                if (modal) modal.remove();
            }, 4000);
        </script>
        @endif

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Riwayat Peminjaman</h1>
            <p class="text-gray-500 mt-1">Pantau sirkulasi buku dan proses pengembalian siswa.</p>
        </div>

        <form method="GET" action="{{ route('admin.riwayat.index') }}" class="mb-6">
            <div class="flex gap-2">
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari Nama Siswa atau Judul Buku..." class="flex-1 px-4 py-2 rounded-lg border border-gray-300 focus:outline-none" />
                <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded-lg">Cari Data</button>
            </div>
        </form>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($riwayats as $index => $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 + ($riwayats->currentPage()-1)*$riwayats->perPage() }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">{{ $item->user->name ?? $item->user->username }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->katalog->title ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ date('d M Y', strtotime($item->tanggal_pinjam)) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($item->status === 'menunggu')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-medium">MENUNGGU</span>
                                @elseif($item->status === 'disetujui')
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">DIPINJAM</span>
                                @else
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">DIKEMBALIKAN</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if($item->status === 'menunggu')
                                <form action="{{ route('admin.riwayat.return', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">Terima</button>
                                </form>
                                @elseif($item->status === 'disetujui')
                                <form action="{{ route('admin.riwayat.return', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="bg-teal-700 text-white px-4 py-2 rounded-lg hover:bg-teal-800 transition">Dikembalikan</button>
                                </form>
                                @else
                                <button class="bg-gray-100 text-gray-500 px-4 py-2 rounded-lg cursor-default" disabled>Selesai</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada data peminjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $riwayats->links() }}
            </div>
        </div>
    </main>

</body>
</html>
