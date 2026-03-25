<?php
include 'config.php';

$user_id = $_POST['user_id'];
$game = $_POST['game'];
$nominal = $_POST['nominal'];
$metode = $_POST['metode'];

$nama_file = $_FILES['bukti']['name'];
$tmp = $_FILES['bukti']['tmp_name'];

move_uploaded_file($tmp, "bukti_pembayaran/".$nama_file);

mysqli_query($conn, "INSERT INTO transaksi 
(user_id, game, nominal, metode, bukti)
VALUES ('$user_id','$game','$nominal','$metode','$nama_file')");
?>

