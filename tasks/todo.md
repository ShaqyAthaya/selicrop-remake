# Tugas Dashboard Admin SELICORP

## Fondasi
- [ ] Autentikasi admin manual, login username, limiter, logout, dashboard terlindungi.
  - Terima: anonim ditolak; login valid berhasil; login gagal dibatasi; akun bisa dibuat manual tanpa menyimpan secret di repo.
  - Verifikasi: tes fitur login, throttling, logout, dan proteksi dashboard.
- [x] Skema dan migrasi isi artikel publik lama.
  - Catatan audit artikel kini tersimpan per perubahan.
  - [ ] Tentukan skema konten untuk produk, layanan, portofolio, dan pengaturan situs.
  - Terima: konten dan URL publik tetap; perubahan konten tercatat; item dapat dipulihkan.
  - Verifikasi: migrasi dan tes integrasi database.

## Modul
- [x] Blog: CRUD, draft/terbit, pratinjau, arsip, gambar, kategori.
- [ ] Produk dan layanan: CRUD, publikasi, gambar; harga produk dapat diedit.
  - [x] Produk: katalog CRUD, harga, draft/tampil, gambar, arsip/pulihkan, riwayat.
- [ ] Portofolio: CRUD, publikasi, kategori, gambar, tautan.
- [ ] Informasi perusahaan/kontak, konten beranda, dan SEO.
- [x] Unggah gambar blog validasi maksimal 5 MB.
- [ ] Audit log lengkap untuk semua modul.

## Checkpoint akhir
- [ ] Tes PHPUnit lulus; URL publik tidak berubah.
- [ ] Periksa backup harian berdasarkan kemampuan hosting.
