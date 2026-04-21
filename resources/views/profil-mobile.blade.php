<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profil - Swara Aksara</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fa; }
        .font-serif-title { font-family: 'Playfair Display', serif; }

        .member-card {
            background: linear-gradient(135deg, #1e5350 0%, #2d7a77 100%);
            border-radius: 24px;
            padding: 32px 20px;
            text-align: center;
            color: white;
            box-shadow: 0 15px 35px rgba(30, 83, 80, 0.15);
            position: relative;
            overflow: hidden;
        }

        .member-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            pointer-events: none;
        }

        .member-card-content {
            position: relative;
            z-index: 1;
        }

        .avatar {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 40px;
            font-weight: bold;
            color: #1e5350;
            border: 4px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .status-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-top: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .info-item {
            background: white;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .info-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            flex-shrink: 0;
            background: rgba(30, 83, 80, 0.15);
            color: #1e5350;
        }

        .info-label {
            font-size: 11px;
            color: #999;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 15px;
            color: #333;
            font-weight: 600;
            margin-top: 2px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .btn-edit {
            flex: 1;
            background: white;
            color: #1e5350;
            border: 2px solid #1e5350;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn-edit:active {
            background: #f0f0f0;
        }

        .btn-logout {
            width: 100%;
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 12px;
        }

        .btn-logout:active {
            background: #fecaca;
        }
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
        <h2 class="text-2xl font-bold text-gray-900">Profil Anggota</h2>
        <p class="text-gray-500 text-sm">Informasi akun anda</p>
    </section>

    <main class="px-6 pb-8">
        <div class="member-card mb-6">
            <div class="member-card-content">
                <div class="avatar">
                    @if(Auth::user() && Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto Profil">
                    @else
                        {{ strtoupper(substr(Auth::user()->name ?? 'M', 0, 1)) }}
                    @endif
                </div>

                <h2 class="text-xl font-bold">{{ Auth::user()->name ?? 'Member' }}</h2>
                <p class="text-sm text-teal-200">{{ '@' . (Auth::user()->username ?? strtolower(str_replace(' ', '', Auth::user()->name ?? 'member'))) }}</p>
                <span class="status-badge">
                    <i class="fas fa-check-circle"></i> Aktif
                </span>
            </div>
        </div>

        <!-- Info Items -->
        <div class="mb-6">
            <!-- No. Member -->
            <div class="info-item">
                <div class="info-icon blue">
                    <i class="fas fa-id-card"></i>
                </div>
                <div class="flex-1">
                    <div class="info-label">No. Member</div>
                    <div class="info-value">{{ Auth::user()->nomor_induk ?? 'PUJ-2024-2' }}</div>
                </div>
            </div>

            <!-- Lokasi/Domisili -->
            <div class="info-item">
                <div class="info-icon teal">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="flex-1">
                    <div class="info-label">Lokasi</div>
                    <div class="info-value">{{ Auth::user()->domisili ?? 'Tengarong' }}</div>
                </div>
            </div>

            <!-- Phone -->
            <div class="info-item">
                <div class="info-icon orange">
                    <i class="fas fa-phone"></i>
                </div>
                <div class="flex-1">
                    <div class="info-label">No. Telepon</div>
                    <div class="info-value">{{ Auth::user()->phone ?? '0812-1234' }}</div>
                </div>
            </div>

            <!-- Kategori -->
            <div class="info-item">
                <div class="info-icon blue">
                    <i class="fas fa-tag"></i>
                </div>
                <div class="flex-1">
                    <div class="info-label">Kategori</div>
                    <div class="info-value">{{ Auth::user()->kategori ?? 'Umum' }}</div>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="button-group">
            <a href="{{ route('profil.edit') }}" class="btn-edit">
                <i class="fas fa-edit"></i> Edit Profil
            </a>
        </div>

        <!-- Logout Button -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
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
        <a href="{{ route('profil') }}" class="flex flex-col items-center text-[#1e5350]">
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
