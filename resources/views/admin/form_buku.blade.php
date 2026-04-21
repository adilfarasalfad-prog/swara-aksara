<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($book) ? 'Edit Data Buku' : 'Tambah Data Buku' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { background-color: #f3f0ea; font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">
    <div class="w-full max-w-md bg-white rounded-2xl p-6 shadow-md border border-gray-100">
        <h2 class="text-xl font-bold text-gray-800 mb-4">{{ isset($book) ? 'Edit Data Buku' : 'Tambah Data Buku' }}</h2>

        <form action="{{ isset($book) ? route('admin.books.update', $book->id) : route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($book))
                @method('PUT')
            @endif

            <label class="block text-sm font-medium text-gray-700 mt-3">Kode Buku</label>
            <input name="code" type="text" value="{{ old('code', $book->code ?? '') }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm p-3" placeholder="EN001">

            <label class="block text-sm font-medium text-gray-700 mt-3">Judul Buku</label>
            <input name="title" type="text" value="{{ old('title', $book->title ?? '') }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="Judul Buku" required>

            <label class="block text-sm font-medium text-gray-700 mt-3">Penulis</label>
            <input name="author" type="text" value="{{ old('author', $book->author ?? '') }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm p-3" placeholder="John Doe">

            <label class="block text-sm font-medium text-gray-700 mt-3">Penerbit</label>
            <input name="publisher" type="text" value="{{ old('publisher', $book->publisher ?? '') }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm p-3" placeholder="Penerbit">

            <label class="block text-sm font-medium text-gray-700 mt-3">Tahun Terbit</label>
            <input name="year" type="number" value="{{ old('year', $book->year ?? '') }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm p-3" placeholder="2017">

            <label class="block text-sm font-medium text-gray-700 mt-3">Stok</label>
            <input name="stock" type="number" value="{{ old('stock', $book->stock ?? 0) }}" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3" placeholder="0" min="0">

            <label class="block text-sm font-medium text-gray-700 mt-3">Kategori</label>
            <select name="category" class="mt-1 block w-full rounded-md border border-gray-200 shadow-sm p-3">
                <option value="">-- Pilih Kategori --</option>
                <option value="Novel" {{ (old('category', $book->category ?? '') == 'Novel') ? 'selected' : '' }}>Novel</option>
                <option value="Komik" {{ (old('category', $book->category ?? '') == 'Komik') ? 'selected' : '' }}>Komik</option>
                <option value="Sejarah" {{ (old('category', $book->category ?? '') == 'Sejarah') ? 'selected' : '' }}>Sejarah</option>
                <option value="Bisnis" {{ (old('category', $book->category ?? '') == 'Bisnis') ? 'selected' : '' }}>Bisnis</option>
                <option value="Biografi" {{ (old('category', $book->category ?? '') == 'Biografi') ? 'selected' : '' }}>Biografi</option>
                <option value="Teknologi" {{ (old('category', $book->category ?? '') == 'Teknologi') ? 'selected' : '' }}>Teknologi</option>
            </select>

            <label class="block text-sm font-medium text-gray-700 mt-3">Cover Buku (opsional)</label>
            <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:border file:border-gray-300 file:rounded-md file:text-sm file:bg-white file:text-gray-700 hover:file:bg-gray-100" />
            <p class="text-xs text-gray-400 mt-1">Pilih file gambar dari komputer (jpg, png) untuk menambahkan cover buku.</p>
            @if(isset($book) && $book->image)
                <p class="text-xs text-gray-500 mt-1">Gambar saat ini:</p>
                <img id="currentPreview" src="{{ asset('storage/' . $book->image) }}" alt="Cover" class="w-24 h-auto mt-1" />
            @endif
            <div id="previewContainer" class="mt-2">
                <!-- preview akan dimunculkan di sini saat pengguna memilih file -->
            </div>
            <div class="mt-6 flex items-center justify-between">
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium">{{ isset($book) ? 'Simpan Perubahan' : 'Tambah Buku' }}</button>
            </div>

            <a href="{{ route('admin.books.index') }}" class="block text-center text-gray-600 mt-4">Batal</a>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.querySelector('input[name="image"]');
            const previewContainer = document.getElementById('previewContainer');

            input.addEventListener('change', function() {
                previewContainer.innerHTML = ''; // clear previous
                const file = this.files[0];
                if (!file) return;
                const img = document.createElement('img');
                img.className = 'w-24 h-auto mt-1';
                img.alt = 'Preview Cover';
                img.src = URL.createObjectURL(file);
                previewContainer.appendChild(img);
            });
        });
    </script>
</body>
</html>
