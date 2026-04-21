# Deployment ke Railway

## Langkah 1: Siapkan GitHub Repository

```bash
# Inisialisasi git (jika belum)
git init

# Tambah remote origin
git remote add origin https://github.com/USERNAME/REPOSITORY.git

# Commit semua file
git add .
git commit -m "Initial commit: Setup aplikasi untuk Railway"

# Push ke GitHub
git branch -M main
git push -u origin main
```

## Langkah 2: Setup Railway

1. **Buka** https://railway.app
2. **Sign up/Login** dengan GitHub
3. **New Project** → **Deploy from GitHub repo**
4. **Pilih repository** BUKUbkp
5. **Configure variables** di Railway dashboard:

   ```
   APP_NAME=Sistem Perpustakaan
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=[generate di local: php artisan key:generate]
   DB_CONNECTION=mysql
   CACHE_DRIVER=file
   SESSION_DRIVER=database
   ```

6. **Add MySQL plugin** (dari Railway dashboard)
   - Railway akan auto-set: `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_DATABASE`

7. **Deploy!**
   - Railway akan auto-deploy setiap kali Anda push ke main branch

## Langkah 3: Migrasi Database

Setelah deployment pertama:
1. Buka **Railway Dashboard**
2. Klik project Anda
3. Cari menu **Deployments**
4. Jalankan command di Console:
   ```bash
   php artisan migrate --force
   php artisan db:seed
   ```

## Domain Custom (Opsional)

1. Beli domain di Namecheap, Hostinger, dll
2. Di Railway Dashboard → Project Settings → Domains
3. Tambah domain custom
4. Update DNS sesuai instruksi Railway

## Troubleshooting

**Error 500?**
- Check logs di Railway Dashboard
- Pastikan `APP_KEY` sudah set
- Pastikan database sudah termigrasi

**Build gagal?**
- Cek apakah semua dependencies di composer.json

**Database tidak terkoneksi?**
- Tunggu MySQL plugin selesai deploy
- Variabel database akan otomatis di-inject oleh Railway
