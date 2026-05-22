# TUGAS PRAKTIKUM: Laravel ERP Starter

Petunjuk singkat: ikuti langkah praktikum 1–10 pada project `erp-starter`. Kerjakan urut, verifikasi setiap langkah dengan perintah atau URL yang diberikan.

- Durasi estimasi: 60–90 menit
- Tujuan: memahami route API, controller API, view, dan CRUD dasar pada Laravel

---

## Tugas 1 — Dasar API (Produk sederhana)
- Deskripsi: Tambahkan endpoint produk sederhana di `routes/api.php`.
- Implementasi: tambahkan route `GET /api/products` yang mengembalikan array produk.
- Verifikasi (browser/curl):
```
curl http://127.0.0.1:8000/api/products
```
- Hasil yang diharapkan: JSON array dengan objek produk yang berisi `id`, `name`, `price`.

## Tugas 2 — Endpoint Return JSON (Customers)
- Deskripsi: Tambahkan `GET /api/customers` di `routes/api.php` yang mengembalikan JSON daftar customer.
- Verifikasi: buka `http://127.0.0.1:8000/api/customers` di browser.

## Tugas 3 — API Controller (ProductController)
- Deskripsi: Buat controller `App\Http\Controllers\Api\ProductController` dengan method `index()` yang mengembalikan JSON produk.
- Route: hubungkan di `routes/api.php` ke `[ProductController::class, 'index']`.
- Verifikasi: buka `http://127.0.0.1:8000/api/products` dan pastikan output sama seperti Tugas 1.

## Tugas 4 — Web Controller + View (Dashboard)
- Deskripsi: Buat `DashboardController@index` yang menyiapkan data produk dan mengirim ke view `resources/views/dashboard.blade.php`.
- Route: ubah `routes/web.php` agar `/dashboard` memanggil `DashboardController::index`.
- Verifikasi: buka `http://127.0.0.1:8000/dashboard` dan pastikan daftar produk tampil.

## Tugas 5 — API CRUD (UserController)
- Deskripsi: Implement `Route::apiResource('users', UserController::class)` dan lengkapi `UserController` dengan `index, show, store, update, destroy`.
- Validasi singkat di controller (boleh pakai `FormRequest` di tugas lanjutan).
- Verifikasi contoh (curl):
```
# daftar
curl http://127.0.0.1:8000/api/users

# buat
curl -X POST http://127.0.0.1:8000/api/users -d "name=Adi&email=adi@example.test&password=password"

# update
curl -X PUT http://127.0.0.1:8000/api/users/1 -d "name=Adi Baru"

# delete
curl -X DELETE http://127.0.0.1:8000/api/users/1
```

> Catatan: jika model `User` menggunakan cast `password` => `hashed`, jangan lakukan `Hash::make()` lagi di controller.

## Tugas 6 — FormRequest Validation
- Deskripsi: Pindahkan validasi ke `FormRequest` kelas (`StoreUserRequest`, `UpdateUserRequest`) dan gunakan di `UserController`.

## Tugas 7 — Autentikasi API (opsional)
- Deskripsi: Tambahkan Laravel Sanctum untuk autentikasi API. Buat route `register` dan `login` yang mengembalikan token, lalu amankan route `/api/user`.
- Verifikasi: register → login → gunakan token untuk mengakses route yang dilindungi.

## Tugas 8 — Tests (opsional)
- Deskripsi: Buat feature tests untuk `GET /api/products`, `GET /api/customers`, dan tests CRUD user.
- Perintah menjalankan test:
```
php artisan test
```

## Tugas 9 — Dokumentasi & Postman
- Deskripsi: Buat `TUGAS_PRAKTIKUM.md` (file ini) dan eksport collection Postman (opsional) berisi endpoint yang diuji.

## Checklist Pengumpulan
- Pastikan semua perubahan ter-commit di git (branch baru mis. `praktikum-<nama>`).
- Sertakan screenshot hasil `GET /api/products` dan `GET /api/customers` atau export Postman collection.

## Kriteria Penilaian
- Benar (40%): Endpoints sesuai path dan mengembalikan format JSON/view yang diminta.
- Rapi (30%): Struktur kode rapi (controller terpisah, route jelas, penggunaan view).
- Tambahan (20%): Autentikasi, FormRequest, tests.
- Bonus (10%): Postman collection + README singkat.

## Cara Menjalankan (singkat)
1. Instal dependensi composer (jika perlu):
```
composer install
```
2. Jalankan migrasi (opsional, jika konfigurasi DB):
```
php artisan migrate
```
3. Jalankan server lokal:
```
php artisan serve
```
4. Buka endpoint di browser atau gunakan `curl`.

---

Jika mau, saya bisa:
- Tambahkan solusi contoh (controller, view, route) di branch terpisah.
- Buatkan Postman collection dan letakkan di repo.

Tulis jawaban: `solusi` (saya buat solusi otomatis) atau `dokumen` (hanya file tugas) atau `both`.
