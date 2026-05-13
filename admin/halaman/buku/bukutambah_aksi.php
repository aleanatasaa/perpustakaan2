<?php
include "../../../koneksi.php";

if (isset($_POST['tomboltambah'])) {
$idbuku = $_POST['kodebuku'];
$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];

$sql = "INSERT INTO tbl_buku (idbuku, judul, pengarang, penerbit) VALUES ('$idbuku', '$judul', '$pengarang', '$penerbit')";
$query = mysqli_query($conn, $sql);
if ($query) {
    echo "<script>alert('Data Berhasil Ditambahkan'); window.location='../../index.php?page=buku';</script>";
} else {
    echo "<script>alert('Gagal menambahkan data buku...!!!'); window.location='../../index.php?page=bukutambah';</script>";
}
}
?>