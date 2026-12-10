# REST API Wilayah - City dan District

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

Project ini dibuat untuk memenuhi Tugas 1 dan Tugas 2 mata kuliah Pemrograman Web Service.

## Data Seeder

### City

| Kode | Nama Kota/Kabupaten |
|---|---|
| 74.01 | Kabupaten Kolaka |
| 74.02 | Kabupaten Konawe |
| 74.71 | Kota Kendari |
| 74.72 | Kota Bau Bau |

### District

Terdapat 8 data kecamatan, dengan masing-masing 2 kecamatan untuk setiap kota/kabupaten.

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

### District

| Method | Endpoint |
|---|---|
| GET | `/api/districts` |
| GET | `/api/cities/{city}/districts` |
| GET | `/api/districts/{district}` |
| POST | `/api/districts` |
| PUT/PATCH | `/api/districts/{district}` |
| DELETE | `/api/districts/{district}` |

## Fitur

- CRUD City dan District.
- Validasi menggunakan Form Request.
- API Resource untuk format respons JSON.
- Relasi Province, City, dan District.
- Pagination 10 data per halaman.
- Pengurutan berdasarkan kode wilayah.
- Soft Delete.
- Validasi penghapusan Province dan City dengan status HTTP 409 apabila masih memiliki data anak.

## Teknologi

- Laravel 13
- PHP
- MySQL/MariaDB
- XAMPP
- Postman