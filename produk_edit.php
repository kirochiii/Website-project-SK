<?php
include('config.php');
include('MenuAdmin.php');
?>

<?php
if (isset($_POST['update'])){
	$idproduk = $_POST['idproduk'];
	$namaProduk = $_POST['namaProduk'];
	$harga = $_POST['harga'];
	$ciri1 = $_POST['ciri1'];
	$ciri2 = $_POST['ciri2'];
	$ciri3 =  $_POST['ciri3'];
	$gambar = $_POST['gambar'];
	$IDkriteria = $_POST['IDkriteria'];

//KEMASKINI DATA JADUAL PRODUK DALAM XAMPP
$update = "UPDATE produk SET namaProduk = '$namaProduk', harga ='$harga',
			ciri1 = '$ciri1', ciri2 = '$ciri2', ciri3 = '$ciri3', gambar = '$gambar',
			IDkriteria = '$IDkriteria' WHERE IDproduk = '$idproduk'";
$result = mysqli_query($con,$update);

//papar mesej jika rekod berjaya dikemaskini 
echo "<script>alert('Kemaskini rekod produk berjaya');
			window.location = 'senarai_produk.php'</script>";
}
?>

<?php
//DAPATKAN ID PRODUK
$idproduk = $_GET['idproduk'];
$sql = mysqli_query($con, "SELECT * FROM produk WHERE IDproduk = $idproduk");
while($hasil = mysqli_fetch_array($sql)){
	//papar data dari XAMPP
	$namaProduk = $hasil['namaProduk'];
	$harga = $hasil['harga'];
	$ciri1 = $hasil['ciri1'];
	$ciri2 = $hasil['ciri2'];
	$ciri3 = $hasil['ciri3'];
	$gambar = $hasil['gambar'];
	$IDkriteria = $hasil['IDkriteria'];
}
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">

<body><center><h3 class="panjang">KEMASKINI MAKLUMAT PRODUK</h3>
<main>
<form class="panjang" method="post">
<table border="0" align="center" style="font-size: 18px">
	<tr>
		<td>ID produk:</td>
		<td><label><?php echo $idproduk; ?></label></td>
		<td><input type="hidden" name="idproduk" value="<?php echo $idproduk; ?>"/></td>
	</tr>
	<tr>
		<td>Nama Produk:</td>
		<td><input type="text" name="namaProduk" value="<?php echo $namaProduk; ?>"/></td>
	</tr>
	<tr>
		<td>Harga:</td>
		<td><input type="text" name="harga" value="<?php echo $namaProduk; ?>"/></td>
	</tr>
	<tr>
		<td>Ciri1:</td>
		<td><input type="text" name="ciri1" value="<?php echo $ciri1; ?>"/></td>
	</tr>
	<tr>
		<td>Ciri2:</td>
		<td><input type="text" name="ciri2" value="<?php echo $ciri2; ?>"/></td>
	</tr>
	<tr>
		<td>Ciri3:</td>
		<td><input type="text" name="ciri3" value="<?php echo $ciri3; ?>"/></td>
	</tr>
	<tr>
		<td>Gambar:</td>
		<td><input type="file" name="gambar" value="<?php echo $gambar; ?>"/></td>
	</tr>
	<tr>
		<td>ID Kriteria:</td>
		<td><input type="text" name="IDkriteria" value="<?php echo $IDkriteria; ?>"/></td>
	</tr>

</table>
<button type="submit" name="update">Update</button>
<button type="submit" name="cancel" onclick="history.back()">Batal</button>
</form>
</main>
</center>
</body>
</html>