<a href="index.php?page=pinjam">Kembali</a>
<br></br>
<?php
include "../koneksi.php";
$idpinjam = $_GET['idpinjam'];
$ambildata = mysqli_query($conn, "SELECT * FROM tbl_peminjaman
INNER JOIN tbl_petugas ON tbl_petugas.idpetugas =tbl_peminjaman.idpetugas
INNER JOIN tbl_siswa ON tbl_siswa.idsiswa =tbl_peminjaman.idsiswa
INNER JOIN tbl_buku ON tbl_buku.idbuku =tbl_peminjaman.idbuku
WHERE idpinjam = '$idpinjam'");  

$tampildata = mysqli_fetch_array($ambildata);
?>


    <form action="halaman/pinjam/pinjamubah_aksi.php" method="post">
        <table>
            <tr>
                <td>Id Pinjam</td>
                <td><input type="text" name="idpinjam" value="<?php echo $tampildata['idpinjam']; ?>"></td>
            </tr>
            <tr>
                <td>Petugas</td>
                <td>
                    <select name="idpetugas">
                        <option value="<?php echo $tampildata['idpetugas']; ?>"><?php echo $tampildata['namapetugas']; ?></option>
                        <?php
                        $petugas_query = mysqli_query($conn, "SELECT * FROM tbl_petugas");
                        while ($row_petugas = mysqli_fetch_assoc($petugas_query)) {
                            if ($row_petugas['idpetugas'] != $tampildata['idpetugas']) {
                                echo "<option value='" . $row_petugas['idpetugas'] . "'>" . $row_petugas['namapetugas'] . "</option>";
                            }
                        }   
                        ?>
                    </select>
                </td>
            </tr>
            
            <tr>
                <td>Siswa</td>
                <td>
                    <select name="idsiswa">
                        <option value="<?php echo $tampildata['idsiswa']; ?>"><?php echo $tampildata['namasiswa']; ?></option>
                        <?php
                        $siswa_query = mysqli_query($conn, "SELECT * FROM tbl_siswa");
                        while ($row_siswa = mysqli_fetch_assoc($siswa_query)) {
                            if ($row_siswa['idsiswa'] != $tampildata['idsiswa']) {
                                echo "<option value='" . $row_siswa['idsiswa'] . "'>" . $row_siswa['namasiswa'] . "</option>";
                            }
                        }   
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Buku</td>
                <td>
                    <select name="idbuku">
                        <option value="<?php echo $tampildata['idbuku']; ?>"><?php echo $tampildata['judul']; ?></option>
                        <?php
                        $buku_query = mysqli_query($conn, "SELECT * FROM tbl_buku");
                        while ($row_buku = mysqli_fetch_assoc($buku_query)) {
                            if ($row_buku['idbuku'] != $tampildata['idbuku']) {
                                echo "<option value='" . $row_buku['idbuku'] . "'>" . $row_buku['judul'] . "</option>";
                            }
                        }   
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="Tombolubah" value="Ubah"></td>
            </tr>
        </table>


    </form>
</body>
</html>