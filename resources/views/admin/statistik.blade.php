<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Statistik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <span>Data user</span>
                </a>
                <a href="{{ route('admin.statistics') }}" class="flex items-center gap-3 px-4 py-3 bg-teal-50 text-teal-700 rounded-lg font-medium text-sm transition">
                    <i class="far fa-chart-bar"></i>
                    <span>Statistik</span>
                </a>
                <a href="{{ route('admin.riwayat.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg font-medium text-sm transition">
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
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Statistik Pustaka</h1>
            <p class="text-gray-500 mt-1">Ringkasan aktivitas peminjaman bulan ini dan riwayat tahunan.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total Members -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Member</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalMembers }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-blue-600 text-lg"></i>
                    </div>
                </div>
            </div>

            <!-- Borrow Today -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Pinjam Hari Ini</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $borrowToday }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar text-yellow-600 text-lg"></i>
                    </div>
                </div>
            </div>

            <!-- Borrow This Month -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Pinjam Bulan Ini</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $borrowThisMonth }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-down text-green-600 text-lg"></i>
                    </div>
                </div>
            </div>

            <!-- Return This Month -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Kembali Bulan Ini</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $returnThisMonth }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-up text-purple-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart and Top Readers -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chart -->
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 mb-6">Statistik Peminjaman vs Pengembalian</h2>
                <canvas id="statsChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Top Readers -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-crown text-yellow-500"></i>
                    Top Readers
                </h2>
                <div class="space-y-4">
                    @forelse($topReaders as $index => $reader)
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100 last:border-b-0">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-teal-100 rounded-full flex items-center justify-center text-sm font-bold text-teal-700">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 truncate">{{ $reader->name ?? $reader->username }}</p>
                                <p class="text-xs text-gray-500">Member Aktif</p>
                            </div>
                        </div>
                        <span class="font-bold text-gray-800">{{ $reader->peminjamans_count ?? 0 }}</span>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Tidak ada data pembaca.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <script>
        const ctx = document.getElementById('statsChart').getContext('2d');
        const monthlyStats = {!! json_encode($monthlyStats) !!};

        const labels = monthlyStats.map(m => m.month);
        const borrowData = monthlyStats.map(m => m.borrow);
        const returnData = monthlyStats.map(m => m.return);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Peminjaman',
                        data: borrowData,
                        backgroundColor: '#0d9488',
                        borderRadius: 4,
                        borderSkipped: false
                    },
                    {
                        label: 'Pengembalian',
                        data: returnData,
                        backgroundColor: '#64748b',
                        borderRadius: 4,
                        borderSkipped: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 15
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 16
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
