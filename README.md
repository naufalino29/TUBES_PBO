# Concert Ticketing API

> **Concert Ticketing API** adalah REST API yang dibangun dengan framework Laravel dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola data konser, venue, kategori tiket, dan pemesanan tiket (order) lengkap dengan kode promo dan pengelolaan kuota. Dilengkapi autentikasi berbasis token (Laravel Sanctum) dengan tiga lapis akses: publik, user, dan admin. Semua respons berupa JSON, tanpa tampilan web.

---

## Penjelasan Project

**Aplikasi apa:** Sistem manajemen dan ticketing konser. Data yang dikelola: venue (tempat konser), konser, kategori tiket (VIP, Festival, Regular, dst. beserta harga dan kuota), kode promo, order, dan item order.

**Untuk siapa:** Admin/penyelenggara konser (mengelola konser, kategori tiket, dan semua order), user terdaftar (memesan tiket dan melihat order miliknya sendiri), serta pengunjung publik yang hanya melihat daftar konser.

**Fitur utama:**

- CRUD konser dengan filter berdasarkan status dan kota
- Pengelolaan kategori tiket per konser (harga dan kuota)
- Pemesanan tiket multi-kategori dalam satu order
- Kode promo (persentase atau potongan nominal)
- Simulasi pembayaran dan pembatalan order, kuota tiket otomatis dikembalikan saat order dibatalkan
- Register dan login untuk **user** dan **admin** (terpisah, tabel `users` dan `admins`), memakai Bearer token Sanctum yang berlaku 30 hari
- Tiga lapis akses: **publik** (lihat konser, tanpa token), **user** (`/api/user/...`, hanya order milik sendiri), **admin** (`/api/admin/...`, kelola konser, kategori tiket, dan semua order)
- Order yang dibuat user otomatis terhubung ke akunnya (`orders.user_id`)

**Aturan bisnis yang dijaga:**

1. Tiket hanya bisa dipesan jika status konser `on_sale` (`ConcertNotAvailableException`).
2. Jumlah tiket yang dipesan tidak boleh melebihi sisa kuota; pengurangan kuota dilakukan secara atomik agar aman dari pemesanan bersamaan (`InsufficientQuotaException`).
3. Kode promo harus ada, aktif, dan belum kedaluwarsa (`InvalidPromoCodeException`).
4. Status order hanya boleh berpindah mengikuti aturan: `pending` ke `paid`, `cancelled`, atau `expired`; status akhir tidak bisa diubah lagi (`InvalidOrderTransitionException`).
5. Data yang diminta harus ada (`ResourceNotFoundException`).
6. Potongan diskon tidak pernah negatif dan tidak melebihi subtotal.
7. Email atau password salah saat login ditolak dengan 401 (`InvalidCredentialsException`); request tanpa token atau token tidak valid/kedaluwarsa dijawab 401 `Unauthenticated`.
8. Token user tidak boleh dipakai di endpoint admin dan sebaliknya: 403 (`AccessDeniedException`).
9. Register admin hanya diizinkan di environment `local` dan hanya jika belum ada admin (`AdminRegistrationClosedException`).
10. User hanya dapat melihat, membayar, dan membatalkan order miliknya sendiri; order milik orang lain dijawab 404 (`ResourceNotFoundException`).

### Pemenuhan Syarat Teknis

| No | Syarat                                       | Wujud di project                                                                                                                                                                                                                  |
| -- | -------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1  | Minimal 8 class, satu tanggung jawab         | Lebih dari 40 class dalam lapisan: Controller (`ConcertController`, `TicketCategoryController`, `OrderController`, `UserOrderController`, `UserAuthController`, `AdminAuthController`), Service (`OrderService`), Repository (4 class), Model (8 class termasuk `User` dan `Admin`), Discount (4 class), Domain (`OrderDraft`, `OrderLine`), Middleware (`EnsureRole`), Exception (9 class) |
| 2  | Inheritance dan composition                  | **Inheritance:** `Discount` ke `PercentageDiscount`/`FixedDiscount`/`NoDiscount`; `TicketingException` ke 8 exception turunan (termasuk 3 exception autentikasi); `ApiController` ke controller API; `AuthController` (abstract) ke `UserAuthController` dan `AdminAuthController`. **Composition:** `OrderDraft` membuat dan memiliki `OrderLine` (`app/Domain/`) |
| 3  | Interface dengan minimal 2 implementasi      | `DiscountInterface` diimplementasikan oleh `PercentageDiscount`, `FixedDiscount`, dan `NoDiscount` (`app/Contracts/`, `app/Discounts/`). Selain itu 4 interface repository                                                       |
| 4  | Enum dengan behavior                         | `OrderStatus` (`allowedTransitions()`, `canTransitionTo()`, `isFinal()`, `releasesQuota()`) dan `ConcertStatus` (`label()`, `isPurchasable()`) di `app/Enums/`                                                                      |
| 5  | Minimal 3 custom exception yang membawa data | 8 exception di `app/Exceptions/`: `InsufficientQuotaException` (id kategori, jumlah diminta, tersedia), `InvalidOrderTransitionException` (status asal dan tujuan), `ConcertNotAvailableException` (id konser, status), `InvalidPromoCodeException` (kode, alasan), `ResourceNotFoundException` (resource, id), `InvalidCredentialsException` (email), `AccessDeniedException` (role dibutuhkan, role akun), `AdminRegistrationClosedException` (alasan) |
| 6  | Repository pattern dan DI lewat constructor  | Interface di `app/Repositories/Contracts/`, implementasi Eloquent di `app/Repositories/Eloquent/`. Binding di `app/Providers/AppServiceProvider.php`. Service dan controller menerima interface lewat constructor                  |
| 7  | Minimal 8 unit test lulus                    | 18 unit test di `tests/Unit` (semua lulus), ditambah 1 feature test bawaan Laravel                                                                                                                                                |
| 8  | Class diagram, sequence diagram, dan ERD     | `docs/`                                                                                                                                                                                                                   |

---

## Instalasi

### Prasyarat

Sebelum memulai, pastikan perangkat sudah memiliki:

- **PHP** >= 8.4 dengan ekstensi aktif: `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3`, `curl`, `zip`
- **Composer**
- **Git**
- **Postman** atau Thunder Client (ekstensi VS Code) untuk mencoba endpoint

Database memakai **SQLite** (file `storage/database/database.sqlite`), sehingga tidak perlu MySQL atau XAMPP. Data awal dimuat dari file SQL `storage/database/seed.sql`.

### 1. Clone Repository

```bash
git clone [https://github.com/[username]/[nama-repository].git](https://github.com/naufalino29/TUBES_PBO.git)
cd TUBES_PBO/concert_ticketing
```

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment (.env)

```bash
copy .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### Akun Demo

Setelah `migrate --seed`, akun berikut tersedia (dari `storage/database/seed.sql`), semuanya dengan password `password123`:

| Role  | Email               | Dipakai di                       |Password|
| ----- | ------------------- | -------------------------------- |--------------------------------|
| Admin | `aadmin@gmail.com@gmail.com`   | `POST /api/admin/login`          |password123|
| User  | `budi@example.com`  | `POST /api/user/login`           |password123|
| User  | `sari@example.com`  | `POST /api/user/login`           |password123|

### 5. Jalankan Server

```bash
php artisan serve
```

API dapat diakses di `http://localhost:8000/api/...`.

### 6. Jalankan Unit Test

```bash
php artisan test
```

## Alur Penggunaan

**Publik (tanpa token)**

1. Lihat konser yang sedang dijual lewat `GET /api/concerts?status=on_sale`, lalu detail dan kategori tiketnya lewat `GET /api/concerts/{id}`.

**User**

2. Daftar lewat `POST /api/user/register` atau login lewat `POST /api/user/login`; simpan `access_token` dari respons.
   - Body `POST /api/user/register`:
     ```json
     {
       "name": "Dewi",
       "email": "dewi@example.com",
       "password": "password123",
       "password_confirmation": "password123"
     }
     ```
   - Body `POST /api/user/login`:
     ```json
     {
       "email": "dewi@example.com",
       "password": "password123"
     }
     ```
3. Sertakan header `Authorization: Bearer <access_token>` pada semua request berikutnya.
4. Buat order lewat `POST /api/user/orders` (boleh dengan `promo_code` dan banyak kategori tiket). Kuota berkurang otomatis dan order berstatus `pending`.
   - Body `POST /api/user/orders`:
     ```json
     {
       "promo_code": "HEMAT10",
       "items": [
         {
           "ticket_category_id": 1,
           "quantity": 2
         }
       ]
     }
     ```
5. Bayar lewat `POST /api/user/orders/{id}/pay` atau batalkan lewat `POST /api/user/orders/{id}/cancel` (kuota dikembalikan, tanpa body). Pantau lewat `GET /api/user/orders`.
6. Logout lewat `POST /api/user/logout` (token dicabut, tanpa body).

**Admin**

7. Login lewat `POST /api/admin/login` dan pakai token yang didapat.
   - Body `POST /api/admin/login`:
     ```json
     {
       "email": "admin@gmail.com",
       "password": "password123"
     }
     ```
8. Tambah konser lewat `POST /api/admin/concerts`, tambahkan kategori tiket lewat `POST /api/admin/concerts/{id}/ticket-categories`, lalu ubah status menjadi `on_sale` lewat `PUT /api/admin/concerts/{id}`.
   - Body `POST /api/admin/concerts`:
     ```json
     {
       "venue_id": 1,
       "title": "Pesta Rakyat",
       "artist": "Langit Senja",
       "concert_date": "2027-08-17 19:00:00"
     }
     ```
   - Body `POST /api/admin/concerts/{id}/ticket-categories`:
     ```json
     {
       "name": "Early Bird",
       "price": 300000,
       "quota": 200
     }
     ```
   - Body `PUT /api/admin/concerts/{id}`:
     ```json
     {
       "status": "on_sale"
     }
     ```
9. Pantau semua order lewat `GET /api/admin/orders`, dan bayar atau batalkan lewat `POST /api/admin/orders/{id}/pay` atau `POST /api/admin/orders/{id}/cancel` (tanpa body).

Data awal (dari `storage/database/seed.sql`, dibuat sendiri): 2 venue, 3 konser, 5 kategori tiket, 1 admin, 2 user, dan 3 kode promo (`HEMAT10` diskon 10%, `POTONG50K` potongan Rp50.000, `KADALUARSA` sudah tidak berlaku).

---

## Endpoint

Semua request memakai header `Accept: application/json`. Endpoint publik tidak butuh token. Endpoint user dan admin (kecuali register dan login) memakai header `Authorization: Bearer <access_token>` hasil login.

Format respons sukses: `{"success": true, "message": "...", "data": ...}`.
Format respons error bisnis: `{"success": false, "error": "KODE_ERROR", "message": "...", "details": {...}}`.

### Endpoint Publik (tanpa token)

| Method | URL                                                    | Deskripsi                                                                                                                                                                  | Hasil                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
| ------ | ------------------------------------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| GET    | `http://localhost:8000/api/concerts`                   | Menampilkan semua konser. Filter opsional: `?status=on_sale&city=Jakarta`                                                                                                  | **200** `{"success":true,"message":"OK","data":[{"id":1,"venue_id":1,"title":"Malam Senja Festival","artist":"Senja Biru Band","description":"Konser akbar akhir tahun.","concert_date":"2027-02-07T13:09:11.000000Z","status":"on_sale","created_at":"2026-12-07T13:09:11.000000Z","updated_at":"2026-12-07T13:09:11.000000Z","venue":{"id":1,"name":"Gelora Nusantara Arena","city":"Jakarta","address":"Jl. Contoh Raya No. 1","capacity":20000,"created_at":"2026-12-07T13:09:11.000000Z","updated_at":"2026-12-07T13:09:11.000000Z"},"ticket_categories":[{"id":1,"concert_id":1,"name":"VIP","price":1500000,"quota":100,"sold":0,"created_at":"2026-12-07T13:09:11.000000Z","updated_at":"2026-12-07T13:09:11.000000Z","available_stock":100}]}]}` (satu konser, satu kategori ditampilkan) |
| GET    | `http://localhost:8000/api/concerts/1`                 | Menampilkan satu konser beserta venue dan kategori tiketnya                                                                                                                | **200** `{"success":true,"message":"OK","data":{"id":1,"venue_id":1,"title":"Malam Senja Festival","artist":"Senja Biru Band","description":"Konser akbar akhir tahun.","concert_date":"2027-02-09T19:00:00.000000Z","status":"on_sale","created_at":"2026-12-09T11:01:53.000000Z","updated_at":"2026-12-09T11:01:53.000000Z","venue":{"id":1,"name":"Gelora Nusantara Arena","city":"Jakarta","address":"Jl. Contoh Raya No. 1","capacity":20000,"created_at":"2026-12-09T11:01:53.000000Z","updated_at":"2026-12-09T11:01:53.000000Z"},"ticket_categories":[{"id":1,"concert_id":1,"name":"VIP","price":1500000,"quota":100,"sold":0,"created_at":"2026-12-09T11:01:53.000000Z","updated_at":"2026-12-09T11:01:53.000000Z","available_stock":100},{"id":2,"concert_id":1,"name":"Festival","price":750000,"quota":500,"sold":0,"created_at":"2026-12-09T11:01:53.000000Z","updated_at":"2026-12-09T11:01:53.000000Z","available_stock":500},{"id":3,"concert_id":1,"name":"Regular","price":350000,"quota":1000,"sold":0,"created_at":"2026-12-09T11:01:53.000000Z","updated_at":"2026-12-09T11:01:53.000000Z","available_stock":1000}]}}`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| POST   | `http://localhost:8000/api/concerts`                   | Menambahkan konser baru (status default `draft`). Body: `{"venue_id":1,"title":"Pesta Rakyat","artist":"Langit Senja","concert_date":"2027-08-17 19:00:00"}`               | **201** `{"success":true,"message":"Konser berhasil dibuat.","data":{"status":"draft","venue_id":1,"title":"Pesta Rakyat","artist":"Langit Senja","concert_date":"2027-08-17T19:00:00.000000Z","updated_at":"2026-12-09T11:17:08.000000Z","created_at":"2026-12-09T11:17:08.000000Z","id":4,"venue":{"id":1,"name":"Gelora Nusantara Arena","city":"Jakarta","address":"Jl. Contoh Raya No. 1","capacity":20000,"created_at":"2026-12-09T11:01:53.000000Z","updated_at":"2026-12-09T11:01:53.000000Z"},"ticket_categories":[]}}`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| PUT    | `http://localhost:8000/api/concerts/3`                 | Mengubah data konser. Body: `{"status":"on_sale"}` | **200** `[TODO: ulangi request ini, status pada respons harus on_sale]` |
| DELETE | `http://localhost:8000/api/concerts/4`                 | Menghapus konser berdasarkan ID                                                                                                                                            | **200** `{"success":true,"message":"Konser berhasil dihapus.","data":null}`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| POST   | `http://localhost:8000/api/concerts/3/ticket-categories` | Menambahkan kategori tiket pada konser. Body: `{"name":"Early Bird","price":300000,"quota":200}`                                                                         | **201** `{"success":true,"message":"Kategori tiket berhasil dibuat.","data":{"id":6,"concert_id":3,"name":"Early Bird","price":300000,"quota":200,"sold":0,"created_at":"2026-12-09T11:23:20.000000Z","updated_at":"2026-12-09T11:23:20.000000Z","available_stock":200}}`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| GET    | `http://localhost:8000/api/orders`                     | Menampilkan semua order beserta item-nya                                                                                                                                   | **200** `[TODO: salin JSON asli dari Postman, satu order saja]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |
| GET    | `http://localhost:8000/api/orders/1`                   | Menampilkan satu order berdasarkan ID                                                                                                                                      | **200** `[TODO: salin JSON asli dari Postman]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| POST   | `http://localhost:8000/api/orders`                     | Membuat order tiket. Body: `{"customer_name":"Dewi","customer_email":"dewi@example.com","promo_code":"HEMAT10","items":[{"ticket_category_id":1,"quantity":2}]}` | **201** `{"success":true,"message":"Order berhasil dibuat.","data":{"user_id":null,"order_number":"ORD-20261209-UHHAYG","customer_name":"Dewi","customer_email":"dewi@example.com","status":"pending","promo_code":"HEMAT10","subtotal":3000000,"discount_amount":300000,"total_amount":2700000,"updated_at":"2026-12-09T12:02:38.000000Z","created_at":"2026-12-09T12:02:38.000000Z","id":2,"items":[{"id":2,"order_id":2,"ticket_category_id":1,"quantity":2,"unit_price":1500000,"subtotal":3000000,"created_at":"2026-12-09T12:02:38.000000Z","updated_at":"2026-12-09T12:02:38.000000Z"}]}}` |
| POST   | `http://localhost:8000/api/orders/1/pay`               | Membayar order (simulasi), status menjadi `paid` | **200** `{"success":true,"message":"Pembayaran berhasil (simulasi).","data":{"id":1,"user_id":null,"order_number":"ORD-20261209-IXEEYG","customer_name":"Dewi","customer_email":"dewi@example.com","status":"paid","promo_code":"HEMAT10","subtotal":3000000,"discount_amount":300000,"total_amount":2700000,"paid_at":"2026-12-09T12:13:51.000000Z","created_at":"2026-12-09T12:11:46.000000Z","updated_at":"2026-12-09T12:13:51.000000Z","items":[{"id":1,"order_id":1,"ticket_category_id":1,"quantity":2,"unit_price":1500000,"subtotal":3000000,"created_at":"2026-12-09T12:11:46.000000Z","updated_at":"2026-12-09T12:11:46.000000Z"}]}}` |
| POST   | `http://localhost:8000/api/orders/2/cancel`            | Membatalkan order pending, status menjadi `cancelled` dan kuota dikembalikan | **200** `[TODO: salin JSON asli dari Postman]` |

### Endpoint User (role user)

| Method | URL | Deskripsi | Hasil |
| --- | --- | --- | --- |
| POST | `http://localhost:8000/api/user/register` | Daftar akun user. Body: `{"name":"Dewi","email":"dewi@example.com","password":"password123","password_confirmation":"password123"}` | **201** `{"success":true,"message":"Registrasi berhasil. Silakan login.","data":{"name":"Dewi","email":"dewi@example.com","updated_at":"2026-12-09T11:37:44.000000Z","created_at":"2026-12-09T11:37:44.000000Z","id":3}}` |
| POST | `http://localhost:8000/api/user/login` | Login user. Body: `{"email":"dewi@example.com","password":"password123"}`. Mengembalikan `access_token` (berlaku 30 hari). Token pada contoh dipotong | **200** `{"success":true,"message":"Login berhasil.","data":{"access_token":"2\|PLC25tUQ...","token_type":"Bearer","expires_at":"2027-01-08T11:41:02+00:00","role":"user","account":{"id":3,"name":"Dewi","email":"dewi@example.com","email_verified_at":null,"created_at":"2026-12-09T11:37:44.000000Z","updated_at":"2026-12-09T11:37:44.000000Z"}}}` |
| GET | `http://localhost:8000/api/user/me` | Profil user yang sedang login (butuh token) | **200** `{"success":true,"message":"OK","data":{"id":3,"name":"Dewi","email":"dewi@example.com","email_verified_at":null,"created_at":"2026-12-09T11:37:44.000000Z","updated_at":"2026-12-09T11:37:44.000000Z"}}` |
| GET | `http://localhost:8000/api/user/orders/1` | Detail order milik sendiri (order orang lain dijawab 404) | **200** `[TODO: salin JSON asli dari Postman]` |
| POST | `http://localhost:8000/api/user/orders` | Buat order. Nama dan email diambil dari akun, `user_id` terisi otomatis. Body: `{"promo_code":"HEMAT10","items":[{"ticket_category_id":1,"quantity":2}]}` | **201** `[TODO: salin JSON asli dari Postman]` |
| POST | `http://localhost:8000/api/user/orders/1/pay` | Bayar order milik sendiri | **200** `[TODO: salin JSON asli dari Postman]` |
| POST | `http://localhost:8000/api/user/orders/1/cancel` | Batalkan order milik sendiri, kuota dikembalikan | **200** `[TODO: salin JSON asli dari Postman]` Jika order sudah `paid`: **422** `{"success":false,"error":"INVALID_ORDER_TRANSITION","message":"Order berstatus 'paid' tidak dapat diubah menjadi 'cancelled'.","details":{"from":"paid","to":"cancelled"}}` |
| GET | `http://localhost:8000/api/user/orders` | Daftar order milik user yang login saja | **200** `{"success": true,"message": "OK","data": [{"id": 1,"user_id": 3,"order_number": "ORD-20261209-YRX1HL","customer_name": "Dewi","customer_email": "dewi@example.com","status": "paid","promo_code": "HEMAT10","subtotal": 3000000,"discount_amount": 300000,"total_amount": 2700000,"paid_at": "2026-12-09T12:29:37.000000Z","created_at": "2026-12-09T12:29:10.000000Z","updated_at": "2026-12-09T12:29:37.000000Z","items": [{"id": 1,"order_id": 1,"ticket_category_id": 1,"quantity": 2,"unit_price": 1500000,"subtotal": 3000000,"created_at": "2026-12-09T12:29:10.000000Z","updated_at": "2026-12-09T12:29:10.000000Z"}]}]}` |
| POST | `http://localhost:8000/api/user/logout` | Mencabut token yang sedang dipakai | **200** `{"success":true,"message":"Logout berhasil.","data":null}` |

### Endpoint Admin (role admin)

| Method | URL | Deskripsi | Hasil |
| --- | --- | --- | --- |
| POST | `http://localhost:8000/api/admin/register` | Daftar admin pertama. Hanya di `APP_ENV=local` dan jika belum ada admin | **201** `[TODO: salin JSON asli dari Postman]` Jika admin sudah ada: **403** `{"success":false,"error":"ADMIN_REGISTRATION_CLOSED","message":"Registrasi admin ditutup: admin pertama sudah dibuat.","details":{"reason":"admin pertama sudah dibuat."}}` |
| POST | `http://localhost:8000/api/admin/login` | Login admin. Body: `{"email":"admin@gmail.com","password":"password123"}` | **200** `{"success":true,"message":"Login berhasil.","data":{"access_token":"2\|9KZSDGWF...","token_type":"Bearer","expires_at":"2027-01-08T12:39:10+00:00","role":"admin","account":{"id":1,"name":"Admin nopal","email":"admin@gmail.com","created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:19:12.000000Z"}}}` |
| GET | `http://localhost:8000/api/admin/me` | Profil admin yang sedang login | **200** `{"success":true,"message":"OK","data":{"id":1,"name":"Admin nopal","email":"admin@gmail.com","created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:19:12.000000Z"}}` |
| GET | `http://localhost:8000/api/admin/concerts` | Daftar konser (termasuk `draft`). Pada contoh hanya konser pertama yang ditampilkan | **200** `{"success":true,"message":"OK","data":[{"id":1,"venue_id":1,"title":"Malam Senja Festival","artist":"Senja Biru Band","description":"Konser akbar akhir tahun.","concert_date":"2027-02-09T19:00:00.000000Z","status":"on_sale","created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:19:12.000000Z","venue":{"id":1,"name":"Gelora Nusantara Arena","city":"Jakarta","address":"Jl. Contoh Raya No. 1","capacity":20000,"created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:19:12.000000Z"},"ticket_categories":[{"id":1,"concert_id":1,"name":"VIP","price":1500000,"quota":100,"sold":2,"created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:29:10.000000Z","available_stock":98},{"id":2,"concert_id":1,"name":"Festival","price":750000,"quota":500,"sold":0,"created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:19:12.000000Z","available_stock":500},{"id":3,"concert_id":1,"name":"Regular","price":350000,"quota":1000,"sold":0,"created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:19:12.000000Z","available_stock":1000}]}]}` |
| POST | `http://localhost:8000/api/admin/concerts` | Tambah konser. Body: `{"venue_id":1,"title":"Pesta Rakyat","artist":"Langit Senja","concert_date":"2027-08-17 19:00:00"}` | **201** `{"success":true,"message":"Konser berhasil dibuat.","data":{"status":"draft","venue_id":1,"title":"Pesta Rakyat","artist":"Langit Senja","concert_date":"2027-08-17T19:00:00.000000Z","updated_at":"2026-12-09T12:41:29.000000Z","created_at":"2026-12-09T12:41:29.000000Z","id":4,"venue":{"id":1,"name":"Gelora Nusantara Arena","city":"Jakarta","address":"Jl. Contoh Raya No. 1","capacity":20000,"created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:19:12.000000Z"},"ticket_categories":[]}}` |
| PUT | `http://localhost:8000/api/admin/concerts/3` | Ubah konser. Body: `{"status":"on_sale"}` | **200** `{"success":true,"message":"Konser berhasil diperbarui.","data":{"id":3,"venue_id":1,"title":"Bumi Berdentum Live","artist":"Rimba Elektrik","description":"Belum dibuka.","concert_date":"2027-05-09T19:00:00.000000Z","status":"on_sale","created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:41:55.000000Z","venue":{"id":1,"name":"Gelora Nusantara Arena","city":"Jakarta","address":"Jl. Contoh Raya No. 1","capacity":20000,"created_at":"2026-12-09T12:19:12.000000Z","updated_at":"2026-12-09T12:19:12.000000Z"},"ticket_categories":[]}}` |
| DELETE | `http://localhost:8000/api/admin/concerts/4` | Hapus konser | **200** `{"success":true,"message":"Konser berhasil dihapus.","data":null}` |
| POST | `http://localhost:8000/api/admin/concerts/3/ticket-categories` | Tambah kategori tiket. Body: `{"name":"Early Bird","price":300000,"quota":200}` | **201** `{"success":true,"message":"Kategori tiket berhasil dibuat.","data":{"id":6,"concert_id":3,"name":"Early Bird","price":300000,"quota":200,"sold":0,"created_at":"2026-12-09T12:42:53.000000Z","updated_at":"2026-12-09T12:42:53.000000Z","available_stock":200}}` |
| GET | `http://localhost:8000/api/admin/orders` | Semua order dari semua user | **200** `{"success":true,"message":"OK","data":[{"id":1,"user_id":3,"order_number":"ORD-20261209-YRX1HL","customer_name":"Dewi","customer_email":"dewi@example.com","status":"paid","promo_code":"HEMAT10","subtotal":3000000,"discount_amount":300000,"total_amount":2700000,"paid_at":"2026-12-09T12:29:37.000000Z","created_at":"2026-12-09T12:29:10.000000Z","updated_at":"2026-12-09T12:29:37.000000Z","items":[{"id":1,"order_id":1,"ticket_category_id":1,"quantity":2,"unit_price":1500000,"subtotal":3000000,"created_at":"2026-12-09T12:29:10.000000Z","updated_at":"2026-12-09T12:29:10.000000Z"}]}]}` |
| GET | `http://localhost:8000/api/admin/orders/1` | Detail order mana pun | **200** `{"success":true,"message":"OK","data":{"id":1,"user_id":3,"order_number":"ORD-20261209-YRX1HL","customer_name":"Dewi","customer_email":"dewi@example.com","status":"paid","promo_code":"HEMAT10","subtotal":3000000,"discount_amount":300000,"total_amount":2700000,"paid_at":"2026-12-09T12:29:37.000000Z","created_at":"2026-12-09T12:29:10.000000Z","updated_at":"2026-12-09T12:29:37.000000Z","items":[{"id":1,"order_id":1,"ticket_category_id":1,"quantity":2,"unit_price":1500000,"subtotal":3000000,"created_at":"2026-12-09T12:29:10.000000Z","updated_at":"2026-12-09T12:29:10.000000Z"}]}}` |
| POST | `http://localhost:8000/api/admin/orders/1/pay` | Bayar order | **200** `[TODO: salin JSON asli dari Postman]` Jika order sudah `paid`: **422** `{"success":false,"error":"INVALID_ORDER_TRANSITION","message":"Order berstatus 'paid' tidak dapat diubah menjadi 'paid'.","details":{"from":"paid","to":"paid"}}` |
| POST | `http://localhost:8000/api/admin/orders/1/cancel` | Batalkan order | **200** `[TODO: salin JSON asli dari Postman]` Jika order sudah `paid`: **422** `{"success":false,"error":"INVALID_ORDER_TRANSITION","message":"Order berstatus 'paid' tidak dapat diubah menjadi 'cancelled'.","details":{"from":"paid","to":"cancelled"}}` |
| POST | `http://localhost:8000/api/admin/logout` | Mencabut token yang sedang dipakai | **200** `{"success":true,"message":"Logout berhasil.","data":null}` |

### Contoh Respons Error

| Kondisi | Method dan URL | Hasil |
| --- | --- | --- |
| Data konser tidak ditemukan (`ResourceNotFoundException`) | GET `http://localhost:8000/api/concerts/99` | **404** `{"success":false,"error":"RESOURCE_NOT_FOUND","message":"Concert dengan ID 99 tidak ditemukan.","details":{"resource":"Concert","id":99}}` |
| Data kategori tiket tidak ditemukan (`ResourceNotFoundException`) | POST `http://localhost:8000/api/orders` dengan `ticket_category_id: 6` | **404** `{"success":false,"error":"RESOURCE_NOT_FOUND","message":"TicketCategory dengan ID 6 tidak ditemukan.","details":{"resource":"TicketCategory","id":6}}` |
| Validasi gagal (field wajib kosong) | POST `http://localhost:8000/api/orders` dengan body `{}` | **422** `{"message":"The customer name field is required. (and 2 more errors)","errors":{"customer_name":["The customer name field is required."],"customer_email":["The customer email field is required."],"items":["The items field is required."]}}` |
| Validasi gagal (kuantitas melebihi batas maksimal) | POST `http://localhost:8000/api/orders` dengan `quantity > 10` | **422** `{"message":"The items.0.quantity field must not be greater than 10.","errors":{"items.0.quantity":["The items.0.quantity field must not be greater than 10."]}}` |
| Promo kedaluwarsa (`InvalidPromoCodeException`) | POST `http://localhost:8000/api/orders` dengan `"promo_code":"KADALUARSA"` | **422** `{"success":false,"error":"INVALID_PROMO_CODE","message":"Kode promo 'KADALUARSA' tidak valid: Kode promo tidak aktif atau sudah kedaluwarsa.","details":{"code":"KADALUARSA","reason":"Kode promo tidak aktif atau sudah kedaluwarsa."}}` |
| Transisi status tidak valid (`InvalidOrderTransitionException`) | POST `http://localhost:8000/api/user/orders/1/cancel` pada order yang sudah `paid` | **422** `{"success":false,"error":"INVALID_ORDER_TRANSITION","message":"Order berstatus 'paid' tidak dapat diubah menjadi 'cancelled'.","details":{"from":"paid","to":"cancelled"}}` |
| Login gagal (`InvalidCredentialsException`) | POST `http://localhost:8000/api/user/login` dengan password salah | **401** `{"success":false,"error":"INVALID_CREDENTIALS","message":"Email atau password salah.","details":{"email":"nopal@gmail.com"}}` |
| Tanpa token / token tidak valid | GET `http://localhost:8000/api/user/orders` tanpa header `Authorization` | **401** `{"message":"Unauthenticated."}` |
| Role tidak sesuai (`AccessDeniedException`) | GET `http://localhost:8000/api/admin/orders` memakai token user | **403** `{"success":false,"error":"ACCESS_DENIED","message":"Akses ditolak: endpoint ini khusus admin.","details":{"required_role":"admin","actual_role":"user"}}` |
| Register admin ditutup (`AdminRegistrationClosedException`) | POST `http://localhost:8000/api/admin/register` setelah admin ada | **403** `{"success":false,"error":"ADMIN_REGISTRATION_CLOSED","message":"Registrasi admin ditutup: admin pertama sudah dibuat.","details":{"reason":"admin pertama sudah dibuat."}}` |
| Akses order tanpa token yang valid | GET `http://localhost:8000/api/user/orders/{id}` tanpa token valid | **401** `{"message":"Unauthenticated."}` |

---

## ERD

![ERD](docs/Diagram/DiagramERD.png)

---

## Class Diagram

![Class Diagram](docs/Diagram/classDiagram.jpeg)


---

## Tim Pengembang

| Nama | NPM | Kontribusi |
| --- | --- | --- |
| Naufalino Ahmad Saputra | 4525210139 | Perancangan database (migration & `seed.sql`), Eloquent Model (`User`, `Admin`, `Venue`, `Concert`, `TicketCategory`, `PromoCode`, `Order`, `OrderItem`), Enum dengan behavior (`ConcertStatus`, `OrderStatus`), Repository Pattern & Dependency Injection (`AppServiceProvider`), sistem autentikasi & middleware (`AuthController`, `UserAuthController`, `AdminAuthController`, `EnsureRole`), serta CRUD Konser & Kategori Tiket (`ConcertController`, `TicketCategoryController`). |
| Muhammad Syamil | 4525210130 | Implementasi OOP abstraksi & polimorfisme diskon (`DiscountInterface`, `Discount`, `PercentageDiscount`, `FixedDiscount`, `NoDiscount`, `DiscountFactory`), Domain Modeling (`OrderDraft`, `OrderLine`), logika bisnis utama (`OrderService`), hirarki 9 Custom Exception (`TicketingException` & turunannya), Controller Order (`OrderController`, `UserOrderController`), 18 Unit Test (`tests/Unit`), serta penyusunan ERD, Class Diagram, Sequence Diagram, dan dokumentasi `README.md`. |
