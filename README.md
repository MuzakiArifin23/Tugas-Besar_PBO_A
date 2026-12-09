# Rail Ticket API

> **Rail Ticket API** adalah REST API yang dibangun dengan framework Laravel 13 dan PHP untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola jadwal kereta, data pelanggan, dan pemesanan tiket kereta, termasuk pengurangan kursi otomatis saat tiket dipesan. Semua respons berupa JSON, tanpa tampilan web.

---

## Penjelasan Project

**Aplikasi apa:** Sistem pemesanan tiket kereta api. Data yang dikelola ada tiga: `jadwal` (kode jadwal, nama kereta, stasiun asal dan tujuan, tanggal, jam berangkat dan tiba, kelas, harga, jumlah kursi tersedia), `pelanggan` (kode pelanggan, nama, nomor HP), dan `pemesanan` (pelanggan, jadwal, jumlah kursi, total harga, tanggal pesan, status).

**Untuk siapa:** Admin atau petugas loket yang mengelola jadwal dan mencatat pemesanan, serta aplikasi web atau mobile pemesanan tiket yang membutuhkan backend.

**Fitur utama:**

- CRUD data jadwal kereta (Ekonomi, Bisnis, Eksekutif).
- CRUD data pelanggan.
- Pencatatan pemesanan tiket: total harga dihitung otomatis dari harga jadwal dikali jumlah kursi, dan kursi jadwal berkurang otomatis.
- Pembatalan pemesanan (status `dibatalkan`) mengembalikan kursi ke jadwal secara otomatis.

**Aturan bisnis yang dijaga:**

1. Kursi tersedia pada jadwal tidak boleh kurang dari jumlah yang dipesan (jika kurang, pemesanan ditolak dengan status 422).
2. `kode_jadwal` dan `kode_pelanggan` harus unik.
3. Stasiun tujuan tidak boleh sama dengan stasiun asal, dan kelas hanya boleh `Ekonomi`, `Bisnis`, atau `Eksekutif`.
4. Pemesanan dibuat di dalam transaksi database dengan penguncian baris jadwal (`lockForUpdate`) agar kursi tidak terjual ganda saat ada pemesanan bersamaan.
5. Pemesanan yang dibatalkan atau dihapus saat masih aktif mengembalikan kursinya ke jadwal; status hanya boleh `dibayar` atau `dibatalkan`.

### Pemenuhan Syarat Teknis

| No | Syarat                                       | Wujud di project                                                                                                                                                                                      |
| -- | -------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1  | Minimal 8 class, satu tanggung jawab         | Controller: `JadwalController`, `PelangganController`, `PemesananController` (`app/Http/Controllers`). Model: `Jadwal`, `Pelanggan`, `Pemesanan`, `User` (`app/Models`). Pendukung: seeder dan factory. |
| 2  | Inheritance dan composition                  | Ketiga controller mewarisi `abstract class Controller`; semua model mewarisi `Illuminate\Database\Eloquent\Model`. `Pemesanan` berelasi ke `Pelanggan` dan `Jadwal` lewat `belongsTo`.                  |
| 3  | Interface dengan minimal 2 implementasi      | Belum ada.                                                                                                                                                                                            |
| 4  | Enum dengan behavior                         | Belum ada (nilai `kelas` dan `status` saat ini masih berupa string yang divalidasi).                                                                                                                  |
| 5  | Minimal 3 custom exception yang membawa data | Belum ada (kasus kursi tidak cukup saat ini langsung dibalas 422 oleh controller).                                                                                                                    |
| 6  | Repository pattern dan DI lewat constructor  | Belum ada (`app/Providers/AppServiceProvider.php` masih kosong).                                                                                                                                      |
| 7  | Minimal 8 unit test lulus                    | Belum ada (baru `ExampleTest` bawaan Laravel di `tests/Unit` dan `tests/Feature`).                                                                                                                    |
| 8  | Class diagram (PlantUML) dan ERD             | `docs/diagram/`                                                                                                                                                                                       |

---

## Instalasi

### Prasyarat

Sebelum memulai, pastikan perangkat sudah memiliki:

- **PHP** >= 8.3
- **Composer**
- **MySQL** (melalui Laragon atau XAMPP, nyalakan dulu MySQL-nya)
- **Git**
- **Thunder Client** (ekstensi VS Code) atau **Postman** untuk mencoba endpoint

### 1. Clone Repository

```bash
git clone https://github.com/[username]/rail-ticket-api.git
cd rail-ticket-api
```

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

Buat database kosong bernama `rail_ticket_api` (misalnya lewat phpMyAdmin), lalu sesuaikan koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rail_ticket_api
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Buat tabel sekaligus isi data dummy:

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

Import file `docs/collection/rail-ticket-api.json` ke Thunder Client atau Postman, lalu jalankan request secara berurutan.

---

## Alur Penggunaan

1. Lihat daftar jadwal kereta lewat `GET /api/jadwal/get`, atau tambah jadwal baru lewat `POST /api/jadwal/create`.
2. Lihat atau daftarkan pelanggan lewat `GET /api/pelanggan/get` dan `POST /api/pelanggan/create`.
3. Buat pemesanan tiket lewat `POST /api/pemesanan/create` dengan `id_pelanggan`, `id_jadwal`, `jumlah`, dan `tanggal_pesan` (kursi jadwal berkurang otomatis, total harga dihitung otomatis).
4. Lihat hasil pemesanan lewat `GET /api/pemesanan/get/{id}`, lengkap dengan data pelanggan dan jadwalnya.
5. Jika pemesanan dibatalkan, ubah statusnya lewat `PATCH /api/pemesanan/update/{id}` dengan body `{"status": "dibatalkan"}` (kursi kembali tersedia).

---

## Endpoint

Semua request memakai header `Accept: application/json`. Project ini belum memakai login, jadi semua endpoint dapat diakses tanpa token.

### Jadwal

| Method | URL                                                | Deskripsi                                                                                                                                                                                                                                                                                                                              | Hasil                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |
| ------ | -------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| GET    | `http://localhost:8000/api/jadwal/get`             | Menampilkan semua jadwal (terbaru di atas)                                                                                                                                                                                                                                                                                             | **200** `{"status":true,"data":[{"id":1,"kode_jadwal":"JDW-001","nama_kereta":"Bengawan","stasiun_asal":"Pasar Senen","stasiun_tujuan":"Solo Balapan","tanggal":"2026-12-10","jam_berangkat":"06:00:00","jam_tiba":"14:10:00","kelas":"Ekonomi","harga":180000,"kursi_tersedia":55,"created_at":"2026-12-09T08:00:00.000000Z","updated_at":"2026-12-09T08:00:00.000000Z"}]}` |
| GET    | `http://localhost:8000/api/jadwal/get/1`           | Menampilkan satu jadwal berdasarkan ID                                                                                                                                                                                                                                                                                                 | **200** `{"status":true,"data":{"id":1,"kode_jadwal":"JDW-001","nama_kereta":"Bengawan","stasiun_asal":"Pasar Senen","stasiun_tujuan":"Solo Balapan","tanggal":"2026-12-10","jam_berangkat":"06:00:00","jam_tiba":"14:10:00","kelas":"Ekonomi","harga":180000,"kursi_tersedia":55,"created_at":"2026-12-09T08:00:00.000000Z","updated_at":"2026-12-09T08:00:00.000000Z"}}`            |
| POST   | `http://localhost:8000/api/jadwal/create`          | Menambahkan jadwal baru. Body: `{"kode_jadwal":"JDW-900","nama_kereta":"Argo Lawu","stasiun_asal":"Gambir","stasiun_tujuan":"Solo Balapan","tanggal":"2026-12-20","jam_berangkat":"08:00","jam_tiba":"15:30","kelas":"Eksekutif","harga":450000,"kursi_tersedia":50}`                                                                      | **201** `{"status":true,"message":"Jadwal berhasil ditambahkan","data":{"kode_jadwal":"JDW-900","nama_kereta":"Argo Lawu","stasiun_asal":"Gambir","stasiun_tujuan":"Solo Balapan","tanggal":"2026-12-20","jam_berangkat":"08:00","jam_tiba":"15:30","kelas":"Eksekutif","harga":450000,"kursi_tersedia":50,"updated_at":"2026-12-09T08:05:00.000000Z","created_at":"2026-12-09T08:05:00.000000Z","id":12}}`                                                                                          |
| PATCH  | `http://localhost:8000/api/jadwal/update/12`       | Mengubah data jadwal (semua field wajib dikirim). Body: `{"kode_jadwal":"JDW-900","nama_kereta":"Argo Lawu","stasiun_asal":"Gambir","stasiun_tujuan":"Solo Balapan","tanggal":"2026-12-20","jam_berangkat":"08:00","jam_tiba":"15:30","kelas":"Eksekutif","harga":475000,"kursi_tersedia":50}`                                              | **200** `{"status":true,"message":"Data jadwal berhasil diperbarui","data":{"id":12,"kode_jadwal":"JDW-900","nama_kereta":"Argo Lawu","stasiun_asal":"Gambir","stasiun_tujuan":"Solo Balapan","tanggal":"2026-12-20","jam_berangkat":"08:00","jam_tiba":"15:30","kelas":"Eksekutif","harga":475000,"kursi_tersedia":50,"created_at":"2026-12-09T08:05:00.000000Z","updated_at":"2026-12-09T08:06:00.000000Z"}}`                                                                                      |
| DELETE | `http://localhost:8000/api/jadwal/delete/12`       | Menghapus jadwal berdasarkan ID                                                                                                                                                                                                                                                                                                        | **200** `{"status":true,"message":"Jadwal berhasil dihapus"}`                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Pelanggan

| Method | URL                                                   | Deskripsi                                                                                         | Hasil                                                                                                                                                                                                                                                                  |
| ------ | ----------------------------------------------------- | ------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| GET    | `http://localhost:8000/api/pelanggan/get`             | Menampilkan semua pelanggan (terbaru di atas)                                                     | **200** `{"status":true,"data":[{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi Santoso","no_hp":"081234567890","created_at":"2026-12-09T08:00:00.000000Z","updated_at":"2026-12-09T08:00:00.000000Z"}]}`                                                     |
| GET    | `http://localhost:8000/api/pelanggan/get/1`           | Menampilkan satu pelanggan berdasarkan ID                                                         | **200** `{"status":true,"data":{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi Santoso","no_hp":"081234567890","created_at":"2026-12-09T08:00:00.000000Z","updated_at":"2026-12-09T08:00:00.000000Z"}}`                                                       |
| POST   | `http://localhost:8000/api/pelanggan/create`          | Menambahkan pelanggan baru. Body: `{"kode_pelanggan":"PLG-0900","nama_pelanggan":"Siti Aminah","no_hp":"085612345678"}` | **201** `{"status":true,"message":"Pelanggan berhasil ditambahkan","data":{"kode_pelanggan":"PLG-0900","nama_pelanggan":"Siti Aminah","no_hp":"085612345678","updated_at":"2026-12-09T08:05:00.000000Z","created_at":"2026-12-09T08:05:00.000000Z","id":12}}`   |
| PATCH  | `http://localhost:8000/api/pelanggan/update/12`       | Mengubah data pelanggan. Body: `{"kode_pelanggan":"PLG-0900","nama_pelanggan":"Siti Aminah Putri","no_hp":"085612345678"}` | **200** `{"status":true,"message":"Data pelanggan berhasil diperbarui","data":{"id":12,"kode_pelanggan":"PLG-0900","nama_pelanggan":"Siti Aminah Putri","no_hp":"085612345678","created_at":"2026-12-09T08:05:00.000000Z","updated_at":"2026-12-09T08:06:00.000000Z"}}` |
| DELETE | `http://localhost:8000/api/pelanggan/delete/12`       | Menghapus pelanggan berdasarkan ID                                                                | **200** `{"status":true,"message":"Pelanggan berhasil dihapus"}`                                                                                                                                                                                                       |

### Pemesanan

| Method | URL                                                  | Deskripsi                                                                                                                                                     | Hasil                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
| ------ | ---------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| GET    | `http://localhost:8000/api/pemesanan/get`            | Menampilkan semua pemesanan beserta data pelanggan dan jadwal                                                                                                 | **200** `{"status":true,"data":[{"id":1,"id_pelanggan":1,"id_jadwal":1,"jumlah":2,"total_harga":360000,"tanggal_pesan":"2026-12-09","status":"dibayar","created_at":"2026-12-09T08:10:00.000000Z","updated_at":"2026-12-09T08:10:00.000000Z","pelanggan":{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi Santoso","no_hp":"081234567890","created_at":"2026-12-09T08:00:00.000000Z","updated_at":"2026-12-09T08:00:00.000000Z"},"jadwal":{"id":1,"kode_jadwal":"JDW-001","nama_kereta":"Bengawan","stasiun_asal":"Pasar Senen","stasiun_tujuan":"Solo Balapan","tanggal":"2026-12-10","jam_berangkat":"06:00:00","jam_tiba":"14:10:00","kelas":"Ekonomi","harga":180000,"kursi_tersedia":53,"created_at":"2026-12-09T08:00:00.000000Z","updated_at":"2026-12-09T08:10:00.000000Z"}}]}` |
| GET    | `http://localhost:8000/api/pemesanan/get/1`          | Menampilkan satu pemesanan berdasarkan ID                                                                                                                     | **200** `{"status":true,"data":{"id":1,"id_pelanggan":1,"id_jadwal":1,"jumlah":2,"total_harga":360000,"tanggal_pesan":"2026-12-09","status":"dibayar","created_at":"2026-12-09T08:10:00.000000Z","updated_at":"2026-12-09T08:10:00.000000Z","pelanggan":{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi Santoso","no_hp":"081234567890"},"jadwal":{"id":1,"kode_jadwal":"JDW-001","nama_kereta":"Bengawan","kelas":"Ekonomi","harga":180000,"kursi_tersedia":53}}}`                                                                                                                                                                                                                       |
| POST   | `http://localhost:8000/api/pemesanan/create`         | Membuat pemesanan tiket (kursi berkurang otomatis). Body: `{"id_pelanggan":1,"id_jadwal":1,"jumlah":2,"tanggal_pesan":"2026-12-09"}`                          | **201** `{"status":true,"message":"Pemesanan tiket berhasil dicatat","data":{"id_pelanggan":1,"id_jadwal":1,"jumlah":2,"tanggal_pesan":"2026-12-09","total_harga":360000,"status":"dibayar","updated_at":"2026-12-09T08:10:00.000000Z","created_at":"2026-12-09T08:10:00.000000Z","id":1,"pelanggan":{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi Santoso","no_hp":"081234567890"},"jadwal":{"id":1,"kode_jadwal":"JDW-001","nama_kereta":"Bengawan","kelas":"Ekonomi","harga":180000,"kursi_tersedia":53}}}`                                                                                                                                                                  |
| PATCH  | `http://localhost:8000/api/pemesanan/update/1`       | Mengubah tanggal pesan atau status (`dibayar` / `dibatalkan`); jika dibatalkan, kursi kembali tersedia. Body: `{"status":"dibatalkan"}`                        | **200** `{"status":true,"message":"Data pemesanan berhasil diperbarui","data":{"id":1,"id_pelanggan":1,"id_jadwal":1,"jumlah":2,"total_harga":360000,"tanggal_pesan":"2026-12-09","status":"dibatalkan","created_at":"2026-12-09T08:10:00.000000Z","updated_at":"2026-12-09T08:12:00.000000Z","pelanggan":{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi Santoso","no_hp":"081234567890"},"jadwal":{"id":1,"kode_jadwal":"JDW-001","nama_kereta":"Bengawan","kelas":"Ekonomi","harga":180000,"kursi_tersedia":55}}}`                                                                                                                                                                  |
| DELETE | `http://localhost:8000/api/pemesanan/delete/1`       | Menghapus pemesanan berdasarkan ID (kursi dikembalikan jika pemesanan masih aktif)                                                                            | **200** `{"status":true,"message":"Data pemesanan berhasil dihapus"}`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |

### Contoh Respons Error

| Kondisi                          | Method dan URL                                         | Hasil                                                                                                                                                                                                                                             |
| -------------------------------- | ------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Data tidak ditemukan             | GET `http://localhost:8000/api/jadwal/get/999`         | **404** `{"message":"No query results for model [App\\Models\\Jadwal] 999"}`                                                                                                                                                                      |
| Validasi gagal                   | POST `http://localhost:8000/api/pelanggan/create`      | **422** `{"message":"The kode pelanggan field is required. (and 2 more errors)","errors":{"kode_pelanggan":["The kode pelanggan field is required."],"nama_pelanggan":["The nama pelanggan field is required."],"no_hp":["The no hp field is required."]}}` |
| Kursi tidak mencukupi            | POST `http://localhost:8000/api/pemesanan/create`      | **422** `{"status":false,"message":"Kursi tidak mencukupi"}`                                                                                                                                                                                      |

---

## ERD

![ERD]<img width="968" height="544" alt="erd" src="https://github.com/user-attachments/assets/2db81c73-3068-4200-b369-6f0577e20951" />


---

## Class Diagram

![Class Diagram]<img width="251" height="239" alt="Screenshot 2026-12-09 202931" src="https://github.com/user-attachments/assets/ae72fdd4-dfd6-4860-9fa6-d9544f7935da" />


---

## Tim Pengembang

| Nama             | NPM   | Kontribusi               |
| ---------------- | ----- | ------------------------ |
| Muchamad Rava Alvriansyah | 4525210040 | BookingService: pesan, batal, kursi
PaymentService dan channel bayar
Model Booking, Ticket, Payment
API booking, payment, dan admin
Exception, tiket PDF, class diagram |
| Muzaki Arifin] | 4525210051 | Database, migrasi, seeder jadwal
Model user, stasiun, kereta, jadwal
Login, token Bearer, middleware role
API stasiun, kereta, dan jadwal
ERD dan class diagram mode |
