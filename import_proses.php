<html>
<link rel="stylesheet" href="senarai.css">
<center>

<table>
	<caption>MAKLUMAT DATA IMPORT</caption>
	<tr>
		<th>ID Kriteria</th>
		<th>Nama Kriteria</th>
	</tr>

<?php
include('config.php');
include('MenuAdmin.php');

	$fail = fopen("data.txt", "r");
	while(!feof($fail)){
		$medan = explode(',',fgets($fail));

		$idkriteria = $medan[0];
		$namaKriteria = $medan[1];


		$sql = "INSERT INTO kriteria(IDkriteria,namaKriteria)
		VALUES('$idkriteria','$namaKriteria')";

		$hasil = mysqli_query($con,$sql);

?>

	<tr>
		<td><?php echo $idkriteria ?></td>
		<td><?php echo $namaKriteria ?></td>
	</tr>
	<?php
	}
	if($hasil){
			echo"<script>alert('Rekod berjaya diimport');</script>";
		}else{
			echo "<script>alert('Rekod tidak berjaya diimport');</script>";
		}
	mysqli_close($con);
	?>
</table>
</center>
</html>