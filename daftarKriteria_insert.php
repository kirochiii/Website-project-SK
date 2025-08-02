<?php
include('config.php');

$IDkriteria = $_POST["IDkriteria"];
$namaKriteria = $_POST["namaKriteria"];

$sql = "INSERT INTO kriteria(IDkriteria,namaKriteria)
	VALUES ('$IDkriteria','$namaKriteria')";

$result = mysqli_query($con,$sql);
if($result){
	echo"<script>alert('Kriteria berjaya disimpan');
	window.location = 'senaraiKriteria.php'</script>";
}else{
	echo"<script>alert('Kriteria gagal disimpan');
	window.location = 'MenuAdmin.php'</script>";
}
?>