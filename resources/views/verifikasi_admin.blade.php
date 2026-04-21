<html lang="en" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Verifikasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/dark-mode.css">
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }

        /* Dark mode styles */
        .dark body { background-color: #1f2937; }
    </style>
</head>
<body class="flex h-screen">

    <aside class="w-64 bg-white border-r flex flex-col justify-between py-6 px-4">
        <div>
            <div class="flex flex-col items-center px-2 mb-10">
                <img src="/logo-eduread.svg" alt="eduread" class="w-16 h-auto mb-2">
                <div class="text-center">
                    <span class="font-bold text-sm text-gray-800">eduread</span>
                    <div class="text-xs text-gray-500">Buku Buku, Buka Dunia</div>
                </div>
            </div>

            <nav class="space-y-2">
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-100 rounded-xl transition">
                    <i class="fas fa-th-large"></i>
                    <span>Dashboard</span>
                </a>

                <a href="/admin/verifikasi" class="flex items-center justify-between px-4 py-3 bg-blue-600 text-white rounded-xl shadow-md transition">
                    <div class="flex items-center gap-3">
                        <i class="far fa-check-circle"></i>
                        <span class="font-medium">Verifikasi</span>
                    </div>
                    <span class="bg-red-500 text-white text-[10px] px-2 py-1 rounded-full">{{ count($pendingVerifications) }}</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-100 rounded-xl transition">
                    <i class="far fa-folder"></i>
                    <span>Data Barang</span>
                </a>
            </nav>
        </div>

        <div>
            <hr class="mb-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl transition">
                    <i class="fas fa-power-off"></i>
                    <span class="font-medium">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8">
        <header class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Overview</h1>
                <p class="text-gray-500 text-sm">Laporan aktivitas perpustakaan hari ini.</p>
            </div>
            <div class="flex items-center gap-4">
                <button class="w-10 h-10 flex items-center justify-center border rounded-full text-gray-400">
                    <i class="far fa-bell"></i>
                </button>
                <div class="bg-blue-600 text-white w-10 h-10 flex items-center justify-center rounded-lg font-bold text-xs">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </header>

        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-700 mb-4">Verifikasi Peminjaman</h2>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
                    <p class="text-green-700 text-sm flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
                    <p class="text-red-700 text-sm flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ session('error') }}
                    </p>
                </div>
            @endif

            @if(count($pendingVerifications) > 0)
                <div class="space-y-4">
                    @foreach($pendingVerifications as $verification)
                    <div class="bg-white rounded-2xl p-6 border border-gray-200 hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">{{ $verification['book_title'] }}</h3>
                                    <span class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full">{{ $verification['book_category'] }}</span>
                                </div>
                                <p class="text-sm text-gray-500">{{ $verification['book_author'] }}</p>
                            </div>
                            @if($verification['status'] === 'menunggu')
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full font-semibold">⏳ MENUNGGU</span>
                            @elseif($verification['status'] === 'disetujui')
                                <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold">✓ DISETUJUI</span>
                            @elseif($verification['status'] === 'ditolak')
                                <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full font-semibold">✗ DITOLAK</span>
                            @else
                                <span class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full font-semibold">{{ ucfirst($verification['status']) }}</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 py-4 border-y border-gray-200">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Peminjam</p>
                                <p class="font-semibold text-gray-800">{{ $verification['user_name'] }}</p>
                                <p class="text-xs text-gray-500">{{ $verification['user_class'] }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Tanggal Pinjam</p>
                                <p class="font-semibold text-gray-800">{{ date('d M Y', strtotime($verification['borrow_date'])) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Tanggal Kembali</p>
                                <p class="font-semibold text-gray-800">{{ date('d M Y', strtotime($verification['expected_return_date'])) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Catatan</p>
                                <p class="font-semibold text-gray-800 text-sm">{{ $verification['note'] }}</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            @if($verification['status'] === 'menunggu')
                                <form action="{{ route('admin.verifikasi.approve', $verification['id']) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg transition flex items-center justify-center gap-2">
                                        <i class="fas fa-check"></i> Setujui Peminjaman
                                    </button>
                                </form>
                                <form action="{{ route('admin.verifikasi.reject', $verification['id']) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-lg transition flex items-center justify-center gap-2">
                                        <i class="fas fa-times"></i> Tolak Peminjaman
                                    </button>
                                </form>
                            @elseif($verification['status'] === 'disetujui')
                                <div class="w-full bg-green-50 border border-green-200 text-green-700 font-semibold py-2 rounded-lg flex items-center justify-center gap-2">
                                    <i class="fas fa-check-circle"></i> Peminjaman Sudah Disetujui
                                </div>
                            @elseif($verification['status'] === 'ditolak')
                                <div class="w-full bg-red-50 border border-red-200 text-red-700 font-semibold py-2 rounded-lg flex items-center justify-center gap-2">
                                    <i class="fas fa-times-circle"></i> Peminjaman Ditolak
                                </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="bg-cyan-50 border border-cyan-100 rounded-xl p-4">
                    <p class="text-cyan-600 text-sm flex items-center gap-2">
                        <i class="fas fa-info-circle"></i>
                        Belum ada data antrian peminjaman yang perlu diverifikasi.
                    </p>
                </div>
            @endif
        </div>

    </main>

    <!-- Modal Tolak Peminjaman -->
    <div id="rejectModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Tolak Peminjaman</h3>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="reason" class="block text-sm font-semibold text-gray-700 mb-2">Alasan Penolakan</label>
                    <textarea name="reason" id="reason" rows="4" placeholder="Jelaskan alasan penolakan..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="closeRejectModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 rounded-lg transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-lg transition">
                        Tolak Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentVerificationId = null;

        function showRejectModal(id) {
            currentVerificationId = id;
            document.getElementById('rejectModal').classList.remove('hidden');
            document.getElementById('rejectForm').action = `/admin/verifikasi/${id}/reject`;
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejectForm').reset();
        }
    </script>

</body>
</html>
