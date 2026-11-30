# Dokumentasi API - Perpustakaan Digital Kampus

Dokumentasi seluruh endpoint REST API pada project `app-perpustakaan` (Pertemuan 9).

- **Base URL:** `http://127.0.0.1:8000/api`
- **Header wajib:** `Accept: application/json`
- **Header untuk POST/PUT:** `Content-Type: application/json`
- **Autentikasi:** tidak ada (seluruh endpoint sengaja dibuat publik pada pertemuan ini)
- **Pagination:** endpoint list menampilkan 10 data per halaman, halaman dipilih lewat `?page=` 

----

## Ringkasan Endpoint

| No | Method | URL | Body (jika ada) | Status Sukses | Status Gagal |
|----|--------|-----|-----------------|---------------|--------------|
| 1 | GET | `/api/books` | - (query opsional: `judul`, `category_id`, `page`) | 200 | - |
| 2 | GET | `/api/books/{id}` | - | 200 | 404 |
| 3 | POST | `/api/books` | `judul`, `penulis`, `penerbit`, `tahun_terbit`, `isbn`, `stok`, `category_id` | 201 | 422 |
| 4 | PUT | `/api/books/{id}` | sama seperti POST `/api/books` | 200 | 404, 422 |
| 5 | DELETE | `/api/books/{id}` | - | 200 | 404 |
| 6 | GET | `/api/members` | - (query opsional: `page`) | 200 | - |
| 7 | GET | `/api/members/{id}` | - | 200 | 404 |
| 8 | GET | `/api/loans` | - (query opsional: `page`) | 200 | - |
| 9 | POST | `/api/loans` | `member_id`, `user_id`, `tanggal_pinjam`, `tanggal_kembali`, `book_ids[]` | 201 | 422 |
| 10 | PUT | `/api/loans/{id}/kembalikan` | - | 200 | 404 |
| 11 | GET | `/api/stats` | - | 200 | - |

### Arti Status Code

| Kode | Arti |
|------|------|
| 200 | OK - request berhasil |
| 201 | Created - data baru berhasil dibuat |
| 404 | Not Found - data dengan id tersebut tidak ada |
| 422 | Unprocessable Entity - data yang dikirim gagal validasi |

----

## 1. GET /api/books

Menampilkan daftar buku (10 per halaman) beserta kategorinya.

**Query string (opsional):**

| Parameter | Keterangan |
|-----------|------------|
| `judul` | Pencarian sebagian judul (LIKE), contoh `?judul=laskar` |
| `category_id` | Filter kategori, contoh `?category_id=2` |
| `page` | Nomor halaman |

**Response 200:**

```json 
{
    "data": [
        {
            "id": 1,
            "judul": "Saman",
            "penulis": "Gaduh Pangestu M.Pd",
            "penerbit": "Informatika Bandung",
            "tahun_terbit": "1999",
            "isbn": "9781443557375",
            "stok": 6,
            "sampul": null,
            "category": {
                "id": 1,
                "nama_kategori": "Novel"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 2,
            "judul": "Nusantaranger",
            "penulis": "Arsipatra Mahendra S.Farm",
            "penerbit": "Gramedia Pustaka Utama",
            "tahun_terbit": "1992",
            "isbn": "9793445507548",
            "stok": 10,
            "sampul": null,
            "category": {
                "id": 2,
                "nama_kategori": "Komik"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 3,
            "judul": "Wonder Wayang",
            "penulis": "Wirda Agustina",
            "penerbit": "Gramedia Pustaka Utama",
            "tahun_terbit": "2004",
            "isbn": "9796897777019",
            "stok": 2,
            "sampul": null,
            "category": {
                "id": 2,
                "nama_kategori": "Komik"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 4,
            "judul": "Wonder Wayang",
            "penulis": "Najwa Belinda Mandasari S.Kom",
            "penerbit": "Kompas Media Nusantara",
            "tahun_terbit": "1997",
            "isbn": "9799330505644",
            "stok": 6,
            "sampul": null,
            "category": {
                "id": 2,
                "nama_kategori": "Komik"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 5,
            "judul": "Algoritma dan Struktur Data",
            "penulis": "Ghaliyati Jelita Wulandari",
            "penerbit": "Bentang Pustaka",
            "tahun_terbit": "2017",
            "isbn": "9780372707264",
            "stok": 10,
            "sampul": null,
            "category": {
                "id": 4,
                "nama_kategori": "Teknologi"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 6,
            "judul": "Dasar Pemrograman dengan PHP",
            "penulis": "Karman Niyaga Mustofa",
            "penerbit": "Erlangga",
            "tahun_terbit": "2007",
            "isbn": "9793167901198",
            "stok": 6,
            "sampul": null,
            "category": {
                "id": 4,
                "nama_kategori": "Teknologi"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 7,
            "judul": "Si Juki: Kuliah Kerja Nyata",
            "penulis": "Fathonah Prastuti",
            "penerbit": "Bentang Pustaka",
            "tahun_terbit": "1992",
            "isbn": "9795382891117",
            "stok": 8,
            "sampul": null,
            "category": {
                "id": 2,
                "nama_kategori": "Komik"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 8,
            "judul": "Jaringan Komputer Modern",
            "penulis": "Hasna Purwanti S.Sos",
            "penerbit": "Mizan",
            "tahun_terbit": "1993",
            "isbn": "9798173156044",
            "stok": 10,
            "sampul": null,
            "category": {
                "id": 4,
                "nama_kategori": "Teknologi"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 9,
            "judul": "Nusantaranger",
            "penulis": "Prabawa Prasetyo",
            "penerbit": "Balai Pustaka",
            "tahun_terbit": "1993",
            "isbn": "9784756112835",
            "stok": 6,
            "sampul": null,
            "category": {
                "id": 2,
                "nama_kategori": "Komik"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 10,
            "judul": "Negeri 5 Menara",
            "penulis": "Samsul Budi Nugroho",
            "penerbit": "Balai Pustaka",
            "tahun_terbit": "2010",
            "isbn": "9789855965511",
            "stok": 6,
            "sampul": null,
            "category": {
                "id": 1,
                "nama_kategori": "Novel"
            },
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/books?page=1",
        "last": "http://127.0.0.1:8000/api/books?page=2",
        "prev": null,
        "next": "http://127.0.0.1:8000/api/books?page=2"
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 2,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/books?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": "http://127.0.0.1:8000/api/books?page=2",
                "label": "2",
                "page": 2,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/books?page=2",
                "label": "Next &raquo;",
                "page": 2,
                "active": false
            }
        ],
        "path": "http://127.0.0.1:8000/api/books",
        "per_page": 10,
        "to": 10,
        "total": 20
    }
}
```

----

## 2. GET /api/books/{id}

Menampilkan satu buku berdasarkan id.

**Contoh:** `GET /api/books/1`

**Response 200:**

```json
{
    "data": {
        "id": 1,
        "judul": "Saman",
        "penulis": "Gaduh Pangestu M.Pd",
        "penerbit": "Informatika Bandung",
        "tahun_terbit": "1999",
        "isbn": "9781443557375",
        "stok": 6,
        "sampul": null,
        "category": {
            "id": 1,
            "nama_kategori": "Novel"
        },
        "created_at": "2026-11-30T13:14:11.000000Z",
        "updated_at": "2026-11-30T13:14:11.000000Z"
    }
}
```

**Response 404:**

```json
{
  "message": "No query results for model [App\\Models\\Book] 999", ...
}
```

----

## 3. POST /api/books

Membuat buku baru. Validasi memakai `StoreBookRequest`.

**Body JSON:**

```json
{
    "judul": "Pengantar Laravel",
    "penulis": "Budi Santoso",
    "penerbit": "Andi Publisher",
    "tahun_terbit": 2024,
    "isbn": "9786020000001",
    "stok": 5,
    "category_id": 4
}
```

**Response 201 (Created):**

```json
{
    "data": {
        "id": 21,
        "judul": "Pengantar Laravel",
        "penulis": "Budi Santoso",
        "penerbit": "Andi Publisher",
        "tahun_terbit": 2024,
        "isbn": "9786020000001",
        "stok": 5,
        "sampul": null,
        "category": {
            "id": 4,
            "nama_kategori": "Teknologi"
        },
        "created_at": "2026-11-30T13:56:31.000000Z",
        "updated_at": "2026-11-30T13:56:31.000000Z"
    }
}
```

**Response 422:**

```json
{
    "message": "Judul Buku Wajib Diisi! (and 5 more errors)",
    "errors": {
        "judul": [
            "Judul Buku Wajib Diisi!"
        ],
        "penulis": [
            "The penulis field is required."
        ],
        "penerbit": [
            "Penerbit Wajib Diisi!"
        ],
        "tahun_terbit": [
            "Tahun Terbit Wajib Diisi!"
        ],
        "stok": [
            "Stok Wajib Diisi!"
        ],
        "category_id": [
            "Kategori ID Wajib Diisi!"
        ]
    }
}
```

----

## 4. PUT /api/books/{id}

Memperbarui data buku. Seluruh field wajib dikirim ulang (kecuali `isbn` yang boleh kosong).

**Contoh:** `PUT /api/books/21`

**Body (JSON):**

```json
{
    "judul": "Pengantar Laravel 12",
    "penulis": "Budi Santoso",
    "penerbit": "Andi Publisher",
    "tahun_terbit": 2025,
    "isbn": "9786020000001",
    "stok": 8,
    "category_id": 4
}
```

**Response 200 (OK):**

```json
{
    "data": {
        "id": 21,
        "judul": "Pengantar Laravel",
        "penulis": "Budi Santoso",
        "penerbit": "Andi Publisher",
        "tahun_terbit": 2024,
        "isbn": "9786020000001",
        "stok": 10,
        "sampul": null,
        "category": {
            "id": 4,
            "nama_kategori": "Teknologi"
        },
        "created_at": "2026-11-30T13:56:31.000000Z",
        "updated_at": "2026-11-30T13:59:27.000000Z"
    }
}
```

***Response 404 (id tidak ada):**

```json
{
  "message": "No query results for model [App\\Models\\Book] 99" ...
}
```

----

## 5. DELETE /api/books/{id}

Menghapus buku berdasarkan id.

**Contoh:** `DELETE /api/books/21`

**Response 200:**

```json
{
  "message": "Buku berhasil dihapus."
}
```

***Response 404 (id tidak ada):**

```json
{
  "message": "No query results for model [App\\Models\\Book] 99" ...
}
```

----

## 6. GET /api/members

Menampilkan daftar anggota (10 per halaman).

**Response 200:**

```json
{
    "data": [
        {
            "id": 1,
            "nama": "Farhunnisa Dabukke",
            "nim": "6801457372",
            "email": "farhunnisa.dabukke245@pens.ac.id",
            "nomor_telepon": "082817532429",
            "alamat": "Ki. Banceng Pondok No. 482, Binjai 42324, Jatim",
            "status": "aktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 2,
            "nama": "Latif Hardiansyah",
            "nim": "0999401379",
            "email": "latif.hardiansyah839@pens.ac.id",
            "nomor_telepon": "087328617587",
            "alamat": "Jln. Kyai Mojo No. 569, Administrasi Jakarta Barat 57771, Jateng",
            "status": "aktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 3,
            "nama": "Gandi Damanik",
            "nim": "0763012791",
            "email": "gandi.damanik177@pens.ac.id",
            "nomor_telepon": "089894000498",
            "alamat": "Ki. Sutan Syahrir No. 643, Administrasi Jakarta Pusat 89307, Kaltara",
            "status": "aktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 4,
            "nama": "Paramita Halimah",
            "nim": "0093556316",
            "email": "paramita.halimah146@pens.ac.id",
            "nomor_telepon": "088748997509",
            "alamat": "Jr. Bambu No. 147, Sorong 36570, Bengkulu",
            "status": "nonaktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 5,
            "nama": "Yulia Wastuti",
            "nim": "1986663868",
            "email": "yulia.wastuti864@pens.ac.id",
            "nomor_telepon": "085779509302",
            "alamat": "Gg. Yos Sudarso No. 701, Administrasi Jakarta Selatan 33829, Bali",
            "status": "aktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 6,
            "nama": "Kuncara Suryono",
            "nim": "0616503748",
            "email": "kuncara.suryono024@pens.ac.id",
            "nomor_telepon": "089064557469",
            "alamat": "Psr. Dahlia No. 225, Banjar 54471, Kalsel",
            "status": "aktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 7,
            "nama": "Hasna Prasetya",
            "nim": "5879152692",
            "email": "hasna.prasetya618@pens.ac.id",
            "nomor_telepon": "085115270128",
            "alamat": "Jln. Bahagia  No. 74, Palopo 84326, Sultra",
            "status": "aktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 8,
            "nama": "Raditya Latupono",
            "nim": "7861674349",
            "email": "raditya.latupono746@pens.ac.id",
            "nomor_telepon": "080345568062",
            "alamat": "Gg. Ekonomi No. 87, Bekasi 78353, Kepri",
            "status": "aktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 9,
            "nama": "Maida Halim",
            "nim": "7573567555",
            "email": "maida.halim397@pens.ac.id",
            "nomor_telepon": "089318379399",
            "alamat": "Ki. Kartini No. 279, Cirebon 24513, Bali",
            "status": "aktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        },
        {
            "id": 10,
            "nama": "Queen Yulianti",
            "nim": "4148874515",
            "email": "queen.yulianti340@pens.ac.id",
            "nomor_telepon": "088809817980",
            "alamat": "Ki. Bahagia  No. 371, Subulussalam 48132, Kalteng",
            "status": "aktif",
            "created_at": "2026-11-30T13:14:11.000000Z",
            "updated_at": "2026-11-30T13:14:11.000000Z"
        }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/members?page=1",
        "last": "http://127.0.0.1:8000/api/members?page=2",
        "prev": null,
        "next": "http://127.0.0.1:8000/api/members?page=2"
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 2,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/members?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": "http://127.0.0.1:8000/api/members?page=2",
                "label": "2",
                "page": 2,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/members?page=2",
                "label": "Next &raquo;",
                "page": 2,
                "active": false
            }
        ],
        "path": "http://127.0.0.1:8000/api/members",
        "per_page": 10,
        "to": 10,
        "total": 15
    }
}
```

----

## 7. GET /api/members/{id}

Menampilkan satu anggota berdasarkan id.

**Contoh:** `GET /api/members/1`

**Response 200:**

```json
{
    "data": {
        "id": 1,
        "nama": "Farhunnisa Dabukke",
        "nim": "6801457372",
        "email": "farhunnisa.dabukke245@pens.ac.id",
        "nomor_telepon": "082817532429",
        "alamat": "Ki. Banceng Pondok No. 482, Binjai 42324, Jatim",
        "status": "aktif",
        "created_at": "2026-11-30T13:14:11.000000Z",
        "updated_at": "2026-11-30T13:14:11.000000Z"
    }
}
```

**Response 404:**

```json
{
  "message": "No query results for model [App\\Models\\Member] 100" ...
}
```

----

## 8. GET /api/loans

Menampilkan daftar transaksi peminjaman (10 per halaman) lengkap dengan anggota, petugas, dan daftar buku.

**Response 200:**

```json
{
    "data": [
        {
            "id": 1,
            "member": {
                "id": 13,
                "nama": "Kartika Megantara"
            },
            "petugas": {
                "id": 2,
                "name": "Admin Perpustakaan"
            },
            "tanggal_pinjam": "2026-11-09",
            "tanggal_kembali": "2026-11-16",
            "tanggal_dikembalikan": null,
            "status": "dipinjam",
            "books": [
                {
                    "id": 13,
                    "judul": "Keamanan Siber Praktis"
                },
                {
                    "id": 12,
                    "judul": "Sejarah Indonesia Modern"
                }
            ]
        },
        {
            "id": 2,
            "member": {
                "id": 15,
                "nama": "Leo Hassanah"
            },
            "petugas": {
                "id": 4,
                "name": "Rusdi"
            },
            "tanggal_pinjam": "2026-11-02",
            "tanggal_kembali": "2026-11-09",
            "tanggal_dikembalikan": "2026-11-09",
            "status": "dikembalikan",
            "books": [
                {
                    "id": 20,
                    "judul": "Si Juki: Kuliah Kerja Nyata"
                },
                {
                    "id": 18,
                    "judul": "Ekologi dan Lingkungan Hidup"
                },
                {
                    "id": 16,
                    "judul": "Proklamasi dan Perjuangan Bangsa"
                }
            ]
        },
        {
            "id": 3,
            "member": {
                "id": 3,
                "nama": "Gandi Damanik"
            },
            "petugas": {
                "id": 1,
                "name": "Test User"
            },
            "tanggal_pinjam": "2026-11-13",
            "tanggal_kembali": "2026-11-20",
            "tanggal_dikembalikan": null,
            "status": "dipinjam",
            "books": [
                {
                    "id": 10,
                    "judul": "Negeri 5 Menara"
                },
                {
                    "id": 2,
                    "judul": "Nusantaranger"
                }
            ]
        },
        {
            "id": 4,
            "member": {
                "id": 9,
                "nama": "Maida Halim"
            },
            "petugas": {
                "id": 1,
                "name": "Test User"
            },
            "tanggal_pinjam": "2026-11-19",
            "tanggal_kembali": "2026-11-26",
            "tanggal_dikembalikan": null,
            "status": "terlambat",
            "books": [
                {
                    "id": 19,
                    "judul": "Wonder Wayang"
                },
                {
                    "id": 20,
                    "judul": "Si Juki: Kuliah Kerja Nyata"
                },
                {
                    "id": 18,
                    "judul": "Ekologi dan Lingkungan Hidup"
                }
            ]
        },
        {
            "id": 5,
            "member": {
                "id": 13,
                "nama": "Kartika Megantara"
            },
            "petugas": {
                "id": 1,
                "name": "Test User"
            },
            "tanggal_pinjam": "2026-11-21",
            "tanggal_kembali": "2026-11-28",
            "tanggal_dikembalikan": "2026-11-28",
            "status": "dikembalikan",
            "books": [
                {
                    "id": 7,
                    "judul": "Si Juki: Kuliah Kerja Nyata"
                }
            ]
        },
        {
            "id": 6,
            "member": {
                "id": 15,
                "nama": "Leo Hassanah"
            },
            "petugas": {
                "id": 4,
                "name": "Rusdi"
            },
            "tanggal_pinjam": "2026-11-13",
            "tanggal_kembali": "2026-11-20",
            "tanggal_dikembalikan": "2026-11-20",
            "status": "dikembalikan",
            "books": [
                {
                    "id": 19,
                    "judul": "Wonder Wayang"
                },
                {
                    "id": 20,
                    "judul": "Si Juki: Kuliah Kerja Nyata"
                }
            ]
        },
        {
            "id": 7,
            "member": {
                "id": 8,
                "nama": "Raditya Latupono"
            },
            "petugas": {
                "id": 4,
                "name": "Rusdi"
            },
            "tanggal_pinjam": "2026-11-07",
            "tanggal_kembali": "2026-11-14",
            "tanggal_dikembalikan": "2026-11-12",
            "status": "dikembalikan",
            "books": [
                {
                    "id": 10,
                    "judul": "Negeri 5 Menara"
                }
            ]
        },
        {
            "id": 8,
            "member": {
                "id": 1,
                "nama": "Farhunnisa Dabukke"
            },
            "petugas": {
                "id": 4,
                "name": "Rusdi"
            },
            "tanggal_pinjam": "2026-11-21",
            "tanggal_kembali": "2026-11-28",
            "tanggal_dikembalikan": "2026-11-28",
            "status": "dikembalikan",
            "books": [
                {
                    "id": 2,
                    "judul": "Nusantaranger"
                },
                {
                    "id": 5,
                    "judul": "Algoritma dan Struktur Data"
                },
                {
                    "id": 8,
                    "judul": "Jaringan Komputer Modern"
                }
            ]
        },
        {
            "id": 9,
            "member": {
                "id": 2,
                "nama": "Latif Hardiansyah"
            },
            "petugas": {
                "id": 3,
                "name": "Ambatukam"
            },
            "tanggal_pinjam": "2026-11-02",
            "tanggal_kembali": "2026-11-09",
            "tanggal_dikembalikan": "2026-11-07",
            "status": "dikembalikan",
            "books": [
                {
                    "id": 19,
                    "judul": "Wonder Wayang"
                }
            ]
        },
        {
            "id": 10,
            "member": {
                "id": 1,
                "nama": "Farhunnisa Dabukke"
            },
            "petugas": {
                "id": 2,
                "name": "Admin Perpustakaan"
            },
            "tanggal_pinjam": "2026-11-13",
            "tanggal_kembali": "2026-11-20",
            "tanggal_dikembalikan": "2026-11-18",
            "status": "dikembalikan",
            "books": [
                {
                    "id": 8,
                    "judul": "Jaringan Komputer Modern"
                },
                {
                    "id": 11,
                    "judul": "Jalur Sutra dan Nusantara"
                }
            ]
        }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/loans?page=1",
        "last": "http://127.0.0.1:8000/api/loans?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/loans?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "page": null,
                "active": false
            }
        ],
        "path": "http://127.0.0.1:8000/api/loans",
        "per_page": 10,
        "to": 10,
        "total": 10
    }
}
```

----

## 9. POST api/loans

Membuat transaksi peminjaman baru. Satu transaksi bisa mencakup banyak buku lewat `book_ids[]`. `user_id` (petugas) wajib dikirim karena API tidak memakai session login.

**Body (JSON):**

```json
{
    "member_id": 1,
    "user_id": 1,
    "tanggal_pinjam": "2026-10-29",
    "tanggal_kembali": "2026-11-05",
    "book_ids": [1, 2]
}
```

**Response 201:**

```json
{
    "data": {
        "id": 11,
        "member": {
            "id": 1,
            "nama": "Farhunnisa Dabukke"
        },
        "petugas": {
            "id": 1,
            "name": "Test User"
        },
        "tanggal_pinjam": "2026-10-29",
        "tanggal_kembali": "2026-11-05",
        "tanggal_dikembalikan": null,
        "status": "dipinjam",
        "books": [
            {
                "id": 1,
                "judul": "Saman"
            },
            {
                "id": 2,
                "judul": "Nusantaranger"
            }
        ]
    }
}
```

**Response 422** (body kosong `{}`):

```json
{
    "message": "Anggota wajib dipilih. (and 4 more errors)",
    "errors": {
        "member_id": [
            "Anggota wajib dipilih."
        ],
        "user_id": [
            "Petugas (user_id) wajib diisi."
        ],
        "tanggal_pinjam": [
            "Tanggal pinjam wajib diisi."
        ],
        "tanggal_kembali": [
            "Tanggal kembali wajib diisi."
        ],
        "book_ids": [
            "Pilih minimal satu buku."
        ]
    }
}
```

----

## 10. PUT /api/loans/{id}/kembalikan

Menandai peminjaman sebagai sudah dikembalikan. `status` menjadi `dikembalikan` dan `tanggal_dikembalikan` terisi tanggal hari ini. Tidak membutuhkan body.

**Contoh:** `PUT /api/loans/1/kembalikan`

**Response 200:**

```json
{
    "data": {
        "id": 1,
        "member": {
            "id": 13,
            "nama": "Kartika Megantara"
        },
        "petugas": {
            "id": 2,
            "name": "Admin Perpustakaan"
        },
        "tanggal_pinjam": "2026-11-09",
        "tanggal_kembali": "2026-11-16",
        "tanggal_dikembalikan": "2026-11-30",
        "status": "dikembalikan",
        "books": [
            {
                "id": 13,
                "judul": "Keamanan Siber Praktis"
            },
            {
                "id": 12,
                "judul": "Sejarah Indonesia Modern"
            }
        ]
    }
}
```

**Response 404:**

```json
{
  "message": "No query results for model [App\\Models\\Loan] 100" ...
}
```

----

## 11. GET /api/stats

Menampilkan ringkasan statistik perpustakaan. Endpoint ini dikonsumsi oleh halaman Dashboard (Pertemuan 10).

**Response 200:**

```json
{
    "total_buku": 20,
    "total_anggota": 15,
    "peminjaman_aktif": 2
}
```
