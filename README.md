# Concert Ticketing API

> **Concert Ticketing API** adalah REST API yang dibangun dengan framework Laravel dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola data konser, venue, kategori tiket, dan pemesanan tiket (order) lengkap dengan kode promo dan pengelolaan kuota. Semua respons berupa JSON, tanpa tampilan web.

---

## Penjelasan Project

**Aplikasi apa:** Sistem manajemen dan ticketing konser. Data yang dikelola: venue (tempat konser), konser, kategori tiket (VIP, Festival, Regular, dst. beserta harga dan kuota), kode promo, order, dan item order.

**Untuk siapa:** Admin/penyelenggara konser (mengelola konser dan kategori tiket) serta aplikasi frontend atau mobile milik pembeli yang membutuhkan backend untuk melihat konser dan memesan tiket.

**Fitur utama:**

- CRUD konser dengan filter berdasarkan status dan kota
- Pengelolaan kategori tiket per konser (harga dan kuota)
- Pemesanan tiket multi-kategori dalam satu order
- Kode promo (persentase atau potongan nominal)
- Simulasi pembayaran dan pembatalan order, kuota tiket otomatis dikembalikan saat order dibatalkan

**Aturan bisnis yang dijaga:**

1. Tiket hanya bisa dipesan jika status konser `on_sale` (`ConcertNotAvailableException`).
2. Jumlah tiket yang dipesan tidak boleh melebihi sisa kuota; pengurangan kuota dilakukan secara atomik agar aman dari pemesanan bersamaan (`InsufficientQuotaException`).
3. Kode promo harus ada, aktif, dan belum kedaluwarsa (`InvalidPromoCodeException`).
4. Status order hanya boleh berpindah mengikuti aturan: `pending` ke `paid`, `cancelled`, atau `expired`; status akhir tidak bisa diubah lagi (`InvalidOrderTransitionException`).
5. Data yang diminta harus ada (`ResourceNotFoundException`).
6. Potongan diskon tidak pernah negatif dan tidak melebihi subtotal.

### Pemenuhan Syarat Teknis

| No | Syarat                                       | Wujud di project                                                                                                                                                                                                                  |
| -- | -------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1  | Minimal 8 class, satu tanggung jawab         | Lebih dari 30 class dalam lapisan: Controller (`ConcertController`, `TicketCategoryController`, `OrderController`), Service (`OrderService`), Repository (4 class), Model (6 class), Discount (4 class), Domain (`OrderDraft`, `OrderLine`), Exception (6 class) |
| 2  | Inheritance dan composition                  | **Inheritance:** `Discount` ke `PercentageDiscount`/`FixedDiscount`/`NoDiscount`; `TicketingException` ke 5 exception turunan; `ApiController` ke 3 controller. **Composition:** `OrderDraft` membuat dan memiliki `OrderLine` (`app/Domain/`) |
| 3  | Interface dengan minimal 2 implementasi      | `DiscountInterface` diimplementasikan oleh `PercentageDiscount`, `FixedDiscount`, dan `NoDiscount` (`app/Contracts/`, `app/Discounts/`). Selain itu 4 interface repository                                                       |
| 4  | Enum dengan behavior                         | `OrderStatus` (`allowedTransitions()`, `canTransitionTo()`, `isFinal()`, `releasesQuota()`) dan `ConcertStatus` (`label()`, `isPurchasable()`) di `app/Enums/`                                                                      |
| 5  | Minimal 3 custom exception yang membawa data | 5 exception di `app/Exceptions/`: `InsufficientQuotaException` (id kategori, jumlah diminta, tersedia), `InvalidOrderTransitionException` (status asal dan tujuan), `ConcertNotAvailableException` (id konser, status), `InvalidPromoCodeException` (kode, alasan), `ResourceNotFoundException` (resource, id) |
| 6  | Repository pattern dan DI lewat constructor  | Interface di `app/Repositories/Contracts/`, implementasi Eloquent di `app/Repositories/Eloquent/`. Binding di `app/Providers/AppServiceProvider.php`. Service dan controller menerima interface lewat constructor                  |
| 7  | Minimal 8 unit test lulus                    | 18 unit test di `tests/Unit` (semua lulus), ditambah 1 feature test bawaan Laravel                                                                                                                                                |
| 8  | Class diagram (PlantUML) dan ERD             | `docs/diagram/`                                                                                                                                                                                                                   |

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
git clone https://github.com/[username]/[nama-repository].git
cd [nama-repository]
```
> [!NOTE]
> Pastikan folder tidak berada di onedrive.

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment (.env)

Untuk Windows (CMD):

```bash
copy .env.example .env
```

Untuk Mac, Linux, Git Bash, atau PowerShell:

```bash
cp .env.example .env
```

Koneksi database sudah diatur ke SQLite pada `.env.example`, jadi pastikan `.env` berisi:

```env
DB_CONNECTION=sqlite
DB_DATABASE=
```

`DB_DATABASE` dikosongkan karena `config/database.php` otomatis memakai file `storage/database/database.sqlite`.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Pastikan file database SQLite ada di `storage/database/database.sqlite`. Jika belum ada, buat dulu.

Windows (PowerShell):

```powershell
New-Item -ItemType Directory -Force storage\database
New-Item -ItemType File -Force storage\database\database.sqlite
```

Mac, Linux, Git Bash:

```bash
mkdir -p storage/database
touch storage/database/database.sqlite
```

Buat tabel sekaligus isi data dummy (data dibaca dari `storage/database/seed.sql`):

```bash
php artisan migrate --seed
```

Untuk mengosongkan database dan mengisi ulang dari awal:

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses di `http://localhost:8000/api/...`.

### 7. Jalankan Unit Test

```bash
php artisan test
```

### 8. Import Collection API

Import file `docs/collection/ConcertTicketingAPI.postman_collection.json` ke Postman atau Thunder Client, lalu jalankan request secara berurutan.

---

## Alur Penggunaan

1. Lihat daftar konser yang sedang dijual lewat `GET /api/concerts?status=on_sale`, lalu lihat detail dan kategori tiketnya lewat `GET /api/concerts/{id}`.
2. (Admin) Tambah konser baru lewat `POST /api/concerts`, lalu tambahkan kategori tiketnya lewat `POST /api/concerts/{id}/ticket-categories`. Ubah status konser menjadi `on_sale` lewat `PUT /api/concerts/{id}` agar tiket bisa dipesan.
3. Buat pesanan tiket lewat `POST /api/orders` (boleh menyertakan `promo_code` dan lebih dari satu kategori tiket). Kuota tiket berkurang otomatis dan order berstatus `pending`.
4. Bayar order lewat `POST /api/orders/{id}/pay` (simulasi) sehingga status menjadi `paid`, atau batalkan lewat `POST /api/orders/{id}/cancel` sehingga kuota dikembalikan.
5. Lihat hasilnya lewat `GET /api/orders/{id}` atau `GET /api/orders`.

Data awal (dari `storage/database/seed.sql`, dibuat sendiri): 2 venue, 3 konser, 5 kategori tiket, dan 3 kode promo (`HEMAT10` diskon 10%, `POTONG50K` potongan Rp50.000, `KADALUARSA` sudah tidak berlaku).

---

## Endpoint

Semua request memakai header `Accept: application/json`. API ini tidak memakai autentikasi.

Format respons sukses: `{"success": true, "message": "...", "data": ...}`.
Format respons error bisnis: `{"success": false, "error": "KODE_ERROR", "message": "...", "details": {...}}`.

| Method | URL                                                    | Deskripsi                                                                                                                                                                  | Hasil                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
| ------ | ------------------------------------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| GET    | `http://localhost:8000/api/concerts`                   | Menampilkan semua konser. Filter opsional: `?status=on_sale&city=Jakarta`                                                                                                  | **200** `{"success":true,"message":"OK","data":[{"id":1,"venue_id":1,"title":"Malam Senja Festival","artist":"Senja Biru Band","description":"Konser akbar akhir tahun.","concert_date":"2027-02-07T13:09:11.000000Z","status":"on_sale","created_at":"2026-12-07T13:09:11.000000Z","updated_at":"2026-12-07T13:09:11.000000Z","venue":{"id":1,"name":"Gelora Nusantara Arena","city":"Jakarta","address":"Jl. Contoh Raya No. 1","capacity":20000,"created_at":"2026-12-07T13:09:11.000000Z","updated_at":"2026-12-07T13:09:11.000000Z"},"ticket_categories":[{"id":1,"concert_id":1,"name":"VIP","price":1500000,"quota":100,"sold":0,"created_at":"2026-12-07T13:09:11.000000Z","updated_at":"2026-12-07T13:09:11.000000Z","available_stock":100}]}]}` (satu konser, satu kategori ditampilkan) |
| GET    | `http://localhost:8000/api/concerts/1`                 | Menampilkan satu konser beserta venue dan kategori tiketnya                                                                                                                | **200** `[TODO: salin JSON asli dari Postman]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| POST   | `http://localhost:8000/api/concerts`                   | Menambahkan konser baru (status default `draft`). Body: `{"venue_id":1,"title":"Pesta Rakyat","artist":"Langit Senja","concert_date":"2027-08-17 19:00:00"}`               | **201** `[TODO: salin JSON asli dari Postman]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| PUT    | `http://localhost:8000/api/concerts/3`                 | Mengubah data konser. Body: `{"status":"on_sale"}`                                                                                                                         | **200** `[TODO: salin JSON asli dari Postman]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| DELETE | `http://localhost:8000/api/concerts/4`                 | Menghapus konser berdasarkan ID                                                                                                                                            | **200** `[TODO: salin JSON asli dari Postman]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| POST   | `http://localhost:8000/api/concerts/3/ticket-categories` | Menambahkan kategori tiket pada konser. Body: `{"name":"Early Bird","price":300000,"quota":200}`                                                                         | **201** `[TODO: salin JSON asli dari Postman]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| GET    | `http://localhost:8000/api/orders`                     | Menampilkan semua order beserta item-nya                                                                                                                                   | **200** `[TODO: salin JSON asli dari Postman, satu order saja]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |
| GET    | `http://localhost:8000/api/orders/1`                   | Menampilkan satu order berdasarkan ID                                                                                                                                      | **200** `[TODO: salin JSON asli dari Postman]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| POST   | `http://localhost:8000/api/orders`                     | Membuat order tiket. Body: `{"customer_name":"Budi","customer_email":"budi@example.com","promo_code":"HEMAT10","items":[{"ticket_category_id":1,"quantity":2}]}`          | **201** `{"success":true,"message":"Order berhasil dibuat.","data":{"order_number":"ORD-20261207-YGTZGV","customer_name":"Budi","customer_email":"budi@example.com","status":"pending","promo_code":"HEMAT10","subtotal":3000000,"discount_amount":300000,"total_amount":2700000,"updated_at":"2026-12-07T13:48:04.000000Z","created_at":"2026-12-07T13:48:04.000000Z","id":1,"items":[{"id":1,"order_id":1,"ticket_category_id":1,"quantity":2,"unit_price":1500000,"subtotal":3000000,"created_at":"2026-12-07T13:48:04.000000Z","updated_at":"2026-12-07T13:48:04.000000Z"}]}}`                                                                                                                                                                                       |
| POST   | `http://localhost:8000/api/orders/1/pay`               | Membayar order (simulasi), status menjadi `paid`                                                                                                                           | **200** `[TODO: salin JSON asli dari Postman]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| POST   | `http://localhost:8000/api/orders/2/cancel`            | Membatalkan order pending, status menjadi `cancelled` dan kuota dikembalikan                                                                                               | **200** `[TODO: salin JSON asli dari Postman]`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |

### Contoh Respons Error

| Kondisi                                      | Method dan URL                                      | Hasil                                                            |
| -------------------------------------------- | --------------------------------------------------- | ---------------------------------------------------------------- |
| Data tidak ditemukan (`ResourceNotFoundException`)           | GET `http://localhost:8000/api/concerts/99`         | **404** `[TODO: salin JSON asli dari Postman]`                   |
| Validasi gagal                               | POST `http://localhost:8000/api/orders` dengan body `{}` | **422** `[TODO: salin JSON asli dari Postman]`              |
| Kuota habis (`InsufficientQuotaException`)                   | POST `http://localhost:8000/api/orders` dengan qty melebihi sisa kuota | **409** `[TODO: salin JSON asli dari Postman]` |
| Promo kedaluwarsa (`InvalidPromoCodeException`)              | POST `http://localhost:8000/api/orders` dengan `"promo_code":"KADALUARSA"` | **422** `[TODO: salin JSON asli dari Postman]` |
| Konser belum dijual (`ConcertNotAvailableException`)         | POST `http://localhost:8000/api/orders` dengan kategori dari konser berstatus `draft` | **422** `[TODO: salin JSON asli dari Postman]` |
| Transisi status tidak valid (`InvalidOrderTransitionException`) | POST `http://localhost:8000/api/orders/1/cancel` pada order yang sudah `paid` | **422** `[TODO: salin JSON asli dari Postman]` |

---

## ERD

![ERD](docs/diagram/ERD_ConcertTicketing.png)

---

## Class Diagram

![Class Diagram](docs/diagram/Class_Diagram.png)

### Sequence Diagram

Membuat order tiket (`POST /api/orders`):

![Sequence Create Order](docs/diagram/Sequence_Create_Order.png)

Membatalkan order (`POST /api/orders/{id}/cancel`, alur pay serupa):

![Sequence Cancel Order](docs/diagram/Sequence_Pay_Cancel.png)

---

## Tim Pengembang

| Nama                       | NPM   | Kontribusi                                                                                      |
| -------------------------- | ----- | ----------------------------------------------------------------------------------------------- |
| Naufalino Ahmad Saputra    | [NPM] | [Isi sesuai pembagian tugas, misal: migration, model, enum, repository, controller konser]      |
| [Nama Anggota 2]           | [NPM] | [Isi sesuai pembagian tugas, misal: discount, OrderDraft, exception, OrderService, unit test]   |