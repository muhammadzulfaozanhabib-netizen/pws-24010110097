# Pemrograman Web Service — Tugas 1 & 2: REST API Wilayah

- Nama: Muhammad Zulfaozan Habib
- NIM: 24010110097
- Kelas: B

## Perhitungan nomor provinsi
Dua digit terakhir NIM = 97. Nomor provinsi = (97 mod 38) + 1 = 22 → Kalimantan Selatan (kode Kemendagri 63).

## Endpoint City
- GET /api/cities — daftar kota, paginasi 10, urut code
- GET /api/provinces/{province}/cities — kota di satu provinsi
- GET /api/cities/{city} — detail kota beserta province
- POST /api/cities — tambah kota (201 / 422)
- PUT /api/cities/{city} — ubah lengkap (200 / 422)
- PATCH /api/cities/{city} — ubah sebagian (200 / 422)
- DELETE /api/cities/{city} — soft delete (204; 409 jika masih punya kecamatan)

## Endpoint District
- GET /api/districts — daftar kecamatan, paginasi 10, urut code
- GET /api/cities/{city}/districts — kecamatan di satu kota
- GET /api/districts/{district} — detail kecamatan beserta city
- POST /api/districts — tambah kecamatan (201 / 422)
- PUT /api/districts/{district} — ubah lengkap (200 / 422)
- PATCH /api/districts/{district} — ubah sebagian (200 / 422)
- DELETE /api/districts/{district} — soft delete (204)

Menghapus provinsi yang masih punya kota ditolak 409 "Province still has cities."
Semua request memakai header Accept: application/json.