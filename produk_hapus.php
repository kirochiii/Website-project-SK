<?php
require('config.php');
include('MenuAdmin.php');

//dapatkan ID produk yang hendak dipadam
$id = $_GET['idproduk'];

//Padam produk dalam XAMPP
$padam = mysqli_query($con,"DELETE FROM produk WHERE IDproduk = '$id'");

//papar mesej jika rekod berjaya dipadam
echo "<script>alert('Hapus produk berjaya');
				window.location = 'senarai_produk.php'</script>";
?>