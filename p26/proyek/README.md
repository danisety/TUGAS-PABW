# API Materi: Proyek Ayam Sayur (P26)

Endpoint JSON untuk tabel `materi` (database `belajar_anak`), dibuat dengan PHP + PDO.

## Autentikasi dan peran
Semua permintaan wajib memakai header `Authorization: Bearer <token>`.

| Token | Peran | Boleh |
|---|---|---|
| `API_TOKEN_ADMIN` | admin | GET, POST, PUT, DELETE |
| `API_TOKEN_BACA` | baca | GET saja |

## Endpoint
Alamat dasar: `http://localhost/p26_proyek/api/materi.php`

| Metode | Alamat | Fungsi | Sukses |
|---|---|---|---|
| GET | `materi.php` | Daftar semua materi (id_materi, judul, kategori, urutan) | 200 |
| GET | `materi.php?id=4` | Satu materi lengkap (dengan isi dan gambar) | 200 |
| POST | `materi.php` | Tambah materi (body JSON) | 201 |
| PUT | `materi.php?id=4` | Ganti seluruh isian materi (body JSON) | 200 |
| DELETE | `materi.php?id=4` | Hapus materi | 200 |

## Contoh
**POST** `materi.php` dengan header `Content-Type: application/json`:
```json
{"judul": "Warna Dasar", "kategori": "kata", "isi": "merah, biru, kuning", "gambar": "warna.png", "urutan": 7}
```
Respons `201 Created` (header `Location: materi.php?id=7`):
```json
{"data": {"id_materi": 7, "judul": "Warna Dasar", "kategori": "kata", "isi": "merah, biru, kuning", "gambar": "warna.png", "urutan": 7}}
```
**GET** `materi.php?id=9999` → `404`:
```json
{"error": "Data tidak ditemukan"}
```
**POST** data salah → `422`:
```json
{"error": "Validasi gagal", "rinci": {"judul": "Judul wajib diisi", "kategori": "Pilih salah satu kategori yang tersedia"}}
```

## Aturan validasi
| Kolom | Aturan |
|---|---|
| `judul` | wajib, maksimal 100 karakter |
| `kategori` | wajib, salah satu: `huruf`, `suku kata`, `kata`, `angka`, `berhitung` |
| `isi` | wajib, maksimal 5000 karakter |
| `gambar` | boleh kosong (menjadi `null`); bila diisi hanya huruf, angka, titik, garis bawah, strip |
| `urutan` | boleh tidak dikirim (bawaan 1); bilangan bulat 1 sampai 9999 |

PUT mengganti seluruh isian, jadi `judul`, `kategori`, dan `isi` wajib dikirim.

## Kode status
| Kode | Artinya |
|---|---|
| 200 | Berhasil (GET, PUT, DELETE) |
| 201 | Berhasil membuat data (POST) |
| 400 | id bukan angka, id tidak diisi pada PUT/DELETE, atau JSON rusak |
| 401 | Token tidak ada atau tidak valid |
| 403 | Token baca dipakai untuk POST/PUT/DELETE |
| 404 | Data dengan id itu tidak ada |
| 405 | Metode tidak didukung (mis. PATCH) |
| 409 | DELETE ditolak: materi masih dipakai soal atau percobaan kuis |
| 415 | Content-Type bukan `application/json` |
| 422 | JSON benar, tetapi isinya gagal validasi |
| 500 | Galat di server (mis. database mati) |

## Bantuan AI
- Alat: Claude (asisten AI, Anthropic).
- Dibantu untuk: contoh struktur kode API dan penjelasan
- Yang saya kerjakan sendiri: mencoba menulis kode, menjalankan, menguji dengan Thunder Client, memahami kode dan alur kerjanya
