<?php
include "koneksi.php";

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = "UPDATE tamu SET 
            nama='$nama', 
            email='$email', 
            komentar='$komentar'
            WHERE id='$id'";

    $query = $koneksi->query($sql);

    if ($query) {
        echo "<script>alert('Data berhasil diperbarui'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal update data'); window.location='index.php';</script>";
    }
}
?>