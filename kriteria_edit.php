<?php
include('config.php');
include('MenuAdmin.php');
?>

<?php
if(isset($_POST['update'])){
	$IDkriteria = $_POST['IDkriteria'];
	$namaKriteria = $_POST['namaKriteria'];

//KEMASKINI DATA JADUAL KRITERIA DALAM XAMPP
$update = "UPDATE kriteria SET IDkriteria = '$IDkriteria', namaKriteria = '$namaKriteria' WHERE IDkriteria = 'IDkriteria' ";
$result = mysqli_query($con,$update);

//papar mesej jika rekod berjaya dikemaskini
echo "<script>alert('Kemaskini Kriteria berjaya');
			window.location = 'senaraiKriteria.php'</script>";
}
?>

<?php
//DAPATKAN ID KRITERIA
$kriteriaEdit = $_GET['IDkriteria'];
$sql = mysqli_query($con, "SELECT * FROM kriteria WHERE IDkriteria = $kriteriaEdit");
while($hasil = mysqli_fetch_array($sql)){
	//papar data dari XAMPP
	$IDkriteria = $hasil['IDkriteria'];
	$namaKriteria = $hasil['namaKriteria'];
}
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">
<body><center><h3 class="panjang">KEMASKINI MAKLUMAT KRITERIA</h3>
<main>
<form class="panjang" method="post">
<table border="0" align="center" style="font-size: 18px;">
	<tr>
		<td>ID Kriteria</td>
		<td><label><?php echo $kriteriaEdit; ?></label></td>
		<td><input type="hidden" name="IDkriteria" value="<?php echo $kriteriaEdit; ?>"/></td>
	</tr>
	<tr>
		<td>Nama Kriteria:</td>
		<td><input type="text" name="namaKriteria" value="<?php echo $namaKriteria; ?>" /></td>
	</tr>

</table>
<button type="submit" name="update">Update</button>
<button type="submit" name="cancel" onclick="history.back()">Batal</button>
</form>
</main>
</center>
</body>
</html>