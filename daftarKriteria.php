<?php
include('config.php');
include('MenuAdmin.php');

//setkan auto number untuk kriteria
$sql = "SELECT IDkriteria FROM kriteria";
$data = mysqli_query($con,$sql);
$total = mysqli_num_rows($data);
$no = $total +1;
?>

<html>
<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">

<style>
	input[type="text"] {
		width: 200px;
		padding: 5px;
		margin: 5px;
	}
</style>

<h3 class="daftar">DAFTAR KRITERIA</h3>
<form class="daftar" action="daftarKriteria_insert.php" method="post">
<table>
	<tr>
		<td>ID Kriteria</td>
		<td><label><?php echo $no; ?></label>
				<input type="text" value="<?php echo $no; ?>" name="IDkriteria" hidden></td>
	</tr>

	<tr>
		<td> Nama Kriteria </td>
		<td><input type="text" name="namaKriteria"></td>
	</tr>
	
</table>
<button class="tambah" type="submit">TAMBAH</button>
<form>
</html>