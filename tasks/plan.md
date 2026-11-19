# Rencana Implementasi: Dashboard Admin SELICORP

## Arsitektur
- Autentikasi sesi Laravel dengan guard dan tabel admin terpisah; akun dibuat lewat perintah Artisan interaktif.
- Modul konten dibangun bertahap, menyimpan status draft/terbit, arsip, media, dan metadata perubahan.
- Konten publik dimigrasikan tanpa mengganti URL atau menghilangkan konten yang sudah ada.
- Tanpa dependensi baru.

## Urutan kerja
1. Autentikasi admin, pembatasan login, logout, dashboard terlindungi, tes keamanan.
2. Skema inti konten, media, arsip, dan audit perubahan; strategi mempertahankan konten statis.
3. Blog: kelola artikel, editor dasar, draft, pratinjau, publikasi, arsip.
4. Produk dan layanan: CRUD, harga produk, gambar, status publikasi.
5. Portofolio: CRUD dan publikasi.
6. Pengaturan perusahaan, kontak, beranda, dan SEO.
7. Verifikasi URL publik, tes seluruh modul, dan evaluasi dukungan backup harian hosting.

## Risiko
- Konten publik saat ini ditulis langsung di Blade; pemindahan ke DB harus menjaga isi dan URL.
- Jangan menyimpan kata sandi admin di source control atau argumen CLI; perintah pembuatan akun harus meminta input tersembunyi.
- HTML artikel harus dibatasi/sanitasi agar tidak menjadi stored XSS.
- Backup harian memerlukan dukungan operasional hosting.

## Verifikasi
- `php artisan test --compact` untuk alur dan regresi.
- `vendor/bin/pint --dirty --format agent` setelah perubahan PHP.
- Uji rute publik tetap tersedia dan endpoint admin menolak pengguna anonim.
