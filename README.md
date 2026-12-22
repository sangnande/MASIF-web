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
php artisan db:seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. CSS, JavaScript, dan logo berada di `public/`.

Data kepengurusan, program kerja, berita, galeri, prestasi, dan rekrutmen saat
ini masih berupa contoh di `app/Http/Controllers/HomeController.php`; data
tersebut belum tersimpan atau dikelola melalui database.

## RBAC panel internal

Panel `/admin` memakai permission berbasis role; pendaftar baru mendapat role
dasar Anggota, tetapi tetap ditolak dari panel sampai akun diaktifkan dan email
terverifikasi. Super Admin menandai kedua hal tersebut di form pengguna.
Siapkan `MASIF_SUPER_ADMIN_EMAIL` dan
`MASIF_SUPER_ADMIN_PASSWORD` (serta opsional nama/username) di `.env` sebelum
menjalankan `php artisan migrate:fresh --seed` untuk membuat akun development
Super Admin. Password tidak disimpan dalam repository.

Permission diperiksa melalui Gate dan policy. Untuk modul yang model/route-nya
belum ada, daftarkan kelas model dengan policy terkait di
`AppServiceProvider`, lalu panggil `Gate::authorize()` atau
`$this->authorize()` di route/controller/action. Jangan hanya menyembunyikan
menu. `RoleAssignmentService` adalah jalur yang harus digunakan untuk
menambah, mengganti, atau mencabut role agar batas satu role dasar dan satu
role admin dipertahankan. Adapter audit saat ini menulis perubahan role ke
channel log Laravel; sambungkan `AuditLogWriter` ke modul Audit Log B2 saat
tersedia.

Jika tabel periode B2 sudah tersedia ketika migration RBAC dijalankan,
`user_roles.id_periode` diberi foreign key. Integrasikan dengan migration dan
PK periode yang dipilih Tim B2 sebelum menambahkan tabel tersebut ke aplikasi.