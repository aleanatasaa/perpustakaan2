<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Petugas</title>
</head>
<body>
    <form action="halaman/petugas/petugastambah_aksi.php" method="post">
        <table>
            <tr>
                <td>Nama Petugas</td>
                <td><input type="text" name="namapetugas" placeholder="Masukkan namapetugas"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" placeholder="Masukkan username"></td>
            </tr>
            <tr>
                <td>Hp</td>
                <td><input type="text" name="hp" placeholder="Masukkan nomor hp"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password" placeholder="Masukkan password"></td>
            </tr>
             <tr>
                <td> Confirm Password</td>
                <td><input type="password" name="cpassword" placeholder="Masukkan password lagi"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="TombolTambah" value="tambah"></td>
            </tr>
        </table>
</body>
</html>