<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { background-color: #f3f0ea; font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">
    <div class="w-full max-w-md bg-white rounded-2xl p-6 shadow-md border border-gray-100">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Edit Data Siswa</h2>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label class="block text-sm font-medium text-gray-700 mt-3">Nama Lengkap</label>
            <input name="name" type="text" value="{{ old('name', $user->name ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="Nama Lengkap">
            @error('name')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror

            <label class="block text-sm font-medium text-gray-700 mt-3">Username</label>
            <input name="username" type="text" value="{{ old('username', $user->username ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="Username">
            @error('username')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror

            <label class="block text-sm font-medium text-gray-700 mt-3">Email</label>
            <input name="email" type="email" value="{{ old('email', $user->email ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="Email">
            @error('email')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror

            <label class="block text-sm font-medium text-gray-700 mt-3">Kelas</label>
            <input name="kelas" type="text" value="{{ old('kelas', $user->kelas ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="Kelas">

            <label class="block text-sm font-medium text-gray-700 mt-3">Nomor Induk</label>
            <input name="nomor_induk" type="text" value="{{ old('nomor_induk', $user->nomor_induk ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="Nomor Induk">

            <label class="block text-sm font-medium text-gray-700 mt-3">Jenis Kelamin</label>
            <input name="jenis_kelamin" type="text" value="{{ old('jenis_kelamin', $user->jenis_kelamin ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="Pria / Wanita">

            <label class="block text-sm font-medium text-gray-700 mt-3">Pekerjaan</label>
            <input name="pekerjaan" type="text" value="{{ old('pekerjaan', $user->pekerjaan ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="Pekerjaan">

            <label class="block text-sm font-medium text-gray-700 mt-3">Domisili</label>
            <input name="domisili" type="text" value="{{ old('domisili', $user->domisili ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="Domisili">

            <div class="mt-6 flex items-center justify-between">
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium">Simpan Perubahan</button>
            </div>

            <a href="{{ route('admin.users.index') }}" class="block text-center text-gray-600 mt-4">Batal</a>
        </form>
    </div>
</body>
</html>
