# Sesi 2 — Praktikum Laravel: API Controller & Web View

Durasi: 60 menit
Tingkat: Menengah

Tujuan singkat:
- Memahami implementasi controller API (`ProductController`, `CustomerController`, `UserController`).
- Membuat/meninjau controller web (`DashboardController`) dan view `dashboard.blade.php`.
- Menjalankan dan memverifikasi endpoint JSON dan halaman web.

Agenda (60 menit):
1. 10m — Pembukaan & tujuan
2. 20m — API Controller: struktur, validasi, dan test `GET /api/products` dan `GET /api/customers`
3. 20m — Web Controller + View: `DashboardController@index` dan tampilan `GET /dashboard`
4. 10m — Quiz singkat + penutup

Persiapan (di repo):
- Pastikan dependensi terinstall: `composer install`.
- Jalankan server lokal: `php artisan serve`.

Hands-on (langkah sesuai modul):

1) Verifikasi endpoint produk (Tugas 1 & 3)
- Buka: `http://127.0.0.1:8000/api/products` atau jalankan:
```
curl http://127.0.0.1:8000/api/products
```
- Hasil: JSON array produk dengan `id`, `name`, `price`/`stock`.

2) Verifikasi endpoint customers (Tugas 2)
- Buka: `http://127.0.0.1:8000/api/customers`
- Coba buat/update/delete customer via `curl` sesuai dokumentasi di `TUGAS_PRAKTIKUM.md`.

3) Web controller + view (Tugas 4)
- Buka: `http://127.0.0.1:8000/dashboard`.
- Cek file `app/Http/Controllers/DashboardController.php` dan view `resources/views/dashboard.blade.php`.

4) API CRUD User (Tugas 5)
- Endpoint resource sudah tersedia di `routes/api.php` sebagai `users`.
- Contoh curl:
```
curl http://127.0.0.1:8000/api/users
curl -X POST http://127.0.0.1:8000/api/users -d "name=Adi&email=adi@example.test&password=password"
```

Quiz singkat (jawab di chat):
- Apa file yang menampung route web untuk `/dashboard`?
- Sebutkan path controller API yang meng-handle `/api/products`.

Referensi: lihat [TUGAS_PRAKTIKUM.md](TUGAS_PRAKTIKUM.md) untuk instruksi verifikasi lengkap.

Jika mau, saya bisa:
- Tambahkan branch `praktikum-sesi-2` berisi solusi lengkap (controllers, views, contoh requests).
- Buatkan Postman collection dan PR.
