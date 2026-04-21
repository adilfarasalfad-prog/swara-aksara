<html lang="en" class="{{ Auth::user() && Auth::user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/dark-mode.css">
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f3f0ea; font-family: 'Poppins', sans-serif; }

        /* Dark mode styles */
        .dark body { background-color: #1f2937; }

        #reader { width: 100%; }
    </style>
</head>
<body class="flex h-screen">

    <aside class="w-72 bg-white flex flex-col justify-between py-8 px-6 shadow-sm">
        <div>
            <div class="flex items-center gap-2 mb-12">
                <div class="w-8 h-8 bg-teal-700 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shield-alt text-white text-sm"></i>
                </div>
                <h2 class="font-bold text-gray-800 text-lg">AdminPanel</h2>
            </div>

            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-6">MENU UTAMA</p>
            <nav class="space-y-3">
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 bg-teal-700 text-white rounded-lg font-medium text-sm transition hover:bg-teal-800">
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
        <h1 class="text-3xl font-bold text-gray-800 mb-12">Dashboard Admin</h1>

        <div class="grid grid-cols-2 gap-8 mb-12">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-4xl font-bold text-gray-800 mb-1">{{ $statistics['total_anggota'] ?? 20 }}</p>
                        <p class="text-gray-500 font-medium text-sm">Total Siswa</p>
                    </div>
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-circle text-gray-400 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-4xl font-bold text-gray-800 mb-1">{{ $statistics['total_buku'] ?? 40 }}</p>
                        <p class="text-gray-500 font-medium text-sm">Total Buku</p>
                    </div>
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="far fa-bookmark text-gray-400 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8">
            <!-- QR Scanner -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Scan QR Code</h3>
                    <div class="flex items-center gap-3">
                        <select id="cameraSelect" class="text-sm px-2 py-1 rounded-lg border border-gray-200 bg-white" title="Pilih kamera">
                            <option value="">Default</option>
                        </select>
                        <button id="refreshCams" type="button" class="px-2 py-1 bg-gray-100 text-sm rounded-lg hover:bg-gray-200">Refresh</button>
                        <button id="toggleScan" onclick="handleToggle();" class="z-10 px-3 py-1 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">
                            Mulai
                        </button>
                    </div>
                </div>
                <div id="reader" class="rounded-2xl overflow-hidden bg-black mb-4" style="display: none; height: 400px;"></div>
                <div id="scanPreview" class="bg-gray-100 rounded-2xl h-64 flex flex-col items-center justify-center mb-4 p-4">
                    <div class="text-center">
                        <i class="fas fa-camera text-gray-400 text-4xl mb-3"></i>
                        <p id="previewText" class="text-gray-500 text-sm">Tekan tombol "Mulai" untuk aktivasi kamera</p>
                    </div>
                </div>
                <div id="scanResult" class="text-xs text-gray-500 text-center">Menunggu scan...</div>
                <div id="libStatus" class="text-xs text-gray-400 text-center mt-2">Library: checking...</div>
                <div id="helperText" class="text-xs text-gray-500 text-center mt-3 hidden">
                    Library gagal. Gunakan <strong>Input Manual</strong> (kolom kanan) atau <a href="/SCANNER_INSTRUCTIONS.md" target="_blank" class="text-teal-600 underline">lihat instruksi</a>.
                </div>
            </div>

            <!-- Manual Input -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Input Manual</h3>
                <p class="text-gray-500 text-sm mb-6">Masukkan kode transaksi jika scanner gagal.</p>
                <form id="manualForm" class="space-y-4">
                    <input type="text" id="manualCode" placeholder="Contoh: PINJAM-4-XXXX"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-700 text-sm placeholder-gray-400">
                    <button type="submit" class="w-full bg-teal-700 text-white py-3 rounded-xl font-medium hover:bg-teal-800 transition font-semibold">
                        Cek Data
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Verification Popup Modal -->
    <div id="verificationBackdrop" class="fixed inset-0 bg-black/50 hidden z-40 flex items-center justify-center">
        <div class="bg-white rounded-3xl p-8 max-w-md w-11/12 shadow-2xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Verifikasi Peminjaman</h2>
            <div id="verificationDetails" class="space-y-3 mb-6 bg-gray-50 p-4 rounded-xl">
                <p><span class="font-semibold text-gray-700">ID Peminjaman:</span> <span id="verifTransId" class="text-teal-700 font-mono"></span></p>
                <p><span class="font-semibold text-gray-700">Siswa:</span> <span id="verifUserName"></span></p>
                <p><span class="font-semibold text-gray-700">Jumlah Buku:</span> <span id="verifBookCount"></span></p>
                <p><span class="font-semibold text-gray-700">Tanggal Kembali:</span> <span id="verifReturnDate"></span></p>
            </div>
            <button onclick="submitVerification()" class="w-full bg-teal-700 hover:bg-teal-800 text-white font-bold py-3 px-6 rounded-xl transition mb-3">
                Verifikasi & Setujui
            </button>
            <button onclick="closeVerificationModal()" class="w-full text-gray-600 hover:text-gray-800 py-2">
                Batal
            </button>
        </div>
    </div>

    <!-- Success Popup Modal -->
    <div id="successBackdrop" class="fixed inset-0 bg-black/50 hidden z-40 flex items-center justify-center">
        <div class="bg-white rounded-3xl p-8 max-w-md w-11/12 shadow-2xl text-center">
            <div class="text-5xl mb-4">✓</div>
            <h2 class="text-2xl font-bold text-green-600 mb-2">Peminjaman Berhasil!</h2>
            <p id="successMessage" class="text-gray-600 mb-6">Peminjaman telah diverifikasi dan disetujui.</p>
            <button onclick="closeSuccessModal()" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-xl transition">
                Tutup
            </button>
        </div>
    </div>

    <script>
        let html5QrcodeScanner = null;
        let scannerStarted = false;
        let availableCameras = [];
        let currentScanData = null;

        // Initialization (script is placed at the end of body, so DOM is ready)
        console.log('Html5Qrcode available (initial):', !!window.Html5Qrcode);

        // Ensure html5-qrcode library is loaded (dynamic loader fallback)
        function loadScript(src) {
            return new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = src;
                s.async = true;
                s.onload = () => resolve();
                s.onerror = () => reject(new Error('Failed to load ' + src));
                document.head.appendChild(s);
            });
        }

        async function ensureHtml5Qrcode() {
            if (window.Html5Qrcode) return;

            const paths = [
                '/js/html5-qrcode.min.js',                             // local copy (most reliable)
                'https://unpkg.com/html5-qrcode@2.3.4/dist/html5-qrcode.min.js'  // CDN fallback
            ];

            for (const path of paths) {
                try {
                    console.log('Attempting to load from:', path);
                    await loadScript(path);

                    // Small delay to ensure script executes
                    await new Promise(resolve => setTimeout(resolve, 100));

                    // Verify library actually loaded
                    if (window.Html5Qrcode) {
                        console.log('✓ Successfully loaded:', path);
                        const source = path.startsWith('/js') ? 'local' : 'CDN';
                        const libStatus = document.getElementById('libStatus');
                        if (libStatus) libStatus.textContent = `Library: loaded from ${source}`;
                        return;
                    } else {
                        console.warn('Script loaded but Html5Qrcode not defined:', path);
                    }
                } catch (e) {
                    console.warn(`Load failed (${path}):`, e && e.message ? e.message : e);
                }
            }

            // All paths failed
            const libStatus = document.getElementById('libStatus');
            if (libStatus) libStatus.textContent = 'Library: failed to load from all sources';
            throw new Error('Could not load html5-qrcode from any source');
        }

        // UI helpers
        function setUIToStarted() {
            const btn = document.getElementById('toggleScan');
            btn.textContent = 'Hentikan';
            btn.classList.add('bg-red-600', 'hover:bg-red-700');
            btn.classList.remove('bg-teal-600', 'hover:bg-teal-700');
            document.getElementById('scanPreview').style.display = 'none';
            document.getElementById('reader').style.display = 'block';
        }

        function setUIToStopped() {
            const btn = document.getElementById('toggleScan');
            btn.textContent = 'Mulai';
            btn.classList.add('bg-teal-600', 'hover:bg-teal-700');
            btn.classList.remove('bg-red-600', 'hover:bg-red-700');
            document.getElementById('scanPreview').style.display = 'flex';
            document.getElementById('reader').style.display = 'none';
        }

        // global handler in case binding fails
        function handleToggle() {
            console.log('handleToggle invoked');
            if (document.getElementById('toggleScan').disabled) {
                console.log('Scanner disabled (library unavailable)');
                return;
            }
            if (!scannerStarted) {
                startScanner();
                setUIToStarted();
            } else {
                stopScanner();
                setUIToStopped();
            }
        }

        console.log('toggleScan element at load:', document.getElementById('toggleScan'));

        // Manual form listener
        document.getElementById('manualForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const code = document.getElementById('manualCode').value;
            if (code) {
                document.getElementById('scanResult').textContent = 'Memproses kode: ' + code;
            } else {
                document.getElementById('scanResult').textContent = 'Silakan masukkan kode terlebih dahulu.';
            }
        });

        console.log('Initialization complete');

        // populate camera list (will be called after ensuring library loaded)
        async function populateCameraList() {
            const sel = document.getElementById('cameraSelect');
            if (!sel) return;
            sel.innerHTML = '<option value="">Default</option>';
            try {
                const devices = await Html5Qrcode.getCameras();
                availableCameras = devices || [];
                devices.forEach(dev => {
                    const opt = document.createElement('option');
                    opt.value = dev.id;
                    opt.textContent = dev.label || dev.id || 'Camera';
                    sel.appendChild(opt);
                });
            } catch (e) {
                console.log('populateCameraList failed:', e && e.message ? e.message : e);
            }
        }

        // refresh button and change handler (attach after DOM ready)
        function attachCameraUiHandlers() {
            const refreshBtn = document.getElementById('refreshCams');
            if (refreshBtn) refreshBtn.addEventListener('click', () => populateCameraList());

            const camSelect = document.getElementById('cameraSelect');
            if (camSelect) {
                camSelect.addEventListener('change', async function() {
                    if (scannerStarted) {
                        stopScanner();
                        // small delay before restarting
                        setTimeout(() => startScanner(), 300);
                    }
                });
            }
        }

        // initialize scanner UI after ensuring library is available
        (async function initScannerWhenReady() {
            try {
                await ensureHtml5Qrcode();
                console.log('Html5Qrcode available after ensure:', !!window.Html5Qrcode);
                attachCameraUiHandlers();
                await populateCameraList();
                document.getElementById('helperText').classList.add('hidden');
            } catch (e) {
                console.error('Failed to initialize html5-qrcode:', e.message || e);
                document.getElementById('scanResult').textContent = 'Library tidak tersedia.';
                document.getElementById('previewText').textContent = 'Scanner tidak dapat diaktifkan. Gunakan Input Manual.';
                document.getElementById('toggleScan').disabled = true;
                document.getElementById('toggleScan').classList.add('opacity-50', 'cursor-not-allowed');
                document.getElementById('toggleScan').title = 'Tidak tersedia - gunakan Input Manual';
                document.getElementById('helperText').classList.remove('hidden');
            }
        })();

        async function startScanner() {
            try {
                console.log('Memulai scanner...');

                // Try getCameras first
                let cameraId = null;
                try {
                    const devices = await Html5Qrcode.getCameras();
                    console.log('Devices available:', devices);

                        if (devices && devices.length > 0) {
                            availableCameras = devices;
                            // if user selected a camera from UI, use it
                            const sel = document.getElementById('cameraSelect');
                            if (sel && sel.value) {
                                cameraId = sel.value;
                            } else {
                                // pick last (usually environment camera)
                                cameraId = devices[devices.length - 1].id;
                            }
                            console.log('Selected camera:', cameraId);
                        }
                } catch (e) {
                    console.log('getCameras failed:', e.message);
                }

                // Fallback: Try direct access
                if (!cameraId) {
                    console.log('Fallback: Mencoba akses langsung ke kamera...');
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({
                            video: { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 720 } }
                        });
                        stream.getTracks().forEach(track => track.stop());
                        console.log('Direct access works!');
                        cameraId = { facingMode: 'environment' };
                    } catch (e) {
                        console.log('Direct access gagal:', e.name, e.message);
                        throw e;
                    }
                }

                html5QrcodeScanner = new Html5Qrcode("reader");

                const config = {
                    fps: 15,
                    qrbox: { width: 350, height: 350 },
                    rememberLastUsedCamera: true,
                    disableFlip: false
                };

                await html5QrcodeScanner.start(
                    cameraId.id || cameraId,
                    config,
                    onScanSuccess,
                    onScanError
                );

                scannerStarted = true;
                document.getElementById('scanResult').textContent = 'Arahkan QR code ke kamera...';
                console.log('Scanner berhasil dimulai');
            } catch (error) {
                console.error('Scanner Error:', error.name, error.message);
                let errorMsg = 'Error: ';

                if (error.name === 'NotAllowedError' || error.name === 'PermissionDeniedError') {
                    errorMsg = 'Akses kamera ditolak. Silakan:\n1. Klik icon kamera di address bar\n2. Pilih "Allow"\n3. Refresh halaman\n4. Coba lagi';
                } else if (error.name === 'NotFoundError' || error.name === 'DevicesNotFoundError') {
                    errorMsg = 'Kamera tidak ditemukan di device ini.';
                } else if (error.name === 'NotSupportedError') {
                    errorMsg = 'Browser tidak support akses kamera.';
                } else if (error.name === 'SecurityError') {
                    errorMsg = 'Akses kamera diblokir. Gunakan HTTPS atau localhost.';
                } else {
                    errorMsg += error.message || 'Gagal mengakses kamera.';
                }

                document.getElementById('scanResult').textContent = errorMsg;
                // ensure UI reflects stopped state
                scannerStarted = false;
                setUIToStopped();
            }
        }

        function stopScanner() {
            if (html5QrcodeScanner) {
                try {
                    html5QrcodeScanner.stop().then(() => {
                        try {
                            html5QrcodeScanner.clear();
                        } catch (e) {
                            console.log('Clear error:', e);
                        }
                        html5QrcodeScanner = null;
                        scannerStarted = false;
                        document.getElementById('scanResult').textContent = 'Menunggu scan...';
                        setUIToStopped();
                    }).catch(err => {
                        console.log('Stop error:', err);
                        html5QrcodeScanner = null;
                        scannerStarted = false;
                    });
                } catch (e) {
                    console.log('Error stopping scanner:', e);
                    html5QrcodeScanner = null;
                    scannerStarted = false;
                }
            }
        }

        function onScanSuccess(decodedText, decodedResult) {
            console.log('QR Code detected:', decodedText);

            // Parse the QR data (format: LOAN-id|userId|userName|returnDate|bookCount)
            const parts = decodedText.split('|');

            if (parts.length === 5) {
                try {
                    const loanId = parts[0];
                    const userId = parts[1];
                    const userName = parts[2];
                    const returnDate = parts[3];
                    const bookCount = parts[4];

                    // Store scan data for verification
                    currentScanData = {
                        transaction_id: loanId,
                        scan_data: decodedText
                    };

                    // Display verification modal
                    document.getElementById('verifTransId').textContent = loanId;
                    document.getElementById('verifUserName').textContent = userName + ' (ID: ' + userId + ')';
                    document.getElementById('verifBookCount').textContent = bookCount;
                    document.getElementById('verifReturnDate').textContent = returnDate;

                    // Show modal
                    document.getElementById('verificationBackdrop').classList.remove('hidden');

                    document.getElementById('scanResult').innerHTML = '✓ QR Terdeteksi - Tunggu verifikasi...';

                } catch(e) {
                    console.log('Parse error:', e);
                    document.getElementById('scanResult').textContent = '✓ QR Terdeteksi';
                }
            } else {
                document.getElementById('scanResult').textContent = 'QR Code terbaca: ' + decodedText;
            }

            document.getElementById('manualCode').value = decodedText;

            // Stop scanner after successful scan and update UI
            setTimeout(() => {
                stopScanner();
                setUIToStopped();
            }, 800);
        }

        function onScanError(error) {
            // Silent error handler - don't spam console on every frame
        }

        // Modal Functions
        function closeVerificationModal() {
            document.getElementById('verificationBackdrop').classList.add('hidden');
            currentScanData = null;
        }

        function closeSuccessModal() {
            document.getElementById('successBackdrop').classList.add('hidden');
        }

        function submitVerification() {
            if (!currentScanData) {
                alert('Data tidak ditemukan');
                return;
            }

            const button = event.target;
            button.disabled = true;
            button.textContent = 'Memproses...';

            fetch('{{ route("keranjang.verify") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(currentScanData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success modal
                    closeVerificationModal();
                    document.getElementById('successMessage').textContent =
                        'Peminjaman untuk ' + data.book_count + ' buku berhasil diverifikasi dan disetujui!';
                    document.getElementById('successBackdrop').classList.remove('hidden');

                    // Reset scanner state
                    document.getElementById('scanResult').textContent = 'Siap untuk scan QR berikutnya...';
                    currentScanData = null;
                } else {
                    alert('Error: ' + (data.message || 'Verifikasi gagal'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal memproses verifikasi');
            })
            .finally(() => {
                button.disabled = false;
                button.textContent = 'Verifikasi & Setujui';
            });
        }

        console.log('Scanner script loaded');
    </script>
</body>
</html>
