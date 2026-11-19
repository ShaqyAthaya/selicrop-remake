# Tugas Dashboard Admin SELICORP

## Fondasi
- [ ] Autentikasi admin manual, login username, limiter, logout, dashboard terlindungi.
  - Terima: anonim ditolak; login valid berhasil; login gagal dibatasi; akun bisa dibuat manual tanpa menyimpan secret di repo.
  - Verifikasi: tes fitur login, throttling, logout, dan proteksi dashboard.
- [ ] Skema konten, media, arsip, audit; migrasi isi publik lama.
  - Terima: konten dan URL publik tetap; perubahan konten tercatat; item dapat dipulihkan.
  - Verifikasi: migrasi dan tes integrasi database.

## Modul
- [ ] Blog: CRUD, draft/terbit, pratinjau, arsip, gambar, kategori.
- [ ] Produk dan layanan: CRUD, publikasi, gambar; harga produk dapat diedit.
- [ ] Portofolio: CRUD, publikasi, kategori, gambar, tautan.
- [ ] Informasi perusahaan/kontak, konten beranda, dan SEO.
- [ ] Unggah gambar validasi maksimal 5 MB; catatan perubahan.

## Checkpoint akhir
- [ ] Tes PHPUnit lulus; URL publik tidak berubah.
- [ ] Periksa backup harian berdasarkan kemampuan hosting.
