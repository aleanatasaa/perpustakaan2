<?php
include "../../../koneksi.php";
if (isset($_POST['Tombolubah'])) {
    $idpetugas = $_POST['idpetugas'];
    $namapetugas = $_POST['namapetugas'];
    $username = $_POST['username'];
    $hp = $_POST['hp'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    
    if ($password !== $cpassword) {
        echo "<script>alert('Password tidak cocok!');</script>";
        header('Location: ../../index.php?page=petugastambah');
        exit;
   }
    $sql = "UPDATE tbl_petugas SET namapetugas = '$namapetugas', username = '$username', hp = '$hp', password = '$password'
            WHERE idpetugas = '$idpetugas'";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('Data berhasil di Ubah!'); window.location.href='../../index.php?page=petugas';</script>";
    } else {
        echo "<script>alert('Data gagal di Ubah!'); window.location.href='../../index.php?page=petugas';</script>";
    }   
}
?>