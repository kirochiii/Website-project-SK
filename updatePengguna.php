<?php
include('config.php');
include('MenuPengguna.php');

//DAPATKAN ID Pengguna
$idpengguna = $_SESSION['user'];

//Dapatkan data daripada XAMPP
$pesertaEdit = mysqli_query($con, "SELECT * FROM pengguna WHERE IDpengguna = $idpengguna");
while($data = mysqli_fetch_array($pesertaEdit)){
	//papar data dari XAMPP
	$nama = $data['namaPengguna'];
	$telefon = $data['noTel'];
	$passwd = $data['kataLaluan'];
}
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">

<body><center><h3 class="panjang">KEMASKINI PENGGUNA</h3></center>
<main>
<form class="panjang" action="updatePengguna2.php" method="post">
<table border="0" align="center" style="font-size: 18px;">
	<tr>
		<td>ID Pengguna:</td>
		<td><label><?php echo $idpengguna; ?></label>
			<input type="hidden" name="IDpengguna" value="<?php echo $idpengguna; ?>"></td>
	</tr>
	<tr>
		<td>Nama Pengguna:</td>
			<input type="text" name="nama" value="<?php echo $nama; ?>"></td>
	</tr>
	<tr>
		<td>No Telefon:</td>
			<input type="text" name="telefon" value="<?php echo $telefon; ?>"></td>
	</tr>
	<tr>
		<td>Kata Laluan:</td>
			<input type="text" name="passwd" value="<?php echo $passwd; ?>"></td>
	</tr>
</table>
<button type="submit" name="update">Simpan</button>
<button type="submit" name="salah" onclick="history.back()">Batal</button>
</main>
</body>
</html>