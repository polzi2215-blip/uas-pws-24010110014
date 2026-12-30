# Bank Sampah Digital

## Sistem Informasi Pengelolaan Bank Sampah Digital Berbasis REST API Menggunakan Laravel 13

### Deskripsi Proyek

Bank Sampah Digital merupakan aplikasi berbasis REST API yang dikembangkan menggunakan Laravel 13 untuk membantu pengelolaan data nasabah, jenis sampah, transaksi setoran, dan penarikan saldo pada bank sampah.

### Teknologi yang Digunakan

- Laravel 13
- PHP 8.5
- MySQL
- Laravel Sanctum
- Postman
- Git dan GitHub

### Fitur dan Pembagian Tugas

| Anggota | Resource |
|---|---|
| Ketua | Nasabah |
| Ketua | Jenis Sampah |
| Anggota 2 | Setoran |
| Anggota 2 | Detail Setoran |
| Anggota 3 | Penarikan |
| Anggota 3 | Saldo |

### API Endpoint

#### Nasabah

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /api/nasabah | Menampilkan data nasabah |
| POST | /api/nasabah | Menambahkan nasabah |
| GET | /api/nasabah/{id} | Detail nasabah |
| PUT | /api/nasabah/{id} | Mengubah nasabah |
| DELETE | /api/nasabah/{id} | Menghapus nasabah |

#### Jenis Sampah

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /api/jenis-sampah | Menampilkan jenis sampah |
| POST | /api/jenis-sampah | Menambahkan jenis sampah |
| GET | /api/jenis-sampah/{id} | Detail jenis sampah |
| PUT | /api/jenis-sampah/{id} | Mengubah jenis sampah |
| DELETE | /api/jenis-sampah/{id} | Menghapus jenis sampah |

### Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/polzi2215-blip/uas-pws-24010110014.git