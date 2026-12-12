# Bahan checkpoint (pahami, lalu jelaskan dengan kata sendiri)

## Minggu 9
- **Mengapa `name` diperlukan walau kotak input sudah terlihat?** Browser mengirim data
  sebagai pasangan `name=nilai`. Input tanpa `name` tampil tetapi tidak ikut terkirim.
- **Beda `id` dan `name`?** `id` dipakai label (`for`) dan DOM; `name` menjadi kunci
  kiriman.
- **`action` dan `method`?** `action` adalah alamat tujuan; `method="post"` menaruh data
  di badan permintaan, bukan di URL.

## Minggu 10
- **Siapa yang menjalankan PHP?** Server (Apache bersama PHP). Browser hanya menerima
  hasilnya.
- **Mengapa menaruh berkas di htdocs belum cukup?** Apache harus berjalan dan berkas
  dibuka lewat `http://localhost/...`, bukan `file:///`.
- **Mengapa `proses.php` sementara belum menampilkan isian?** Belum ada kode yang
  membaca `$_POST`.

## Minggu 11
- **Mengapa `id` bukan kunci kiriman?** Kunci `$_POST` mengikuti `name`.
- **Fungsi `??`?** Memberi nilai pengganti `""` bila kunci tidak ada.
- **Beda `trim` dan `htmlspecialchars`?** `trim` membuang spasi tepi pada masukan;
  `htmlspecialchars` mengodekan karakter khusus saat ditampilkan di HTML.
  `trim(" <b> ")` tetap menyisakan tag.
- **Apa yang belum dicegah pada versi minggu 11?** Nama kosong atau email salah masih
  diterima bila pemeriksaan browser dilewati.

## Minggu 12
- **Mengapa perlu validasi server bila browser sudah memeriksa?** Pemeriksaan browser
  bisa dilewati, misalnya dengan `novalidate`.
- **Mengapa tiap aturan memakai `if` sendiri?** Agar semua kesalahan terkumpul.
- **Mengapa `=== false` pada `filter_var`?** `filter_var` mengembalikan false bila
  gagal, dan teks emailnya bila lolos.
- **Mengapa `mb_strlen`?** Menghitung karakter, bukan byte seperti `strlen`.
- **Mengapa nama kosong masih bisa sukses?** Periksa aturan setelah `trim` dan pastikan
  tampilan sukses berada di cabang `else`.
- **Contoh keputusan server:** nama `"   "` menjadi `""` setelah `trim`, kondisi
  `$nama === ""` true, pesan masuk `$errors`, status 422.
