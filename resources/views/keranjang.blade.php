<html lang="id" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Peminjaman - EduInv</title>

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
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
        }

        .modal-backdrop.active {
            display: block;
        }

        .modal-content {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            border-radius: 1.5rem;
            padding: 2.5rem;
            z-index: 50;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        .modal-content.active {
            display: block;
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden" style="background-color: #f3f0ea;">

    <aside class="w-64 bg-white shadow-lg flex flex-col transition-colors duration-300">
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
                @if(!$cartItems->isEmpty())
                <span class="ml-auto bg-orange-500 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center">
                    {{ $cartItems->count() }}
                </span>
                @endif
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
        <header class="bg-white shadow-sm border-b px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-teal-700">Keranjang Pustaka</h1>
                    <p class="text-gray-600 mt-1">Cek kembali buku yang ingin kamu pinjam.</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="font-semibold text-gray-900">{{ Auth::user()->name ?? 'Member' }}</p>
                        <p class="text-sm text-gray-500">Member Aktif</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold text-xl overflow-hidden border-2 border-orange-600">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto {{ Auth::user()->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(Auth::user()->name ?? 'M', 0, 1)) }}
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <div class="p-8">
            @if($cartItems->isEmpty())
                <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                    <svg class="w-24 h-24 mx-auto mb-6 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7,18C5.9,18 5,18.9 5,20A2,2 0 0,0 7,22A2,2 0 0,0 9,20C9,18.9 8.1,18 7,18M1,2V4H3L6.6,11.59L5.24,14.04C5.09,14.32 5,14.65 5,15A2,2 0 0,0 7,17H19V15H7.42A0.25,0.25 0 0,1 7.17,14.75C7.17,14.7 7.18,14.66 7.2,14.63L8.1,13H15.55C16.3,13 16.96,12.58 17.3,11.97L20.88,5.5C20.95,5.34 21,5.17 21,5A1,1 0 0,0 20,4H5.21L4.27,2M17,18C15.9,18 15,18.9 15,20A2,2 0 0,0 17,22A2,2 0 0,0 19,20C19,18.9 18.1,18 17,18Z"/>
                    </svg>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Keranjang Kosong</h2>
                    <p class="text-gray-600 mb-6">Belum ada buku yang ditambahkan ke keranjang</p>
                    <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 2L14 6.5V17.5L19 13V2M6.5 5C4.55 5 2.45 5.4 1 6.5V21.16C1 21.41 1.25 21.66 1.5 21.66C1.6 21.66 1.65 21.59 1.75 21.59C3.1 20.94 5.05 20.5 6.5 20.5C8.45 20.5 10.55 20.9 12 22C13.35 21.15 15.8 20.5 17.5 20.5C19.15 20.5 20.85 20.81 22.25 21.56C22.35 21.61 22.4 21.59 22.5 21.59C22.75 21.59 23 21.34 23 21.09V6.5C22.4 6.05 21.75 5.75 21 5.5V19C19.9 18.65 18.7 18.5 17.5 18.5C15.8 18.5 13.35 19.15 12 20V6.5C10.55 5.4 8.45 5 6.5 5Z"/></svg>
                        Jelajahi Buku
                    </a>
                </div>
            @else
                <div class="max-w-3xl">
                    <div class="mb-8">
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">Keranjang Pustaka</h1>
                        <p class="text-gray-600">Cek kembali buku yang ingin kamu pinjam.</p>
                    </div>

                    <div class="space-y-3 mb-8">
                        @foreach($cartItems as $item)
                        <div class="flex items-center justify-between py-4 border-b border-gray-200 last:border-b-0">
                            <div class="flex items-center gap-4 flex-1">
                                <svg class="w-6 h-6 text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M6 2C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2H6M6 4H13V9H18V20H6V4M8 12V14H16V12H8M8 16V18H13V16H8Z"/></svg>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-lg">{{ $item->katalog->title }}</h3>
                                    <p class="text-gray-500 text-sm">{{ $item->katalog->author ?? 'Author Unknown' }}</p>
                                </div>
                            </div>

                            <form action="{{ route('keranjang.remove', $item->id) }}" method="POST" class="ml-4">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition-colors p-2">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z"/></svg>
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>

                    <form action="{{ route('keranjang.checkout') }}" method="POST" id="checkoutForm">
                        @csrf
                        <input type="hidden" id="returnDate" name="return_date" value="">
                        <button type="button" onclick="openConfirmationModal()" class="w-full bg-teal-700 hover:bg-teal-800 text-white font-bold py-4 px-6 rounded-2xl transition-all duration-200 shadow-md hover:shadow-lg active:scale-95 flex items-center justify-center gap-2">
                            <span>Lanjut Peminjaman</span>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M5,11H19V13H5V11M8,18H4V14H8V18M19.5,4C20.33,4 21,4.67 21,5.5V15.5C21,16.33 20.33,17 19.5,17H4V19H3V4H4V2H6V4H18V2H20V4H19.5Z"/></svg>
                        </button>
                    </form>

                    <a href="{{ route('katalog') }}" class="flex items-center justify-center gap-2 text-gray-600 hover:text-gray-900 transition-colors mt-4">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z"/></svg>
                        <span class="font-medium">Kembali ke Katalog</span>
                    </a>
                </div>
            @endif
        </div>
    </main>

    <!-- Modal Backdrop -->
    <div id="modalBackdrop" class="modal-backdrop" onclick="closeConfirmationModal()"></div>

    <!-- Confirmation Modal -->
    <div id="confirmationModal" class="modal-content">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Konfirmasi Peminjaman</h2>
        <p class="text-gray-500 mb-6">Pastikan buku yang dipilih sudah benar.</p>

        <!-- Books Section -->
        <div class="mb-6">
            <p class="text-sm font-bold text-gray-600 uppercase mb-4">Buku yang akan dipinjam:</p>
            <div class="space-y-3">
                @foreach($cartItems as $item)
                <div class="flex items-center gap-3">
                    <input type="checkbox" checked disabled class="w-5 h-5 text-teal-700 rounded">
                    <span class="text-gray-900 font-medium">{{ $item->katalog->title }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Return Date Section -->
        <div class="mb-8">
            <label class="block text-sm font-bold text-gray-900 mb-3">Tanggal Pengembalian (Maks 14 Hari)</label>
            <div class="relative">
                <input type="date" id="returnDateInput" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-100 transition-all" required>
                <svg class="absolute right-4 top-3.5 w-5 h-5 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H18V1H16V3H8V1H6V3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3M19 19H5V8H19V19Z"/></svg>
            </div>
        </div>

        <!-- Action Buttons -->
        <button type="button" onclick="generateQrAndCheckout()" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 px-6 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg active:scale-95 mb-4">
            Buat QR Code & Pinjam
        </button>

        <button type="button" onclick="closeConfirmationModal()" class="w-full text-teal-700 hover:text-teal-800 font-medium py-2 transition-colors">
            Batal
        </button>
    </div>

    <!-- QR Code Display Modal -->
    <div id="qrCodeBackdrop" class="modal-backdrop" onclick="closeQrModal()"></div>
    <div id="qrCodeModal" class="modal-content">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">QR Code Peminjaman</h2>
            <p class="text-gray-600 mb-6">Tunjukkan QR code ini ke admin untuk verifikasi peminjaman:</p>

            <div id="qrCodeContainer" class="flex justify-center mb-6">
                <!-- QR Code will be inserted here -->
            </div>

            <div id="transactionInfo" class="bg-gray-100 rounded-lg p-4 mb-6 text-left">
                <p class="text-sm text-gray-600 mb-2"><span class="font-semibold">ID Transaksi:</span> <span id="transactionId"></span></p>
                <p class="text-sm text-gray-600 mb-2"><span class="font-semibold">Jumlah Buku:</span> <span id="bookCount"></span></p>
                <p class="text-sm text-gray-600"><span class="font-semibold">Buku:</span> <span id="bookTitles" class="break-words"></span></p>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4 rounded">
                <p class="text-blue-700 font-semibold">📱 Tampilkan QR ini ke petugas perpustakaan</p>
                <p class="text-blue-600 text-sm mt-1">Petugas akan memindai QR code untuk memverifikasi peminjaman Anda.</p>
            </div>

            <button type="button" onclick="closeQrModal()" class="w-full text-gray-600 hover:text-gray-900 font-medium py-2 transition-colors">
                Tutup
            </button>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successBackdropUser" class="modal-backdrop" onclick="closeSuccessModal()"></div>
    <div id="successModalUser" class="modal-content">
        <div class="text-center">
            <div class="text-5xl font-bold text-green-500 mb-4">✓</div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Peminjaman Berhasil!</h2>
            <p class="text-gray-600 mb-6">Peminjaman buku Anda telah diverifikasi dan disetujui oleh petugas perpustakaan.</p>
            <button type="button" onclick="redirectToDashboard()" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                Lihat Riwayat Peminjaman
            </button>
        </div>
    </div>

    <script>
        // Function to open confirmation modal
        function openConfirmationModal() {
            // Set default return date (14 days from today)
            const today = new Date();
            const returnDate = new Date(today.getTime() + (14 * 24 * 60 * 60 * 1000));
            const dateString = returnDate.toISOString().split('T')[0];
            document.getElementById('returnDateInput').value = dateString;

            // Show modal
            document.getElementById('modalBackdrop').classList.add('active');
            document.getElementById('confirmationModal').classList.add('active');
        }

        // Function to close confirmation modal
        function closeConfirmationModal() {
            document.getElementById('modalBackdrop').classList.remove('active');
            document.getElementById('confirmationModal').classList.remove('active');
        }

        // Function to generate QR code
        function generateQrAndCheckout() {
            const returnDate = document.getElementById('returnDateInput').value;
            if (!returnDate) {
                alert('Pilih tanggal pengembalian terlebih dahulu');
                return;
            }

            // Show loading state
            const button = event.target;
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = 'Generating QR Code...';

            // Send AJAX request to generate QR code
            fetch('{{ route("keranjang.generateQr") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    return_date: returnDate
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Display QR code
                    displayQrCode(data);

                    // Close confirmation modal and open QR modal
                    closeConfirmationModal();
                    openQrModal();
                } else {
                    alert('Error: ' + (data.message || 'Gagal generate QR code'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal generate QR code. Silakan coba lagi.');
            })
            .finally(() => {
                button.disabled = false;
                button.textContent = originalText;
            });
        }

        // Function to display QR code
        function displayQrCode(data) {
            // Insert QR code image (SVG rendered to canvas for reliable scanning)
            const qrContainer = document.getElementById('qrCodeContainer');
            qrContainer.innerHTML = '';
            if (data.qr_svg) {
                const svgData = atob(data.qr_svg);
                const img = new Image();
                img.src = 'data:image/svg+xml;base64,' + data.qr_svg;
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = 500;
                    canvas.height = 500;
                    const ctx = canvas.getContext('2d');
                    // draw white background
                    ctx.fillStyle = '#fff';
                    ctx.fillRect(0,0,canvas.width,canvas.height);
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    qrContainer.appendChild(canvas);
                };
            } else {
                // fallback display rawqr
                const imgUrl = data.qr_code || data.qr_code_url || data.qr_code_path;
                qrContainer.innerHTML = '<img src="' + imgUrl + '" alt="QR Code">';
            }
            document.getElementById('transactionId').textContent = data.transaction_id;
            document.getElementById('bookCount').textContent = data.book_count;
            document.getElementById('bookTitles').textContent = data.book_titles;

            // Store return date for final checkout
            document.getElementById('returnDate').value = document.getElementById('returnDateInput').value;
        }

        // Function to open QR code modal
        function openQrModal() {
            document.getElementById('qrCodeBackdrop').classList.add('active');
            document.getElementById('qrCodeModal').classList.add('active');
        }

        // Function to close QR code modal
        function closeQrModal() {
            document.getElementById('qrCodeBackdrop').classList.remove('active');
            document.getElementById('qrCodeModal').classList.remove('active');
        }

        // Function to confirm checkout after QR is displayed
        // Function to close success modal
        function closeSuccessModal() {
            document.getElementById('successBackdropUser').classList.remove('active');
            document.getElementById('successModalUser').classList.remove('active');
        }

        // Redirect to riwayat after success
        function redirectToDashboard() {
            window.location.href = '{{ route("riwayat") }}';
        }

        // Listen for success from admin verification via polling or event
        // For now, user will see success when they refresh or after admin verifies

        // Close modal when clicking outside (on backdrop)
        document.getElementById('modalBackdrop').addEventListener('click', function(e) {
            if (e.target === this) {
                closeConfirmationModal();
            }
        });

        // Close QR modal when clicking outside (on backdrop)
        if (document.getElementById('qrCodeBackdrop')) {
            document.getElementById('qrCodeBackdrop').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeQrModal();
                }
            });
        }

        // Close success modal when clicking outside
        if (document.getElementById('successBackdropUser')) {
            document.getElementById('successBackdropUser').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeSuccessModal();
                }
            });
        }

        // Constrain date selection to max 14 days
        document.getElementById('returnDateInput').addEventListener('change', function() {
            const today = new Date();
            const maxDate = new Date(today.getTime() + (14 * 24 * 60 * 60 * 1000));
            const selectedDate = new Date(this.value);

            if (selectedDate > maxDate) {
                alert('Tanggal pengembalian maksimal 14 hari dari hari ini');
                const dateString = maxDate.toISOString().split('T')[0];
                this.value = dateString;
            }

            if (selectedDate < today) {
                alert('Pilih tanggal yang tidak sudah lewat');
                const dateString = today.toISOString().split('T')[0];
                this.value = dateString;
            }
        });
    </script>

</body>
</html>
