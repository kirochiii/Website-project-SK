<?php
include ('config.php');
include('pengesahan.php');

$idpengguna = $_SESSION['user'];
$nama = $_SESSION['name'];
$status = $_SESSION['status']
?>
<!--HTML bermula-->
<html>
<link rel="stylesheet" href="menu_pengguna.css">
<style>
	body{
			background-image: url(pastel_bg.jpg);
		}
</style>
<head><center>
	<br><h2>Dashboard Pengguna</h2>
	<h5><?php echo $nama; ?></h5>

</center></head>
<body>
	
	<ul class="nav">
		<li><a href = "infoPengguna.php">Info Pengguna</a></li>
		<li><a href = "kriteria_pilih.php">Carian Produk</a></li>
		<li><a href = "pengguna_pilih.php">Banding Pilihan</a></li>
		<li><a href="logout.php" onclick="return confirm('Anda Pasti?')">Log Keluar</a></li>
	</ul>
</body>
</html>