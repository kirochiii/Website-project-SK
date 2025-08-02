<html>
<link rel="stylesheet" href="menu_pentadbir.css">
<head>
	<h2 font-size="12px"><center> Dashboard Pentadbir </center></h2>
</head>
<body>
	<ul class="nav">
		<li class="dropdown"><a href="javascript:void(0)" class="dropbtn">Daftar</a>
			<div class="dropdown-content">
				<a href="daftarKriteria.php">Daftar Kriteria</a><br>
				<a href="daftar_produk.php">Daftar Produk</a><br>
			</div>
		</li>

		<li class="dropdown"><a href="javascript:void(0)" class="dropbtn">Senarai</a>
			<div class="dropdown-content">
				<a href="senarai_pengguna.php">Senarai Pengguna</a><br>
				<a href="senaraiKriteria.php">Senarai Kriteria</a><br>
				<a href="senarai_produk.php">Senarai Produk</a><br>
			</div>
		</li>

		<li><a href="statistik.php">Statistik</a></li>
		<li><a href="carian_produk.php">Carian</a></li>
		<li><a href="import.php">Import Data</a></li>
		<li><a href="logout.php" onclick="return confirm('Anda Pasti?')">Log Keluar</a></li>
	</ul>
</body>
</html>