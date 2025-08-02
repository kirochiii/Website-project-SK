<?php
require('config.php');
include('MenuAdmin.php');

//dapatkan noKP yang hendak dipadam
$id = $_GET['idpengguna'];

//Padam soalan dalam XAMPP
$padam = mysqli_query($con, "DELETE FROM pengguna WHERE IDpengguna = '$id'");

//papar mesej jika rekod berjaya dipadam
echo "<script>alert('Hapus pengguna berjaya')
			window.location = 'senarai_pengguna.php' </script>";
?>