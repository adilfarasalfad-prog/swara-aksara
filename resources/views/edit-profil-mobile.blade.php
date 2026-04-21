<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Profil - Swara Aksara</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background: radial-gradient(circle at top left, rgba(14, 165, 233, 0.25), transparent 45%),
                        radial-gradient(circle at bottom right, rgba(236, 72, 153, 0.2), transparent 55%),
                        linear-gradient(135deg, #fafafa 0%, #f3f7ff 100%);
            min-height: 100vh;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .decor-circle {
            position: absolute;
            border-radius: 9999px;
            opacity: 0.45;
            filter: blur(40px);
            pointer-events: none;
        }

        .decor-top {
            width: 240px;
            height: 240px;
            top: -90px;
            left: -90px;
            background: rgba(14, 165, 233, 0.35);
        }

        .decor-bottom {
            width: 280px;
            height: 280px;
            bottom: -90px;
            right: -90px;
            background: rgba(236, 72, 153, 0.28);
        }

        .card {
            background: rgba(255,255,255,0.88);
            backdrop-filter: blur(16px);
            border-radius: 24px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.08);
            padding: 20px;
        }

        .field {
            margin-bottom: 14px;
        }

        .field label {
            display: block;
            font-weight: 600;
            font-size: 12px;
            color: #334155;
            margin-bottom: 6px;
            letter-spacing: 0.2px;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid rgba(148,163,184,0.6);
            background: rgba(255,255,255,0.9);
            outline: none;
            transition: all 0.2s ease;
        }

        .field input:focus,
        .field select:focus {
            border-color: rgba(14,165,233,0.7);
            box-shadow: 0 0 0 4px rgba(14,165,233,0.12);
        }

        .avatar {
            width: 92px;
            height: 92px;
            border-radius: 24px;
            overflow: hidden;
            border: 3px solid rgba(14, 165, 233, 0.4);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.9);
            margin: 0 auto 14px;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border-radius: 16px;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.3px;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-secondary {
            background: rgba(148,163,184,0.15);
            color: #334155;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0e5a5c 0%, #0f766e 100%);
            color: #fff;
        }

        .btn-primary:active {
            transform: scale(0.98);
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

        /* Keep fields from zooming on mobile for shorter forms */
        input, select {
            font-size: 15px;
        }
    </style>
</head>
<body class="relative overflow-hidden">

    <div class="decor-circle decor-top"></div>
    <div class="decor-circle decor-bottom"></div>

    <div class="max-w-md mx-auto h-screen flex flex-col overflow-hidden">
        <header class="pt-10 pb-4">
            <h1 class="text-2xl font-bold text-slate-900">Edit Informasi Akun</h1>
            <p class="text-sm text-slate-500 mt-1">Perbarui data diri kamu agar tetap valid.</p>
        </header>

        <div class="card">
            <div class="text-center mb-6">
                <div class="avatar">
                    @if(Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto Profil">
                    @else
                        <span class="text-4xl font-bold text-slate-700">{{ strtoupper(substr(Auth::user()->name ?? 'M', 0, 1)) }}</span>
                    @endif
                </div>
                <p class="text-sm text-slate-500">Nomor Pelanggan</p>
                <p class="text-lg font-semibold text-slate-900">{{ Auth::user()->nomor_induk ?? 'PLG-2026-000' }}</p>
            </div>

            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="field">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="field">
                    <label>Username</label>
                    <input type="text" name="username" value="{{ Auth::user()->username ?? '' }}" placeholder="Masukkan username" required>
                </div>

                <div class="field">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="">Pilih</option>
                        <option value="Laki-laki" {{ Auth::user()->jenis_kelamin === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ Auth::user()->jenis_kelamin === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="field">
                    <label>Pekerjaan / Status</label>
                    <input type="text" name="pekerjaan" value="{{ Auth::user()->pekerjaan ?? '' }}" placeholder="Contoh: Mahasiswa">
                </div>

                <div class="field">
                    <label>Domisili / Kota</label>
                    <input type="text" name="domisili" value="{{ Auth::user()->domisili ?? '' }}" placeholder="Contoh: Jakarta">
                </div>

                <div class="field">
                    <label>Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin ganti">
                </div>

                <div class="field">
                    <label>Foto Profil (Opsional)</label>
                    <input type="file" name="profile_photo" accept="image/*" class="border border-gray-200 rounded-lg" />
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <a href="{{ route('profil') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <div class="mt-6 text-center text-xs text-slate-500">
            * Pastikan data yang dimasukkan benar.
        </div>
        </main>
    </div>

    <nav class="bottom-nav fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur border-t border-slate-200 px-4 py-3">
        <div class="max-w-md mx-auto flex justify-between">
            <a href="{{ route('katalog') }}" class="flex flex-col items-center text-xs text-slate-500 {{ request()->routeIs('katalog') || request()->is('kategori/*') ? 'active text-sky-600' : '' }}">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"></path></svg>
                Katalog
            </a>
            <a href="{{ route('riwayat') }}" class="flex flex-col items-center text-xs text-slate-500 {{ request()->routeIs('riwayat') ? 'active text-sky-600' : '' }}">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Riwayat
            </a>
            <a href="{{ route('profil') }}" class="flex flex-col items-center text-xs text-slate-500 {{ request()->routeIs('profil') || request()->routeIs('profil.edit') ? 'active text-sky-600' : '' }}">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.68 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Akun
            </a>
            <a href="{{ route('keranjang') }}" class="flex flex-col items-center text-xs text-slate-500 {{ request()->routeIs('keranjang') ? 'active text-sky-600' : '' }}">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.682 7.557A1 1 0 006.313 22h11.374a1 1 0 00.995-.887L20 13M7 13l-4-8m0 0L5.4 5m0 0h13.2"></path></svg>
                Keranjang
            </a>
        </div>
    </nav>

    @include('partials.device-mode-toggle')

</body>
</html>
