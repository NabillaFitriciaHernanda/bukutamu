<?php
include "koneksi.php";

$id = $_GET['id'];
$query = $koneksi->query("SELECT * FROM tamu WHERE id='$id'");
$data = $query->fetch_assoc();
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Buku Tamu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
  <h1 class="mb-4">Edit Data Buku Tamu</h1>

  <form action="updateproses.php" method="post">
      <input type="hidden" name="id" value="<?= $data['id']; ?>">

      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= $data['email']; ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Komentar</label>
        <textarea name="komentar" class="form-control" rows="3"><?= $data['komentar']; ?></textarea>
      </div>

      <button type="submit" name="update" class="btn btn-primary">Update</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

</body>
</html>