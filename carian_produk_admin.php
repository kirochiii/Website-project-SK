<?php 
include('config.php');
include('MenuAdmin.php');

$idkriteria = $_GET['IDkriteria'];

//membuat query untuk dapatkan data 
$hasil = mysqli_query($con,"SELECT * FROM kriteria WHERE IDkriteria = '$idkriteria'");
while ($data = mysqli_fetch_array($hasil)){
	$kriteria = $data['namaKriteria'];
}

?>

<!DOCTYPE html>
<html>
	<link rel="stylesheet" href="senarai.css">

<body>
<center><h2>Senarai Produk berdasarkan Kriteria</h2><br>
	    <h4><?php echo $kriteria; ?></h4>

<!--papar jadual--> 
<table width="90%"border='1'>
	<tr>
		<th>Bil.</th>
		<th>ID Produk</th>
		<th>Nama Produk</th>
		<th>Harga</th>
		<th>Bahan</th>
		<th>Warna</th>
		<th>Batu Permata</th>
		<th>Gambar</th>
	</tr>

<?php
//membuat query untuk dapatkan data 
$hasil = mysqli_query($con,"SELECT * FROM produk WHERE IDkriteria = '$idkriteria'");
$no = 1;

//umpukkan data yang ditemui ke dalam tatasusunan $row
while($row = mysqli_fetch_array($hasil))
{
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
	</tr>
	<?php 
		$no++;	
	}
	?>				
</table>
<br><button class="cetak" onclick="window.print()">Cetak</button>
</center>
</body>
</html>

