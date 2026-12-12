# Lembar Kerja Praktikum PWD Minggu 9–12

Nama: Royen Hamonangan Parhusip   NIM: A12.2025.07330
Tema: Buku Tamu
URL proyek: http://localhost/buku-tamu/index.php


## Minggu 9

| Yang dicatat | Isi |
|---|---|
| Berkas dan bagian yang diubah | `index.php` (tiga kolom form), `style.css` |
| Tujuan perubahan | Menyediakan tempat isian dan tujuan kiriman |
| Prediksi sebelum mencoba | Browser menahan isian kosong atau email salah |
| Hasil aktual | Tidak ada POST; fokus ke kolom yang bermasalah |
| Alasan | `required` dan `type="email"` diperiksa browser |

- Gejala: form valid dikirim menghasilkan 404.
- Dugaan penyebab: `proses.php` belum ada.
- Pemeriksaan: melihat alamat tujuan dan isi folder.
- Perbaikan: tidak ada pada minggu 9 (penerima dibuat minggu 10).
- Hasil uji ulang: minggu 10, kiriman ke `proses.php` berstatus 200.

## Minggu 10

| Yang dicatat | Isi |
|---|---|
| Berkas dan bagian yang diubah | `latihan.php` (nilai `$jumlah`, `$status`), `proses.php` |
| Tujuan perubahan | Membuktikan PHP dijalankan server |
| Prediksi sebelum mencoba | Status `tutup` menampilkan "Form ditutup." |
| Hasil aktual | "Jumlah pesan: 3" dan "Form ditutup." |
| Alasan | Kondisi `=== "aktif"` false sehingga `else` berjalan |

- Gejala: Parse error pada baris 3.
- Dugaan penyebab: titik koma pada baris penugasan `$jumlah` dihapus (disengaja).
- Pemeriksaan: membaca pesan dan baris sebelumnya.
- Perbaikan: titik koma dipulihkan.
- Hasil uji ulang: "Jumlah pesan: 1" dan "Form siap."

## Minggu 11

| Yang dicatat | Isi |
|---|---|
| Berkas dan bagian yang diubah | `proses.php` (baca POST dan output) |
| Tujuan perubahan | Menampilkan tiga isian dengan aman sebagai teks |
| Prediksi sebelum mencoba | `<b>Halo</b>` tampil literal |
| Hasil aktual | Tampil literal, tidak menjadi tebal |
| Alasan | `htmlspecialchars` mengubah `<` dan `>` menjadi entitas HTML |

- Gejala: W11-04 masih menampilkan "Nama: Rani" setelah `name` diubah.
- Dugaan penyebab: cache PHP (OPcache) masih memakai versi lama.
- Pemeriksaan: melihat data permintaan, kuncinya masih `nama`.
- Perbaikan: menunggu 3 detik setelah menyimpan.
- Hasil uji ulang: kunci `nama_lengkap`, nama tampil kosong; lalu `name` dipulihkan.

## Minggu 12

| Yang dicatat | Isi |
|---|---|
| Berkas dan bagian yang diubah | `proses.php` (validasi dan cabang `<main>`) |
| Tujuan perubahan | Server menolak data yang tidak memenuhi aturan |
| Prediksi sebelum mencoba | Nama spasi dan `rani@` menghasilkan dua kesalahan |
| Hasil aktual | 422, dua pesan kesalahan |
| Alasan | `trim` membuat nama kosong; `filter_var` mengembalikan false |

- Gejala: status 422 tetapi halaman masih menampilkan sukses (sesudah langkah 12.2).
- Dugaan penyebab: HTML belum bercabang berdasarkan `$errors`.
- Pemeriksaan: membaca blok `<main>`.
- Perbaikan: menambah `if ($errors) ... else ... endif` (langkah 12.3).
- Hasil uji ulang: daftar perbaikan tampil tanpa pesan sukses.

## Checkpoint (diisi sendiri dan dosen)

| Minggu | Demonstrasi (siap/belum) | Perlu dibantu | Catatan dosen |
|---|---|---|---|
| 9 | | | |
| 10 | | | |
| 11 | | | |
| 12 | | | |
