<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f3f7f2;
            background-image: radial-gradient(circle at top left, #4a7c74 15%, transparent 16%),
                              radial-gradient(circle at bottom right, #4a7c74 25%, transparent 26%);
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="p-6">

    <div class="bg-white rounded-3xl shadow-xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <p class="text-gray-500 text-sm">Silahkan masuk untuk mengakses perpustakaan</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-xs font-bold text-slate-600 mb-2 tracking-widest uppercase">USERNAME</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <i class="fa-regular fa-user text-gray-700"></i>
                    </span>
                    <input type="text" name="username" placeholder="Masukan Username....."
                        class="w-full bg-emerald-50 border-none rounded-lg py-3 pl-10 pr-4 text-sm focus:ring-2 focus:ring-teal-700 outline-none italic text-gray-600">
                </div>
            </div>

            <div class="mb-10">
                <label class="block text-xs font-bold text-slate-600 mb-2 tracking-widest uppercase">PASSWORD</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <i class="fa-solid fa-lock text-gray-700"></i>
                    </span>
                    <input type="password" name="password" placeholder="Masukan Password....."
                        class="w-full bg-emerald-50 border-none rounded-lg py-3 pl-10 pr-4 text-sm focus:ring-2 focus:ring-teal-700 outline-none italic text-gray-600">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#1e5350] hover:bg-[#163f3d] text-white font-bold py-3 rounded-lg shadow-lg transition duration-200 uppercase tracking-widest text-sm mb-6">
                Log-In
            </button>
        </form>

        <div class="text-center">
            <p class="text-sm font-bold text-black">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#1e5350] hover:underline">Daftar Sekarang</a>
            </p>
        </div>
    </div>

</body>
</html>

