<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Verifikasi Admin - Swara Aksara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #fafafa 0%, #f3f7ff 100%);
            font-family: 'Poppins', sans-serif;
        }

        .bottom-nav {
            box-shadow: 0 -10px 25px rgba(0, 0, 0, 0.08);
            padding-top: 0.75rem;
            padding-bottom: calc(0.75rem + env(safe-area-inset-bottom));
        }

        .bottom-nav a.active {
            color: #0369a1;
        }

        .bottom-nav a.active svg {
            stroke: #0369a1;
            fill: rgba(3, 105, 161, 0.15);
        }

        .card {
            background: rgba(255, 255, 255, 0.88);
            border-radius: 20px;
            padding: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.7);
        }

        .badge-waiting {
            background: #fef08a;
            color: #78350f;
        }

        .badge-approved {
            background: #dcfce7;
            color: #166534;
        }

        .badge-rejected {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body class="overflow-hidden">

    <div class="max-w-md mx-auto h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white/80 backdrop-blur border-b border-slate-200 px-5 py-4 flex-shrink-0">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">Verifikasi</h1>
                    <p class="text-xs text-slate-500">Peminjaman Buku</p>
                </div>
                <a href="/admin/dashboard" class="text-slate-500 hover:text-slate-900">
                    <i class="fas fa-times text-xl"></i>
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto pb-24 px-5 pt-4">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm flex gap-2 items-center">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm flex gap-2 items-center">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if(count($pendingVerifications) > 0)
                <div class="space-y-4">
                    @foreach($pendingVerifications as $verification)
                        <div class="card">
                            <!-- Header Card -->
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex-1">
                                    <h3 class="text-sm font-bold text-slate-900 line-clamp-2">{{ $verification['book_title'] }}</h3>
                                    <p class="text-xs text-slate-500 mt-1">{{ $verification['book_author'] }}</p>
                                </div>
                                <span class="ml-2 px-2 py-1 rounded-full text-xs font-bold whitespace-nowrap
                                    @if($verification['status'] === 'menunggu') badge-waiting
                                    @elseif($verification['status'] === 'disetujui') badge-approved
                                    @elseif($verification['status'] === 'ditolak') badge-rejected
                                    @endif">
                                    @if($verification['status'] === 'menunggu')
                                        <i class="fas fa-hourglass-half"></i> Menunggu
                                    @elseif($verification['status'] === 'disetujui')
                                        <i class="fas fa-check-circle"></i> Setuju
                                    @elseif($verification['status'] === 'ditolak')
                                        <i class="fas fa-times-circle"></i> Tolak
                                    @endif
                                </span>
                            </div>

                            <!-- Info Grid -->
                            <div class="bg-slate-50 rounded-lg p-3 mb-3 space-y-2 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Peminjam:</span>
                                    <span class="font-semibold text-slate-900">{{ $verification['user_name'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Kelas:</span>
                                    <span class="font-semibold text-slate-900">{{ $verification['user_class'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Tgl Pinjam:</span>
                                    <span class="font-semibold text-slate-900">{{ date('d M Y', strtotime($verification['borrow_date'])) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Tgl Kembali:</span>
                                    <span class="font-semibold text-slate-900">{{ date('d M Y', strtotime($verification['expected_return_date'])) }}</span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            @if($verification['status'] === 'menunggu')
                                <div class="flex gap-2">
                                    <form action="{{ route('admin.verifikasi.approve', $verification['id']) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-2 rounded-lg transition flex items-center justify-center gap-1">
                                            <i class="fas fa-check"></i> Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.verifikasi.reject', $verification['id']) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 rounded-lg transition flex items-center justify-center gap-1">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            @elseif($verification['status'] === 'disetujui')
                                <div class="bg-green-100 text-green-700 text-xs font-bold py-2 rounded-lg text-center flex items-center justify-center gap-1">
                                    <i class="fas fa-check-circle"></i> Sudah Disetujui
                                </div>
                            @elseif($verification['status'] === 'ditolak')
                                <div class="bg-red-100 text-red-700 text-xs font-bold py-2 rounded-lg text-center flex items-center justify-center gap-1">
                                    <i class="fas fa-times-circle"></i> Telah Ditolak
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-blue-100 border border-blue-300 text-blue-700 px-4 py-4 rounded-lg text-center text-sm">
                    <i class="fas fa-info-circle text-xl mb-2 block"></i>
                    <p class="font-medium">Tidak Ada data</p>
                    <p class="text-xs mt-1">Belum ada peminjaman yang perlu diverifikasi.</p>
                </div>
            @endif
        </main>
    </div>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur border-t border-slate-200 px-4 py-3 max-w-md mx-auto">
        <div class="flex justify-between">
            <a href="/admin/dashboard" class="flex flex-col items-center text-xs text-slate-500 hover:text-slate-900">
                <i class="fas fa-th-large text-lg mb-1"></i>
                <span>Dashboard</span>
            </a>
            <a href="/admin/verifikasi" class="flex flex-col items-center text-xs text-sky-600 active">
                <i class="fas fa-check-circle text-lg mb-1" style="fill: rgba(3, 105, 161, 0.15);"></i>
                <span>Verifikasi</span>
            </a>
            <a href="/admin/books" class="flex flex-col items-center text-xs text-slate-500 hover:text-slate-900">
                <i class="fas fa-book text-lg mb-1"></i>
                <span>Data Buku</span>
            </a>
            <a href="/profile" class="flex flex-col items-center text-xs text-slate-500 hover:text-slate-900">
                <i class="fas fa-user text-lg mb-1"></i>
                <span>Profil</span>
            </a>
        </div>
    </nav>

    @include('partials.device-mode-toggle')

</body>
</html>
