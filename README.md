# REST API Wilayah - Province, City, dan District

## Identitas Mahasiswa

- **Nama:** Wana Rizki Ramadhani
- **NIM:** 24010110027
- **Provinsi:** Sulawesi Tenggara
- **Kode Provinsi:** 74

## Perhitungan Nomor Provinsi

Rumus:

`(dua digit terakhir NIM mod 38) + 1`

Perhitungan:

`(27 mod 38) + 1 = 28`

Berdasarkan tabel provinsi pada soal, nomor 28 adalah **Sulawesi Tenggara** dengan kode wilayah Kemendagri **74**.

## Deskripsi Project

Project ini merupakan REST API wilayah menggunakan Laravel 13 dengan tiga tabel yang saling berelasi, yaitu Province, City, dan District.

Project dikembangkan untuk memenuhi Tugas 1, Tugas 2, dan Tugas 3 mata kuliah Pemrograman Web Service.

Pada Tugas 3, project dilengkapi dengan autentikasi JWT, pembagian hak akses berdasarkan role, serta fitur restore data yang telah dihapus menggunakan Soft Delete.

## Teknologi

- Laravel 13
- PHP
- MySQL/MariaDB
- XAMPP
- Postman
- JWT Authentication (`tymon/jwt-auth`)

## Data Seeder

### City

| Kode | Nama Kota/Kabupaten |
|---|---|
| 74.01 | Kabupaten Kolaka |
| 74.02 | Kabupaten Konawe |
| 74.71 | Kota Kendari |
| 74.72 | Kota Bau Bau |

### District

Terdapat 8 data kecamatan awal, dengan masing-masing 2 kecamatan untuk setiap kota/kabupaten.

## Autentikasi JWT

API menggunakan JSON Web Token (JWT) untuk mengamankan endpoint yang membutuhkan autentikasi.

### Akun Pengujian

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | admin123 |
| Operator | operator@example.com | operator123 |
| User | user@example.com | user123 |

### Endpoint Autentikasi

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/auth/login` | Login dan mendapatkan token |
| POST | `/api/auth/logout` | Logout |
| GET | `/api/auth/me` | Mendapatkan informasi pengguna |
| POST | `/api/auth/refresh` | Memperbarui token JWT |

Endpoint yang membutuhkan autentikasi menggunakan header:

`Authorization: Bearer {access_token}`

## Hak Akses Pengguna

| Fitur | Admin | Operator | User |
|---|---|---|---|
| Melihat Province | Ya | Ya | Ya |
| Mengelola Province | Ya | Tidak | Tidak |
| Melihat City | Ya | Ya | Ya |
| Mengelola City | Ya | Ya | Tidak |
| Restore City | Ya | Tidak | Tidak |
| Melihat District | Ya | Ya | Ya |
| Mengelola District | Ya | Ya | Tidak |
| Restore District | Ya | Tidak | Tidak |

## Daftar Endpoint API

Semua endpoint menggunakan prefix `/api`.

### Province

| Method | Endpoint |
|---|---|
| GET | `/api/provinces` |
| GET | `/api/provinces/{province}` |
| POST | `/api/provinces` |
| PUT/PATCH | `/api/provinces/{province}` |
| DELETE | `/api/provinces/{province}` |

### City

| Method | Endpoint |
|---|---|
| GET | `/api/cities` |
| GET | `/api/provinces/{province}/cities` |
| GET | `/api/cities/{city}` |
| POST | `/api/cities` |
| PUT/PATCH | `/api/cities/{city}` |
| DELETE | `/api/cities/{city}` |
| POST | `/api/cities/{id}/restore` |

### District

| Method | Endpoint |
|---|---|
| GET | `/api/districts` |
| GET | `/api/cities/{city}/districts` |
| GET | `/api/districts/{district}` |
| POST | `/api/districts` |
| PUT/PATCH | `/api/districts/{district}` |
| DELETE | `/api/districts/{district}` |
| POST | `/api/districts/{id}/restore` |

## Fitur

- CRUD Province, City, dan District.
- Validasi menggunakan Form Request.
- API Resource untuk format respons JSON.
- Relasi Province, City, dan District.
- Pagination 10 data per halaman.
- Pengurutan berdasarkan kode wilayah.
- Autentikasi menggunakan JWT.
- Otorisasi berdasarkan role Admin, Operator, dan User.
- Middleware autentikasi pada endpoint yang dilindungi.
- Gate untuk mengatur hak akses pengguna.
- Soft Delete.
- Restore data City dan District.
- Validasi penghapusan Province dan City dengan status HTTP 409 apabila masih memiliki data anak.
- Validasi restore dengan status HTTP 409 apabila data induk masih terhapus.

## Ketentuan Respons HTTP

| Status | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 204 | Data berhasil dihapus |
| 401 | Pengguna belum terautentikasi |
| 403 | Pengguna tidak memiliki hak akses |
| 404 | Data tidak ditemukan atau sudah direstore |
| 409 | Terjadi konflik karena relasi data |

## Pengujian API

Pengujian dilakukan menggunakan Postman dengan beberapa skenario:

1. Mengakses endpoint tanpa token mendapatkan respons 401.
2. User dapat melihat data City dan District.
3. User tidak dapat membuat City dan District.
4. Operator dapat membuat dan menghapus City dan District.
5. Operator tidak dapat mengelola Province.
6. Operator tidak dapat melakukan restore City dan District.
7. Admin dapat melakukan restore City dan District.
8. Restore data yang sudah aktif kembali menghasilkan 404.
9. Restore City ketika Province induknya dihapus menghasilkan 409.
10. Restore District ketika City induknya dihapus menghasilkan 409.

## Bukti Respons Restore dari Postman

### 1. Restore City Berhasil (200 OK)

![Restore City Berhasil](screenshots/restore-city-200.png)

- Method: POST
- Endpoint: `/api/cities/7/restore`
- Role: Admin
- Status: 200 OK

Contoh respons:

```json
{
  "data": {
    "id": 7,
    "province_id": 8,
    "code": "99.876",
    "name": "Kota Percobaan Operator"
  }
}
```

### 2. Restore District Ditolak (409 Conflict)

![Restore District Ditolak](screenshots/restore-district-409.png)

- Method: POST
- Endpoint: `/api/districts/11/restore`
- Role: Admin
- Status: 409 Conflict

Contoh respons:

```json
{
  "message": "City is deleted."
}
```



## Kesimpulan

Project REST API Wilayah ini telah dikembangkan dengan fitur pengelolaan data Province, City, dan District. Pada Tugas 3, sistem telah dilengkapi dengan autentikasi JWT dan pembatasan hak akses berdasarkan role pengguna.

Pengujian dilakukan menggunakan Postman untuk memastikan autentikasi, otorisasi, CRUD, Soft Delete, serta Restore berjalan sesuai ketentuan tugas.