# Tugas Pemrograman Web Service

- Nama: Lalu danoval anshori
- NIM: 24010110087

## Perhitungan Nomor Provinsi

Nomor provinsi = (dua digit terakhir NIM mod 38) + 1

Dua digit terakhir NIM = 87
87 mod 38 = 11
11 + 1 = 12, yaitu Jawa Barat

## Endpoint City

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/cities | Daftar kota |
| GET | /api/provinces/{province}/cities | Daftar kota di satu provinsi |
| GET | /api/cities/{city} | Detail kota |
| POST | /api/cities | Tambah kota |
| PUT/PATCH | /api/cities/{city} | Ubah kota |
| DELETE | /api/cities/{city} | Hapus kota |
| POST | /api/cities/{id}/restore | Pulihkan kota (admin) |

## Endpoint District

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/districts | Daftar kecamatan |
| GET | /api/cities/{city}/districts | Daftar kecamatan di satu kota |
| GET | /api/districts/{district} | Detail kecamatan |
| POST | /api/districts | Tambah kecamatan |
| PUT/PATCH | /api/districts/{district} | Ubah kecamatan |
| DELETE | /api/districts/{district} | Hapus kecamatan |
| POST | /api/districts/{id}/restore | Pulihkan kecamatan (admin) |

## Tugas 3: JWT dan Hak Akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | Boleh |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | Boleh | Boleh |
| POST restore city dan district | 401 | 403 | 403 | Boleh |

### Format respons restore (sesuai spesifikasi soal)

Berhasil (200):

```json
{ "data": { "id": 6, "province_id": 1, "code": "99.99", "name": "Kota Uji" } }
```

Ditolak (409):

```json
{ "message": "Province is deleted." }
```