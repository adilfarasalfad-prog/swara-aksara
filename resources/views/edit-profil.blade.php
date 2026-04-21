<html lang="id" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Profil - EduInv</title>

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
        .modal {
            display: none;
            position: fixed;
            z-index: 50;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>

</head>
<body class="flex h-screen overflow-hidden" style="background-color: #f3f0ea;">

    <aside class="w-64 bg-white shadow-lg flex flex-col">
        <div class="p-6 border-b">
            <div class="flex items-center gap-2">
                <div class="bg-teal-700 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M6 2C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2H6M6 4H13V9H18V20H6V4M8 12V14H16V12H8M8 16V18H13V16H8Z"/></svg>
                </div>
                <h1 class="text-xl font-bold text-gray-800">EduInv</h1>
            </div>
        </div>

        <nav class="flex-1 py-6 px-4 space-y-2">
            <a href="{{ route('katalog') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('katalog') || request()->is('kategori/*') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4 6H2V20C2 21.1 2.9 22 4 22H18V20H4V6M20 2H8C6.9 2 6 2.9 6 4V16C6 17.1 6.9 18 8 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2M20 16H8V4H20V16M10 9H18V11H10V9M10 12H14V14H10V12Z"/></svg>
                <span class="font-medium">Katalog</span>
            </a>
            <a href="{{ route('riwayat') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('riwayat') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5,8H12V13L16.28,15.54L17,14.33L13.5,12.25V8M13,3A9,9 0 0,0 4,12H1L4.96,16.03L9,12H6A7,7 0 0,1 13,5A7,7 0 0,1 20,12A7,7 0 0,1 13,19C11.07,19 9.32,18.21 8.06,16.94L6.64,18.36C8.27,20 10.5,21 13,21A9,9 0 0,0 22,12A9,9 0 0,0 13,3"/></svg>
                <span class="font-medium">Riwayat</span>
            </a>
            <a href="{{ route('profil') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('profil') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/></svg>
                <span class="font-medium">Profil Saya</span>
            </a>
            <a href="{{ route('keranjang') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('keranjang') ? 'bg-teal-700 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7,18C5.9,18 5,18.9 5,20A2,2 0 0,0 7,22A2,2 0 0,0 9,20C9,18.9 8.1,18 7,18M1,2V4H3L6.6,11.59L5.24,14.04C5.09,14.32 5,14.65 5,15A2,2 0 0,0 7,17H19V15H7.42A0.25,0.25 0 0,1 7.17,14.75C7.17,14.7 7.18,14.66 7.2,14.63L8.1,13H15.55C16.3,13 16.96,12.58 17.3,11.97L20.88,5.5C20.95,5.34 21,5.17 21,5A1,1 0 0,0 20,4H5.21L4.27,2M17,18C15.9,18 15,18.9 15,20A2,2 0 0,0 17,22A2,2 0 0,0 19,20C19,18.9 18.1,18 17,18Z"/></svg>
                <span class="font-medium">Keranjang</span>
            </a>
        </nav>

        <div class="p-4 border-t space-y-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg text-orange-600 hover:bg-orange-50 w-full transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M16,17V14H9V10H16V7L21,12L16,17M14,2A2,2 0 0,1 16,4V6H14V4H5V20H14V18H16V20A2,2 0 0,1 14,22H5A2,2 0 0,1 3,20V4A2,2 0 0,1 5,2H14Z"/></svg>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto">
        <div class="p-8">
            <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-8">
                <h1 class="text-3xl font-bold text-teal-800 mb-2">Edit Informasi Akun</h1>
                <p class="text-gray-600 mb-8">Perbarui data diri kamu agar tetap valid.</p>

                <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nomor Pelanggan (Read Only) -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Nomor Pelanggan</label>
                        <input type="text" value="{{ Auth::user()->nomor_induk ?? 'PLG-2026-000' }}" disabled
                               class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg text-gray-600 cursor-not-allowed">
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-700 focus:border-transparent"
                               placeholder="Masukkan nama lengkap Anda">
                    </div>

                    <!-- Username & Jenis Kelamin (Grid) -->
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">Username</label>
                            <input type="text" name="username" value="{{ Auth::user()->username ?? '' }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-700 focus:border-transparent"
                                   placeholder="Masukkan username">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">Jenis Kelamin</label>
                            <select name="jenis_kelamin"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-700 focus:border-transparent">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ Auth::user()->jenis_kelamin === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ Auth::user()->jenis_kelamin === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <!-- Pekerjaan & Domisili (Grid) -->
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">Pekerjaan / Status</label>
                            <input type="text" name="pekerjaan" value="{{ Auth::user()->pekerjaan ?? '' }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-700 focus:border-transparent"
                                   placeholder="Masukkan pekerjaan/status Anda">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2">Domisili / Kota</label>
                            <input type="text" name="domisili" value="{{ Auth::user()->domisili ?? '' }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-700 focus:border-transparent"
                                   placeholder="Masukkan domisili/kota Anda">
                        </div>
                    </div>

                    <!-- Password Baru (Optional) -->
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Photo Profil</label>
                        <div class="flex gap-6 items-start">
                            <div>
                                <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden border-2 border-gray-200">
                                    @if(Auth::user()->profile_photo)
                                        <img id="currentPhoto" src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto Profil" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/></svg>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 mt-2">{{ Auth::user()->profile_photo ? 'Foto saat ini' : 'Belum ada foto' }}</p>
                            </div>
                            <div class="flex-1">
                                <input type="file" name="profile_photo" accept="image/*" id="photoInput"
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-100 file:text-teal-700 hover:file:bg-teal-200">
                                <p class="text-xs text-gray-500 mt-2">JPG, PNG, maksimal 2MB</p>
                                <div id="previewContainer" class="mt-4"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Password Baru (Optional) -->
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Password Baru (Opsional)</label>
                        <input type="password" name="password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-700 focus:border-transparent"
                               placeholder="Biarkan kosong jika tidak ingin ganti password">
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3">
                        <a href="{{ route('profil') }}"
                           class="flex-1 py-3 px-4 border-2 border-gray-400 text-gray-700 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-center">
                            Batal
                        </a>
                        <button type="submit"
                                class="flex-1 py-3 px-4 bg-teal-800 text-white rounded-lg font-semibold hover:bg-teal-900 transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="bg-white rounded-2xl shadow-2xl p-12 w-96 text-center">
            <div class="flex justify-center mb-6">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Berhasil Diupdate!</h2>
            <p class="text-gray-600 mb-6">Data profil kamu sudah berhasil diperbaharui.</p>
            <button onclick="closeModal()" class="px-6 py-3 bg-teal-800 text-white rounded-lg font-semibold hover:bg-teal-900 transition-colors">
                Oke, Siap!
            </button>
        </div>
    </div>

    <script>
        // Photo preview functionality
        document.addEventListener('DOMContentLoaded', function() {
            const photoInput = document.getElementById('photoInput');
            const previewContainer = document.getElementById('previewContainer');

            photoInput.addEventListener('change', function() {
                previewContainer.innerHTML = '';
                const file = this.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.createElement('div');
                    preview.className = 'mt-4';
                    preview.innerHTML = `
                        <p class="text-xs text-gray-500 mb-2">Preview:</p>
                        <img src="${e.target.result}" alt="Preview" class="w-32 h-32 object-cover rounded-lg border-2 border-teal-500">
                    `;
                    previewContainer.appendChild(preview);
                };
                reader.readAsDataURL(file);
            });
        });

        function closeModal() {
            const modal = document.getElementById('successModal');
            modal.classList.remove('show');
            // Redirect to profil page after closing modal
            setTimeout(() => {
                window.location.href = "{{ route('profil') }}";
            }, 300);
        }

        // Show modal if there's a success message
        @if(session('success'))
            document.addEventListener('DOMContentLoaded', function() {
                const modal = document.getElementById('successModal');
                modal.classList.add('show');
            });
        @endif
    </script>

</body>
</html>
