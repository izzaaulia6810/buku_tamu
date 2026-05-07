<?php 
$conn = mysqli_connect("localhost", "root", "", "buku_tamu");

if(!$conn) {
    die("koneksi gagal: " . mysqli_connect_error());
}
?>