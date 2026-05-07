<?php 
    session_start();
    
    if (!isset($_SESSION['user'])) {
        header("Location: ../login.php");
        exit;
    }
?>

<?php include '../koneksi.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data pengguna</title>
    <link rel="stylesheet" href="../css/User.css">
</head>
<body>
    <a href="../dashboard.php" class="btn">← Kembali</a>
    <h1>User</h1>
    <table border='2'>
    <tr>
        <th>id</th>
        <th>nama</th>
        <th>email</th>
        <th>password</th>
        <th>aksi</th>
    </tr>

<?php
    $data = mysqli_query($conn, "SELECT * FROM data_user");
    while($item = mysqli_fetch_array($data)) {
?>
    <tr>
        <td><?= $item['id'];?></td>
        <td><?= $item['nama'];?></td>
        <td><?= $item['email'];?></td>
        <td>*****</td>
        <td>
            <a href="edit.php?id=<?= $item['id']; ?>">Edit</a>
            <a href="hapus.php?id=<?= $item['id']; ?>">Hapus</a>
        </td>
    </tr>
 <?php } ?> 
    </table>
    <a href="tambah.php" class="t">Tambah</a>
</body>
</html>