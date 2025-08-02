<?php
require('config.php');
session_start();

if(isset($_POST['IDpengguna']))
{
	//Masukkan pemboleh ubah dari interface ke dalam pemboleh ubah php
	$IDpengguna = $_POST['IDpengguna'];
	$passwd = $_POST['passwd'];

	//cari maklumat dalam table pelajar dalam XAMPP
	$sql = "SELECT * FROM pengguna WHERE IDpengguna = '$IDpengguna' and kataLaluan = '$passwd'";
	$rekod = mysqli_query($con,$sql);
	while($hasil = mysqli_fetch_array($rekod))
	{
		$_SESSION['user'] = $hasil['IDpengguna'];
		$_SESSION['name'] = $hasil['namaPengguna'];
		$_SESSION['status'] = $hasil['status'];
		$status = $hasil['status'];
		$id = $hasil['IDpengguna'];
		$pass = $hasil['kataLaluan'];

		if ($status == 'ADMIN'){
			echo"<script>alert('LOG MASUK SEBAGAI PENTADBIR BERJAYA');
			window.location = 'MenuAdmin.php'</script>";
		} else {
			echo"<script>alert('LOG MASUK SEBAGAI PENGGUNA BERJAYA');
			window.location = 'MenuPengguna.php'</script>";
		}
	}

	if($IDpengguna != $id OR $passwd != $pass) {
			echo"<script>alert('LOG MASUK GAGAL');
			window.location = 'login.php'</script>";
		}
}  
?>

<!----------------- INTERFACE -------------------------->
<html>
<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">
<style>
	body{
			background-image: url(digital_bg3.jpg);

		}
</style>
<body>
<h3 class="pendek">LOG MASUK</h3>
<form class="pendek" method="POST">
	<table border="0">
		<tr>
			<td>ID Pengguna:</td>
			<td><input name="IDpengguna" style="width: 150px" type="text"></td>
		</tr>

		<tr>
			<td>Kata Laluan</td>
			<td><input name="passwd" type="password" style="width: 150px"></td>
		</tr>
	</table>
	<button class="login" type="submit">Login</button>
	<button class="signup" type="button" onclick="window.location='signup.php'">Daftar</button>
</form>
</center>
</body>
</html>