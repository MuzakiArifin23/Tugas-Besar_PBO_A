# Rail Ticket API (Laravel)

REST API pemesanan tiket kereta, strukturnya mengikuti project kos-laravel:
`jadwal` (pengganti kamar), `pelanggan` (pengganti penghuni), `pemesanan` (pengganti sewa_kamar).

## Cara menjalankan

1. Nyalakan **Apache dan MySQL** di XAMPP, lalu buat database kosong bernama `rail_ticket_api` lewat phpMyAdmin.
2. Di folder project:

```bash
php artisan migrate --seed
php artisan serve
```

Base URL: `http://localhost:8000/api`. Atur koneksi MySQL di `.env` jika username/password berbeda.
Reset data: `php artisan migrate:fresh --seed`

## Endpoint

Base URL: `http://localhost:8000`

### Jadwal

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/jadwal/get` | Ambil semua jadwal |
| GET | `/api/jadwal/get/{id}` | Ambil satu jadwal berdasarkan id |
| POST | `/api/jadwal/create` | Tambah jadwal baru |
| PATCH | `/api/jadwal/update/{id}` | Ubah data jadwal |
| DELETE | `/api/jadwal/delete/{id}` | Hapus jadwal |

### Pelanggan

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/pelanggan/get` | Ambil semua pelanggan |
| GET | `/api/pelanggan/get/{id}` | Ambil satu pelanggan berdasarkan id |
| POST | `/api/pelanggan/create` | Tambah pelanggan baru |
| PATCH | `/api/pelanggan/update/{id}` | Ubah data pelanggan |
| DELETE | `/api/pelanggan/delete/{id}` | Hapus pelanggan |

### Pemesanan

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/pemesanan/get` | Ambil semua pemesanan (beserta data pelanggan dan jadwal) |
| GET | `/api/pemesanan/get/{id}` | Ambil satu pemesanan berdasarkan id |
| POST | `/api/pemesanan/create` | Buat pemesanan tiket (kursi berkurang otomatis) |
| PATCH | `/api/pemesanan/update/{id}` | Ubah tanggal pesan atau status (`dibayar` / `dibatalkan`) |
| DELETE | `/api/pemesanan/delete/{id}` | Hapus pemesanan (kursi dikembalikan jika masih aktif) |

Header untuk Thunder Client: `Accept: application/json`

## Contoh body (JSON)

`POST /api/jadwal/create`
```json
{"kode_jadwal":"JDW-100","nama_kereta":"Taksaka","stasiun_asal":"Gambir","stasiun_tujuan":"Yogyakarta","tanggal":"2026-12-20","jam_berangkat":"08:00","jam_tiba":"15:30","kelas":"Eksekutif","harga":450000,"kursi_tersedia":40}
```
`kelas`: Ekonomi, Bisnis, atau Eksekutif. `jam_*` berformat `HH:MM`.

`POST /api/pelanggan/create`
```json
{"kode_pelanggan":"PLG-0100","nama_pelanggan":"Joni","no_hp":"081234567890"}
```

`POST /api/pemesanan/create` (kursi berkurang otomatis, total_harga = harga x jumlah)
```json
{"id_pelanggan":1,"id_jadwal":1,"jumlah":2,"tanggal_pesan":"2026-12-10"}
```

`PATCH /api/pemesanan/update/{id}` (batalkan, kursi otomatis kembali)
```json
{"status":"dibatalkan"}
```

Jika kursi tidak cukup, API membalas `422` dengan pesan `Kursi tidak mencukupi`.