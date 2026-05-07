<?php
include "koneksi.php";
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container">
    <h2>Login</h2>
    <form method="POST" id="loginFrom">
        <div>
            <input type="email" name="email" placeholder="Tulis email"><br><br>
            <input type="password" name="password" placeholder="Tulis password"><br><br>
        </div>
        <button type="submit">login</button>
    </form>
    </div>
</body>
</html>

<?php 
if($_POST) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = mysqli_query($conn, "SELECT * FROM data_user  WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if($user) {
        if ($password == $user['password']) {
            $_SESSION['login'] = true;
            $_SESSION['user'] = $user['nama'];
            $_SESSION['id'] = $user['id'];

            header("location: dashboard.php");
            exit;
        } else {
            echo "password salah!";
        }
    } else {
        echo "email tidak ditemukan!";
    }
}
?>