<?php
include('config.php');
include('MenuAdmin.php');
?>

<!DOCTYPE html>
<html>
	<link rel="stylesheet" href="senarai.css">

<body>
<center><h2>Senarai Pengguna</h2>

<!--papar jadual-->
<table border='1'>
	<tr>
		<th>Bil.</th>
		<th>ID Pengguna</th>
		<th>Nama Pengguna</th>
		<th>No Tel</th>
		<th>Kata Laluan</th>
		<th colspan="2">Tindakan</th>
	</tr>

<?php
//membuat query untuk dapatkan data
$hasil = mysqli_query($con,"SELECT * FROM pengguna");
$no = 1;

//umpukkan data yang ditemui ke dalam tatasusunan $row
while($row = mysqli_fetch_array($hasil))
{
	$status = $row['status'];
	if ($status == "USER"){
	?>
	<!--papar data daripada p/data di dalam jadual-->
	<tr>
		<td><?php echo $no; ?></td>
		<td><?php echo $row['IDpengguna']; ?></td>
		<td><?php echo $row['namaPengguna']; ?></td>
		<td><?php echo $row['noTel']; ?></td>
		<td><?php echo $row['kataLaluan']; ?></td>
		<td><a href="pengguna_edit.php?idpengguna=<?php echo $row['IDpengguna'];?>"
					onclick="return confirm('Anda Pasti?')"><u>Kemaskini</u></a></td>
		<td><a href="pengguna_hapus.php?idpengguna=<?php echo $row['IDpengguna'];?>"
					onclick="return confirm('Anda Pasti?')"><u>Padam</u></a></td>
	</tr>
	<?php
		$no++;
		}
	}
	?>

</table>
</center>
</body>
</html>