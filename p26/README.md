# REST API dan JSON — Worksheet P26 (PABW SIF302)

**Nama:** Zahra Maziluna Putri Aditia  
**NIM:** 25523246  
**Kelas:** B  
**Proyek Kelompok:** Kelompok 6 (Fokus IMO) — Sistem Rekomendasi Destinasi Wisata Kota Yogyakarta  

> Catatan keamanan: Folder ini hanya untuk lingkungan pengembangan `localhost`. Berkas `.env` **tidak** diunggah ke Git maupun Google Classroom.

## 1. Persiapan Lokal (XAMPP)

1. Nyalakan **Apache** dan **MySQL** di XAMPP.
2. Pastikan database `kampus` dari P25 sudah tersedia (impor `../p25/kampus.sql` dan opsional `seed_mahasiswa_p26.sql` melalui phpMyAdmin).
3. Salin `.env.example` menjadi `.env`, lalu isi kredensial database serta token acak untuk `API_TOKEN_ADMIN` dan `API_TOKEN_BACA`.
4. Buka `http://localhost/p26/index.html`, tempel token pada kolom **Bearer Token**, lalu klik **Muat Data**.

## 2. Autentikasi & Peran

Header wajib pada `api/mahasiswa.php` dan `api/kategori-wisata.php`:

```http
Authorization: Bearer <token>
```

| Token (`.env`) | Peran | Hak Akses |
| :--- | :--- | :--- |
| `API_TOKEN_ADMIN` | `admin` | `GET`, `POST`, `PUT`, `DELETE` |
| `API_TOKEN_BACA` | `baca` | `GET` saja (`POST`/`PUT`/`DELETE` → `403`) |

## 3. Dokumentasi Endpoint Proyek Tim: `kategori-wisata`

- **Base URL:** `http://localhost/p26/api/kategori-wisata.php`
- **Tabel Basis Data:** `kategori_wisata` (database `kampus`)
- **Format Respons:** `application/json; charset=utf-8`

| Metode | URL | Peran Minimal | Status Sukses |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/kategori-wisata.php` | `baca` | `200 OK` |
| `GET` | `/api/kategori-wisata.php?id=1` | `baca` | `200 OK` |
| `POST` | `/api/kategori-wisata.php` | `admin` | `201 Created` |
| `PUT` | `/api/kategori-wisata.php?id=1` | `admin` | `200 OK` |
| `DELETE` | `/api/kategori-wisata.php?id=1` | `admin` | `200 OK` |

**Contoh Request `POST`:**
```json
{
  "nama_kategori": "Wisata Malam",
  "deskripsi": "Destinasi wisata kuliner, lampu kota, dan aktivitas malam di Yogyakarta"
}
```

**Validasi:** `nama_kategori` wajib diisi (maks. 100 karakter, unik → duplikat `409`); `deskripsi` opsional (maks. 500 karakter).  
**Kode Status:** `200`, `201`, `400`, `401`, `403`, `404`, `405`, `409`, `422`, `500`.

## 4. Penggunaan Bantuan AI

Pengerjaan kode awal, dokumentasi `README.md`, dan draf jawaban worksheet P26 dibantu menggunakan **Google Gemini**, kemudian diverifikasi dan diuji langsung di server lokal XAMPP.
