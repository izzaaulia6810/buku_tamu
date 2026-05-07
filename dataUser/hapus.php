<?php 
    session_start();
    
    if (!isset($_SESSION['user'])) {
        header("Location: ../login.php");
        exit;
    }
?>

<?php include '../koneksi.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM data_user WHERE id='$id'");

header("location: data_user.php");
?>