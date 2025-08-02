<?php
include('config.php');
include('MenuAdmin.php');
?>

<!DOCTYPE html>
<html>
	<link rel="stylesheet" href="senarai.css">

<body>
<center><h2>Senarai Produk Semasa</h2>

<!--papar jadual-->
<table width="80%" border="1">
	<tr>
		<th>Bil.</th>
		<th>ID Produk</th>
		<th>Nama Produk</th>
		<th>Harga</th>
		<th>Pemproses</th>
		<th>RAM</th>
		<th>Storan</th>
		<th>Gambar</th>
		<th>Jenama</th>
		<th colspan="2">Tindakan</th>
	</tr>

<?php
//membuat query untuk dapatkan data
$hasil = mysqli_query($con,"SELECT * FROM produk");
$no = 1;

//umpukan data yang ditemui ke dalam tatasusunan $row
while($row = mysqli_fetch_array($hasil))
{
	$IDkriteria = $row['IDkriteria'];
	?>
	<!--papar data di dalam jadual-->
	<tr>
		<td><?php echo $no; ?>;</td>
		<td><?php echo $row['IDproduk']; ?></td>
		<td><?php echo $row['namaProduk']; ?></td>
		<td>RM<?php echo $row['harga']; ?></td>
		<td><?php echo $row['ciri1']; ?></td>
		<td><?php echo $row['ciri2']; ?></td>
		<td><?php echo $row['ciri3']; ?></td>
		<td width="150px"><img src="gambar/<?php echo $row['gambar']; ?>" width="80px" height="50px"/>
		<?php
			$sql = mysqli_query($con, "SELECT * from kriteria");
			while ($kriteria = mysqli_fetch_array($sql)){
				if ($IDkriteria == $kriteria['IDkriteria']){
					$namaKriteria = $kriteria['namaKriteria'];
				}
			}
		?>
		<td><?php echo $namaKriteria; ?></td>

		<td><a href="produk_edit.php?idproduk=<?php echo $row['IDproduk']; ?>"
			onclick="return confirm('Anda pasti?')"><u>Kemaskini</u></a></td>

		<td><a href="produk_hapus.php?idproduk=<?php echo $row['IDproduk']; ?>"
			onclick="return confirm('Anda pasti?')"><u>Padam</u></a></td>
	</tr>
	<?php
		$no++;
		}
	?>
</table>
</center>
</body>
</html>