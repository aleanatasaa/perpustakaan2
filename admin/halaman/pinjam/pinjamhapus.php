<?php

include "../../../koneksi.php";

$pinjam =$_GET['idpinjam'];

$sql= "DELETE from tbl_peminjaman WHERE idpinjam = '$pinjam'";
$query = mysqli_query($conn, $sql);

if ($query) {
        echo "<script>alert('Data Berhasil dihapus');</script>";
        header ("Location: ../../index.php?page=pinjam");
     } else {
        echo "<script>alert('Data Gagal dihapus');</script>";
        header ("Location: ../../index.php?page=pinjam");
     }
    
?>  