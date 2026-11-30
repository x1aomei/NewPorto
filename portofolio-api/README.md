# Portofolio API

REST API portofolio menggunakan Laravel 13 dan PHP 8.3+. Frontend Nuxt berada di folder `../portofolio-web`.

## Status modul

Backend untuk **Day 4–10** sudah diimplementasikan: schema enam tabel, model, seeder awal, endpoint publik, validasi pesan, rate limit, dan CORS.

**Lanjutkan manual dari Day 31** dengan mengganti data contoh. Isi pengalaman dan pencapaian yang nyata, verifikasi tingkat skill, dan tambahkan tautan/media yang memang boleh dipublikasikan. Untuk langkah lintas proyek yang belum selesai, lihat bagian manual di README frontend.

## Menjalankan API

```bash
composer install
cp .env.example .env
php artisan key:generate
```

`.env.example` menggunakan MySQL dengan database `portofolio`. Pastikan server MySQL berjalan dan database tersebut sudah dibuat, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env` privat. Jangan commit `.env` atau kredensial database.

Migrasikan schema dan masukkan data awal:

```bash
php artisan migrate --seed
php artisan serve
```

Jalankan API di `http://127.0.0.1:8000`. Atur `FRONTEND_URL` sesuai origin frontend (default `http://localhost:3000`). Setelah mengubah data secara manual, bersihkan cache dengan `php artisan cache:clear`.

Data profil awal dan level skill di seeder masih contoh. Perbarui `database/seeders/ProfileSeeder.php` dan `database/seeders/PortfolioContentSeeder.php`, lalu jalankan `php artisan db:seed` untuk menerapkannya. Seeder menggunakan `updateOrCreate`, jadi menjalankannya kembali akan menimpa nilai data contoh tersebut.

## Endpoint

| Method | Path | Keterangan |
|---|---|---|
| `GET` | `/api/profile` | Profil utama |
| `GET` | `/api/skills` | Daftar keahlian |
| `GET` | `/api/projects` | Daftar proyek |
| `GET` | `/api/projects/{slug}` | Detail proyek |
| `GET` | `/api/experiences` | Pengalaman |
| `GET` | `/api/certificates` | Sertifikat dan pencapaian |
| `POST` | `/api/messages` | Kirim pesan; maksimal 5 permintaan per menit |

Respons endpoint baca menggunakan bentuk Laravel Resource (`data`). Form pesan menerima `name`, `email`, `subject` (opsional), dan `body`; validasi gagal menghasilkan `422`.

Pesan kontak disimpan ke database dan dikirim ke alamat dalam `CONTACT_RECIPIENTS`, dipisahkan koma. Atur penerima di `.env` server, lalu konfigurasikan `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, dan `MAIL_FROM_ADDRESS` dengan layanan SMTP yang valid. Mailer `log` hanya mencatat email di log Laravel dan tidak mengirimkannya ke inbox.

## Verifikasi

```bash
php artisan route:list --path=api
php artisan test
```

Uji otomatis menggunakan SQLite in-memory, sehingga ekstensi PHP `pdo_sqlite` perlu aktif.

## Git dan deployment

Folder ini disiapkan sebagai repositori Git lokal. Belum ada remote GitHub atau deployment; tambahkan remote milikmu setelah membuat repositori di GitHub. Jangan commit `.env` atau kredensial produksi.
