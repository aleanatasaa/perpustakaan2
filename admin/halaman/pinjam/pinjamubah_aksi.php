<?php
include "../../../koneksi.php";
 
$idpinjam = $_POST['idpinjam'];
$idpetugas = $_POST['idpetugas'];
$idsiswa = $_POST['idsiswa'];
$idbuku = $_POST['idbuku'];

$query = mysqli_query($conn, "UPDATE tbl_peminjaman SET idpetugas='$idpetugas', idsiswa='$idsiswa', idbuku='$idbuku' WHERE idpinjam='$idpinjam'");

if ($query) {
    echo "<script>alert('Data berhasil diubah!'); window.location.href='../../index.php?page=pinjam';</script>";
} else {
    echo "<script>alert('Data gagal diubah!'); window.location.href='../../index.php?page=pinjam';</script>";
}
?>