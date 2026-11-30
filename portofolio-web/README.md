# My Digital Portfolio

Portofolio pribadi berbasis Nuxt 4, Vue 3, dan Tailwind CSS v4. Data portofolio dibaca dari API Laravel di folder `../portofolio-api`.

## Status modul 40 hari

Fondasi proyek (Day 1–3) sudah ada. Implementasi kode di proyek web mencakup **Day 11–30 dan Day 32–35**; API Laravel untuk **Day 4–10** ada di repo sebelah.

**Lanjutkan manual dari Day 31 — isi konten asli.** Ganti data preview dengan kemampuan, pengalaman, proyek, dan pencapaian yang benar-benar milikmu; tambahkan gambar milikmu dan email profesional yang aman dipublikasikan. Jangan publikasikan tanggal lahir lengkap, alamat, nomor identitas, atau detail sensitif sertifikat.

### Cakupan yang sudah dibuat

- Halaman dengan tujuh section, navigasi responsif, dan footer.
- Filter proyek dan modal detail; timeline pengalaman; pratinjau sertifikat.
- Composable API, data profile/skills/projects/experience/certificates, dan formulir kontak ke Laravel.
- SEO, tema warna, tampilan responsif, label aksesibilitas, dan pengurangan animasi sesuai preferensi perangkat.
- Pesan yang jelas ketika API tidak terhubung. Konten contoh hanya dipakai untuk pratinjau dan tidak menggantikan data API.

### Yang perlu kamu selesaikan manual

- [ ] **Day 31:** ganti tingkat skill contoh agar akurat; isi pengalaman dan sertifikat nyata; tambahkan foto profil, gambar proyek, tautan repo/demo, email profesional. Perbarui seed data API atau database.
- [ ] **Day 34:** uji Lighthouse mobile dan catat hasil/perbaikan.
- [ ] **Day 36:** cek browser dan perangkat fisik, uji menu, filter, modal, dan form kontak.
- [ ] **Day 37–40:** pilih hosting, siapkan kredensial/environment produksi, deploy backend dan frontend, lalu cek seluruh alur di URL publik.

## Menjalankan frontend

```bash
npm install
cp .env.example .env
npm run dev
```

Buka `http://localhost:3000`. Jika API berjalan di alamat berbeda, ubah `NUXT_PUBLIC_API_BASE` di `.env`.

Build dan preview:

```bash
npm run build
npm run preview
```

## Koneksi API

Nilai pengembangan bawaan:

```env
NUXT_PUBLIC_API_BASE=http://127.0.0.1:8000/api
```

Jalankan API Laravel sebelum membuka halaman agar data dari database tampil. Frontend menampilkan pemberitahuan dan data preview jika API belum tersedia.
