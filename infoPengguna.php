<?php
//sambung ke pangkalan data
require('config.php');
include('MenuPengguna.php');

//dapatkan id login dari sesi login
$id = $_SESSION['user'];

//mendapatkan data pelajar daripada XAMPP
$peserta = mysqli_query($con, "SELECT * FROM pengguna WHERE IDpengguna = '$id'");
while($data = mysqli_fetch_array($peserta)){
	//papar data dari XAMPP
	$IDpengguna = $data['IDpengguna'];
	$nama = $data['namaPengguna'];
	$telefon = $data['noTel'];
	$passwd = $data['kataLaluan'];
}
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">

<body><center><h3 class="daftar">MAKLUMAT PENGGUNA</h3></center>
<main>
<form class="daftar" action="updatePengguna.php" method="post">
<table border="0" align="center" style="font-size: 18px">
	<tr>
		<td>IDPengguna:</td>
		<td><label><?php echo $id; ?></label>
	</tr>
	<tr>
		<td>Nama Pengguna:</td>
		<td><input type="text" name="nama" value="<?php echo $nama; ?>" readonly/></td>
	</tr>
	<tr>
		<td>No Telefon:</td>
		<td><input type="text" name="kelas" value="<?php echo $telefon; ?>" readonly/></td>
	</tr>
	<tr>
		<td>Kata Laluan:</td>
		<td><input type="text" name="passwd" value="<?php echo $passwd; ?>" readonly/></td>
	</tr>
</table>

		<button class="edit" type="submit" name="update">Edit</button>
		<button class="salah" type="submit" name="cancel" onclick="history.back()">Batal</button>

</main>
</body>
</html>