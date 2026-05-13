<?php
include "../koneksi.php";

$query = "SELECT * FROM tbl_siswa";
$data = mysqli_query($conn, $query);
?>

<h3>Daftar Siswa </h3>
<h4><a href="index.php?page=siswatambah">[+] Tambah Siswa</a></h4>

<table border="1" cellspacing="0" cellpadding="10">
    <tr>
        <th>no</th>
        <th>NIS</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Alamat</th>
        <th>No.hp</th>
        <th>Aksi</th>
    </tr>
<?php
$nomor = 1;
while ($row = mysqli_fetch_assoc($data)) {
    echo "<tr>";
    echo "<td> $nomor </td>";
    echo "<td> $row[nis] </td>";
    echo "<td> $row[namasiswa] </td>";
    echo "<td> $row[kelas] </td>";
    echo "<td> $row[alamat] </td>";
    echo "<td> $row[hp] </td>";
    echo"<td>";
    echo "<a href='../admin/index.php?page=siswaubah&nis=".$row['nis']."'> Edit </a> |";
    echo "<a href='halaman/siswa/siswahapus.php?nis=".$row['nis']."'> Hapus </a> ";
    echo "</td>";
    echo "</tr>";
    $nomor++;

}
?>
</table>