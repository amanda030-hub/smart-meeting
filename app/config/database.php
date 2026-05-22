<?php
 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$koneksi = mysqli_connect(
    "db",
    "user_php",
    "password_php",
    "db_office_smart"
);

if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}


?>