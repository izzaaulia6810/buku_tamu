<?php 
   session_start();
   
   if (!isset($_SESSION['user'])) {
      header("Location: login.php");
      exit;
   }

   include "koneksi.php";

   $user = mysqli_query($conn, "SELECT  COUNT(*) AS total_user FROM data_user");
   $data_user = mysqli_fetch_assoc($user);

   $tamu = mysqli_query($conn, "SELECT COUNT(*) AS total_tamu FROM tamu_undangan");
   $tamu_undangan = mysqli_fetch_assoc($tamu);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard1.css">
</head>
<body>
   <div class="layout">
   <aside class="sidebar">
      <h2 class="logo">Admin</h2>
      <nav>
         <a href="#" class="active">Dashboard</a>
         <a href="dataTamu/data_tamu.php">Data Tamu</a>
         <a href="dataUser/data_user.php">Data User</a>
         <a href="logout.php" class="logout">Logout</a>
      </nav>
   </aside>

   <main class="main">
      <header class="topbar">
         <h1>Dashboard</h1>
         <p>Selamat datang di halaman Dashboard!</p>
      </header>

      <section class="cards">
         <div class="card">
            <h3>Total Tamu</h3>
            <span><?= $tamu_undangan['total_tamu']; ?></span>
         </div>
         <div class="card">
            <h3>Total User</h3>
            <span><?= $data_user['total_user']; ?></span>
         </div>
      </section>
   </main>
   </div>
</body>
</html>