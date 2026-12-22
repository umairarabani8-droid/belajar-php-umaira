<?php
// Memanggil file koneksi agar jembatannya bisa dipakai di halaman ini
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pengguna Sistem</title>
    <style>
        /* Bebas hias tabelmu menggunakan ilmu CSS */
        table { width: 50%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 10px; text-align: center; }
        th { background-color: #e4f7a2; color: black; }
    </style>
</head>
<body>
    <h2>Daftar Pengguna Sistem RPL</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php
        // 1. Tulis perintah SQL untuk mengambil semua data dari tabel 'users'
        $query = "SELECT * FROM users";

        // 2. Jalankan perintahnya lewat jembatan koneksi
        $hasil = mysqli_query($koneksi, $query);

        // 3. Bongkar datanya satu per satu menggunakan WHILE loop
        while ($baris = mysqli_fetch_assoc($hasil)) {
        ?>

        <!-- BAGIAN INI AKAN DIULANG-ULANG OLEH WHILE -->
        <tr>
            <td><?php echo $baris['id_user']; ?></td>
            <td><?php echo $baris['username']; ?></td>
            <td><?php echo $baris['role']; ?></td>
            <td>
                <a href="edit_user.php?id=<?php echo $baris['id_user'];?>">edit</a>|
                <a href="hapus.php?id=<?php echo $baris['id_user']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>

        <?php
        } // Menutup kurung kurawal while
        ?>
    </table>
</body>
</html>