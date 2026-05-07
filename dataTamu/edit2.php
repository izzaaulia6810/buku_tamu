<?php 
    session_start();
    
    if (!isset($_SESSION['user'])) {
        header("Location: ../login.php");
        exit;
    }
?>

<?php include '../koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM tamu_undangan WHERE id='$id'");
$item = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ubah data</title>
    <link rel="stylesheet" href="../css/edit.css">
</head>
<body>
    <form method="post">
    <h1>Ubah data</h1>
    nama <input type="text" name="nama" value="<?= $item['nama']; ?>"><br><br>
    alamat <input type="text" name="alamat" value="<?= $item['alamat']; ?>"><br><br>
    jam kehadiran <input type="time" name="jam_kehadiran" value="<?= $item['jam_kehadiran']; ?>"><br><br>

    <button type="submit" name="update">Simpan</button>
    </form>
</body>
</html>
<?php
if(isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE tamu_undangan SET
    nama='$_POST[nama]',
    alamat= '$_POST[alamat]',
    jam_kehadiran= '$_POST[jam_kehadiran]'
    WHERE id='$id'
    ");

    header("Location: data_tamu.php");
}
?>