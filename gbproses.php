<?php
include ('koneksi.php');

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = "INSERT INTO tamu (nama, email, komentar)
                VALUES ('$nama', '$email', '$komentar')";

    $query = $koneksi->query($sql); // eksekusi query insert

    // cek apakah query berhasil atau gagal
    if ($query) {
        echo "Berhasil menyimpan data tamu";
        header ('Location: index.php');
    } else {
        echo "Gagal menyimpan data tamu!";
    }
}
?>