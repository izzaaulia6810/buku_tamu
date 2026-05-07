<?php 
    session_start();
    
    if (!isset($_SESSION['user'])) {
        header("Location: ../login.php");
        exit;
    }
?>

<?php include '../koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM data_user WHERE id='$id'");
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
    email <input type="text" name="email" value="<?= $item['email']; ?>"><br><br>
    password <input type="password" name="password" value="<?= $item['password']; ?>"><br><br>

    <button type="submit" name="update">Simpan</button>
    </form>
</body>
</html>
<?php
if(isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE data_user SET
    nama='$_POST[nama]',
    email= '$_POST[email]',
    `password`= '$_POST[password]'
    WHERE id='$id'
    ");

    header("Location: data_user.php");
}
?>