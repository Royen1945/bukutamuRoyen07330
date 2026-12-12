# Cara memakai paket ini

## Isi
- `buku-tamu/`: proyek akhir beserta riwayat Git (4 commit, satu per minggu)
- `tahap/minggu-9` s.d. `tahap/minggu-12`: keadaan akhir tiap minggu, untuk pembanding
- `LEMBAR_KERJA.md`: lembar kerja mingguan
- `NASKAH_VIDEO.md`: naskah demo maksimal 3 menit
- `PANDUAN_CHECKPOINT.md`: bahan menjawab pertanyaan dosen

## 1. Jalankan di XAMPP
1. Salin folder `buku-tamu` ke `C:\xampp\htdocs\`.
2. Nyalakan Apache di XAMPP Control Panel (MySQL tidak perlu).
3. Buka http://localhost/buku-tamu/cek-lingkungan.php, pastikan `mbstring: tersedia`.
4. Buka http://localhost/buku-tamu/index.php.

`cek-lingkungan.php` dan `data-uji.php` adalah alat bantu dan tidak masuk commit.

## 2. Ganti identitas
Isi nama dan NIM di `README.md` dan `LEMBAR_KERJA.md`.

Commit memakai identitas sementara "Nama Mahasiswa". Ganti dengan identitas Anda
(jalankan di terminal pada folder `buku-tamu`, sebelum push):

    git config user.name "Nama Anda"
    git config user.email "email-anda@contoh.com"
    git rebase -r --root --exec "git commit --amend --no-edit --reset-author"

Perintah ini juga mengubah waktu commit menjadi waktu saat dijalankan.
Rubrik menilai riwayat commit sebagai bukti proses pengerjaan (10 poin). Cara terbaik:
ulangi langkah per minggu di komputer Anda dengan folder `tahap/` sebagai pembanding,
lalu buat commit sendiri.

## 3. Uji ulang
Ulangi tabel uji di README pada XAMPP. Ganti kolom "Hasil aktual" dan catatan
"Lingkungan pengujian" sesuai hasil Anda. Ambil tangkapan layar sendiri, termasuk
tab Network (metode POST, Payload, status 422), lalu simpan di folder `bukti/`.

Untuk uji server: tambahkan `novalidate` pada tag `<form>` dan lepas `maxlength`
kolom yang diuji. Sesudahnya pulihkan (`git diff index.php` harus kosong).

Setelah mengubah README, simpan:

    git add README.md bukti
    git commit -m "docs: identitas dan hasil uji di XAMPP"

## 4. Kumpulkan
1. Push ke repository yang ditetapkan dosen.
2. Rekam video sesuai `NASKAH_VIDEO.md`.
3. Isi tautan repository dan video di README, commit, lalu push lagi.
