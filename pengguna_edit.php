 <?php
include('config.php');
include('MenuAdmin.php');

if (isset($_POST['update'])){
	$idPengguna = $_POST['penggunaEdit'];
	$nama = $_POST['nama'];
	$passwd = $_POST['passwd'];
	$telefon = $_POST['telefon'];

	//KEMASKINI DATA DALAM JADUAL XAMPPP
	$update = "UPDATE pengguna SET IDpengguna = '$idPengguna', namaPengguna = '$nama', kataLaluan = '$passwd', noTel ='$telefon' WHERE IDpengguna = '$idPengguna'";
	$result = mysqli_query($con,$update);

	//papar mesej jika rekod berjaya dikemaskini
	echo "<script>alert('Kemaskini maklumat pengguna berjaya');
	window.location = 'senarai_pengguna.php'</script>";
}
?>

<?php
//DAPATKAN ID PESERTA
$penggunaEdit= $_GET['idpengguna'];
$sql = mysqli_query($con, "SELECT * FROM pengguna WHERE IDpengguna = $penggunaEdit");
while($hasil = mysqli_fetch_array($sql)){
	//papar data dari XAMPP
	//$nokp = $hasil['NOKP'];
	$nama = $hasil['namaPengguna'];
	$passwd = $hasil['kataLaluan'];
	$telefon = $hasil['noTel'];
}
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">

<body><center><h3 class="panjang">KEMASKINI MAKLUMAT PENGGUNA</h3>
	<main>
		<form class="panjang" method="post">
			<table border="0" align="center" style="font-size: 18px">
			<tr>
				<td>ID Pengguna:</td>
				<td><label><?php echo $penggunaEdit; ?></label></td>
				<td><input type="hidden" name="penggunaEdit" value="<?php echo $penggunaEdit; ?>"/></td>
			</tr>
			<tr>
				<td>Nama Pengguna:</td>
				<td><input type="text" name="name" value="<?php echo $nama; ?>"/></td>
			</tr>
			<tr>
				<td>Kata Laluan:</td>
				<td><input type="text" name="passwd" value="<?php echo $passwd; ?>"/></td>
			</tr>
			<tr>
				<td>Telefon:</td>
				<td><input type="text" name="telefon" value="<?php echo $telefon; ?>"/></td>
			</tr>
		</table>
		<button type="submit" name="update">Update</button>
		<button type="submit" name="cancel" onclick="history.back()">Batal</button>
	</form>
</main>
</center>
</body>
</html>