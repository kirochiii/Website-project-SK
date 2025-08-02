<?php
include('config.php');
?>

<!DOCTYPE html>
<html>
	<link rel="stylesheet" href="senarai.css">

<body>
	
<center><h2>Senarai Produk Semasa</h2>

<!--papar jadual-->
<table width="90%" border='1'>
	<tr>
		<th>Bil.</th>
		<th>ID Produk</th>
		<th>Nama Produk</th>
		<th>Harga</th>
		<th>Bahan</th>
		<th>Warna</th>
		<th>Batu Permata</th>
		<th>Gambar</th>
		<th>Jenama</th>
	</tr>

<?php
//membuat query untuk dapatkan data
$hasil = mysqli_query($con, "SELECT * FROM produk");
$no = 1;

//umpukkan data yang ditemui ke dalam tatasusunan $row
while($row = mysqli_fetch_array($hasil))
{
	$IDkriteria = $row['IDkriteria'];
	?>
	<!--papar data di dalam jadual-->
	<tr>
		<td><?php echo $no; ?></td>
		<td><?php echo $row['IDproduk']; ?></td>
		<td><?php echo $row['namaProduk']; ?></td>
		<td>RM<?php echo $row['harga']; ?></td>
		<td><?php echo $row['ciri1']; ?></td>
		<td><?php echo $row['ciri2']; ?></td>
		<td><?php echo $row['ciri3']; ?></td>
		<td width="150px"><img src="gambar/<?php echo $row['gambar']; ?>" width="80px" height="50px"></td>
		<?php
			$sql = mysqli_query($con, "SELECT * from kriteria");
			while ($kriteria = mysqli_fetch_array($sql)) {
				if ($IDkriteria == $kriteria [ 'IDkriteria']){
					$namakriteria = $kriteria['namaKriteria'];
				}
			}
		?>
		<td><?php echo $namakriteria; ?></td>
	</tr>
	<?php
		$no++;
		}
	?>
</table>
</center>
</body>
</html>