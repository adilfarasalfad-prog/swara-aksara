<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Swara Aksara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .font-serif-title {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body>

    <div class="bg-white rounded-[2rem] shadow-2xl p-10 w-full max-w-lg">
        <div class="text-center mb-8">
            <h1 class="text-[#1a2b4b] text-5xl font-serif-title mb-4">Swara Aksara</h1>
            <h2 class="text-black font-bold text-lg">Buat Akun Baru</h2>
            <p class="text-gray-500 text-sm">Lengkapi data diri anda dengan benar</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">Nama Lengkap</label>
                <input type="text" name="name" class="w-full bg-gray-200 border-none rounded-md py-2.5 px-4 focus:ring-2 focus:ring-teal-700 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">Kota Domisili</label>
                <input type="text" name="city" class="w-full bg-gray-200 border-none rounded-md py-2.5 px-4 focus:ring-2 focus:ring-teal-700 outline-none">
            </div>

            <div class="relative">
                <select name="gender" class="w-full bg-white border border-gray-300 rounded-md py-2.5 px-4 appearance-none focus:ring-2 focus:ring-teal-700 outline-none text-gray-700">
                    <option value="" disabled selected>Select</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-700">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">Pekerjaan / Status</label>
                <input type="text" name="occupation" class="w-full bg-gray-200 border-none rounded-md py-2.5 px-4 focus:ring-2 focus:ring-teal-700 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">Username</label>
                <input type="text" name="username" class="w-full bg-gray-200 border-none rounded-md py-2.5 px-4 focus:ring-2 focus:ring-teal-700 outline-none">
            </div>

            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-800 mb-1">Password</label>
                <input type="password" name="password" class="w-full bg-gray-200 border-none rounded-md py-2.5 px-4 focus:ring-2 focus:ring-teal-700 outline-none">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-[#1e5350] hover:bg-[#163f3d] text-white font-bold py-3 rounded-lg shadow-md transition duration-200 text-lg">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="text-center mt-6">
            <p class="text-sm font-bold text-black">
                Sudah Punya Akun?
                <a href="{{ route('login') }}" class="text-[#1e5350] hover:underline">Masuk Disini</a>
            </p>
        </div>
    </div>

</body>
</html>
