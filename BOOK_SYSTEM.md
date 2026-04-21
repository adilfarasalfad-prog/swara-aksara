# Sistem Manajemen Buku - Admin & Siswa

## Ringkasan
Sistem ini **sudah terhubung 100%**. Ketika admin menambahkan buku baru, siswa langsung dapat melihatnya di aplikasi mereka.

---

## 📚 Alur Data

```
Admin menambah buku
        ↓
POST /admin/books → Admin\BookController::store()
        ↓
Disimpan ke tabel 'katalogs' di database
        ↓
Siswa akses buku dari:
  1. /kategori/{kategori} → filter per kategori
  2. /buku/{id} → lihat detail buku
  3. /keranjang → tambah ke keranjang untuk peminjaman
```

---

## 👨‍💼 Admin: Menambah Buku Baru

### Langkah:
1. Login sebagai admin
2. Buka menu **Dashboard Admin** → **Data Buku**
3. Klik tombol **"Tambah Buku"**
4. Isi form:
   - **Code** (opsional): Kode buku unik (contoh: BK001)
   - **Judul** (wajib): Nama buku
   - **Pengarang** (opsional): Nama penulis
   - **Penerbit** (opsional): Nama penerbit
   - **Tahun** (opsional): Tahun terbit
   - **Stok** (opsional): Jumlah stok buku
   - **Kategori** (wajib): Pilih kategori (Novel, Komik, Sejarah, dll)
   - **Gambar Sampul** (opsional): Pilih file JPG/PNG dari komputer. Sistem akan menyimpannya di `storage/books` dan menampilkan preview di form.
5. Setelah memilih gambar, klik **Simpan** dan jalankan `php artisan storage:link` sekali saja agar gambar dapat diakses melalui web.

### Kategori yang Tersedia:
- Novel
- Komik
- Sejarah
- Bisnis
- Biografi
- Teknologi

---

## 👨‍🎓 Siswa: Melihat & Mengakses Buku

### Cara 1: Browse per Kategori
1. Buka halaman **Jelajahi Pustaka** (menu Katalog)
2. Klik salah satu kategori (Novel, Komik, dll)
3. Lihat semua buku dalam kategori tersebut
4. Klik buku untuk lihat detail

### Cara 2: Lihat Detail Buku
1. Dari halaman kategori, klik card buku
2. Atau klik "Lihat Detail" di hover card
3. Lihat informasi lengkap: judul, pengarang, penerbit, stok, dll

### Cara 3: Peminjaman
1. Dari halaman kategori, klik tombol **Keranjang** di card buku
2. Atau dari halaman detail, klik **Tambah ke Keranjang**
3. Buka **Keranjang** untuk lihat buku yang dipilih
4. Klik **Checkout** untuk ajukan peminjaman

---

## 🔧 Teknologi & Struktur

### Database
- **Tabel:** `katalogs`
- **Kolom:** code, title, author, publisher, year, stock, category, image, created_at, updated_at

### Model
- **App\Models\Katalog** - Model untuk data buku

### Controller
- **Admin\BookController** - CRUD operasi buku (admin only)
- **BookController** - View buku (public)
- **CategoryController** - Filter buku per kategori

### View
- **admin/form_buku.jade.php** - Form tambah/edit buku
- **admin/data_buku.blade.php** - List buku admin
- **kategori.blade.php** - List buku per kategori (siswa)
- **katalog.blade.php** - Halaman utama katalog

---

## ✅ Checklist Verifikasi

- [x] Admin dapat menambah buku baru
- [x] Data buku disimpan di database `katalogs`
- [x] Siswa dapat browse buku per kategori
- [x] Siswa dapat lihat detail buku
- [x] Siswa dapat tambah buku ke keranjang
- [x] Kategori buku menfilter dengan benar
- [x] Admin dapat edit buku
- [x] Admin dapat hapus buku

---

## 🐛 Troubleshooting

**Q: Siswa tidak melihat buku yang baru ditambah admin?**
- A: Pastikan kategori buku yang diisi admin sama dengan yang ada di pilihan kategori
- Check database: buka phpmyadmin, lihat tabel `katalogs`, verifikasi data ada

**Q: Buku tidak muncul di kategori tertentu?**
- A: Cek field `category` di database. Harus cocok dengan kategori list
- Category list: Novel, Komik, Sejarah, Bisnis, Biografi, Teknologi

**Q: Form tambah buku tidak tersimpan?**
- A: Buka dev console (F12), lihat error message
- Check validation: Pastikan Title diisi (wajib)

---

## 📞 Support
Untuk pertanyaan lebih lanjut, hubungi tim development.
