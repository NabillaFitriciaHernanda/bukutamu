<?php
include "koneksi.php";

$sql = "DELETE FROM tamu WHERE id=$_GET[id]";
$query = $koneksi->query($sql);

if ($query) {
    header("location: index.php");
    exit();
} else {
    echo "<script>alert('Gagal menghapus data'); window.location='index.php';</script>";
}
?>