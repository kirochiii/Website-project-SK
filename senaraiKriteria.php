<?php
include('config.php');
include('MenuAdmin.php');
?>

<!DOCTYPE html>
<html>
	<link rel="stylesheet" href="senarai.css">

<body>
<center><h2>Senarai Kriteria</h2>

<!--papar jadual-->
<table border='1'>
	<tr>
		<th>Bil.</th>
		<th>ID Kriteria</th>
		<th>Nama Kriteria</th>
		<th colspan="2">Tindakan</th>
	</tr>

<?php
//membuat query untuk dapatkan data
$hasil = mysqli_query($con,"SELECT * FROM kriteria");
$no = 1;

//umpukkan data yang ditemui ke dalam tatasusunan $row
while($row = mysqli_fetch_array($hasil))
{
	?>
	<!--papar data di dalam jadual-->
	<tr>
		<td><?php echo $no; ?></td>
		<td><?php echo $row['IDkriteria']; ?></td>
		<td><?php echo $row['namaKriteria']; ?></td>

		<td><a href="kriteria_edit.php?IDkriteria=<?php echo $row['IDkriteria']; ?>"
						onclick="return confirm('Anda pasti?')"><u>Kemaskini</u></a></td>
		<td><a href="kriteria_hapus.php?IDkriteria=<?php echo $row['IDkriteria']; ?>"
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