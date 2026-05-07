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
    <title>Tamu Undangan</title>
    <link rel="stylesheet" href="../css/Dtamu.css">
</head>
<body>
    <a href="../dashboard.php" class="btn">← Kembali</a>
    <h1>Tamu Undangan</h1>
    <table border="2">
        <tr>
            <th>id</th>
            <th>nama</th>
            <th>alamat</th>
            <th>jam kehadiran</th>
        </tr>
        
    <?php
    $data = mysqli_query($conn, "SELECT * FROM tamu_undangan");
    while($item = mysqli_fetch_array($data)) {
    ?>
    <tr>
        <td><?= $item['id']; ?></td>
        <td><?= $item['nama']; ?></td>
        <td><?= $item['alamat']; ?></td>
        <td><?= $item['jam_kehadiran']; ?></td>
        <td>
            <a href="edit2.php?id=<?= $item['id']; ?>">Edit</a>
        </td>
    </tr>
    <?php } ?>
    </table>
    <a href="+.php" class="t">Tambah</a>
</body>
</html>