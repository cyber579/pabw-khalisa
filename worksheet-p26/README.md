## API MOOD — Mindora

Endpoint ini digunakan untuk mengambil dan menambahkan data mood pada aplikasi Mindora.

**Base URL:** `http://localhost/p26/api/mood.php`

### 1. GET — Mengambil seluruh data mood

- **Method:** GET
- **Endpoint:** `/api/mood.php`
- **Authorization:** Bearer Token (`API_TOKEN_BACA` atau `API_TOKEN_ADMIN`)
- **Response:** `200 OK`

### 2. GET — Mengambil mood berdasarkan ID

- **Method:** GET
- **Endpoint:** `/api/mood.php?id=1`
- **Authorization:** Bearer Token
- **Response:** `200 OK` jika ditemukan, `404 Not Found` jika tidak ditemukan.

### 3. POST — Menambahkan data mood

- **Method:** POST
- **Endpoint:** `/api/mood.php`
- **Authorization:** Bearer Token (`API_TOKEN_ADMIN`)
- **Content-Type:** `application/json`
- **Response:** `201 Created`

Contoh request body:

```json
{
  "mood_name": "Happy",
  "mood_emoji": "😄",
  "description": "Perasaan senang dan bersemangat."
}
```

### Validasi Data

| Field | Ketentuan |
|---|---|
| mood_name | Wajib diisi, maksimal 50 karakter |
| mood_emoji | Wajib diisi, maksimal 20 karakter |
| description | Opsional |

### Kode Status HTTP

| Status | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil ditambahkan |
| 400 | ID atau JSON tidak valid |
| 401 | Token tidak ada atau tidak valid |
| 403 | Akses ditolak |
| 404 | Data mood tidak ditemukan |
| 422 | Validasi data gagal |
| 405 | Method tidak diizinkan |
| 500 | Kesalahan server |
