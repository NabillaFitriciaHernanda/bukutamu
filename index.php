<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buku Tamu - Tambah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-4">
    <h1 class="mb-4">List Data Buku Tamu</h1>
    <a href="create.php" class="btn btn-success mb-3">Tambah Data</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama</th>
                <th scope="col">Email</th>
                <th scope="col">Komentar</th>
                <th scope="col">Waktu</th>
            </tr>
        </thead>
        <tbody>
            <?php
                require 'koneksi.php';
                $hasil = $koneksi->query("SELECT * FROM tamu");
                $no = 1;
                while ($row = $hasil->fetch_assoc()) {
            ?>
                <tr>
                    <th scope="row"><?=  $no++ ?></th>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['komentar'] ?></td>
                    <td><?= $row['date_created'] ?></td>
                    <td>
                      <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin menghapus data ini?')";>Hapus</a>
                      <a href="update.php?id=<?= $row['id']; ?>" class="btn btn-warning";>Update</a>
                    </td>
                </tr>
            <?php } ?>
  </tbody>
</table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>