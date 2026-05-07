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
    <title>Tambah data</title>
    <link rel="stylesheet" href="../css/edit.css">
</head>
<body>
    <form method="post">
        <h1>Tambah data</h1>
        nama <input type="text" name="nama"><br><br>
        email <input type="email" name="email"><br><br>
        password <input type="password" name="password"><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <?php 
    if(isset($_POST['simpan'])) {
        mysqli_query($conn, "INSERT INTO data_user (nama, email, `password`) VALUES (
        '$_POST[nama]',
        '$_POST[email]',
        '$_POST[password]'
        )");

        header("location: data_user.php");
    }

    ?>
</body>
</html>