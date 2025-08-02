<?php
include('config.php');
include('MenuPengguna.php');

$idpengguna = $_SESSION['user'];
?>

<html>
<link rel="stylesheet" href="senarai.css">
<body>
<center><h2>Senarai Produk Pilihan Pengguna</h2>

<!--papar jadual-->
<table width="90%" border="1">
	<tr>
		<th>Bil.</th>
		<th>Jenama</th>
		<th>ID Produk</th>
		<th>Nama Produk</th>
		<th>Harga</th>
		<th>Bahan</th>
		<th>Warna</th>
		<th>Batu Permata</th>
		<th>Gambar</th>
		<th>Tindakan</th>
	</tr>

<?php
$query = mysqli_query($con, "SELECT * FROM pilihan WHERE IDpengguna = '$idpengguna'");
while($hasil = mysqli_fetch_array($query)){
	//papar data dari XAMPP
	$IDproduk = $hasil['IDproduk'];

$sq12 = "SELECT * FROM produk WHERE IDproduk = '$IDproduk'";
$query2 = mysqli_query($con,$sq12);
while($row = mysqli_fetch_array($query2)){
	$namaProduk = $row['namaProduk'];
	$harga = $row['harga'];
	$ciri1 = $row['ciri1'];
	$ciri2 = $row['ciri2'];
	$ciri3 = $row['ciri3'];
	$gambar = $row['gambar'];
	$IDkriteria = $row['IDkriteria'];
}

$query3 = mysqli_query($con, "SELECT * FROM kriteria WHERE IDkriteria = '$IDkriteria'");
while($row3 = mysqli_fetch_array($query3)){
	$namaKriteria = $row3['namaKriteria'];
}

$no = 1;

?>
	<!--papar data di dalam jadual-->
	<tr>
		<td><?php echo $no; ?></td>
		<td><?php echo $namaKriteria; ?></td>
		<td><?php echo $IDproduk; ?></td>
		<td><?php echo $namaProduk; ?></td>
		<td>RM<?php echo $harga; ?></td>
		<td><?php echo $ciri1; ?></td>
		<td><?php echo $ciri2; ?></td>
		<td><?php echo $ciri3; ?></td>
		<td width="150px"><img src="gambar/<?php echo $gambar; ?>" width="80px" height="50px"></td>
		<td><a href="padam_pilihan.php?idproduk=<?php echo $hasil['IDproduk']; ?>"
					onclick="return confirm('Anda pasti?')"><u>Padam</u></a></td>
	</tr>
	<?php
		$no++;
		}	
		?>
</table>
<br>
<button class="cetak" onclick="window.print()">Cetak</button>
</center>
</body>
</html>