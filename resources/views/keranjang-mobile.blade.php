<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang - Swara Aksara</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fa; }
        .font-serif-title { font-family: 'Playfair Display', serif; }



        .cart-item {
            background: white;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cart-item-content {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .cart-item-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(30, 83, 80, 0.1);
            color: #1e5350;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .cart-item-text h3 {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .cart-item-text p {
            font-size: 12px;
            color: #999;
            margin-top: 2px;
        }

        .delete-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #fee2e2;
            color: #dc2626;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .delete-btn:active {
            background: #fecaca;
        }

        .empty-state {
            text-align: center;
            padding: 40px 24px;
        }

        .empty-icon {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 16px;
        }

        .checkout-btn {
            width: 100%;
            background: #1e5350;
            color: white;
            border: none;
            padding: 14px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 24px;
            box-shadow: 0 4px 12px rgba(30, 83, 80, 0.2);
        }

        .checkout-btn:hover {
            background: #163f3d;
        }

        .checkout-btn:active {
            transform: scale(0.98);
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
            bottom: 0;
            left: 0;
            right: 0;
            background-color: white;
            border-radius: 20px 20px 0 0;
            padding: 24px;
            z-index: 50;
            max-height: 80vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(100%);
            }
            to {
                transform: translateY(0);
            }
        }

        .modal-content.active {
            display: block;
        }

        #qrCodeContainer {
            width: 100%;
            max-width: 320px;
            margin: 0 auto;
        }

        #qrCodeContainer canvas,
        #qrCodeContainer img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 16px;
            background: white;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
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
        <h2 class="text-2xl font-bold text-gray-900">Keranjang Pustaka</h2>
        <p class="text-gray-500 text-sm">Cek kembali buku yang ingin kamu pinjam</p>
    </section>

    <main class="px-6 pb-8">

        @if($cartItems->isEmpty())
            <!-- Empty State -->
            <div class="empty-state mt-16">
                <div class="empty-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Keranjang Kosong</h3>
                <p class="text-sm text-gray-600 mb-6">Belum ada buku yang ditambahkan ke keranjang</p>
                <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 bg-[#1e5350] hover:bg-[#163f3d] text-white font-semibold py-3 px-6 rounded-lg">
                    <i class="fas fa-book"></i>
                    Jelajahi Buku
                </a>
            </div>
        @else
            <!-- Cart Items -->
            <div class="mt-6">
                @foreach($cartItems as $item)
                    <div class="cart-item">
                        <div class="cart-item-content">
                            <div class="cart-item-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="cart-item-text">
                                <h3>{{ $item->katalog->title ?? 'Buku' }}</h3>
                                <p>{{ $item->katalog->author ?? 'Penulis Tidak Diketahui' }}</p>
                            </div>
                        </div>
                        <form action="{{ route('keranjang.remove', $item->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <!-- Checkout Button -->
            <form action="{{ route('keranjang.checkout') }}" method="POST" id="checkoutForm">
                @csrf
                <input type="hidden" id="returnDate" name="return_date" value="">
                <button type="button" onclick="openConfirmationModal()" class="checkout-btn">
                    <i class="fas fa-arrow-right"></i> Lanjutkan Peminjaman
                </button>
            </form>

            <!-- Back to Catalog Link -->
            <div class="text-center mt-4 pb-4">
                <a href="{{ route('katalog') }}" class="text-sm text-[#1e5350] hover:text-[#163f3d] font-medium">
                    <i class="fas fa-arrow-left"></i> Kembali ke Katalog
                </a>
            </div>
        @endif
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
        <a href="{{ route('profil') }}" class="flex flex-col items-center {{ request()->routeIs('profil') ? 'text-[#1e5350]' : 'text-gray-400' }} hover:text-[#1e5350] transition">
            <i class="fa-regular fa-user text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Akun</span>
        </a>
        <a href="{{ route('keranjang') }}" class="flex flex-col items-center text-[#1e5350]">
            <i class="fa-solid fa-cart-shopping text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Keranjang</span>
        </a>
    </nav>

    <!-- Modal Backdrop -->
    <div id="modalBackdrop" class="modal-backdrop" onclick="closeConfirmationModal()"></div>

    <!-- Confirmation Modal -->
    <div id="confirmationModal" class="modal-content">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Peminjaman</h2>
        <p class="text-sm text-gray-600 mb-6">Pastikan buku yang dipilih sudah benar.</p>

        <!-- Books Section -->
        <div class="mb-6">
            <p class="text-xs font-bold text-gray-600 uppercase mb-4">Buku yang akan dipinjam:</p>
            <div class="space-y-2">
                @foreach($cartItems as $item)
                    <div class="flex items-center gap-2">
                        <input type="checkbox" checked disabled class="form-checkbox rounded text-sky-600">
                        <span class="text-sm text-gray-900 font-medium">{{ $item->katalog->title }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Return Date Section -->
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-900 mb-3">Tanggal Pengembalian</label>
            <input type="date" id="returnDateInput" class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-sky-600 text-sm" required>
        </div>

        <!-- Action Buttons -->
        <button type="button" onclick="generateQrAndCheckout(event)" class="w-full bg-[#1e5350] hover:bg-[#163f3d] text-white font-bold py-3 px-4 rounded-lg mb-3 text-sm transition-all">
            <i class="fas fa-check-circle"></i> Konfirmasi & Pinjam
        </button>

        <button type="button" onclick="closeConfirmationModal()" class="w-full text-[#1e5350] hover:text-[#163f3d] font-medium py-2 text-sm transition-colors">
            Batal
        </button>
    </div>

    <!-- QR Code Modal -->
    <div id="qrCodeBackdrop" class="modal-backdrop" onclick="closeQrModal()"></div>
    <div id="qrCodeModal" class="modal-content max-h-[85vh]">
        <h2 class="text-xl font-bold text-gray-900 mb-4">QR Code Peminjaman</h2>
        <div id="qrCodeContainer" class="mb-4 flex items-center justify-center"></div>
        <p class="text-sm text-gray-600 mb-4">Tunjukkan QR ini saat mengambil buku atau untuk verifikasi di perpustakaan.</p>
        <button type="button" onclick="closeQrModal()" class="w-full text-[#1e5350] hover:text-[#163f3d] font-medium py-3 rounded-lg border border-gray-200 transition-colors">Tutup</button>
    </div>

    <script>
        function openConfirmationModal() {
            const today = new Date();
            const maxReturn = new Date(today.getTime() + (14 * 24 * 60 * 60 * 1000));
            const dateString = maxReturn.toISOString().split('T')[0];

            const returnInput = document.getElementById('returnDateInput');
            if (returnInput) {
                returnInput.value = dateString;
            }

            document.getElementById('modalBackdrop').classList.add('active');
            document.getElementById('confirmationModal').classList.add('active');
        }

        function closeConfirmationModal() {
            document.getElementById('modalBackdrop').classList.remove('active');
            document.getElementById('confirmationModal').classList.remove('active');
        }

        function generateQrAndCheckout(event) {
            const returnDate = document.getElementById('returnDateInput').value;
            if (!returnDate) {
                alert('Silahkan pilih tanggal pengembalian');
                return;
            }

            // Show loading state
            const button = event.currentTarget;
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = 'Generating QR Code...';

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
                    displayQrCode(data);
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

        function displayQrCode(data) {
            const qrContainer = document.getElementById('qrCodeContainer');
            qrContainer.innerHTML = '';

            if (data.qr_svg) {
                const img = new Image();
                img.src = 'data:image/svg+xml;base64,' + data.qr_svg;
                img.onload = () => {
                    const size = Math.min(window.innerWidth * 0.8, 320, 500);
                    const canvas = document.createElement('canvas');
                    canvas.width = size;
                    canvas.height = size;
                    canvas.style.width = '100%';
                    canvas.style.height = 'auto';
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#fff';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    qrContainer.appendChild(canvas);
                };
            } else {
                const imgUrl = data.qr_code || data.qr_code_url || data.qr_code_path;
                const img = new Image();
                img.src = imgUrl;
                img.alt = 'QR Code';
                img.style.width = '100%';
                img.style.height = 'auto';
                qrContainer.appendChild(img);
            }
        }

        function openQrModal() {
            document.getElementById('qrCodeBackdrop').classList.add('active');
            document.getElementById('qrCodeModal').classList.add('active');
        }

        function closeQrModal() {
            document.getElementById('qrCodeBackdrop').classList.remove('active');
            document.getElementById('qrCodeModal').classList.remove('active');
        }

        // Validate return date limit
        document.getElementById('returnDateInput').addEventListener('change', function() {
            const today = new Date();
            const maxDate = new Date(today.getTime() + (14 * 24 * 60 * 60 * 1000));
            const selectedDate = new Date(this.value);

            if (selectedDate > maxDate) {
                alert('Tanggal pengembalian maksimal 14 hari dari hari ini');
                this.value = maxDate.toISOString().split('T')[0];
            }

            if (selectedDate < today) {
                alert('Pilih tanggal yang tidak sudah lewat');
                this.value = today.toISOString().split('T')[0];
            }
        });
    </script>

</body>
</html>
