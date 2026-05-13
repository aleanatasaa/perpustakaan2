<?php
include "../koneksi.php";

$query = "SELECT * FROM tbl_petugas";
$data = mysqli_query($conn, $query);
?>

<h3>Daftar Petugas </h3>
<h4><a href="index.php?page=petugastambah">[+] Tambah petugas</a></h4>

<table border="1" cellspacing="0" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Petugas</th>
        <th>Username</th>
        <th>No.Hp</th>
        <th>Aksi</th>
    </tr>
<?php
$nomor = 1;
while ($row = mysqli_fetch_assoc($data)) {
    echo "<tr>";
    echo "<td> $nomor </td>";
    echo "<td> $row[namapetugas] . </td>";
    echo "<td> $row[username] . </td>";
    echo "<td> $row[hp] . </td>";
    echo"<td>";
    echo "<a href='../admin/index.php?page=petugasubah&idspetugas=".$row['idpetugas']."'> Edit </a> |";
    echo "<a href='halaman/petugas/petugashapus.php?idpetugas=".$row['idpetugas']."'> Hapus </a> |";
    echo "</td>";
    echo "</tr>";
    $nomor++;

}
?>
</table>