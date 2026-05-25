<?php
session_start();

$conn = mysqli_connect("localhost","root","","kargo_takip");

if(!$conn){
    die("Veritabani baglanti hatasi");
}

mysqli_set_charset($conn,"utf8mb4");
?>
