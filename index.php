<?php
function urlBerkas($path)
{
  return implode("/", array_map("rawurlencode", explode("/", $path)));
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buku Tamu Kampus</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <section class="daftar-php" aria-labelledby="judul-daftar">
    <h1 id="judul-daftar">Semua berkas PHP</h1>
    <p>Pilih berkas untuk membukanya.</p>
    <ul>
      <?php
      $root = __DIR__;
      $berkasPhp = [];

      $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
      );

      foreach ($iterator as $berkas) {
        if ($berkas->isFile() && strtolower($berkas->getExtension()) === "php") {
          $namaRelatif = str_replace("\\", "/", substr(
            $berkas->getPathname(),
            strlen($root) + 1
          ));
          $berkasPhp[] = $namaRelatif;
        }
      }

      sort($berkasPhp, SORT_NATURAL | SORT_FLAG_CASE);

      foreach ($berkasPhp as $namaBerkas):
        $label = htmlspecialchars($namaBerkas, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
        $tautan = htmlspecialchars(urlBerkas($namaBerkas),
          ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
      ?>
        <li><a href="<?= $tautan ?>"><?= $label ?></a></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="form-buku-tamu">
    <h2>Buku Tamu Kampus</h2>
    <p>Semua kolom wajib diisi. Data tidak disimpan permanen.</p>
    <form action="proses.php" method="post">
    <label for="nama">Nama</label>
    <input id="nama" name="nama" type="text"
      required maxlength="80">

    <label for="email">Email</label>
    <input id="email" name="email" type="email"
      required maxlength="120">

    <label for="pesan">Pesan maksimal 500 karakter</label>
    <textarea id="pesan" name="pesan" rows="5"
      required maxlength="500"></textarea>

    <button type="submit">Kirim</button>
    </form>
  </section>
</main>
</body>
</html>
