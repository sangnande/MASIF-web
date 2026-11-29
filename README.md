# MASIF-web

Website HMPS MASIF berbasis Laravel 13 dan PHP 8.3. Halaman utama menggunakan
Blade, sedangkan konten publik dikirim dari `HomeController`.

## Menjalankan secara lokal

Pastikan PHP 8.3+, Composer, dan ekstensi PHP `sqlite3`/`pdo_sqlite` tersedia.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File database\database.sqlite
}
php artisan migrate
php artisan serve
```

Buka `http://127.0.0.1:8000`. CSS, JavaScript, dan logo berada di `public/`.

Data kepengurusan, program kerja, berita, galeri, prestasi, dan rekrutmen saat
ini masih berupa contoh di `app/Http/Controllers/HomeController.php`; data
tersebut belum tersimpan atau dikelola melalui database.